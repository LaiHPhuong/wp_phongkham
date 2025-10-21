<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);


include '../base_define.php';

if (isset($_POST['id'])) {
    ?>

    <div class="grid_namkhoa">
        <div class="colgrid_namkhoa">
            <?php
            
            $args_filter = GetPostByID($_POST['id'], 1, 0);
            $the_query0 = new WP_query($args_filter);

            while ($the_query0->have_posts()){
                $the_query0->the_post(); 
                ?>

                <div class="itempost_seven">
                    <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="353" height="224">
                        <div class="info_itempost_seven">
                            <h3>
                                <?php the_title();?>
                            </h3>
                            <div class="date">
                                Ngày đăng: <?php echo get_the_date('d/m/Y'); ?>
                            </div>
                        </div>
                    </a>
                </div>

            <?php }wp_reset_postdata(); ?>


            <?php
            
            $args_filter = GetPostByID($_POST['id'], 2, 1);
            $the_query2 = new WP_query($args_filter);

            while ($the_query2->have_posts()){
                $the_query2->the_post();
                ?>
                <div class="itempost_eight">
                    <div class="img_itempost_eight">
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo $data['TieuDe'] ?>" width="120" height="75">
                        </a>
                    </div>
                    <div class="title_itempost_eight">
                        <h3>
                            <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                                <?php the_title();?>
                            </a>
                        </h3>
                        <div class="date">
                            Ngày đăng: <?php echo get_the_date('d/m/Y'); ?>
                        </div>
                    </div>
                </div>
            <?php }wp_reset_postdata(); ?>

        </div>

    </div>

<?php } ?>