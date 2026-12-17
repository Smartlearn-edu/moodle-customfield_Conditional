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
 * Polish language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Dodaj pole podrzędne';
$string['addoption'] = 'Dodaj opcję';
$string['addrootfield'] = 'Dodaj pole główne';
$string['applyjson'] = 'Zastosuj JSON';
$string['builderempty'] = 'Nie zdefiniowano jeszcze żadnych pól. Dodaj pole główne lub wczytaj szablon początkowy, aby zacząć.';
$string['builderschema'] = 'Kreator drzewa warunkowego';
$string['builderschema_help'] = 'Zbuduj jedno lub więcej hierarchicznych drzew warunkowych. Pola rozgałęziające (lista rozwijana, przyciski wyboru, tak/nie, wybór wielokrotny) mogą odsłaniać zagnieżdżone pola podrzędne dla każdej opcji.';
$string['childfields'] = 'Pola podrzędne';
$string['collapse'] = 'Zwiń';
$string['confirmtypechange'] = 'Zmiana tego pola na typ nierozgałęziający usunie wszystkie zagnieżdżone pola podrzędne pod jego opcjami. Kontynuować?';
$string['copyjson'] = 'Kopiuj JSON';
$string['defaultvalue'] = 'Wartość domyślna';
$string['delete'] = 'Usuń';
$string['displaymode'] = 'Tryb wyświetlania w kursie';
$string['displaymode_badges'] = 'Etykiety (odznaki)';
$string['displaymode_breadcrumb'] = 'Zwięzła ścieżka okruszków';
$string['displaymode_help'] = 'Wybierz sposób wyświetlania zapisanych wartości warunkowych na listach i w szczegółach kursu.';
$string['displaymode_list'] = 'Ustrukturyzowana lista klucz-wartość';
$string['duplicate'] = 'Duplikuj';
$string['errorbranchingneedsoptions'] = 'Pole rozgałęziające „{$a}” musi definiować co najmniej jedną opcję.';
$string['errorduplicateid'] = 'Znaleziono zduplikowany identyfikator węzła lub opcji „{$a}” w schemacie.';
$string['errorinvaliddate'] = 'Wprowadź prawidłową datę dla „{$a}”.';
$string['errorinvaliddatetime'] = 'Wprowadź prawidłową datę i godzinę dla „{$a}”.';
$string['errorinvaliddisplaymode'] = 'Wybrano nieprawidłowy tryb wyświetlania kursu.';
$string['errorinvalidid'] = 'Nieprawidłowy identyfikator „{$a}” w schemacie warunkowym.';
$string['errorinvalidjson'] = 'Nieprawidłowy JSON w schemacie warunkowym: {$a}';
$string['errorinvalidmaxlength'] = 'Wartość dla „{$a->label}” przekracza maksymalną długość {$a->max} znaków.';
$string['errorinvalidnumber'] = 'Wprowadź prawidłową liczbę dla „{$a}”.';
$string['errorinvalidoption'] = 'Wybrano nieprawidłową opcję dla „{$a}”.';
$string['errorinvalidtime'] = 'Wprowadź prawidłową godzinę dla „{$a}”.';
$string['errorinvalidtype'] = 'Nieobsługiwany typ węzła „{$a}” w schemacie warunkowym.';
$string['errorinvalidurl'] = 'Wprowadź prawidłowy adres URL http:// lub https:// dla „{$a}”.';
$string['errorjsonmissingnodes'] = 'Schemat JSON musi zawierać tablicę „nodes”.';
$string['errornumbermax'] = 'Wartość dla „{$a->label}” może wynosić co najwyżej {$a->max}.';
$string['errornumbermin'] = 'Wartość dla „{$a->label}” musi wynosić co najmniej {$a->min}.';
$string['erroroptionlabelless'] = 'Każda opcja w „{$a}” musi mieć niepustą etykietę.';
$string['errorrequiredempty'] = 'To pole jest wymagane.';
$string['errorrequirednode'] = 'Pole „{$a}” jest wymagane.';
$string['errorschemarequired'] = 'Zdefiniuj co najmniej jedno pole główne w drzewie warunkowym.';
$string['errorschemarootmissing'] = 'Schemat warunkowy musi zawierać co najmniej jedno pole główne.';
$string['exitfullscreen'] = 'Wyjdź z pełnego ekranu';
$string['expand'] = 'Rozwiń';
$string['fieldlabel'] = 'Etykieta pola';
$string['fieldrequired'] = 'Wymagane gdy widoczne';
$string['fieldtype'] = 'Typ pola';
$string['fullscreen'] = 'Pełny ekran';
$string['helptext'] = 'Tekst pomocy';
$string['hideindisplay'] = 'Ukryj w widoku kursu';
$string['jsonapplied'] = 'Schemat JSON został pomyślnie zastosowany.';
$string['jsoncopied'] = 'Schemat JSON skopiowano do schowka.';
$string['jsonexportimport'] = 'Import / eksport JSON';
$string['loadpreset'] = 'Szablony początkowe';
$string['maxlength'] = 'Maksymalna długość';
$string['maxvalue'] = 'Wartość maksymalna';
$string['minvalue'] = 'Wartość minimalna';
$string['mobilecourseinfo'] = 'Szczegóły kursu';
$string['mobilenoconditionalfields'] = 'Brak szczegółów warunkowych dla tego kursu.';
$string['movedown'] = 'Przenieś w dół';
$string['moveup'] = 'Przenieś w górę';
$string['nojsnotice'] = 'Do korzystania z interaktywnych pól warunkowych wymagany jest JavaScript.';
$string['optionlabel'] = 'Etykieta opcji';
$string['options'] = 'Opcje';
$string['placeholder'] = 'Tekst zastępczy';
$string['pluginname'] = 'Pole warunkowe';
$string['preset_certificate'] = 'Certyfikat i opłaty';
$string['preset_combined'] = 'Tryb realizacji + certyfikat';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Tryb realizacji kursu (Online / Stacjonarnie)';
$string['preset_node_certificate'] = 'Czy zawiera certyfikat?';
$string['preset_node_certfees'] = 'Opłaty za certyfikat';
$string['preset_node_certformat'] = 'Format certyfikatu';
$string['preset_node_deliverymode'] = 'Tryb realizacji';
$string['preset_node_meetinglink'] = 'Link do spotkania';
$string['preset_node_place'] = 'Miejsce / Sala';
$string['preset_node_platform'] = 'Platforma';
$string['preset_node_sessiontime'] = 'Godzina zajęć';
$string['preset_node_sessiontype'] = 'Typ zajęć';
$string['preset_opt_asynchronous'] = 'Asynchroniczne';
$string['preset_opt_electronic'] = 'Elektroniczny';
$string['preset_opt_free'] = 'Bezpłatny';
$string['preset_opt_offline'] = 'Stacjonarnie';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Papierowy';
$string['preset_opt_synchronous'] = 'Synchroniczne';
$string['preset_opt_withfees'] = 'Płatny';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'np. Kampus główny, sala 204';
$string['preset_placeholder_platform'] = 'np. Google Meet, Zoom';
$string['previewempty'] = 'Wybierz lub wypełnij opcje powyżej, aby podejrzeć wyświetlanie w kursie.';
$string['previewoutput'] = 'Podgląd wyświetlania w kursie';
$string['privacy:metadata'] = 'Wtyczka Pole warunkowe nie przechowuje żadnych własnych danych osobowych.';
$string['rows'] = 'Liczba wierszy pola tekstowego';
$string['selectanoption'] = 'Wybierz opcję...';
$string['specificsettings'] = 'Ustawienia pola warunkowego';
$string['stepvalue'] = 'Krok';
$string['tabbuilder'] = 'Kreator';
$string['tabjson'] = 'Import / eksport JSON';
$string['tabpreview'] = 'Podgląd na żywo';
$string['type_date'] = 'Data';
$string['type_datetime'] = 'Data i godzina';
$string['type_multiselect'] = 'Wybór wielokrotny';
$string['type_number'] = 'Liczba';
$string['type_radio'] = 'Przyciski wyboru';
$string['type_select'] = 'Lista rozwijana';
$string['type_text'] = 'Krótki tekst';
$string['type_textarea'] = 'Obszar tekstowy';
$string['type_time'] = 'Godzina';
$string['type_url'] = 'Adres URL';
$string['type_yesno'] = 'Przełącznik Tak / Nie';
$string['yesno_no'] = 'Nie';
$string['yesno_yes'] = 'Tak';
