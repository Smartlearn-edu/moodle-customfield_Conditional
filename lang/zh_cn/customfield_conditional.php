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
 * Simplified Chinese language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = '添加子字段';
$string['addoption'] = '添加选项';
$string['addrootfield'] = '添加根字段';
$string['applyjson'] = '应用 JSON';
$string['builderempty'] = '尚未定义任何字段。请添加根字段或加载入门预设以开始。';
$string['builderschema'] = '条件树构建器';
$string['builderschema_help'] = '构建一个或多个层级条件树。分支字段（下拉菜单、单选按钮、是/否开关、多选）可为每个选项显示嵌套子字段。';
$string['childfields'] = '子字段';
$string['collapse'] = '折叠';
$string['confirmtypechange'] = '将此字段更改为非分支类型将删除其选项下的所有嵌套子字段。是否继续？';
$string['copyjson'] = '复制 JSON';
$string['defaultvalue'] = '默认值';
$string['delete'] = '删除';
$string['displaymode'] = '课程显示模式';
$string['displaymode_badges'] = '带标签徽章';
$string['displaymode_breadcrumb'] = '紧凑面包屑';
$string['displaymode_help'] = '选择已保存的条件值在课程列表和课程详情中的显示方式。';
$string['displaymode_list'] = '结构化键值列表';
$string['duplicate'] = '复制';
$string['errorbranchingneedsoptions'] = '分支字段“{$a}”必须至少定义一个选项。';
$string['errorduplicateid'] = '架构中发现重复的节点或选项标识符“{$a}”。';
$string['errorinvaliddate'] = '请为“{$a}”输入有效日期。';
$string['errorinvaliddatetime'] = '请为“{$a}”输入有效的日期和时间。';
$string['errorinvaliddisplaymode'] = '所选的课程显示模式无效。';
$string['errorinvalidid'] = '条件架构中的标识符“{$a}”无效。';
$string['errorinvalidjson'] = '条件架构中的 JSON 无效：{$a}';
$string['errorinvalidmaxlength'] = '“{$a->label}”的值超过了最大长度 {$a->max} 个字符。';
$string['errorinvalidnumber'] = '请为“{$a}”输入有效数字。';
$string['errorinvalidoption'] = '为“{$a}”选择的选项无效。';
$string['errorinvalidtime'] = '请为“{$a}”输入有效时间。';
$string['errorinvalidtype'] = '条件架构中不支持的节点类型“{$a}”。';
$string['errorinvalidurl'] = '请为“{$a}”输入有效的 http:// 或 https:// 网址。';
$string['errorjsonmissingnodes'] = '架构 JSON 必须包含 "nodes" 数组。';
$string['errornumbermax'] = '“{$a->label}”的值最大为 {$a->max}。';
$string['errornumbermin'] = '“{$a->label}”的值最小为 {$a->min}。';
$string['erroroptionlabelless'] = '“{$a}”中的每个选项都必须具有非空标签。';
$string['errorrequiredempty'] = '此字段为必填项。';
$string['errorrequirednode'] = '“{$a}”为必填项。';
$string['errorschemarequired'] = '请在条件树中至少定义一个根字段。';
$string['errorschemarootmissing'] = '条件架构必须至少包含一个根字段。';
$string['exitfullscreen'] = '退出全屏';
$string['expand'] = '展开';
$string['fieldlabel'] = '字段标签';
$string['fieldrequired'] = '可见时必填';
$string['fieldtype'] = '字段类型';
$string['fullscreen'] = '全屏';
$string['helptext'] = '帮助文本';
$string['hideindisplay'] = '在课程显示中隐藏';
$string['jsonapplied'] = 'JSON 架构已成功应用。';
$string['jsoncopied'] = '架构 JSON 已复制到剪贴板。';
$string['jsonexportimport'] = 'JSON 导入 / 导出';
$string['loadpreset'] = '入门预设';
$string['maxlength'] = '最大长度';
$string['maxvalue'] = '最大值';
$string['minvalue'] = '最小值';
$string['mobilecourseinfo'] = '课程详情';
$string['mobilenoconditionalfields'] = '此课程没有可用的条件课程详情。';
$string['movedown'] = '下移';
$string['moveup'] = '上移';
$string['nojsnotice'] = '需要启用 JavaScript 才能使用交互式条件字段。';
$string['optionlabel'] = '选项标签';
$string['options'] = '选项';
$string['placeholder'] = '占位符';
$string['pluginname'] = '条件字段';
$string['preset_certificate'] = '证书与费用';
$string['preset_combined'] = '授课方式 + 证书';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = '课程授课方式（线上 / 线下）';
$string['preset_node_certificate'] = '是否包含证书？';
$string['preset_node_certfees'] = '证书费用';
$string['preset_node_certformat'] = '证书格式';
$string['preset_node_deliverymode'] = '授课方式';
$string['preset_node_meetinglink'] = '会议链接';
$string['preset_node_place'] = '地点 / 教室';
$string['preset_node_platform'] = '平台';
$string['preset_node_sessiontime'] = '上课时间';
$string['preset_node_sessiontype'] = '课程形式';
$string['preset_opt_asynchronous'] = '异步';
$string['preset_opt_electronic'] = '电子版';
$string['preset_opt_free'] = '免费';
$string['preset_opt_offline'] = '线下';
$string['preset_opt_online'] = '线上';
$string['preset_opt_paper'] = '纸质版';
$string['preset_opt_synchronous'] = '同步';
$string['preset_opt_withfees'] = '收费';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = '例如：主校区 204 室';
$string['preset_placeholder_platform'] = '例如：Google Meet、Zoom';
$string['previewempty'] = '请在上方选择或填写选项以预览课程显示效果。';
$string['previewoutput'] = '课程显示预览';
$string['privacy:metadata'] = '条件字段插件本身不存储任何个人数据。';
$string['rows'] = '文本域行数';
$string['selectanoption'] = '请选择一个选项...';
$string['specificsettings'] = '条件字段设置';
$string['stepvalue'] = '步长';
$string['tabbuilder'] = '构建器';
$string['tabjson'] = 'JSON 导入 / 导出';
$string['tabpreview'] = '实时预览';
$string['type_date'] = '日期';
$string['type_datetime'] = '日期和时间';
$string['type_multiselect'] = '多选';
$string['type_number'] = '数字';
$string['type_radio'] = '单选按钮';
$string['type_select'] = '下拉选择';
$string['type_text'] = '短文本';
$string['type_textarea'] = '文本域';
$string['type_time'] = '时间';
$string['type_url'] = '网址';
$string['type_yesno'] = '是 / 否开关';
$string['yesno_no'] = '否';
$string['yesno_yes'] = '是';
