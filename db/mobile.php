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
 * Moodle App Site Plugin definition for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$addons = [
    'customfield_conditional' => [
        'handlers' => [
            'courseinfo' => [
                'delegate' => 'CoreCourseOptionsDelegate',
                'method' => 'mobile_course_view',
                'displaydata' => [
                    'title' => 'mobilecourseinfo',
                    'class' => 'customfield-conditional-tab',
                ],
                'priority' => 100,
            ],
        ],
        'styles' => [
            'url' => $CFG->wwwroot . '/customfield/field/conditional/mobile/styles.css',
            'version' => 1,
        ],
        'lang' => [
            ['mobilecourseinfo', 'customfield_conditional'],
            ['mobilenoconditionalfields', 'customfield_conditional'],
        ],
    ],
];
