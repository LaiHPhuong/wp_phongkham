<?php
get_header(); ?>

<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/single.css">

<?php get_template_part( 'template-parts/blocks/block', 'banner' ); ?>

<div class="page_single">
	<div class="container">
		<div class="row">

			<div class="col-lg-12 col-md-12 col-sm-12 col-12">
				<?php get_template_part( 'template-parts/header/header', 'breadcrumb' ); ?>
			</div>

			<div class="col-lg-3 col-md-4 col-sm-12 col-12 order-lg-1 order-md-1 order-sm-2 order-2">
				<?php get_sidebar();?>
			</div>

			<div class="col-lg-9 col-md-8 col-sm-12 col-12 order-lg-2 order-md-2 order-sm-1 order-1">
				<?php while ( have_posts() ) : the_post(); ?>

					<div class="content">
						<h1><?php the_title(); ?></h1>
						<div class="date">
							Ngày đăng: <?php echo get_the_date('d/m/Y'); ?>
						</div>

						<?php
						$hkt_search = array("{tuvan}","{link}","{sodienthoai}","{diachi}","{pk}");
						$hkt_replace = array('<a target="_blank" href="'.LINK_CHAT.'"><img style="margin:0 auto;display: block;" class="btn_tuvan_noidung" alt="da khoa gia lai" width="360" height="90" src="'.PATH_IMG.'/img/bac-si-tu-van.gif"> </a>',LINK_CHAT,HOTLINE,ADDRESS,NAMECTY);

						echo str_replace($hkt_search,$hkt_replace,get_the_content());
						?>
					</div>
					
				<?php endwhile; // End of the loop.?>

				<?php
				if ( get_post_type() === 'pp_room' ) {
					if ( get_option('pp_room_show_prices') ) {
						pp_room_render_price_schedule();
					}

					if ( get_option('pp_room_show_booking') ) {
						echo display_booking_table(get_the_ID());


						//echooo do_shortcode('[booking_table]');
					}


    				echo display_checkout_form(get_the_ID()); // Hiển thị form thanh toán

				}
				?>
				
			</div>
		</div>
	</div>
</div>

<?php get_footer();
