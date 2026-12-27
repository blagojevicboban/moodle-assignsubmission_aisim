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
 * Serbian (Latin) strings for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Uključeno podrazumevano';
$string['default_help'] = 'Ako je uključeno, ovaj tip predaje biće podrazumevano aktivan za sve nove zadatke.';
$string['enabled'] = 'AI simulacija';
$string['enabled_help'] = 'Ako je uključeno, učenici mogu da podese i pokrenu interaktivnu AI/ML simulaciju kao predaju zadatka.';
$string['error_invalidjson'] = 'Dodatni JSON simulacije mora biti ispravan JSON objekat.';
$string['error_toolarge'] = 'Poslati podaci AI simulacije su preveliki (najviše {$a} KB).';
$string['pluginname'] = 'AI simulacija';
$string['privacy:metadata:assignmentid'] = 'ID zadatka.';
$string['privacy:metadata:payloadpurpose'] = 'Podaci predaje (AI simulacija) koje je učenik poslao.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje zapis sa korisnikom.';
$string['privacy:metadata:summarycountpurpose'] = 'Broj stavki u predatom radu.';
$string['privacy:metadata:tablepurpose'] = 'Čuva rad (AI simulacija) predat za svaki pokušaj zadatka.';
$string['scenario'] = 'Scenario / skup podataka';
$string['scenario_help'] = 'Opcioni identifikator scenarija, skupa podataka, mape ili slike za izabranu simulaciju.';
$string['sim_cm'] = 'Matrica konfuzije i prag odlučivanja';
$string['sim_conv'] = 'Konvolucija i filteri slike';
$string['sim_cv'] = 'Unakrsna validacija';
$string['sim_db'] = 'Podela podataka i pristrasnost';
$string['sim_dp'] = 'Priprema podataka (EDA)';
$string['sim_gd'] = 'Gradijentni spust (Gradient Descent)';
$string['sim_km'] = 'K-Means klasterovanje';
$string['sim_knn'] = 'Granice odlučivanja (k-NN i Stablo odlučivanja)';
$string['sim_log'] = 'Logistička regresija';
$string['sim_nn'] = 'Perceptron i neuronska mreža';
$string['sim_ql'] = 'Učenje potkrepljivanjem (Q-learning)';
$string['sim_reg'] = 'Polinomska regresija i regularizacija';
$string['sim_rnn'] = 'Rekurentna neuronska mreža (RNN)';
$string['simconfig'] = 'Dodatni JSON simulacije';
$string['simconfig_help'] = 'Opcioni JSON objekat sa dodatnim opcijama simulacije (npr. {"target":"sobelx"}).';
$string['simtype'] = 'Tip simulacije';
$string['simtype_help'] = 'Izaberite interaktivnu AI/ML simulaciju sa kojom učenici rade u ovom zadatku.';
$string['submissionlabel'] = 'AI simulacija';
$string['summarycount'] = '{$a} parametara';
