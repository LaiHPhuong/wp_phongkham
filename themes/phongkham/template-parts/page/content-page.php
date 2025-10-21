<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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
</article><!-- #post-## -->