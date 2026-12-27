<?php
/**
 * Fallback template.
 *
 * Normally Builderius renders the page. This template keeps the site usable
 * when no Builderius template matches: archives, search results, 404 and
 * posts without a Builderius layout.
 *
 * @package builderius-base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="bb-main">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'bb-entry' ); ?>>
				<?php if ( is_singular() ) : ?>
					<h1 class="bb-entry__title"><?php the_title(); ?></h1>
				<?php else : ?>
					<h2 class="bb-entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="bb-entry__thumbnail"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>

				<div class="bb-entry__content">
					<?php the_content(); ?>
				</div>

				<?php
				wp_link_pages(
					array(
						'before' => '<div class="bb-page-links">' . esc_html__( 'Pages:', 'builderius-base' ),
						'after'  => '</div>',
					)
				);
				?>

				<?php if ( is_singular() && has_tag() ) : ?>
					<div class="bb-entry__tags"><?php the_tags( '', ', ' ); ?></div>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>

		<?php
		the_posts_pagination(
			array(
				'mid_size'           => 1,
				'prev_text'          => esc_html__( 'Previous', 'builderius-base' ),
				'next_text'          => esc_html__( 'Next', 'builderius-base' ),
				'screen_reader_text' => esc_html__( 'Posts', 'builderius-base' ),
			)
		);
		?>
	<?php else : ?>
		<h1 class="bb-entry__title"><?php esc_html_e( 'Content not found', 'builderius-base' ); ?></h1>
	<?php endif; ?>
</main>
<?php
get_footer();
