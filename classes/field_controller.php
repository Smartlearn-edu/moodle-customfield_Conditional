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
 * Field controller for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use customfield_conditional\form\conditional_element;
use customfield_conditional\local\schema;

/**
 * Field controller class for conditional hierarchical custom fields.
 */
class field_controller extends \core_customfield\field_controller {
    /** @var string Plugin type identifier. */
    public const TYPE = 'conditional';

    /**
     * Add field-type-specific settings to the field configuration form.
     *
     * @param \MoodleQuickForm $mform The field configuration form.
     */
    public function config_form_definition(\MoodleQuickForm $mform): void {
        global $OUTPUT;

        $mform->addElement(
            'header',
            'header_specificsettings',
            get_string('specificsettings', 'customfield_conditional')
        );
        $mform->setExpanded('header_specificsettings', true);

        $displayoptions = [
            'breadcrumb' => get_string('displaymode_breadcrumb', 'customfield_conditional'),
            'badges' => get_string('displaymode_badges', 'customfield_conditional'),
            'list' => get_string('displaymode_list', 'customfield_conditional'),
        ];
        $mform->addElement(
            'select',
            'configdata[displaymode]',
            get_string('displaymode', 'customfield_conditional'),
            $displayoptions
        );
        $mform->setDefault('configdata[displaymode]', schema::DEFAULT_DISPLAY_MODE);
        $mform->setType('configdata[displaymode]', PARAM_ALPHANUMEXT);
        $mform->addHelpButton('configdata[displaymode]', 'displaymode', 'customfield_conditional');

        // Use PARAM_RAW so JSON quotes and multilang spans are preserved; strictly validated in config_form_validation().
        $mform->addElement('hidden', 'configdata[schema]');
        $mform->setType('configdata[schema]', PARAM_RAW);

        $containerid = 'customfield-conditional-builder-' . uniqid();
        $shellhtml = $OUTPUT->render_from_template('customfield_conditional/builder_shell', [
            'containerid' => $containerid,
        ]);

        $presetsjson = json_encode(schema::get_presets(), JSON_UNESCAPED_UNICODE);
        $mform->addElement(new conditional_element(
            'configdata_schema_builder',
            get_string('builderschema', 'customfield_conditional'),
            $shellhtml,
            'customfield_conditional/builder',
            'init',
            [$containerid, 'configdata[schema]', 'configdata[displaymode]', $presetsjson]
        ));
        $mform->addHelpButton('configdata_schema_builder', 'builderschema', 'customfield_conditional');
    }

    /**
     * Validate the field configuration form data.
     *
     * @param array $data Submitted form data.
     * @param array $files Submitted files (unused).
     * @return array Associative array of element name => error string.
     */
    public function config_form_validation(array $data, $files = []): array {
        $errors = [];

        $displaymode = $data['configdata']['displaymode'] ?? schema::DEFAULT_DISPLAY_MODE;
        if (!in_array($displaymode, schema::DISPLAY_MODES, true)) {
            $errors['configdata[displaymode]'] = get_string('errorinvaliddisplaymode', 'customfield_conditional');
        }

        $rawschema = $data['configdata']['schema'] ?? '';
        $validation = schema::validate_and_normalize($rawschema);
        if (!$validation['valid']) {
            $errors['configdata_schema_builder'] = implode('<br>', array_map('s', $validation['errors']));
        }

        return $errors;
    }

    /**
     * Return the parsed conditional schema for this field.
     *
     * @return array Normalized schema structure ['version' => int, 'nodes' => array].
     */
    public function get_schema(): array {
        $raw = $this->get_configdata_property('schema');
        if (is_array($raw)) {
            $raw = json_encode($raw);
        }
        return schema::parse(is_string($raw) ? $raw : '');
    }

    /**
     * Return the configured course display mode for this field.
     *
     * @return string One of schema::DISPLAY_MODES.
     */
    public function get_display_mode(): string {
        $mode = (string)($this->get_configdata_property('displaymode') ?? schema::DEFAULT_DISPLAY_MODE);
        return in_array($mode, schema::DISPLAY_MODES, true) ? $mode : schema::DEFAULT_DISPLAY_MODE;
    }
}
