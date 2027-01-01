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
 * AI Simulation assignment submission editor and read-only viewer.
 *
 * Thin entry point that delegates to filter_aisim/registry-lazy so only the required simulation engine is loaded.
 *
 * @module     assignsubmission_aisim/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';

/**
 * Read the settings that PHP left on the element: js_call_amd is only for short arguments.
 *
 * @param {HTMLElement} host
 * @returns {Object}
 */
const readSettings = (host) => JSON.parse(host.dataset.settings || '{}');

/**
 * Resolve the simulation type key from saved state or teacher config.
 *
 * @param {Object|null} saved
 * @param {Object} config
 * @returns {string}
 */
const resolveSimType = (saved, config) => {
    if (saved && saved.simtype) {
        return saved.simtype;
    }
    if (config && config.simtype) {
        return config.simtype;
    }
    return 'confusion_matrix';
};

/**
 * Mount the interactive AI Simulation editor inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 */
export const initEditor = (hostId, fieldName) => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const config = readSettings(host);
    import('filter_aisim/registry-lazy')
        .then(({mountSimulation, safeParse}) => {
            const saved = safeParse(input.value);
            const simType = resolveSimType(saved, config);
            return mountSimulation(host, simType, config, saved, {
                readonly: false,
                onChange: (state) => {
                    const json = JSON.stringify(state);
                    if (input.value !== json) {
                        input.value = json;
                        input.dispatchEvent(new Event('change', {bubbles: false}));
                    }
                },
            });
        })
        .catch(Notification.exception);
};

/**
 * Mount the read-only AI Simulation viewer for grading and review.
 *
 * @param {string} hostId element with data-payload and data-settings
 */
export const initViewer = (hostId) => {
    const host = document.getElementById(hostId);
    if (!host) {
        return;
    }
    const config = readSettings(host);
    import('filter_aisim/registry-lazy')
        .then(({mountSimulation, safeParse}) => {
            const saved = safeParse(host.dataset.payload);
            if (!saved) {
                return null;
            }
            const simType = resolveSimType(saved, config);
            return mountSimulation(host, simType, config, saved, {
                readonly: true,
                onChange: null,
            });
        })
        .catch(Notification.exception);
};
