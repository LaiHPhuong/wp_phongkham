<div class="d-lg-none opacity_menu"></div>

<div class="menu_mobile d-lg-none">

    <?php 
    wp_nav_menu(array(
        'theme_location' => 'top',
        'menu_id'        => 'ulmenumobile',
        'menu_class'        => 'ulmenumobile',
        'container'     => false,
        'walker'    => new P2U_Nav_Walker_Mobile
    ) ); 
    ?>
    
    <!-- <ul class="ulmenu_mobile">
        <?php
        $i=0;
        $args = GetCategory(10);
        $cats = get_terms($args);
        foreach($cats as $objCat){
            $id_cat = $objCat->term_id;
            $link_cat = get_term_link($objCat->slug, $objCat->taxonomy);
            ?>
            <li class="has-sub <?php echo $id_cat; ?> <?php if($i==1){echo 'active';};?> ">
                <a title="<?php echo $objCat->name; ?>">
                    <span  onclick="window.location.href='<?php echo $link_cat; ?>'">
                        <?php echo $objCat->name; ?>
                    </span>
                </a>
                <ul>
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
    </ul> -->
    
</div>
