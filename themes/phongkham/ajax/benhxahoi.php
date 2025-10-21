<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);


include '../base_define.php';

if (isset($_POST['id'])) {
    ?>

    <div class="grid_benhxahoi">

        <?php
        $args_filter = GetPostByID($_POST['id'], 3, 0);
        $the_query0 = new WP_query($args_filter);

        while ($the_query0->have_posts()){
            $the_query0->the_post(); 
            ?>
            <div class="colgrid_benhxahoi">
                <div class="itempost_one">
                    <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="378" height="260">
                        <h3><?php the_title();?></h3>

                        <div class="descr">
                            <?php echo wp_trim_words( get_the_content(), 25, '...' ); ?>
                        </div>
                    </a>
                </div>
            </div>
        <?php } ?>

        <?php
        $args_filter = GetPostByID($_POST['id'], 3, 3);
        $the_query3 = new WP_query($args_filter);

        while ($the_query3->have_posts()){
            $the_query3->the_post(); 
            ?>
            <div class="colgrid_benhxahoi">
                <div class="itempost_two">
                    <div class="img_itempost_two">
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="180" height="120">
                        </a>
                    </div>
                    <div class="title_itempost_two">
                        <h3>
                            <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                                <?php the_title();?>
                            </a>
                        </h3>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php
        $args_filter = GetPostByID($_POST['id'], 6, 6);
        $the_query3 = new WP_query($args_filter);

        while ($the_query3->have_posts()){
            $the_query3->the_post(); 
            ?>
            <div class="colgrid_benhxahoi">

                <div class="h3title_itempost">
                    <h3>
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <?php the_title();?>
                        </a>
                    </h3>
                </div>

            </div>
        <?php } ?> 

    </div>

<?php } ?>