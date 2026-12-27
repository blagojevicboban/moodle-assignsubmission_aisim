<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace assignsubmission_aisim;

use assign_submission_aisim;
use assignsubmission_aisim\privacy\provider;
use core_privacy\local\metadata\collection;
use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Unit tests for the AI Simulation assignment submission plugin.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_aisim
 */
final class locallib_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /**
     * Saving, viewing, copying, removing, deleting and oversized payload rejection work as expected.
     */
    public function test_save_copy_remove_and_oversized(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance($course, ['assignsubmission_aisim_enabled' => 1]);
        $plugin = $assign->get_submission_plugin_by_type('aisim');

        $this->setUser($student);
        $submission = $assign->get_user_submission($student->id, true);
        $this->assertTrue($plugin->is_empty($submission));

        // Oversized payload is rejected with a clear error message instead of silently saving empty.
        $padding = str_repeat('a', assign_submission_aisim::MAX_BYTES + 100);
        $toobig = (object) [
            assign_submission_aisim::FIELD => json_encode([
                'simtype' => 'confusion_matrix',
                'metrics' => ['recall' => 0.9],
                'notes' => $padding,
            ]),
        ];
        $this->assertFalse($plugin->save($submission, $toobig));
        $this->assertNotEmpty($plugin->get_error());

        // Valid payload with parameters and metrics is saved and summarised.
        $payload = json_encode([
            'simtype' => 'regression',
            'parameters' => ['degree' => 3, 'lambda' => 0.05],
            'metrics' => ['valMse' => 0.14],
        ]);
        $this->assertTrue($plugin->save($submission, (object) [assign_submission_aisim::FIELD => $payload]));
        $this->assertFalse($plugin->is_empty($submission));

        $showlink = false;
        $summary = $plugin->view_summary($submission, $showlink);
        $this->assertTrue($showlink);
        $this->assertStringContainsString('2', $summary);

        // Copy submission to a new attempt.
        $dest = $assign->get_user_submission($student->id, true, 1);
        $this->assertTrue($plugin->copy_submission($submission, $dest));
        $this->assertFalse($plugin->is_empty($dest));

        // Remove single submission.
        $this->assertTrue($plugin->remove($dest));
        $this->assertTrue($plugin->is_empty($dest));

        // Delete instance removes remaining records.
        $this->assertTrue($plugin->delete_instance());
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * Localized simulation options cover all 13 engines and simconfig JSON validation accepts only objects or empty strings.
     */
    public function test_simtype_options_and_simconfig_validation(): void {
        $options = assign_submission_aisim::simtype_options();
        $this->assertCount(13, $options);
        $this->assertArrayHasKey('confusion_matrix', $options);
        $this->assertArrayHasKey('rnn', $options);

        $this->assertTrue(assign_submission_aisim::is_valid_simconfig(''));
        $this->assertTrue(assign_submission_aisim::is_valid_simconfig('   '));
        $this->assertTrue(assign_submission_aisim::is_valid_simconfig('{}'));
        $this->assertTrue(assign_submission_aisim::is_valid_simconfig('{"target":"sobelx","presets":false}'));
        $this->assertFalse(assign_submission_aisim::is_valid_simconfig('[1, 2, 3]'));
        $this->assertFalse(assign_submission_aisim::is_valid_simconfig('{invalid json'));
    }

    /**
     * Privacy provider describes the assignsubmission_aisim table.
     */
    public function test_privacy_metadata(): void {
        $collection = new collection('assignsubmission_aisim');
        $collection = provider::get_metadata($collection);
        $this->assertNotEmpty($collection->get_collection());
    }
}
