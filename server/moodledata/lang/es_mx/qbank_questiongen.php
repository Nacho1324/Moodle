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
 * Strings for component 'qbank_questiongen', language 'es_mx', version '5.1'.
 *
 * @package     qbank_questiongen
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitylist'] = 'Lista de actividades';
$string['activitylist_help'] = 'Seleccione las actividades que se usarán para generar preguntas. Puede seleccionar varias actividades. <strong>Tenga en cuenta que enviar mucho contenido puede generar costos elevados. También tenga en cuenta que no todos los tipos de actividades son compatibles.</strong><br/>
Actualmente se admiten:
<ul>
<li>Área de texto y multimedia</li>
<li>Página</li>
<li>Archivo (archivos de texto, imágenes y PDF)</li>
<li>Carpeta (todos los archivos de carpeta con archivos de texto, imágenes o PDF, incluidos los subdirectorios)</li>
<li>Lección</li>
<li>Libro</li>
</ul>';
$string['addidentifier'] = 'Agregue un prefijo preconfigurado ("{$a}") al nombre de la pregunta';
$string['addpreset'] = 'Añadir reconfiguración';
$string['aiidentifiersetting'] = 'Prefijo del nombre de la pregunta';
$string['aiidentifiersettingdesc'] = 'Especifique el prefijo que se añadirá al nombre de la pregunta al importarla al banco de preguntas. Déjelo en blanco para desactivar la adición de prefijos. El prefijo se colocará directamente delante del nombre de la pregunta. Si desea un delimitador adicional (guión, dos puntos, espacios, etc.), asegúrese de añadirlo al prefijo.';
$string['aiidentifiertagsetting'] = 'Marca de pregunta';
$string['aiidentifiertagsettingdesc'] = 'Especifique el nombre de la etiqueta que debe añadirse a la pregunta al importarla al banco de preguntas. Déjelo en blanco para desactivar la adición de etiquetas.';
$string['backtocourse'] = 'Regresar al curso';
$string['category'] = 'Categoría de pregunta';
$string['category_help'] = 'Si la selección de categoría está vacía, abrir el banco de preguntas para este curso una vez.';
$string['cleanuptask'] = 'Tarea de limpieza para qbank_questiongen';
$string['configurepreset'] = 'Configurar preconfiguración';
$string['createdquestionssuccess'] = 'Preguntas creadas exitosamente';
$string['createdquestionsuccess'] = 'Pregunta creada exitosamente';
$string['cronoverdue'] = 'La tarea cron parece no ejecutarse.
La generación de preguntas depende de las tareas ad hoc creadas por la tarea cron. Por favor, revise la configuración de su cron.
Consulte <a href="https://docs.moodle.org/en/Cron#Setting_up_cron_on_your_system">
https://docs.moodle.org/en/Cron#Setting_up_cron_on_your_system
</a> para obtener más información.';
$string['errorcoursecontentsempty'] = 'El contenido de las actividades seleccionadas está vacío. No se pueden generar preguntas.';
$string['errorcreatingquestions'] = 'Se produjo un error al crear las preguntas: {$a->failed} de {$a->total} fallaron.';
$string['errorcreatingquestionscritical'] = 'Se produjo un error al crear las preguntas. Vuelva a intentar generarlas.';
$string['errorformfieldempty'] = 'El campo no debe estar vacío';
$string['errorimagetotextnotavailable'] = 'La conversión de imágenes a texto con IA no está disponible. No se pueden usar archivos PDF ni imágenes como contenido.';
$string['errornoactivitiesselected'] = 'Si desea utilizar contenido del curso para generar preguntas debe seleccionar al menos una actividad';
$string['errornogenerateentriesfound'] = 'No se encontraron entradas para generar preguntas.';
$string['errornotcreated'] = 'Error: no se crearon las preguntas';
$string['errorpdfnotsupported'] = 'Lamentablemente, el PDF que intentaba usar parece no ser compatible: {$a}';
$string['errorquestiongenunavailable'] = 'La generación de preguntas de IA no está disponible.';
$string['errorstoryempty'] = 'Debe proporcionar contenido para poder generar preguntas.';
$string['errortopicempty'] = 'Debes proporcionar un tema para poder generar preguntas.';
$string['example'] = 'Ejemplo';
$string['generate'] = 'Generar preguntas';
$string['generatemore'] = 'Generar más preguntas';
$string['generating'] = 'Generando sus preguntas... (Puede salir de esta página con seguridad y consultar más tarde el banco de preguntas)';
$string['generationfailed'] = 'La generación de preguntas falló después de {$a} intentos';
$string['gotoquestionbank'] = 'Ir al banco de preguntas';
$string['instructions'] = 'Instrucciones';
$string['instructions_help'] = 'Las instrucciones le dicen a la IA qué hacer.';
$string['linktomanagepresetspage'] = 'Enlace a la página de gestión de ajustes preestablecidos';
$string['managepresets'] = 'Gestionar preconfiguraciones globales';
$string['managepresetswarning'] = 'Este enlace le lleva a la página de gestión global de preajustes. Los cambios realizados en esta página afectarán a toda la plataforma.';
$string['mode'] = 'Modo';
$string['mode_help'] = 'Seleccione el modo. Puede elegir entre tres modos:
<ul>
<li><strong>Tema:</strong> Especifique el tema sobre el que se generarán las preguntas. El LLM deberá usar sus datos de entrenamiento para generar las preguntas.</li>
<li><strong>Proporcionar contenido:</strong> Proporcione el contenido a partir del cual se crearán las preguntas. El LLM deberá usar solo los datos proporcionados. Asegúrese de proporcionar suficientes datos.</li>
<li><strong>Contenido del curso:</strong> El contenido del curso actual se utiliza para crear las preguntas. Podrá seleccionar el contenido del curso que se enviará al LLM. El LLM deberá usar solo los datos proporcionados. Asegúrese de proporcionar suficientes datos.</li>
</ul>';
$string['modecoursecontents'] = 'Contenidos del curso';
$string['modestory'] = 'Proporcionar contenido';
$string['modetopic'] = 'Tema';
$string['name'] = 'Nombre de la preconfiguración';
$string['numofquestions'] = 'Número de preguntas a generar';
$string['numoftries'] = '<b>{$a}</b> intentos';
$string['numoftriesdesc'] = 'Número de reintentos que se deben realizar si falla la generación e importación de una pregunta';
$string['numoftriesset'] = 'Número de reintentos';
$string['pluginname'] = 'Generador de preguntas con IA';
$string['pluginname_desc'] = 'Esta característica le permite generar automáticamente preguntas a partir del texto y el contenido del curso utilizando un modelo de lenguaje amplio.';
$string['pluginname_help'] = 'Puede usar este plugin desde el menú de administración del curso o desde el banco de preguntas.';
$string['pluginname_userfaced'] = 'Generación de preguntas basada en IA';
$string['preset'] = 'Preconfiguración';
$string['presetdeleteconfirm'] = '¿Realmente quieres eliminar este ajuste preestablecido?';
$string['presetdeleted'] = 'Preconfiguración eliminada';
$string['presetformat'] = 'Formato de preconfiguración';
$string['presetformatdesc'] = 'Seleccione el formato del ejemplo que el LLM devolverá';
$string['presetinstructions'] = 'Instrucciones de preconfiguración';
$string['presetname'] = 'Nombre de Preconfiguración';
$string['presets'] = 'Preconfiguraciones';
$string['presetsaved'] = 'Preconfiguración ha sido guardada';
$string['privacy:metadata'] = 'El generador de texto a preguntas con inteligencia artificial no almacena ningún dato personal.';
$string['provider'] = 'Proveedor del LLM';
$string['providerdesc'] = 'Seleccione el backend de IA que desea utilizar';
$string['purposeplacedescription_itt'] = 'Extracción de información de texto de archivos de imagen y PDF';
$string['purposeplacedescription_questiongeneration'] = 'Funcionalidad básica de generación de preguntas';
$string['questiongen:manage'] = 'Administrar preguntas predefinidas';
$string['questiongeneratingfinished'] = 'Se han procesado todas las generaciones de preguntas {$a}.';
$string['questiongeneratingstatus'] = 'Pregunta {$a->current} de {$a->total} procesada.';
$string['sendexistingquestionsascontext'] = 'Enviar preguntas existentes como contexto';
$string['sendexistingquestionsascontext_help'] = 'Habilitar esta opción para que la herramienta envíe todos los títulos y textos de las preguntas de la categoría actual al sistema de IA externo para permitir que el sistema de IA genere preguntas diferentes a las ya existentes.';
$string['story'] = 'Contenido';
$string['story_help'] = 'Proporcionar el contenido a partir del cual el LLM debe generar preguntas. Si se utiliza esto, se le indica al LLM que no utilice sus propios datos de entrenamiento, sino lo que usted inserte aquí. También puede copiar y pegar artículos completos, por ejemplo, de Wikipedia. Asegúrese de proporcionar suficiente contenido para que el LLM genere preguntas útiles.';
$string['tasksuccess'] = 'La tarea de generación de preguntas se creó correctamente';
$string['topic'] = 'Tema';
$string['topic_help'] = 'El tema de tus preguntas. Describe el tema sobre el que quiere que el LLM genere preguntas.';
$string['waitingforadhoctaskstart'] = 'Esperando que se inicie la tarea en segundo plano';
