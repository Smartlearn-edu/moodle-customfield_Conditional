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
 * Russian language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = 'Добавить дочернее поле';
$string['addoption'] = 'Добавить вариант';
$string['addrootfield'] = 'Добавить корневое поле';
$string['applyjson'] = 'Применить JSON';
$string['builderempty'] = 'Поля ещё не определены. Добавьте корневое поле или загрузите готовый шаблон для начала.';
$string['builderschema'] = 'Конструктор условного дерева';
$string['builderschema_help'] = 'Создайте одно или несколько иерархических условных деревьев. Ветвящиеся поля (выпадающий список, переключатели, да/нет, множественный выбор) могут отображать вложенные дочерние поля для каждого варианта.';
$string['childfields'] = 'Дочерние поля';
$string['collapse'] = 'Свернуть';
$string['confirmtypechange'] = 'Изменение этого поля на неветвящийся тип удалит все вложенные дочерние поля под его вариантами. Продолжить?';
$string['copyjson'] = 'Копировать JSON';
$string['defaultvalue'] = 'Значение по умолчанию';
$string['delete'] = 'Удалить';
$string['displaymode'] = 'Режим отображения в курсе';
$string['displaymode_badges'] = 'Метки (бейджи)';
$string['displaymode_breadcrumb'] = 'Компактная строка навигации';
$string['displaymode_help'] = 'Выберите способ отображения сохранённых условных значений в списках и описании курса.';
$string['displaymode_list'] = 'Структурированный список ключ-значение';
$string['duplicate'] = 'Дублировать';
$string['errorbranchingneedsoptions'] = 'Ветвящееся поле «{$a}» должно содержать хотя бы один вариант.';
$string['errorduplicateid'] = 'В схеме найден повторяющийся идентификатор узла или варианта «{$a}».';
$string['errorinvaliddate'] = 'Введите корректную дату для «{$a}».';
$string['errorinvaliddatetime'] = 'Введите корректные дату и время для «{$a}».';
$string['errorinvaliddisplaymode'] = 'Выбран недопустимый режим отображения курса.';
$string['errorinvalidid'] = 'Недопустимый идентификатор «{$a}» в условной схеме.';
$string['errorinvalidjson'] = 'Недопустимый JSON в условной схеме: {$a}';
$string['errorinvalidmaxlength'] = 'Значение для «{$a->label}» превышает максимальную длину {$a->max} символов.';
$string['errorinvalidnumber'] = 'Введите корректное число для «{$a}».';
$string['errorinvalidoption'] = 'Выбран недопустимый вариант для «{$a}».';
$string['errorinvalidtime'] = 'Введите корректное время для «{$a}».';
$string['errorinvalidtype'] = 'Неподдерживаемый тип узла «{$a}» в условной схеме.';
$string['errorinvalidurl'] = 'Введите корректный URL http:// или https:// для «{$a}».';
$string['errorjsonmissingnodes'] = 'JSON схемы должен содержать массив "nodes".';
$string['errornumbermax'] = 'Значение для «{$a->label}» должно быть не более {$a->max}.';
$string['errornumbermin'] = 'Значение для «{$a->label}» должно быть не менее {$a->min}.';
$string['erroroptionlabelless'] = 'Каждый вариант в «{$a}» должен иметь непустую метку.';
$string['errorrequiredempty'] = 'Это поле обязательно для заполнения.';
$string['errorrequirednode'] = 'Поле «{$a}» обязательно для заполнения.';
$string['errorschemarequired'] = 'Определите хотя бы одно корневое поле в условном дереве.';
$string['errorschemarootmissing'] = 'Условная схема должна содержать хотя бы одно корневое поле.';
$string['exitfullscreen'] = 'Выйти из полноэкранного режима';
$string['expand'] = 'Развернуть';
$string['fieldlabel'] = 'Название поля';
$string['fieldrequired'] = 'Обязательно при отображении';
$string['fieldtype'] = 'Тип поля';
$string['fullscreen'] = 'На весь экран';
$string['helptext'] = 'Текст справки';
$string['hideindisplay'] = 'Скрыть в отображении курса';
$string['jsonapplied'] = 'Схема JSON успешно применена.';
$string['jsoncopied'] = 'Схема JSON скопирована в буфер обмена.';
$string['jsonexportimport'] = 'Импорт / экспорт JSON';
$string['loadpreset'] = 'Готовые шаблоны';
$string['maxlength'] = 'Максимальная длина';
$string['maxvalue'] = 'Максимальное значение';
$string['minvalue'] = 'Минимальное значение';
$string['mobilecourseinfo'] = 'Сведения о курсе';
$string['mobilenoconditionalfields'] = 'Для этого курса нет доступных условных сведений.';
$string['movedown'] = 'Переместить вниз';
$string['moveup'] = 'Переместить вверх';
$string['nojsnotice'] = 'Для использования интерактивных условных полей требуется JavaScript.';
$string['optionlabel'] = 'Название варианта';
$string['options'] = 'Варианты';
$string['placeholder'] = 'Заполнитель';
$string['pluginname'] = 'Условное поле';
$string['preset_certificate'] = 'Сертификат и оплата';
$string['preset_combined'] = 'Формат обучения + сертификат';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'Формат проведения курса (Онлайн / Офлайн)';
$string['preset_node_certificate'] = 'Включает сертификат?';
$string['preset_node_certfees'] = 'Стоимость сертификата';
$string['preset_node_certformat'] = 'Формат сертификата';
$string['preset_node_deliverymode'] = 'Формат проведения';
$string['preset_node_meetinglink'] = 'Ссылка на встречу';
$string['preset_node_place'] = 'Место / Аудитория';
$string['preset_node_platform'] = 'Платформа';
$string['preset_node_sessiontime'] = 'Время занятия';
$string['preset_node_sessiontype'] = 'Тип занятия';
$string['preset_opt_asynchronous'] = 'Асинхронно';
$string['preset_opt_electronic'] = 'Электронный';
$string['preset_opt_free'] = 'Бесплатно';
$string['preset_opt_offline'] = 'Офлайн';
$string['preset_opt_online'] = 'Онлайн';
$string['preset_opt_paper'] = 'Бумажный';
$string['preset_opt_synchronous'] = 'Синхронно';
$string['preset_opt_withfees'] = 'Платно';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = 'напр. Главный корпус, ауд. 204';
$string['preset_placeholder_platform'] = 'напр. Google Meet, Zoom';
$string['previewempty'] = 'Выберите или заполните варианты выше для предпросмотра отображения в курсе.';
$string['previewoutput'] = 'Предпросмотр отображения в курсе';
$string['privacy:metadata'] = 'Плагин Условное поле не хранит никаких собственных персональных данных.';
$string['rows'] = 'Количество строк текстовой области';
$string['selectanoption'] = 'Выберите вариант...';
$string['specificsettings'] = 'Настройки условного поля';
$string['stepvalue'] = 'Шаг';
$string['tabbuilder'] = 'Конструктор';
$string['tabjson'] = 'Импорт / экспорт JSON';
$string['tabpreview'] = 'Предпросмотр';
$string['type_date'] = 'Дата';
$string['type_datetime'] = 'Дата и время';
$string['type_multiselect'] = 'Множественный выбор';
$string['type_number'] = 'Число';
$string['type_radio'] = 'Переключатели';
$string['type_select'] = 'Выпадающий список';
$string['type_text'] = 'Короткий текст';
$string['type_textarea'] = 'Текстовая область';
$string['type_time'] = 'Время';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'Переключатель Да / Нет';
$string['yesno_no'] = 'Нет';
$string['yesno_yes'] = 'Да';
