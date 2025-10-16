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
 * Strings for component 'offlinequiz_identified', language 'es_mx', version '5.1'.
 *
 * @package     offlinequiz_identified
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['create'] = 'Crear';
$string['enableidentified'] = 'Habilitar formatos de respuesta pre-llenados';
$string['enableidentified_help'] = 'Darle a profesores la opción de crear formatos de respuesta, pre-llenados con nombre y idnumber. Esto hace más fácil el llenado de los formatos, pero quita la habilidad de decidir el grupo del usuario al momento del examen.';
$string['group'] = 'Grupo del examen Fuera-de-línea';
$string['identified'] = 'Formatos de respuesta pre-llenados';
$string['identifiedreport'] = '<p class="alert alert-primary">Seleccione el grupo del examen Fuera-de-línea (presencial) y la lista de asistencia (definida en la sección <a href="{$a}">Asistencias</a>) para la cual se deben rellenar previamente los formatos de respuestas con el nombre y el número de identificación de los participantes.<br>Los formatos de respuestas precargados creados se pueden guardar, imprimir y entregar a los estudiantes en lugar de los formatos de respuestas normales al inicio del examen.<br><br><strong>Nota:</strong> Esto significa que el grupo del examen Fuera-de-línea (presencial) ya está definido y ya no se puede asignar directamente al realizar el examenpresencial.
<br>Esta función se recomienda para grupos pequeños de participantes. La creación de los formatos de respuestas precargados puede tardar un tiempo dependiendo del número de participantes.</p>';
$string['missinggroup'] = 'Faltan datos para el grupo de Examen fuera-de-línea {$a}';
$string['nogroupmark'] = 'No marcar grupo';
$string['noparticipantsinlist'] = 'No hay participantes en la lista de asistencia seleccionada';
$string['noroles'] = 'No hay roles definidos en el contexto del sistema con la capacidad \'mod/offlinequiz:attempt\' definida';
$string['notgenerated'] = 'Los formatos aún no han sido definidos. Por favor vata a la sección de  <a href="{$a}">Preparación</a> y cree sus formatos';
$string['offlinequizidentifiedheading'] = 'Pre--lenar formatos de repuesta';
$string['onlyifaccess'] = 'Solo para estudiantes con acceso a este Examen Fuera-de-línea.';
$string['participants'] = 'Lista de asistencia';
$string['pluginname'] = 'Formatos de respuesta pre-llenados';
$string['return'] = 'Regresar';
