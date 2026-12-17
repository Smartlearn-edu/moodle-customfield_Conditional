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
 * Korean language strings for customfield_conditional.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addchildfield'] = '하위 필드 추가';
$string['addoption'] = '옵션 추가';
$string['addrootfield'] = '루트 필드 추가';
$string['applyjson'] = 'JSON 적용';
$string['builderempty'] = '아직 정의된 필드가 없습니다. 루트 필드를 추가하거나 시작 프리셋을 불러와 시작하세요.';
$string['builderschema'] = '조건부 트리 빌더';
$string['builderschema_help'] = '하나 이상의 계층적 조건부 트리를 구성합니다. 분기 필드(드롭다운, 라디오 버튼, 예/아니오, 다중 선택)는 각 옵션에 대한 중첩된 하위 필드를 표시할 수 있습니다.';
$string['childfields'] = '하위 필드';
$string['collapse'] = '접기';
$string['confirmtypechange'] = '이 필드를 분기되지 않는 유형으로 변경하면 옵션 아래의 모든 중첩된 하위 필드가 삭제됩니다. 계속하시겠습니까?';
$string['copyjson'] = 'JSON 복사';
$string['defaultvalue'] = '기본값';
$string['delete'] = '삭제';
$string['displaymode'] = '강좌 표시 모드';
$string['displaymode_badges'] = '라벨 배지';
$string['displaymode_breadcrumb'] = '간단한 이동 경로';
$string['displaymode_help'] = '저장된 조건부 값이 강좌 목록과 강좌 상세 정보에 표시되는 방식을 선택합니다.';
$string['displaymode_list'] = '구조화된 키-값 목록';
$string['duplicate'] = '복제';
$string['errorbranchingneedsoptions'] = '분기 필드 "{$a}"에는 하나 이상의 옵션이 있어야 합니다.';
$string['errorduplicateid'] = '스키마에서 중복된 노드 또는 옵션 식별자 "{$a}"이(가) 발견되었습니다.';
$string['errorinvaliddate'] = '"{$a}"에 유효한 날짜를 입력하세요.';
$string['errorinvaliddatetime'] = '"{$a}"에 유효한 날짜와 시간을 입력하세요.';
$string['errorinvaliddisplaymode'] = '잘못된 강좌 표시 모드가 선택되었습니다.';
$string['errorinvalidid'] = '조건부 스키마의 식별자 "{$a}"이(가) 잘못되었습니다.';
$string['errorinvalidjson'] = '조건부 스키마의 JSON이 잘못되었습니다: {$a}';
$string['errorinvalidmaxlength'] = '"{$a->label}"의 값이 최대 길이 {$a->max}자를 초과합니다.';
$string['errorinvalidnumber'] = '"{$a}"에 유효한 숫자를 입력하세요.';
$string['errorinvalidoption'] = '"{$a}"에 잘못된 옵션이 선택되었습니다.';
$string['errorinvalidtime'] = '"{$a}"에 유효한 시간을 입력하세요.';
$string['errorinvalidtype'] = '조건부 스키마에서 지원되지 않는 노드 유형 "{$a}"입니다.';
$string['errorinvalidurl'] = '"{$a}"에 유효한 http:// 또는 https:// URL을 입력하세요.';
$string['errorjsonmissingnodes'] = '스키마 JSON에는 "nodes" 배열이 포함되어야 합니다.';
$string['errornumbermax'] = '"{$a->label}"의 값은 최대 {$a->max} 이하여야 합니다.';
$string['errornumbermin'] = '"{$a->label}"의 값은 최소 {$a->min} 이상이어야 합니다.';
$string['erroroptionlabelless'] = '"{$a}"의 모든 옵션에는 비어 있지 않은 라벨이 있어야 합니다.';
$string['errorrequiredempty'] = '이 필드는 필수입니다.';
$string['errorrequirednode'] = '"{$a}"은(는) 필수입니다.';
$string['errorschemarequired'] = '조건부 트리에서 하나 이상의 루트 필드를 정의하세요.';
$string['errorschemarootmissing'] = '조건부 스키마에는 하나 이상의 루트 필드가 포함되어야 합니다.';
$string['exitfullscreen'] = '전체 화면 종료';
$string['expand'] = '펼치기';
$string['fieldlabel'] = '필드 라벨';
$string['fieldrequired'] = '표시될 때 필수';
$string['fieldtype'] = '필드 유형';
$string['fullscreen'] = '전체 화면';
$string['helptext'] = '도움말 텍스트';
$string['hideindisplay'] = '강좌 표시에서 숨기기';
$string['jsonapplied'] = 'JSON 스키마가 성공적으로 적용되었습니다.';
$string['jsoncopied'] = '스키마 JSON이 클립보드에 복사되었습니다.';
$string['jsonexportimport'] = 'JSON 가져오기 / 내보내기';
$string['loadpreset'] = '시작 프리셋';
$string['maxlength'] = '최대 길이';
$string['maxvalue'] = '최댓값';
$string['minvalue'] = '최솟값';
$string['mobilecourseinfo'] = '강좌 상세 정보';
$string['mobilenoconditionalfields'] = '이 강좌에 사용할 수 있는 조건부 상세 정보가 없습니다.';
$string['movedown'] = '아래로 이동';
$string['moveup'] = '위로 이동';
$string['nojsnotice'] = '대화형 조건부 필드를 사용하려면 JavaScript가 필요합니다.';
$string['optionlabel'] = '옵션 라벨';
$string['options'] = '옵션';
$string['placeholder'] = '자리 표시자';
$string['pluginname'] = '조건부 필드';
$string['preset_certificate'] = '수료증 및 비용';
$string['preset_combined'] = '진행 방식 + 수료증';
$string['preset_default_platform'] = 'Google Meet';
$string['preset_delivery'] = '강좌 진행 방식 (온라인 / 오프라인)';
$string['preset_node_certificate'] = '수료증 포함 여부';
$string['preset_node_certfees'] = '수료증 비용';
$string['preset_node_certformat'] = '수료증 형식';
$string['preset_node_deliverymode'] = '진행 방식';
$string['preset_node_meetinglink'] = '회의 링크';
$string['preset_node_place'] = '장소 / 강의실';
$string['preset_node_platform'] = '플랫폼';
$string['preset_node_sessiontime'] = '세션 시간';
$string['preset_node_sessiontype'] = '세션 유형';
$string['preset_opt_asynchronous'] = '비동기식';
$string['preset_opt_electronic'] = '전자 문서';
$string['preset_opt_free'] = '무료';
$string['preset_opt_offline'] = '오프라인';
$string['preset_opt_online'] = '온라인';
$string['preset_opt_paper'] = '종이 문서';
$string['preset_opt_synchronous'] = '동기식';
$string['preset_opt_withfees'] = '유료';
$string['preset_placeholder_meetinglink'] = 'https://meet.google.com/...';
$string['preset_placeholder_place'] = '예: 본관 204호';
$string['preset_placeholder_platform'] = '예: Google Meet, Zoom';
$string['previewempty'] = '강좌 표시 출력을 미리 보려면 위 옵션을 선택하거나 입력하세요.';
$string['previewoutput'] = '강좌 표시 미리보기';
$string['privacy:metadata'] = '조건부 필드 플러그인은 자체 개인 데이터를 저장하지 않습니다.';
$string['rows'] = '텍스트 영역 줄 수';
$string['selectanoption'] = '옵션을 선택하세요...';
$string['specificsettings'] = '조건부 필드 설정';
$string['stepvalue'] = '단계';
$string['tabbuilder'] = '빌더';
$string['tabjson'] = 'JSON 가져오기 / 내보내기';
$string['tabpreview'] = '실시간 미리보기';
$string['type_date'] = '날짜';
$string['type_datetime'] = '날짜 및 시간';
$string['type_multiselect'] = '다중 선택';
$string['type_number'] = '숫자';
$string['type_radio'] = '라디오 버튼';
$string['type_select'] = '드롭다운 선택';
$string['type_text'] = '짧은 텍스트';
$string['type_textarea'] = '텍스트 영역';
$string['type_time'] = '시간';
$string['type_url'] = 'URL';
$string['type_yesno'] = '예 / 아니오 토글';
$string['yesno_no'] = '아니오';
$string['yesno_yes'] = '예';
