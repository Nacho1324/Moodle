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
 * Strings for component 'gradepenalty_duedate', language 'es_mx', version '5.1'.
 *
 * @package     gradepenalty_duedate
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addrule'] = 'Añadir regla';
$string['deleteallrules'] = 'Eliminar todas las reglas';
$string['duedate:manage'] = 'Permiso para gestionar las reglas de penalización';
$string['duedaterule'] = 'Reglas de penalización';
$string['editduedaterule'] = 'Editar reglas de penalización';
$string['error_overdueby_abovevalue'] = 'La cantidad  vencida debe ser mayor que la cantidad para la regla anterior ({$a}).';
$string['error_overdueby_maxvalue'] = 'La cantidad vencida no puede ser mayor a {$a}.';
$string['error_overdueby_minvalue'] = 'La cantidad vencida debe ser mayor o igual a {$a}.';
$string['error_penalty_abovevalue'] = 'La penalización debe ser mayor que la penalización para la regla anterior ({$a}%).';
$string['error_penalty_maxvalue'] = 'La penalización no puede ser mayor a {$a}%.';
$string['error_penalty_minvalue'] = 'La penalización debe ser mayor o igual a {$a}%.';
$string['existingrule'] = 'Reglas existentes';
$string['finalpenaltyrule'] = 'Regla de penalización final';
$string['finalpenaltyrule_help'] = 'La regla de penalización final especifica la penalización que se aplica a las entregas con un retraso mayor al que se aplica con cualquier otra regla de penalización.';
$string['insertrule'] = 'Insertar debajo';
$string['overdueby'] = 'Vencido';
$string['overdueby_help'] = 'El tiempo en segundos después de la fecha de vencimiento en que se aplicará la penalización.';
$string['overdueby_label'] = 'Vencido:';
$string['overdueby_lastrow'] = '&gt; {$a}';
$string['overdueby_onerow'] = 'Todos los envíos tardíos';
$string['overdueby_row'] = '&le; {$a}';
$string['penalty'] = 'Penalización';
$string['penalty_help'] = 'La penalidad en porcentaje que se aplicará por envíos tardíos.';
$string['penalty_label'] = 'Penalización:';
$string['penaltyrule'] = 'Reglas de penalización';
$string['penaltyrule_group'] = 'Regla de penalización {no}';
$string['penaltyrule_inherited'] = 'Las reglas de penalización en este contexto se heredan de un contexto principal. Haga clic en Editar para anular los valores.';
$string['penaltyrule_not_inherited'] = 'Haga clic en Editar para cambiar o agregar reglas.';
$string['penaltyrule_overridden'] = 'Las reglas de penalización se han anulado. Haga clic en Restablecer para eliminar las reglas anuladas. Esto eliminará todas las reglas si no hay ninguna regla en el contexto paterno.';
$string['pluginname'] = 'Penalizaciones por envío tardío';
$string['privacy:metadata:gradepenalty_duedate_rule'] = 'Tabla de fechas de vencimiento de penalizaciones de calificaciones';
$string['privacy:metadata:gradepenalty_duedate_rule:usermodified'] = 'Usuario que modificó la regla';
$string['resetconfirm'] = 'Esto eliminará todas las reglas en este contexto. ¿Seguro que quiere continuar?';
