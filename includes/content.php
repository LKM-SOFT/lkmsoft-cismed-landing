<?php
/**
 * Product content shared across pages (home, features, specialties).
 * Only features confirmed in the CIS codebase are listed here
 */

/** Shown wherever the consultation sheets are listed */
const CONSULTATION_SHEETS_NOTE = 'Estamos incorporando más hojas de consulta especializadas para otras especialidades';

const MODULES = [
    [
        'anchor'  => 'scheduling',
        'icon'    => 'calendar-days',
        'title'   => 'Agenda médica',
        'summary' => 'Horarios por especialidad, cupos extra y calendario con sincronización con Google Calendar',
        'heading' => 'Una agenda que se adapta a tu forma de trabajar',
        'intro'   => 'Organiza la agenda de uno o varios médicos con horarios por especialidad y la vista que cada usuario prefiera',
        'points'  => [
            'Horario por especialidad: fijo o distinto para cada día',
            'Duración de cita, límite de pacientes por día y cupos extra',
            'Registro de días no laborables',
            'Vista clásica o de calendario por día y por semana',
            'Agenda con un clic en un espacio libre del calendario',
            'Confirma, edita, reprograma, cancela o cambia la cita a otro médico',
            'Agendas de varios médicos lado a lado para el administrador',
            'Dashboard con las citas del día en listado o en calendario',
            'Sincronización de tus citas con Google Calendar, a partir del plan Classic',
        ],
        'image'   => ['src' => 'images/mockups/agenda-week.svg', 'width' => 760, 'height' => 560, 'alt' => 'Vista semanal de la agenda de CISMed'],
    ],
    [
        'anchor'  => 'medired',
        'icon'    => 'map-pin',
        'title'   => 'MediRed',
        'summary' => 'Tus pacientes te encuentran y agendan en línea en el directorio médico de LKM Soft',
        'heading' => 'Tus pacientes te encuentran en MediRed',
        'intro'   => 'Todos los planes de CISMed incluyen MediRed, el directorio médico online: los pacientes ven tu perfil y tus horarios libres, y agendan en línea. La cita llega directo a tu agenda',
        'points'  => [
            'Perfil público con tus especialidades, consultorios y precios, solo con los datos que eliges publicar',
            'Citas en línea que llegan directo a tu agenda de CISMed',
            'Opiniones de pacientes verificados, solo de citas atendidas',
            'Calificación de Google de tu consultorio, si vinculas su ficha',
            'Posición patrocinada opcional en las búsquedas de tu especialidad en tu estado',
            'Se activa desde CISMed, en la página «MediRed» del menú de tu cuenta',
        ],
        'tags'    => ['Perfil público', 'Citas en línea', 'Pacientes verificados'],
        // Presented on the home page in its own section, not in the modules grid
        'home'    => false,
    ],
    [
        'anchor'  => 'notifications',
        'icon'    => 'bell-ring',
        'title'   => 'Notificaciones',
        'summary' => 'Notificaciones de cita por correo electrónico y WhatsApp, recordatorios y avisos internos',
        'heading' => 'Recordatorios que llegan solos',
        'intro'   => 'Mantén informados a tus pacientes y a tu equipo sin tener que llamar ni escribir uno por uno',
        'points'  => [
            'Notificaciones de cita por correo electrónico, en todos los planes',
            'Envío por WhatsApp',
            'Recordatorios antes de la cita',
            'Tus pacientes pueden reagendar su cita desde el enlace de la notificación',
            'Notificaciones internas para el equipo del consultorio',
            'WhatsApp, recordatorios y reagendado por el paciente, a partir del plan Classic',
        ],
        'tags'    => ['Correo electrónico', 'WhatsApp', 'Avisos internos'],
    ],
    [
        'anchor'  => 'patients',
        'icon'    => 'users',
        'title'   => 'Pacientes',
        'summary' => 'Registro con sugerencias, autocompletado y validación de CURP',
        'heading' => 'Registros de pacientes rápidos y confiables',
        'intro'   => 'Da de alta a tus pacientes en menos pasos y con datos verificados desde el inicio',
        'points'  => [
            'Registro de pacientes con sugerencias y autocompletado',
            'Validación de CURP mediante un servicio externo',
            'Permisos para controlar quién consulta la información',
        ],
        'tags'    => ['Autocompletado', 'CURP validada', 'Permisos'],
    ],
    [
        'anchor'  => 'medical-records',
        'icon'    => 'clipboard-list',
        'title'   => 'Historia clínica',
        'summary' => 'Hoja frontal, antecedentes completos, desarrollo motor y cartilla de vacunación',
        'heading' => 'Toda la historia clínica en un solo expediente',
        'intro'   => 'Consulta y actualiza la información del paciente de forma ordenada, sin papeles ni archivos sueltos',
        'points'  => [
            'Hoja frontal del paciente',
            'Antecedentes heredofamiliares, patológicos, no patológicos, familiares y sociales',
            'Antecedentes ginecológicos y gineco-obstétricos',
            'Desarrollo motor',
            'Contactos del paciente',
            'Cartilla de vacunación basada en las cartillas oficiales vigentes',
        ],
        'tags'    => ['Hoja frontal', 'Antecedentes', 'Cartilla de vacunación'],
    ],
    [
        'anchor'  => 'consultations',
        'icon'    => 'stethoscope',
        'title'   => 'Consultas',
        'summary' => 'Consulta general y hojas de consulta especializadas, historial, estadísticas y gráficas de crecimiento',
        'heading' => 'Consultas con el formato de tu especialidad',
        'intro'   => 'Registra cada consulta con la hoja que tu especialidad necesita y revisa la evolución del paciente. ' . CONSULTATION_SHEETS_NOTE,
        'points'  => [
            'Hoja de consulta de medicina general',
            'Hoja de consulta de ginecología, con control prenatal y diagnóstico de climaterio',
            'Hoja de consulta de pediatría',
            'Hoja de consulta de estomatología, con odontograma',
            'Hoja de consulta de oftalmología, con examen optométrico, segmento anterior, fondo de ojo y graduación de lentes',
            'Hoja de consulta de nutrición, con antropometría, recordatorio de 24 horas y plan de alimentación por equivalentes',
            'Hoja de consulta de cardiología, con riesgo cardiovascular, electrocardiograma, ecocardiograma y evolución del paciente',
            'Historial de consultas del paciente',
            'Estadísticas de consultas',
            'Gráficas de crecimiento',
        ],
        'tags'    => ['Hojas especializadas', 'Odontograma', 'Gráficas de crecimiento'],
    ],
    [
        'anchor'  => 'prescriptions',
        'icon'    => 'pill',
        'title'   => 'Recetas',
        'summary' => 'Formatos de receta configurables por cada médico',
        'heading' => 'Recetas con tu propio formato',
        'intro'   => 'Cada médico configura el formato de receta que usa en su práctica',
        'points'  => [
            'Formatos de receta configurables por médico',
        ],
        'tags'    => ['Formato por médico'],
    ],
    [
        'anchor'  => 'inventory',
        'icon'    => 'boxes',
        'title'   => 'Inventario',
        'summary' => 'Control de medicamentos e insumos, existencias y caducidades',
        'heading' => 'Medicamentos e insumos bajo control',
        'intro'   => 'Lleva el control de los medicamentos e insumos de tu consultorio, de sus existencias y de sus fechas de caducidad',
        'points'  => [
            'Control de medicamentos e insumos del consultorio',
            'Control de existencias',
            'Control de caducidades',
            'Disponible a partir del plan Classic',
        ],
        'tags'    => ['Medicamentos', 'Insumos', 'Existencias', 'Caducidades'],
        // Kept off the home grid, which shows the modules four per row
        'home'    => false,
    ],
    [
        'anchor'  => 'billing',
        'icon'    => 'receipt',
        'title'   => 'Facturación CFDI',
        'summary' => 'Catálogos del SAT, conceptos con impuestos, timbrado y descarga de facturas',
        'heading' => 'Factura tus consultas sin otro sistema',
        'intro'   => 'La facturación electrónica CFDI está integrada a CISMed, así que no necesitas contratar ni aprender otra herramienta',
        'points'  => [
            'Registro de emisores y receptores',
            'Catálogos del SAT',
            'Conceptos con impuestos',
            'Timbrado de facturas',
            'Descarga de facturas',
            'Facturación de consultas',
            'Disponible a partir del plan Master',
        ],
        'tags'    => ['CFDI', 'Catálogos del SAT', 'Timbrado'],
    ],
    [
        'anchor'  => 'security',
        'icon'    => 'shield-check',
        'title'   => 'Seguridad',
        'summary' => 'Roles y permisos por pantalla, OTP, registro de dispositivos y bitácora de auditoría',
        'heading' => 'La información de tus pacientes, protegida',
        'intro'   => 'Controla quién entra, desde dónde y a qué información tiene acceso',
        'points'  => [
            'Roles y niveles de acceso por pantalla',
            'Verificación con OTP y PIN',
            'Registro de dispositivos',
            'Control de intentos de acceso',
            'Cifrado de datos personales sensibles conforme a la LFPDPPP',
            'Bitácora de auditoría',
        ],
        'tags'    => ['OTP y PIN', 'Datos cifrados', 'Bitácora'],
    ],
];

const SPECIALTIES = [
    [
        'slug'    => 'general-medicine',
        'icon'    => 'stethoscope',
        'title'   => 'Medicina general',
        'summary' => 'Hoja de consulta general con historial y estadísticas',
        'intro'   => 'Atiende a tus pacientes con su historia clínica completa a la mano',
        'points'  => [
            'Hoja de consulta de medicina general',
            'Historia clínica con hoja frontal y antecedentes',
            'Historial de consultas',
            'Estadísticas de consultas',
        ],
    ],
    [
        'slug'    => 'gynecology',
        'icon'    => 'venus',
        'title'   => 'Ginecología',
        'summary' => 'Control prenatal, diagnóstico de climaterio y antecedentes gineco-obstétricos',
        'intro'   => 'Registra la información ginecológica y obstétrica de tus pacientes en su expediente',
        'points'  => [
            'Hoja de consulta de ginecología',
            'Control prenatal',
            'Diagnóstico de climaterio',
            'Antecedentes ginecológicos y gineco-obstétricos',
            'Historial de consultas',
        ],
    ],
    [
        'slug'    => 'pediatrics',
        'icon'    => 'baby',
        'title'   => 'Pediatría',
        'summary' => 'Desarrollo motor, cartilla de vacunación y gráficas de crecimiento',
        'intro'   => 'Da seguimiento al crecimiento y desarrollo de cada niño desde su expediente',
        'points'  => [
            'Hoja de consulta de pediatría',
            'Desarrollo motor',
            'Cartilla de vacunación basada en las cartillas oficiales vigentes',
            'Gráficas de crecimiento',
        ],
    ],
    [
        'slug'    => 'stomatology',
        'icon'    => 'smile',
        'title'   => 'Estomatología',
        'summary' => 'Hoja de consulta estomatológica con odontograma',
        'intro'   => 'Lleva tus consultas estomatológicas en el mismo expediente que el resto de la información del paciente',
        'points'  => [
            'Hoja de consulta de estomatología',
            'Odontograma',
            'Historia clínica y antecedentes del paciente',
            'Historial de consultas',
        ],
    ],
    [
        'slug'    => 'ophthalmology',
        'icon'    => 'eye',
        'title'   => 'Oftalmología',
        'summary' => 'Examen optométrico, segmento anterior, fondo de ojo y graduación de lentes',
        'intro'   => 'Registra la exploración oftalmológica completa sin tener que escribirla en texto libre',
        'points'  => [
            'Hoja de consulta de oftalmología',
            'Agudeza visual de lejos y de cerca, con cartillas para niños',
            'Exploración de segmento anterior y fondo de ojo, con plantilla de hallazgos normales',
            'Refracción, queratometrías y presión intraocular',
            'Diagnósticos por ojo con catálogo CIE-10',
        ],
    ],
    [
        'slug'    => 'nutrition',
        'icon'    => 'apple',
        'title'   => 'Nutrición',
        'summary' => 'Antropometría, recordatorio de 24 horas y plan de alimentación por equivalentes',
        'intro'   => 'Registra las mediciones y la alimentación de tus pacientes y da seguimiento a su evolución desde el expediente',
        'points'  => [
            'Hoja de consulta de nutrición',
            'Antropometría',
            'Recordatorio de 24 horas',
            'Plan de alimentación por equivalentes',
            'Evolución del paciente',
        ],
    ],
    [
        'slug'    => 'cardiology',
        'icon'    => 'heart-pulse',
        'title'   => 'Cardiología',
        'summary' => 'Riesgo cardiovascular, electrocardiograma, ecocardiograma y evolución del paciente',
        'intro'   => 'Registra los antecedentes, la exploración y los estudios cardiovasculares de tu paciente, y calcula su riesgo cardiovascular con la Guía de Práctica Clínica IMSS-233-09',
        'points'  => [
            'Hoja de consulta de cardiología, para Cardiología y Cardiología Intervencionista',
            'Antecedentes y factores de riesgo cardiovascular, que se retoman en la siguiente consulta',
            'Exploración cardiovascular, electrocardiograma y ecocardiograma',
            'Riesgo cardiovascular con la tabla Globorisk, con la meta de colesterol LDL de su categoría',
            'Intervalo de vigilancia según el diámetro de la aorta abdominal',
            'Laboratorio compartido con la hoja de nutrición',
            'Evolución de presión arterial, peso, IMC, colesterol LDL y fracción de expulsión',
        ],
    ],
];

/**
 * Consultation sheets being built. The blurred suffix plus the loading placeholder in the card
 * signal "work in progress" without promising a date
 */
const UPCOMING_SPECIALTIES = [
    ['icon' => 'droplets',    'prefix' => 'Nefro',  'suffix' => 'logía', 'title' => 'Nefrología'],
    ['icon' => 'bone',        'prefix' => 'Ortop',  'suffix' => 'edia',  'title' => 'Ortopedia'],
];

/**
 * Features listed in every plan card, ordered so that each plan covers the first ones: the features
 * every plan has, then the ones from Classic up, then the ones from Master up
 */
const PLAN_FEATURES = [
    'Agenda médica',
    'Perfil y citas en línea en MediRed',
    'Consulta externa y hojas de consulta especializadas',
    'Receta electrónica',
    'Almacenamiento ilimitado en la nube',
    'Estadísticas y reportes',
    'Notificaciones de citas vía correo electrónico',
    'Notificaciones vía WhatsApp',
    'Recordatorios de citas',
    'Reagendar citas por el paciente',
    'Integración con Google Calendar',
    'Inventario',
    'Facturación electrónica',
];

/**
 * Licence plans. 'included' holds the number of features from PLAN_FEATURES that the plan covers;
 * the rest are shown as not included. The first plan is the entry plan, shown apart on the plans page
 */
const PLANS = [
    ['name' => 'Basic',    'price' => 300,  'doctors' => 1,  'assistants' => 'No incluye', 'included' => 7],
    ['name' => 'Classic',  'price' => 400,  'doctors' => 1,  'assistants' => '1',          'included' => 12],
    ['name' => 'Master',   'price' => 1000, 'doctors' => 2,  'assistants' => '2',          'included' => 13],
    ['name' => 'Premium',  'price' => 2100, 'doctors' => 3,  'assistants' => 'Ilimitado',  'included' => 13],
    ['name' => 'Gold',     'price' => 3500, 'doctors' => 5,  'assistants' => 'Ilimitado',  'included' => 13],
    ['name' => 'Platinum', 'price' => 4900, 'doctors' => 7,  'assistants' => 'Ilimitado',  'included' => 13],
    ['name' => 'Black',    'price' => 7000, 'doctors' => 10, 'assistants' => 'Ilimitado',  'included' => 13],
];

/** Billing cycles available for every plan */
const BILLING_CYCLES = ['Mensual', 'Trimestral', 'Semestral', 'Anual'];

const AUDIENCES = [
    ['icon' => 'user-round', 'title' => 'Médicos independientes',      'text' => 'Lleva tu agenda, expedientes, recetas y facturas desde un solo lugar'],
    ['icon' => 'building-2', 'title' => 'Clínicas con varios médicos', 'text' => 'Cuenta maestra para la clínica y agendas de varios médicos lado a lado'],
    ['icon' => 'users',      'title' => 'Enfermeras y asistentes',     'text' => 'Trabajan para uno o varios médicos con los permisos que cada uno necesita'],
    ['icon' => 'user-cog',   'title' => 'Administradores',             'text' => 'Controlan roles, niveles de acceso por pantalla y la bitácora de auditoría'],
];

/**
 * Frequently asked questions grouped by topic. Items marked 'featured' also appear on the home page
 */
const FAQ_GROUPS = [
    [
        'id'    => 'general',
        'icon'  => 'info',
        'title' => 'Información general',
        'items' => [
            ['q' => '¿Qué es CISMed?', 'a' => 'CISMed es un expediente clínico electrónico con gestión integral del consultorio: agenda médica, pacientes, historia clínica, consultas, recetas, facturación CFDI y seguridad de la información, en la nube y pensado para México'],
            ['q' => '¿Necesito instalar algo para usar CISMed?', 'a' => 'No. CISMed funciona en la nube, así que entras desde tu navegador sin instalar ni mantener servidores', 'featured' => true],
            ['q' => '¿Para quién es CISMed?', 'a' => 'Para médicos que ejercen de forma independiente, clínicas con varios médicos, enfermeras y asistentes que trabajan para uno o varios médicos, y administradores de la clínica'],
            ['q' => '¿Mi asistente o enfermera puede usar el sistema?', 'a' => 'Sí. Las enfermeras y asistentes pueden trabajar para uno o varios médicos, con los permisos que se les asignen', 'featured' => true],
            ['q' => '¿Quién desarrolla CISMed?', 'a' => 'CISMed es un producto de LKM Soft'],
        ],
    ],
    [
        'id'    => 'scheduling',
        'icon'  => 'calendar-days',
        'title' => 'Agenda y pacientes',
        'items' => [
            ['q' => '¿Puedo configurar mi horario de consulta?', 'a' => 'Sí. Defines tu horario por especialidad, fijo o distinto para cada día, con la duración de las citas, un límite de pacientes por día, cupos extra y tus días no laborables'],
            ['q' => '¿Cómo se ve la agenda?', 'a' => 'Cada usuario elige entre la vista clásica y la vista de calendario por día o por semana. En el calendario puedes agendar con un clic en un espacio libre, y tus citas se sincronizan con Google Calendar'],
            ['q' => '¿CISMed se integra con Google Calendar?', 'a' => 'Sí, a partir del plan Classic. Tus citas de CISMed se sincronizan con Google Calendar, así que las puedes consultar desde el calendario que ya usas en tu teléfono o computadora'],
            ['q' => '¿Se envían recordatorios de cita a los pacientes?', 'a' => 'Sí. CISMed envía recordatorios de cita por correo electrónico y WhatsApp, además de notificaciones internas para el equipo. Los recordatorios y el envío por WhatsApp están incluidos a partir del plan Classic; en el plan Basic, tus pacientes reciben por correo el aviso de su cita cuando se crea, sin recordatorios'],
            ['q' => '¿Funciona para clínicas con varios médicos?', 'a' => 'Sí. La clínica tiene una cuenta maestra, el administrador puede ver las agendas de varios médicos lado a lado y una cita se puede reprogramar con otro médico'],
            ['q' => '¿Cómo se registran los pacientes?', 'a' => 'El registro ofrece sugerencias y autocompletado, y la CURP del paciente se valida mediante un servicio externo'],
        ],
    ],
    [
        'id'    => 'records',
        'icon'  => 'clipboard-list',
        'title' => 'Expediente y consultas',
        'items' => [
            ['q' => '¿Qué incluye la historia clínica?', 'a' => 'Hoja frontal; antecedentes heredofamiliares, patológicos, no patológicos, familiares y sociales; antecedentes ginecológicos y gineco-obstétricos; desarrollo motor; contactos del paciente y cartilla de vacunación basada en las cartillas oficiales vigentes'],
            ['q' => '¿Qué especialidades tienen hoja de consulta?', 'a' => 'CISMed incluye la hoja de consulta general y hojas de consulta especializadas: ginecología, con control prenatal y diagnóstico de climaterio; pediatría; estomatología, con odontograma; oftalmología, con examen optométrico, segmento anterior, fondo de ojo y graduación de lentes; nutrición, con antropometría, recordatorio de 24 horas, plan de alimentación por equivalentes y evolución del paciente, y cardiología, con riesgo cardiovascular, electrocardiograma, ecocardiograma, aorta abdominal y evolución del paciente. También hay historial de consultas, estadísticas y gráficas de crecimiento. ' . CONSULTATION_SHEETS_NOTE],
            ['q' => '¿Puedo usar mi propio formato de receta?', 'a' => 'Sí. Cada médico configura el formato de receta que usa en su práctica'],
        ],
    ],
    [
        'id'    => 'billing',
        'icon'  => 'receipt',
        'title' => 'Facturación',
        'items' => [
            ['q' => '¿Puedo facturar mis consultas desde CISMed?', 'a' => 'Sí. La facturación electrónica CFDI está integrada: catálogos del SAT, conceptos con impuestos, timbrado y descarga de facturas, incluida la facturación de consultas', 'featured' => true],
            ['q' => '¿Necesito contratar otro sistema para facturar?', 'a' => 'No. Emisores, receptores, conceptos y timbrado se manejan desde el mismo CISMed'],
        ],
    ],
    [
        'id'    => 'security',
        'icon'  => 'shield-check',
        'title' => 'Seguridad y privacidad',
        'items' => [
            ['q' => '¿Cómo se protegen los datos de mis pacientes?', 'a' => 'Los datos personales sensibles se cifran conforme a la LFPDPPP. Además hay roles y niveles de acceso por pantalla, OTP, PIN, registro de dispositivos, control de intentos de acceso y bitácora de auditoría', 'featured' => true],
            ['q' => '¿Puedo controlar qué ve cada persona de mi equipo?', 'a' => 'Sí. Los roles y niveles de acceso se definen por pantalla, y la bitácora de auditoría registra la actividad en el sistema'],
        ],
    ],
    [
        'id'    => 'medired',
        'icon'  => 'map-pin',
        'title' => 'MediRed',
        'items' => [
            ['q' => '¿Qué es MediRed?', 'a' => 'Es el directorio médico online de LKM Soft, la empresa que desarrolla CISMed. Los pacientes buscan médico por especialidad, ubicación, nombre, aseguradora o padecimiento, ven su perfil y agendan una cita en línea en medired.mx'],
            ['q' => '¿Cómo aparezco en MediRed?', 'a' => 'Todos los planes de CISMed lo incluyen. En CISMed, en la página «MediRed» del menú de tu cuenta, completas tu perfil, eliges qué datos publicar y activas «Aparecer en MediRed»'],
            ['q' => '¿Los pacientes pueden agendar conmigo en línea?', 'a' => 'Sí. En tu perfil de MediRed ven tus horarios libres y agendan en línea, y la cita llega directo a tu agenda de CISMed'],
        ],
    ],
    [
        'id'    => 'getting-started',
        'icon'  => 'send',
        'title' => 'Contratación',
        'items' => [
            ['q' => '¿Cómo obtengo información sobre las licencias?', 'a' => 'Déjanos tus datos en el formulario de contacto o escríbenos a info@cismed.mx y te compartimos la información de las licencias de CISMed'],
        ],
    ],
];

/**
 * Returns the FAQ items marked as featured, across all groups
 */
function featured_faqs(): array
{
    $featured = [];
    foreach (FAQ_GROUPS as $group) {
        foreach ($group['items'] as $item) {
            if (!empty($item['featured'])) {
                $featured[] = $item;
            }
        }
    }

    return $featured;
}

/**
 * Returns the module with the given anchor
 */
function module(string $anchor): array
{
    foreach (MODULES as $module) {
        if ($module['anchor'] === $anchor) {
            return $module;
        }
    }

    throw new InvalidArgumentException('Unknown module: ' . $anchor);
}
