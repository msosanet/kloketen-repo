<?php
/**
 * Front page portal for Kloketen.
 *
 * @package Kloketen_Tema
 */

get_header();

if ( ! function_exists( 'kloketen_material_url' ) ) {
	/**
	 * Build an encoded URL for project materials copied into the theme.
	 *
	 * @param string $path Relative material path.
	 * @return string
	 */
	function kloketen_material_url( $path ) {
		$segments = array_map( 'rawurlencode', explode( '/', $path ) );

		return trailingslashit( get_template_directory_uri() ) . 'materiales-6b/' . implode( '/', $segments );
	}
}

$documents = array(
	'diseno'       => array(
		array( 'Integrantes y tareas', 'Diseño/Integrantes.docx' ),
		array( 'Paleta de colores', 'Diseño/Vistas/colores de disenio.docx' ),
		array( 'Tipografia y estilos', 'Diseño/Vistas/tipografia y estilos.docx' ),
		array( 'Informe de diseño', 'Diseño/Vistas/Informe Diseño.docx' ),
		array( 'Cotizacion', 'Diseño/Vistas/COTIZACION.docx' ),
		array( 'Registro de entregas', 'Diseño/Vistas/Registro.docx' ),
	),
	'gestion'      => array(
		array( 'Integrantes y organizacion', 'Gestion/Integrantes.docx' ),
		array( 'Seguimiento general', 'Gestion/planilla_seguimiento_6B_proyecto_informatico.xlsm' ),
		array( 'Estado actual de diseño', 'Gestion/Diseño/Estado actual_ Diseño.docx' ),
		array( 'Estado actual de uniforme', 'Gestion/Diseño de uniforme/Estado actual_ Diseño de uniforme_.docx' ),
		array( 'Estado actual de investigacion', 'Gestion/Investigación/Estado actual_ Investigación _ Datos.docx' ),
		array( 'Estado actual de programacion', 'Gestion/Programación/Estado actual_ Programación_.docx' ),
	),
	'investigacion' => array(
		array( 'Integrantes e investigacion', 'INVESTIGACIÓN/Integrantes.docx' ),
		array( 'Analisis, encuesta y conclusiones', 'INVESTIGACIÓN/observaciones_.docx' ),
	),
	'uniforme'     => array(
		array( 'Propuesta de uniforme', 'Nuevo Uniforme/Uniforme_.docx' ),
		array( 'Informe de progreso', 'Nuevo Uniforme/Informe_ progresó_.docx' ),
		array( 'Contacto de orientacion', 'Nuevo Uniforme/Documento sin título.docx' ),
	),
	'programacion' => array(
		array( 'Integrantes y avances', 'Programacion/Integrantes.docx' ),
		array( 'Prototipo de login', 'Programacion/Login_.html' ),
		array( 'Proyecto HTML inicial', 'Programacion/proyecto/index.html' ),
		array( 'Codigo de vestimenta HTML', 'Programacion/proyecto/codigovestimenta.html' ),
		array( 'CSS del prototipo', 'Programacion/proyecto/style.css' ),
	),
);
?>

<main id="primary" class="site-main kloketen-portal" data-kloketen-portal>
	<section class="kloketen-login-screen" data-login-screen aria-labelledby="kloketen-login-title">
		<div class="kloketen-login-card">
			<div class="kloketen-login-header">
				<div class="kloketen-login-curve" aria-hidden="true"></div>
			</div>

			<div class="kloketen-login-logo" aria-hidden="true">
				<span>Ushuaia</span>
				<small>Tierra del Fuego</small>
				<b>Colegio Provincial</b>
				<strong>Kloketen</strong>
			</div>

			<form class="kloketen-login-form" data-login-form>
				<p class="kloketen-type-mark">Style.exe</p>
				<h1 id="kloketen-login-title">Bienvenido a Kloketen</h1>
				<p>Outfit OS para entrar al portal del proyecto.</p>

				<label>
					<span>Usuario</span>
					<input type="text" name="user" autocomplete="username" placeholder="Usuario" required>
				</label>

				<label>
					<span>Contraseña</span>
					<input type="password" name="password" autocomplete="current-password" placeholder="Contraseña" required>
				</label>

				<button type="submit">Iniciar sesion</button>
				<a class="kloketen-google-login" href="#portal">Acceso a cuenta de Google</a>
				<p class="kloketen-login-note">Nuestro uniforme nos representa, nuestros <strong>valores</strong> nos distinguen.</p>
			</form>
		</div>
	</section>

	<section id="portal" class="kloketen-portal-shell" data-portal-shell hidden>
		<aside class="kloketen-portal-sidebar" aria-label="<?php esc_attr_e( 'Navegacion principal', 'kloketen-tema' ); ?>">
			<div class="kloketen-portal-brand">
				<img src="<?php echo esc_url( kloketen_material_url( 'Diseño/logo kloketen.png' ) ); ?>" alt="Logo Colegio Provincial Kloketen">
				<p>Colegio Provincial<br>Kloketen</p>
				<small>Sistema de Registro de Indumentaria Escolar Inclusiva</small>
			</div>

			<nav class="kloketen-portal-nav">
				<a class="is-active" href="#resumen"><?php kloketen_tema_icon( 'home' ); ?>Inicio</a>
				<a href="#diseno"><?php kloketen_tema_icon( 'shirt' ); ?>Diseño</a>
				<a href="#gestion"><?php kloketen_tema_icon( 'clipboard' ); ?>Gestion</a>
				<a href="#investigacion"><?php kloketen_tema_icon( 'bars' ); ?>Investigacion</a>
				<a href="#uniforme"><?php kloketen_tema_icon( 'students' ); ?>Uniforme</a>
				<a href="#programacion"><?php kloketen_tema_icon( 'settings' ); ?>Programacion</a>
			</nav>

			<button type="button" class="kloketen-logout" data-portal-logout><?php kloketen_tema_icon( 'logout' ); ?>Cerrar sesion</button>
			<p class="kloketen-version">Version 1.0.0</p>
		</aside>

		<div class="kloketen-portal-main">
			<header class="kloketen-portal-topbar">
				<div>
					<p>Hola, bienvenido</p>
					<h2>Style.exe - Portal 6to B</h2>
				</div>
				<div class="kloketen-portal-user">
					<span><?php kloketen_tema_icon( 'bell' ); ?></span>
					<strong>Administrador</strong>
				</div>
			</header>

			<section id="resumen" class="kloketen-portal-hero">
				<div>
					<p class="kloketen-eyebrow">Proyecto informatico 6to B</p>
					<h1>Outfit OS: Sistema de Registro de Indumentaria Escolar Inclusiva</h1>
					<p>Portal organizado por grupos para reunir avances, investigaciones, diseño del uniforme, prototipos y documentacion del proceso.</p>
					<div class="kloketen-hero-actions">
						<a href="#grupos">Ver grupos</a>
						<a href="<?php echo esc_url( kloketen_material_url( 'Diseño/Vistas/disenio unido.png' ) ); ?>">Abrir diseño unido</a>
					</div>
				</div>
				<img src="<?php echo esc_url( kloketen_material_url( 'Diseño/Vistas/disenio unido.png' ) ); ?>" alt="Comparacion de version celular y computadora del sistema Kloketen">
			</section>

			<section class="kloketen-kpis" aria-label="Resumen del proyecto">
				<article>
					<strong>5</strong>
					<span>grupos de trabajo</span>
				</article>
				<article>
					<strong>30</strong>
					<span>archivos recopilados</span>
				</article>
				<article>
					<strong>25 h</strong>
					<span>estimadas por Diseño</span>
				</article>
				<article>
					<strong>16</strong>
					<span>estudiantes encuestados</span>
				</article>
			</section>

			<section class="kloketen-section" aria-labelledby="objetivo-title">
				<div class="kloketen-section-heading">
					<p class="kloketen-eyebrow">Objetivo general</p>
					<h2 id="objetivo-title">Un portal para ordenar la propuesta de vestimenta</h2>
				</div>
				<div class="kloketen-two-col">
					<article>
						<h3>Problema detectado</h3>
						<p>La investigacion muestra que muchos estudiantes no se sienten comodos con el uniforme tradicional y prefieren prendas mas flexibles, adaptadas al clima y al uso diario.</p>
					</article>
					<article>
						<h3>Solucion propuesta</h3>
						<p>Diseñar una indumentaria moderna, unisex, comoda y funcional que mantenga la identidad institucional del Colegio Kloketen sin perder practicidad ni inclusion.</p>
					</article>
				</div>
			</section>

			<section id="grupos" class="kloketen-group-grid" aria-label="Grupos del proyecto">
				<a href="#diseno"><strong>Diseño</strong><span>Interfaz, paleta, tipografias y prototipos.</span></a>
				<a href="#gestion"><strong>Gestion</strong><span>Organizacion, seguimiento y coordinacion.</span></a>
				<a href="#investigacion"><strong>Investigacion</strong><span>Encuestas, antecedentes y conclusiones.</span></a>
				<a href="#uniforme"><strong>Nuevo Uniforme</strong><span>Propuesta unisex, telas, talles y prendas.</span></a>
				<a href="#programacion"><strong>Programacion</strong><span>XAMPP, WordPress, HTML, CSS y base de datos.</span></a>
			</section>

			<section id="diseno" class="kloketen-work-section">
				<div class="kloketen-work-copy">
					<p class="kloketen-eyebrow">Grupo Diseño</p>
					<h2>Identidad visual, experiencia de usuario y prototipos</h2>
					<p>El equipo definio la paleta borravino, neutros, acento dorado, tipografias y pantallas para celular y computadora. Tambien comparo la experiencia movil con la de escritorio y preparo material para que Programacion pudiera pasarlo a la web.</p>
					<ul>
						<li>Integrantes: Jonathan Roldan, Thiago Mendieta, Jean Mathieu, Zoe Evelyn y Franco Sosa.</li>
						<li>Avances: prototipos para celular y computadora, manual de estilos, botones, estructuras y cotizacion.</li>
						<li>Paleta principal: #7B1A1A, #9B2A2A, #C0392B, #4A0E0E, blancos y grises.</li>
					</ul>
				</div>
				<div class="kloketen-doc-panel">
					<h3>Trabajo del grupo</h3>
					<?php foreach ( $documents['diseno'] as $doc ) : ?>
						<a href="<?php echo esc_url( kloketen_material_url( $doc[1] ) ); ?>"><?php echo esc_html( $doc[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="gestion" class="kloketen-work-section">
				<div class="kloketen-work-copy">
					<p class="kloketen-eyebrow">Grupo Gestion</p>
					<h2>Coordinacion de equipos y seguimiento del proyecto</h2>
					<p>Gestion organizo tareas, mantuvo comunicacion entre grupos y registro el estado de cada area. Su funcion fue asegurar que Diseño, Investigacion, Uniforme y Programacion compartieran informacion a tiempo.</p>
					<ul>
						<li>Asignacion de tareas por integrante y por grupo.</li>
						<li>Informes de avance al 19/06 y actualizacion de Programacion al 20/06.</li>
						<li>Seguimiento de pendientes: graficos de encuesta, bocetos y traspaso a interfaz.</li>
					</ul>
				</div>
				<div class="kloketen-doc-panel">
					<h3>Trabajo del grupo</h3>
					<?php foreach ( $documents['gestion'] as $doc ) : ?>
						<a href="<?php echo esc_url( kloketen_material_url( $doc[1] ) ); ?>"><?php echo esc_html( $doc[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="investigacion" class="kloketen-work-section">
				<div class="kloketen-work-copy">
					<p class="kloketen-eyebrow">Grupo Investigacion</p>
					<h2>Datos, encuesta y fundamentos de la propuesta</h2>
					<p>El grupo investigo la historia del uniforme escolar, la vestimenta sin genero, referencias de marcas y una encuesta a estudiantes. La conclusion principal fue priorizar comodidad, flexibilidad, clima e identidad escolar.</p>
					<ul>
						<li>Integrantes: Abril Quiroz, Dante Lopez, Juana Eiriz y Candela Oropel.</li>
						<li>Encuesta a 16 estudiantes de 6to B sobre uniforme, ropa libre, clima y comodidad.</li>
						<li>Referencias analizadas: marcas de indumentaria deportiva, diaria y unisex.</li>
					</ul>
				</div>
				<div class="kloketen-doc-panel">
					<h3>Trabajo del grupo</h3>
					<?php foreach ( $documents['investigacion'] as $doc ) : ?>
						<a href="<?php echo esc_url( kloketen_material_url( $doc[1] ) ); ?>"><?php echo esc_html( $doc[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="uniforme" class="kloketen-work-section">
				<div class="kloketen-work-copy">
					<p class="kloketen-eyebrow">Grupo Nuevo Uniforme</p>
					<h2>Uniforme moderno, unisex, comodo e inclusivo</h2>
					<p>La propuesta reemplaza la rigidez formal por prendas funcionales: remera, pantalon y buzo, con colores oscuros, logo institucional y talles sin genero. Se priorizan materiales resistentes, comodidad termica y libertad de movimiento.</p>
					<ul>
						<li>Prendas: remera de manga corta, pantalon resistente y buzo de uso diario.</li>
						<li>Talles: S, M, L, XL y XXL segun prenda.</li>
						<li>Telas sugeridas: jersey de algodon, pique, gabardina con elastano y friza peinada.</li>
					</ul>
				</div>
				<div class="kloketen-uniform-cards">
					<article><strong>Remera</strong><span>Negra, gris oscuro o bordo, con logo en color institucional.</span></article>
					<article><strong>Pantalon</strong><span>Gabardina escolar resistente, corte comodo y ajustable.</span></article>
					<article><strong>Buzo</strong><span>Bordo completo, abrigado, suave y apto para uso diario.</span></article>
					<div class="kloketen-doc-panel">
						<h3>Trabajo del grupo</h3>
						<?php foreach ( $documents['uniforme'] as $doc ) : ?>
							<a href="<?php echo esc_url( kloketen_material_url( $doc[1] ) ); ?>"><?php echo esc_html( $doc[0] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section id="programacion" class="kloketen-work-section">
				<div class="kloketen-work-copy">
					<p class="kloketen-eyebrow">Grupo Programacion</p>
					<h2>Implementacion web con XAMPP, WordPress, HTML y CSS</h2>
					<p>Programacion preparo las primeras paginas, trabajo sobre el login y el codigo de vestimenta, instalo XAMPP, creo la base de datos MySQL y avanzo con WordPress para convertir el prototipo en una web funcional.</p>
					<ul>
						<li>Integrantes: Nazareno Donadio, Maximo Miguel, Martin Saavedra, Ramon Lopez y Juanpablo Tejada.</li>
						<li>Avances: login, paginas base, instalacion de XAMPP, base de datos y acceso al panel WordPress.</li>
						<li>Aprendizajes: HTML, CSS, PHP, WordPress, MySQL e investigacion tecnica.</li>
					</ul>
				</div>
				<div class="kloketen-doc-panel">
					<h3>Trabajo del grupo</h3>
					<?php foreach ( $documents['programacion'] as $doc ) : ?>
						<a href="<?php echo esc_url( kloketen_material_url( $doc[1] ) ); ?>"><?php echo esc_html( $doc[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</section>
		</div>
	</section>

	<nav class="kloketen-bottom-nav kloketen-portal-bottom-nav" aria-label="<?php esc_attr_e( 'Navegacion movil', 'kloketen-tema' ); ?>" data-portal-shell hidden>
		<a class="is-active" href="#resumen"><?php kloketen_tema_icon( 'home' ); ?>Inicio</a>
		<a href="#diseno"><?php kloketen_tema_icon( 'shirt' ); ?>Diseño</a>
		<a href="#uniforme"><?php kloketen_tema_icon( 'students' ); ?>Uniforme</a>
		<a href="#programacion"><?php kloketen_tema_icon( 'settings' ); ?>Web</a>
	</nav>
</main>

<script>
	(function () {
		const root = document.querySelector('[data-kloketen-portal]');
		if (!root) {
			return;
		}

		const login = root.querySelector('[data-login-screen]');
		const form = root.querySelector('[data-login-form]');
		const shells = root.querySelectorAll('[data-portal-shell]');
		const logout = root.querySelector('[data-portal-logout]');

		function showPortal() {
			login.hidden = true;
			shells.forEach((shell) => shell.hidden = false);
			document.body.classList.add('kloketen-portal-open');
		}

		function showLogin() {
			login.hidden = false;
			shells.forEach((shell) => shell.hidden = true);
			document.body.classList.remove('kloketen-portal-open');
		}

		if (window.localStorage.getItem('kloketenPortalLogin') === '1') {
			showPortal();
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			window.localStorage.setItem('kloketenPortalLogin', '1');
			showPortal();
			window.location.hash = 'resumen';
		});

		logout.addEventListener('click', function () {
			window.localStorage.removeItem('kloketenPortalLogin');
			showLogin();
			window.location.hash = '';
		});
	}());
</script>

<?php
get_footer();
