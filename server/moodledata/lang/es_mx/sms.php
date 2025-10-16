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
 * Strings for component 'sms', language 'es_mx', version '5.1'.
 *
 * @package     sms
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Acciones';
$string['countrycode'] = 'Código predeterminado del país';
$string['countrycode_help'] = 'Establezca el código añadido al número de teléfono en el caso de que los usuarios no ingresen su propio código de país. Ingrese el número sin el símbolo \'+\' precedente.';
$string['createnewgateway'] = 'Creando una nueva puerta de enlace SMS';
$string['delete_sms_gateway'] = 'Eliminar puerta de enlace SMS';
$string['delete_sms_gateway_confirmation'] = 'Esto eliminará la puerta de enlace SMS {$a->gateway}.';
$string['edit_sms_gateway'] = 'Editar la puerta de enlace SMS {$a->gateway}.';
$string['gateway'] = 'Puerta de enlace';
$string['gateway_name'] = 'Nombre de Puerta de enlace';
$string['manage_sms_gateways'] = 'Gestionar Puertas de enlace SMS';
$string['phonenumbernotvalid'] = 'Formato de número de teléfono no reconocido: {$a->message}';
$string['privacy:metadata:sms_messages'] = 'Almacena mensajes enviados vía SMS';
$string['privacy:metadata:sms_messages:content'] = 'El texto del mensaje';
$string['privacy:metadata:sms_messages:id'] = 'La ID del mensaje';
$string['privacy:metadata:sms_messages:recipient'] = 'El número de teléfono al que fue enviado el mensaje';
$string['privacy:metadata:sms_messages:recipientuserid'] = 'El usuario al que se envió el mensaje, si se conoce';
$string['privacy:metadata:sms_messages:status'] = 'El estado del mensaje';
$string['privacy:metadata:sms_messages:timecreated'] = 'La hora de cuando fue creado el mensaje';
$string['privacy:sms:sensitive_not_shown'] = 'El contenido de este mensaje no se almacenó porque fue marcado como contenido confidencial.';
$string['select_sms_gateways'] = 'Proveedor de puerta de enlace SMS';
$string['sms'] = 'SMS';
$string['sms_gateway_delete_failed'] = 'No se puede eliminar la puerta de enlace de SMS {$a->gateway}. La puerta de enlace está en uso o hay un problema con la base de datos. Verifique si la puerta de enlace está activa o comuníquese con el administrador de la base de datos para obtener ayuda.';
$string['sms_gateway_deleted'] = 'Puerta de enlace SMS {$a->gateway} eliminada';
$string['sms_gateway_disable_failed'] = 'No se puede desactivar la puerta de enlace de SMS. La puerta de enlace está en uso o hay un problema con la base de datos. Verifique si la puerta de enlace está activa o comuníquese con el administrador de la base de datos para obtener ayuda.';
$string['sms_gateways'] = 'puertas de enlace SMS';
$string['sms_gateways_info'] = 'Crear y gestionar puertas de enlace SMS para enviar mensajes SMS desde su sitio.';
$string['status:gateway_failed'] = 'La puerta de enlace no ha podido enviar el mensaje';
$string['status:gateway_not_available'] = 'La puerta de enlace no está disponible para enviar el mensaje.';
$string['status:gateway_queued'] = 'El mensaje está en cola para ser enviado por la puerta de enlace.';
$string['status:gateway_rejected'] = 'La puerta de enlace ha rechazado el mensaje.';
$string['status:gateway_sent'] = 'El mensaje ha sido enviado por la puerta de enlace.';
$string['status:message_over_size'] = 'El mensaje es demasiado grande para ser enviado por la puerta de enlace.';
$string['status:unknown'] = 'No se puede determinar el estado del mensaje';
