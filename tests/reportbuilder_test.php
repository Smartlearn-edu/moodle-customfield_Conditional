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
 * PHPUnit tests for Report Builder integration with customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use core_course\reportbuilder\datasource\courses;
use core_customfield\data_controller as core_data_controller;
use core_reportbuilder\local\filters\text;
use core_reportbuilder_generator;
use core_reportbuilder_testcase;
use customfield_conditional\local\schema;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once("{$CFG->dirroot}/reportbuilder/tests/helpers.php");

/**
 * Report Builder tests for customfield_conditional columns and filters.
 *
 * @covers \customfield_conditional\data_controller
 */
final class reportbuilder_test extends core_reportbuilder_testcase {
    /**
     * Verify Report Builder exposes conditional customfield column and filters by embedded summary.
     */
    public function test_reportbuilder_column_and_filter(): void {
        $this->resetAfterTest();

        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $cfgenerator->create_category();
        $presets = schema::get_presets();

        $field = $cfgenerator->create_field([
            'categoryid' => $category->get('id'),
            'type' => 'conditional',
            'shortname' => 'delivery',
            'name' => 'Delivery mode',
            'configdata' => [
                'displaymode' => 'breadcrumb',
                'schema' => json_encode($presets[0]['schema']),
            ],
        ]);

        $c1 = $this->getDataGenerator()->create_course(['fullname' => 'Online Course', 'shortname' => 'ONL1']);
        $c2 = $this->getDataGenerator()->create_course(['fullname' => 'Offline Course', 'shortname' => 'OFF1']);

        $d1 = core_data_controller::create(0, (object)['instanceid' => $c1->id, 'fieldid' => $field->get('id')], $field);
        $d1->instance_form_save((object)[
            $d1->get_form_element_name() => json_encode([
                'v' => 1,
                'values' => [
                    'n_delivery' => 'o_online',
                    'n_sync' => 'o_sync',
                    'n_platform' => 'Google Meet',
                ],
            ]),
        ]);

        $d2 = core_data_controller::create(0, (object)['instanceid' => $c2->id, 'fieldid' => $field->get('id')], $field);
        $d2->instance_form_save((object)[
            $d2->get_form_element_name() => json_encode([
                'v' => 1,
                'values' => [
                    'n_delivery' => 'o_offline',
                    'n_place' => 'Room 204',
                    'n_time' => '10:00',
                ],
            ]),
        ]);

        /** @var core_reportbuilder_generator $rbgenerator */
        $rbgenerator = $this->getDataGenerator()->get_plugin_generator('core_reportbuilder');
        $report = $rbgenerator->create_report(['name' => 'Courses', 'source' => courses::class, 'default' => 0]);
        $rbgenerator->create_column(['reportid' => $report->get('id'), 'uniqueidentifier' => 'course:shortname']);
        $rbgenerator->create_column(['reportid' => $report->get('id'), 'uniqueidentifier' => 'course:customfield_delivery']);
        $rbgenerator->create_filter(['reportid' => $report->get('id'), 'uniqueidentifier' => 'course:customfield_delivery']);

        $content = $this->get_custom_report_content($report->get('id'), 0, [
            'course:customfield_delivery_operator' => text::CONTAINS,
            'course:customfield_delivery_value' => 'Google Meet',
        ]);

        $this->assertCount(1, $content);
        $row = reset($content);
        $this->assertSame('ONL1', $row['c0_shortname']);
        $this->assertStringContainsString('Google Meet', $row['c1_value']);
    }
}
