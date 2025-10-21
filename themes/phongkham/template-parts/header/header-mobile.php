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
    
</div>
