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
 * Strings for component 'customfield_number', language 'es_mx', version '5.1'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'Tipos de actividad';
$string['automaticallypopulated'] = 'Rellenado automáticamente';
$string['crontaskname'] = 'Campos personalizados de número relleneados automáticamente';
$string['decimalplaces'] = 'Decimales';
$string['defaultvalueconfigerror'] = 'El valor predeterminado debe estar entre el mínimo y el máximo';
$string['display'] = 'Mostrar plantilla';
$string['display_help'] = 'Cómo mostrar el valor del campo. Utilice los siguientes reemplazables:

* **{valor}** - mostrar el valor en un formato general (flotante con decimales configurados en el campo)
* **$ {valor}** - precio en dólares
* **{valor} hrs** - duración en horas';
$string['displayvalueconfigerror'] = 'Reemplazable inválido';
$string['displaywhenzero'] = 'Mostrar cuando sea cero';
$string['displaywhenzero_help'] = 'Cómo mostrar el valor del campo cuando el valor es "0". Por ejemplo, en el caso de un precio, puede mostrar la palabra "Gratis", pero en el caso de la duración, puede dejarla vacía, ya que significa que la duración no se estimó.

Déjela vacía si no desea mostrar nada cuando el valor se establece en "0".';
$string['fieldtype'] = 'Tipo de campo';
$string['fieldtype_help'] = 'Seleccionar el tipo de campo numérico a ser configurado. Algunas opciones requieren la escritura manual en la página de configuraciones del curso, mientras que otras poblarán valores automáticamente, como con el número de actividades especificadas en un curso.';
$string['genericfield'] = 'Campo genérico para cualquier dato numérico';
$string['headerdisplaysettings'] = 'Formato de visualización';
$string['invalidprovider'] = 'Proveedor incorrecto';
$string['manualinput'] = 'Entrada manual';
$string['maximumvalue'] = 'Valor máximo';
$string['maximumvalueerror'] = 'El valor debe ser menor de o igual a {$a}';
$string['minimumvalue'] = 'Valor mínimo';
$string['minimumvalueconfigerror'] = 'El valor mínimo debe ser menor que el máximo';
$string['minimumvalueerror'] = 'El valor debe ser mayor de o igual a {$a}';
$string['missingrequired'] = 'Falta ID de instancia o ID de campo';
$string['nofactivities'] = 'Número de actividades en el curso';
$string['pluginname'] = 'Número';
$string['privacy:metadata'] = 'El plugin de campo personalizado de número no almacena ningún dato personal';
$string['specificsettings'] = 'Configuraciones de campo de número';
