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
 * Strings for component 'aiprovider_bedrock', language 'es_mx', version '5.1'.
 *
 * @package     aiprovider_bedrock
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accesskeyid'] = 'ID de clave de acceso de AWS';
$string['accesskeyid_desc'] = 'El ID de clave de acceso de AWS utilizado para autenticarse con Amazon Bedrock.';
$string['action:generate_image:model'] = 'Modelo de IA';
$string['action:generate_image:model_desc'] = 'El modelo utilizado para generar imágenes a partir de las indicaciones del usuario.';
$string['action:generate_text:model'] = 'Modelo de IA';
$string['action:generate_text:model_desc'] = 'El modelo utilizado para generar la respuesta de texto. Los modelos de inferencia interregional requieren "us." o "eu." al principio.';
$string['action:generate_text:systeminstruction'] = 'Instrucción del sistema';
$string['action:generate_text:systeminstruction_desc'] = 'Esta instrucción se envía al modelo de IA junto con la solicitud del usuario. No se recomienda editarla a menos que sea absolutamente necesario.';
$string['action:summarise_text:model'] = 'Modelo de IA';
$string['action:summarise_text:model_desc'] = 'El modelo utilizado para resumir el texto proporcionado.';
$string['action:summarise_text:systeminstruction'] = 'Instrucción del sistema';
$string['action:summarise_text:systeminstruction_desc'] = 'Esta instrucción se envía al modelo de IA junto con la solicitud del usuario. No se recomienda editarla a menos que sea absolutamente necesario.';
$string['enableglobalratelimit'] = 'Establecer un límite de velocidad para todo el sitio';
$string['enableglobalratelimit_desc'] = 'Limite la cantidad de solicitudes que el proveedor de API de Amazon Bedrock puede recibir en todo el sitio cada hora.';
$string['enableuserratelimit'] = 'Establecer límite de velocidad de usuario';
$string['enableuserratelimit_desc'] = 'Limite la cantidad de solicitudes que cada usuario puede realizar al proveedor de API de Amazon Bedrock cada hora.';
$string['error:failedprocessimage'] = 'No se pudo procesar la imagen: {$a}';
$string['error:globalratelimitexceeded'] = 'Se excedió el límite de velocidad global';
$string['error:noimagedata'] = 'No se encontraron datos de imagen en la respuesta';
$string['error:unknownerror'] = 'Error desconocido';
$string['error:userratelimitexceeded'] = 'Se excedió el límite de velocidad de usuario';
$string['globalratelimit'] = 'Número máximo de solicitudes en todo el sitio';
$string['globalratelimit_desc'] = 'La cantidad de solicitudes de todo el sitio permitidas por hora.';
$string['pluginname'] = 'Proveedor de API de Amazon Bedrock';
$string['privacy:metadata'] = 'El plugin del proveedor de API de Amazon Bedrock no almacena ningún dato personal.';
$string['privacy:metadata:aiprovider_bedrock:externalpurpose'] = 'Esta información se envía a la API de Amazon Bedrock para generar una respuesta. La configuración de su cuenta de AWS puede cambiar la forma en que Amazon almacena y conserva estos datos. Este plugin no envía datos de usuario explícitamente a Amazon ni los almacena en Moodle LMS.';
$string['privacy:metadata:aiprovider_bedrock:model'] = 'El modelo utilizado para generar la respuesta.';
$string['privacy:metadata:aiprovider_bedrock:numberimages'] = 'Al generar imágenes, la cantidad de imágenes utilizadas en la respuesta.';
$string['privacy:metadata:aiprovider_bedrock:prompttext'] = 'El texto ingresado por el usuario se utiliza para generar la respuesta.';
$string['privacy:metadata:aiprovider_bedrock:responseformat'] = 'Al generar imágenes el formato de la respuesta.';
$string['region'] = 'Región AWS';
$string['region_desc'] = 'La región de AWS donde está disponible el servicio Amazon Bedrock (por ejemplo, eu-west-1, us-east-1, us-west-2).';
$string['secretaccesskey'] = 'Clave de acceso secreta de AWS';
$string['secretaccesskey_desc'] = 'La clave de acceso secreta de AWS utilizada para autenticarse con Amazon Bedrock.';
$string['userratelimit'] = 'Número máximo de solicitudes por usuario';
$string['userratelimit_desc'] = 'El número de solicitudes permitidas por hora, por usuario.';
