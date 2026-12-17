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
 * Italian language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Aggiungi campo figlio';
$string['addoption'] = 'Aggiungi opzione';
$string['addrootfield'] = 'Aggiungi campo radice';
$string['applyjson'] = 'Applica JSON';
$string['builderempty'] = 'Nessun campo definito. Aggiungi un campo radice o carica un modello iniziale per iniziare.';
$string['builderschema'] = 'Costruttore ad albero condizionale';
$string['builderschema_help'] = 'Crea uno o più alberi condizionali gerarchici. I campi ramificati (menu a discesa, pulsanti di opzione, sì/no, selezione multipla) possono mostrare campi figli nidificati per ciascuna opzione.';
$string['childfields'] = 'Campi figli';
$string['collapse'] = 'Comprimi';
$string['confirmtypechange'] = 'La modifica di questo campo a un tipo non ramificato rimuoverà tutti i campi figli nidificati sotto le sue opzioni. Continuare?';
$string['copyjson'] = 'Copia JSON';
$string['defaultvalue'] = 'Valore predefinito';
$string['delete'] = 'Elimina';
$string['displaymode'] = 'Modalità di visualizzazione nel corso';
$string['displaymode_badges'] = 'Badge con etichetta';
$string['displaymode_breadcrumb'] = 'Percorso compatto';
$string['displaymode_help'] = 'Scegli come visualizzare i valori condizionali salvati negli elenchi e nei dettagli del corso.';
$string['displaymode_list'] = 'Elenco strutturato chiave-valore';
$string['duplicate'] = 'Duplica';
$string['errorbranchingneedsoptions'] = 'Il campo ramificato "{$a}" deve definire almeno un\'opzione.';
$string['errorduplicateid'] = 'Identificatore di nodo o opzione duplicato "{$a}" trovato nello schema.';
$string['errorinvaliddate'] = 'Inserisci una data valida per "{$a}".';
$string['errorinvaliddatetime'] = 'Inserisci una data e un\'ora valide per "{$a}".';
$string['errorinvaliddisplaymode'] = 'Modalità di visualizzazione del corso selezionata non valida.';
$string['errorinvalidid'] = 'Identificatore "{$a}" non valido nello schema condizionale.';
$string['errorinvalidjson'] = 'JSON non valido nello schema condizionale: {$a}';
$string['errorinvalidmaxlength'] = 'Il valore per "{$a->label}" supera la lunghezza massima di {$a->max} caratteri.';
$string['errorinvalidnumber'] = 'Inserisci un numero valido per "{$a}".';
$string['errorinvalidoption'] = 'Opzione selezionata non valida per "{$a}".';
$string['errorinvalidtime'] = 'Inserisci un\'ora valida per "{$a}".';
$string['errorinvalidtype'] = 'Tipo di nodo "{$a}" non supportato nello schema condizionale.';
$string['errorinvalidurl'] = 'Inserisci un URL http:// o https:// valido per "{$a}".';
$string['errorjsonmissingnodes'] = 'Il JSON dello schema deve contenere un array "nodes".';
$string['errornumbermax'] = 'Il valore per "{$a->label}" deve essere al massimo {$a->max}.';
$string['errornumbermin'] = 'Il valore per "{$a->label}" deve essere almeno {$a->min}.';
$string['erroroptionlabelless'] = 'Ogni opzione in "{$a}" deve avere un\'etichetta non vuota.';
$string['errorrequiredempty'] = 'Questo campo è obbligatorio.';
$string['errorrequirednode'] = '"{$a}" è obbligatorio.';
$string['errorschemarequired'] = 'Definisci almeno un campo radice nell\'albero condizionale.';
$string['errorschemarootmissing'] = 'Lo schema condizionale deve contenere almeno un campo radice.';
$string['exitfullscreen'] = 'Esci da schermo intero';
$string['expand'] = 'Espandi';
$string['fieldlabel'] = 'Etichetta del campo';
$string['fieldrequired'] = 'Obbligatorio quando visibile';
$string['fieldtype'] = 'Tipo di campo';
$string['fullscreen'] = 'Schermo intero';
$string['helptext'] = 'Testo di aiuto';
$string['hideindisplay'] = 'Nascondi dalla visualizzazione del corso';
$string['jsonapplied'] = 'Schema JSON applicato correttamente.';
$string['jsoncopied'] = 'Schema JSON copiato negli appunti.';
$string['jsonexportimport'] = 'Importa / esporta JSON';
$string['loadpreset'] = 'Modelli iniziali';
$string['maxlength'] = 'Lunghezza massima';
$string['maxvalue'] = 'Valore massimo';
$string['minvalue'] = 'Valore minimo';
$string['mobilecourseinfo'] = 'Dettagli del corso';
$string['mobilenoconditionalfields'] = 'Nessun dettaglio condizionale disponibile per questo corso.';
$string['movedown'] = 'Sposta giù';
$string['moveup'] = 'Sposta su';
$string['nojsnotice'] = 'JavaScript è necessario per utilizzare i campi condizionali interattivi.';
$string['optionlabel'] = 'Etichetta opzione';
$string['options'] = 'Opzioni';
$string['placeholder'] = 'Segnaposto';
$string['pluginname'] = 'Campo condizionale';
$string['preset_certificate'] = 'Certificato e costi';
$string['preset_combined'] = 'Modalità di erogazione + certificato';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Modalità di erogazione del corso (Online / In presenza)';
$string['preset_node_certificate'] = 'Include certificato?';
$string['preset_node_certfees'] = 'Costi del certificato';
$string['preset_node_certformat'] = 'Formato del certificato';
$string['preset_node_deliverymode'] = 'Modalità di erogazione';
$string['preset_node_meetinglink'] = 'Link della riunione';
$string['preset_node_place'] = 'Luogo / Aula';
$string['preset_node_platform'] = 'Piattaforma';
$string['preset_node_sessiontime'] = 'Orario della sessione';
$string['preset_node_sessiontype'] = 'Tipo di sessione';
$string['preset_opt_asynchronous'] = 'Asincrona';
$string['preset_opt_electronic'] = 'Elettronico';
$string['preset_opt_free'] = 'Gratuito';
$string['preset_opt_offline'] = 'In presenza';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Cartaceo';
$string['preset_opt_synchronous'] = 'Sincrona';
$string['preset_opt_withfees'] = 'A pagamento';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'es. Sede centrale, Aula 204';
$string['preset_placeholder_platform'] = 'es. Google Meet, Zoom';
$string['previewempty'] = 'Seleziona o compila le opzioni sopra per visualizzare l\'anteprima del corso.';
$string['previewoutput'] = 'Anteprima visualizzazione corso';
$string['privacy:metadata'] = 'Il plugin Campo condizionale non memorizza alcun dato personale proprio.';
$string['rows'] = 'Righe dell\'area di testo';
$string['selectanoption'] = 'Seleziona un\'opzione...';
$string['specificsettings'] = 'Impostazioni campo condizionale';
$string['stepvalue'] = 'Passo';
$string['tabbuilder'] = 'Costruttore';
$string['tabjson'] = 'Importa / esporta JSON';
$string['tabpreview'] = 'Anteprima dal vivo';
$string['type_date'] = 'Data';
$string['type_datetime'] = 'Data e ora';
$string['type_multiselect'] = 'Selezione multipla';
$string['type_number'] = 'Numero';
$string['type_radio'] = 'Pulsanti di opzione';
$string['type_select'] = 'Menu a discesa';
$string['type_text'] = 'Testo breve';
$string['type_textarea'] = 'Area di testo';
$string['type_time'] = 'Ora';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Interruttore Sì / No';
$string['yesno_no'] = 'No';
$string['yesno_yes'] = 'Sì';
