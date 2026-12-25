<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

$LNG['faq_overview'] = "FAQ";

// category => icon, title; numbered entries => question and short answer
$LNG['questions'] = [];

$LNG['questions'][1]['category'] = 'Primeros pasos';
$LNG['questions'][1]['icon'] = 'bi-rocket-takeoff';
$LNG['questions'][1][1]['title'] = '¿Por dónde empiezo?';
$LNG['questions'][1][1]['body'] = '<p>Primero construye Planta Solar, Mina de Metal y Mina de Cristal, y después la Refinería de Deuterio. Mantén la energía en la barra de recursos en la zona verde: si está en rojo, las minas producen menos.</p>';
$LNG['questions'][1][2]['title'] = '¿Por qué mis minas no producen nada?';
$LNG['questions'][1][2]['body'] = '<p>Generalmente por falta de energía o porque el almacén está lleno. Verifica ambos en la barra de recursos. En la pestaña Recursos de la página de edificios puedes ajustar en qué porcentaje funciona cada mina.</p>';
$LNG['questions'][1][3]['title'] = '¿Cómo funciona la lista de construcción?';
$LNG['questions'][1][3]['body'] = '<p>Puedes encolar múltiples órdenes una tras otra. La construcción actual muestra el progreso, tiempo restante y finalización. Si cancelas una construcción, recibirás los recursos de vuelta.</p>';
$LNG['questions'][1][4]['title'] = '¿Cómo manejo la vista 3D?';
$LNG['questions'][1][4]['body'] = '<p>Un clic en un edificio, nave o instalación abre el panel de información. Arrastra para girar la vista, usa la rueda del ratón para hacer zoom y haz doble clic para reiniciar. Configura el fondo 3D en Configuración.</p>';

$LNG['questions'][2]['category'] = 'Economía y Expansión';
$LNG['questions'][2]['icon'] = 'bi-graph-up-arrow';
$LNG['questions'][2][1]['title'] = '¿Para qué necesito almacenes?';
$LNG['questions'][2][1]['body'] = '<p>Los almacenes determinan cuánto Metal, Cristal y Deuterio puede almacenar un planeta. Si un almacén está lleno, se detiene la producción de ese recurso.</p>';
$LNG['questions'][2][2]['title'] = '¿Cómo acorto los tiempos de construcción?';
$LNG['questions'][2][2]['body'] = '<p>La Fábrica de Robots y más tarde la Fábrica de Nanitos acortan los tiempos de construcción y astillero. Para investigaciones cuenta el Laboratorio de Investigación.</p>';
$LNG['questions'][2][3]['title'] = '¿Qué es la Materia Oscura?';
$LNG['questions'][2][3]['body'] = '<p>La Materia Oscura es una moneda especial. La obtienes entre otras cosas por logros y la usas en el Comerciante o para mejoras.</p>';
$LNG['questions'][2][4]['title'] = '¿Cómo obtengo recursos de otros planetas?';
$LNG['questions'][2][4]['body'] = '<p>En la página de defensa, "Asegurar recursos" trae inmediatamente los recursos de tus otros planetas al planeta actual.</p>';
$LNG['questions'][2][5]['title'] = '¿Dónde veo todos los planetas de un vistazo?';
$LNG['questions'][2][5]['body'] = '<p>El Imperio muestra la producción, edificios, investigación, naves y defensa de todos tus planetas en una vista general.</p>';

$LNG['questions'][3]['category'] = 'Flota y Combate';
$LNG['questions'][3]['icon'] = 'bi-bullseye';
$LNG['questions'][3][1]['title'] = '¿Cómo envío una flota?';
$LNG['questions'][3][1]['body'] = '<p>A través del menú Flota o directamente desde la Galaxia. Seleccionas naves, objetivo, misión y velocidad; el tiempo de vuelo y el combustible se muestran de antemano.</p>';
$LNG['questions'][3][2]['title'] = '¿Qué significa "Salvarse"?';
$LNG['questions'][3][2]['body'] = '<p>Salvarse significa poner tu flota y recursos fuera del alcance cuando estés desconectado, por ejemplo mediante un vuelo de estacionamiento que luego puedes recuperar. Una flota en vuelo no puede ser atacada en el planeta.</p>';
$LNG['questions'][3][3]['title'] = '¿Qué sucede con mi defensa en combate?';
$LNG['questions'][3][3]['body'] = '<p>Parte de las instalaciones de defensa destruidas se reconstruyen automáticamente después del combate. Los Misiles Interplanetarios destruyen la defensa de forma permanente; los Misiles de Defensa protegen contra esto.</p>';
$LNG['questions'][3][4]['title'] = '¿Cómo se crea una luna?';
$LNG['questions'][3][4]['body'] = '<p>Después de un combate, puede surgir una luna del campo de escombros. Por cada 100.000 unidades de escombros la probabilidad aumenta un 1%, máximo 20%.</p>';
$LNG['questions'][3][5]['title'] = '¿Qué es un ataque conjunto?';
$LNG['questions'][3][5]['body'] = '<p>Múltiples jugadores atacan juntos. El primero inicia un ataque e invita a más floas a través de "Ataque Conjunto" que llegan al mismo tiempo.</p>';
$LNG['questions'][3][6]['title'] = '¿Cómo recolecto campos de escombros?';
$LNG['questions'][3][6]['body'] = '<p>Los Recicladores procesan campos de escombros. Puedes encontrar campos cerca de ti en la Galaxia.</p>';

$LNG['questions'][4]['category'] = 'Alianza y Comunicación';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = '¿Cómo fundo una alianza o me uno a una?';
$LNG['questions'][4][1]['body'] = '<p>En la sección Alianza puedes fundar tu propia alianza con etiqueta y nombre, o buscar alianzas existentes y solicitar unirte.</p>';
$LNG['questions'][4][2]['title'] = '¿Dónde encuentro el chat?';
$LNG['questions'][4][2]['body'] = '<p>El chat se abre con el botón en la esquina inferior derecha. Allí hablas con todos los jugadores de tu universo.</p>';
$LNG['questions'][4][3]['title'] = '¿Cómo mantengo el control de los mensajes?';
$LNG['questions'][4][3]['body'] = '<p>Los mensajes están organizados en carpetas, como Espionaje, Combate y Jugador. Los no leídos se cuentan en la barra superior, y puedes eliminar múltiples mensajes a la vez.</p>';
$LNG['questions'][4][4]['title'] = '¿Qué son los Bots?';
$LNG['questions'][4][4]['body'] = '<p>Los Bots son jugadores controlados por ordenador. Construyen, investigan y vuelan como jugadores normales y dinamizan el universo.</p>';

$LNG['questions'][5]['category'] = 'Cuenta y Seguridad';
$LNG['questions'][5]['icon'] = 'bi-shield-lock';
$LNG['questions'][5][1]['title'] = '¿Cómo me conecto?';
$LNG['questions'][5][1]['body'] = '<p>Con tu nombre de usuario o dirección de correo y tu contraseña. Una cuenta es válida para todos los universos; cambias entre ellos arriba a la izquierda.</p>';
$LNG['questions'][5][2]['title'] = 'He olvidado mi contraseña.';
$LNG['questions'][5][2]['body'] = '<p>En la página de inicio, "Contraseña olvidada" te envía un enlace por correo electrónico para establecer una nueva contraseña.</p>';
$LNG['questions'][5][3]['title'] = '¿Cómo protejo más mi cuenta?';
$LNG['questions'][5][3]['body'] = '<p>Activa la Autenticación de Dos Factores en Configuración. Al conectarte recibirás un código adicional por correo electrónico.</p>';
$LNG['questions'][5][4]['title'] = '¿Qué es el Modo Vacaciones?';
$LNG['questions'][5][4]['body'] = '<p>En Modo Vacaciones nadie puede atacarte, pero la producción y la construcción se detienen. Lo activas en Configuración.</p>';
$LNG['questions'][5][5]['title'] = '¿Puedo tener múltiples cuentas?';
$LNG['questions'][5][5]['body'] = '<p>No, solo se permite una cuenta por persona. Todo lo demás está en las Reglas.</p>';
$LNG['questions'][5][6]['title'] = 'He encontrado un error.';
$LNG['questions'][5][6]['body'] = '<p>Las páginas de error muestran un código de error y lo reportan automáticamente al equipo. En Ayuda y Soporte también puedes crear un ticket.</p>';
