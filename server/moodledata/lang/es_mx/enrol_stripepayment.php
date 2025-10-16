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
 * Strings for component 'enrol_stripepayment', language 'es_mx', version '5.1'.
 *
 * @package     enrol_stripepayment
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['assignrole'] = 'Asignar rol';
$string['canntenrol'] = 'La inscripción está deshabilitada o inactiva';
$string['cost'] = 'Costo de inscripción';
$string['costerror'] = 'El costo de inscripción no es numérico';
$string['couponcode'] = 'Código del Cupón';
$string['currency'] = 'Divisa';
$string['defaultrole'] = 'Asignación de rol por defecto';
$string['enrol'] = 'Inscribir';
$string['enrolenddate'] = 'Fecha de terminación';
$string['enrolenddate_help'] = 'Si se habilita, los usuarios permanecerán inscritos solamente hasta esta fecha.';
$string['enrolenddaterror'] = 'La fecha de fin de inscripción no puede ser anterior a la fecha de inicio';
$string['enrolmentnew'] = 'Nueva Inscripción';
$string['enrolperiod'] = 'Duración de la inscripción';
$string['enrolperiod_help'] = 'Duración de tiempo que es válida la inscripción, comenzando con el momento en que el usuario es inscrito. Si se deshabilita, la duración de lainscripción será ilimitada.';
$string['enrolstartdate'] = 'Fecha de inicio';
$string['enrolstartdate_help'] = 'Si se habilita, los usuarios pueden ser inscritos únicamente después de esta fecha.';
$string['expiredaction'] = 'Acción al caducar la inscripción';
$string['mailadmins'] = 'Notificar administradores';
$string['mailstudents'] = 'Notificar estudiantes';
$string['mailteachers'] = 'Notificar profesores';
$string['maxenrolled'] = 'Máximos usuarios inscritos';
$string['maxenrolled_help'] = 'Especifica el número máximo de usuarios que stripepayment puede inscribir. 0 significa sin límite.';
$string['maxenrolledreached'] = 'Ya se alcanzó el número máximo de usuarios permitidos para inscribirse con stripepayment.';
$string['messageprovider:stripepayment_enrolment'] = 'Proveedor del Mensaje';
$string['pluginname'] = 'Pago con Stripe';
$string['publishablekey'] = 'Clave Publicable Stripe';
$string['secretkey'] = 'Clave Secreta Stripe';
$string['status'] = 'Permitir inscripciones con Stripe';
$string['status_desc'] = 'Permitirles a los usuarios el inscribirse a un curso por defecto.';
$string['stripe:config'] = 'Configurar instancias de inscripción con Stripe';
$string['stripe:manage'] = 'Gestionar usuarios inscritos';
$string['stripe:unenrol'] = 'Des-inscribir (dar de baja) usuarios del curso';
$string['stripe:unenrolself'] = 'Des-inscribirse (darse de baja) Usted mismo del curso';
$string['stripepayment:config'] = 'Configurar stripepayment';
$string['stripepayment:manage'] = 'Gestionar stripepayment';
$string['stripepayment:unenrol'] = 'Des-inscribir (dar de baja) stripepayment';
$string['stripepayment:unenrolself'] = 'Des-inscrirse (darse de baja) a sí mismo en stripepayment';
$string['unenrolselfconfirm'] = '¿Realmente quiere des-inscibirse (darse de baja) Usted mismo del curso "{$a}"?';
