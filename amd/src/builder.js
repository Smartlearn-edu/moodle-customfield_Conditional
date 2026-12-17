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
 * Interactive visual conditional tree builder for customfield_conditional.
 *
 * @module     customfield_conditional/builder
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';
import {mountWidget} from 'customfield_conditional/form_widget';
import {
    ALL_TYPES,
    BRANCHING_TYPES,
    SCHEMA_VERSION,
    addChildNode,
    addOption,
    addRootNode,
    changeNodeType,
    createEmptySchema,
    duplicateNode,
    moveNode,
    moveOption,
    nodeHasChildren,
    removeNode,
    removeOption,
    updateNode,
    updateOption,
} from 'customfield_conditional/schema_state';

const STRING_KEYS = [
    'addchildfield',
    'addoption',
    'builderempty',
    'childfields',
    'collapse',
    'confirmtypechange',
    'defaultvalue',
    'delete',
    'duplicate',
    'errorjsonmissingnodes',
    'exitfullscreen',
    'expand',
    'fieldlabel',
    'fieldrequired',
    'fieldtype',
    'fullscreen',
    'helptext',
    'hideindisplay',
    'jsonapplied',
    'jsoncopied',
    'loadpreset',
    'maxlength',
    'maxvalue',
    'minvalue',
    'movedown',
    'moveup',
    'optionlabel',
    'options',
    'placeholder',
    'previewempty',
    'rows',
    'stepvalue',
    'type_date',
    'type_datetime',
    'type_multiselect',
    'type_number',
    'type_radio',
    'type_select',
    'type_text',
    'type_textarea',
    'type_time',
    'type_url',
    'type_yesno',
    'yesno_no',
    'yesno_yes',
];

/**
 * Create a DOM element helper.
 *
 * @param {string} tag Tag name.
 * @param {string} className CSS classes.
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
 * Build an icon/text action button.
 *
 * @param {string} text Button text.
 * @param {string} className CSS classes.
 * @param {Function} onClick Click handler.
 * @param {boolean} disabled Disabled flag.
 * @param {string} [ariaLabel=''] Accessible button label.
 * @return {HTMLButtonElement}
 */
const makeBtn = (text, className, onClick, disabled = false, ariaLabel = '') => {
    const attrs = {type: 'button'};
    if (ariaLabel) {
        attrs['aria-label'] = ariaLabel;
    }
    const btn = el('button', className, attrs);
    btn.textContent = text;
    btn.disabled = disabled;
    btn.addEventListener('click', onClick);
    return btn;
};

/**
 * Parse schema JSON safely.
 *
 * @param {string} raw Raw JSON string.
 * @return {Object}
 */
const parseSchemaSafe = (raw) => {
    if (!raw || typeof raw !== 'string') {
        return createEmptySchema();
    }
    try {
        const parsed = JSON.parse(raw);
        if (parsed && Array.isArray(parsed.nodes)) {
            return {
                version: SCHEMA_VERSION,
                nodes: parsed.nodes,
            };
        }
    } catch (e) {
        return createEmptySchema();
    }
    return createEmptySchema();
};

/**
 * Render a live preview of active values in the selected display mode.
 *
 * @param {HTMLElement} target Output container.
 * @param {Object} schema Current schema.
 * @param {Object} values Active values map.
 * @param {string} displayMode Selected display mode.
 * @param {Object} str Localized strings.
 */
const renderPreviewOutput = (target, schema, values, displayMode, str) => {
    target.innerHTML = '';

    const collectItems = (node, list) => {
        const val = values[node.id];
        if (val === undefined || val === '' || (Array.isArray(val) && val.length === 0)) {
            return;
        }
        const label = node.label || node.id;
        if (node.type === 'multiselect') {
            const labels = val.map((optId) => {
                const match = (node.options || []).find((o) => o.id === optId);
                return match ? (match.label || optId) : optId;
            });
            if (!node.hideindisplay) {
                list.push({label, value: labels.join(', ')});
            }
            (node.options || []).forEach((opt) => {
                if (val.includes(opt.id) && Array.isArray(opt.children)) {
                    opt.children.forEach((c) => collectItems(c, list));
                }
            });
            return;
        }

        if (BRANCHING_TYPES.includes(node.type)) {
            const match = (node.options || []).find((o) => o.id === val);
            if (!node.hideindisplay) {
                list.push({label, value: match ? (match.label || val) : val});
            }
            if (match && Array.isArray(match.children)) {
                match.children.forEach((c) => collectItems(c, list));
            }
            return;
        }

        if (!node.hideindisplay) {
            list.push({label, value: String(val)});
        }
    };

    const roots = [];
    (schema.nodes || []).forEach((root) => {
        const items = [];
        collectItems(root, items);
        if (items.length > 0) {
            roots.push(items);
        }
    });

    if (roots.length === 0) {
        const empty = el('p', 'text-muted small mb-0');
        empty.textContent = str.previewempty;
        target.appendChild(empty);
        return;
    }

    roots.forEach((items) => {
        if (displayMode === 'badges') {
            const group = el('div', 'd-flex flex-wrap gap-2 mb-1');
            items.forEach((item) => {
                const badge = el('span', 'badge text-bg-light border fw-normal');
                badge.textContent = `${item.label}: ${item.value}`;
                group.appendChild(badge);
            });
            target.appendChild(group);
        } else if (displayMode === 'list') {
            const ul = el('ul', 'list-unstyled mb-1');
            items.forEach((item) => {
                const li = el('li');
                const strong = el('span', 'fw-semibold');
                strong.textContent = `${item.label}: `;
                li.append(strong, document.createTextNode(item.value));
                ul.appendChild(li);
            });
            target.appendChild(ul);
        } else {
            const row = el('div', 'mb-1');
            row.textContent = items.map((item) => `${item.label}: ${item.value}`).join(' › ');
            target.appendChild(row);
        }
    });
};

/**
 * Initialize the visual conditional tree builder inside Moodle's field_config_form modal.
 *
 * @param {string} containerId Builder shell container ID.
 * @param {string} schemaInputName Hidden input name for schema JSON.
 * @param {string} displayModeInputName Select input name for display mode.
 * @param {string} presetsJson JSON string of starter presets.
 */
export const init = (containerId, schemaInputName, displayModeInputName, presetsJson = '[]') => {
    const root = document.getElementById(containerId);
    if (!root) {
        return;
    }

    const form = root.closest('form');
    const schemaInput = form ? form.querySelector(`input[name="${schemaInputName}"]`) : null;
    const displayModeSelect = form ? form.querySelector(`[name="${displayModeInputName}"]`) : null;
    if (!schemaInput) {
        return;
    }

    let presets = [];
    try {
        presets = JSON.parse(presetsJson || '[]');
    } catch (e) {
        presets = [];
    }

    let state = {
        schema: parseSchemaSafe(schemaInput.value),
        collapsed: new Set(),
        activeTab: 'builder',
        previewValues: {},
        fullscreen: false,
    };

    const strings = {};
    STRING_KEYS.forEach((k) => {
        strings[k] = k;
    });

    const treeRegion = root.querySelector('[data-region="tree"]');
    const presetsRegion = root.querySelector('[data-region="presets-wrapper"]');
    const statusRegion = root.querySelector('[data-region="status"]');
    const previewFormRegion = root.querySelector('[data-region="preview-form"]');
    const previewOutRegion = root.querySelector('[data-region="preview-output"]');
    const jsonTextarea = root.querySelector('[data-region="json-textarea"]');
    const jsonFeedback = root.querySelector('[data-region="json-feedback"]');
    const fullscreenBtn = root.querySelector('[data-action="toggle-fullscreen"]');

    const announce = (msg) => {
        if (statusRegion) {
            statusRegion.textContent = msg;
        }
    };

    const syncHiddenInput = () => {
        schemaInput.value = JSON.stringify(state.schema);
    };

    const getDisplayMode = () => (displayModeSelect ? displayModeSelect.value : 'breadcrumb');

    const getNodeLabels = () => ({
        yes: strings.yesno_yes,
        no: strings.yesno_no,
        option: strings.optionlabel,
    });

    const refreshPreview = () => {
        if (!previewFormRegion || !previewOutRegion) {
            return;
        }
        mountWidget(previewFormRegion, state.schema, state.previewValues, (activeValues, memoryValues) => {
            state.previewValues = memoryValues;
            renderPreviewOutput(previewOutRegion, state.schema, activeValues, getDisplayMode(), strings);
        });
    };

    const renderPresets = () => {
        if (!presetsRegion || !Array.isArray(presets) || presets.length === 0) {
            return;
        }
        presetsRegion.innerHTML = '';
        const select = el('select', 'form-select form-select-sm', {
            'aria-label': strings.loadpreset,
        });
        const placeholder = el('option', '', {value: ''});
        placeholder.textContent = `${strings.loadpreset}...`;
        select.appendChild(placeholder);

        presets.forEach((preset) => {
            const opt = el('option', '', {value: preset.key});
            opt.textContent = preset.label;
            select.appendChild(opt);
        });

        select.addEventListener('change', () => {
            const match = presets.find((p) => p.key === select.value);
            if (match && match.schema) {
                state.schema = JSON.parse(JSON.stringify(match.schema));
                state.collapsed.clear();
                syncHiddenInput();
                renderTree();
                if (state.activeTab === 'json' && jsonTextarea) {
                    jsonTextarea.value = JSON.stringify(state.schema, null, 2);
                }
                if (state.activeTab === 'preview') {
                    refreshPreview();
                }
            }
            select.value = '';
        });

        presetsRegion.appendChild(select);
    };

    const renderNodeCard = (node, index, siblingCount) => {
        const card = el('div', 'customfield-conditional-node-card');
        const isCollapsed = state.collapsed.has(node.id);
        const isBranching = BRANCHING_TYPES.includes(node.type);

        // Header bar.
        const header = el('div', 'd-flex flex-wrap align-items-center justify-content-between gap-2 mb-2');
        const titleWrap = el('div', 'd-flex align-items-center gap-2');
        const collapseBtn = makeBtn(
            isCollapsed ? strings.expand : strings.collapse,
            'btn btn-sm btn-outline-secondary',
            () => {
                if (state.collapsed.has(node.id)) {
                    state.collapsed.delete(node.id);
                } else {
                    state.collapsed.add(node.id);
                }
                renderTree();
            }
        );
        const titleText = el('span', 'fw-semibold');
        titleText.textContent = node.label || `(${strings[`type_${node.type}`] || node.type})`;
        const typeBadge = el('span', 'badge text-bg-secondary');
        typeBadge.textContent = strings[`type_${node.type}`] || node.type;
        titleWrap.append(collapseBtn, titleText, typeBadge);

        const actions = el('div', 'btn-group btn-group-sm');
        actions.append(
            makeBtn('↑', 'btn btn-outline-secondary', () => {
                state.schema = moveNode(state.schema, node.id, -1);
                syncHiddenInput();
                renderTree();
            }, index === 0, strings.moveup),
            makeBtn('↓', 'btn btn-outline-secondary', () => {
                state.schema = moveNode(state.schema, node.id, 1);
                syncHiddenInput();
                renderTree();
            }, index === siblingCount - 1, strings.movedown),
            makeBtn(strings.duplicate, 'btn btn-outline-secondary', () => {
                state.schema = duplicateNode(state.schema, node.id);
                syncHiddenInput();
                renderTree();
            }),
            makeBtn(strings.delete, 'btn btn-outline-danger', () => {
                state.schema = removeNode(state.schema, node.id);
                syncHiddenInput();
                renderTree();
            })
        );

        header.append(titleWrap, actions);
        card.appendChild(header);

        if (isCollapsed) {
            return card;
        }

        // Properties row.
        const propsGrid = el('div', 'row g-2 mb-2');

        // Label input.
        const labelCol = el('div', 'col-md-5');
        const labelLbl = el('label', 'form-label small mb-1');
        labelLbl.textContent = strings.fieldlabel;
        const labelInput = el('input', 'form-control form-control-sm', {
            type: 'text',
            value: node.label || '',
            placeholder: strings.fieldlabel,
        });
        labelInput.addEventListener('input', () => {
            state.schema = updateNode(state.schema, node.id, {label: labelInput.value});
            titleText.textContent = labelInput.value || `(${strings[`type_${node.type}`] || node.type})`;
            syncHiddenInput();
        });
        labelCol.append(labelLbl, labelInput);

        // Type select.
        const typeCol = el('div', 'col-md-4');
        const typeLbl = el('label', 'form-label small mb-1');
        typeLbl.textContent = strings.fieldtype;
        const typeSelect = el('select', 'form-select form-select-sm');
        ALL_TYPES.forEach((t) => {
            const opt = el('option', '', {value: t});
            opt.textContent = strings[`type_${t}`] || t;
            typeSelect.appendChild(opt);
        });
        typeSelect.value = node.type;
        typeSelect.addEventListener('change', () => {
            const nextType = typeSelect.value;
            const losesChildren = !BRANCHING_TYPES.includes(nextType) && nodeHasChildren(node);
            if (losesChildren && !window.confirm(strings.confirmtypechange)) {
                typeSelect.value = node.type;
                return;
            }
            state.schema = changeNodeType(state.schema, node.id, nextType, getNodeLabels());
            syncHiddenInput();
            renderTree();
        });
        typeCol.append(typeLbl, typeSelect);

        // Flags column.
        const flagsCol = el('div', 'col-md-3 d-flex flex-column justify-content-end gap-1');
        const reqWrap = el('div', 'form-check form-check-inline mb-0');
        const reqId = `req_${node.id}`;
        const reqInput = el('input', 'form-check-input', {type: 'checkbox', id: reqId});
        reqInput.checked = Boolean(node.required);
        reqInput.addEventListener('change', () => {
            state.schema = updateNode(state.schema, node.id, {required: reqInput.checked});
            syncHiddenInput();
        });
        const reqLbl = el('label', 'form-check-label small', {for: reqId});
        reqLbl.textContent = strings.fieldrequired;
        reqWrap.append(reqInput, reqLbl);

        const hideWrap = el('div', 'form-check form-check-inline mb-0');
        const hideId = `hide_${node.id}`;
        const hideInput = el('input', 'form-check-input', {type: 'checkbox', id: hideId});
        hideInput.checked = Boolean(node.hideindisplay);
        hideInput.addEventListener('change', () => {
            state.schema = updateNode(state.schema, node.id, {hideindisplay: hideInput.checked});
            syncHiddenInput();
        });
        const hideLbl = el('label', 'form-check-label small', {for: hideId});
        hideLbl.textContent = strings.hideindisplay;
        hideWrap.append(hideInput, hideLbl);

        flagsCol.append(reqWrap, hideWrap);
        propsGrid.append(labelCol, typeCol, flagsCol);
        card.appendChild(propsGrid);

        // Secondary metadata row (placeholder, helptext, default, constraints).
        const metaGrid = el('div', 'row g-2 mb-2');
        if (!isBranching) {
            const phCol = el('div', 'col-md-4');
            const phInput = el('input', 'form-control form-control-sm', {
                type: 'text',
                value: node.placeholder || '',
                placeholder: strings.placeholder,
                'aria-label': strings.placeholder,
            });
            phInput.addEventListener('input', () => {
                state.schema = updateNode(state.schema, node.id, {placeholder: phInput.value});
                syncHiddenInput();
            });
            phCol.appendChild(phInput);
            metaGrid.appendChild(phCol);
        }

        const helpCol = el('div', isBranching ? 'col-md-6' : 'col-md-4');
        const helpInput = el('input', 'form-control form-control-sm', {
            type: 'text',
            value: node.helptext || '',
            placeholder: strings.helptext,
            'aria-label': strings.helptext,
        });
        helpInput.addEventListener('input', () => {
            state.schema = updateNode(state.schema, node.id, {helptext: helpInput.value});
            syncHiddenInput();
        });
        helpCol.appendChild(helpInput);
        metaGrid.appendChild(helpCol);

        if (node.type === 'number') {
            const constraints = node.constraints || {};
            ['min', 'max', 'step'].forEach((key) => {
                const cCol = el('div', 'col-md-2');
                const strKey = key === 'step' ? 'stepvalue' : `${key}value`;
                const cInput = el('input', 'form-control form-control-sm', {
                    type: 'number',
                    value: constraints[key] !== undefined ? constraints[key] : '',
                    placeholder: strings[strKey],
                    'aria-label': strings[strKey],
                });
                cInput.addEventListener('input', () => {
                    const nextC = {...(node.constraints || {})};
                    if (cInput.value === '') {
                        delete nextC[key];
                    } else {
                        nextC[key] = cInput.value;
                    }
                    state.schema = updateNode(state.schema, node.id, {constraints: nextC});
                    syncHiddenInput();
                });
                cCol.appendChild(cInput);
                metaGrid.appendChild(cCol);
            });
        } else if (node.type === 'textarea') {
            const cCol = el('div', 'col-md-2');
            const rowsInput = el('input', 'form-control form-control-sm', {
                type: 'number',
                min: '2',
                max: '20',
                value: node.constraints && node.constraints.rows ? node.constraints.rows : '',
                placeholder: strings.rows,
                'aria-label': strings.rows,
            });
            rowsInput.addEventListener('input', () => {
                const nextC = {...(node.constraints || {})};
                if (rowsInput.value === '') {
                    delete nextC.rows;
                } else {
                    nextC.rows = Number(rowsInput.value);
                }
                state.schema = updateNode(state.schema, node.id, {constraints: nextC});
                syncHiddenInput();
            });
            cCol.appendChild(rowsInput);
            metaGrid.appendChild(cCol);
        }

        card.appendChild(metaGrid);

        // Options & nested children for branching nodes.
        if (isBranching) {
            const optSection = el('div', 'mt-2');
            const optHeader = el('div', 'd-flex align-items-center justify-content-between mb-1');
            const optTitle = el('span', 'small fw-semibold text-muted');
            optTitle.textContent = strings.options;
            optHeader.appendChild(optTitle);

            if (node.type !== 'yesno') {
                optHeader.appendChild(makeBtn(`+ ${strings.addoption}`, 'btn btn-sm btn-outline-primary', () => {
                    const count = (node.options || []).length + 1;
                    state.schema = addOption(state.schema, node.id, `${strings.optionlabel} ${count}`);
                    syncHiddenInput();
                    renderTree();
                }));
            }
            optSection.appendChild(optHeader);

            (node.options || []).forEach((opt, optIdx) => {
                const optBlock = el('div', 'customfield-conditional-option-block');
                const optRow = el('div', 'd-flex flex-wrap align-items-center gap-2 mb-2');
                const optInput = el('input', 'form-control form-control-sm w-auto flex-grow-1', {
                    type: 'text',
                    value: opt.label || '',
                    placeholder: strings.optionlabel,
                    'aria-label': strings.optionlabel,
                });
                optInput.addEventListener('input', () => {
                    state.schema = updateOption(state.schema, node.id, opt.id, optInput.value);
                    syncHiddenInput();
                });
                optRow.appendChild(optInput);

                if (node.type !== 'yesno') {
                    optRow.append(
                        makeBtn('↑', 'btn btn-sm btn-outline-secondary', () => {
                            state.schema = moveOption(state.schema, node.id, opt.id, -1);
                            syncHiddenInput();
                            renderTree();
                        }, optIdx === 0, strings.moveup),
                        makeBtn('↓', 'btn btn-sm btn-outline-secondary', () => {
                            state.schema = moveOption(state.schema, node.id, opt.id, 1);
                            syncHiddenInput();
                            renderTree();
                        }, optIdx === node.options.length - 1, strings.movedown),
                        makeBtn(strings.delete, 'btn btn-sm btn-outline-danger', () => {
                            state.schema = removeOption(state.schema, node.id, opt.id);
                            syncHiddenInput();
                            renderTree();
                        }, node.options.length <= 1)
                    );
                }

                optRow.appendChild(makeBtn(`+ ${strings.addchildfield}`, 'btn btn-sm btn-outline-success', () => {
                    state.schema = addChildNode(state.schema, node.id, opt.id, 'text', getNodeLabels());
                    syncHiddenInput();
                    renderTree();
                }));

                optBlock.appendChild(optRow);

                if (Array.isArray(opt.children) && opt.children.length > 0) {
                    const childWrap = el('div', 'customfield-conditional-children');
                    opt.children.forEach((child, cIdx) => {
                        childWrap.appendChild(renderNodeCard(child, cIdx, opt.children.length));
                    });
                    optBlock.appendChild(childWrap);
                }

                optSection.appendChild(optBlock);
            });

            card.appendChild(optSection);
        }

        return card;
    };

    const renderTree = () => {
        if (!treeRegion) {
            return;
        }
        treeRegion.innerHTML = '';
        const nodes = state.schema.nodes || [];
        if (nodes.length === 0) {
            const empty = el('div', 'alert alert-info mb-0');
            empty.textContent = strings.builderempty;
            treeRegion.appendChild(empty);
            return;
        }

        nodes.forEach((node, idx) => {
            treeRegion.appendChild(renderNodeCard(node, idx, nodes.length));
        });
    };

    const switchTab = (tabName) => {
        state.activeTab = tabName;
        root.querySelectorAll('[data-action="tab"]').forEach((btn) => {
            const isActive = btn.dataset.tab === tabName;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        root.querySelectorAll('[data-panel]').forEach((panel) => {
            panel.classList.toggle('d-none', panel.dataset.panel !== tabName);
        });

        if (tabName === 'preview') {
            refreshPreview();
        } else if (tabName === 'json' && jsonTextarea) {
            jsonTextarea.value = JSON.stringify(state.schema, null, 2);
            if (jsonFeedback) {
                jsonFeedback.innerHTML = '';
            }
        }
    };

    // Wire toolbar & tab listeners.
    root.querySelectorAll('[data-action="tab"]').forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    const addRootBtn = root.querySelector('[data-action="add-root"]');
    if (addRootBtn) {
        addRootBtn.addEventListener('click', () => {
            state.schema = addRootNode(state.schema, 'select', getNodeLabels());
            syncHiddenInput();
            renderTree();
        });
    }

    const copyJsonBtn = root.querySelector('[data-action="copy-json"]');
    if (copyJsonBtn && jsonTextarea) {
        copyJsonBtn.addEventListener('click', () => {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(jsonTextarea.value).catch(() => {});
            }
            if (jsonFeedback) {
                jsonFeedback.innerHTML = '';
                const alert = el('div', 'alert alert-success py-1 px-2 small mb-0');
                alert.textContent = strings.jsoncopied;
                jsonFeedback.appendChild(alert);
            }
            announce(strings.jsoncopied);
        });
    }

    const applyJsonBtn = root.querySelector('[data-action="apply-json"]');
    if (applyJsonBtn && jsonTextarea) {
        applyJsonBtn.addEventListener('click', () => {
            if (jsonFeedback) {
                jsonFeedback.innerHTML = '';
            }
            try {
                const parsed = JSON.parse(jsonTextarea.value);
                if (!parsed || !Array.isArray(parsed.nodes)) {
                    throw new Error(strings.errorjsonmissingnodes);
                }
                state.schema = {
                    version: SCHEMA_VERSION,
                    nodes: parsed.nodes,
                };
                state.collapsed.clear();
                syncHiddenInput();
                renderTree();
                if (jsonFeedback) {
                    const ok = el('div', 'alert alert-success py-1 px-2 small mb-0');
                    ok.textContent = strings.jsonapplied;
                    jsonFeedback.appendChild(ok);
                }
            } catch (err) {
                if (jsonFeedback) {
                    const bad = el('div', 'alert alert-danger py-1 px-2 small mb-0');
                    bad.textContent = err.message;
                    jsonFeedback.appendChild(bad);
                }
            }
        });
    }

    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', () => {
            const modalDialog = root.closest('.modal-dialog');
            state.fullscreen = !state.fullscreen;
            if (modalDialog) {
                modalDialog.classList.toggle('customfield-conditional-modal-expanded', state.fullscreen);
            }
            fullscreenBtn.textContent = state.fullscreen ? strings.exitfullscreen : strings.fullscreen;
        });

        const modal = root.closest('.modal');
        if (modal) {
            modal.addEventListener('hidden.bs.modal', () => {
                const modalDialog = modal.querySelector('.modal-dialog');
                if (modalDialog) {
                    modalDialog.classList.remove('customfield-conditional-modal-expanded');
                }
                state.fullscreen = false;
            });
        }
    }

    if (displayModeSelect) {
        displayModeSelect.addEventListener('change', () => {
            if (state.activeTab === 'preview') {
                refreshPreview();
            }
        });
    }

    if (form) {
        form.addEventListener('submit', syncHiddenInput);
    }

    getStrings(STRING_KEYS.map((key) => ({key, component: 'customfield_conditional'})))
        .then((loaded) => {
            STRING_KEYS.forEach((key, idx) => {
                strings[key] = loaded[idx];
            });
            renderPresets();
            renderTree();
            syncHiddenInput();
        })
        .catch(() => {
            renderPresets();
            renderTree();
            syncHiddenInput();
        });
};
