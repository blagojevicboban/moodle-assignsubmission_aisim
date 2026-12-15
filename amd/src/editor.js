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
 * @module     assignsubmission_aisim/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {GradientDescentSim} from 'filter_aisim/sims/gradient_descent';
import {ConfusionMatrixSim} from 'filter_aisim/sims/confusion_matrix';
import {RegressionSim} from 'filter_aisim/sims/regression';
import {KnnTreeSim} from 'filter_aisim/sims/knn_tree';
import {KMeansSim} from 'filter_aisim/sims/kmeans';
import {NeuralNetworkSim} from 'filter_aisim/sims/neural_network';
import {ConvolutionSim} from 'filter_aisim/sims/convolution';
import {QLearningSim} from 'filter_aisim/sims/q_learning';
import {DataBiasSim} from 'filter_aisim/sims/data_bias';
import {LogisticSim} from 'filter_aisim/sims/logistic';
import {CrossValidationSim} from 'filter_aisim/sims/cross_validation';
import {DataPrepSim} from 'filter_aisim/sims/data_prep';
import {RnnSim} from 'filter_aisim/sims/rnn';
import {load as loadStrings} from 'filter_aisim/strings';

const SIMS = {
    'confusion_matrix': {Engine: ConfusionMatrixSim, scenario: ['scenario', 'quality'], restore: {threshold: 'threshold'}},
    'gradient_descent': {Engine: GradientDescentSim, scenario: ['profile', 'convex'], restore: {w: 'w0', learningRate: 'lr'}},
    regression: {Engine: RegressionSim, scenario: ['dataset', 'sine'], restore: {degree: 'degree', lambda: 'lambda'}},
    'knn_tree': {Engine: KnnTreeSim, scenario: ['dataset', 'moons'], restore: {model: 'model', k: 'k', depth: 'depth'}},
    kmeans: {Engine: KMeansSim, scenario: ['dataset', 'blobs3'], restore: {k: 'k'}},
    'neural_network': {
        Engine: NeuralNetworkSim,
        scenario: ['dataset', 'xor'],
        restore: {layers: 'layers', neurons: 'neurons', activation: 'activation', lr: 'lr', seed: 'seed', epochs: 'epochs'},
    },
    convolution: {
        Engine: ConvolutionSim,
        scenario: ['image', 'shapes'],
        restore: {kernel: 'kernel', divisor: 'divisor', abs: 'abs'},
    },
    'q_learning': {
        Engine: QLearningSim,
        scenario: ['map', 'maze'],
        restore: {alpha: 'alpha', gamma: 'gamma', epsilon: 'epsilon', seed: 'seed', episodes: 'episodes'},
    },
    'data_bias': {
        Engine: DataBiasSim,
        scenario: ['population', 'shifted'],
        restore: {n: 'n', share: 'share', test: 'test', k: 'k', seed: 'seed'},
    },
    logistic: {
        Engine: LogisticSim,
        scenario: ['dataset', 'machine'],
        restore: {w1: 'w1', w2: 'w2', b: 'b', threshold: 'threshold', lr: 'lr', epochs: 'epochs'},
    },
    'cross_validation': {
        Engine: CrossValidationSim,
        scenario: ['dataset', 'sine'],
        restore: {k: 'k', degree: 'degree', seed: 'seed', tested: 'tested'},
    },
    'data_prep': {
        Engine: DataPrepSim,
        scenario: ['dataset', 'machine'],
        restore: {missing: 'missing', outliers: 'outliers', scaling: 'scaling', k: 'k'},
    },
    rnn: {
        Engine: RnnSim,
        scenario: ['dataset', 'temperature'],
        restore: {w: 'w', u: 'u', v: 'v', length: 'length'},
    },
};

/**
 * Resolve the simulation type key from saved state or teacher config.
 *
 * @param {Object|null} saved
 * @param {Object} config
 * @returns {string}
 */
const resolveSimType = (saved, config) => {
    if (saved && saved.simtype && SIMS[saved.simtype]) {
        return saved.simtype;
    }
    if (config && config.simtype && SIMS[config.simtype]) {
        return config.simtype;
    }
    return 'confusion_matrix';
};

/**
 * Safely parse a JSON string.
 *
 * @param {string} raw
 * @returns {Object|null}
 */
const safeParse = (raw) => {
    if (!raw) {
        return null;
    }
    try {
        const parsed = JSON.parse(raw);
        return parsed && typeof parsed === 'object' ? parsed : null;
    } catch (e) {
        return null;
    }
};

/**
 * Build simulation engine options from teacher settings and saved submission state.
 *
 * @param {Object} spec
 * @param {Object} config
 * @param {Object|null} saved
 * @returns {Object}
 */
const buildOptions = (spec, config, saved) => {
    const opts = {};
    const extra = safeParse(config.simconfig);
    if (extra) {
        Object.assign(opts, extra);
    }
    const [scenKey, scenDef] = spec.scenario;
    opts[scenKey] = config.scenario || opts[scenKey] || scenDef;
    if (saved && saved.parameters && typeof saved.parameters === 'object') {
        Object.entries(spec.restore).forEach(([src, dst]) => {
            if (saved.parameters[src] !== undefined) {
                opts[dst] = saved.parameters[src];
            }
        });
    }
    return opts;
};

/**
 * Mount the interactive AI Simulation editor inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 * @param {Object} config
 */
export const initEditor = async(hostId, fieldName, config = {}) => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const saved = safeParse(input.value);
    const simType = resolveSimType(saved, config);
    const spec = SIMS[simType];
    const strings = await loadStrings(spec.Engine.STRINGS);
    const opts = buildOptions(spec, config, saved);
    opts.readonly = false;
    opts.strings = strings;
    opts.onChange = (state) => {
        const json = JSON.stringify(state);
        if (input.value !== json) {
            input.value = json;
            input.dispatchEvent(new Event('change', {bubbles: false}));
        }
    };
    new spec.Engine(host, opts);
};

/**
 * Mount the read-only AI Simulation viewer for grading and review.
 *
 * @param {string} hostId
 * @param {string} payload
 * @param {Object} config
 */
export const initViewer = async(hostId, payload, config = {}) => {
    const host = document.getElementById(hostId);
    const saved = safeParse(payload);
    if (!host || !saved) {
        return;
    }
    const simType = resolveSimType(saved, config);
    const spec = SIMS[simType];
    const strings = await loadStrings(spec.Engine.STRINGS);
    const opts = buildOptions(spec, config, saved);
    opts.readonly = true;
    opts.onChange = null;
    opts.strings = strings;
    new spec.Engine(host, opts);
};
