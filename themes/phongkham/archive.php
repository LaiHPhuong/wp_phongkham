<?php
get_header(); ?>
<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/archive.css">

<?php get_template_part( 'template-parts/blocks/block', 'banner' ); ?>

<div class="page_archive">
	<div class="container">
		<div class="row">

			<div class="col-lg-12 col-md-12 col-sm-12 col-12">
				<?php get_template_part( 'template-parts/header/header', 'breadcrumb' ); ?>
			</div>

			<div class="col-lg-3 col-md-4 col-sm-12 col-12 order-lg-1 order-md-1 order-sm-2 order-2">
				<?php get_sidebar();?>
			</div>

			<div class="col-lg-9 col-md-8 col-sm-12 col-12 order-lg-2 order-md-2 order-sm-1 order-1">

				<h1 class="th_pagearchive">
					<?php single_cat_title();?>
				</h1>

				<div class="slogan_pagearchive">
					<?php echo category_description(); ?>
				</div>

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
