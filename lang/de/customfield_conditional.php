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
 * German language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Unterfeld hinzufügen';
$string['addoption'] = 'Option hinzufügen';
$string['addrootfield'] = 'Stammfeld hinzufügen';
$string['applyjson'] = 'JSON anwenden';
$string['builderempty'] = 'Noch keine Felder definiert. Fügen Sie ein Stammfeld hinzu oder laden Sie eine Vorlage.';
$string['builderschema'] = 'Bedingter Baum-Editor';
$string['builderschema_help'] = 'Erstellen Sie einen oder mehrere hierarchische bedingte Bäume. Verzweigende Felder (Dropdown, Optionsfelder, Ja/Nein, Mehrfachauswahl) können für jede Option verschachtelte Unterfelder einblenden.';
$string['childfields'] = 'Unterfelder';
$string['collapse'] = 'Einklappen';
$string['confirmtypechange'] = 'Beim Wechsel zu einem nicht verzweigenden Feldtyp werden alle verschachtelten Unterfelder unter den Optionen entfernt. Fortfahren?';
$string['copyjson'] = 'JSON kopieren';
$string['defaultvalue'] = 'Standardwert';
$string['delete'] = 'Löschen';
$string['displaymode'] = 'Anzeigemodus im Kurs';
$string['displaymode_badges'] = 'Beschriftete Badges';
$string['displaymode_breadcrumb'] = 'Kompakter Brotkrumenpfad';
$string['displaymode_help'] = 'Wählen Sie, wie gespeicherte bedingte Werte in Kurslisten und Kursdetails angezeigt werden.';
$string['displaymode_list'] = 'Strukturierte Schlüssel-Wert-Liste';
$string['duplicate'] = 'Duplizieren';
$string['errorbranchingneedsoptions'] = 'Das verzweigende Feld „{$a}“ muss mindestens eine Option definieren.';
$string['errorduplicateid'] = 'Doppelte Knoten- oder Options-ID „{$a}“ im Schema gefunden.';
$string['errorinvaliddate'] = 'Geben Sie ein gültiges Datum für „{$a}“ ein.';
$string['errorinvaliddatetime'] = 'Geben Sie ein gültiges Datum und eine gültige Uhrzeit für „{$a}“ ein.';
$string['errorinvaliddisplaymode'] = 'Ungültiger Kursanzeigemodus ausgewählt.';
$string['errorinvalidid'] = 'Ungültige Kennung „{$a}“ im bedingten Schema.';
$string['errorinvalidjson'] = 'Ungültiges JSON im bedingten Schema: {$a}';
$string['errorinvalidmaxlength'] = 'Der Wert für „{$a->label}“ überschreitet die maximale Länge von {$a->max} Zeichen.';
$string['errorinvalidnumber'] = 'Geben Sie eine gültige Zahl für „{$a}“ ein.';
$string['errorinvalidoption'] = 'Ungültige Option für „{$a}“ ausgewählt.';
$string['errorinvalidtime'] = 'Geben Sie eine gültige Uhrzeit für „{$a}“ ein.';
$string['errorinvalidtype'] = 'Nicht unterstützter Knotentyp „{$a}“ im bedingten Schema.';
$string['errorinvalidurl'] = 'Geben Sie eine gültige http://- oder https://-URL für „{$a}“ ein.';
$string['errorjsonmissingnodes'] = 'Das Schema-JSON muss ein „nodes“-Array enthalten.';
$string['errornumbermax'] = 'Der Wert für „{$a->label}“ darf höchstens {$a->max} betragen.';
$string['errornumbermin'] = 'Der Wert für „{$a->label}“ muss mindestens {$a->min} betragen.';
$string['erroroptionlabelless'] = 'Jede Option in „{$a}“ muss eine nicht leere Beschriftung haben.';
$string['errorrequiredempty'] = 'Dieses Feld ist erforderlich.';
$string['errorrequirednode'] = '„{$a}“ ist erforderlich.';
$string['errorschemarequired'] = 'Definieren Sie mindestens ein Stammfeld im bedingten Baum.';
$string['errorschemarootmissing'] = 'Das bedingte Schema muss mindestens ein Stammfeld enthalten.';
$string['exitfullscreen'] = 'Vollbild beenden';
$string['expand'] = 'Ausklappen';
$string['fieldlabel'] = 'Feldbezeichnung';
$string['fieldrequired'] = 'Erforderlich wenn sichtbar';
$string['fieldtype'] = 'Feldtyp';
$string['fullscreen'] = 'Vollbild';
$string['helptext'] = 'Hilfetext';
$string['hideindisplay'] = 'In der Kursanzeige ausblenden';
$string['jsonapplied'] = 'JSON-Schema erfolgreich angewendet.';
$string['jsoncopied'] = 'Schema-JSON in die Zwischenablage kopiert.';
$string['jsonexportimport'] = 'JSON-Import / -Export';
$string['loadpreset'] = 'Startvorlagen';
$string['maxlength'] = 'Maximale Länge';
$string['maxvalue'] = 'Maximalwert';
$string['minvalue'] = 'Minimalwert';
$string['mobilecourseinfo'] = 'Kursdetails';
$string['mobilenoconditionalfields'] = 'Für diesen Kurs sind keine bedingten Kursdetails verfügbar.';
$string['movedown'] = 'Nach unten';
$string['moveup'] = 'Nach oben';
$string['nojsnotice'] = 'Für die interaktiven bedingten Felder ist JavaScript erforderlich.';
$string['optionlabel'] = 'Optionsbezeichnung';
$string['options'] = 'Optionen';
$string['placeholder'] = 'Platzhalter';
$string['pluginname'] = 'Bedingtes Feld';
$string['preset_certificate'] = 'Zertifikat & Gebühren';
$string['preset_combined'] = 'Durchführungsart + Zertifikat';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Kursdurchführung (Online / Präsenz)';
$string['preset_node_certificate'] = 'Zertifikat enthalten?';
$string['preset_node_certfees'] = 'Zertifikatsgebühren';
$string['preset_node_certformat'] = 'Zertifikatsformat';
$string['preset_node_deliverymode'] = 'Durchführungsart';
$string['preset_node_meetinglink'] = 'Meeting-Link';
$string['preset_node_place'] = 'Ort / Raum';
$string['preset_node_platform'] = 'Plattform';
$string['preset_node_sessiontime'] = 'Sitzungszeit';
$string['preset_node_sessiontype'] = 'Sitzungstyp';
$string['preset_opt_asynchronous'] = 'Asynchron';
$string['preset_opt_electronic'] = 'Elektronisch';
$string['preset_opt_free'] = 'Kostenlos';
$string['preset_opt_offline'] = 'Präsenz';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Papier';
$string['preset_opt_synchronous'] = 'Synchron';
$string['preset_opt_withfees'] = 'Kostenpflichtig';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'z. B. Hauptcampus, Raum 204';
$string['preset_placeholder_platform'] = 'z. B. Google Meet, Zoom';
$string['previewempty'] = 'Wählen oder füllen Sie oben Optionen aus, um die Kursanzeige vorab anzuzeigen.';
$string['previewoutput'] = 'Vorschau der Kursanzeige';
$string['privacy:metadata'] = 'Das Plugin Bedingtes Feld speichert keine eigenen personenbezogenen Daten.';
$string['rows'] = 'Textbereich-Zeilen';
$string['selectanoption'] = 'Option auswählen...';
$string['specificsettings'] = 'Einstellungen für bedingte Felder';
$string['stepvalue'] = 'Schrittweite';
$string['tabbuilder'] = 'Editor';
$string['tabjson'] = 'JSON-Import / -Export';
$string['tabpreview'] = 'Live-Vorschau';
$string['type_date'] = 'Datum';
$string['type_datetime'] = 'Datum & Uhrzeit';
$string['type_multiselect'] = 'Mehrfachauswahl';
$string['type_number'] = 'Zahl';
$string['type_radio'] = 'Optionsfelder';
$string['type_select'] = 'Dropdown-Auswahl';
$string['type_text'] = 'Kurzer Text';
$string['type_textarea'] = 'Textbereich';
$string['type_time'] = 'Uhrzeit';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Ja / Nein-Schalter';
$string['yesno_no'] = 'Nein';
$string['yesno_yes'] = 'Ja';
