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
 * Serbian (Cyrillic) strings for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Укључено подразумевано';
$string['default_help'] = 'Ако је укључено, овај тип предаје биће подразумевано активан за све нове задатке.';
$string['enabled'] = 'AI симулација';
$string['enabled_help'] = 'Ако је укључено, ученици могу да подесе и покрену интерактивну AI/ML симулацију као предају задатка.';
$string['error_invalidjson'] = 'Додатни JSON симулације мора бити исправан JSON објекат.';
$string['error_toolarge'] = 'Послати подаци AI симулације су превелики (највише {$a} KB).';
$string['pluginname'] = 'AI симулација';
$string['privacy:metadata:assignmentid'] = 'ID задатка.';
$string['privacy:metadata:payloadpurpose'] = 'Подаци предаје (AI симулација) које је ученик послао.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује запис са корисником.';
$string['privacy:metadata:summarycountpurpose'] = 'Број ставки у предатом раду.';
$string['privacy:metadata:tablepurpose'] = 'Чува рад (AI симулација) предат за сваки покушај задатка.';
$string['scenario'] = 'Сценарио / скуп података';
$string['scenario_help'] = 'Опциони идентификатор сценарија, скупа података, мапе или слике за изабрану симулацију.';
$string['sim_cm'] = 'Матрица конфузије и праг одлучивања';
$string['sim_conv'] = 'Конволуција и филтери слике';
$string['sim_cv'] = 'Унакрсна валидација';
$string['sim_db'] = 'Подела података и пристрасност';
$string['sim_dp'] = 'Припрема података (EDA)';
$string['sim_gd'] = 'Градијентни спуст (Gradient Descent)';
$string['sim_km'] = 'K-Means кластеровање';
$string['sim_knn'] = 'Границе одлучивања (k-NN и Стабло одлучивања)';
$string['sim_log'] = 'Логистичка регресија';
$string['sim_nn'] = 'Перцептрон и неуронска мрежа';
$string['sim_ql'] = 'Учење поткрепљивањем (Q-learning)';
$string['sim_reg'] = 'Полиномска регресија и регуларизација';
$string['sim_rnn'] = 'Рекурентна неуронска мрежа (RNN)';
$string['simconfig'] = 'Додатни JSON симулације';
$string['simconfig_help'] = 'Опциони JSON објекат са додатним опцијама симулације (нпр. {"target":"sobelx"}).';
$string['simtype'] = 'Тип симулације';
$string['simtype_help'] = 'Изаберите интерактивну AI/ML симулацију са којом ученици раде у овом задатку.';
$string['submissionlabel'] = 'AI симулација';
$string['summarycount'] = '{$a} параметара';
