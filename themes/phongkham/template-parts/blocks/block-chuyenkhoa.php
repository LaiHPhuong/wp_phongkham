<!-- CHUYÊN KHOA -->
<section class="section_chuyenkhoa">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <div class="title_sectionhome">
                    <span>CHUYÊN KHOA ĐIỀU TRỊ</span>
                    <p>Tại phòng khám tây nguyên</p>
                </div>

                <div class="boxchuyenkhoa_one">

                    <div class="colchuyenkhoa_one">
                        <div class="itemchuyenkhoa_one">
                            <a href="<?php echo get_site_url();?>pha-thai-98/" title="Phá thai">
                                <img src="<?php echo PATH_IMG; ?>/img/ckone-phathai.png" alt="Phá thai" width="41" height="65">
                            </a>
                            <a href="<?php echo get_site_url();?>/chuyen-muc/pha-thai/" title="Phá thai">
                                <p>
                                    Phá thai
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="colchuyenkhoa_one">
                        <div class="itemchuyenkhoa_one">
                            <a href="<?php echo get_site_url();?>nam-khoa-74/" title="Nam khoa">
                                <img src="<?php echo PATH_IMG; ?>/img/ckone-namkhoa.png" alt="Nam khoa" width="51" height="59">
                            </a>
                            <a href="<?php echo get_site_url();?>/chuyen-muc/nam-khoa/" title="Nam khoa">
                                <p>
                                    Nam khoa
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="colchuyenkhoa_one">
                        <div class="itemchuyenkhoa_one">
                            <a href="<?php echo get_site_url();?>phu-khoa-75/" title="Phụ khoa">
                                <img src="<?php echo PATH_IMG; ?>/img/ckone-phukhoa.png" alt="Phụ khoa" width="51" height="63">
                            </a>
                            <a href="<?php echo get_site_url();?>/chuyen-muc/phu-khoa/" title="Phụ khoa">
                                <p>
                                    Phụ khoa
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="colchuyenkhoa_one">
                        <div class="itemchuyenkhoa_one">
                            <a href="<?php echo get_site_url();?>benh-xa-hoi-76/" title="Bệnh xã hội">
                                <img src="<?php echo PATH_IMG; ?>/img/ckone-benhxahoi.png" alt="Bệnh xã hội" width="61" height="61">
                            </a>
                            <a href="<?php echo get_site_url();?>/chuyen-muc/benh-xa-hoi/" title="Bệnh xã hội">
                                <p>
                                    Bệnh xã hội
                                </p>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="grid_chuyenkhoa">
                    <?php
                    $args = GetCategory(10);
                    $cats = get_terms($args);
                    foreach($cats as $objCat){
                        $id_cat = $objCat->term_id;
                        $link_cat = get_term_link($objCat->slug, $objCat->taxonomy);

                        $key_meta = get_term_meta( $objCat->term_id, 'custom_term_meta', true );
                        if ($key_meta) {
                            $show = $key_meta['custom_selectshow'];
                            $img_url = $key_meta['custom_img'];
                        }else{
                            $show ='';
                        }
                        
                        if ($show == 1) {   
                            ?>

                            <div class="chuyenkhoa_item">
                                <div class="chuyenkhoa_left">
                                    <img src="<?php echo $img_url; ?>" alt="<?php echo $objCat->name; ?>" width="40" height="40">
                                    <a href="<?php echo $link_cat; ?>" title="<?php echo $objCat->name; ?>">
                                        <?php echo $objCat->name; ?>
                                    </a>
                                </div>
                                <div class="chuyenkhoa_right">

                                    <?php
                                    $args_sub = GetParentCategory($id_cat, 10);
                                    $cats_sub = get_terms($args_sub);
                                    foreach($cats_sub as $objCat_sub){
                                        $link_catsub = get_term_link($objCat_sub->slug, $objCat_sub->taxonomy);
                                        ?>
                                        <a href="<?php echo $link_catsub; ?>" title="<?php echo $objCat_sub->name; ?>">
                                            <?php echo $objCat_sub->name; ?>
                                        </a>
                                    <?php }?>

                                </div>
                            </div>
                    <?php }}?>
                </div>

            </div>
        </div>
    </div>
</section>