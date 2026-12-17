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
 * PHPUnit tests for customfield_conditional\privacy\provider.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\privacy;

use core_customfield\data_controller as core_data_controller;
use core_privacy\local\request\writer;
use core_privacy\tests\provider_testcase;
use customfield_conditional\local\schema;

/**
 * Privacy provider tests for customfield_conditional.
 *
 * @covers \customfield_conditional\privacy\provider
 */
final class provider_test extends provider_testcase {
    /**
     * Verify null_provider reason string is returned.
     */
    public function test_get_reason(): void {
        $this->assertSame('privacy:metadata', provider::get_reason());
    }

    /**
     * Verify export_customfield_data exports readable plain text for conditional data.
     */
    public function test_export_customfield_data(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();
        $presets = schema::get_presets();

        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'type' => 'conditional',
            'shortname' => 'delivery',
            'name' => 'Delivery',
            'configdata' => [
                'displaymode' => 'breadcrumb',
                'schema' => json_encode($presets[0]['schema']),
            ],
        ]);

        $data = core_data_controller::create(0, (object)[
            'instanceid' => $course->id,
            'fieldid' => $field->get('id'),
        ], $field);
        $elementname = $data->get_form_element_name();
        $data->instance_form_save((object)[
            $elementname => json_encode([
                'v' => 1,
                'values' => [
                    'n_delivery' => 'o_online',
                    'n_sync' => 'o_async',
                ],
            ]),
        ]);

        $export = new \stdClass();
        provider::export_customfield_data($data, $export, ['customfields']);
        $exported = writer::with_context($data->get_context())->get_data(['customfields']);
        $this->assertNotEmpty($exported);
        $this->assertStringContainsString('Online', $exported->value);
        $this->assertStringContainsString('Asynchronous', $exported->value);
    }
}
