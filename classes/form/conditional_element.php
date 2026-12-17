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
 * Custom static form element that queues AMD JS during render time.
 *
 * @package    customfield_conditional
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace customfield_conditional\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/form/static.php');

/**
 * Static form element that registers its AMD module inside toHtml() so dynamic_form collects it.
 */
class conditional_element extends \MoodleQuickForm_static {
    /** @var string AMD module name. */
    private string $amdmodule;

    /** @var string AMD function name. */
    private string $amdfunction;

    /** @var array Parameters passed to js_call_amd(). */
    private array $amdparams;

    /** @var bool Guards against duplicate js_call_amd() registration. */
    private bool $jsinitialized = false;

    /**
     * Constructor.
     *
     * @param string|null $elementname Element name.
     * @param string|null $elementlabel Element label.
     * @param string|null $text Static HTML content.
     * @param string $amdmodule AMD module identifier.
     * @param string $amdfunction AMD exported function name.
     * @param array $amdparams Arguments passed to the AMD function.
     */
    public function __construct(
        ?string $elementname = null,
        ?string $elementlabel = null,
        ?string $text = null,
        string $amdmodule = '',
        string $amdfunction = '',
        array $amdparams = []
    ) {
        parent::__construct($elementname, $elementlabel, $text);
        $this->amdmodule = $amdmodule;
        $this->amdfunction = $amdfunction;
        $this->amdparams = $amdparams;
    }

    /**
     * Render element HTML and queue AMD initialization during form render.
     *
     * @return string
     */
    public function toHtml() {
        global $PAGE;

        if (!$this->jsinitialized && $this->amdmodule !== '') {
            $this->jsinitialized = true;
            $PAGE->requires->js_call_amd($this->amdmodule, $this->amdfunction, $this->amdparams);
        }

        return parent::toHtml();
    }
}
