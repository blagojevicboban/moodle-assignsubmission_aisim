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
 * Portuguese strings for assignsubmission_aisim.
 *
 * @package    assignsubmission_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Ativado por predefinição';
$string['default_help'] = 'Se ativado, este método de submissão ficará ativo por predefinição para todos os novos trabalhos.';
$string['enabled'] = 'Simulação de IA';
$string['enabled_help'] = 'Se ativado, os alunos podem configurar e executar uma simulação interativa de IA/ML como submissão de trabalho.';
$string['error_invalidjson'] = 'O JSON adicional da simulação tem de ser um objeto JSON válido.';
$string['error_toolarge'] = 'Os dados da simulação de IA submetidos são demasiado grandes (máximo {$a} KB).';
$string['pluginname'] = 'Simulação de IA';
$string['privacy:metadata:assignmentid'] = 'ID do trabalho.';
$string['privacy:metadata:payloadpurpose'] = 'Os dados da Simulação de IA submetidos pelo aluno.';
$string['privacy:metadata:submissionpurpose'] = 'O ID da submissão que associa os registos ao utilizador.';
$string['privacy:metadata:summarycountpurpose'] = 'Número de itens no trabalho submetido.';
$string['privacy:metadata:tablepurpose'] = 'Armazena o trabalho de Simulação de IA submetido em cada tentativa.';
$string['scenario'] = 'Cenário / conjunto de dados';
$string['scenario_help'] = 'Identificador opcional de cenário, conjunto de dados, mapa ou imagem para a simulação escolhida.';
$string['sim_cm'] = 'Matriz de confusão e limiar de decisão';
$string['sim_conv'] = 'Convolução e filtros de imagem';
$string['sim_cv'] = 'Validação cruzada';
$string['sim_db'] = 'Divisão de dados e viés';
$string['sim_dp'] = 'Preparação de dados (EDA)';
$string['sim_gd'] = 'Otimização por descida do gradiente';
$string['sim_km'] = 'Agrupamento K-Means';
$string['sim_knn'] = 'Fronteiras de decisão (k-NN e árvore de decisão)';
$string['sim_log'] = 'Regressão logística';
$string['sim_nn'] = 'Perceptrão e rede neuronal';
$string['sim_ql'] = 'Aprendizagem por reforço (Q-learning)';
$string['sim_reg'] = 'Regressão polinomial e regularização';
$string['sim_rnn'] = 'Rede neuronal recorrente (RNN)';
$string['simconfig'] = 'JSON adicional da simulação';
$string['simconfig_help'] = 'Objeto JSON opcional com opções adicionais da simulação (por exemplo {"target":"sobelx"}).';
$string['simtype'] = 'Tipo de simulação';
$string['simtype_help'] = 'Escolha a simulação interativa de IA/ML com que os alunos trabalham neste trabalho.';
$string['submissionlabel'] = 'Simulação de IA';
$string['summarycount'] = '{$a} parâmetros';
