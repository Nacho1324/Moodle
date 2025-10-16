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
 * Strings for component 'filter_opencast', language 'es_mx', version '5.1'.
 *
 * @package     filter_opencast
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['filtername'] = 'Opencast';
$string['ltilaunch_failed'] = '¡Error al realizar la autenticación LTI! Inténtelo nuevamente.';
$string['pluginname'] = 'Filtro Opencast';
$string['privacy:metadata'] = 'El plugin del Filtro Opencast no almacena ningún dato personal.';
$string['setting_configurl_desc'] = 'URL del archivo config.json que utiliza Paella Player. Puede ser una URL absoluta o una URL relativa a wwwroot.';
$string['setting_episodeurl'] = 'Plantillas de URL para filtrado';
$string['setting_episodeurl_desc'] = 'Las URL que coincidan con esta plantilla se reemplazan con el reproductor de Opencast. Debe utilizar el marcador de posición [EPISODEID] para indicar dónde se encuentra el ID del episodio en la URL, por ejemplo, http://stable.opencast.de/play/[EPISODEID]. Si desea filtrar por varias URL, ingrese cada URL en una nueva línea.';
$string['setting_uselti'] = 'Enable LTI authentication';
$string['setting_uselti_desc'] = 'Cuando está habilitado, los videos de Opencast se entregan a través de la autenticación LTI utilizando el <strong>reproductor de video predeterminado de Opencast</strong>. Esto se usa normalmente junto con Archivos estáticos seguros en Opencast para una mayor seguridad.';
$string['setting_uselti_nolti_desc'] = 'Para habilitar la autenticación LTI para Opencast, debe configurar las credenciales requeridas (clave de consumidor y secreto de consumidor) para esta instancia. Hágalo a través de este enlace: {$a}';
$string['setting_uselti_ocinstance_name'] = 'Opencast API {$a} Instance';
