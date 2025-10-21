<div class="footer_main">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <a class="logo_ftm" href="<?php echo get_site_url(); ?>" title="<?php echo NAMECTY;?>">
                    <img src="<?php echo PATH_IMG; ?>/img/logo-ft.png" alt="<?php echo NAMECTY;?>" width="200" height="70"> 
                </a>

                <ul class="info_ftm">
                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-ft1.png" alt="<?php echo NAMECTY;?>" width="16" height="16">
                        <p><?php echo ADDRESS;?></p>
                    </li>
                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-ft2.png" alt="<?php echo NAMECTY;?>" width="16" height="16">
                        <p>Hotline tư vấn: <strong><?php echo HOTLINE;?></strong></p>
                    </li>
                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-ft3.png" alt="<?php echo NAMECTY;?>" width="16" height="16">
                        <p><?php echo TIMEWORK;?></p>
                    </li>
                </ul>

            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <h3 class="titlehead_ftm">
                    Bài viết mới
                </h3>

                <ul class="post_ftm">
                    <?php
                    $args_filter = array(
                        'post_type' => array('post'),
                        'posts_per_page' => 8,
                        'orderby'   => 'date',
                        'order' => 'desc'
                    );
                    $the_query = new WP_query($args_filter);
                    while ($the_query->have_posts()){
                        $the_query->the_post();
                    ?>

                    <li>
                        <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </li>
                    <?php }?>
                </ul>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <h3 class="titlehead_ftm">
                    Đăng ký nhận tư vấn
                </h3>

                <div class="sloganform_ftm">
                    Nếu bạn gặp những triệu chứng bất thường, hãy để lại thông tin bên dưới để được tư vấn miễn phí. Mọi thông tin sẽ được bảo mật tuyệt đối.
                </div>

                <div class="form_ftm">
                    <form method="post">
                        <input type="text" name="hoten" placeholder="Họ tên">
                        <input type="text" name="sodienthoai" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" placeholder="Nhập số điện thoại..." required="">
                        <textarea name="trieuchung" placeholder="Triệu chứng" rows="5"></textarea>

                        <input type="hidden" name="add_new_post" value="post" />
                        <?php wp_nonce_field( 'post_nonce', 'post_nonce_field' ); ?>
                        
                        <button type="submit" name="btn_gui_sdt" class="btn">Đăng ký ngay</button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>