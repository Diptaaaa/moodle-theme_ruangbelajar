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

use mod_assign\output\assign_header;

/**
 * Assignments: a status row (sent or not, due date, grade) under the title for learners.
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_assign_renderer extends \mod_assign\output\renderer {

    /**
     * Header with the learner's status pills before the description.
     *
     * @param assign_header $header
     * @return string
     */
    public function render_assign_header(assign_header $header) {
        $pills = $this->status_pills($header);
        if ($pills) {
            $header->preface = $pills . ($header->preface ?? '');
        }
        return parent::render_assign_header($header);
    }

    /**
     * Status pills for someone who submits (not for markers).
     *
     * @param assign_header $header
     * @return string
     */
    protected function status_pills(assign_header $header): string {
        global $DB, $USER;
        $context = $header->context;
        if (!has_capability('mod/assign:submit', $context) || has_capability('mod/assign:grade', $context)) {
            return '';
        }
        $assign = $header->assign;
        $submission = $DB->get_record('assign_submission',
            ['assignment' => $assign->id, 'userid' => $USER->id, 'groupid' => 0, 'latest' => 1]);
        $status = $submission->status ?? 'new';
        $submitted = $status === ASSIGN_SUBMISSION_STATUS_SUBMITTED;

        $pills = [];
        if ($submitted) {
            $pills[] = ['class' => 'rbt-chip-green', 'icon' => 'fa-circle-check',
                'text' => get_string('assign_sent', 'theme_ruangbelajar')];
        } else if ($status === ASSIGN_SUBMISSION_STATUS_DRAFT) {
            $pills[] = ['class' => 'rbt-chip-amber', 'icon' => 'fa-pen',
                'text' => get_string('assign_draft', 'theme_ruangbelajar')];
        } else {
            $pills[] = ['class' => 'rbt-chip-grey', 'icon' => 'fa-circle',
                'text' => get_string('assign_notsent', 'theme_ruangbelajar')];
        }

        // Due date: the user's extension or override is not shown here; Moodle's status table has the details.
        if (!empty($assign->duedate)) {
            $when = userdate($assign->duedate, get_string('assign_dueformat', 'theme_ruangbelajar'));
            $late = !$submitted && $assign->duedate < time();
            $pills[] = ['class' => $late ? 'rbt-chip-red' : ($submitted ? 'rbt-chip-grey' : 'rbt-chip-amber'),
                'icon' => 'fa-calendar-day',
                'text' => get_string($late ? 'assign_late' : 'assign_due', 'theme_ruangbelajar', $when)];
        }

        // Grade, once it is visible to the learner.
        $grade = $DB->get_record_sql("SELECT * FROM {assign_grades}
                                       WHERE assignment = ? AND userid = ?
                                    ORDER BY attemptnumber DESC", [$assign->id, $USER->id], IGNORE_MULTIPLE);
        $released = empty($assign->markingworkflow) || ($DB->get_field('assign_user_flags', 'workflowstate',
            ['assignment' => $assign->id, 'userid' => $USER->id]) === ASSIGN_MARKING_WORKFLOW_STATE_RELEASED);
        if ($grade && $grade->grade !== null && $grade->grade >= 0 && $released && $assign->grade > 0) {
            $pills[] = ['class' => 'rbt-chip-navy', 'icon' => 'fa-star',
                'text' => get_string('assign_grade', 'theme_ruangbelajar',
                    format_float($grade->grade, -1) . ' / ' . format_float($assign->grade, -1))];
        } else if ($assign->grade != 0) {
            $pills[] = ['class' => 'rbt-chip-grey', 'icon' => 'fa-star',
                'text' => get_string('assign_notgraded', 'theme_ruangbelajar')];
        }

        return $this->render_from_template('theme_ruangbelajar/assign_status', ['pills' => $pills]);
    }
}
