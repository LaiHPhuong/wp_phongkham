<?php get_header(); ?>

<!-- HOME -->
<?php get_template_part( 'template-parts/blocks/block', 'banner' ); ?>
<?php get_template_part( 'template-parts/blocks/block', 'gioithieu' ); ?>
<?php get_template_part( 'template-parts/blocks/block', 'chuyenkhoa' ); ?>
<?php if (!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') === false) { ?>
<?php get_template_part( 'template-parts/blocks/block', 'uudiem' ); ?>
<?php get_template_part( 'template-parts/blocks/block', 'tuvan' ); ?>

<?php get_template_part( 'template-parts/blocks/block', 'namkhoa' ); ?>
<?php get_template_part( 'template-parts/blocks/block', 'phukhoa' ); ?>

<?php get_template_part( 'template-parts/blocks/block', 'tuvantructiep' ); ?>

<?php get_template_part( 'template-parts/blocks/block', 'benhxahoi' ); ?>
<?php get_template_part( 'template-parts/blocks/block', 'phathai' ); ?>
<?php //get_template_part( 'template-parts/blocks/block', 'benhtri' ); ?>

<?php get_template_part( 'template-parts/blocks/block', 'camnhan' ); ?>

<?php //get_template_part( 'template-parts/blocks/block', 'solieu' ); ?>
<?php //get_template_part( 'template-parts/blocks/block', 'dkphone' ); ?>

<?php get_template_part( 'template-parts/blocks/block', 'csvatchat' ); ?>
<!-- END HOME -->
<?php } ?>

<?php get_footer();?>
