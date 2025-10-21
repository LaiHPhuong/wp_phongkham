<!-- BỆNH TRĨ -->
<section class="section_benhtri">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">

                <div class="boxflex_titlechuyenkhoa">
                    <div class="colleft_chuyenkhoa">
                        <div class="maincat_chuyenkhoa">
                            Bệnh trĩ
                        </div>
                    </div>

                    <div class="colright_chuyenkhoa">
                        <div class="benhtri_tab slickcat_chuyenkhoa">
                            <?php
                            $i = 0;
                            $args = GetParentCategory(6, 8);
                            $cats = get_terms($args);
                            foreach($cats as $objCat){
                                $i++;
                                $id_subcat=$objCat->term_id;
                                ?>

                                <span class="benhtritab_item <?php if ($i == 1) {echo "active"; $i++;} ?>" data-id="<?php echo $id_subcat; ?>">
                                    <?php echo $objCat->name; ?>
                                </span>

                            <?php }?>

                        </div>
                    </div>
                </div>

                <div id="ajax_benhtri">

                    <?php
                    $args_first = GetParentCategory(6, 1);

                    $cats_first = get_terms($args_first);
                    foreach($cats_first as $objCat_first){
                        $id_first = $objCat_first->term_id;
                    }
                    ?>

                    <div class="grid_benhtri">
                        <div class="colgrid_benhtri">
                            <?php
                            $args_filter = GetPostByID($id_first, 1, 0);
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
                                $args_filter = GetPostByID($id_first, 4, 1);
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
                                $args_filter = GetPostByID($id_first, 5, 4);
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
                                $args_filter = GetPostByID($id_first, 4, 9);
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

                </div>

            </div>
        </div>
    </div>
</section>