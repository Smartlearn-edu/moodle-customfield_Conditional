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
 * Active-branch validator, pruner, and summary builder for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\local;

/**
 * Validates and prunes submitted instance values against a conditional schema.
 */
class tree_validator {
    /**
     * Parse a stored JSON value into its values map and summary string.
     *
     * @param string|null $raw Stored DB value.
     * @return array{values: array, summary: string}
     */
    public static function parse_stored_value(?string $raw): array {
        if ($raw === null || trim($raw) === '') {
            return ['values' => [], 'summary' => ''];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return ['values' => [], 'summary' => ''];
        }

        if (isset($decoded['values']) && is_array($decoded['values'])) {
            return [
                'values' => $decoded['values'],
                'summary' => (string)($decoded['summary'] ?? ''),
            ];
        }

        return ['values' => [], 'summary' => ''];
    }

    /**
     * Build a default values map from schema node defaults.
     *
     * @param array $schema Normalized schema.
     * @return array Default values map keyed by node ID.
     */
    public static function extract_defaults(array $schema): array {
        $defaults = [];
        $nodes = is_array($schema['nodes'] ?? null) ? $schema['nodes'] : [];
        self::collect_active_defaults($nodes, $defaults);
        return $defaults;
    }

    /**
     * Recursively collect defaults along default-active branches.
     *
     * @param array $nodes Schema nodes.
     * @param array $defaults Accumulator map.
     */
    private static function collect_active_defaults(array $nodes, array &$defaults): void {
        foreach ($nodes as $node) {
            $id = $node['id'];
            $type = $node['type'];
            $default = $node['default'] ?? '';

            if ($type === 'multiselect') {
                if (is_array($default) && !empty($default)) {
                    $defaults[$id] = $default;
                    foreach ($node['options'] as $opt) {
                        if (in_array($opt['id'], $default, true) && !empty($opt['children'])) {
                            self::collect_active_defaults($opt['children'], $defaults);
                        }
                    }
                }
                continue;
            }

            $strdefault = is_scalar($default) ? trim((string)$default) : '';
            if ($strdefault !== '') {
                $defaults[$id] = $strdefault;
                if (in_array($type, schema::BRANCHING_TYPES, true)) {
                    foreach ($node['options'] as $opt) {
                        if ($opt['id'] === $strdefault && !empty($opt['children'])) {
                            self::collect_active_defaults($opt['children'], $defaults);
                        }
                    }
                }
            }
        }
    }

    /**
     * Validate active branches, prune unreachable values, and build searchable summary.
     *
     * @param array $schema Normalized schema.
     * @param array $rawvalues Submitted values map keyed by node ID.
     * @param bool $fieldrequired Whether the parent custom field itself is marked required.
     * @param \context $context Context for format_string().
     * @return array{
     *     valid: bool,
     *     values: array,
     *     nodeerrors: array,
     *     errors: string[],
     *     summary: string,
     *     isempty: bool
     * }
     */
    public static function validate_and_prune(
        array $schema,
        array $rawvalues,
        bool $fieldrequired,
        \context $context
    ): array {
        $nodes = is_array($schema['nodes'] ?? null) ? $schema['nodes'] : [];
        $cleanvalues = [];
        $nodeerrors = [];
        $errors = [];
        $summaryparts = [];

        foreach ($nodes as $rootnode) {
            $rootparts = [];
            self::walk_and_validate(
                $rootnode,
                $rawvalues,
                $cleanvalues,
                $nodeerrors,
                $errors,
                $rootparts,
                $context
            );
            if (!empty($rootparts)) {
                $summaryparts[] = implode(' > ', $rootparts);
            }
        }

        $isempty = empty($cleanvalues);
        if ($fieldrequired && $isempty && empty($errors)) {
            $errors[] = get_string('errorrequiredempty', 'customfield_conditional');
        }

        return [
            'valid' => empty($errors),
            'values' => $cleanvalues,
            'nodeerrors' => $nodeerrors,
            'errors' => $errors,
            'summary' => implode(' | ', $summaryparts),
            'isempty' => $isempty,
        ];
    }

    /**
     * Encode validated values and summary for storage in {customfield_data}.value.
     *
     * @param array $values Pruned, deterministically ordered values map.
     * @param string $summary Plain-text searchable summary.
     * @return string JSON string, or empty string if no values exist.
     */
    public static function encode_storage_payload(array $values, string $summary): string {
        if (empty($values)) {
            return '';
        }

        return (string)json_encode([
            'v' => schema::SCHEMA_VERSION,
            'values' => $values,
            'summary' => $summary,
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Recursively validate a single active node and its active children.
     *
     * @param array $node Schema node.
     * @param array $rawvalues Raw submitted values.
     * @param array $cleanvalues Pruned clean values accumulator.
     * @param array $nodeerrors Node-keyed errors.
     * @param array $errors Flat error list.
     * @param array $summaryparts Summary segments for this root branch.
     * @param \context $context Context for format_string().
     */
    private static function walk_and_validate(
        array $node,
        array $rawvalues,
        array &$cleanvalues,
        array &$nodeerrors,
        array &$errors,
        array &$summaryparts,
        \context $context
    ): void {
        $id = $node['id'];
        $type = $node['type'];
        $label = format_string($node['label'] ?? $id, true, ['context' => $context, 'escape' => false]);
        $required = !empty($node['required']);
        $constraints = is_array($node['constraints'] ?? null) ? $node['constraints'] : [];
        $rawval = $rawvalues[$id] ?? null;

        if ($type === 'multiselect') {
            $selected = self::normalize_multiselect($rawval);
            $validmap = self::index_options($node['options'] ?? [], $context);

            $filtered = [];
            $labels = [];
            foreach ($selected as $optid) {
                if (!isset($validmap[$optid])) {
                    $msg = get_string('errorinvalidoption', 'customfield_conditional', $label);
                    $nodeerrors[$id] = $msg;
                    $errors[] = $msg;
                    continue;
                }
                $filtered[] = $optid;
                $labels[] = $validmap[$optid]['label'];
            }

            if ($required && empty($filtered) && !isset($nodeerrors[$id])) {
                $msg = get_string('errorrequirednode', 'customfield_conditional', $label);
                $nodeerrors[$id] = $msg;
                $errors[] = $msg;
            }

            if (!empty($filtered)) {
                $cleanvalues[$id] = $filtered;
                $summaryparts[] = $label . ': ' . implode(', ', $labels);
                foreach ($node['options'] as $opt) {
                    if (in_array($opt['id'], $filtered, true) && !empty($opt['children'])) {
                        foreach ($opt['children'] as $child) {
                            self::walk_and_validate(
                                $child,
                                $rawvalues,
                                $cleanvalues,
                                $nodeerrors,
                                $errors,
                                $summaryparts,
                                $context
                            );
                        }
                    }
                }
            }
            return;
        }

        if (in_array($type, ['select', 'radio', 'yesno'], true)) {
            $selected = is_scalar($rawval) ? trim((string)$rawval) : '';
            $validmap = self::index_options($node['options'] ?? [], $context);

            if ($selected === '') {
                if ($required) {
                    $msg = get_string('errorrequirednode', 'customfield_conditional', $label);
                    $nodeerrors[$id] = $msg;
                    $errors[] = $msg;
                }
                return;
            }

            if (!isset($validmap[$selected])) {
                $msg = get_string('errorinvalidoption', 'customfield_conditional', $label);
                $nodeerrors[$id] = $msg;
                $errors[] = $msg;
                return;
            }

            $cleanvalues[$id] = $selected;
            $summaryparts[] = $label . ': ' . $validmap[$selected]['label'];

            if (!empty($validmap[$selected]['children'])) {
                foreach ($validmap[$selected]['children'] as $child) {
                    self::walk_and_validate(
                        $child,
                        $rawvalues,
                        $cleanvalues,
                        $nodeerrors,
                        $errors,
                        $summaryparts,
                        $context
                    );
                }
            }
            return;
        }

        // Leaf types.
        $strval = is_scalar($rawval) ? trim((string)$rawval) : '';
        if ($strval === '') {
            if ($required) {
                $msg = get_string('errorrequirednode', 'customfield_conditional', $label);
                $nodeerrors[$id] = $msg;
                $errors[] = $msg;
            }
            return;
        }

        $validationerror = self::validate_leaf_value($type, $strval, $label, $constraints);
        if ($validationerror !== null) {
            $nodeerrors[$id] = $validationerror;
            $errors[] = $validationerror;
        }

        $cleanvalues[$id] = $strval;
        $summaryparts[] = $label . ': ' . $strval;
    }

    /**
     * Validate a non-empty leaf input value against its type and constraints.
     *
     * @param string $type Node type.
     * @param string $value Trimmed value.
     * @param string $label Formatted node label.
     * @param array $constraints Node constraints.
     * @return string|null Error message, or null if valid.
     */
    private static function validate_leaf_value(
        string $type,
        string $value,
        string $label,
        array $constraints
    ): ?string {
        if (($type === 'text' || $type === 'textarea' || $type === 'url') && !empty($constraints['maxlength'])) {
            $max = (int)$constraints['maxlength'];
            if (\core_text::strlen($value) > $max) {
                return get_string('errorinvalidmaxlength', 'customfield_conditional', (object)[
                    'label' => $label,
                    'max' => $max,
                ]);
            }
        }

        if ($type === 'number') {
            if (!is_numeric($value)) {
                return get_string('errorinvalidnumber', 'customfield_conditional', $label);
            }
            $num = (float)$value;
            if (isset($constraints['min']) && is_numeric($constraints['min']) && $num < (float)$constraints['min']) {
                return get_string('errornumbermin', 'customfield_conditional', (object)[
                    'label' => $label,
                    'min' => $constraints['min'],
                ]);
            }
            if (isset($constraints['max']) && is_numeric($constraints['max']) && $num > (float)$constraints['max']) {
                return get_string('errornumbermax', 'customfield_conditional', (object)[
                    'label' => $label,
                    'max' => $constraints['max'],
                ]);
            }
            return null;
        }

        if ($type === 'url') {
            $cleaned = clean_param($value, PARAM_URL);
            if ($cleaned === '' || !preg_match('/^https?:\/\/.+/i', $value)) {
                return get_string('errorinvalidurl', 'customfield_conditional', $label);
            }
            return null;
        }

        if ($type === 'date') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return get_string('errorinvaliddate', 'customfield_conditional', $label);
            }
            [$y, $m, $d] = array_map('intval', explode('-', $value));
            if (!checkdate($m, $d, $y)) {
                return get_string('errorinvaliddate', 'customfield_conditional', $label);
            }
            return null;
        }

        if ($type === 'time') {
            if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $value)) {
                return get_string('errorinvalidtime', 'customfield_conditional', $label);
            }
            return null;
        }

        if ($type === 'datetime') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}T(?:[01]\d|2[0-3]):[0-5]\d$/', $value)) {
                return get_string('errorinvaliddatetime', 'customfield_conditional', $label);
            }
            [$datepart] = explode('T', $value);
            [$y, $m, $d] = array_map('intval', explode('-', $datepart));
            if (!checkdate($m, $d, $y)) {
                return get_string('errorinvaliddatetime', 'customfield_conditional', $label);
            }
            return null;
        }

        return null;
    }

    /**
     * Normalize multiselect raw input into an ordered array of unique non-empty strings.
     *
     * @param mixed $rawval Raw submitted value.
     * @return string[]
     */
    private static function normalize_multiselect($rawval): array {
        if (!is_array($rawval)) {
            return [];
        }
        $out = [];
        foreach ($rawval as $item) {
            if (is_scalar($item)) {
                $val = trim((string)$item);
                if ($val !== '') {
                    $out[] = $val;
                }
            }
        }
        return array_values(array_unique($out));
    }

    /**
     * Index options by ID with formatted labels.
     *
     * @param array $options Option list.
     * @param \context $context Context for format_string().
     * @return array<string, array>
     */
    private static function index_options(array $options, \context $context): array {
        $map = [];
        foreach ($options as $opt) {
            if (isset($opt['id'])) {
                $opt['label'] = format_string($opt['label'] ?? $opt['id'], true, [
                    'context' => $context,
                    'escape' => false,
                ]);
                $map[$opt['id']] = $opt;
            }
        }
        return $map;
    }
}
