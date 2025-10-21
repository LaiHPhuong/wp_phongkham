<!-- BANNER -->
<section class="slider_home">
    <?php for ($i=0; $i < 1; $i++) { ?>
        <?php if (!wp_is_mobile()){ ?>
            <div class="item__slider_home">
                <img src="<?php echo PATH_IMG; ?>/img/banner-gialai.jpg"  alt="<?php echo NAMECTY;?>" width="1920" height="730"/>
            </div>
        <?php }else{ ?>
            <div class="item__slider_home">
                <img src="<?php echo PATH_IMG; ?>/img/banner-gialaimo.jpg" alt="<?php echo NAMECTY;?>" width="425" height="215"/>
            </div>
        <?php }?>
    <?php }?>
</section>