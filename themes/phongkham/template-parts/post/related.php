<?php
$post_type = get_post_type();
$per_page = 4;

$args = array( 	'category__in' => wp_get_post_categories($post->ID), 
	'post_type' => $post_type, 
	'posts_per_page' =>  $per_page  ,
	'post__not_in' => array($post->ID) 
);
$related_query = new WP_Query($args); 
if( !$related_query->have_posts() ) { 
	//related tags
	$tags = wp_get_post_tags($post->ID);
	$tag_ids = array();
	foreach($tags as $individual_tag) $tag_ids[] = $individual_tag->term_id;
	$args=array(
		'post_type' => $post_type, 
		'tag__in' => $tag_ids,
		'post__not_in' => array($post->ID),
		'posts_per_page'=> $per_page, // Number of related posts to display.
		'caller_get_posts'=>1
	);
	$related_query = new WP_Query($args);
}
if( !$related_query->have_posts() ) {   
	$args = array(  'post_type' => $post_type,
		'posts_per_page' =>  $per_page  ,
		'order'     => 'desc'
	);
	$related_query = new WP_Query( $args );
}

if($related_query->have_posts()):
	?>

	<div class="blog_related">
		<?php
		while ($related_query->have_posts()) : $related_query->the_post();
			?>
			<div class="col_related">
				<div id="post-<?php the_ID(); ?>" class="itempost">
					<div class="img__itempost">
						<a href="<?php the_permalink(); ?>" title="<?php the_title();?>">
							<?php if (get_the_post_thumbnail_url()) {?>
								<img src="<?php echo get_the_post_thumbnail_url()?>" alt="<?php the_title();?>">
							<?php }else{?>
								<img src="<?php echo bloginfo('template_directory');?>/vimgsrc/no-image.jpg" alt="<?php the_title();?>">
							<?php }?>
						</a>
					</div>
					<div class="info__itempost">
						<h3 class="name__itempost">
							<a href="<?php the_permalink(); ?>" title="<?php the_title();?>">
								<?php the_title();?>
							</a>
						</h3>
						<div class="date__itempost">
							<?php echo get_the_date('d/m/Y'); ?>
						</div>
						<div class="desr__itempost">
							<?php echo wp_trim_words( get_the_content(), 25, '...' ); ?>
							<?php //echo get_the_date('d/m/Y'); ?>
						</div>
					</div>
				</div>
			</div>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
	<?php
endif;

