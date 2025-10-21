<?php
/* Template Name: Giới thiệu */
get_header(); ?>

<section class="page_aboutus">
    <div class="banner_page_aboutus">
        <img src="<?php echo get_the_post_thumbnail_url();?>" alt="Giới thiệu">
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <h1 class="th_page_aboutus">
                    <?php the_title(); ?>
                </h1>

                <div class="slogan_page_aboutus">
                    <?php the_content(); ?>
                </div>

            </div>
        </div>
    </div>
</section>

<?php get_footer();
