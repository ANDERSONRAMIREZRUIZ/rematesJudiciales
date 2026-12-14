<?php
/**
 * Front page: Remates Judiciales.
 *
 * @package GeneratePress_Child_Remates
 */

get_header();

$type_slugs = array(
	'casas'               => 'Casas',
	'apartamentos'        => 'Apartamentos',
	'fincas'              => 'Fincas',
	'lotes'               => 'Lotes',
	'carros'              => 'Carros',
	'motos'               => 'Motos',
	'locales-comerciales' => 'Comercios',
	'muebles'             => 'Muebles',
);

$per_page   = 6;
$page       = isset( $_GET['remates_page'] ) ? max( 1, absint( $_GET['remates_page'] ) ) : 1;
$department = isset( $_GET['departamento'] ) ? sanitize_title( wp_unslash( $_GET['departamento'] ) ) : '';
$city       = isset( $_GET['ciudad'] ) ? sanitize_text_field( wp_unslash( $_GET['ciudad'] ) ) : '';
$search     = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$price      = isset( $_GET['rango_precio'] ) ? sanitize_text_field( wp_unslash( $_GET['rango_precio'] ) ) : '';
$sort       = isset( $_GET['orden'] ) ? sanitize_text_field( wp_unslash( $_GET['orden'] ) ) : 'fecha';

$type_input = isset( $_GET['tipo_bien'] ) ? wp_unslash( $_GET['tipo_bien'] ) : '';
$types      = array();

foreach ( (array) $type_input as $type_value ) {
	$type_value = sanitize_title( $type_value );

	if ( $type_value && term_exists( $type_value, 'category' ) ) {
		$types[] = $type_value;
	}
}

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $per_page,
	'paged'               => $page,
	'ignore_sticky_posts' => true,
);

if ( 'titulo' === $sort ) {
	$args['orderby'] = 'title';
	$args['order']   = 'ASC';
} else {
	$args['orderby'] = 'date';
	$args['order']   = 'DESC';
}

$tax_query = array( 'relation' => 'AND' );

if ( $types ) {
	$tax_query[] = array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => $types );
}

if ( $department && term_exists( $department, 'category' ) ) {
	$tax_query[] = array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => $department );
}

$price_tags = array(
	'0-100'   => 'remates-de-0-100',
	'101-150' => 'remates-de-101-150',
	'151-200' => 'remates-de-151-200',
	'201+'    => 'remates-de-201',
);

if ( $price && isset( $price_tags[ $price ] ) && term_exists( $price_tags[ $price ], 'post_tag' ) ) {
	$tax_query[] = array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $price_tags[ $price ] );
}

$search_term = $search;

if ( '' !== $city ) {
	$city_tag = 'remates-judiciales-' . sanitize_title( $city );

	if ( term_exists( $city_tag, 'post_tag' ) ) {
		$tax_query[] = array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $city_tag );
	} elseif ( '' === $search_term ) {
		$search_term = $city;
	}
}

if ( count( $tax_query ) > 1 ) {
	$args['tax_query'] = $tax_query;
}

if ( '' !== $search_term ) {
	$args['s'] = $search_term;
}

$remates = new WP_Query( $args );

$department_terms = get_terms(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'parent'     => 0,
	)
);

if ( is_wp_error( $department_terms ) ) {
	$department_terms = array();
}

$department_terms = array_filter(
	$department_terms,
	function ( $term ) use ( $type_slugs ) {
		return ! isset( $type_slugs[ $term->slug ] );
	}
);

$home_url = home_url( '/' );
?>
<main id="main-content" class="remates-page">
	<section class="rh-hero" aria-labelledby="rh-hero-title">
		<div class="rh-wrap rh-hero__inner">
			<div class="rh-hero__copy">
				<p class="rh-eyebrow">Información de remates judiciales</p>
				<h1 id="rh-hero-title">Encuentra tu próxima oportunidad en <em>remate judicial</em></h1>
				<p>Consulta inmuebles y bienes publicados en subastas judiciales. Compara ubicación, fecha y base de licitación antes de decidir.</p>
				<div class="rh-hero__actions">
					<a class="rh-button rh-button--primary" href="#remates">Ver listado de remates <span aria-hidden="true">→</span></a>
					<a class="rh-button rh-button--quiet" href="<?php echo esc_url( home_url( '/suscripciones/' ) ); ?>">Acceso por membresía</a>
				</div>
				<div class="rh-hero__categories" aria-label="Explorar por tipo de bien">
					<span>Explora:</span>
					<?php foreach ( $type_slugs as $slug => $label ) : ?>
						<a href="#tipos"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<form class="rh-hero-search" role="search" method="get" action="<?php echo esc_url( $home_url ); ?>#remates">
				<h2 class="screen-reader-text">Búsqueda rápida</h2>
				<label>
					<span>Ciudad o palabra clave</span>
					<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Ej. Bogotá, casa...">
				</label>
				<label>
					<span>Tipo de bien</span>
					<select name="tipo_bien">
						<option value="">Todos</option>
						<?php foreach ( $type_slugs as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( in_array( $slug, $types, true ) ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<button type="submit">Buscar <span aria-hidden="true">→</span></button>
			</form>
		</div>
	</section>

	<section class="rh-results" id="remates" aria-labelledby="rh-listings-title">
		<div class="rh-wrap">
			<nav class="rh-breadcrumb" aria-label="Ruta de navegación">
				<a href="<?php echo esc_url( $home_url ); ?>">Inicio</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page">Remates judiciales</span>
			</nav>
		</div>
		<div class="rh-wrap rh-results__grid">
			<aside class="rh-filter" aria-label="Filtros de remates">
				<form class="rh-filter__panel" method="get" action="<?php echo esc_url( $home_url ); ?>#remates">
					<div class="rh-filter__head">
						<h2>Filtrar remates</h2>
						<a href="<?php echo esc_url( $home_url ); ?>#remates">Limpiar</a>
					</div>
					<label>
						<span>Departamento</span>
						<select name="departamento">
							<option value="">Elegir departamento</option>
							<?php foreach ( $department_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $department, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label>
						<span>Ciudad o municipio</span>
						<input type="text" name="ciudad" value="<?php echo esc_attr( $city ); ?>" placeholder="Ej. Bogotá">
					</label>

					<fieldset class="rh-filter-group">
						<legend>Tipo de bien</legend>
						<?php foreach ( $type_slugs as $slug => $label ) : ?>
							<label class="rh-check">
								<input type="checkbox" name="tipo_bien[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $types, true ) ); ?>>
								<span><?php echo esc_html( $label ); ?></span>
							</label>
						<?php endforeach; ?>
					</fieldset>

					<label>
						<span>Rango de precio</span>
						<select name="rango_precio">
							<option value="">Elegir rango</option>
							<?php foreach ( array( '0-100' => '$0 a $100 millones', '101-150' => '$101 a $150 millones', '151-200' => '$151 a $200 millones', '201+' => 'Más de $200 millones' ) as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $price, $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<button type="submit">Aplicar filtros <span aria-hidden="true">→</span></button>
				</form>
			</aside>

			<div class="rh-board-wrap">
				<div class="rh-section-head">
					<div>
						<h2 id="rh-listings-title">Próximos remates judiciales</h2>
						<p>Ubicación, fecha y base de licitación en una ficha comparable.</p>
					</div>
					<form class="rh-sort" method="get" action="<?php echo esc_url( $home_url ); ?>#remates">
						<?php foreach ( $types as $active_type ) : ?>
							<input type="hidden" name="tipo_bien[]" value="<?php echo esc_attr( $active_type ); ?>">
						<?php endforeach; ?>
						<input type="hidden" name="departamento" value="<?php echo esc_attr( $department ); ?>">
						<input type="hidden" name="ciudad" value="<?php echo esc_attr( $city ); ?>">
						<input type="hidden" name="s" value="<?php echo esc_attr( $search ); ?>">
						<input type="hidden" name="rango_precio" value="<?php echo esc_attr( $price ); ?>">
						<label>
							<span>Ordenar por</span>
							<select name="orden" onchange="this.form.submit()">
								<option value="fecha" <?php selected( $sort, 'fecha' ); ?>>Más recientes</option>
								<option value="titulo" <?php selected( $sort, 'titulo' ); ?>>Título</option>
							</select>
						</label>
					</form>
				</div>

				<div class="rh-board" data-page="<?php echo esc_attr( $page ); ?>" data-max-pages="<?php echo esc_attr( $remates->max_num_pages ); ?>">
					<?php if ( $remates->have_posts() ) : ?>
						<?php
						while ( $remates->have_posts() ) :
							$remates->the_post();

							$category_names = array();
							$categories     = get_the_terms( get_the_ID(), 'category' );

							if ( $categories && ! is_wp_error( $categories ) ) {
								foreach ( $categories as $category ) {
									$category_names[] = $category->name;
								}
							}

							$badge   = $category_names ? strtoupper( $category_names[0] ) : 'REMATE';
							$place   = count( $category_names ) > 1 ? implode( ' · ', array_slice( $category_names, 1 ) ) : get_the_date( 'j M Y' );
							$base    = '';

							if ( preg_match( '/base\s+licitaci[oó]n:?\s*\$?\s*([\d.,]+)/iu', get_the_title(), $matches ) ) {
								$base = '$' . trim( $matches[1] );
							}
							?>
							<article class="rh-card">
								<a class="rh-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large' ); ?>
									<?php else : ?>
										<span class="rh-card__placeholder" aria-hidden="true">Remates Judiciales</span>
									<?php endif; ?>
									<span class="rh-card__badge"><?php echo esc_html( $badge ); ?></span>
								</a>
								<div class="rh-card__body">
									<p class="rh-card__place">
										<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
										<?php echo esc_html( $place ); ?>
									</p>
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<?php if ( $base ) : ?>
										<div class="rh-card__price">
											<span>Base de licitación</span>
											<strong><?php echo esc_html( $base ); ?></strong>
										</div>
									<?php endif; ?>
									<dl class="rh-card__facts">
										<div><dt>Publicado</dt><dd class="rh-led rh-led--date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></dd></div>
									</dl>
									<div class="rh-card__foot">
										<span class="rh-status"><i aria-hidden="true"></i> Publicado</span>
										<a href="<?php the_permalink(); ?>">Ver remate <span aria-hidden="true">→</span></a>
									</div>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<p class="rh-no-results">No hay remates que coincidan con estos filtros.</p>
					<?php endif; ?>
				</div>

				<?php if ( $remates->max_num_pages > $page ) : ?>
					<div class="rh-results-more">
						<button type="button" class="rh-load-more">Cargar más remates <span aria-hidden="true">↓</span></button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="rh-types" id="tipos" aria-labelledby="rh-types-title">
		<div class="rh-wrap">
			<h2 id="rh-types-title">Remates por tipo de bien</h2>
			<div class="rh-type-grid">
				<?php foreach ( $type_slugs as $slug => $label ) : ?>
					<?php
					$term     = get_term_by( 'slug', $slug, 'category' );
					$term_url = $term ? get_term_link( $term ) : '';
					$term_url = ( $term_url && ! is_wp_error( $term_url ) ) ? $term_url : $home_url . '#remates';
					?>
					<a href="<?php echo esc_url( $term_url ); ?>"><strong><?php echo esc_html( $label ); ?></strong><span>Ver listados</span></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="rh-how" id="como-funciona" aria-labelledby="rh-how-title">
		<div class="rh-wrap">
			<div class="rh-how__head">
				<h2 id="rh-how-title">Cómo funciona</h2>
				<p>De la búsqueda a la ficha completa, en tres pasos.</p>
			</div>
			<ol class="rh-how-steps">
				<li><strong>01</strong><h3>Busca</h3><p>Filtra por ciudad, tipo de bien o rango de precio.</p></li>
				<li><strong>02</strong><h3>Compara</h3><p>Revisa fecha de audiencia, avalúo y postura mínima en una misma ficha.</p></li>
				<li><strong>03</strong><h3>Accede</h3><p>Consulta la información completa del remate con tu membresía.</p></li>
			</ol>
		</div>
	</section>

	<section class="rh-membership" id="membresia" aria-labelledby="rh-membership-title">
		<div class="rh-wrap rh-membership__grid">
			<div class="rh-membership__copy">
				<p class="rh-membership__eyebrow">Acceso por membresía</p>
				<h2 id="rh-membership-title">Información de remates, en un solo lugar</h2>
				<p>Solo información: no ofrecemos asesoría ni acompañamiento.</p>
				<a class="rh-membership__cta" href="<?php echo esc_url( home_url( '/suscripciones/' ) ); ?>">Solicitar información <span aria-hidden="true">↗</span></a>
			</div>
			<ul class="rh-membership-list">
				<li>Fichas completas de remates</li>
				<li>Guarda remates en tu lista</li>
				<li>Listados organizados por ciudad y tipo</li>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
