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

/**
 * Ruang Belajar theme functions.
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Main SCSS: Boost's default preset, then the styles of this theme.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_ruangbelajar_get_main_scss_content($theme) {
    global $CFG;

    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/ruangbelajar.scss');
    // Quiz and assignment pages. Uses the $rbt-* variables defined in ruangbelajar.scss.
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/activities.scss');
    return $scss;
}

/**
 * SCSS variables set from the theme settings, prepended before Boost compiles.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_ruangbelajar_get_pre_scss($theme) {
    // Defaults (Bootstrap 5 variables). The colour settings below override them.
    $scss = '$primary: #D9242A;' . "\n"
        . '$font-family-sans-serif: "Open Sans", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;' . "\n"
        . '$body-bg: #FAF6EF;' . "\n"
        . '$body-color: #27324A;' . "\n"
        . '$headings-color: #172E55;' . "\n"
        . '$headings-font-weight: 700;' . "\n"
        . '$border-radius: .75rem;' . "\n"
        . '$border-radius-lg: 1rem;' . "\n"
        . '$border-radius-sm: .5rem;' . "\n"
        . '$link-color: #D9242A;' . "\n"
        // Activity icon colours by purpose, in brand colours (content = navy, assessment = red, ...).
        . '$activity-icon-content-bg: #24427A;' . "\n"
        . '$activity-icon-assessment-bg: #D9242A;' . "\n"
        . '$activity-icon-communication-bg: #E07A1F;' . "\n"
        . '$activity-icon-collaboration-bg: #E07A1F;' . "\n"
        . '$activity-icon-interactivecontent-bg: #7A4CC2;' . "\n"
        . '$activity-icon-administration-bg: #5B6475;' . "\n"
        // Course index drawer: white panel instead of Bootstrap grey.
        . '$drawer-left-bg-color: #FFFFFF;' . "\n";
    $configurable = [
        // Setting name => SCSS variable names.
        'brandcolor' => ['primary', 'link-color', 'activity-icon-assessment-bg', 'rbt-red'],
        'darkcolor' => ['headings-color', 'activity-icon-content-bg', 'rbt-navy'],
        'softcolor' => ['rbt-cream'],
        'accentcolor' => ['rbt-accent'],
        'navbarcolor' => ['rbt-navbar-bg'],
    ];

    foreach ($configurable as $configkey => $targets) {
        $value = $theme->settings->{$configkey} ?? null;
        if (empty($value)) {
            continue;
        }
        foreach ($targets as $target) {
            $scss .= '$' . $target . ': ' . $value . ";\n";
        }
    }

    if (!empty($theme->settings->scsspre)) {
        $scss .= $theme->settings->scsspre;
    }
    return $scss;
}

/**
 * Extra SCSS appended last: login background and the raw SCSS setting.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_ruangbelajar_get_extra_scss($theme) {
    $content = '';

    $loginbg = $theme->setting_file_url('loginbackgroundimage', 'loginbackgroundimage');
    if (!empty($loginbg)) {
        // A veil in the soft colour over the picture, so the text on top stays readable.
        $content .= '.rbt-login-brand { ';
        $content .= "background-image: linear-gradient(rgba(\$rbt-cream, .84), rgba(\$rbt-cream, .84)), url('$loginbg');";
        $content .= ' background-size: cover; background-position: center; }';
    }

    if (!empty($theme->settings->scss)) {
        $content .= "\n" . $theme->settings->scss;
    }
    return $content;
}

/**
 * Fallback CSS while the theme's SCSS is being compiled.
 *
 * @return string
 */
function theme_ruangbelajar_get_precompiled_css() {
    global $CFG;
    return file_get_contents($CFG->dirroot . '/theme/boost/style/moodle.css');
}

/**
 * Serves the files uploaded in the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_ruangbelajar_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel == CONTEXT_SYSTEM && $filearea === 'loginbackgroundimage') {
        $theme = theme_config::load('ruangbelajar');
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }
    send_file_not_found();
}
