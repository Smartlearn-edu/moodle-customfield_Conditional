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
 * PHPUnit tests for customfield_conditional\local\schema.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional;

use advanced_testcase;
use context_system;
use customfield_conditional\local\schema;

/**
 * Unit tests for schema parsing, validation, normalization, and presets.
 *
 * @covers \customfield_conditional\local\schema
 */
final class schema_test extends advanced_testcase {
    /**
     * Verify that valid multi-root presets pass strict schema validation.
     */
    public function test_presets_are_valid(): void {
        $this->resetAfterTest();
        $presets = schema::get_presets();
        $this->assertCount(3, $presets);

        foreach ($presets as $preset) {
            $json = json_encode($preset['schema']);
            $result = schema::validate_and_normalize($json);
            $this->assertTrue($result['valid'], implode('; ', $result['errors']));
            $this->assertNotEmpty($result['schema']['nodes']);
        }
    }

    /**
     * Verify invalid JSON, missing root nodes, and duplicate IDs are rejected.
     */
    public function test_invalid_schemas_rejected(): void {
        $this->resetAfterTest();

        $empty = schema::validate_and_normalize('');
        $this->assertFalse($empty['valid']);

        $badjson = schema::validate_and_normalize('{invalid');
        $this->assertFalse($badjson['valid']);

        $noroot = schema::validate_and_normalize(json_encode(['version' => 1, 'nodes' => []]));
        $this->assertFalse($noroot['valid']);

        $dupid = schema::validate_and_normalize(json_encode([
            'version' => 1,
            'nodes' => [
                ['id' => 'dup_1', 'type' => 'text', 'label' => 'First'],
                ['id' => 'dup_1', 'type' => 'text', 'label' => 'Second'],
            ],
        ]));
        $this->assertFalse($dupid['valid']);
        $this->assertNotEmpty($dupid['errors']);
    }

    /**
     * Verify yesno auto-populates yes/no options and leaf nodes strip options.
     */
    public function test_yesno_and_leaf_normalization(): void {
        $this->resetAfterTest();

        $raw = json_encode([
            'version' => 1,
            'nodes' => [
                [
                    'id' => 'n_cert',
                    'type' => 'yesno',
                    'label' => 'Certificate',
                    'options' => [
                        ['id' => 'yes', 'label' => 'Yes', 'children' => []],
                    ],
                ],
                [
                    'id' => 'n_note',
                    'type' => 'text',
                    'label' => 'Note',
                    'options' => [
                        ['id' => 'o_ignored', 'label' => 'Ignored', 'children' => []],
                    ],
                ],
            ],
        ]);

        $res = schema::validate_and_normalize($raw);
        $this->assertTrue($res['valid']);
        $this->assertCount(2, $res['schema']['nodes'][0]['options']);
        $this->assertSame('yes', $res['schema']['nodes'][0]['options'][0]['id']);
        $this->assertSame('no', $res['schema']['nodes'][0]['options'][1]['id']);
        $this->assertEmpty($res['schema']['nodes'][1]['options']);
    }

    /**
     * Verify format_for_context() preserves structure and formats labels.
     */
    public function test_format_for_context(): void {
        $this->resetAfterTest();
        $presets = schema::get_presets();
        $formatted = schema::format_for_context($presets[0]['schema'], context_system::instance());
        $this->assertSame('Delivery mode', $formatted['nodes'][0]['label']);
    }
}
