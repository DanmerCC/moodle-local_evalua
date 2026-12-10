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
 * Spanish language strings for local_evalua.
 *
 * @package    local_evalua
 * @copyright  2026 DCCOSCCO
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['connectortoken'] = 'Token de conexión';
$string['connectortoken_desc'] = 'Token que Evalua emite para este sitio Moodle. Identifica a la institución. Mantenlo en secreto.';
$string['platformurl'] = 'URL de Evalua';
$string['platformurl_desc'] = 'Dirección base de la plataforma Evalua, por ejemplo https://evalua.example.com.';
$string['pluginname'] = 'Evalua';
$string['privacy:metadata:evalua'] = 'El plugin envía el material del curso de la carpeta fuente a la plataforma Evalua, que genera preguntas cerradas a partir de él. No envía información de usuarios.';
$string['privacy:metadata:evalua:courseid'] = 'El ID del curso al que pertenece el material.';
$string['privacy:metadata:evalua:filecontent'] = 'El contenido de cada archivo de la carpeta fuente. Puede incluir datos personales que el docente haya escrito en el material.';
$string['privacy:metadata:evalua:filename'] = 'El nombre de cada archivo de la carpeta fuente.';
$string['settings_connection'] = 'Conexión con Evalua';
$string['settings_connection_desc'] = 'Evalua genera con IA preguntas cerradas a partir del material que el docente pone en una carpeta oculta del curso. Las preguntas llegan al banco de preguntas del curso como borrador. El docente las revisa y las marca como listas antes de usarlas en un cuestionario.';
$string['sourcefoldername'] = 'Nombre de la carpeta fuente';
$string['sourcefoldername_desc'] = 'Nombre de la actividad Carpeta, oculta a los estudiantes, donde el docente pone el material para Evalua.';
$string['syncenabled'] = 'Activar la sincronización';
$string['syncenabled_desc'] = 'Si está activa, Moodle envía a Evalua el material de la carpeta fuente e importa como borrador las preguntas generadas.';
