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
 * Arabic language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'إضافة حقل فرعي';
$string['addoption'] = 'إضافة خيار';
$string['addrootfield'] = 'إضافة حقل رئيسي';
$string['applyjson'] = 'تطبيق JSON';
$string['builderempty'] = 'لم يتم تعريف أي حقول بعد. أضف حقلاً رئيسياً أو اختر قالباً جاهزاً للبدء.';
$string['builderschema'] = 'منشئ الشجرة الشرطية';
$string['builderschema_help'] = 'أنشئ شجرة شرطية متداخلة أو أكثر. يمكن للحقول المتفرعة (قائمة منسدلة، أزرار اختيار، نعم/لا، اختيار متعدد) إظهار حقول فرعية لكل خيار.';
$string['childfields'] = 'الحقول الفرعية';
$string['collapse'] = 'طي';
$string['confirmtypechange'] = 'سيؤدي تغيير هذا الحقل إلى نوع غير متفرع إلى حذف جميع الحقول الفرعية المتداخلة ضمن خياراته. هل تريد المتابعة؟';
$string['copyjson'] = 'نسخ JSON';
$string['defaultvalue'] = 'القيمة الافتراضية';
$string['delete'] = 'حذف';
$string['displaymode'] = 'نمط العرض في المقرر';
$string['displaymode_badges'] = 'شارات مُعنونة';
$string['displaymode_breadcrumb'] = 'مسار تنقل مختصر';
$string['displaymode_help'] = 'اختر كيفية عرض القيم الشرطية المحفوظة في قوائم المقررات وتفاصيل المقرر.';
$string['displaymode_list'] = 'قائمة منظمة (مفتاح وقيمة)';
$string['duplicate'] = 'تكرار';
$string['errorbranchingneedsoptions'] = 'يجب أن يحتوي الحقل المتفرع "{$a}" على خيار واحد على الأقل.';
$string['errorduplicateid'] = 'تم العثور على معرّف حقل أو خيار مكرر "{$a}" في المخطط.';
$string['errorinvaliddate'] = 'أدخل تاريخاً صحيحاً للحقل "{$a}".';
$string['errorinvaliddatetime'] = 'أدخل تاريخاً ووقتاً صحيحين للحقل "{$a}".';
$string['errorinvaliddisplaymode'] = 'نمط العرض المحدد للمقرر غير صالح.';
$string['errorinvalidid'] = 'المعرّف "{$a}" غير صالح في المخطط الشرطي.';
$string['errorinvalidjson'] = 'صيغة JSON غير صالحة في المخطط الشرطي: {$a}';
$string['errorinvalidmaxlength'] = 'تتجاوز قيمة "{$a->label}" الحد الأقصى للطول البالغ {$a->max} حرفاً.';
$string['errorinvalidnumber'] = 'أدخل رقماً صحيحاً للحقل "{$a}".';
$string['errorinvalidoption'] = 'الخيار المحدد للحقل "{$a}" غير صالح.';
$string['errorinvalidtime'] = 'أدخل وقتاً صحيحاً للحقل "{$a}".';
$string['errorinvalidtype'] = 'نوع الحقل "{$a}" غير مدعوم في المخطط الشرطي.';
$string['errorinvalidurl'] = 'أدخل رابط http:// أو https:// صحيحاً للحقل "{$a}".';
$string['errorjsonmissingnodes'] = 'يجب أن يحتوي مخطط JSON على مصفوفة "nodes".';
$string['errornumbermax'] = 'يجب أن تكون قيمة "{$a->label}" على الأكثر {$a->max}.';
$string['errornumbermin'] = 'يجب أن تكون قيمة "{$a->label}" على الأقل {$a->min}.';
$string['erroroptionlabelless'] = 'يجب أن يحتوي كل خيار في "{$a}" على تسمية غير فارغة.';
$string['errorrequiredempty'] = 'هذا الحقل مطلوب.';
$string['errorrequirednode'] = 'الحقل "{$a}" مطلوب.';
$string['errorschemarequired'] = 'عرّف حقلاً رئيسياً واحداً على الأقل في الشجرة الشرطية.';
$string['errorschemarootmissing'] = 'يجب أن يحتوي المخطط الشرطي على حقل رئيسي واحد على الأقل.';
$string['exitfullscreen'] = 'إنهاء ملء الشاشة';
$string['expand'] = 'توسيع';
$string['fieldlabel'] = 'تسمية الحقل';
$string['fieldrequired'] = 'مطلوب عند الظهور';
$string['fieldtype'] = 'نوع الحقل';
$string['fullscreen'] = 'ملء الشاشة';
$string['helptext'] = 'نص المساعدة';
$string['hideindisplay'] = 'إخفاء من العرض في المقرر';
$string['jsonapplied'] = 'تم تطبيق مخطط JSON بنجاح.';
$string['jsoncopied'] = 'تم نسخ مخطط JSON إلى الحافظة.';
$string['jsonexportimport'] = 'استيراد / تصدير JSON';
$string['loadpreset'] = 'قوالب جاهزة';
$string['maxlength'] = 'الحد الأقصى للطول';
$string['maxvalue'] = 'القيمة القصوى';
$string['minvalue'] = 'القيمة الدنيا';
$string['mobilecourseinfo'] = 'تفاصيل المقرر';
$string['mobilenoconditionalfields'] = 'لا تتوفر تفاصيل شرطية لهذا المقرر.';
$string['movedown'] = 'تحريك للأسفل';
$string['moveup'] = 'تحريك للأعلى';
$string['nojsnotice'] = 'يتطلب استخدام الحقول الشرطية التفاعلية تفعيل JavaScript.';
$string['optionlabel'] = 'تسمية الخيار';
$string['options'] = 'الخيارات';
$string['placeholder'] = 'نص تلميحي';
$string['pluginname'] = 'حقل شرطي';
$string['preset_certificate'] = 'الشهادة والرسوم';
$string['preset_combined'] = 'نمط التقديم + الشهادة';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'نمط تقديم المقرر (عن بُعد / حضوري)';
$string['preset_node_certificate'] = 'هل يتضمن شهادة؟';
$string['preset_node_certfees'] = 'رسوم الشهادة';
$string['preset_node_certformat'] = 'صيغة الشهادة';
$string['preset_node_deliverymode'] = 'نمط التقديم';
$string['preset_node_meetinglink'] = 'رابط الاجتماع';
$string['preset_node_place'] = 'المكان / القاعة';
$string['preset_node_platform'] = 'المنصة';
$string['preset_node_sessiontime'] = 'وقت الجلسة';
$string['preset_node_sessiontype'] = 'نوع الجلسة';
$string['preset_opt_asynchronous'] = 'غير متزامن';
$string['preset_opt_electronic'] = 'إلكترونية';
$string['preset_opt_free'] = 'مجانية';
$string['preset_opt_offline'] = 'حضوري';
$string['preset_opt_online'] = 'عن بُعد (أونلاين)';
$string['preset_opt_paper'] = 'ورقية';
$string['preset_opt_synchronous'] = 'متزامن';
$string['preset_opt_withfees'] = 'برسوم';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'مثال: المقر الرئيسي، قاعة 204';
$string['preset_placeholder_platform'] = 'مثال: Google Meet، Zoom';
$string['previewempty'] = 'اختر أو املأ الخيارات أعلاه لمعاينة مخرجات العرض في المقرر.';
$string['previewoutput'] = 'معاينة العرض في المقرر';
$string['privacy:metadata'] = 'لا يخزن ملحق الحقل الشرطي أي بيانات شخصية خاصة به.';
$string['rows'] = 'عدد أسطر مربع النص';
$string['selectanoption'] = 'اختر خياراً...';
$string['specificsettings'] = 'إعدادات الحقل الشرطي';
$string['stepvalue'] = 'الخطوة';
$string['tabbuilder'] = 'المنشئ';
$string['tabjson'] = 'استيراد / تصدير JSON';
$string['tabpreview'] = 'معاينة مباشرة';
$string['type_date'] = 'تاريخ';
$string['type_datetime'] = 'تاريخ ووقت';
$string['type_multiselect'] = 'اختيار متعدد';
$string['type_number'] = 'رقم';
$string['type_radio'] = 'أزرار اختيار';
$string['type_select'] = 'قائمة منسدلة';
$string['type_text'] = 'نص قصير';
$string['type_textarea'] = 'نص طويل';
$string['type_time'] = 'وقت';
$string['type_url'] = 'رابط إلكتروني';
$string['type_yesno'] = 'تبديل نعم / لا';
$string['yesno_no'] = 'لا';
$string['yesno_yes'] = 'نعم';
