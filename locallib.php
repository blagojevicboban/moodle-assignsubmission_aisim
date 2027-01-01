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
 * AI Simulation submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Library class for the AI Simulation submission plugin.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_aisim extends assign_submission_plugin {
    /** @var string Name of the form field holding the serialized submission payload. */
    const FIELD = 'assignsubmission_aisim_data';

    /** @var int Maximum serialized submission size in bytes. */
    const MAX_BYTES = 262144;

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_aisim');
    }

    /**
     * Fetch the submission record from assignsubmission_aisim.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_aisim', ['submission' => $submissionid]);
    }

    /**
     * Validate and count items in the submitted payload.
     *
     * @param string $raw
     * @return array [string $cleanpayload, int $count]
     */
    protected function parse_payload(string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '' || strlen($trimmed) > self::MAX_BYTES) {
            return ['', 0];
        }
        $decoded = json_decode($trimmed, true);
        if (!is_array($decoded) || empty($decoded['simtype']) || !isset($decoded['metrics'])) {
            return ['', 0];
        }
        $params = is_array($decoded['parameters'] ?? null) ? count($decoded['parameters']) : 0;
        return [$trimmed, max(1, $params)];
    }

    /**
     * Validate that an optional extra simulation JSON config is either empty or a JSON object.
     *
     * @param string $value
     * @return bool
     */
    public static function is_valid_simconfig(string $value): bool {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return true;
        }
        $decoded = json_decode($trimmed, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return false;
        }
        return empty($decoded) || !array_is_list($decoded);
    }

    /**
     * Localized list of supported AI simulations.
     *
     * @return array<string, string>
     */
    public static function simtype_options(): array {
        return [
            'confusion_matrix' => get_string('sim_cm', 'assignsubmission_aisim'),
            'gradient_descent' => get_string('sim_gd', 'assignsubmission_aisim'),
            'regression' => get_string('sim_reg', 'assignsubmission_aisim'),
            'knn_tree' => get_string('sim_knn', 'assignsubmission_aisim'),
            'kmeans' => get_string('sim_km', 'assignsubmission_aisim'),
            'neural_network' => get_string('sim_nn', 'assignsubmission_aisim'),
            'convolution' => get_string('sim_conv', 'assignsubmission_aisim'),
            'q_learning' => get_string('sim_ql', 'assignsubmission_aisim'),
            'data_bias' => get_string('sim_db', 'assignsubmission_aisim'),
            'logistic' => get_string('sim_log', 'assignsubmission_aisim'),
            'cross_validation' => get_string('sim_cv', 'assignsubmission_aisim'),
            'data_prep' => get_string('sim_dp', 'assignsubmission_aisim'),
            'rnn' => get_string('sim_rnn', 'assignsubmission_aisim'),
        ];
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        global $PAGE;
        $simtypes = self::simtype_options();
        $mform->addElement('select', 'assignsubmission_aisim_simtype', get_string('simtype', 'assignsubmission_aisim'), $simtypes);
        $mform->addHelpButton('assignsubmission_aisim_simtype', 'simtype', 'assignsubmission_aisim');
        $mform->setDefault('assignsubmission_aisim_simtype', (string) ($this->get_config('simtype') ?: 'confusion_matrix'));
        $mform->hideIf('assignsubmission_aisim_simtype', 'assignsubmission_aisim_enabled', 'notchecked');

        $mform->addElement(
            'text',
            'assignsubmission_aisim_scenario',
            get_string('scenario', 'assignsubmission_aisim'),
            ['size' => 30],
        );
        $mform->setType('assignsubmission_aisim_scenario', PARAM_ALPHANUMEXT);
        $mform->addHelpButton('assignsubmission_aisim_scenario', 'scenario', 'assignsubmission_aisim');
        $mform->setDefault('assignsubmission_aisim_scenario', (string) $this->get_config('scenario'));
        $mform->hideIf('assignsubmission_aisim_scenario', 'assignsubmission_aisim_enabled', 'notchecked');

        $mform->addElement(
            'textarea',
            'assignsubmission_aisim_simconfig',
            get_string('simconfig', 'assignsubmission_aisim'),
            ['rows' => 3, 'cols' => 50]
        );
        $mform->setType('assignsubmission_aisim_simconfig', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_aisim_simconfig', 'simconfig', 'assignsubmission_aisim');
        $mform->setDefault('assignsubmission_aisim_simconfig', (string) $this->get_config('simconfig'));
        $mform->addRule(
            'assignsubmission_aisim_simconfig',
            get_string('error_invalidjson', 'assignsubmission_aisim'),
            'callback',
            [self::class, 'is_valid_simconfig'],
            'server'
        );
        $mform->hideIf('assignsubmission_aisim_simconfig', 'assignsubmission_aisim_enabled', 'notchecked');
        $PAGE->requires->js_call_amd('assignsubmission_aisim/settings-lazy', 'init');
    }

    /**
     * Save the settings for the AI Simulation submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('simtype', (string) ($data->assignsubmission_aisim_simtype ?? 'confusion_matrix'));
        $this->set_config('scenario', trim((string) ($data->assignsubmission_aisim_scenario ?? '')));
        $this->set_config('simconfig', trim((string) ($data->assignsubmission_aisim_simconfig ?? '')));
        return true;
    }

    /**
     * Add form elements for the student submission editor.
     *
     * @param mixed $submission
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        global $PAGE;
        $stored = '';
        if ($submission) {
            $rec = $this->get_record((int) $submission->id);
            if ($rec && !empty($rec->payload)) {
                $stored = (string) $rec->payload;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_aisim_editor_' . ($submission ? (int) $submission->id : 0);
        $mform->addElement(
            'static',
            'assignsubmission_aisim_host',
            get_string('submissionlabel', 'assignsubmission_aisim'),
            html_writer::div('', 'assignsubmission_aisim_container', [
                'id' => $hostid,
                'data-settings' => json_encode([
                    'simtype' => (string) ($this->get_config('simtype') ?: 'confusion_matrix'),
                    'scenario' => (string) $this->get_config('scenario'),
                    'simconfig' => (string) $this->get_config('simconfig'),
                ]),
            ])
        );
        $PAGE->requires->js_call_amd('assignsubmission_aisim/editor', 'initEditor', [$hostid, self::FIELD]);
        return true;
    }

    /**
     * Save the student's submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $raw = (string) ($data->{self::FIELD} ?? '');
        if (strlen(trim($raw)) > self::MAX_BYTES) {
            $this->set_error(get_string('error_toolarge', 'assignsubmission_aisim', (int) (self::MAX_BYTES / 1024)));
            return false;
        }
        [$payload, $count] = $this->parse_payload($raw);
        $existing = $this->get_record((int) $submission->id);
        if ($existing) {
            $existing->payload = $payload;
            $existing->summarycount = $count;
            return $DB->update_record('assignsubmission_aisim', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'payload' => $payload,
            'summarycount' => $count,
        ];
        return $DB->insert_record('assignsubmission_aisim', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the full interactive view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload) || (int) $rec->summarycount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summarycount', 'assignsubmission_aisim', (int) $rec->summarycount);
    }

    /**
     * Full interactive view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload)) {
            return '';
        }
        $hostid = 'assignsubmission_aisim_view_' . (int) $submission->id;
        $PAGE->requires->js_call_amd('assignsubmission_aisim/editor', 'initViewer', [$hostid]);
        return html_writer::div('', 'assignsubmission_aisim_container', [
                'id' => $hostid,
                'data-payload' => (string) $rec->payload,
                'data-settings' => json_encode([
                    'simtype' => (string) ($this->get_config('simtype') ?: 'confusion_matrix'),
                    'scenario' => (string) $this->get_config('scenario'),
                    'simconfig' => (string) $this->get_config('simconfig'),
                ]),
            ]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_record((int) $submission->id);
        return !$rec || empty($rec->payload) || (int) $rec->summarycount === 0;
    }

    /**
     * Copy submission data to a new attempt.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $rec = $this->get_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_aisim', $rec);
        }
        return true;
    }

    /**
     * Remove a single submission record.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        $DB->delete_records('assignsubmission_aisim', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_aisim', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
