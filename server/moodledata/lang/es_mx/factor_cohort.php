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
 * Strings for component 'factor_cohort', language 'es_mx', version '5.1'.
 *
 * @package     factor_cohort
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Cohortes';
$string['privacy:metadata'] = 'El plugin de Factor Cohortes no almacena ningún dato personal.';
$string['settings:cohort'] = 'Cohortes que no-pasan';
$string['settings:cohort_help'] = 'Seleccionar las cohortes que no pasarán este factor. Esto le permite a usted forzar a estas cohortes a usar otros factores para autenticarse.';
$string['settings:description'] = '<p>Seleccione las cohortes de usuarios que deben usar factores adicionales para autenticarse. Si no se configura este factor, todas las cohortes deberán utilizar factores adicionales de forma predeterminada.</p>
<p>Este factor requiere la creación de una cohorte.</p>';
$string['settings:shortdescription'] = 'Especificar cuales cohortes de usuarios deben usar otros factores para autenticarse. Deben estar combinados con otros factores.';
$string['summarycondition'] = 'NO TIENE ninguna de las cohortes siguientes asignadas en ningún contexto: {$a}';
