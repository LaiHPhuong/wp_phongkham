<?php
get_header(); ?>

<?php get_template_part( 'template-parts/blocks/block', 'banner' ); ?>

<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/archive.css">

<div class="page_archive">
	<div class="container">
		<div class="row">

			<div class="col-lg-3 col-md-4 col-sm-12 col-12 order-lg-1 order-md-1 order-sm-2 order-2">
				<?php get_sidebar();?>
			</div>

			<div class="col-lg-9 col-md-8 col-sm-12 col-12 order-lg-2 order-md-2 order-sm-1 order-1">

				<?php if ( have_posts() ) : ?>
					<h1 class="th_pagearchive">
						<?php printf( __( 'Search Results for: %s', 'twentyseventeen' ), '<span>' . get_search_query() . '</span>' ); ?>

					</h1>
				<?php else : ?>
					<h1 class="th_pagearchive">
						<?php _e( 'Nothing Found', 'twentyseventeen' ); ?>

					</h1>
				<?php endif; ?>

				<?php
				if ( have_posts() ) : ?>
					<?php
					/* Start the Loop */
					echo '<div class="grid_archive">';
					while ( have_posts() ) : the_post();
						echo '<div class="col_archive">';
						get_template_part( 'template-parts/post/content', 'loop' );
						echo '</div>';
					endwhile;
					echo '</div>';

					echo '<div class="hl-pagination">';
					the_posts_pagination( array(
						'prev_text' => twentyseventeen_get_svg( array( 'icon' => 'arrow-left' ) ) . '<span class="screen-reader-text">' . __( 'Previous page', 'twentyseventeen' ) . '</span>',
						'next_text' => '<span class="screen-reader-text">' . __( 'Next page', 'twentyseventeen' ) . '</span>' . twentyseventeen_get_svg( array( 'icon' => 'arrow-right' ) ),
						'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'twentyseventeen' ) . ' </span>',
					) );
					echo '</div>';
				endif; 
				?>

			</div>
		</div>
	</div>
</div>

<?php get_footer();