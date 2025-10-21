<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);


include '../base_define.php';

if (isset($_POST['id'])) {
    ?>

    <div class="grid_phukhoa">
        <?php
        $args_filter = GetPostByID($_POST['id'], 1, 0);
        $the_query0 = new WP_query($args_filter);

        while ($the_query0->have_posts()){
            $the_query0->the_post(); 
            ?>
            <div class="colgridleft_phukhoa">
                <div class="itempost_three">
                    <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="490" height="310">
                        <h3><?php the_title();?></h3>
                    </a>
                </div>
            </div>
        <?php }?>

        <div class="colgridright_phukhoa">
            <?php
            $args_filter = GetPostByID($_POST['id'], 10, 1);
            $the_query1 = new WP_query($args_filter);

            while ($the_query1->have_posts()){
                $the_query1->the_post(); 
                ?>
                <div class="h3title_itempost">
                    <h3>
                        <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                            <?php the_title();?>
                        </a>
                    </h3>
                </div>
            <?php }?>
        </div>
    </div>

    <div class="grid_phukhoa2">
        <?php
        $args_filter = GetPostByID($_POST['id'], 5, 11);
        $the_query11 = new WP_query($args_filter);

        while ($the_query11->have_posts()){
            $the_query11->the_post(); 
            ?>
            <div class="colgrid_phukhoa2">
                <div class="itempost_one">
                    <a href="<?php the_permalink();?>" title="<?php the_title();?>">
                        <img onerror="if(this.src!='<?=NOIMAGE;?>') this.src = '<?=NOIMAGE;?>';" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title();?>" width="226" height="143">
                        <h3><?php the_title();?></h3>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

<?php } ?>