<!-- BỆNH XÃ HỘI -->
<section class="section_benhxahoi">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">

                <div class="boxflex_titlechuyenkhoa">
                    <div class="colleft_chuyenkhoa">
                        <div class="maincat_chuyenkhoa">
                            Bệnh xã hội
                        </div>
                    </div>

                    <div class="colright_chuyenkhoa">
                        <div class="benhxahoi_tab slickcat_chuyenkhoa">
                            <?php
                            $i = 0;
                            $args = GetParentCategory(4, 8);
                            $cats = get_terms($args);
                            foreach($cats as $objCat){
                                $i++;
                                $id_subcat=$objCat->term_id;
                                ?>

                                <span class="benhxahoitab_item <?php if ($i == 1) {echo "active"; $i++;} ?>" data-id="<?php echo $id_subcat; ?>">
                                    <?php echo $objCat->name; ?>
                                </span>

                            <?php }?>

                        </div>
                    </div>
                </div>

                <div id="ajax_benhxahoi">

                    <?php
                    $args_first = GetParentCategory(4, 1);

                    $cats_first = get_terms($args_first);
                    foreach($cats_first as $objCat_first){
                        $id_first = $objCat_first->term_id;
                    }
                    ?>

                    <div class="grid_benhxahoi">

                        <?php
                        $args_filter = GetPostByID($id_first, 3, 0);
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
                        $args_filter = GetPostByID($id_first, 3, 3);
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
                        $args_filter = GetPostByID($id_first, 6, 6);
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

                </div>

            </div>
        </div>
    </div>
</section>