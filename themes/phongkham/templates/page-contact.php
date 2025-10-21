<?php
/* Template Name: Liên hệ */
get_header(); ?>


<div class="page_lienhe">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="box_pagelienhe">
                    <img src="<?php echo bloginfo('template_directory');?>/vimgsrc/bg-pagecontact.jpg">

                    <div class="absolute_box_pagelienhe">
                        <div class="th_box_pagelienhe">
                            Contact <span>Ostudio</span>
                        </div>
                        <div class="descr_box_pagelienhe">
                            Say something to start a live chat
                        </div>
                    </div>

                    <div class="absoluteform_box_pagelienhe">
                        <div class="form_pagelienhe">
                            <?php
                            echo do_shortcode('[contact-form-7 id="14" title="Form liên hệ 1"]');
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 col-md-6 col-sm-12 col-12">
                <div class="info__plt">
                    <h2>
                        <?php echo hl_get_option('company_name');?>
                    </h2>
                    <address>
                        <?php echo hl_get_option('company_address');?>
                    </address>
                    <p>
                        <b>Điện thoại:</b> <?php echo hl_get_option('company_hotline');?>
                    </p>
                    <p>
                        <b>Email:</b> <?php echo hl_get_option('company_email');?>
                    </p>
                </div>
            </div>
            <div class="col-lg-7 col-md-6 col-sm-12 col-12">
                <div class="ggmap__plt">
                    <?php echo hl_get_option('company_ggmap'); ?>
                </div>
            </div>
        </div>

    </div>
</div>

<style type="text/css">
    .form_pagelienhe form .btnsubmit_contact:after{
        content: '';
        background-image: url(<?php echo bloginfo('template_directory');?>/vimgsrc/letter_send.png);
        background-repeat: no-repeat;
        background-size: contain;
        background-position: center;
        width: 240px;
        height: 115px;
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }
</style>

<?php get_footer();
