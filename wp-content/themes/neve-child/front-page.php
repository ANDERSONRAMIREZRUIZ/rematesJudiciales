<?php
/**
 * Front page: Remates Judiciales.
 */
get_header();

$per_page = 6;
$page = isset($_GET['remates_page']) ? max(1, absint($_GET['remates_page'])) : 1;
$type = isset($_GET['tipo_bien']) ? sanitize_title(wp_unslash($_GET['tipo_bien'])) : '';
$department = isset($_GET['departamento']) ? sanitize_title(wp_unslash($_GET['departamento'])) : '';
$city = isset($_GET['ciudad']) ? sanitize_text_field(wp_unslash($_GET['ciudad'])) : '';
$price = isset($_GET['rango_precio']) ? sanitize_text_field(wp_unslash($_GET['rango_precio'])) : '';
$sort = isset($_GET['orden']) ? sanitize_text_field(wp_unslash($_GET['orden'])) : 'fecha';

$args = array(
	'post_type' => 'post',
	'post_status' => 'publish',
	'posts_per_page' => $per_page,
	'paged' => $page,
	'ignore_sticky_posts' => true,
);

if ($sort === 'titulo') {
	$args['orderby'] = 'title';
	$args['order'] = 'ASC';
} else {
	$args['orderby'] = 'date';
	$args['order'] = 'DESC';
}

$tax_query = array('relation' => 'AND');
if ($type && term_exists($type, 'category')) {
	$tax_query[] = array('taxonomy' => 'category', 'field' => 'slug', 'terms' => $type);
}
if ($department && term_exists($department, 'category')) {
	$tax_query[] = array('taxonomy' => 'category', 'field' => 'slug', 'terms' => $department);
}
$search_term = $city;
if (isset($_GET['s']) && sanitize_text_field(wp_unslash($_GET['s'])) !== '') {
	$search_term = sanitize_text_field(wp_unslash($_GET['s']));
}
if ($search_term !== '') {
	$args['s'] = $search_term;
}

if ($price !== '') {
	$price_tags = array(
		'0-100' => 'remates-de-0-100',
		'101-150' => 'remates-de-101-150',
		'151-200' => 'remates-de-151-200',
		'201+' => 'remates-de-201',
	);
	if (isset($price_tags[$price]) && term_exists($price_tags[$price], 'post_tag')) {
		$tax_query[] = array('taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $price_tags[$price]);
	}
}
if (count($tax_query) > 1) {
	$args['tax_query'] = $tax_query;
}

$remates = new WP_Query($args);

$type_terms = get_terms(array(
	'taxonomy' => 'category',
	'hide_empty' => true,
	'slug' => array('casas', 'apartamentos', 'fincas', 'lotes', 'carros', 'motos', 'locales-comerciales', 'muebles'),
));
if (is_wp_error($type_terms)) {
	$type_terms = array();
}

$department_terms = get_terms(array(
	'taxonomy' => 'category',
	'hide_empty' => true,
	'parent' => 0,
));
if (is_wp_error($department_terms)) {
	$department_terms = array();
}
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
					<a class="rh-button rh-button--quiet" href="<?php echo esc_url(home_url('/suscripciones/')); ?>">Acceso por membresía</a>
				</div>
			</div>
			<form class="rh-hero-search" role="search" method="get" action="#remates">
				<h2 class="screen-reader-text">Búsqueda rápida</h2>
				<label><span>Ciudad o palabra clave</span><input type="search" name="s" value="<?php echo isset($_GET['s']) ? esc_attr(wp_unslash($_GET['s'])) : ''; ?>" placeholder="Ej. Bogotá, casa..."></label>
				<label><span>Tipo de bien</span><select name="tipo_bien"><option value="">Todos</option><?php foreach ($type_terms as $term) : ?><option value="<?php echo esc_attr($term->slug); ?>" <?php selected($type, $term->slug); ?>><?php echo esc_html($term->name); ?></option><?php endforeach; ?></select></label>
				<button type="submit">Buscar <span aria-hidden="true">→</span></button>
			</form>
		</div>
	</section>

	<section class="rh-results" id="remates" aria-labelledby="rh-listings-title">
		<div class="rh-wrap rh-results__grid">
			<aside class="rh-filter" aria-label="Filtros de remates">
				<form class="rh-filter__panel" method="get" action="#remates">
					<div class="rh-filter__head">
						<h2>Filtrar remates</h2>
						<a href="<?php echo esc_url(home_url('/')); ?>#remates">Limpiar</a>
					</div>
					<label><span>Departamento</span><select name="departamento"><option value="">Elegir departamento</option><?php foreach ($department_terms as $term) : ?><option value="<?php echo esc_attr($term->slug); ?>" <?php selected($department, $term->slug); ?>><?php echo esc_html($term->name); ?></option><?php endforeach; ?></select></label>
					<label><span>Ciudad o municipio</span><input type="text" name="ciudad" value="<?php echo esc_attr($city); ?>" placeholder="Ej. Bogotá"></label>
					<label><span>Tipo de bien</span><select name="tipo_bien"><option value="">Elegir tipo</option><?php foreach ($type_terms as $term) : ?><option value="<?php echo esc_attr($term->slug); ?>" <?php selected($type, $term->slug); ?>><?php echo esc_html($term->name); ?></option><?php endforeach; ?></select></label>
					<label><span>Rango de precio</span><select name="rango_precio"><option value="">Elegir rango</option><?php foreach (array('0-100' => '$0 a $100 millones', '101-150' => '$101 a $150 millones', '151-200' => '$151 a $200 millones', '201+' => 'Más de $200 millones') as $key => $label) : ?><option value="<?php echo esc_attr($key); ?>" <?php selected($price, $key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label>
					<button type="submit">Buscar remates <span aria-hidden="true">→</span></button>
				</form>
			</aside>

			<div class="rh-board-wrap">
				<div class="rh-section-head">
					<div><h2 id="rh-listings-title">Próximos remates judiciales</h2><p>Ubicación, fecha y base de licitación en una ficha comparable.</p></div>
					<form class="rh-sort" method="get" action="#remates"><label><span>Ordenar por</span><select name="orden" onchange="this.form.submit()"><option value="fecha" <?php selected($sort, 'fecha'); ?>>Más recientes</option><option value="titulo" <?php selected($sort, 'titulo'); ?>>Título</option></select></label></form>
				</div>

				<div class="rh-board" data-page="<?php echo esc_attr($page); ?>" data-max-pages="<?php echo esc_attr($remates->max_num_pages); ?>">
				<?php if ($remates->have_posts()) : while ($remates->have_posts()) : $remates->the_post(); ?>
					<article class="rh-card">
						<a class="rh-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
							<?php if (has_post_thumbnail()) : the_post_thumbnail('large'); else : ?><span class="rh-card__placeholder" aria-hidden="true">Remates Judiciales</span><?php endif; ?>
							<?php
							$terms = get_the_terms(get_the_ID(), 'category');
							if ($terms && !is_wp_error($terms)) : ?><span class="rh-card__badge"><?php echo esc_html(strtoupper($terms[0]->name)); ?></span><?php endif;
							?>
						</a>
						<div class="rh-card__body">
							<p class="rh-card__place"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="rh-card__foot"><span class="rh-status"><i aria-hidden="true"></i> Publicado</span><a href="<?php the_permalink(); ?>">Ver remate <span aria-hidden="true">→</span></a></div>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); else : ?>
					<p class="rh-no-results">No hay remates que coincidan con estos filtros en esta sección.</p>
				<?php endif; ?>
				</div>

				<?php if ($remates->max_num_pages > $page) : ?>
				<div class="rh-results-more"><button type="button" class="rh-load-more">Cargar más remates <span aria-hidden="true">↓</span></button></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="rh-types" id="tipos" aria-labelledby="rh-types-title">
		<div class="rh-wrap">
			<h2 id="rh-types-title">Remates por tipo de bien</h2>
			<div class="rh-type-grid">
				<a href="<?php echo esc_url(home_url('/casas/')); ?>"><strong>Casas</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/apartamentos/')); ?>"><strong>Apartamentos</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/fincas/')); ?>"><strong>Fincas</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/lotes/')); ?>"><strong>Lotes</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/carros/')); ?>"><strong>Vehículos</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/locales-comerciales/')); ?>"><strong>Locales</strong><span>Ver listados</span></a>
				<a href="#remates"><strong>Oficinas</strong><span>Ver listados</span></a>
				<a href="<?php echo esc_url(home_url('/muebles/')); ?>"><strong>Muebles</strong><span>Ver listados</span></a>
			</div>
		</div>
	</section>

	<section class="rh-membership" id="membresia" aria-labelledby="rh-membership-title">
		<div class="rh-wrap rh-membership__inner">
			<div><p class="rh-membership__eyebrow">Acceso por membresía</p><h2 id="rh-membership-title">Información de remates, en un solo lugar</h2><p>Consulta fichas de remates judiciales con los datos clave para comparar. Solo información; no ofrecemos asesoría ni acompañamiento.</p></div>
			<a href="<?php echo esc_url(home_url('/suscripciones/')); ?>">Ver membresías <span aria-hidden="true">↗</span></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>