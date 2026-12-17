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
 * Indonesian language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Tambah bidang turunan';
$string['addoption'] = 'Tambah opsi';
$string['addrootfield'] = 'Tambah bidang utama';
$string['applyjson'] = 'Terapkan JSON';
$string['builderempty'] = 'Belum ada bidang yang ditentukan. Tambahkan bidang utama atau muat templat awal untuk memulai.';
$string['builderschema'] = 'Pembuat pohon bersyarat';
$string['builderschema_help'] = 'Bangun satu atau lebih pohon bersyarat hierarkis. Bidang bercabang (dropdown, tombol radio, ya/tidak, pilih banyak) dapat menampilkan bidang turunan bersarang untuk setiap opsi.';
$string['childfields'] = 'Bidang turunan';
$string['collapse'] = 'Ciutkan';
$string['confirmtypechange'] = 'Mengubah bidang ini ke tipe non-bercabang akan menghapus semua bidang turunan bersarang di bawah opsinya. Lanjutkan?';
$string['copyjson'] = 'Salin JSON';
$string['defaultvalue'] = 'Nilai bawaan';
$string['delete'] = 'Hapus';
$string['displaymode'] = 'Mode tampilan kursus';
$string['displaymode_badges'] = 'Lencana berlabel';
$string['displaymode_breadcrumb'] = 'Jejak navigasi ringkas';
$string['displaymode_help'] = 'Pilih cara menampilkan nilai bersyarat yang tersimpan pada daftar dan detail kursus.';
$string['displaymode_list'] = 'Daftar kunci-nilai terstruktur';
$string['duplicate'] = 'Duplikat';
$string['errorbranchingneedsoptions'] = 'Bidang bercabang "{$a}" harus memiliki minimal satu opsi.';
$string['errorduplicateid'] = 'Ditemukan pengidentifikasi simpul atau opsi ganda "{$a}" dalam skema.';
$string['errorinvaliddate'] = 'Masukkan tanggal yang valid untuk "{$a}".';
$string['errorinvaliddatetime'] = 'Masukkan tanggal dan waktu yang valid untuk "{$a}".';
$string['errorinvaliddisplaymode'] = 'Mode tampilan kursus yang dipilih tidak valid.';
$string['errorinvalidid'] = 'Pengidentifikasi "{$a}" tidak valid dalam skema bersyarat.';
$string['errorinvalidjson'] = 'JSON tidak valid dalam skema bersyarat: {$a}';
$string['errorinvalidmaxlength'] = 'Nilai untuk "{$a->label}" melebihi panjang maksimum {$a->max} karakter.';
$string['errorinvalidnumber'] = 'Masukkan angka yang valid untuk "{$a}".';
$string['errorinvalidoption'] = 'Opsi yang dipilih tidak valid untuk "{$a}".';
$string['errorinvalidtime'] = 'Masukkan waktu yang valid untuk "{$a}".';
$string['errorinvalidtype'] = 'Tipe simpul "{$a}" tidak didukung dalam skema bersyarat.';
$string['errorinvalidurl'] = 'Masukkan URL http:// atau https:// yang valid untuk "{$a}".';
$string['errorjsonmissingnodes'] = 'Skema JSON harus berisi larik "nodes".';
$string['errornumbermax'] = 'Nilai untuk "{$a->label}" maksimal harus {$a->max}.';
$string['errornumbermin'] = 'Nilai untuk "{$a->label}" minimal harus {$a->min}.';
$string['erroroptionlabelless'] = 'Setiap opsi di "{$a}" harus memiliki label yang tidak kosong.';
$string['errorrequiredempty'] = 'Bidang ini wajib diisi.';
$string['errorrequirednode'] = '"{$a}" wajib diisi.';
$string['errorschemarequired'] = 'Tentukan minimal satu bidang utama dalam pohon bersyarat.';
$string['errorschemarootmissing'] = 'Skema bersyarat harus berisi minimal satu bidang utama.';
$string['exitfullscreen'] = 'Keluar dari layar penuh';
$string['expand'] = 'Bentangkan';
$string['fieldlabel'] = 'Label bidang';
$string['fieldrequired'] = 'Wajib saat terlihat';
$string['fieldtype'] = 'Tipe bidang';
$string['fullscreen'] = 'Layar penuh';
$string['helptext'] = 'Teks bantuan';
$string['hideindisplay'] = 'Sembunyikan dari tampilan kursus';
$string['jsonapplied'] = 'Skema JSON berhasil diterapkan.';
$string['jsoncopied'] = 'Skema JSON disalin ke papan klip.';
$string['jsonexportimport'] = 'Impor / ekspor JSON';
$string['loadpreset'] = 'Templat awal';
$string['maxlength'] = 'Panjang maksimum';
$string['maxvalue'] = 'Nilai maksimum';
$string['minvalue'] = 'Nilai minimum';
$string['mobilecourseinfo'] = 'Detail kursus';
$string['mobilenoconditionalfields'] = 'Tidak ada detail kursus bersyarat yang tersedia untuk kursus ini.';
$string['movedown'] = 'Pindah ke bawah';
$string['moveup'] = 'Pindah ke atas';
$string['nojsnotice'] = 'JavaScript diperlukan untuk menggunakan bidang bersyarat interaktif.';
$string['optionlabel'] = 'Label opsi';
$string['options'] = 'Opsi';
$string['placeholder'] = 'Teks penampung';
$string['pluginname'] = 'Bidang bersyarat';
$string['preset_certificate'] = 'Sertifikat & biaya';
$string['preset_combined'] = 'Mode penyampaian + sertifikat';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Mode penyampaian kursus (Daring / Luring)';
$string['preset_node_certificate'] = 'Menyertakan sertifikat?';
$string['preset_node_certfees'] = 'Biaya sertifikat';
$string['preset_node_certformat'] = 'Format sertifikat';
$string['preset_node_deliverymode'] = 'Mode penyampaian';
$string['preset_node_meetinglink'] = 'Tautan rapat';
$string['preset_node_place'] = 'Tempat / Ruang';
$string['preset_node_platform'] = 'Platform';
$string['preset_node_sessiontime'] = 'Waktu sesi';
$string['preset_node_sessiontype'] = 'Jenis sesi';
$string['preset_opt_asynchronous'] = 'Asinkron';
$string['preset_opt_electronic'] = 'Elektronik';
$string['preset_opt_free'] = 'Gratis';
$string['preset_opt_offline'] = 'Luring';
$string['preset_opt_online'] = 'Daring';
$string['preset_opt_paper'] = 'Cetak';
$string['preset_opt_synchronous'] = 'Sinkron';
$string['preset_opt_withfees'] = 'Berbayar';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'mis. Kampus Utama, Ruang 204';
$string['preset_placeholder_platform'] = 'mis. Google Meet, Zoom';
$string['previewempty'] = 'Pilih atau isi opsi di atas untuk mempratinjau tampilan kursus.';
$string['previewoutput'] = 'Pratinjau tampilan kursus';
$string['privacy:metadata'] = 'Plugin Bidang bersyarat tidak menyimpan data pribadi apa pun miliknya sendiri.';
$string['rows'] = 'Baris area teks';
$string['selectanoption'] = 'Pilih sebuah opsi...';
$string['specificsettings'] = 'Pengaturan bidang bersyarat';
$string['stepvalue'] = 'Langkah';
$string['tabbuilder'] = 'Pembuat';
$string['tabjson'] = 'Impor / ekspor JSON';
$string['tabpreview'] = 'Pratinjau langsung';
$string['type_date'] = 'Tanggal';
$string['type_datetime'] = 'Tanggal & waktu';
$string['type_multiselect'] = 'Pilih banyak';
$string['type_number'] = 'Angka';
$string['type_radio'] = 'Tombol radio';
$string['type_select'] = 'Pilihan dropdown';
$string['type_text'] = 'Teks pendek';
$string['type_textarea'] = 'Area teks';
$string['type_time'] = 'Waktu';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Tombol Ya / Tidak';
$string['yesno_no'] = 'Tidak';
$string['yesno_yes'] = 'Ya';
