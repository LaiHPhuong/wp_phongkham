<!-- NAM KHOA -->
<section class="section_namkhoa">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_sectionhome">
                    <span>Tổng hợp</span>
                    <p>Tin tức sức khỏe</p>
                </div>

                <div class="boxflex_titlechuyenkhoa">
                    <div class="colleft_chuyenkhoa">
                        <div class="maincat_chuyenkhoa">
                            Nam khoa
                        </div>
                    </div>

                    <div class="colright_chuyenkhoa">
                        <div class="namkhoa_tab slickcat_chuyenkhoa">
                            <?php
                            $i = 0;
                            $args = GetParentCategory(2, 8);
                            $cats = get_terms($args);
                            foreach($cats as $objCat){
                                $i++;
                                $id_subcat=$objCat->term_id;
                                ?>

                                <span class="namkhoatab_item <?php if ($i == 1) {echo "active"; $i++;} ?>" data-id="<?php echo $id_subcat; ?>">
                                    <?php echo $objCat->name; ?>
                                </span>

                            <?php }?>

                        </div>
                    </div>
                </div>

                <div id="ajax_namkhoa">
                    <?php
                    $args_first = GetParentCategory(2, 1);

                    $cats_first = get_terms($args_first);
                    foreach($cats_first as $objCat_first){
                        $id_first = $objCat_first->term_id;
                    }
                    ?>

                    <div class="grid_namkhoa">
                        <div class="colgrid_namkhoa">
                            <?php
                            $args_filter = GetPostByID($id_first, 1, 0);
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
                                
                            <?php } ?>


                            <?php
                            
                            $args_filter = GetPostByID($id_first, 2, 1);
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
                            <?php } ?>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>