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
 * Spanish language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Añadir campo hijo';
$string['addoption'] = 'Añadir opción';
$string['addrootfield'] = 'Añadir campo raíz';
$string['applyjson'] = 'Aplicar JSON';
$string['builderempty'] = 'Aún no hay campos definidos. Añada un campo raíz o cargue una plantilla inicial para comenzar.';
$string['builderschema'] = 'Constructor de árbol condicional';
$string['builderschema_help'] = 'Construya uno o más árboles condicionales jerárquicos. Los campos ramificados (desplegable, botones de radio, sí/no, selección múltiple) pueden mostrar campos hijos anidados para cada opción.';
$string['childfields'] = 'Campos hijos';
$string['collapse'] = 'Contraer';
$string['confirmtypechange'] = 'Cambiar este campo a un tipo sin ramificación eliminará todos los campos hijos anidados bajo sus opciones. ¿Continuar?';
$string['copyjson'] = 'Copiar JSON';
$string['defaultvalue'] = 'Valor predeterminado';
$string['delete'] = 'Eliminar';
$string['displaymode'] = 'Modo de visualización en el curso';
$string['displaymode_badges'] = 'Insignias con etiqueta';
$string['displaymode_breadcrumb'] = 'Ruta de navegación compacta';
$string['displaymode_help'] = 'Elija cómo se muestran los valores condicionales guardados en los listados y detalles del curso.';
$string['displaymode_list'] = 'Lista estructurada de clave-valor';
$string['duplicate'] = 'Duplicar';
$string['errorbranchingneedsoptions'] = 'El campo ramificado "{$a}" debe definir al menos una opción.';
$string['errorduplicateid'] = 'Se encontró un identificador de nodo u opción duplicado "{$a}" en el esquema.';
$string['errorinvaliddate'] = 'Introduzca una fecha válida para "{$a}".';
$string['errorinvaliddatetime'] = 'Introduzca una fecha y hora válidas para "{$a}".';
$string['errorinvaliddisplaymode'] = 'El modo de visualización del curso seleccionado no es válido.';
$string['errorinvalidid'] = 'Identificador "{$a}" no válido en el esquema condicional.';
$string['errorinvalidjson'] = 'JSON no válido en el esquema condicional: {$a}';
$string['errorinvalidmaxlength'] = 'El valor de "{$a->label}" supera la longitud máxima de {$a->max} caracteres.';
$string['errorinvalidnumber'] = 'Introduzca un número válido para "{$a}".';
$string['errorinvalidoption'] = 'Opción seleccionada no válida para "{$a}".';
$string['errorinvalidtime'] = 'Introduzca una hora válida para "{$a}".';
$string['errorinvalidtype'] = 'Tipo de nodo "{$a}" no compatible en el esquema condicional.';
$string['errorinvalidurl'] = 'Introduzca una URL http:// o https:// válida para "{$a}".';
$string['errorjsonmissingnodes'] = 'El JSON del esquema debe contener un arreglo "nodes".';
$string['errornumbermax'] = 'El valor de "{$a->label}" debe ser como máximo {$a->max}.';
$string['errornumbermin'] = 'El valor de "{$a->label}" debe ser al menos {$a->min}.';
$string['erroroptionlabelless'] = 'Cada opción en "{$a}" debe tener una etiqueta no vacía.';
$string['errorrequiredempty'] = 'Este campo es obligatorio.';
$string['errorrequirednode'] = '"{$a}" es obligatorio.';
$string['errorschemarequired'] = 'Defina al menos un campo raíz en el árbol condicional.';
$string['errorschemarootmissing'] = 'El esquema condicional debe contener al menos un campo raíz.';
$string['exitfullscreen'] = 'Salir de pantalla completa';
$string['expand'] = 'Expandir';
$string['fieldlabel'] = 'Etiqueta del campo';
$string['fieldrequired'] = 'Obligatorio cuando es visible';
$string['fieldtype'] = 'Tipo de campo';
$string['fullscreen'] = 'Pantalla completa';
$string['helptext'] = 'Texto de ayuda';
$string['hideindisplay'] = 'Ocultar en la visualización del curso';
$string['jsonapplied'] = 'Esquema JSON aplicado correctamente.';
$string['jsoncopied'] = 'Esquema JSON copiado al portapapeles.';
$string['jsonexportimport'] = 'Importar / exportar JSON';
$string['loadpreset'] = 'Plantillas iniciales';
$string['maxlength'] = 'Longitud máxima';
$string['maxvalue'] = 'Valor máximo';
$string['minvalue'] = 'Valor mínimo';
$string['mobilecourseinfo'] = 'Detalles del curso';
$string['mobilenoconditionalfields'] = 'No hay detalles condicionales disponibles para este curso.';
$string['movedown'] = 'Mover abajo';
$string['moveup'] = 'Mover arriba';
$string['nojsnotice'] = 'Se requiere JavaScript para utilizar los campos condicionales interactivos.';
$string['optionlabel'] = 'Etiqueta de opción';
$string['options'] = 'Opciones';
$string['placeholder'] = 'Marcador de posición';
$string['pluginname'] = 'Campo condicional';
$string['preset_certificate'] = 'Certificado y tarifas';
$string['preset_combined'] = 'Modalidad + certificado';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Modalidad del curso (En línea / Presencial)';
$string['preset_node_certificate'] = '¿Incluye certificado?';
$string['preset_node_certfees'] = 'Tarifas del certificado';
$string['preset_node_certformat'] = 'Formato del certificado';
$string['preset_node_deliverymode'] = 'Modalidad';
$string['preset_node_meetinglink'] = 'Enlace de la reunión';
$string['preset_node_place'] = 'Lugar / Sede';
$string['preset_node_platform'] = 'Plataforma';
$string['preset_node_sessiontime'] = 'Hora de la sesión';
$string['preset_node_sessiontype'] = 'Tipo de sesión';
$string['preset_opt_asynchronous'] = 'Asíncrona';
$string['preset_opt_electronic'] = 'Electrónico';
$string['preset_opt_free'] = 'Gratuito';
$string['preset_opt_offline'] = 'Presencial';
$string['preset_opt_online'] = 'En línea';
$string['preset_opt_paper'] = 'Impreso';
$string['preset_opt_synchronous'] = 'Síncrona';
$string['preset_opt_withfees'] = 'Con costo';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'ej. Campus principal, Aula 204';
$string['preset_placeholder_platform'] = 'ej. Google Meet, Zoom';
$string['previewempty'] = 'Seleccione o complete opciones arriba para previsualizar la salida del curso.';
$string['previewoutput'] = 'Vista previa de visualización del curso';
$string['privacy:metadata'] = 'El complemento Campo condicional no almacena datos personales propios.';
$string['rows'] = 'Filas del área de texto';
$string['selectanoption'] = 'Seleccione una opción...';
$string['specificsettings'] = 'Configuración del campo condicional';
$string['stepvalue'] = 'Incremento';
$string['tabbuilder'] = 'Constructor';
$string['tabjson'] = 'Importar / exportar JSON';
$string['tabpreview'] = 'Vista previa en vivo';
$string['type_date'] = 'Fecha';
$string['type_datetime'] = 'Fecha y hora';
$string['type_multiselect'] = 'Selección múltiple';
$string['type_number'] = 'Número';
$string['type_radio'] = 'Botones de radio';
$string['type_select'] = 'Lista desplegable';
$string['type_text'] = 'Texto corto';
$string['type_textarea'] = 'Área de texto';
$string['type_time'] = 'Hora';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Interruptor Sí / No';
$string['yesno_no'] = 'No';
$string['yesno_yes'] = 'Sí';
