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
 * Admin settings for local_evalua.
 *
 * @package    local_evalua
 * @copyright  2026 DCCOSCCO
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_evalua', new lang_string('pluginname', 'local_evalua'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_heading(
            'local_evalua/connectionheading',
            new lang_string('settings_connection', 'local_evalua'),
            new lang_string('settings_connection_desc', 'local_evalua')
        ));

        $settings->add(new admin_setting_configtext(
            'local_evalua/platformurl',
            new lang_string('platformurl', 'local_evalua'),
            new lang_string('platformurl_desc', 'local_evalua'),
            '',
            PARAM_URL
        ));

        $settings->add(new admin_setting_configpasswordunmask(
            'local_evalua/connectortoken',
            new lang_string('connectortoken', 'local_evalua'),
            new lang_string('connectortoken_desc', 'local_evalua'),
            ''
        ));

        $settings->add(new admin_setting_configtext(
            'local_evalua/sourcefoldername',
            new lang_string('sourcefoldername', 'local_evalua'),
            new lang_string('sourcefoldername_desc', 'local_evalua'),
            'Fuente IA',
            PARAM_TEXT
        ));

        $settings->add(new admin_setting_configcheckbox(
            'local_evalua/syncenabled',
            new lang_string('syncenabled', 'local_evalua'),
            new lang_string('syncenabled_desc', 'local_evalua'),
            0
        ));
    }
}
