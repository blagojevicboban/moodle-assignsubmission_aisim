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
 * English strings for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'AI Simulation';
$string['enabled_help'] = 'If enabled, students can configure and run an interactive AI/ML simulation as their assignment submission.';
$string['error_invalidjson'] = 'Extra simulation JSON must be a valid JSON object.';
$string['error_toolarge'] = 'The submitted AI simulation data is too large (maximum {$a} KB).';
$string['pluginname'] = 'AI Simulation';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:payloadpurpose'] = 'The AI Simulation data submitted by the student.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:summarycountpurpose'] = 'Number of items in the submitted work.';
$string['privacy:metadata:tablepurpose'] = 'Stores the AI Simulation work submitted for each assignment attempt.';
$string['scenario'] = 'Scenario / dataset';
$string['scenario_help'] = 'Optional scenario, dataset, map or image identifier for the chosen simulation.';
$string['sim_cm'] = 'Confusion Matrix & Classification Threshold';
$string['sim_conv'] = 'Convolution & Image Filters';
$string['sim_cv'] = 'Cross-Validation';
$string['sim_db'] = 'Data Split & Bias';
$string['sim_dp'] = 'Data Preparation (EDA)';
$string['sim_gd'] = 'Gradient Descent Optimization';
$string['sim_km'] = 'K-Means Clustering';
$string['sim_knn'] = 'Decision Boundaries (k-NN & Decision Tree)';
$string['sim_log'] = 'Logistic Regression';
$string['sim_nn'] = 'Perceptron & Neural Network';
$string['sim_ql'] = 'Reinforcement Learning (Q-learning)';
$string['sim_reg'] = 'Polynomial Regression & Regularization';
$string['sim_rnn'] = 'Recurrent Neural Network (RNN)';
$string['simconfig'] = 'Extra simulation JSON';
$string['simconfig_help'] = 'Optional JSON object with additional simulation options (for example {"target":"sobelx"}).';
$string['simtype'] = 'Simulation type';
$string['simtype_help'] = 'Choose which interactive AI/ML simulation students work with in this assignment.';
$string['submissionlabel'] = 'AI Simulation';
$string['summarycount'] = '{$a} parameters';
