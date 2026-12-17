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
 * PHPUnit tests for customfield_conditional data_controller and tree_validator.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use advanced_testcase;
use core_customfield\data_controller as core_data_controller;
use customfield_conditional\local\schema;
use customfield_conditional\local\tree_validator;

/**
 * Unit tests for data persistence, validation, pruning, and display modes.
 *
 * @covers \customfield_conditional\data_controller
 * @covers \customfield_conditional\field_controller
 * @covers \customfield_conditional\local\tree_validator
 * @covers \customfield_conditional\local\display_formatter
 */
final class data_controller_test extends advanced_testcase {
    /**
     * Helper to create a course customfield category and conditional field.
     *
     * @param array $schemadata Schema array.
     * @param array $extra Extra configdata properties.
     * @return field_controller
     */
    private function create_conditional_field(array $schemadata, array $extra = []): field_controller {
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();

        $configdata = array_merge([
            'displaymode' => 'breadcrumb',
            'schema' => json_encode($schemadata),
        ], $extra);

        /** @var field_controller $field */
        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'type' => 'conditional',
            'shortname' => $extra['shortname'] ?? 'condfield',
            'name' => $extra['name'] ?? 'Course structure',
            'configdata' => $configdata,
        ]);

        return $field;
    }

    /**
     * Verify active-branch validation, inactive-branch pruning, and conditional requiredness.
     */
    public function test_conditional_required_and_pruning(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $presets = schema::get_presets();
        $combined = $presets[2]['schema']; // Delivery mode + Certificate.
        $field = $this->create_conditional_field($combined);

        /** @var data_controller $data */
        $data = core_data_controller::create(0, (object)[
            'instanceid' => $course->id,
            'fieldid' => $field->get('id'),
        ], $field);
        $elementname = $data->get_form_element_name();

        // Selecting "Online" -> "Synchronous" without required "Platform" must fail validation.
        $invalidpayload = json_encode([
            'v' => 1,
            'values' => [
                'n_delivery' => 'o_online',
                'n_sync' => 'o_sync',
                'n_place' => 'Stale offline venue',
            ],
        ]);
        $errors = $data->instance_form_validation([$elementname => $invalidpayload], []);
        $this->assertArrayHasKey($elementname . '_ui', $errors);

        // Selecting "Online" -> "Asynchronous" should ignore required fields on "Offline" and "Synchronous" branches.
        $validpayload = json_encode([
            'v' => 1,
            'values' => [
                'n_delivery' => 'o_online',
                'n_sync' => 'o_async',
                'n_place' => 'Should be pruned',
                'n_cert' => 'yes',
                'n_fees' => 'o_withfees',
                'n_certtype' => 'o_electronic',
            ],
        ]);
        $errors = $data->instance_form_validation([$elementname => $validpayload], []);
        $this->assertEmpty($errors);

        $data->instance_form_save((object)[$elementname => $validpayload]);

        $parsed = tree_validator::parse_stored_value($data->get('value'));
        $this->assertArrayNotHasKey('n_place', $parsed['values']);
        $this->assertSame('o_async', $parsed['values']['n_sync']);
        $this->assertSame('o_electronic', $parsed['values']['n_certtype']);

        $exported = $data->export_value();
        $this->assertStringContainsString('Online', $exported);
        $this->assertStringContainsString('Asynchronous', $exported);
        $this->assertStringContainsString('Electronic', $exported);
        $this->assertStringNotContainsString('Should be pruned', $exported);
    }

    /**
     * Verify all 3 display modes render cleanly and hideindisplay hides specific nodes.
     */
    public function test_display_modes_and_hideindisplay(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $schemadata = [
            'version' => 1,
            'nodes' => [
                [
                    'id' => 'n_mode',
                    'type' => 'select',
                    'label' => 'Mode',
                    'hideindisplay' => true,
                    'options' => [
                        [
                            'id' => 'o_live',
                            'label' => 'Live',
                            'children' => [
                                [
                                    'id' => 'n_url',
                                    'type' => 'url',
                                    'label' => 'Join link',
                                ],
                                [
                                    'id' => 'n_seats',
                                    'type' => 'number',
                                    'label' => 'Seats',
                                    'constraints' => ['min' => '1', 'max' => '100'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach (['breadcrumb', 'badges', 'list'] as $idx => $mode) {
            $field = $this->create_conditional_field($schemadata, [
                'displaymode' => $mode,
                'shortname' => 'cond_' . $idx,
            ]);
            /** @var data_controller $data */
            $data = core_data_controller::create(0, (object)[
                'instanceid' => $course->id,
                'fieldid' => $field->get('id'),
            ], $field);
            $elementname = $data->get_form_element_name();
            $payload = json_encode([
                'v' => 1,
                'values' => [
                    'n_mode' => 'o_live',
                    'n_url' => 'https://example.com/meet',
                    'n_seats' => '25',
                ],
            ]);
            $data->instance_form_save((object)[$elementname => $payload]);

            $html = $data->export_value();
            $this->assertNotNull($html);
            $this->assertStringContainsString('customfield-conditional-display-' . $mode, $html);
            $this->assertStringNotContainsString('Mode:', $html);
            $this->assertStringContainsString('https://example.com/meet', $html);
            $this->assertStringContainsString('25', $html);
        }
    }

    /**
     * Verify leaf types (url, number, date, time, datetime, multiselect) validation.
     */
    public function test_leaf_and_multiselect_validation(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $schemadata = [
            'version' => 1,
            'nodes' => [
                [
                    'id' => 'n_tags',
                    'type' => 'multiselect',
                    'label' => 'Features',
                    'options' => [
                        ['id' => 'o_rec', 'label' => 'Recorded', 'children' => []],
                        ['id' => 'o_qa', 'label' => 'Live Q&A', 'children' => []],
                    ],
                ],
                ['id' => 'n_num', 'type' => 'number', 'label' => 'Capacity', 'constraints' => ['min' => '5', 'max' => '50']],
                ['id' => 'n_date', 'type' => 'date', 'label' => 'Start date'],
                ['id' => 'n_time', 'type' => 'time', 'label' => 'Start time'],
                ['id' => 'n_dt', 'type' => 'datetime', 'label' => 'Deadline'],
                ['id' => 'n_url', 'type' => 'url', 'label' => 'Website'],
            ],
        ];

        $field = $this->create_conditional_field($schemadata);
        /** @var data_controller $data */
        $data = core_data_controller::create(0, (object)[
            'instanceid' => $course->id,
            'fieldid' => $field->get('id'),
        ], $field);
        $elementname = $data->get_form_element_name();

        $bad = json_encode([
            'v' => 1,
            'values' => [
                'n_num' => '2',
                'n_date' => '2026-02-30',
                'n_time' => '25:99',
                'n_dt' => 'bad',
                'n_url' => 'not-a-url',
            ],
        ]);
        $errors = $data->instance_form_validation([$elementname => $bad], []);
        $this->assertArrayHasKey($elementname . '_ui', $errors);

        $good = json_encode([
            'v' => 1,
            'values' => [
                'n_tags' => ['o_rec', 'o_qa'],
                'n_num' => '20',
                'n_date' => '2026-12-20',
                'n_time' => '14:30',
                'n_dt' => '2026-12-20T14:30',
                'n_url' => 'https://moodle.org',
            ],
        ]);
        $errors = $data->instance_form_validation([$elementname => $good], []);
        $this->assertEmpty($errors);
    }
}
