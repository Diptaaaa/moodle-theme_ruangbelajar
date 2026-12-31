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

namespace theme_ruangbelajar;

use core\hook\output\before_standard_head_html_generation;

/**
 * Hook callbacks for theme_ruangbelajar.
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Home screen icon for phones that save the site as a shortcut.
     * The browser tab icon itself is pix/favicon.ico, which Moodle picks up on its own.
     *
     * @param before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation(before_standard_head_html_generation $hook): void {
        global $PAGE, $OUTPUT;
        if (during_initial_install() || $PAGE->theme->name !== 'ruangbelajar') {
            return;
        }
        $icon = $OUTPUT->image_url('apple-touch-icon', 'theme')->out(false);
        $hook->add_html('<link rel="apple-touch-icon" href="' . s($icon) . '">' . "\n");
    }
}
