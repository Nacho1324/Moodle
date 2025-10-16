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
 * Strings for component 'qbank_bulktags', language 'es_mx', version '5.1'.
 *
 * @package     qbank_bulktags
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['backends'] = 'Sistemas del back end de IA';
$string['backends_text'] = '<ul>
<li>Sistema de IA principal</li>
<li>El sistema de IA local proviene de <a href="https://github.com/bycs-lp/moodle-local_ai_manager">https://github.com/bycs-lp/moodle-local_ai_manager</a></li>
<li>El sistema de herramientas de IA proviene de <a href="https://github.com/marcusgreen/moodle-tool_aiconnect">https://github.com/marcusgreen/moodle-tool_aiconnect</a></li>
</ul>';
$string['coreaisubsystem'] = 'Subsistema de IA principal';
$string['count'] = 'Número';
$string['enable_ai_suggestions'] = 'Habilitar sugerencias de IA';
$string['enable_ai_suggestions_description'] = 'Aparecerá un botón adicional en el formato de marcado (etiquetado). Al hacer clic, recorrerá el texto de las preguntas seleccionadas y solicitará etiquetas sugeridas del LLM externo.';
$string['error:no_tags_selected'] = 'Sin marcas seleccionadas';
$string['getaisuggestions_button'] = 'Obtener sugerencia de IA';
$string['localaimanager'] = 'Administrador local de IA';
$string['pluginname'] = 'Marcar preguntas masivamente';
$string['privacy:metadata'] = 'El nuevo plugin del banco de preguntas para ver el texto de pregunta no almacena ningún dato personal.';
$string['prompt'] = 'Solicitud (Prompt)';
$string['prompt_description'] = 'Solicitud (prompt) enviado al LLM externo para pedirle marcas para el contenido del texto de la pregunta';
$string['replacetags'] = 'Reemplazar marcas';
$string['replacetags_help'] = 'Eliminar marcas existentes que serán sugeridas';
$string['suggestioncounthelp'] = 'El número de marcas que serán sugeridas';
$string['suggestioncounthelp_help'] = 'Recorrer el texto de la pregunta de las preguntas seleccionadas. Hacer una solicitud al LLM para solicitar una marca sugerida';
$string['suggestioncountrequired'] = 'El número de sugerencias es necesario';
$string['tagbulkaction'] = 'Editar marcas masivamente';
$string['toolaimanager'] = 'Herramienta para administrar IA';
