<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<ul class="ulinfo_post">
		<li>
			<i class="fa fa-user-circle-o"></i> <?php the_author(); ?>
		</li>
		<li>
			<i class="fa fa-calendar"></i> <?php echo get_the_date('d/m/Y'); ?>
		</li>
		<li>
			<i class="fa fa fa-clock-o"></i> <?php echo get_the_date('g:i a'); ?>
		</li>
	</ul>

	<h1 class="name_post">
		<?php the_title();?>
	</h1>

	<div class="entry-content">
		<?php
		/* translators: %s: Name of current post */
		the_content( sprintf(
			__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'twentyseventeen' ),
			get_the_title()
		) );

		wp_link_pages( array(
			'before'      => '<div class="page-links">' . __( 'Pages:', 'twentyseventeen' ),
			'after'       => '</div>',
			'link_before' => '<span class="page-number">',
			'link_after'  => '</span>',
		) );
		?>
	</div><!-- .entry-content -->

	<div class="share_post">
		<a class="" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" title="Chia sẻ Facebook">
			<i class="fa fa-facebook"></i>
		</a>
		<a class="" href="https://twitter.com/share?url=<?php the_permalink(); ?>" target="_blank" title="Chia sẻ Twitter">
			<i class="fa fa-twitter"></i>
		</a>
		<a class="" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php echo get_the_title(get_the_ID()); ?>" target="_blank" title="Chia sẻ Linkedin">
			<i class="fa fa-linkedin"></i>
		</a>
		<a class="" href="https://www.pinterest.com/pin/create/link/?url=<?php the_permalink(); ?>&media=<?php echo the_post_thumbnail_url('large'); ?>&description=<?php echo get_the_title(get_the_ID()); ?>" target="_blank" title="Chia sẻ Pinterest">             
			<i class="fa fa-pinterest"></i>
		</a>
	</div>
</article><!-- #post-## -->
