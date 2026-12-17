// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Pure schema state manipulation helpers for customfield_conditional.
 *
 * @module     customfield_conditional/schema_state
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

export const SCHEMA_VERSION = 1;

export const BRANCHING_TYPES = ['select', 'radio', 'yesno', 'multiselect'];

export const ALL_TYPES = [
    'select',
    'radio',
    'yesno',
    'multiselect',
    'text',
    'textarea',
    'number',
    'date',
    'time',
    'datetime',
    'url',
];

/**
 * Generate a short unique identifier safe for schema nodes and options.
 *
 * @param {string} prefix Identifier prefix ('n' or 'o').
 * @return {string}
 */
export const generateId = (prefix = 'n') => {
    const rand = Math.random().toString(36).slice(2, 8);
    const time = Date.now().toString(36).slice(-4);
    return `${prefix}_${time}${rand}`;
};

/**
 * Create an empty schema object.
 *
 * @return {Object}
 */
export const createEmptySchema = () => ({
    version: SCHEMA_VERSION,
    nodes: [],
});

/**
 * Deep clone a plain JSON-serializable object.
 *
 * @param {Object} obj Source object.
 * @return {Object}
 */
export const clone = (obj) => JSON.parse(JSON.stringify(obj));

/**
 * Create a default option entry.
 *
 * @param {string} label Option label.
 * @return {Object}
 */
export const createDefaultOption = (label = '') => ({
    id: generateId('o'),
    label,
    children: [],
});

/**
 * Create a default schema node for a given type.
 *
 * @param {string} type Node type.
 * @param {Object} labels Localized default labels {yes, no, option}.
 * @return {Object}
 */
export const createDefaultNode = (type = 'select', labels = {}) => {
    const node = {
        id: generateId('n'),
        type,
        label: '',
        required: false,
        default: type === 'multiselect' ? [] : '',
        placeholder: '',
        helptext: '',
        hideindisplay: false,
        constraints: {},
        options: [],
    };

    if (type === 'yesno') {
        node.options = [
            {id: 'yes', label: labels.yes || '', children: []},
            {id: 'no', label: labels.no || '', children: []},
        ];
    } else if (BRANCHING_TYPES.includes(type)) {
        const optPrefix = labels.option || '';
        node.options = [
            createDefaultOption(optPrefix ? `${optPrefix} 1` : '1'),
            createDefaultOption(optPrefix ? `${optPrefix} 2` : '2'),
        ];
    }

    return node;
};

/**
 * Check whether a node has any nested child nodes under any option.
 *
 * @param {Object} node Schema node.
 * @return {boolean}
 */
export const nodeHasChildren = (node) => {
    if (!node || !Array.isArray(node.options)) {
        return false;
    }
    return node.options.some((opt) => Array.isArray(opt.children) && opt.children.length > 0);
};

/**
 * Find a node and its containing array + index recursively.
 *
 * @param {Array} nodes Root or child nodes array.
 * @param {string} nodeId Target node ID.
 * @return {?Object} Match info {node, list, index} or null.
 */
export const findNodeLocation = (nodes, nodeId) => {
    if (!Array.isArray(nodes)) {
        return null;
    }
    for (let i = 0; i < nodes.length; i++) {
        const node = nodes[i];
        if (node.id === nodeId) {
            return {node, list: nodes, index: i};
        }
        if (Array.isArray(node.options)) {
            for (const opt of node.options) {
                const found = findNodeLocation(opt.children || [], nodeId);
                if (found) {
                    return found;
                }
            }
        }
    }
    return null;
};

/**
 * Recursively regenerate all node and option IDs in a cloned subtree.
 *
 * @param {Object} node Cloned node.
 * @return {Object} Node with fresh unique IDs.
 */
const regenerateIds = (node) => {
    node.id = generateId('n');
    if (Array.isArray(node.options)) {
        node.options = node.options.map((opt) => {
            const copy = clone(opt);
            if (node.type !== 'yesno') {
                copy.id = generateId('o');
            }
            copy.children = (copy.children || []).map(regenerateIds);
            return copy;
        });
    }
    return node;
};

/**
 * Add a new root node to the schema.
 *
 * @param {Object} schema Current schema.
 * @param {string} type Node type.
 * @param {Object} labels Localized labels.
 * @return {Object} Updated schema.
 */
export const addRootNode = (schema, type = 'select', labels = {}) => {
    const next = clone(schema);
    if (!Array.isArray(next.nodes)) {
        next.nodes = [];
    }
    next.nodes.push(createDefaultNode(type, labels));
    return next;
};

/**
 * Add a new child node under a specific parent node option.
 *
 * @param {Object} schema Current schema.
 * @param {string} parentNodeId Parent node ID.
 * @param {string} optionId Parent option ID.
 * @param {string} type Child node type.
 * @param {Object} labels Localized labels.
 * @return {Object} Updated schema.
 */
export const addChildNode = (schema, parentNodeId, optionId, type = 'text', labels = {}) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, parentNodeId);
    if (!loc || !Array.isArray(loc.node.options)) {
        return next;
    }
    const opt = loc.node.options.find((item) => item.id === optionId);
    if (!opt) {
        return next;
    }
    if (!Array.isArray(opt.children)) {
        opt.children = [];
    }
    opt.children.push(createDefaultNode(type, labels));
    return next;
};

/**
 * Update a node's scalar or constraint properties.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {Object} patch Properties to merge.
 * @return {Object} Updated schema.
 */
export const updateNode = (schema, nodeId, patch) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc) {
        return next;
    }
    Object.assign(loc.node, patch);
    return next;
};

/**
 * Change a node's type, adjusting its options structure accordingly.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {string} newType Target node type.
 * @param {Object} labels Localized labels.
 * @return {Object} Updated schema.
 */
export const changeNodeType = (schema, nodeId, newType, labels = {}) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc) {
        return next;
    }
    const node = loc.node;
    const oldType = node.type;
    if (oldType === newType) {
        return next;
    }

    node.type = newType;
    node.default = newType === 'multiselect' ? [] : '';
    node.constraints = {};

    if (!BRANCHING_TYPES.includes(newType)) {
        node.options = [];
    } else if (newType === 'yesno') {
        node.options = [
            {id: 'yes', label: labels.yes || '', children: []},
            {id: 'no', label: labels.no || '', children: []},
        ];
    } else if (!BRANCHING_TYPES.includes(oldType) || oldType === 'yesno' || !Array.isArray(node.options) || !node.options.length) {
        const optPrefix = labels.option || '';
        node.options = [
            createDefaultOption(optPrefix ? `${optPrefix} 1` : '1'),
            createDefaultOption(optPrefix ? `${optPrefix} 2` : '2'),
        ];
    }

    return next;
};

/**
 * Remove a node from the schema.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @return {Object} Updated schema.
 */
export const removeNode = (schema, nodeId) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (loc) {
        loc.list.splice(loc.index, 1);
    }
    return next;
};

/**
 * Move a node up (-1) or down (+1) among its siblings.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {number} delta -1 or +1.
 * @return {Object} Updated schema.
 */
export const moveNode = (schema, nodeId, delta) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc) {
        return next;
    }
    const target = loc.index + delta;
    if (target < 0 || target >= loc.list.length) {
        return next;
    }
    const [item] = loc.list.splice(loc.index, 1);
    loc.list.splice(target, 0, item);
    return next;
};

/**
 * Duplicate a node (and its entire subtree with fresh IDs) right after itself.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @return {Object} Updated schema.
 */
export const duplicateNode = (schema, nodeId) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc) {
        return next;
    }
    const copy = regenerateIds(clone(loc.node));
    loc.list.splice(loc.index + 1, 0, copy);
    return next;
};

/**
 * Add an option to a branching node.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {string} label Default option label.
 * @return {Object} Updated schema.
 */
export const addOption = (schema, nodeId, label = '') => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc || loc.node.type === 'yesno') {
        return next;
    }
    if (!Array.isArray(loc.node.options)) {
        loc.node.options = [];
    }
    loc.node.options.push(createDefaultOption(label));
    return next;
};

/**
 * Update an option's label.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {string} optionId Option ID.
 * @param {string} label New label.
 * @return {Object} Updated schema.
 */
export const updateOption = (schema, nodeId, optionId, label) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc || !Array.isArray(loc.node.options)) {
        return next;
    }
    const opt = loc.node.options.find((item) => item.id === optionId);
    if (opt) {
        opt.label = label;
    }
    return next;
};

/**
 * Remove an option from a branching node.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {string} optionId Option ID.
 * @return {Object} Updated schema.
 */
export const removeOption = (schema, nodeId, optionId) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc || loc.node.type === 'yesno' || !Array.isArray(loc.node.options)) {
        return next;
    }
    loc.node.options = loc.node.options.filter((item) => item.id !== optionId);
    return next;
};

/**
 * Move an option up (-1) or down (+1) within a node.
 *
 * @param {Object} schema Current schema.
 * @param {string} nodeId Node ID.
 * @param {string} optionId Option ID.
 * @param {number} delta -1 or +1.
 * @return {Object} Updated schema.
 */
export const moveOption = (schema, nodeId, optionId, delta) => {
    const next = clone(schema);
    const loc = findNodeLocation(next.nodes, nodeId);
    if (!loc || !Array.isArray(loc.node.options)) {
        return next;
    }
    const idx = loc.node.options.findIndex((item) => item.id === optionId);
    const target = idx + delta;
    if (idx < 0 || target < 0 || target >= loc.node.options.length) {
        return next;
    }
    const [opt] = loc.node.options.splice(idx, 1);
    loc.node.options.splice(target, 0, opt);
    return next;
};
