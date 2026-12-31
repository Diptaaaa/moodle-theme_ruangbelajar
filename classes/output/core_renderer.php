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

/**
 * Core renderer: small helpers used by the theme's mustache templates.
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * The Moodle "Mode Edit" switch, left out on the pages of local_ruangbelajar (Panel Trainer, Pantau Progres,
     * Laporan, Memo and the others): they have no blocks or settings to edit, so the switch only confuses.
     * Course pages of Moodle keep it.
     *
     * @return string HTML
     */
    public function edit_switch() {
        if (str_starts_with((string) $this->page->pagetype, 'local-ruangbelajar-')) {
            return '';
        }
        return parent::edit_switch();
    }
    /**
     * Footer text from the theme settings; the copyright line with the brand name when it is empty.
     *
     * @return string HTML
     */
    public function rbt_footer_text(): string {
        $text = (string) get_config('theme_ruangbelajar', 'footertext');
        if (trim(strip_tags($text)) === '') {
            return s($this->rbt_copyright());
        }
        return format_text($text, FORMAT_HTML, ['context' => \context_system::instance()]);
    }

    /**
     * Logo for the top bar, login page and footer: Moodle's own "Compact logo" when it is set, else the theme's.
     *
     * @return string URL
     */
    public function rbt_logo_url(): string {
        $logo = during_initial_install() ? false : $this->get_compact_logo_url();
        return ($logo ?: $this->image_url('logo', 'theme'))->out(false);
    }

    /**
     * First part of the name next to the logo.
     *
     * @return string
     */
    public function rbt_brand_name(): string {
        return $this->brand_text('brandname');
    }

    /**
     * Second, smaller part of the name next to the logo.
     *
     * @return string
     */
    public function rbt_brand_sub(): string {
        return $this->brand_text('brandsub');
    }

    /**
     * The whole name.
     *
     * @return string
     */
    public function rbt_brand_full(): string {
        return trim($this->rbt_brand_name() . ' ' . $this->rbt_brand_sub());
    }

    /**
     * A name setting; the language string when it was never saved. An empty setting stays empty.
     *
     * @param string $key brandname or brandsub
     * @return string
     */
    protected function brand_text(string $key): string {
        $text = get_config('theme_ruangbelajar', $key);
        return $text === false ? get_string($key, 'theme_ruangbelajar') : format_string($text, true, ['escape' => false]);
    }

    /**
     * Log out extras with the mascot: on logged-in pages the "Yakin mau keluar?" dialog, shown when the user menu's
     * log out link is clicked; on the login page the goodbye card, shown once right after logging out
     * (theme_ruangbelajar/logout sets a short-lived cookie when the user confirms).
     *
     * @return string HTML
     */
    public function rbt_logout_extras(): string {
        global $USER;
        if (during_initial_install()) {
            return '';
        }
        $mascot = $this->rbt_mascot_url();
        if (isloggedin() && !isguestuser()) {
            $this->page->requires->js_call_amd('theme_ruangbelajar/logout', 'init');
            return $this->render_from_template('theme_ruangbelajar/logout_dialog', [
                'mascoturl' => $mascot,
                'title' => get_string('logout_title', 'theme_ruangbelajar', $USER->firstname),
            ]);
        }
        if ($this->page->pagelayout === 'login') {
            $this->page->requires->js_call_amd('theme_ruangbelajar/logout', 'bye');
            return $this->render_from_template('theme_ruangbelajar/logout_bye', ['mascoturl' => $mascot]);
        }
        return '';
    }

    /**
     * Mascot with open arms.
     *
     * @return string URL
     */
    public function rbt_mascot_url(): string {
        return $this->image_url('mascot', 'theme')->out(false);
    }

    /**
     * Login form, with the link to the employees' own sign-up page (local_ruangbelajar) when it is open.
     *
     * @param \core_auth\output\login $form
     * @return string
     */
    public function render_login(\core_auth\output\login $form) {
        $context = (object) $form->export_for_template($this);
        $context->output = $this; // The template prints the brand name.
        $context->rbtsignupurl = '';
        if (class_exists('\local_ruangbelajar\local\accounts') && \local_ruangbelajar\local\accounts::signup_enabled()) {
            $context->rbtsignupurl = (new \moodle_url('/local/ruangbelajar/signup.php'))->out(false);
        }
        return $this->render_from_template('core/loginform', $context);
    }

    /**
     * Copyright line for the login page.
     *
     * @return string
     */
    public function rbt_copyright(): string {
        return get_string('copyright', 'theme_ruangbelajar', ['year' => date('Y'), 'name' => $this->rbt_brand_full()]);
    }
}
