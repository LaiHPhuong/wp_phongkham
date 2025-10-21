<div class="header_bottom d-lg-block d-md-none d-sm-none d-none">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                <!-- <div class="menu_hdb">
                    <ul>
                        <li>
                            <a href="<?php echo get_site_url(); ?>" title="Trang chủ" class="home">
                                Trang chủ
                            </a> 
                        </li>

                        <li>
                            <a href="<?php echo get_site_url(); ?>" title="Danh mục bệnh">
                                Danh mục bệnh
                            </a>

                            <ul class="submenu">
                                <?php
                                $args = GetCategory(10);
                                $cats = get_terms($args);
                                foreach($cats as $objCat){
                                    $id_cat = $objCat->term_id;
                                    $link_cat = get_term_link($objCat->slug, $objCat->taxonomy);
                                    ?>
                                    <li>
                                        <a href="<?php echo $link_cat; ?>" title="<?php echo $objCat->name; ?>">
                                            <?php echo $objCat->name; ?>
                                        </a>
                                        <ul class="submenu_2">
                                            <?php
                                            $args_sub = GetParentCategory($id_cat, 10);
                                            $cats_sub = get_terms($args_sub);
                                            foreach($cats_sub as $objCat_sub){
                                                $link_catsub = get_term_link($objCat_sub->slug, $objCat_sub->taxonomy);
                                                ?>
                                                <li>
                                                    <a href="<?php echo $link_catsub; ?>" title="<?php echo $objCat_sub->name; ?>">
                                                        <?php echo $objCat_sub->name; ?>
                                                    </a>
                                                </li>
                                            <?php }?>
                                        </ul>
                                    </li>
                                <?php }?>
                            </ul>

                        </li>

                        <li>
                            <a href="" title="Giới thiệu">
                                Giới thiệu
                            </a> 
                        </li>
                        <li>
                            <a href="" title="Cơ sở vật chất">
                                Cơ sở vật chất
                            </a> 
                        </li>
                        <li>
                            <a href="" title="Liên hệ">
                                Liên hệ
                            </a> 
                        </li>
                    </ul>
                </div> -->

                <?php
                wp_nav_menu( array(
                    'theme_location' => 'top',
                    'menu_id'        => 'menu_main',
                    'menu_class'        => 'menu_main',
                    'container'     => false,
                    'walker'    => new P2U_Nav_Walker
                ));?>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <div class="search_hdb">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">

                        <input type="search" id="<?php echo $unique_id; ?>" class="input-group-field st-default-search-input search-text search-voice" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'twentyseventeen' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                        <input type="hidden" name="post_type" value="post">
                        <button type="submit" class="btn" id="btn-searh">
                            <span>Tìm kiếm</span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
