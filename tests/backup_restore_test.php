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
 * PHPUnit backup and restore tests for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use advanced_testcase;
use backup;
use backup_controller;
use core_customfield\data_controller as core_data_controller;
use core_customfield\handler;
use customfield_conditional\local\schema;
use restore_controller;
use restore_dbops;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

/**
 * Backup and restore round-trip tests for conditional custom fields.
 *
 * @covers \customfield_conditional\data_controller
 */
final class backup_restore_test extends advanced_testcase {
    /**
     * Verify course backup and restore preserves conditional custom field data.
     */
    public function test_course_backup_and_restore(): void {
        global $USER;

        $this->resetAfterTest();
        $this->setAdminUser();

        $cfgenerator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $cfgenerator->create_category();
        $presets = schema::get_presets();

        $field = $cfgenerator->create_field([
            'categoryid' => $category->get('id'),
            'type' => 'conditional',
            'shortname' => 'combined',
            'name' => 'Combined details',
            'configdata' => [
                'displaymode' => 'list',
                'schema' => json_encode($presets[2]['schema']),
            ],
        ]);

        $course = $this->getDataGenerator()->create_course();
        $data = core_data_controller::create(0, (object)[
            'instanceid' => $course->id,
            'fieldid' => $field->get('id'),
        ], $field);
        $data->instance_form_save((object)[
            $data->get_form_element_name() => json_encode([
                'v' => 1,
                'values' => [
                    'n_delivery' => 'o_online',
                    'n_sync' => 'o_sync',
                    'n_platform' => 'Google Meet',
                    'n_cert' => 'yes',
                    'n_fees' => 'o_withfees',
                    'n_certtype' => 'o_electronic',
                ],
            ]),
        ]);

        // Backup course.
        $bc = new backup_controller(
            backup::TYPE_1COURSE,
            $course->id,
            backup::FORMAT_MOODLE,
            backup::INTERACTIVE_NO,
            backup::MODE_GENERAL,
            $USER->id
        );
        $backupid = $bc->get_backupid();
        $bc->execute_plan();
        $bc->destroy();

        // Restore into a new course.
        $newcourseid = restore_dbops::create_new_course('Restored', 'REST1', $course->category);
        $rc = new restore_controller(
            $backupid,
            $newcourseid,
            backup::INTERACTIVE_NO,
            backup::MODE_GENERAL,
            $USER->id,
            backup::TARGET_NEW_COURSE
        );
        $rc->execute_precheck();
        $rc->execute_plan();
        $rc->destroy();

        $coursehandler = handler::get_handler('core_course', 'course');
        $restoreddata = $coursehandler->get_instance_data($newcourseid);
        $this->assertNotEmpty($restoreddata);

        $found = false;
        foreach ($restoreddata as $item) {
            if ($item->get_field()->get('id') == $field->get('id')) {
                $found = true;
                $exported = $item->export_value();
                $this->assertStringContainsString('Google Meet', $exported);
                $this->assertStringContainsString('Electronic', $exported);
            }
        }
        $this->assertTrue($found);
    }
}
