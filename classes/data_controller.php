<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Data controller for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use customfield_conditional\form\conditional_element;
use customfield_conditional\local\display_formatter;
use customfield_conditional\local\schema;
use customfield_conditional\local\tree_validator;

/**
 * Data controller class for conditional hierarchical custom fields.
 */
class data_controller extends \core_customfield\data_controller {
    /**
     * Return the name of the database column used to store this field's data.
     *
     * @return string Column name in {customfield_data}.
     */
    public function datafield(): string {
        return 'value';
    }

    /**
     * Return the default value as stored in the database.
     *
     * @return string Empty string when no record exists.
     */
    public function get_default_value(): string {
        return '';
    }

    /**
     * Check whether a stored or submitted value is considered empty.
     *
     * @param mixed $value Stored JSON string or values array.
     * @return bool True if no active values exist.
     */
    public function is_empty($value): bool {
        if ($value === null || trim((string)$value) === '') {
            return true;
        }
        $parsed = tree_validator::parse_stored_value((string)$value);
        return empty($parsed['values']);
    }

    /**
     * Add the conditional field widget to the instance edit form (e.g., course settings).
     *
     * @param \MoodleQuickForm $mform The instance edit form.
     */
    public function instance_form_definition(\MoodleQuickForm $mform): void {
        global $OUTPUT;

        $elementname = $this->get_form_element_name();
        $uielementname = $elementname . '_ui';

        $mform->addElement('hidden', $elementname);
        $mform->setType($elementname, PARAM_RAW);

        /** @var field_controller $field */
        $field = $this->get_field();
        $context = $this->get_context();
        $formattedschema = schema::format_for_context($field->get_schema(), $context);
        $isrequired = (int)$field->get_configdata_property('required') === 1;

        $containerid = 'customfield-conditional-form-' . $field->get('id') . '-' . uniqid();
        $widgethtml = $OUTPUT->render_from_template('customfield_conditional/form_widget', [
            'containerid' => $containerid,
            'elementname' => $elementname,
            'schemapayload' => json_encode($formattedschema, JSON_UNESCAPED_UNICODE),
            'isrequired' => $isrequired ? '1' : '0',
        ]);

        $mform->addElement(new conditional_element(
            $uielementname,
            $field->get_formatted_name(),
            $widgethtml,
            'customfield_conditional/form_widget',
            'init',
            [$containerid, $elementname]
        ));
    }

    /**
     * Populate form data before set_data() is called.
     *
     * @param \stdClass $instance The instance record being edited.
     */
    public function instance_form_before_set_data(\stdClass $instance): void {
        $elementname = $this->get_form_element_name();

        if ($this->get('id')) {
            $instance->{$elementname} = (string)$this->get($this->datafield());
            return;
        }

        /** @var field_controller $field */
        $field = $this->get_field();
        $defaults = tree_validator::extract_defaults($field->get_schema());
        if (!empty($defaults)) {
            $instance->{$elementname} = json_encode([
                'v' => schema::SCHEMA_VERSION,
                'values' => $defaults,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            $instance->{$elementname} = '';
        }
    }

    /**
     * Validate submitted form data against active branches of the conditional schema.
     *
     * @param array $data Submitted form data.
     * @param array $files Submitted files.
     * @return array Associative array of element name => error string.
     */
    public function instance_form_validation(array $data, array $files): array {
        $errors = [];
        $elementname = $this->get_form_element_name();
        $uielementname = $elementname . '_ui';

        /** @var field_controller $field */
        $field = $this->get_field();
        $parsed = tree_validator::parse_stored_value((string)($data[$elementname] ?? ''));
        $fieldrequired = (int)$field->get_configdata_property('required') === 1;

        $result = tree_validator::validate_and_prune(
            $field->get_schema(),
            $parsed['values'],
            $fieldrequired,
            $this->get_context()
        );

        if (!$result['valid']) {
            $errors[$uielementname] = implode('<br>', array_map('s', $result['errors']));
            return $errors;
        }

        if ((int)$field->get_configdata_property('uniquevalues') === 1 && !$result['isempty']) {
            $encoded = tree_validator::encode_storage_payload($result['values'], $result['summary']);
            if (!$this->is_unique($encoded)) {
                $errors[$uielementname] = get_string('erroruniquevalues', 'core_customfield');
            }
        }

        return $errors;
    }

    /**
     * Save validated and pruned conditional field data to {customfield_data}.
     *
     * @param \stdClass $datanew Submitted form data.
     */
    public function instance_form_save(\stdClass $datanew): void {
        $elementname = $this->get_form_element_name();
        if (!property_exists($datanew, $elementname)) {
            return;
        }

        /** @var field_controller $field */
        $field = $this->get_field();
        $parsed = tree_validator::parse_stored_value((string)$datanew->{$elementname});
        $result = tree_validator::validate_and_prune(
            $field->get_schema(),
            $parsed['values'],
            false,
            $this->get_context()
        );

        $payload = tree_validator::encode_storage_payload($result['values'], $result['summary']);
        $summary = $result['summary'];

        $this->data->set('value', $payload);
        $this->data->set('valueformat', FORMAT_PLAIN);
        $this->data->set('charvalue', \core_text::substr($summary, 0, 1333));
        $this->data->set('shortcharvalue', \core_text::substr($summary, 0, 255));

        $category = $this->field->get_category();
        $this->data->set_many([
            'component' => $category->get_original_component(),
            'area' => $category->get_original_area(),
            'itemid' => $category->get_original_itemid(),
        ]);

        $this->save();
    }

    /**
     * Export the formatted HTML value for display and Report Builder.
     *
     * @return string|null Rendered HTML or null if empty.
     */
    public function export_value(): ?string {
        $raw = $this->get_value();
        if ($this->is_empty($raw)) {
            return null;
        }

        global $PAGE;
        $parsed = tree_validator::parse_stored_value((string)$raw);
        /** @var field_controller $field */
        $field = $this->get_field();

        return display_formatter::render_html(
            $field->get_schema(),
            $parsed['values'],
            $field->get_display_mode(),
            $this->get_context(),
            $PAGE->get_renderer('core')
        );
    }

    /**
     * Return structured display tree data for mobile app and external consumers.
     *
     * @return array Display tree roots.
     */
    public function get_display_tree(): array {
        $raw = $this->get_value();
        if ($this->is_empty($raw)) {
            return [];
        }

        $parsed = tree_validator::parse_stored_value((string)$raw);
        /** @var field_controller $field */
        $field = $this->get_field();

        return display_formatter::build_display_tree(
            $field->get_schema(),
            $parsed['values'],
            $this->get_context()
        );
    }

    /**
     * Return plain-text summary for Privacy API export and text-only consumers.
     *
     * @return string
     */
    public function export_plain_text(): string {
        $raw = $this->get_value();
        if ($this->is_empty($raw)) {
            return '';
        }

        $parsed = tree_validator::parse_stored_value((string)$raw);
        /** @var field_controller $field */
        $field = $this->get_field();

        return display_formatter::render_plain_text(
            $field->get_schema(),
            $parsed['values'],
            $this->get_context()
        );
    }
}
