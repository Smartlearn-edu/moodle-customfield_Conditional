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
 * Display formatter for customfield_conditional across web, plain text, and mobile.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\local;

/**
 * Formats saved conditional field values into structured display trees and HTML.
 */
class display_formatter {
    /**
     * Build a structured display representation of active visible nodes.
     *
     * Each entry in the returned array represents one root tree with:
     * - rootlabel: string
     * - items: flat ordered list of visible entries (for breadcrumb/badges)
     * - nodes: nested tree of visible entries (for structured list)
     *
     * @param array $schema Normalized schema.
     * @param array $values Saved values map keyed by node ID.
     * @param \context $context Context for format_string().
     * @return array
     */
    public static function build_display_tree(array $schema, array $values, \context $context): array {
        $roots = [];
        $schemanodes = is_array($schema['nodes'] ?? null) ? $schema['nodes'] : [];

        foreach ($schemanodes as $rootnode) {
            $flatitems = [];
            $nestednodes = self::collect_visible_nodes($rootnode, $values, $context, $flatitems);
            if (!empty($flatitems)) {
                $roots[] = [
                    'rootlabel' => format_string($rootnode['label'] ?? '', true, [
                        'context' => $context,
                        'escape' => false,
                    ]),
                    'items' => $flatitems,
                    'nodes' => $nestednodes,
                ];
            }
        }

        // Mark last items for Mustache separators.
        foreach ($roots as $ridx => $root) {
            $count = count($root['items']);
            foreach ($root['items'] as $iidx => $item) {
                $roots[$ridx]['items'][$iidx]['islast'] = ($iidx === $count - 1);
            }
        }

        return $roots;
    }

    /**
     * Render saved values in the configured display mode.
     *
     * @param array $schema Normalized schema.
     * @param array $values Saved values map.
     * @param string $displaymode One of schema::DISPLAY_MODES.
     * @param \context $context Context for format_string().
     * @param \renderer_base $output Renderer instance.
     * @return string|null Rendered HTML, or null if nothing is visible.
     */
    public static function render_html(
        array $schema,
        array $values,
        string $displaymode,
        \context $context,
        \renderer_base $output
    ): ?string {
        $roots = self::build_display_tree($schema, $values, $context);
        if (empty($roots)) {
            return null;
        }

        if (!in_array($displaymode, schema::DISPLAY_MODES, true)) {
            $displaymode = schema::DEFAULT_DISPLAY_MODE;
        }

        $templatemap = [
            'breadcrumb' => 'customfield_conditional/display_breadcrumb',
            'badges' => 'customfield_conditional/display_badges',
            'list' => 'customfield_conditional/display_list',
        ];

        return trim($output->render_from_template($templatemap[$displaymode], [
            'roots' => $roots,
        ]));
    }

    /**
     * Render a clean plain-text representation of visible active values.
     *
     * @param array $schema Normalized schema.
     * @param array $values Saved values map.
     * @param \context $context Context for format_string().
     * @return string Plain text summary.
     */
    public static function render_plain_text(array $schema, array $values, \context $context): string {
        $roots = self::build_display_tree($schema, $values, $context);
        if (empty($roots)) {
            return '';
        }

        $lines = [];
        foreach ($roots as $root) {
            $parts = [];
            foreach ($root['items'] as $item) {
                $parts[] = $item['label'] . ': ' . $item['displayvalue'];
            }
            $lines[] = implode(' > ', $parts);
        }

        return implode(' | ', $lines);
    }

    /**
     * Recursively collect visible display nodes along active branches.
     *
     * @param array $node Schema node.
     * @param array $values Saved values map.
     * @param \context $context Context for format_string().
     * @param array $flatitems Flat list accumulator.
     * @return array Nested visible nodes.
     */
    private static function collect_visible_nodes(
        array $node,
        array $values,
        \context $context,
        array &$flatitems
    ): array {
        $id = $node['id'];
        if (!array_key_exists($id, $values)) {
            return [];
        }

        $type = $node['type'];
        $rawval = $values[$id];
        $hide = !empty($node['hideindisplay']);
        $label = format_string($node['label'] ?? '', true, ['context' => $context, 'escape' => false]);

        $childnodes = [];
        $displayvalue = '';
        $isurl = false;
        $href = '';

        if ($type === 'multiselect') {
            if (!is_array($rawval) || empty($rawval)) {
                return [];
            }
            $optmap = self::map_options($node['options'] ?? [], $context);
            $labels = [];
            foreach ($rawval as $optid) {
                if (isset($optmap[$optid])) {
                    $labels[] = $optmap[$optid]['label'];
                } else {
                    $labels[] = (string)$optid;
                }
            }
            $displayvalue = implode(', ', $labels);

            // Collect children of selected options in schema order.
            $tempflat = [];
            if (!$hide) {
                $flatitems[] = [
                    'label' => $label,
                    'displayvalue' => $displayvalue,
                    'isurl' => false,
                    'href' => '',
                ];
            }
            foreach ($node['options'] ?? [] as $opt) {
                if (in_array($opt['id'], $rawval, true) && !empty($opt['children'])) {
                    foreach ($opt['children'] as $child) {
                        $sub = self::collect_visible_nodes($child, $values, $context, $flatitems);
                        $childnodes = array_merge($childnodes, $sub);
                    }
                }
            }
            unset($tempflat);

            if ($hide) {
                return $childnodes;
            }

            return [[
                'label' => $label,
                'displayvalue' => $displayvalue,
                'isurl' => false,
                'href' => '',
                'haschildren' => !empty($childnodes),
                'children' => $childnodes,
            ]];
        }

        if (in_array($type, ['select', 'radio', 'yesno'], true)) {
            $selected = is_scalar($rawval) ? trim((string)$rawval) : '';
            if ($selected === '') {
                return [];
            }
            $optmap = self::map_options($node['options'] ?? [], $context);
            $displayvalue = isset($optmap[$selected]) ? $optmap[$selected]['label'] : $selected;

            if (!$hide) {
                $flatitems[] = [
                    'label' => $label,
                    'displayvalue' => $displayvalue,
                    'isurl' => false,
                    'href' => '',
                ];
            }

            if (isset($optmap[$selected]) && !empty($optmap[$selected]['children'])) {
                foreach ($optmap[$selected]['children'] as $child) {
                    $sub = self::collect_visible_nodes($child, $values, $context, $flatitems);
                    $childnodes = array_merge($childnodes, $sub);
                }
            }

            if ($hide) {
                return $childnodes;
            }

            return [[
                'label' => $label,
                'displayvalue' => $displayvalue,
                'isurl' => false,
                'href' => '',
                'haschildren' => !empty($childnodes),
                'children' => $childnodes,
            ]];
        }

        // Leaf node.
        if ($hide) {
            return [];
        }

        $strval = is_scalar($rawval) ? trim((string)$rawval) : '';
        if ($strval === '') {
            return [];
        }

        $displayvalue = self::format_leaf_display($type, $strval, $isurl, $href);
        $entry = [
            'label' => $label,
            'displayvalue' => $displayvalue,
            'isurl' => $isurl,
            'href' => $href,
            'haschildren' => false,
            'children' => [],
        ];
        $flatitems[] = $entry;

        return [$entry];
    }

    /**
     * Format a leaf value for human-readable display.
     *
     * @param string $type Node type.
     * @param string $value Raw stored string.
     * @param bool $isurl Output flag indicating safe clickable URL.
     * @param string $href Output sanitized URL href.
     * @return string Formatted display text.
     */
    private static function format_leaf_display(string $type, string $value, bool &$isurl, string &$href): string {
        if ($type === 'url') {
            $cleaned = clean_param($value, PARAM_URL);
            if ($cleaned !== '' && preg_match('/^https?:\/\/.+/i', $cleaned)) {
                $isurl = true;
                $href = $cleaned;
            }
            return $value;
        }

        if ($type === 'date') {
            $ts = strtotime($value . ' 00:00:00');
            if ($ts !== false) {
                return userdate($ts, get_string('strftimedatefullshort', 'langconfig'));
            }
            return $value;
        }

        if ($type === 'datetime') {
            $normalized = str_replace('T', ' ', $value);
            $ts = strtotime($normalized);
            if ($ts !== false) {
                return userdate($ts, get_string('strftimedatetimeshort', 'langconfig'));
            }
            return $value;
        }

        return $value;
    }

    /**
     * Map options by ID with formatted labels.
     *
     * @param array $options Option list.
     * @param \context $context Context for format_string().
     * @return array<string, array>
     */
    private static function map_options(array $options, \context $context): array {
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
