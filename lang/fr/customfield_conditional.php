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
 * French language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Ajouter un champ enfant';
$string['addoption'] = 'Ajouter une option';
$string['addrootfield'] = 'Ajouter un champ racine';
$string['applyjson'] = 'Appliquer le JSON';
$string['builderempty'] = 'Aucun champ défini pour le moment. Ajoutez un champ racine ou chargez un modèle pour commencer.';
$string['builderschema'] = 'Constructeur d\'arbre conditionnel';
$string['builderschema_help'] = 'Construisez un ou plusieurs arbres conditionnels hiérarchiques. Les champs à embranchement (liste déroulante, boutons radio, oui/non, sélection multiple) peuvent afficher des champs enfants imbriqués pour chaque option.';
$string['childfields'] = 'Champs enfants';
$string['collapse'] = 'Réduire';
$string['confirmtypechange'] = 'Changer ce champ vers un type sans embranchement supprimera tous les champs enfants imbriqués sous ses options. Continuer ?';
$string['copyjson'] = 'Copier le JSON';
$string['defaultvalue'] = 'Valeur par défaut';
$string['delete'] = 'Supprimer';
$string['displaymode'] = 'Mode d\'affichage du cours';
$string['displaymode_badges'] = 'Badges étiquetés';
$string['displaymode_breadcrumb'] = 'Fil d\'Ariane compact';
$string['displaymode_help'] = 'Choisissez comment les valeurs conditionnelles enregistrées sont affichées dans les listes et détails de cours.';
$string['displaymode_list'] = 'Liste structurée clé-valeur';
$string['duplicate'] = 'Dupliquer';
$string['errorbranchingneedsoptions'] = 'Le champ à embranchement « {$a} » doit définir au moins une option.';
$string['errorduplicateid'] = 'Identifiant de nœud ou d\'option en double « {$a} » trouvé dans le schéma.';
$string['errorinvaliddate'] = 'Saisissez une date valide pour « {$a} ».';
$string['errorinvaliddatetime'] = 'Saisissez une date et une heure valides pour « {$a} ».';
$string['errorinvaliddisplaymode'] = 'Mode d\'affichage du cours sélectionné invalide.';
$string['errorinvalidid'] = 'Identifiant « {$a} » invalide dans le schéma conditionnel.';
$string['errorinvalidjson'] = 'JSON invalide dans le schéma conditionnel : {$a}';
$string['errorinvalidmaxlength'] = 'La valeur pour « {$a->label} » dépasse la longueur maximale de {$a->max} caractères.';
$string['errorinvalidnumber'] = 'Saisissez un nombre valide pour « {$a} ».';
$string['errorinvalidoption'] = 'Option sélectionnée invalide pour « {$a} ».';
$string['errorinvalidtime'] = 'Saisissez une heure valide pour « {$a} ».';
$string['errorinvalidtype'] = 'Type de nœud « {$a} » non pris en charge dans le schéma conditionnel.';
$string['errorinvalidurl'] = 'Saisissez une URL http:// ou https:// valide pour « {$a} ».';
$string['errorjsonmissingnodes'] = 'Le schéma JSON doit contenir un tableau « nodes ».';
$string['errornumbermax'] = 'La valeur pour « {$a->label} » doit être au plus {$a->max}.';
$string['errornumbermin'] = 'La valeur pour « {$a->label} » doit être au moins {$a->min}.';
$string['erroroptionlabelless'] = 'Chaque option dans « {$a} » doit avoir une étiquette non vide.';
$string['errorrequiredempty'] = 'Ce champ est requis.';
$string['errorrequirednode'] = '« {$a} » est requis.';
$string['errorschemarequired'] = 'Définissez au moins un champ racine dans l\'arbre conditionnel.';
$string['errorschemarootmissing'] = 'Le schéma conditionnel doit contenir au moins un champ racine.';
$string['exitfullscreen'] = 'Quitter le plein écran';
$string['expand'] = 'Développer';
$string['fieldlabel'] = 'Libellé du champ';
$string['fieldrequired'] = 'Requis lorsque visible';
$string['fieldtype'] = 'Type de champ';
$string['fullscreen'] = 'Plein écran';
$string['helptext'] = 'Texte d\'aide';
$string['hideindisplay'] = 'Masquer de l\'affichage du cours';
$string['jsonapplied'] = 'Schéma JSON appliqué avec succès.';
$string['jsoncopied'] = 'Schéma JSON copié dans le presse-papiers.';
$string['jsonexportimport'] = 'Importer / exporter JSON';
$string['loadpreset'] = 'Modèles de départ';
$string['maxlength'] = 'Longueur maximale';
$string['maxvalue'] = 'Valeur maximale';
$string['minvalue'] = 'Valeur minimale';
$string['mobilecourseinfo'] = 'Détails du cours';
$string['mobilenoconditionalfields'] = 'Aucun détail conditionnel n\'est disponible pour ce cours.';
$string['movedown'] = 'Descendre';
$string['moveup'] = 'Monter';
$string['nojsnotice'] = 'JavaScript est requis pour utiliser les champs conditionnels interactifs.';
$string['optionlabel'] = 'Libellé de l\'option';
$string['options'] = 'Options';
$string['placeholder'] = 'Texte indicatif';
$string['pluginname'] = 'Champ conditionnel';
$string['preset_certificate'] = 'Certificat et frais';
$string['preset_combined'] = 'Mode de diffusion + certificat';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Mode de diffusion du cours (En ligne / Présentiel)';
$string['preset_node_certificate'] = 'Certificat inclus ?';
$string['preset_node_certfees'] = 'Frais de certificat';
$string['preset_node_certformat'] = 'Format du certificat';
$string['preset_node_deliverymode'] = 'Mode de diffusion';
$string['preset_node_meetinglink'] = 'Lien de réunion';
$string['preset_node_place'] = 'Lieu / Salle';
$string['preset_node_platform'] = 'Plateforme';
$string['preset_node_sessiontime'] = 'Heure de la session';
$string['preset_node_sessiontype'] = 'Type de session';
$string['preset_opt_asynchronous'] = 'Asynchrone';
$string['preset_opt_electronic'] = 'Électronique';
$string['preset_opt_free'] = 'Gratuit';
$string['preset_opt_offline'] = 'Présentiel';
$string['preset_opt_online'] = 'En ligne';
$string['preset_opt_paper'] = 'Papier';
$string['preset_opt_synchronous'] = 'Synchrone';
$string['preset_opt_withfees'] = 'Payant';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'ex. Campus principal, Salle 204';
$string['preset_placeholder_platform'] = 'ex. Google Meet, Zoom';
$string['previewempty'] = 'Sélectionnez ou remplissez des options ci-dessus pour prévisualiser l\'affichage du cours.';
$string['previewoutput'] = 'Aperçu de l\'affichage du cours';
$string['privacy:metadata'] = 'Le plugin Champ conditionnel ne stocke aucune donnée personnelle propre.';
$string['rows'] = 'Lignes de la zone de texte';
$string['selectanoption'] = 'Sélectionnez une option...';
$string['specificsettings'] = 'Paramètres du champ conditionnel';
$string['stepvalue'] = 'Pas';
$string['tabbuilder'] = 'Constructeur';
$string['tabjson'] = 'Importer / exporter JSON';
$string['tabpreview'] = 'Aperçu en direct';
$string['type_date'] = 'Date';
$string['type_datetime'] = 'Date et heure';
$string['type_multiselect'] = 'Sélection multiple';
$string['type_number'] = 'Nombre';
$string['type_radio'] = 'Boutons radio';
$string['type_select'] = 'Liste déroulante';
$string['type_text'] = 'Texte court';
$string['type_textarea'] = 'Zone de texte';
$string['type_time'] = 'Heure';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Bouton Oui / Non';
$string['yesno_no'] = 'Non';
$string['yesno_yes'] = 'Oui';
