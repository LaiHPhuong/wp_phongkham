<?php
get_header(); ?>

<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/page.css">

<?php get_template_part( 'template-parts/blocks/block', 'banner' ); ?>

<div class="page_default">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-12">

				<?php get_template_part( 'template-parts/header/header', 'breadcrumb' ); ?>

				<?php
				while ( have_posts() ) : the_post();
					get_template_part( 'template-parts/page/content', 'page' );
				endwhile; // End of the loop.
				?>
			</div>
		</div>
	</div>
</div>

<?php get_footer();
