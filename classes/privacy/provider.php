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
 * Privacy Subsystem implementation for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\privacy;

use core_customfield\data_controller;
use core_customfield\privacy\customfield_provider;
use core_privacy\local\metadata\null_provider;
use core_privacy\local\request\writer;

/**
 * Privacy Subsystem for customfield_conditional implementing null_provider and customfield_provider.
 */
class provider implements customfield_provider, null_provider {
    /**
     * Get the language string identifier explaining why this plugin stores no personal data of its own.
     *
     * @return string Language string key.
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }

    /**
     * Preprocess data object that is going to be exported.
     *
     * @param data_controller $data Custom field data controller.
     * @param \stdClass $exportdata Base export data object.
     * @param array $subcontext Subcontext path.
     */
    public static function export_customfield_data(data_controller $data, \stdClass $exportdata, array $subcontext) {
        $context = $data->get_context();
        if ($data instanceof \customfield_conditional\data_controller) {
            $exportdata->value = $data->export_plain_text();
        } else {
            $exportdata->value = $data->export_value();
        }
        writer::with_context($context)->export_data($subcontext, $exportdata);
    }

    /**
     * Allows plugins to delete everything they store related to the data.
     *
     * @param string $dataidstest SQL IN test for data IDs.
     * @param array $params SQL parameters.
     * @param array $contextids Context IDs.
     */
    public static function before_delete_data(string $dataidstest, array $params, array $contextids) {
    }

    /**
     * Allows plugins to delete everything they store related to field configuration.
     *
     * @param string $fieldidstest SQL IN test for field IDs.
     * @param array $params SQL parameters.
     * @param array $contextids Context IDs.
     */
    public static function before_delete_fields(string $fieldidstest, array $params, array $contextids) {
    }
}
