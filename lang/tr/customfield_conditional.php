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
 * Turkish language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Alt alan ekle';
$string['addoption'] = 'Seçenek ekle';
$string['addrootfield'] = 'Kök alan ekle';
$string['applyjson'] = 'JSON uygula';
$string['builderempty'] = 'Henüz alan tanımlanmadı. Başlamak için bir kök alan ekleyin veya hazır şablon yükleyin.';
$string['builderschema'] = 'Koşullu ağaç oluşturucu';
$string['builderschema_help'] = 'Bir veya daha fazla hiyerarşik koşullu ağaç oluşturun. Dallanan alanlar (açılır liste, radyo düğmeleri, evet/hayır, çoklu seçim) her seçenek için iç içe alt alanlar gösterebilir.';
$string['childfields'] = 'Alt alanlar';
$string['collapse'] = 'Daralt';
$string['confirmtypechange'] = 'Bu alanı dallanmayan bir türe değiştirmek, seçeneklerinin altındaki tüm iç içe alt alanları kaldıracaktır. Devam edilsin mi?';
$string['copyjson'] = 'JSON kopyala';
$string['defaultvalue'] = 'Varsayılan değer';
$string['delete'] = 'Sil';
$string['displaymode'] = 'Ders görünüm modu';
$string['displaymode_badges'] = 'Etiketli rozetler';
$string['displaymode_breadcrumb'] = 'Kompakt gezinme yolu';
$string['displaymode_help'] = 'Kaydedilen koşullu değerlerin ders listelerinde ve ders ayrıntılarında nasıl görüntüleneceğini seçin.';
$string['displaymode_list'] = 'Yapılandırılmış anahtar-değer listesi';
$string['duplicate'] = 'Çoğalt';
$string['errorbranchingneedsoptions'] = '"{$a}" dallanan alanı en az bir seçenek tanımlamalıdır.';
$string['errorduplicateid'] = 'Şemada yinelenen düğüm veya seçenek kimliği "{$a}" bulundu.';
$string['errorinvaliddate'] = '"{$a}" için geçerli bir tarih girin.';
$string['errorinvaliddatetime'] = '"{$a}" için geçerli bir tarih ve saat girin.';
$string['errorinvaliddisplaymode'] = 'Geçersiz ders görünüm modu seçildi.';
$string['errorinvalidid'] = 'Koşullu şemada geçersiz kimlik "{$a}".';
$string['errorinvalidjson'] = 'Koşullu şemada geçersiz JSON: {$a}';
$string['errorinvalidmaxlength'] = '"{$a->label}" değeri {$a->max} karakterlik maksimum uzunluğu aşıyor.';
$string['errorinvalidnumber'] = '"{$a}" için geçerli bir sayı girin.';
$string['errorinvalidoption'] = '"{$a}" için geçersiz seçenek seçildi.';
$string['errorinvalidtime'] = '"{$a}" için geçerli bir saat girin.';
$string['errorinvalidtype'] = 'Koşullu şemada desteklenmeyen düğüm türü "{$a}".';
$string['errorinvalidurl'] = '"{$a}" için geçerli bir http:// veya https:// URL\'si girin.';
$string['errorjsonmissingnodes'] = 'Şema JSON\'u bir "nodes" dizisi içermelidir.';
$string['errornumbermax'] = '"{$a->label}" değeri en fazla {$a->max} olmalıdır.';
$string['errornumbermin'] = '"{$a->label}" değeri en az {$a->min} olmalıdır.';
$string['erroroptionlabelless'] = '"{$a}" içindeki her seçeneğin boş olmayan bir etiketi olmalıdır.';
$string['errorrequiredempty'] = 'Bu alan zorunludur.';
$string['errorrequirednode'] = '"{$a}" zorunludur.';
$string['errorschemarequired'] = 'Koşullu ağaçta en az bir kök alan tanımlayın.';
$string['errorschemarootmissing'] = 'Koşullu şema en az bir kök alan içermelidir.';
$string['exitfullscreen'] = 'Tam ekrandan çık';
$string['expand'] = 'Genişlet';
$string['fieldlabel'] = 'Alan etiketi';
$string['fieldrequired'] = 'Görünür olduğunda zorunlu';
$string['fieldtype'] = 'Alan türü';
$string['fullscreen'] = 'Tam ekran';
$string['helptext'] = 'Yardım metni';
$string['hideindisplay'] = 'Ders görünümünden gizle';
$string['jsonapplied'] = 'JSON şeması başarıyla uygulandı.';
$string['jsoncopied'] = 'Şema JSON panoya kopyalandı.';
$string['jsonexportimport'] = 'JSON içe / dışa aktar';
$string['loadpreset'] = 'Başlangıç şablonları';
$string['maxlength'] = 'Maksimum uzunluk';
$string['maxvalue'] = 'Maksimum değer';
$string['minvalue'] = 'Minimum değer';
$string['mobilecourseinfo'] = 'Ders ayrıntıları';
$string['mobilenoconditionalfields'] = 'Bu ders için koşullu ders ayrıntısı mevcut değil.';
$string['movedown'] = 'Aşağı taşı';
$string['moveup'] = 'Yukarı taşı';
$string['nojsnotice'] = 'Etkileşimli koşullu alanları kullanmak için JavaScript gereklidir.';
$string['optionlabel'] = 'Seçenek etiketi';
$string['options'] = 'Seçenekler';
$string['placeholder'] = 'Yer tutucu';
$string['pluginname'] = 'Koşullu alan';
$string['preset_certificate'] = 'Sertifika ve ücretler';
$string['preset_combined'] = 'Sunum modu + sertifika';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Ders sunum modu (Çevrimiçi / Yüz yüze)';
$string['preset_node_certificate'] = 'Sertifika içeriyor mu?';
$string['preset_node_certfees'] = 'Sertifika ücreti';
$string['preset_node_certformat'] = 'Sertifika biçimi';
$string['preset_node_deliverymode'] = 'Sunum modu';
$string['preset_node_meetinglink'] = 'Toplantı bağlantısı';
$string['preset_node_place'] = 'Yer / Salon';
$string['preset_node_platform'] = 'Platform';
$string['preset_node_sessiontime'] = 'Oturum saati';
$string['preset_node_sessiontype'] = 'Oturum türü';
$string['preset_opt_asynchronous'] = 'Eşzamansız';
$string['preset_opt_electronic'] = 'Elektronik';
$string['preset_opt_free'] = 'Ücretsiz';
$string['preset_opt_offline'] = 'Yüz yüze';
$string['preset_opt_online'] = 'Çevrimiçi';
$string['preset_opt_paper'] = 'Basılı';
$string['preset_opt_synchronous'] = 'Eşzamanlı';
$string['preset_opt_withfees'] = 'Ücretli';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'örn. Ana Kampüs, Derslik 204';
$string['preset_placeholder_platform'] = 'örn. Google Meet, Zoom';
$string['previewempty'] = 'Ders görünümü çıktısını önizlemek için yukarıdaki seçenekleri seçin veya doldurun.';
$string['previewoutput'] = 'Ders görünümü önizlemesi';
$string['privacy:metadata'] = 'Koşullu alan eklentisi kendi başına herhangi bir kişisel veri saklamaz.';
$string['rows'] = 'Metin alanı satırları';
$string['selectanoption'] = 'Bir seçenek seçin...';
$string['specificsettings'] = 'Koşullu alan ayarları';
$string['stepvalue'] = 'Adım';
$string['tabbuilder'] = 'Oluşturucu';
$string['tabjson'] = 'JSON içe / dışa aktar';
$string['tabpreview'] = 'Canlı önizleme';
$string['type_date'] = 'Tarih';
$string['type_datetime'] = 'Tarih ve saat';
$string['type_multiselect'] = 'Çoklu seçim';
$string['type_number'] = 'Sayı';
$string['type_radio'] = 'Radyo düğmeleri';
$string['type_select'] = 'Açılır liste';
$string['type_text'] = 'Kısa metin';
$string['type_textarea'] = 'Metin alanı';
$string['type_time'] = 'Saat';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Evet / Hayır anahtarı';
$string['yesno_no'] = 'Hayır';
$string['yesno_yes'] = 'Evet';
