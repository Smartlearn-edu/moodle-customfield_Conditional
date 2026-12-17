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
 * Japanese language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = '子フィールドを追加';
$string['addoption'] = '選択肢を追加';
$string['addrootfield'] = 'ルートフィールドを追加';
$string['applyjson'] = 'JSONを適用';
$string['builderempty'] = 'フィールドがまだ定義されていません。ルートフィールドを追加するか、スタータープリセットを読み込んでください。';
$string['builderschema'] = '条件分岐ツリービルダー';
$string['builderschema_help'] = '1つ以上の階層的な条件分岐ツリーを作成します。分岐フィールド（ドロップダウン、ラジオボタン、はい/いいえ、複数選択）では選択肢ごとに子フィールドを表示できます。';
$string['childfields'] = '子フィールド';
$string['collapse'] = '折りたたむ';
$string['confirmtypechange'] = '分岐しないタイプに変更すると、選択肢配下のすべての子フィールドが削除されます。続行しますか？';
$string['copyjson'] = 'JSONをコピー';
$string['defaultvalue'] = 'デフォルト値';
$string['delete'] = '削除';
$string['displaymode'] = 'コース表示モード';
$string['displaymode_badges'] = 'ラベル付きバッジ';
$string['displaymode_breadcrumb'] = 'コンパクトパンくずリスト';
$string['displaymode_help'] = '保存された条件値をコース一覧およびコース詳細でどのように表示するか選択します。';
$string['displaymode_list'] = '構造化キー・値リスト';
$string['duplicate'] = '複製';
$string['errorbranchingneedsoptions'] = '分岐フィールド「{$a}」には少なくとも1つの選択肢が必要です。';
$string['errorduplicateid'] = 'スキーマ内に重複したノードまたは選択肢ID「{$a}」が見つかりました。';
$string['errorinvaliddate'] = '「{$a}」に有効な日付を入力してください。';
$string['errorinvaliddatetime'] = '「{$a}」に有効な日時を入力してください。';
$string['errorinvaliddisplaymode'] = '無効なコース表示モードが選択されました。';
$string['errorinvalidid'] = '条件スキーマ内の識別子「{$a}」が無効です。';
$string['errorinvalidjson'] = '条件スキーマのJSONが無効です: {$a}';
$string['errorinvalidmaxlength'] = '「{$a->label}」の値が最大文字数 {$a->max} 文字を超えています。';
$string['errorinvalidnumber'] = '「{$a}」に有効な数値を入力してください。';
$string['errorinvalidoption'] = '「{$a}」に無効な選択肢が選ばれています。';
$string['errorinvalidtime'] = '「{$a}」に有効な時刻を入力してください。';
$string['errorinvalidtype'] = '条件スキーマでサポートされていないノードタイプ「{$a}」です。';
$string['errorinvalidurl'] = '「{$a}」に有効な http:// または https:// のURLを入力してください。';
$string['errorjsonmissingnodes'] = 'スキーマJSONには "nodes" 配列が必要です。';
$string['errornumbermax'] = '「{$a->label}」の値は {$a->max} 以下にしてください。';
$string['errornumbermin'] = '「{$a->label}」の値は {$a->min} 以上にしてください。';
$string['erroroptionlabelless'] = '「{$a}」のすべての選択肢には空でないラベルが必要です。';
$string['errorrequiredempty'] = 'このフィールドは必須です。';
$string['errorrequirednode'] = '「{$a}」は必須です。';
$string['errorschemarequired'] = '条件ツリーに少なくとも1つのルートフィールドを定義してください。';
$string['errorschemarootmissing'] = '条件スキーマには少なくとも1つのルートフィールドが必要です。';
$string['exitfullscreen'] = '全画面表示を終了';
$string['expand'] = '展開';
$string['fieldlabel'] = 'フィールドラベル';
$string['fieldrequired'] = '表示時に必須';
$string['fieldtype'] = 'フィールドタイプ';
$string['fullscreen'] = '全画面表示';
$string['helptext'] = 'ヘルプテキスト';
$string['hideindisplay'] = 'コース表示から非表示にする';
$string['jsonapplied'] = 'JSONスキーマを適用しました。';
$string['jsoncopied'] = 'スキーマJSONをクリップボードにコピーしました。';
$string['jsonexportimport'] = 'JSON インポート / エクスポート';
$string['loadpreset'] = 'スタータープリセット';
$string['maxlength'] = '最大文字数';
$string['maxvalue'] = '最大値';
$string['minvalue'] = '最小値';
$string['mobilecourseinfo'] = 'コース詳細';
$string['mobilenoconditionalfields'] = 'このコースには条件付きコース詳細がありません。';
$string['movedown'] = '下へ移動';
$string['moveup'] = '上へ移動';
$string['nojsnotice'] = 'インタラクティブな条件フィールドを使用するにはJavaScriptが必要です。';
$string['optionlabel'] = '選択肢ラベル';
$string['options'] = '選択肢';
$string['placeholder'] = 'プレースホルダー';
$string['pluginname'] = '条件付きフィールド';
$string['preset_certificate'] = '証明書と料金';
$string['preset_combined'] = '受講形式 + 証明書';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = 'コース受講形式（オンライン / 対面）';
$string['preset_node_certificate'] = '証明書を含みますか？';
$string['preset_node_certfees'] = '証明書料金';
$string['preset_node_certformat'] = '証明書形式';
$string['preset_node_deliverymode'] = '受講形式';
$string['preset_node_meetinglink'] = 'ミーティングリンク';
$string['preset_node_place'] = '場所 / 教室';
$string['preset_node_platform'] = 'プラットフォーム';
$string['preset_node_sessiontime'] = '開催時刻';
$string['preset_node_sessiontype'] = 'セッション形式';
$string['preset_opt_asynchronous'] = '非同期';
$string['preset_opt_electronic'] = '電子版';
$string['preset_opt_free'] = '無料';
$string['preset_opt_offline'] = '対面';
$string['preset_opt_online'] = 'オンライン';
$string['preset_opt_paper'] = '紙媒体';
$string['preset_opt_synchronous'] = '同期';
$string['preset_opt_withfees'] = '有料';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = '例: 本部キャンパス 204教室';
$string['preset_placeholder_platform'] = '例: Google Meet, Zoom';
$string['previewempty'] = '上の選択肢を選ぶか入力してコース表示をプレビューしてください。';
$string['previewoutput'] = 'コース表示プレビュー';
$string['privacy:metadata'] = '条件付きフィールドプラグインは独自の個人データを保存しません。';
$string['rows'] = 'テキストエリアの行数';
$string['selectanoption'] = '選択してください...';
$string['specificsettings'] = '条件付きフィールド設定';
$string['stepvalue'] = 'ステップ';
$string['tabbuilder'] = 'ビルダー';
$string['tabjson'] = 'JSON インポート / エクスポート';
$string['tabpreview'] = 'ライブプレビュー';
$string['type_date'] = '日付';
$string['type_datetime'] = '日時';
$string['type_multiselect'] = '複数選択';
$string['type_number'] = '数値';
$string['type_radio'] = 'ラジオボタン';
$string['type_select'] = 'ドロップダウン選択';
$string['type_text'] = '短文テキスト';
$string['type_textarea'] = 'テキストエリア';
$string['type_time'] = '時刻';
$string['type_url'] = 'URL';
$string['type_yesno'] = 'はい / いいえ切り替え';
$string['yesno_no'] = 'いいえ';
$string['yesno_yes'] = 'はい';
