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
 * Slovak strings for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Predvolene povolené';
$string['default_help'] = 'Ak je nastavené, tento typ odovzdania bude predvolene povolený pre všetky nové zadania.';
$string['enabled'] = 'AI simulácia';
$string['enabled_help'] = 'Ak je povolené, študenti môžu nastaviť a spustiť interaktívnu AI/ML simuláciu ako odovzdanie zadania.';
$string['error_invalidjson'] = 'Dodatočný JSON simulácie musí byť platný JSON objekt.';
$string['error_toolarge'] = 'Odoslané údaje AI simulácie sú príliš veľké (maximálne {$a} KB).';
$string['pluginname'] = 'AI simulácia';
$string['privacy:metadata:assignmentid'] = 'ID zadania.';
$string['privacy:metadata:payloadpurpose'] = 'Údaje AI simulácie odoslané študentom.';
$string['privacy:metadata:submissionpurpose'] = 'ID odovzdania spájajúce záznam s používateľom.';
$string['privacy:metadata:summarycountpurpose'] = 'Počet položiek v odovzdanej práci.';
$string['privacy:metadata:tablepurpose'] = 'Ukladá prácu z AI simulácie odovzdanú pri každom pokuse zadania.';
$string['scenario'] = 'Scenár / súbor údajov';
$string['scenario_help'] = 'Voliteľný identifikátor scenára, súboru údajov, mapy alebo obrázka pre zvolenú simuláciu.';
$string['sim_cm'] = 'Matica zámen a prah rozhodovania';
$string['sim_conv'] = 'Konvolúcia a obrazové filtre';
$string['sim_cv'] = 'Krížová validácia';
$string['sim_db'] = 'Rozdelenie údajov a skreslenie';
$string['sim_dp'] = 'Príprava údajov (EDA)';
$string['sim_gd'] = 'Optimalizácia gradientným zostupom';
$string['sim_km'] = 'K-Means zhlukovanie';
$string['sim_knn'] = 'Rozhodovacie hranice (k-NN a rozhodovací strom)';
$string['sim_log'] = 'Logistická regresia';
$string['sim_nn'] = 'Perceptrón a neurónová sieť';
$string['sim_ql'] = 'Posilňované učenie (Q-learning)';
$string['sim_reg'] = 'Polynomická regresia a regularizácia';
$string['sim_rnn'] = 'Rekurentná neurónová sieť (RNN)';
$string['simconfig'] = 'Dodatočný JSON simulácie';
$string['simconfig_help'] = 'Voliteľný JSON objekt s ďalšími možnosťami simulácie (napr. {"target":"sobelx"}).';
$string['simtype'] = 'Typ simulácie';
$string['simtype_help'] = 'Vyberte interaktívnu AI/ML simuláciu, s ktorou študenti pracujú v tomto zadaní.';
$string['submissionlabel'] = 'AI simulácia';
$string['summarycount'] = '{$a} parametrov';
