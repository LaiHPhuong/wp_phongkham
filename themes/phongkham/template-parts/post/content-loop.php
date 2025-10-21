<div id="post-<?php the_ID(); ?>" class="itempost">
    <a href="<?php the_permalink(); ?>" title="<?php the_title();?>">
        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url()?>" alt="<?php the_title();?>">
        <div class="info__itempost">
            <h3 class="name__itempost">
                <?php the_title();?>
            </h3>
            <div class="date__itempost">
                Ngày đăng: <?php echo get_the_date('d/m/Y'); ?>
            </div>
            <!-- <div class="desr__itempost">
                <?php echo wp_trim_words( get_the_content(), 25, '...' ); ?>
            </div> -->
        </div>
    </a>
</div>