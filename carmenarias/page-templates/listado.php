<?php
/**
 * Template Name: Actualidad (listado de entradas)
 *
 * Todas las entradas juntas, de la más reciente a la más antigua,
 * sin distinguir entre noticias y actividades.
 *
 * @package carmenarias
 */

defined( 'ABSPATH' ) || exit;

get_header();

the_post();
$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$q = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 12,
	'paged'               => $paged,
	'ignore_sticky_posts' => true,
) );

ca_cabecera( array(
	'titulo'    => get_the_title(),
	'subtitulo' => has_excerpt() ? get_the_excerpt() : 'El día a día de la Fundación: celebraciones, talleres, salidas y novedades.',
) );
?>
<section class="listado">
	<div class="wrap">
		<?php if ( trim( get_the_content() ) && 1 === $paged ) : ?>
			<div class="contenido entrada-contenido"><?php the_content(); ?></div>
		<?php endif; ?>

		<?php if ( $q->have_posts() ) : ?>
			<div class="rejilla">
				<?php
				while ( $q->have_posts() ) {
					$q->the_post();
					ca_tarjeta();
				}
				wp_reset_postdata();
				?>
			</div>
			<?php ca_paginacion( $q ); ?>
		<?php else : ?>
			<p class="vacio">Todavía no hay publicaciones aquí.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
