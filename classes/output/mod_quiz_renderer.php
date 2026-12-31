<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_ruangbelajar\output;

use html_writer;
use mod_quiz\output\view_page;
use mod_quiz\quiz_attempt;
use mod_quiz\question\display_options;
use moodle_url;

/**
 * The quiz: intro card, "Soal X dari N" header with navigator, and a result screen.
 *
 * Only adds markup around Moodle's own output; starting, saving, timing and grading stay with mod_quiz.
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_quiz_renderer extends \mod_quiz\output\renderer {

    /**
     * Quiz front page: info chips, rules, mascot and a big start button.
     *
     * @param \stdClass $course
     * @param \stdClass $quiz
     * @param \stdClass $cm
     * @param \context_module $context
     * @param view_page $viewobj
     * @return string
     */
    public function view_page($course, $quiz, $cm, $context, $viewobj) {
        global $DB, $CFG;
        require_once($CFG->libdir . '/gradelib.php');

        $numquestions = $DB->count_records_sql(
            "SELECT COUNT(1) FROM {quiz_slots} WHERE quizid = ?", [$quiz->id]);
        $gradeitem = \grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quiz->id,
            'courseid' => $course->id]);
        $gradepass = $gradeitem ? (float) $gradeitem->gradepass : 0;

        $chips = [];
        if ($numquestions) {
            $chips[] = ['icon' => 'fa-list-ol', 'text' => get_string('quiz_chip_questions', 'theme_ruangbelajar', $numquestions)];
        }
        $duration = $quiz->timelimit ? $this->duration_text((int) $quiz->timelimit) : '';
        if ($duration) {
            $chips[] = ['icon' => 'fa-clock', 'text' => $duration];
        }
        if ($gradepass > 0) {
            $chips[] = ['icon' => 'fa-flag-checkered',
                'text' => get_string('quiz_chip_pass', 'theme_ruangbelajar', format_float($gradepass, -1))];
        }
        $chips[] = ['icon' => 'fa-rotate', 'text' => $quiz->attempts
            ? get_string('quiz_chip_attempts', 'theme_ruangbelajar', $quiz->attempts)
            : get_string('quiz_chip_unlimited', 'theme_ruangbelajar')];

        // Rules in plain words; access messages Moodle already turned into chips are left out.
        $rules = [get_string('quiz_rule_save', 'theme_ruangbelajar')];
        if ($quiz->timelimit) {
            $rules[] = get_string($quiz->overduehandling === 'autosubmit' ? 'quiz_rule_timeauto' : 'quiz_rule_time',
                'theme_ruangbelajar', $duration);
        }
        if ($gradepass > 0) {
            $rules[] = get_string('quiz_rule_pass', 'theme_ruangbelajar', format_float($gradepass, -1));
        }
        if ($quiz->attempts != 1) {
            $rules[] = get_string('quiz_rule_best', 'theme_ruangbelajar', quiz_get_grading_option_name($quiz->grademethod));
        }
        // Text before the value of each message that is already a chip ("Diizinkan mengerjakan kuis: ", ...).
        $covered = [];
        foreach ([['attemptsallowedn', 'quizaccess_numattempts'], ['quiztimelimit', 'quizaccess_timelimit'],
                ['gradingmethod', 'quiz'], ['gradetopassoutof', 'quiz']] as [$key, $component]) {
            if (get_string_manager()->string_exists($key, $component)) {
                $text = get_string($key, $component, (object) ['grade' => '§', 'maxgrade' => '§']);
                $text = str_replace('{$a}', '§', $text);
                $covered[] = \core_text::strtolower(trim(strtok($text, '§{')));
            }
        }
        foreach ($viewobj->infomessages as $message) {
            $plain = \core_text::strtolower(trim(strip_tags($message)));
            $skip = false;
            foreach ($covered as $prefix) {
                if ($prefix !== '' && str_starts_with($plain, $prefix)) {
                    $skip = true;
                    break;
                }
            }
            if (!$skip) {
                $rules[] = $message;
            }
        }

        // The start / continue / re-attempt button, inside the card.
        $button = '';
        if ($viewobj->buttontext) {
            $text = $viewobj->buttontext === get_string('attemptquiz', 'quiz')
                ? get_string('quiz_start', 'theme_ruangbelajar') : $viewobj->buttontext;
            $button = $this->start_attempt_button($text, $viewobj->startattempturl, $viewobj->preflightcheckform,
                $viewobj->popuprequired, $viewobj->popupoptions);
        }

        $output = $this->render_from_template('theme_ruangbelajar/quiz_intro', [
            'chips' => $chips,
            'rules' => array_map(fn($r) => ['text' => $r], $rules),
            'button' => $button,
            'mascot' => $this->image_url('mascot', 'theme')->out(false),
            'attemptsused' => $viewobj->numattempts ? get_string('quiz_attemptsused', 'theme_ruangbelajar',
                ['used' => $viewobj->numattempts, 'max' => $quiz->attempts ?: '∞']) : '',
        ]);

        // Teachers: "add question" button when the quiz is empty.
        if ($viewobj->canedit && !$viewobj->quizhasquestions) {
            $output .= html_writer::div(html_writer::link($viewobj->editurl, get_string('addquestion', 'quiz'),
                ['class' => 'btn btn-secondary']), 'mb-3');
        }
        // Report counts for teachers (no access messages: they are in the card).
        $output .= $this->view_information($quiz, $cm, $context, []);
        $output .= $this->view_result_info($quiz, $context, $cm, $viewobj);
        $output .= $this->render($viewobj->attemptslist);
        $output .= $this->box($this->view_page_buttons($viewobj), 'quizattempt');
        return $output;
    }

    /**
     * Attempt page with a "Soal X dari N" header (progress bar, timer) and an inline question navigator.
     *
     * @param quiz_attempt $attemptobj
     * @param int $page
     * @param \mod_quiz\access_manager $accessmanager
     * @param array $messages
     * @param array $slots
     * @param int $id
     * @param int $nextpage
     * @return string
     */
    public function attempt_page($attemptobj, $page, $accessmanager, $messages, $slots, $id, $nextpage) {
        $output = '';
        $output .= $this->header();
        $output .= $this->during_attempt_tertiary_nav($attemptobj->view_url());
        $output .= $this->quiz_notices($messages);

        // Real questions (not description items) and their numbers.
        $all = [];
        foreach ($attemptobj->get_slots() as $slot) {
            if ($attemptobj->is_real_question($slot)) {
                $all[] = $slot;
            }
        }
        $total = count($all);
        $current = 0;
        foreach ($slots as $slot) {
            $index = array_search($slot, $all);
            if ($index !== false) {
                $current = $index + 1;
                break;
            }
        }
        $buttons = [];
        foreach ($all as $slot) {
            $qpage = $attemptobj->get_question_page($slot);
            $buttons[] = [
                'number' => $attemptobj->get_question_number($slot),
                'url' => $attemptobj->attempt_url($slot, -1, $page)->out(false),
                'page' => $qpage,
                'state' => $attemptobj->get_question_state_class($slot, false),
                'status' => $attemptobj->get_question_status($slot, false),
                'current' => $qpage == $page,
                'flagged' => $attemptobj->is_question_flagged($slot),
            ];
        }

        $output .= $this->render_from_template('theme_ruangbelajar/quiz_progress', [
            'label' => $current ? get_string('quiz_progress', 'theme_ruangbelajar', ['current' => $current, 'total' => $total])
                : get_string('quiz_progresspage', 'theme_ruangbelajar',
                    ['current' => $page + 1, 'total' => $attemptobj->get_num_pages()]),
            'percent' => $total ? round(($current ?: 1) * 100 / $total) : 0,
            'timer' => $this->countdown_timer($attemptobj, time()),
            'buttons' => $buttons,
        ]);

        $output .= $this->attempt_form($attemptobj, $page, $slots, $id, $nextpage);

        // Whole answer card selects the option (Moodle labels the radio with aria-labelledby, not a <label>).
        $this->page->requires->js_amd_inline("
            document.addEventListener('click', function(e) {
                var row = e.target.closest('#responseform .que .answer > div');
                if (!row || e.target.closest('input, a, button, label, select, textarea')) {
                    return;
                }
                var input = row.querySelector('input[type=radio], input[type=checkbox]');
                if (input && !input.disabled) {
                    input.click();
                }
            });
        ");
        // Exam mode of local_ruangbelajar shows one question at a time and steers Moodle's own navigator (in the block
        // drawer): pass clicks on the inline navigator to it, and copy its state back.
        $this->page->requires->js_amd_inline("
            var own = Array.from(document.querySelectorAll('.rbt-qnav .qnbutton'));
            var core = Array.from(document.querySelectorAll('#mod_quiz_navblock .qnbutton'));
            var inExam = function() {
                return document.documentElement.classList.contains('rb-examguard-on') && own.length === core.length;
            };
            var copy = function() {
                if (!inExam()) {
                    return;
                }
                core.forEach(function(button, i) {
                    ['thispage', 'answersaved', 'notyetanswered', 'is-locked'].forEach(function(name) {
                        own[i].classList.toggle(name, button.classList.contains(name));
                    });
                    own[i].title = button.title;
                    if (button.hasAttribute('aria-current')) {
                        own[i].setAttribute('aria-current', 'step');
                    } else {
                        own[i].removeAttribute('aria-current');
                    }
                });
            };
            if (core.length && window.MutationObserver) {
                var watch = new MutationObserver(copy);
                core.forEach(function(button) {
                    watch.observe(button, {attributes: true, attributeFilter: ['class']});
                });
                watch.observe(document.documentElement, {attributes: true, attributeFilter: ['class']});
                copy();
            }
            document.addEventListener('click', function(e) {
                var index = e.target.closest ? own.indexOf(e.target.closest('.qnbutton')) : -1;
                if (index === -1 || !inExam()) {
                    return;
                }
                e.preventDefault();
                e.stopPropagation();
                core[index].click();
            }, true);
        ");
        $output .= $this->footer();
        return $output;
    }

    /**
     * Review page: a result screen (score ring, pass/fail, summary) above Moodle's review.
     *
     * @param quiz_attempt $attemptobj
     * @param array $slots
     * @param int $page
     * @param bool $showall
     * @param bool $lastpage
     * @param display_options $displayoptions
     * @param mixed $summarydata
     * @return string
     */
    public function review_page(quiz_attempt $attemptobj, $slots, $page, $showall,
            $lastpage, display_options $displayoptions, $summarydata) {
        $html = parent::review_page($attemptobj, $slots, $page, $showall, $lastpage, $displayoptions, $summarydata);
        if (($page > 0 && !$showall) || !$attemptobj->is_finished()
                || $displayoptions->marks < \question_display_options::MARK_AND_MAX) {
            return $html;
        }
        $result = $this->result_card($attemptobj, $showall);
        // Put the result card at the start of the main region.
        $marker = '<div role="main">';
        $pos = strpos($html, $marker);
        if ($pos === false) {
            return $html;
        }
        $pos += strlen($marker);
        return substr($html, 0, $pos) . $result . '<div id="rbt-pembahasan"></div>' . substr($html, $pos);
    }

    /**
     * "15 menit" for whole minutes, Moodle's format_time() otherwise.
     *
     * @param int $seconds
     * @return string
     */
    protected function duration_text(int $seconds): string {
        if ($seconds > 0 && $seconds % MINSECS === 0 && $seconds < 3 * HOURSECS) {
            return get_string('numminutes', 'moodle', $seconds / MINSECS);
        }
        return format_time($seconds);
    }

    /**
     * The result card for a finished attempt.
     *
     * @param quiz_attempt $attemptobj
     * @param bool $showall
     * @return string
     */
    protected function result_card(quiz_attempt $attemptobj, bool $showall): string {
        global $CFG;
        require_once($CFG->libdir . '/gradelib.php');
        $quiz = $attemptobj->get_quiz();
        $grade = quiz_rescale_grade($attemptobj->get_sum_marks(), $quiz, false);
        $percent = $quiz->grade > 0 ? max(0, min(100, $grade * 100 / $quiz->grade)) : 0;

        $right = 0;
        $unanswered = 0;
        $total = 0;
        foreach ($attemptobj->get_slots() as $slot) {
            if (!$attemptobj->is_real_question($slot)) {
                continue;
            }
            $total++;
            $qa = $attemptobj->get_question_attempt($slot);
            $state = $qa->get_state();
            if ($state === \question_state::$gaveup || $state === \question_state::$mangaveup) {
                // Finished without an answer: counted apart from the wrong answers.
                $unanswered++;
                continue;
            }
            $fraction = $qa->get_fraction();
            if ($fraction !== null && $fraction >= 0.9999) {
                $right++;
            }
        }

        $gradeitem = \grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quiz->id,
            'courseid' => $quiz->course]);
        $gradepass = $gradeitem ? (float) $gradeitem->gradepass : 0;
        $passed = $gradepass > 0 ? $grade >= $gradepass - 0.00001 : null;

        $attempt = $attemptobj->get_attempt();
        $duration = $attempt->timefinish ? format_time(max(1, $attempt->timefinish - $attempt->timestart)) : '';

        $quizobj = $attemptobj->get_quizobj();
        $canretry = false;
        if ($passed === false) {
            $numattempts = count(quiz_get_user_attempts($quiz->id, $attempt->userid, 'finished', true));
            $canretry = !$quiz->attempts || $numattempts < $quiz->attempts;
        }

        // Learners who use local_ruangbelajar go back to its class page, others to Moodle's own course page.
        $coursepage = \core_component::get_plugin_directory('local', 'ruangbelajar')
            ? '/local/ruangbelajar/course.php' : '/course/view.php';

        $circumference = 2 * M_PI * 52;
        return $this->render_from_template('theme_ruangbelajar/quiz_result', [
            'score' => format_float($grade, $quiz->decimalpoints > 0 ? -1 : 0),
            'maxscore' => format_float($quiz->grade, 0),
            'dash' => round($circumference * $percent / 100, 2),
            'hasscore' => $percent > 0,
            'circumference' => round($circumference, 2),
            'passed' => $passed === true,
            'failed' => $passed === false,
            'neutral' => $passed === null,
            'title' => get_string($passed === true ? 'quiz_result_pass' : ($passed === false ? 'quiz_result_fail'
                : 'quiz_result_done'), 'theme_ruangbelajar'),
            'subtitle' => $gradepass > 0 ? get_string('quiz_result_passmark', 'theme_ruangbelajar',
                format_float($gradepass, -1)) : '',
            'right' => $right,
            'wrong' => $total - $right - $unanswered,
            'unanswered' => $unanswered,
            // "0 wrong" next to "5 not answered" only adds noise.
            'showwrong' => $total - $right - $unanswered > 0 || $unanswered === 0,
            'duration' => $duration,
            'mascot' => $this->image_url('mascot', 'theme')->out(false),
            'reviewurl' => $showall ? '#rbt-pembahasan'
                : $attemptobj->review_url(null, 0, true)->out(false) . '#rbt-pembahasan',
            'retryurl' => $canretry ? $quizobj->view_url()->out(false) : '',
            'backurl' => (new moodle_url($coursepage, ['id' => $quiz->course]))->out(false),
            'confetti' => $passed === true ? array_map(fn($i) => ['i' => $i], range(1, 14)) : [],
        ]);
    }
}
