<?php
/**
 * Front page dashboard for Kloketen.
 *
 * @package Kloketen_Tema
 */

get_header();
?>

<main id="primary" class="site-main kloketen-app">
	<aside class="kloketen-sidebar" aria-label="<?php esc_attr_e( 'Navegacion principal', 'kloketen-tema' ); ?>">
		<div class="kloketen-brand">
			<div class="kloketen-seal" aria-hidden="true">
				<span>Colegio Provincial</span>
				<strong>Kloketen</strong>
			</div>
			<p>Colegio Provincial<br>Kloketen</p>
			<small>Sistema de Registro de Indumentaria Escolar Inclusiva</small>
		</div>

		<nav class="kloketen-side-nav">
			<a class="is-active" href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'home' ); ?></span>Inicio</a>
			<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'clipboard' ); ?></span>Registros</a>
			<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'students' ); ?></span>Estudiantes</a>
			<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'bars' ); ?></span>Reportes</a>
			<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'megaphone' ); ?></span>Avisos</a>
			<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'settings' ); ?></span>Configuracion</a>
		</nav>

		<a class="kloketen-logout" href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'logout' ); ?></span>Cerrar sesion</a>
		<p class="kloketen-version">Version 1.0.0</p>
	</aside>

	<section class="kloketen-dashboard">
		<header class="kloketen-topbar">
			<div>
				<p>Hola, Bienvenido</p>
				<h1>Sistema de Registro de Indumentaria Escolar Inclusiva</h1>
			</div>
			<div class="kloketen-user">
				<span aria-hidden="true"><?php kloketen_tema_icon( 'bell' ); ?></span>
				<div class="kloketen-avatar" aria-hidden="true">A</div>
				<p><strong>Administrador</strong><small>admin@kloketen.edu.ar</small></p>
			</div>
		</header>

		<div class="kloketen-mobile-hero">
			<div class="kloketen-seal" aria-hidden="true">
				<span>Colegio Provincial</span>
				<strong>Kloketen</strong>
			</div>
			<h1>Colegio Provincial Kloketen</h1>
			<p>Sistema de Registro de Indumentaria Escolar Inclusiva</p>
		</div>

		<div class="kloketen-content-grid">
			<section class="kloketen-panel kloketen-menu-panel" aria-labelledby="kloketen-menu-title">
				<div class="kloketen-section-heading">
					<h2 id="kloketen-menu-title">Menu principal</h2>
				</div>

				<div class="kloketen-action-grid">
					<a class="kloketen-action-card" href="#">
						<span aria-hidden="true"><?php kloketen_tema_icon( 'shirt' ); ?></span>
						<strong>Registrar<br>Indumentaria</strong>
						<small>Registrar nuevas prendas escolares</small>
					</a>
					<a class="kloketen-action-card" href="#">
						<span aria-hidden="true"><?php kloketen_tema_icon( 'clipboard' ); ?></span>
						<strong>Consultar<br>Registros</strong>
						<small>Buscar y ver registros existentes</small>
					</a>
					<a class="kloketen-action-card" href="#">
						<span aria-hidden="true"><?php kloketen_tema_icon( 'students' ); ?></span>
						<strong>Estudiantes</strong>
						<small>Gestionar informacion de estudiantes</small>
					</a>
					<a class="kloketen-action-card" href="#">
						<span aria-hidden="true"><?php kloketen_tema_icon( 'bars' ); ?></span>
						<strong>Reportes</strong>
						<small>Ver estadisticas y reportes</small>
					</a>
				</div>

				<a class="kloketen-alert" href="#">
					<span aria-hidden="true"><?php kloketen_tema_icon( 'megaphone' ); ?></span>
					<span><strong>Avisos</strong><small>Revision de talles este viernes 25/05 en el establecimiento.</small></span>
					<i aria-hidden="true">›</i>
				</a>
			</section>

			<section class="kloketen-panel kloketen-records-panel" aria-labelledby="kloketen-records-title">
				<div class="kloketen-section-heading">
					<h2 id="kloketen-records-title">Registros recientes</h2>
					<label class="kloketen-search">
						<span class="screen-reader-text"><?php esc_html_e( 'Buscar estudiante o prenda', 'kloketen-tema' ); ?></span>
						<input type="search" placeholder="Buscar estudiante o prenda...">
					</label>
				</div>

				<div class="kloketen-filters" aria-label="<?php esc_attr_e( 'Filtros de prendas', 'kloketen-tema' ); ?>">
					<a class="is-active" href="#">Todos</a>
					<a href="#">Camperas</a>
					<a href="#">Chombas</a>
					<a href="#">Pantalones</a>
				</div>

				<div class="kloketen-record-list">
					<?php
					$records = array(
						array( 'Juan Perez', 'Campera Escolar', 'Talle: M', 'Color: Azul', '20/05/2024', 'shirt' ),
						array( 'Maria Gonzalez', 'Pantalon Escolar', 'Talle: L', 'Color: Gris', '19/05/2024', 'pants' ),
						array( 'Lucia Gomez', 'Chomba Escolar', 'Talle: S', 'Color: Blanca', '18/05/2024', 'shirt' ),
						array( 'Tomas Rodriguez', 'Campera Escolar', 'Talle: M', 'Color: Azul', '17/05/2024', 'shirt' ),
						array( 'Sofia Martinez', 'Pantalon Escolar', 'Talle: S', 'Color: Gris', '16/05/2024', 'pants' ),
					);

					foreach ( $records as $record ) :
						?>
						<a class="kloketen-record" href="#">
							<span class="kloketen-record-icon" aria-hidden="true"><?php kloketen_tema_icon( $record[5] ); ?></span>
							<span class="kloketen-record-copy">
								<strong><?php echo esc_html( $record[0] ); ?></strong>
								<small><?php echo esc_html( $record[1] ); ?></small>
								<em><?php echo esc_html( $record[2] ); ?> · <?php echo esc_html( $record[3] ); ?></em>
							</span>
							<time datetime="<?php echo esc_attr( substr( $record[4], 6, 4 ) . '-' . substr( $record[4], 3, 2 ) . '-' . substr( $record[4], 0, 2 ) ); ?>"><?php echo esc_html( $record[4] ); ?></time>
							<i aria-hidden="true">›</i>
						</a>
						<?php
					endforeach;
					?>
				</div>

				<div class="kloketen-record-footer">
					<span>Mostrando 1 a 5 de 25 registros</span>
					<a href="#">Ver todos</a>
				</div>
			</section>
		</div>
	</section>

	<nav class="kloketen-bottom-nav" aria-label="<?php esc_attr_e( 'Navegacion movil', 'kloketen-tema' ); ?>">
		<a class="is-active" href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'home' ); ?></span>Inicio</a>
		<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'clipboard' ); ?></span>Registros</a>
		<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'students' ); ?></span>Estudiantes</a>
		<a href="#"><span aria-hidden="true"><?php kloketen_tema_icon( 'user' ); ?></span>Perfil</a>
	</nav>
</main>

<?php
get_footer();
