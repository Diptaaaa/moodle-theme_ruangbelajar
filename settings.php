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
 * Ruang Belajar theme settings (Site administration > Appearance > Themes > Ruang Belajar).
 *
 * @package    theme_ruangbelajar
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs('themesettingruangbelajar',
        get_string('configtitle', 'theme_ruangbelajar'));

    // General tab: name, colours, login picture, footer.
    $page = new admin_settingpage('theme_ruangbelajar_general', get_string('generalsettings', 'theme_ruangbelajar'));

    // Name next to the logo. The logo itself is Moodle's own "Compact logo" (Appearance > Logos).
    foreach (['brandname', 'brandsub'] as $key) {
        $page->add(new admin_setting_configtext('theme_ruangbelajar/' . $key, get_string('setting_' . $key, 'theme_ruangbelajar'),
            get_string('setting_' . $key . '_desc', 'theme_ruangbelajar'), get_string($key, 'theme_ruangbelajar'), PARAM_TEXT));
    }

    $colours = [
        'brandcolor' => '#D9242A',
        'darkcolor' => '#172E55',
        'softcolor' => '#F1DDBD',
        'accentcolor' => '#F2A900',
        'navbarcolor' => '#FFFFFF',
    ];
    foreach ($colours as $key => $default) {
        $setting = new admin_setting_configcolourpicker('theme_ruangbelajar/' . $key,
            get_string($key, 'theme_ruangbelajar'), get_string($key . '_desc', 'theme_ruangbelajar'), $default);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $page->add($setting);
    }

    $setting = new admin_setting_configstoredfile('theme_ruangbelajar/loginbackgroundimage',
        get_string('loginbackgroundimage', 'theme_ruangbelajar'),
        get_string('loginbackgroundimage_desc', 'theme_ruangbelajar'), 'loginbackgroundimage', 0,
        ['accepted_types' => ['web_image']]);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_confightmleditor('theme_ruangbelajar/footertext',
        get_string('footertext', 'theme_ruangbelajar'), get_string('footertext_desc', 'theme_ruangbelajar'),
        '');
    $page->add($setting);

    // Same default as Boost: hide the blocks that duplicate Boost's own navigation.
    $setting = new admin_setting_configtext('theme_ruangbelajar/unaddableblocks',
        get_string('unaddableblocks', 'theme_ruangbelajar'), get_string('unaddableblocks_desc', 'theme_ruangbelajar'),
        'navigation,settings,course_list', PARAM_TEXT);
    $page->add($setting);

    $settings->add($page);

    // Advanced tab: raw SCSS for designers.
    $page = new admin_settingpage('theme_ruangbelajar_advanced', get_string('advancedsettings', 'theme_ruangbelajar'));

    $setting = new admin_setting_scsscode('theme_ruangbelajar/scsspre',
        get_string('rawscsspre', 'theme_ruangbelajar'), get_string('rawscsspre_desc', 'theme_ruangbelajar'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_scsscode('theme_ruangbelajar/scss',
        get_string('rawscss', 'theme_ruangbelajar'), get_string('rawscss_desc', 'theme_ruangbelajar'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}
