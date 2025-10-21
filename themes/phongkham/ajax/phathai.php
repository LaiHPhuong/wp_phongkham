<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);


include '../base_define.php';

if (isset($_POST['id'])) {
    ?>

    <div class="grid_phathai">
        <div class="colleftgrid_phathai">

            <?php
            $args_filter = GetPostByID($_POST['id'], 2, 0);
            $the_query0 = new WP_query($args_filter);

            while ($the_query0->have_posts()){
                $the_query0->the_post(); 
                ?>
                <div class="itempost_four">
                    <div class="img_itempost_four">
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="300" height="185">
                        </a>
                    </div>

                    <div class="info_itempost_four">
                        <h3>
                            <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                                <?php the_title();?>
                            </a>
                        </h3>

                        <div class="descr">
                            <?php echo wp_trim_words( get_the_content(), 25, '...' ); ?>
                        </div>

                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            Đọc tiếp
                        </a>
                    </div>
                </div>
            <?php } ?>

        </div>

        <div class="colrightgrid_phathai">

            <div class="gridright_phathai">
                <?php
                $args_filter = GetPostByID($_POST['id'], 2, 2);
                $the_query2 = new WP_query($args_filter);

                while ($the_query2->have_posts()){
                    $the_query2->the_post(); 
                    ?>
                    <div class="colgridright_phathai">
                        <div class="itempost_five">
                            <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                                <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="235" height="150">

                                <h3><?php the_title();?></h3>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php
            $args_filter = GetPostByID($_POST['id'], 6, 4);
            $the_query4 = new WP_query($args_filter);

            while ($the_query4->have_posts()){
                $the_query4->the_post(); 
                ?>
                <div class="h3title_itempost">
                    <h3>
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <?php the_title();?>
                        </a>
                    </h3>
                </div>
            <?php } ?>

        </div>

    </div>

<?php } ?>