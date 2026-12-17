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
 * Schema parser, normalizer, validator, and preset provider for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\local;

/**
 * Schema management helper for conditional field trees.
 */
class schema {
    /** @var int Current schema format version. */
    public const SCHEMA_VERSION = 1;

    /** @var string[] Node types that support nested option children. */
    public const BRANCHING_TYPES = ['select', 'radio', 'yesno', 'multiselect'];

    /** @var string[] Leaf input node types without children. */
    public const LEAF_TYPES = ['text', 'textarea', 'number', 'date', 'time', 'datetime', 'url'];

    /** @var string[] All supported node types. */
    public const ALL_TYPES = [
        'select',
        'radio',
        'yesno',
        'multiselect',
        'text',
        'textarea',
        'number',
        'date',
        'time',
        'datetime',
        'url',
    ];

    /** @var string[] Supported course display modes. */
    public const DISPLAY_MODES = ['breadcrumb', 'badges', 'list'];

    /** @var string Default course display mode. */
    public const DEFAULT_DISPLAY_MODE = 'breadcrumb';

    /** @var string Regex pattern for valid node and option identifiers. */
    private const ID_PATTERN = '/^[a-zA-Z0-9_-]{2,40}$/';

    /**
     * Parse a JSON schema string safely without throwing.
     *
     * @param string|null $json Raw JSON schema string.
     * @return array Normalized schema structure ['version' => int, 'nodes' => array].
     */
    public static function parse(?string $json): array {
        $empty = ['version' => self::SCHEMA_VERSION, 'nodes' => []];
        if ($json === null || trim($json) === '') {
            return $empty;
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded) || !isset($decoded['nodes']) || !is_array($decoded['nodes'])) {
            return $empty;
        }

        $seenids = [];
        $errors = [];
        $nodes = self::normalize_node_list($decoded['nodes'], $seenids, $errors, false);

        return [
            'version' => self::SCHEMA_VERSION,
            'nodes' => $nodes,
        ];
    }

    /**
     * Validate and normalize a raw JSON schema string.
     *
     * @param string|null $json Raw JSON schema string.
     * @return array{valid: bool, schema: array, errors: string[]}
     */
    public static function validate_and_normalize(?string $json): array {
        $empty = ['version' => self::SCHEMA_VERSION, 'nodes' => []];
        if ($json === null || trim($json) === '') {
            return [
                'valid' => false,
                'schema' => $empty,
                'errors' => [get_string('errorschemarequired', 'customfield_conditional')],
            ];
        }

        $decoded = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [
                'valid' => false,
                'schema' => $empty,
                'errors' => [get_string('errorinvalidjson', 'customfield_conditional', json_last_error_msg())],
            ];
        }

        if (empty($decoded['nodes']) || !is_array($decoded['nodes'])) {
            return [
                'valid' => false,
                'schema' => $empty,
                'errors' => [get_string('errorschemarootmissing', 'customfield_conditional')],
            ];
        }

        $seenids = [];
        $errors = [];
        $nodes = self::normalize_node_list($decoded['nodes'], $seenids, $errors, true);

        return [
            'valid' => empty($errors),
            'schema' => [
                'version' => self::SCHEMA_VERSION,
                'nodes' => $nodes,
            ],
            'errors' => $errors,
        ];
    }

    /**
     * Recursively normalize and optionally validate a list of schema nodes.
     *
     * @param array $rawnodes Raw node array.
     * @param array $seenids Map of already-seen node IDs across the forest.
     * @param array $errors Collected validation errors.
     * @param bool $strict Whether to enforce strict validation errors.
     * @return array Normalized nodes.
     */
    private static function normalize_node_list(array $rawnodes, array &$seenids, array &$errors, bool $strict): array {
        $result = [];

        foreach ($rawnodes as $rawnode) {
            if (!is_array($rawnode)) {
                continue;
            }

            $id = trim((string)($rawnode['id'] ?? ''));
            if (!preg_match(self::ID_PATTERN, $id)) {
                if ($strict) {
                    $errors[] = get_string('errorinvalidid', 'customfield_conditional', $id);
                }
                continue;
            }

            if (isset($seenids[$id])) {
                if ($strict) {
                    $errors[] = get_string('errorduplicateid', 'customfield_conditional', $id);
                }
                continue;
            }
            $seenids[$id] = true;

            $type = trim((string)($rawnode['type'] ?? ''));
            if (!in_array($type, self::ALL_TYPES, true)) {
                if ($strict) {
                    $errors[] = get_string('errorinvalidtype', 'customfield_conditional', $type);
                }
                continue;
            }

            $label = trim((string)($rawnode['label'] ?? ''));
            if ($label === '' && $strict) {
                $errors[] = get_string('errorrequirednode', 'customfield_conditional', $id);
            }

            $node = [
                'id' => $id,
                'type' => $type,
                'label' => $label,
                'required' => !empty($rawnode['required']),
                'default' => self::normalize_default($rawnode['default'] ?? '', $type),
                'placeholder' => trim((string)($rawnode['placeholder'] ?? '')),
                'helptext' => trim((string)($rawnode['helptext'] ?? '')),
                'hideindisplay' => !empty($rawnode['hideindisplay']),
                'constraints' => self::normalize_constraints($rawnode['constraints'] ?? [], $type),
                'options' => [],
            ];

            if (in_array($type, self::BRANCHING_TYPES, true)) {
                $rawoptions = is_array($rawnode['options'] ?? null) ? $rawnode['options'] : [];
                $node['options'] = self::normalize_options(
                    $rawoptions,
                    $type,
                    $label !== '' ? $label : $id,
                    $seenids,
                    $errors,
                    $strict
                );
            }

            $result[] = $node;
        }

        return $result;
    }

    /**
     * Normalize options for a branching node.
     *
     * @param array $rawoptions Raw option entries.
     * @param string $type Parent node type.
     * @param string $nodelabel Parent node label for error reporting.
     * @param array $seenids Global node ID registry.
     * @param array $errors Error accumulator.
     * @param bool $strict Whether to enforce strict validation.
     * @return array Normalized options.
     */
    private static function normalize_options(
        array $rawoptions,
        string $type,
        string $nodelabel,
        array &$seenids,
        array &$errors,
        bool $strict
    ): array {
        if ($type === 'yesno') {
            return self::normalize_yesno_options($rawoptions, $seenids, $errors, $strict);
        }

        $options = [];
        $seenoptionids = [];

        foreach ($rawoptions as $rawoption) {
            if (!is_array($rawoption)) {
                continue;
            }

            $optid = trim((string)($rawoption['id'] ?? ''));
            if (!preg_match(self::ID_PATTERN, $optid)) {
                if ($strict) {
                    $errors[] = get_string('errorinvalidid', 'customfield_conditional', $optid);
                }
                continue;
            }

            if (isset($seenoptionids[$optid])) {
                if ($strict) {
                    $errors[] = get_string('errorduplicateid', 'customfield_conditional', $optid);
                }
                continue;
            }
            $seenoptionids[$optid] = true;

            $optlabel = trim((string)($rawoption['label'] ?? ''));
            if ($optlabel === '' && $strict) {
                $errors[] = get_string('erroroptionlabelless', 'customfield_conditional', $nodelabel);
            }

            $rawchildren = is_array($rawoption['children'] ?? null) ? $rawoption['children'] : [];
            $options[] = [
                'id' => $optid,
                'label' => $optlabel,
                'children' => self::normalize_node_list($rawchildren, $seenids, $errors, $strict),
            ];
        }

        if (empty($options) && $strict) {
            $errors[] = get_string('errorbranchingneedsoptions', 'customfield_conditional', $nodelabel);
        }

        return $options;
    }

    /**
     * Normalize yes/no options to always contain 'yes' and 'no' branches.
     *
     * @param array $rawoptions Raw options array.
     * @param array $seenids Global node ID registry.
     * @param array $errors Error accumulator.
     * @param bool $strict Whether to enforce strict validation.
     * @return array Two-element array with 'yes' and 'no' option definitions.
     */
    private static function normalize_yesno_options(
        array $rawoptions,
        array &$seenids,
        array &$errors,
        bool $strict
    ): array {
        $byid = [];
        foreach ($rawoptions as $rawoption) {
            if (is_array($rawoption) && isset($rawoption['id'])) {
                $id = trim((string)$rawoption['id']);
                if ($id === 'yes' || $id === 'no') {
                    $byid[$id] = $rawoption;
                }
            }
        }

        $yesraw = $byid['yes'] ?? [];
        $noraw = $byid['no'] ?? [];

        $yeslabel = trim((string)($yesraw['label'] ?? ''));
        $nolabel = trim((string)($noraw['label'] ?? ''));

        $yeschildren = is_array($yesraw['children'] ?? null) ? $yesraw['children'] : [];
        $nochildren = is_array($noraw['children'] ?? null) ? $noraw['children'] : [];

        return [
            [
                'id' => 'yes',
                'label' => $yeslabel !== '' ? $yeslabel : get_string('yesno_yes', 'customfield_conditional'),
                'children' => self::normalize_node_list($yeschildren, $seenids, $errors, $strict),
            ],
            [
                'id' => 'no',
                'label' => $nolabel !== '' ? $nolabel : get_string('yesno_no', 'customfield_conditional'),
                'children' => self::normalize_node_list($nochildren, $seenids, $errors, $strict),
            ],
        ];
    }

    /**
     * Normalize default value according to node type.
     *
     * @param mixed $default Raw default value.
     * @param string $type Node type.
     * @return string|array Normalized default.
     */
    private static function normalize_default($default, string $type) {
        if ($type === 'multiselect') {
            if (!is_array($default)) {
                return [];
            }
            $clean = [];
            foreach ($default as $item) {
                $val = trim((string)$item);
                if ($val !== '') {
                    $clean[] = $val;
                }
            }
            return array_values(array_unique($clean));
        }

        return is_scalar($default) ? trim((string)$default) : '';
    }

    /**
     * Normalize type-specific constraints.
     *
     * @param mixed $rawconstraints Raw constraints array.
     * @param string $type Node type.
     * @return array Normalized constraints.
     */
    private static function normalize_constraints($rawconstraints, string $type): array {
        if (!is_array($rawconstraints)) {
            return [];
        }

        $constraints = [];
        if ($type === 'number') {
            if (isset($rawconstraints['min']) && $rawconstraints['min'] !== '' && is_numeric($rawconstraints['min'])) {
                $constraints['min'] = (string)$rawconstraints['min'];
            }
            if (isset($rawconstraints['max']) && $rawconstraints['max'] !== '' && is_numeric($rawconstraints['max'])) {
                $constraints['max'] = (string)$rawconstraints['max'];
            }
            if (isset($rawconstraints['step']) && $rawconstraints['step'] !== '' && is_numeric($rawconstraints['step'])) {
                $constraints['step'] = (string)$rawconstraints['step'];
            }
        } else if ($type === 'text' || $type === 'textarea' || $type === 'url') {
            if (!empty($rawconstraints['maxlength']) && (int)$rawconstraints['maxlength'] > 0) {
                $constraints['maxlength'] = (int)$rawconstraints['maxlength'];
            }
            if ($type === 'textarea' && !empty($rawconstraints['rows']) && (int)$rawconstraints['rows'] > 0) {
                $constraints['rows'] = min(20, max(2, (int)$rawconstraints['rows']));
            }
        }

        return $constraints;
    }

    /**
     * Apply format_string() across all labels, placeholders, and helptext for multilang support.
     *
     * @param array $schema Normalized schema array.
     * @param \context $context Target Moodle context.
     * @return array Formatted schema array.
     */
    public static function format_for_context(array $schema, \context $context): array {
        $nodes = is_array($schema['nodes'] ?? null) ? $schema['nodes'] : [];
        return [
            'version' => (int)($schema['version'] ?? self::SCHEMA_VERSION),
            'nodes' => self::format_node_list($nodes, $context),
        ];
    }

    /**
     * Recursively format a list of nodes for a Moodle context.
     *
     * @param array $nodes Node list.
     * @param \context $context Context for format_string().
     * @return array Formatted nodes.
     */
    private static function format_node_list(array $nodes, \context $context): array {
        $options = ['context' => $context, 'escape' => false];
        $formatted = [];

        foreach ($nodes as $node) {
            $node['label'] = format_string($node['label'] ?? '', true, $options);
            if (!empty($node['placeholder'])) {
                $node['placeholder'] = format_string($node['placeholder'], true, $options);
            }
            if (!empty($node['helptext'])) {
                $node['helptext'] = format_string($node['helptext'], true, $options);
            }
            if (!empty($node['options']) && is_array($node['options'])) {
                foreach ($node['options'] as $idx => $opt) {
                    $node['options'][$idx]['label'] = format_string($opt['label'] ?? '', true, $options);
                    $children = is_array($opt['children'] ?? null) ? $opt['children'] : [];
                    $node['options'][$idx]['children'] = self::format_node_list($children, $context);
                }
            }
            $formatted[] = $node;
        }

        return $formatted;
    }

    /**
     * Return starter schema presets for the admin builder UI.
     *
     * @return array List of preset definitions ['key' => string, 'label' => string, 'schema' => array].
     */
    public static function get_presets(): array {
        $deliverynodes = [
            [
                'id' => 'n_delivery',
                'type' => 'select',
                'label' => get_string('preset_node_deliverymode', 'customfield_conditional'),
                'required' => true,
                'default' => '',
                'placeholder' => '',
                'helptext' => '',
                'hideindisplay' => false,
                'constraints' => [],
                'options' => [
                    [
                        'id' => 'o_online',
                        'label' => get_string('preset_opt_online', 'customfield_conditional'),
                        'children' => [
                            [
                                'id' => 'n_sync',
                                'type' => 'radio',
                                'label' => get_string('preset_node_sessiontype', 'customfield_conditional'),
                                'required' => true,
                                'default' => '',
                                'placeholder' => '',
                                'helptext' => '',
                                'hideindisplay' => false,
                                'constraints' => [],
                                'options' => [
                                    [
                                        'id' => 'o_sync',
                                        'label' => get_string('preset_opt_synchronous', 'customfield_conditional'),
                                        'children' => [
                                            [
                                                'id' => 'n_platform',
                                                'type' => 'text',
                                                'label' => get_string('preset_node_platform', 'customfield_conditional'),
                                                'required' => true,
                                                'default' => get_string('preset_default_platform', 'customfield_conditional'),
                                                'placeholder' => get_string(
                                                    'preset_placeholder_platform',
                                                    'customfield_conditional'
                                                ),
                                                'helptext' => '',
                                                'hideindisplay' => false,
                                                'constraints' => [],
                                                'options' => [],
                                            ],
                                            [
                                                'id' => 'n_meetingurl',
                                                'type' => 'url',
                                                'label' => get_string('preset_node_meetinglink', 'customfield_conditional'),
                                                'required' => false,
                                                'default' => '',
                                                'placeholder' => get_string(
                                                    'preset_placeholder_meetinglink',
                                                    'customfield_conditional'
                                                ),
                                                'helptext' => '',
                                                'hideindisplay' => false,
                                                'constraints' => [],
                                                'options' => [],
                                            ],
                                        ],
                                    ],
                                    [
                                        'id' => 'o_async',
                                        'label' => get_string('preset_opt_asynchronous', 'customfield_conditional'),
                                        'children' => [],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => 'o_offline',
                        'label' => get_string('preset_opt_offline', 'customfield_conditional'),
                        'children' => [
                            [
                                'id' => 'n_place',
                                'type' => 'text',
                                'label' => get_string('preset_node_place', 'customfield_conditional'),
                                'required' => true,
                                'default' => '',
                                'placeholder' => get_string('preset_placeholder_place', 'customfield_conditional'),
                                'helptext' => '',
                                'hideindisplay' => false,
                                'constraints' => [],
                                'options' => [],
                            ],
                            [
                                'id' => 'n_time',
                                'type' => 'time',
                                'label' => get_string('preset_node_sessiontime', 'customfield_conditional'),
                                'required' => true,
                                'default' => '',
                                'placeholder' => '',
                                'helptext' => '',
                                'hideindisplay' => false,
                                'constraints' => [],
                                'options' => [],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $certificatenodes = [
            [
                'id' => 'n_cert',
                'type' => 'yesno',
                'label' => get_string('preset_node_certificate', 'customfield_conditional'),
                'required' => false,
                'default' => '',
                'placeholder' => '',
                'helptext' => '',
                'hideindisplay' => false,
                'constraints' => [],
                'options' => [
                    [
                        'id' => 'yes',
                        'label' => get_string('yesno_yes', 'customfield_conditional'),
                        'children' => [
                            [
                                'id' => 'n_fees',
                                'type' => 'select',
                                'label' => get_string('preset_node_certfees', 'customfield_conditional'),
                                'required' => true,
                                'default' => '',
                                'placeholder' => '',
                                'helptext' => '',
                                'hideindisplay' => false,
                                'constraints' => [],
                                'options' => [
                                    [
                                        'id' => 'o_withfees',
                                        'label' => get_string('preset_opt_withfees', 'customfield_conditional'),
                                        'children' => [
                                            [
                                                'id' => 'n_certtype',
                                                'type' => 'radio',
                                                'label' => get_string('preset_node_certformat', 'customfield_conditional'),
                                                'required' => true,
                                                'default' => '',
                                                'placeholder' => '',
                                                'helptext' => '',
                                                'hideindisplay' => false,
                                                'constraints' => [],
                                                'options' => [
                                                    [
                                                        'id' => 'o_electronic',
                                                        'label' => get_string(
                                                            'preset_opt_electronic',
                                                            'customfield_conditional'
                                                        ),
                                                        'children' => [],
                                                    ],
                                                    [
                                                        'id' => 'o_paper',
                                                        'label' => get_string('preset_opt_paper', 'customfield_conditional'),
                                                        'children' => [],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'id' => 'o_free',
                                        'label' => get_string('preset_opt_free', 'customfield_conditional'),
                                        'children' => [],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => 'no',
                        'label' => get_string('yesno_no', 'customfield_conditional'),
                        'children' => [],
                    ],
                ],
            ],
        ];

        return [
            [
                'key' => 'delivery',
                'label' => get_string('preset_delivery', 'customfield_conditional'),
                'schema' => ['version' => self::SCHEMA_VERSION, 'nodes' => $deliverynodes],
            ],
            [
                'key' => 'certificate',
                'label' => get_string('preset_certificate', 'customfield_conditional'),
                'schema' => ['version' => self::SCHEMA_VERSION, 'nodes' => $certificatenodes],
            ],
            [
                'key' => 'combined',
                'label' => get_string('preset_combined', 'customfield_conditional'),
                'schema' => [
                    'version' => self::SCHEMA_VERSION,
                    'nodes' => array_merge($deliverynodes, $certificatenodes),
                ],
            ],
        ];
    }
}
