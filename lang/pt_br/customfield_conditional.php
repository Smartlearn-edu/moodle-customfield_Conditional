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
 * Brazilian Portuguese language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Adicionar campo filho';
$string['addoption'] = 'Adicionar opção';
$string['addrootfield'] = 'Adicionar campo raiz';
$string['applyjson'] = 'Aplicar JSON';
$string['builderempty'] = 'Nenhum campo definido ainda. Adicione um campo raiz ou carregue um modelo inicial para começar.';
$string['builderschema'] = 'Construtor de árvore condicional';
$string['builderschema_help'] = 'Construa uma ou mais árvores condicionais hierárquicas. Campos de ramificação (lista suspensa, botões de opção, sim/não, seleção múltipla) podem revelar campos filhos aninhados para cada opção.';
$string['childfields'] = 'Campos filhos';
$string['collapse'] = 'Recolher';
$string['confirmtypechange'] = 'Alterar este campo para um tipo sem ramificação removerá todos os campos filhos aninhados em suas opções. Continuar?';
$string['copyjson'] = 'Copiar JSON';
$string['defaultvalue'] = 'Valor padrão';
$string['delete'] = 'Excluir';
$string['displaymode'] = 'Modo de exibição no curso';
$string['displaymode_badges'] = 'Etiquetas (badges)';
$string['displaymode_breadcrumb'] = 'Trilha compacta';
$string['displaymode_help'] = 'Escolha como os valores condicionais salvos serão exibidos nas listagens e detalhes do curso.';
$string['displaymode_list'] = 'Lista estruturada chave-valor';
$string['duplicate'] = 'Duplicar';
$string['errorbranchingneedsoptions'] = 'O campo de ramificação "{$a}" deve definir pelo menos uma opção.';
$string['errorduplicateid'] = 'Identificador de nó ou opção duplicado "{$a}" encontrado no esquema.';
$string['errorinvaliddate'] = 'Informe uma data válida para "{$a}".';
$string['errorinvaliddatetime'] = 'Informe uma data e hora válidas para "{$a}".';
$string['errorinvaliddisplaymode'] = 'Modo de exibição do curso selecionado inválido.';
$string['errorinvalidid'] = 'Identificador "{$a}" inválido no esquema condicional.';
$string['errorinvalidjson'] = 'JSON inválido no esquema condicional: {$a}';
$string['errorinvalidmaxlength'] = 'O valor de "{$a->label}" excede o tamanho máximo de {$a->max} caracteres.';
$string['errorinvalidnumber'] = 'Informe um número válido para "{$a}".';
$string['errorinvalidoption'] = 'Opção selecionada inválida para "{$a}".';
$string['errorinvalidtime'] = 'Informe um horário válido para "{$a}".';
$string['errorinvalidtype'] = 'Tipo de nó "{$a}" não suportado no esquema condicional.';
$string['errorinvalidurl'] = 'Informe uma URL http:// ou https:// válida para "{$a}".';
$string['errorjsonmissingnodes'] = 'O JSON do esquema deve conter um array "nodes".';
$string['errornumbermax'] = 'O valor de "{$a->label}" deve ser no máximo {$a->max}.';
$string['errornumbermin'] = 'O valor de "{$a->label}" deve ser no mínimo {$a->min}.';
$string['erroroptionlabelless'] = 'Cada opção em "{$a}" deve ter um rótulo não vazio.';
$string['errorrequiredempty'] = 'Este campo é obrigatório.';
$string['errorrequirednode'] = '"{$a}" é obrigatório.';
$string['errorschemarequired'] = 'Defina pelo menos um campo raiz na árvore condicional.';
$string['errorschemarootmissing'] = 'O esquema condicional deve conter pelo menos um campo raiz.';
$string['exitfullscreen'] = 'Sair da tela cheia';
$string['expand'] = 'Expandir';
$string['fieldlabel'] = 'Rótulo do campo';
$string['fieldrequired'] = 'Obrigatório quando visível';
$string['fieldtype'] = 'Tipo de campo';
$string['fullscreen'] = 'Tela cheia';
$string['helptext'] = 'Texto de ajuda';
$string['hideindisplay'] = 'Ocultar da exibição do curso';
$string['jsonapplied'] = 'Esquema JSON aplicado com sucesso.';
$string['jsoncopied'] = 'Esquema JSON copiado para a área de transferência.';
$string['jsonexportimport'] = 'Importar / exportar JSON';
$string['loadpreset'] = 'Modelos iniciais';
$string['maxlength'] = 'Comprimento máximo';
$string['maxvalue'] = 'Valor máximo';
$string['minvalue'] = 'Valor mínimo';
$string['mobilecourseinfo'] = 'Detalhes do curso';
$string['mobilenoconditionalfields'] = 'Nenhum detalhe condicional está disponível para este curso.';
$string['movedown'] = 'Mover para baixo';
$string['moveup'] = 'Mover para cima';
$string['nojsnotice'] = 'JavaScript é necessário para usar os campos condicionais interativos.';
$string['optionlabel'] = 'Rótulo da opção';
$string['options'] = 'Opções';
$string['placeholder'] = 'Texto de exemplo';
$string['pluginname'] = 'Campo condicional';
$string['preset_certificate'] = 'Certificado e taxas';
$string['preset_combined'] = 'Modo de oferta + certificado';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Modo de oferta do curso (Online / Presencial)';
$string['preset_node_certificate'] = 'Inclui certificado?';
$string['preset_node_certfees'] = 'Taxas do certificado';
$string['preset_node_certformat'] = 'Formato do certificado';
$string['preset_node_deliverymode'] = 'Modo de oferta';
$string['preset_node_meetinglink'] = 'Link da reunião';
$string['preset_node_place'] = 'Local / Sala';
$string['preset_node_platform'] = 'Plataforma';
$string['preset_node_sessiontime'] = 'Horário da sessão';
$string['preset_node_sessiontype'] = 'Tipo de sessão';
$string['preset_opt_asynchronous'] = 'Assíncrona';
$string['preset_opt_electronic'] = 'Eletrônico';
$string['preset_opt_free'] = 'Gratuito';
$string['preset_opt_offline'] = 'Presencial';
$string['preset_opt_online'] = 'Online';
$string['preset_opt_paper'] = 'Impresso';
$string['preset_opt_synchronous'] = 'Síncrona';
$string['preset_opt_withfees'] = 'Com taxa';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'ex. Campus Principal, Sala 204';
$string['preset_placeholder_platform'] = 'ex. Google Meet, Zoom';
$string['previewempty'] = 'Selecione ou preencha opções acima para visualizar a exibição no curso.';
$string['previewoutput'] = 'Pré-visualização da exibição do curso';
$string['privacy:metadata'] = 'O plugin Campo condicional não armazena nenhum dado pessoal próprio.';
$string['rows'] = 'Linhas da área de texto';
$string['selectanoption'] = 'Selecione uma opção...';
$string['specificsettings'] = 'Configurações do campo condicional';
$string['stepvalue'] = 'Passo';
$string['tabbuilder'] = 'Construtor';
$string['tabjson'] = 'Importar / exportar JSON';
$string['tabpreview'] = 'Pré-visualização';
$string['type_date'] = 'Data';
$string['type_datetime'] = 'Data e hora';
$string['type_multiselect'] = 'Seleção múltipla';
$string['type_number'] = 'Número';
$string['type_radio'] = 'Botões de opção';
$string['type_select'] = 'Lista suspensa';
$string['type_text'] = 'Texto curto';
$string['type_textarea'] = 'Área de texto';
$string['type_time'] = 'Hora';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Alternância Sim / Não';
$string['yesno_no'] = 'Não';
$string['yesno_yes'] = 'Sim';
