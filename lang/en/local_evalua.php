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
 * English language strings for local_evalua.
 *
 * @package    local_evalua
 * @copyright  2026 DCCOSCCO
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['connectortoken'] = 'Connection token';
$string['connectortoken_desc'] = 'Token that Evalua issues for this Moodle site. It identifies the institution. Keep it secret.';
$string['platformurl'] = 'Evalua URL';
$string['platformurl_desc'] = 'Base address of the Evalua platform, for example https://evalua.example.com.';
$string['pluginname'] = 'Evalua';
$string['privacy:metadata:evalua'] = 'The plugin sends course material from the source folder to the Evalua platform, which generates closed questions from it. It does not send information about users.';
$string['privacy:metadata:evalua:courseid'] = 'The ID of the course the material belongs to.';
$string['privacy:metadata:evalua:filecontent'] = 'The content of each file in the source folder. It may include personal data that the teacher wrote in the material.';
$string['privacy:metadata:evalua:filename'] = 'The name of each file in the source folder.';
$string['settings_connection'] = 'Connection with Evalua';
$string['settings_connection_desc'] = 'Evalua generates closed questions with AI from the material that teachers place in a hidden folder of the course. The questions arrive in the course question bank as drafts. Teachers review them and mark them as ready before using them in a quiz.';
$string['sourcefoldername'] = 'Source folder name';
$string['sourcefoldername_desc'] = 'Name of the Folder activity, hidden from students, where teachers place the material for Evalua.';
$string['syncenabled'] = 'Enable synchronisation';
$string['syncenabled_desc'] = 'When enabled, Moodle sends the source folder material to Evalua and imports the generated questions as drafts.';
