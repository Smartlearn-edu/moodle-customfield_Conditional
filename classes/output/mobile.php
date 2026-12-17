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
 * Mobile App output class for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\output;

use customfield_conditional\data_controller;

/**
 * Mobile output callbacks for customfield_conditional.
 */
class mobile {
    /**
     * Render conditional course custom fields for the Moodle Mobile App.
     *
     * @param array $args Arguments passed by CoreCourseOptionsDelegate (includes courseid).
     * @return array Mobile site plugin response array.
     */
    public static function mobile_course_view(array $args): array {
        global $OUTPUT;

        $courseid = (int)($args['courseid'] ?? 0);
        $course = get_course($courseid);
        require_login($course, false, null, true, true);

        $handler = \core_customfield\handler::get_handler('core_course', 'course');
        $datas = $handler->get_instance_data($courseid);

        $fields = [];
        foreach ($datas as $data) {
            if (!($data instanceof data_controller)) {
                continue;
            }
            $field = $data->get_field();
            if (!$handler->can_view($field, $courseid)) {
                continue;
            }
            $roots = $data->get_display_tree();
            if (empty($roots)) {
                continue;
            }
            $fields[] = [
                'fieldname' => $field->get_formatted_name(false),
                'roots' => $roots,
            ];
        }

        return [
            'templates' => [
                [
                    'id' => 'main',
                    'html' => $OUTPUT->render_from_template('customfield_conditional/mobileapp/course_view', [
                        'hasfields' => !empty($fields),
                        'fields' => $fields,
                    ]),
                ],
            ],
        ];
    }
}
