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
 * Progressive-disclosure form widget for customfield_conditional.
 *
 * Shared between Moodle's instance edit form and the admin Builder Live Preview tab.
 *
 * @module     customfield_conditional/form_widget
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';
import {BRANCHING_TYPES, SCHEMA_VERSION} from 'customfield_conditional/schema_state';

/**
 * Parse stored JSON payload safely into a values map.
 *
 * @param {string} raw Raw hidden input value.
 * @return {Object}
 */
const parseStoredValues = (raw) => {
    if (!raw || typeof raw !== 'string') {
        return {};
    }
    try {
        const parsed = JSON.parse(raw);
        if (parsed && typeof parsed.values === 'object' && parsed.values !== null) {
            return {...parsed.values};
        }
    } catch (e) {
        return {};
    }
    return {};
};

/**
 * Collect only the values belonging to currently active (visible) branches.
 *
 * @param {Array} nodes Schema nodes.
 * @param {Object} memoryValues Full in-memory values map.
 * @param {Object} activeValues Accumulator for active values.
 */
const collectActiveValues = (nodes, memoryValues, activeValues) => {
    if (!Array.isArray(nodes)) {
        return;
    }
    nodes.forEach((node) => {
        const val = memoryValues[node.id];
        if (node.type === 'multiselect') {
            const arr = Array.isArray(val) ? val.filter((v) => v !== '') : [];
            if (arr.length > 0) {
                activeValues[node.id] = arr;
                (node.options || []).forEach((opt) => {
                    if (arr.includes(opt.id) && Array.isArray(opt.children)) {
                        collectActiveValues(opt.children, memoryValues, activeValues);
                    }
                });
            }
            return;
        }

        const strVal = val !== undefined && val !== null ? String(val).trim() : '';
        if (strVal !== '') {
            activeValues[node.id] = strVal;
            if (BRANCHING_TYPES.includes(node.type)) {
                const match = (node.options || []).find((opt) => opt.id === strVal);
                if (match && Array.isArray(match.children)) {
                    collectActiveValues(match.children, memoryValues, activeValues);
                }
            }
        }
    });
};

/**
 * Create a DOM element with optional className and attributes.
 *
 * @param {string} tag HTML tag name.
 * @param {string} className CSS class names.
 * @param {Object} attrs Element attributes.
 * @return {HTMLElement}
 */
const el = (tag, className = '', attrs = {}) => {
    const node = document.createElement(tag);
    if (className) {
        node.className = className;
    }
    Object.entries(attrs).forEach(([k, v]) => {
        if (v !== undefined && v !== null && v !== '') {
            node.setAttribute(k, String(v));
        }
    });
    return node;
};

/**
 * Render a single node input and its active conditional children.
 *
 * @param {Object} node Schema node.
 * @param {Object} memoryValues In-memory values map.
 * @param {Object} strings Localized strings.
 * @param {string} uidPrefix Unique DOM ID prefix.
 * @param {Function} onChange Callback triggered on value change.
 * @return {HTMLElement}
 */
const renderNode = (node, memoryValues, strings, uidPrefix, onChange) => {
    const wrapper = el('div', 'customfield-conditional-field');
    const inputId = `${uidPrefix}_${node.id}`;
    const helpId = node.helptext ? `${inputId}_help` : '';
    const isChoiceGroup = node.type === 'radio' || node.type === 'yesno' || node.type === 'multiselect';

    if (isChoiceGroup) {
        const fieldset = el('fieldset', 'border-0 p-0 m-0');
        const legend = el('legend', 'col-form-label fs-6 fw-semibold pt-0 mb-1');
        legend.textContent = node.label || node.id;
        if (node.required) {
            const req = el('span', 'text-danger ms-1', {'aria-hidden': 'true'});
            req.textContent = '*';
            legend.appendChild(req);
        }
        fieldset.appendChild(legend);

        const group = el('div', 'd-flex flex-wrap gap-3');
        if (node.type === 'multiselect') {
            const current = Array.isArray(memoryValues[node.id]) ? memoryValues[node.id] : [];
            (node.options || []).forEach((opt, idx) => {
                const optId = `${inputId}_${idx}`;
                const checkWrap = el('div', 'form-check');
                const input = el('input', 'form-check-input', {
                    type: 'checkbox',
                    id: optId,
                    value: opt.id,
                    'aria-describedby': helpId,
                });
                input.checked = current.includes(opt.id);
                input.addEventListener('change', () => {
                    const prev = Array.isArray(memoryValues[node.id]) ? [...memoryValues[node.id]] : [];
                    if (input.checked && !prev.includes(opt.id)) {
                        prev.push(opt.id);
                    } else if (!input.checked) {
                        const pos = prev.indexOf(opt.id);
                        if (pos !== -1) {
                            prev.splice(pos, 1);
                        }
                    }
                    memoryValues[node.id] = prev;
                    onChange();
                });
                const lbl = el('label', 'form-check-label', {for: optId});
                lbl.textContent = opt.label || opt.id;
                checkWrap.append(input, lbl);
                group.appendChild(checkWrap);
            });
        } else {
            const current = memoryValues[node.id] !== undefined ? String(memoryValues[node.id]) : '';
            (node.options || []).forEach((opt, idx) => {
                const optId = `${inputId}_${idx}`;
                const radioWrap = el('div', 'form-check');
                const input = el('input', 'form-check-input', {
                    type: 'radio',
                    name: inputId,
                    id: optId,
                    value: opt.id,
                    'aria-describedby': helpId,
                });
                input.checked = current === opt.id;
                input.addEventListener('change', () => {
                    if (input.checked) {
                        memoryValues[node.id] = opt.id;
                        onChange();
                    }
                });
                const lbl = el('label', 'form-check-label', {for: optId});
                lbl.textContent = opt.label || opt.id;
                radioWrap.append(input, lbl);
                group.appendChild(radioWrap);
            });
        }
        fieldset.appendChild(group);
        wrapper.appendChild(fieldset);
    } else {
        const label = el('label', 'form-label fw-semibold', {for: inputId});
        label.textContent = node.label || node.id;
        if (node.required) {
            const req = el('span', 'text-danger ms-1', {'aria-hidden': 'true'});
            req.textContent = '*';
            label.appendChild(req);
        }
        wrapper.appendChild(label);

        let control;
        if (node.type === 'select') {
            control = el('select', 'form-select', {
                id: inputId,
                'aria-describedby': helpId,
                'aria-required': node.required ? 'true' : '',
            });
            const emptyOpt = el('option', '', {value: ''});
            emptyOpt.textContent = strings.selectanoption || 'Select an option...';
            control.appendChild(emptyOpt);

            (node.options || []).forEach((opt) => {
                const optEl = el('option', '', {value: opt.id});
                optEl.textContent = opt.label || opt.id;
                control.appendChild(optEl);
            });
            control.value = memoryValues[node.id] !== undefined ? String(memoryValues[node.id]) : '';
            control.addEventListener('change', () => {
                memoryValues[node.id] = control.value;
                onChange();
            });
        } else if (node.type === 'textarea') {
            const rows = node.constraints && node.constraints.rows ? node.constraints.rows : 3;
            control = el('textarea', 'form-control', {
                id: inputId,
                rows,
                placeholder: node.placeholder || '',
                maxlength: node.constraints && node.constraints.maxlength ? node.constraints.maxlength : '',
                'aria-describedby': helpId,
                'aria-required': node.required ? 'true' : '',
            });
            control.value = memoryValues[node.id] !== undefined ? String(memoryValues[node.id]) : '';
            control.addEventListener('input', () => {
                memoryValues[node.id] = control.value;
                onChange(true);
            });
        } else {
            const htmlType = node.type === 'datetime' ? 'datetime-local' : node.type;
            const attrs = {
                type: htmlType,
                id: inputId,
                placeholder: node.placeholder || '',
                'aria-describedby': helpId,
                'aria-required': node.required ? 'true' : '',
            };
            if (node.type === 'number' && node.constraints) {
                if (node.constraints.min !== undefined) {
                    attrs.min = node.constraints.min;
                }
                if (node.constraints.max !== undefined) {
                    attrs.max = node.constraints.max;
                }
                if (node.constraints.step !== undefined) {
                    attrs.step = node.constraints.step;
                }
            }
            if ((node.type === 'text' || node.type === 'url') && node.constraints && node.constraints.maxlength) {
                attrs.maxlength = node.constraints.maxlength;
            }
            control = el('input', 'form-control', attrs);
            control.value = memoryValues[node.id] !== undefined ? String(memoryValues[node.id]) : '';
            control.addEventListener('input', () => {
                memoryValues[node.id] = control.value;
                onChange(true);
            });
        }

        wrapper.appendChild(control);
    }

    if (node.helptext) {
        const help = el('div', 'form-text', {id: helpId});
        help.textContent = node.helptext;
        wrapper.appendChild(help);
    }

    // Render active children if this is a branching node.
    if (BRANCHING_TYPES.includes(node.type)) {
        const selected = memoryValues[node.id];
        const activeOptions = (node.options || []).filter((opt) => {
            if (node.type === 'multiselect') {
                return Array.isArray(selected) && selected.includes(opt.id);
            }
            return String(selected || '') === opt.id;
        });

        activeOptions.forEach((opt) => {
            if (Array.isArray(opt.children) && opt.children.length > 0) {
                const branch = el('div', 'customfield-conditional-branch');
                opt.children.forEach((child) => {
                    branch.appendChild(renderNode(child, memoryValues, strings, uidPrefix, onChange));
                });
                wrapper.appendChild(branch);
            }
        });
    }

    return wrapper;
};

/**
 * Mount the interactive conditional form inside a container element.
 *
 * @param {HTMLElement} container Target DOM container.
 * @param {Object} schema Conditional schema object.
 * @param {Object} initialValues Initial values map.
 * @param {Function} onValuesChange Callback receiving (activeValues, memoryValues).
 */
export const mountWidget = (container, schema, initialValues = {}, onValuesChange = null) => {
    const memoryValues = {...initialValues};
    const uidPrefix = container.id || `cc_${Math.random().toString(36).slice(2, 8)}`;
    let strings = {selectanoption: 'Select an option...'};

    const syncAndNotify = () => {
        const active = {};
        collectActiveValues(schema.nodes || [], memoryValues, active);
        if (typeof onValuesChange === 'function') {
            onValuesChange(active, memoryValues);
        }
    };

    const render = (skipDomRebuild = false) => {
        syncAndNotify();
        if (skipDomRebuild) {
            return;
        }
        container.innerHTML = '';
        (schema.nodes || []).forEach((rootNode) => {
            container.appendChild(renderNode(rootNode, memoryValues, strings, uidPrefix, render));
        });
    };

    getStrings([
        {key: 'selectanoption', component: 'customfield_conditional'},
    ]).then(([selectAnOption]) => {
        strings.selectanoption = selectAnOption;
        render(false);
    }).catch(() => {
        render(false);
    });
};

/**
 * Initialize the course edit form widget.
 *
 * @param {string} containerId DOM container ID.
 * @param {string} elementName Hidden form element name.
 */
export const init = (containerId, elementName) => {
    const container = document.getElementById(containerId);
    if (!container) {
        return;
    }

    const form = container.closest('form');
    const hiddenInput = form ? form.querySelector(`input[name="${elementName}"]`) : null;
    if (!hiddenInput) {
        return;
    }

    let schema = {version: SCHEMA_VERSION, nodes: []};
    try {
        schema = JSON.parse(container.dataset.schema || '{}');
    } catch (e) {
        schema = {version: SCHEMA_VERSION, nodes: []};
    }

    const initialValues = parseStoredValues(hiddenInput.value);

    const writeHidden = (activeValues) => {
        if (Object.keys(activeValues).length === 0) {
            hiddenInput.value = '';
        } else {
            hiddenInput.value = JSON.stringify({
                v: SCHEMA_VERSION,
                values: activeValues,
            });
        }
    };

    mountWidget(container, schema, initialValues, writeHidden);
};
