<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);


include '../base_define.php';

if (isset($_POST['id'])) {
    ?>

    <div class="grid_benhtri">
        <div class="colgrid_benhtri">
            <?php
            $args_filter = GetPostByID($_POST['id'], 1, 0);
            $the_query0 = new WP_query($args_filter);

            while ($the_query0->have_posts()){
                $the_query0->the_post(); 
                ?>
                <div class="itempost_three">
                    <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="575" height="365">
                        <h3><?php the_title();?></h3>
                    </a>
                </div>
            <?php } ?>

            <div class="gridleft_benhtri">
                <?php
                $args_filter = GetPostByID($_POST['id'], 4, 1);
                $the_query4 = new WP_query($args_filter);

                while ($the_query4->have_posts()){
                    $the_query4->the_post(); 
                    ?>
                    <div class="colgridleft_benhtri">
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
        </div>

        <div class="colgrid_benhtri">

            <div class="gridright_benhtri">
                <?php
                $args_filter = GetPostByID($_POST['id'], 5, 4);
                $the_query5 = new WP_query($args_filter);

                while ($the_query5->have_posts()){
                    $the_query5->the_post(); 
                    ?>
                    <div class="colgridright_benhtri">
                        <div class="itempost_three">
                            <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                                <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="280" height="175">
                                <h3><?php the_title();?></h3>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="gridleft_benhtri">
                <?php
                $args_filter = GetPostByID($_POST['id'], 4, 9);
                $the_query9 = new WP_query($args_filter);

                while ($the_query9->have_posts()){
                    $the_query9->the_post(); 
                    ?>
                    <div class="colgridleft_benhtri">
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

        </div>

    </div>

<?php } ?>