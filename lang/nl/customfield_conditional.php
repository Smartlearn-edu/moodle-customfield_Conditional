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
 * Dutch language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Subveld toevoegen';
$string['addoption'] = 'Optie toevoegen';
$string['addrootfield'] = 'Hoofdveld toevoegen';
$string['applyjson'] = 'JSON toepassen';
$string['builderempty'] = 'Nog geen velden gedefinieerd. Voeg een hoofdveld toe of laad een startsjabloon om te beginnen.';
$string['builderschema'] = 'Voorwaardelijke boomstructuur-bouwer';
$string['builderschema_help'] = 'Bouw een of meer hiërarchische voorwaardelijke bomen. Vertakkende velden (keuzelijst, keuzerondjes, ja/nee, meervoudige selectie) kunnen per optie geneste subvelden tonen.';
$string['childfields'] = 'Subvelden';
$string['collapse'] = 'Samenvouwen';
$string['confirmtypechange'] = 'Als u dit veld wijzigt naar een niet-vertakkend type, worden alle geneste subvelden onder de opties verwijderd. Doorgaan?';
$string['copyjson'] = 'JSON kopiëren';
$string['defaultvalue'] = 'Standaardwaarde';
$string['delete'] = 'Verwijderen';
$string['displaymode'] = 'Cursusweergavemodus';
$string['displaymode_badges'] = 'Gelabelde badges';
$string['displaymode_breadcrumb'] = 'Compact kruimelpad';
$string['displaymode_help'] = 'Kies hoe opgeslagen voorwaardelijke waarden worden weergegeven in cursusoverzichten en cursusdetails.';
$string['displaymode_list'] = 'Gestructureerde sleutel-waardelijst';
$string['duplicate'] = 'Dupliceren';
$string['errorbranchingneedsoptions'] = 'Vertakkend veld "{$a}" moet ten minste één optie definiëren.';
$string['errorduplicateid'] = 'Dubbele knooppunt- of optie-ID "{$a}" gevonden in schema.';
$string['errorinvaliddate'] = 'Voer een geldige datum in voor "{$a}".';
$string['errorinvaliddatetime'] = 'Voer een geldige datum en tijd in voor "{$a}".';
$string['errorinvaliddisplaymode'] = 'Ongeldige cursusweergavemodus geselecteerd.';
$string['errorinvalidid'] = 'Ongeldige identificatie "{$a}" in voorwaardelijk schema.';
$string['errorinvalidjson'] = 'Ongeldige JSON in voorwaardelijk schema: {$a}';
$string['errorinvalidmaxlength'] = 'Waarde voor "{$a->label}" overschrijdt de maximale lengte van {$a->max} tekens.';
$string['errorinvalidnumber'] = 'Voer een geldig getal in voor "{$a}".';
$string['errorinvalidoption'] = 'Ongeldige optie geselecteerd voor "{$a}".';
$string['errorinvalidtime'] = 'Voer een geldige tijd in voor "{$a}".';
$string['errorinvalidtype'] = 'Niet-ondersteund knooppunttype "{$a}" in voorwaardelijk schema.';
$string['errorinvalidurl'] = 'Voer een geldige http:// of https:// URL in voor "{$a}".';
$string['errorjsonmissingnodes'] = 'Schema-JSON moet een "nodes"-array bevatten.';
$string['errornumbermax'] = 'Waarde voor "{$a->label}" mag maximaal {$a->max} zijn.';
$string['errornumbermin'] = 'Waarde voor "{$a->label}" moet minimaal {$a->min} zijn.';
$string['erroroptionlabelless'] = 'Elke optie in "{$a}" moet een niet-leeg label hebben.';
$string['errorrequiredempty'] = 'Dit veld is verplicht.';
$string['errorrequirednode'] = '"{$a}" is verplicht.';
$string['errorschemarequired'] = 'Definieer ten minste één hoofdveld in de voorwaardelijke boom.';
$string['errorschemarootmissing'] = 'Voorwaardelijk schema moet ten minste één hoofdveld bevatten.';
$string['exitfullscreen'] = 'Volledig scherm verlaten';
$string['expand'] = 'Uitvouwen';
$string['fieldlabel'] = 'Veldlabel';
$string['fieldrequired'] = 'Verplicht indien zichtbaar';
$string['fieldtype'] = 'Veldtype';
$string['fullscreen'] = 'Volledig scherm';
$string['helptext'] = 'Helptekst';
$string['hideindisplay'] = 'Verbergen in cursusweergave';
$string['jsonapplied'] = 'JSON-schema succesvol toegepast.';
$string['jsoncopied'] = 'Schema-JSON gekopieerd naar klembord.';
$string['jsonexportimport'] = 'JSON importeren / exporteren';
$string['loadpreset'] = 'Startsjablonen';
$string['maxlength'] = 'Maximale lengte';
$string['maxvalue'] = 'Maximumwaarde';
$string['minvalue'] = 'Minimumwaarde';
$string['mobilecourseinfo'] = 'Cursusdetails';
$string['mobilenoconditionalfields'] = 'Er zijn geen voorwaardelijke cursusdetails beschikbaar voor deze cursus.';
$string['movedown'] = 'Omlaag verplaatsen';
$string['moveup'] = 'Omhoog verplaatsen';
$string['nojsnotice'] = 'JavaScript is vereist om de interactieve voorwaardelijke velden te gebruiken.';
$string['optionlabel'] = 'Optielabel';
$string['options'] = 'Opties';
$string['placeholder'] = 'Plaatshouder';
$string['pluginname'] = 'Voorwaardelijk veld';
$string['preset_certificate'] = 'Certificaat & kosten';
$string['preset_combined'] = 'Aanbiedingsvorm + certificaat';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Cursusaanbod (Online / Klassikaal)';
$string['preset_node_certificate'] = 'Inclusief certificaat?';
$string['preset_node_certfees'] = 'Certificaatkosten';
$string['preset_node_certformat'] = 'Certificaatformaat';
$string['preset_node_deliverymode'] = 'Aanbiedingsvorm';
$string['preset_node_meetinglink'] = 'Vergaderlink';
$string['preset_node_place'] = 'Locatie / Lokaal';
$string['preset_node_platform'] = 'Platform';
$string['preset_node_sessiontime'] = 'Sessietijd';
$string['preset_node_sessiontype'] = 'Sessietype';
$string['preset_opt_asynchronous'] = 'Asynchroon';
$string['preset_opt_electronic'] = 'Elektronisch';
$string['preset_opt_free'] = 'Gratis';
$string['preset_opt_offline'] = 'Klassikaal';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Papier';
$string['preset_opt_synchronous'] = 'Synchroon';
$string['preset_opt_withfees'] = 'Met kosten';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'bijv. Hoofdcampus, Lokaal 204';
$string['preset_placeholder_platform'] = 'bijv. Google Meet, Zoom';
$string['previewempty'] = 'Selecteer of vul hierboven opties in om de cursusweergave te bekijken.';
$string['previewoutput'] = 'Voorbeeld cursusweergave';
$string['privacy:metadata'] = 'De plugin Voorwaardelijk veld slaat zelf geen persoonlijke gegevens op.';
$string['rows'] = 'Rijen van tekstgebied';
$string['selectanoption'] = 'Selecteer een optie...';
$string['specificsettings'] = 'Instellingen voorwaardelijk veld';
$string['stepvalue'] = 'Stap';
$string['tabbuilder'] = 'Bouwer';
$string['tabjson'] = 'JSON importeren / exporteren';
$string['tabpreview'] = 'Live voorbeeld';
$string['type_date'] = 'Datum';
$string['type_datetime'] = 'Datum & tijd';
$string['type_multiselect'] = 'Meervoudige selectie';
$string['type_number'] = 'Getal';
$string['type_radio'] = 'Keuzerondjes';
$string['type_select'] = 'Keuzelijst';
$string['type_text'] = 'Korte tekst';
$string['type_textarea'] = 'Tekstgebied';
$string['type_time'] = 'Tijd';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Ja / Nee-schakelaar';
$string['yesno_no'] = 'Nee';
$string['yesno_yes'] = 'Ja';
