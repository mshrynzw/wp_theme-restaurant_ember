<?php
/**
 * 汎用固定ページ
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'px-5 md:px-8 pt-[130px] pb-20 md:pb-28' ); ?>>
			<div class="max-w-3xl mx-auto">
				<header class="mb-8">
					<h1 class="f-display text-3xl md:text-4xl text-paper"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content text-paper-dim text-sm md:text-base leading-relaxed">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
