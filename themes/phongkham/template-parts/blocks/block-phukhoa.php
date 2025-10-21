<!-- PHỤ KHOA -->
<section class="section_phukhoa">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">

                <div class="boxflex_titlechuyenkhoa">
                    <div class="colleft_chuyenkhoa">
                        <div class="maincat_chuyenkhoa">
                            Phụ khoa
                        </div>
                    </div>

                    <div class="colright_chuyenkhoa">
                        <div class="phukhoa_tab slickcat_chuyenkhoa">
                            <?php
                            $i = 0;
                            $args = GetParentCategory(3, 8);
                            $cats = get_terms($args);
                            foreach($cats as $objCat){
                                $i++;
                                $id_subcat=$objCat->term_id;
                                ?>

                                <span class="phukhoatab_item <?php if ($i == 1) {echo "active"; $i++;} ?>" data-id="<?php echo $id_subcat; ?>">
                                    <?php echo $objCat->name; ?>
                                </span>

                            <?php }?>

                        </div>
                    </div>
                </div>

                <div id="ajax_phukhoa">

                    <?php
                    $args_first = GetParentCategory(3, 1);

                    $cats_first = get_terms($args_first);
                    foreach($cats_first as $objCat_first){
                        $id_first = $objCat_first->term_id;
                    }
                    ?>

                    <div class="grid_phukhoa">
                        <?php
                        $args_filter = GetPostByID($id_first, 1, 0);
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
                            $args_filter = GetPostByID($id_first, 10, 1);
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
                            $args_filter = GetPostByID($id_first, 5, 11);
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

                </div>

            </div>
        </div>
    </div>
</section>