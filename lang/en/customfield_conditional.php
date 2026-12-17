<?php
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
 * English language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Add child field';
$string['addoption'] = 'Add option';
$string['addrootfield'] = 'Add root field';
$string['applyjson'] = 'Apply JSON';
$string['builderempty'] = 'No fields defined yet. Add a root field or load a starter preset to begin.';
$string['builderschema'] = 'Conditional tree builder';
$string['builderschema_help'] = 'Build one or more hierarchical conditional trees. Branching fields (dropdown, radio buttons, yes/no toggle, multi-select) can reveal nested child fields for each option.';
$string['childfields'] = 'Child fields';
$string['collapse'] = 'Collapse';
$string['confirmtypechange'] = 'Changing this field to a non-branching type will remove all nested child fields under its options. Continue?';
$string['copyjson'] = 'Copy JSON';
$string['defaultvalue'] = 'Default value';
$string['delete'] = 'Delete';
$string['displaymode'] = 'Course display mode';
$string['displaymode_badges'] = 'Labeled badges';
$string['displaymode_breadcrumb'] = 'Compact breadcrumb';
$string['displaymode_help'] = 'Choose how saved conditional values are displayed on course listings and course details.';
$string['displaymode_list'] = 'Structured key-value list';
$string['duplicate'] = 'Duplicate';
$string['errorbranchingneedsoptions'] = 'Branching field "{$a}" must define at least one option.';
$string['errorduplicateid'] = 'Duplicate node or option identifier "{$a}" found in schema.';
$string['errorinvaliddate'] = 'Enter a valid date for "{$a}".';
$string['errorinvaliddatetime'] = 'Enter a valid date and time for "{$a}".';
$string['errorinvaliddisplaymode'] = 'Invalid course display mode selected.';
$string['errorinvalidid'] = 'Invalid identifier "{$a}" in conditional schema.';
$string['errorinvalidjson'] = 'Invalid JSON in conditional schema: {$a}';
$string['errorinvalidmaxlength'] = 'Value for "{$a->label}" exceeds maximum length of {$a->max} characters.';
$string['errorinvalidnumber'] = 'Enter a valid number for "{$a}".';
$string['errorinvalidoption'] = 'Invalid option selected for "{$a}".';
$string['errorinvalidtime'] = 'Enter a valid time for "{$a}".';
$string['errorinvalidtype'] = 'Unsupported node type "{$a}" in conditional schema.';
$string['errorinvalidurl'] = 'Enter a valid http:// or https:// URL for "{$a}".';
$string['errorjsonmissingnodes'] = 'Schema JSON must contain a "nodes" array.';
$string['errornumbermax'] = 'Value for "{$a->label}" must be at most {$a->max}.';
$string['errornumbermin'] = 'Value for "{$a->label}" must be at least {$a->min}.';
$string['erroroptionlabelless'] = 'Every option in "{$a}" must have a non-empty label.';
$string['errorrequiredempty'] = 'This field is required.';
$string['errorrequirednode'] = '"{$a}" is required.';
$string['errorschemarequired'] = 'Define at least one root field in the conditional tree.';
$string['errorschemarootmissing'] = 'Conditional schema must contain at least one root field.';
$string['exitfullscreen'] = 'Exit fullscreen';
$string['expand'] = 'Expand';
$string['fieldlabel'] = 'Field label';
$string['fieldrequired'] = 'Required when visible';
$string['fieldtype'] = 'Field type';
$string['fullscreen'] = 'Fullscreen';
$string['helptext'] = 'Help text';
$string['hideindisplay'] = 'Hide from course display';
$string['jsonapplied'] = 'JSON schema applied successfully.';
$string['jsoncopied'] = 'Schema JSON copied to clipboard.';
$string['jsonexportimport'] = 'JSON import / export';
$string['loadpreset'] = 'Starter presets';
$string['maxlength'] = 'Maximum length';
$string['maxvalue'] = 'Maximum value';
$string['minvalue'] = 'Minimum value';
$string['mobilecourseinfo'] = 'Course details';
$string['mobilenoconditionalfields'] = 'No conditional course details are available for this course.';
$string['movedown'] = 'Move down';
$string['moveup'] = 'Move up';
$string['nojsnotice'] = 'JavaScript is required to use the interactive conditional fields.';
$string['optionlabel'] = 'Option label';
$string['options'] = 'Options';
$string['placeholder'] = 'Placeholder';
$string['pluginname'] = 'Conditional field';
$string['preset_certificate'] = 'Certificate & fees';
$string['preset_combined'] = 'Delivery mode + certificate';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Course delivery mode (Online / Offline)';
$string['preset_node_certificate'] = 'Includes certificate?';
$string['preset_node_certfees'] = 'Certificate fees';
$string['preset_node_certformat'] = 'Certificate format';
$string['preset_node_deliverymode'] = 'Delivery mode';
$string['preset_node_meetinglink'] = 'Meeting link';
$string['preset_node_place'] = 'Place / Venue';
$string['preset_node_platform'] = 'Platform';
$string['preset_node_sessiontime'] = 'Session time';
$string['preset_node_sessiontype'] = 'Session type';
$string['preset_opt_asynchronous'] = 'Asynchronous';
$string['preset_opt_electronic'] = 'Electronic';
$string['preset_opt_free'] = 'Free';
$string['preset_opt_offline'] = 'Offline';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Paper';
$string['preset_opt_synchronous'] = 'Synchronous';
$string['preset_opt_withfees'] = 'With fees';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'e.g. Main Campus, Room 204';
$string['preset_placeholder_platform'] = 'e.g. Google Meet, Zoom';
$string['previewempty'] = 'Select or fill options above to preview the course display output.';
$string['previewoutput'] = 'Course display preview';
$string['privacy:metadata'] = 'The Conditional field plugin does not store any personal data of its own.';
$string['rows'] = 'Textarea rows';
$string['selectanoption'] = 'Select an option...';
$string['specificsettings'] = 'Conditional field settings';
$string['stepvalue'] = 'Step';
$string['tabbuilder'] = 'Builder';
$string['tabjson'] = 'JSON import / export';
$string['tabpreview'] = 'Live preview';
$string['type_date'] = 'Date';
$string['type_datetime'] = 'Date & time';
$string['type_multiselect'] = 'Multi-select';
$string['type_number'] = 'Number';
$string['type_radio'] = 'Radio buttons';
$string['type_select'] = 'Dropdown select';
$string['type_text'] = 'Short text';
$string['type_textarea'] = 'Textarea';
$string['type_time'] = 'Time';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Yes / No toggle';
$string['yesno_no'] = 'No';
$string['yesno_yes'] = 'Yes';
