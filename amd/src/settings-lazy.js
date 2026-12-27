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
 * Dynamic scenario selector for the assignsubmission_aisim settings form.
 *
 * @module     assignsubmission_aisim/settings-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString, getStrings} from 'core/str';
import {SPECS} from 'filter_aisim/registry-lazy';

/**
 * Load all localized scenario labels from filter_aisim.
 *
 * @returns {Promise<Object>}
 */
const loadScenarioLabels = async() => {
    const keys = [];
    Object.values(SPECS).forEach((spec) => {
        spec.scenarios.forEach(([, key]) => {
            if (!keys.includes(key)) {
                keys.push(key);
            }
        });
    });
    const values = await getStrings(keys.map((key) => ({key, component: 'filter_aisim'})));
    const map = {};
    keys.forEach((key, idx) => {
        map[key] = values[idx];
    });
    return map;
};

/**
 * Populate a select element with the valid scenarios for a simulation type.
 *
 * @param {HTMLSelectElement} select
 * @param {HTMLInputElement} input
 * @param {string} simType
 * @param {Object} labels
 * @param {string} defaultLabel
 * @param {boolean} keepCurrent
 */
const populate = (select, input, simType, labels, defaultLabel, keepCurrent) => {
    const spec = SPECS[simType];
    if (!spec) {
        return;
    }
    const current = keepCurrent ? input.value.trim() : '';
    select.replaceChildren();

    const empty = document.createElement('option');
    empty.value = '';
    empty.textContent = defaultLabel;
    select.append(empty);

    const values = [''];
    spec.scenarios.forEach(([val, key]) => {
        values.push(val);
        const opt = document.createElement('option');
        opt.value = val;
        opt.textContent = `${labels[key] || val} (${val})`;
        select.append(opt);
    });
    if (current && !values.includes(current)) {
        const custom = document.createElement('option');
        custom.value = current;
        custom.textContent = current;
        select.append(custom);
    }
    select.value = current;
    input.value = current;
};

/**
 * Enhance the assignment settings scenario field with a dynamic dropdown.
 */
export const init = async() => {
    const simSelect = document.getElementById('id_assignsubmission_aisim_simtype');
    const scenarioInput = document.getElementById('id_assignsubmission_aisim_scenario');
    if (!simSelect || !scenarioInput || scenarioInput.dataset.aisimPicker) {
        return;
    }
    scenarioInput.dataset.aisimPicker = '1';

    const [labels, defaultLabel] = await Promise.all([
        loadScenarioLabels(),
        getString('default', 'core'),
    ]);
    const picker = document.createElement('select');
    picker.className = 'form-select custom-select';
    // The label of the form field now belongs to the visible list.
    picker.id = `${scenarioInput.id}_picker`;
    const label = document.querySelector(`label[for="${scenarioInput.id}"]`);
    if (label) {
        label.setAttribute('for', picker.id);
    }
    scenarioInput.type = 'hidden';
    scenarioInput.insertAdjacentElement('afterend', picker);

    populate(picker, scenarioInput, simSelect.value, labels, defaultLabel, true);

    picker.addEventListener('change', () => {
        scenarioInput.value = picker.value;
    });
    simSelect.addEventListener('change', () => {
        populate(picker, scenarioInput, simSelect.value, labels, defaultLabel, false);
    });
};
