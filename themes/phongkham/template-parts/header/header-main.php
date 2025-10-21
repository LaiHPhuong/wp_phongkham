<div class="header_main">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">

                <button type="button" id="trigger_mobile" class="d-lg-none">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <div class="logo_hdm">
                    <a href="<?php echo get_site_url(); ?>" title="<?php echo NAMECTY;?>">  
                        <img src="<?php echo PATH_IMG; ?>/img/logo.png" alt="<?php echo NAMECTY;?>"> 
                    </a>
                </div>

                <div id="search_mobile" class="d-lg-none">
                    <img src="<?php echo PATH_IMG; ?>/img/icon-search.png" alt="" width="20" height="20">
                </div>

                <div class="formsearch_mobile">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">

                        <input type="search" id="<?php echo $unique_id; ?>" class="input-group-field st-default-search-input search-text search-voice" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'twentyseventeen' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                        <input type="hidden" name="post_type" value="post">
                        <button type="submit" class="btn">
                            <span>Tìm kiếm</span>
                        </button>

                    </form>
                </div>

            </div>

            <div class="col-lg-8 d-lg-block d-md-none d-sm-none d-none">

                <ul class="info_hdm">
                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-address.png" alt="Địa chỉ" width="40" height="40">
                        <span><?php echo ADDRESS2;?></span>
                    </li>

                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-worktime.png" alt="Thời gian làm việc" width="40" height="40">
                        <span>
                            Thời gian làm việc <br>
                            <?php echo TIMEWORK;?>
                        </span>
                    </li>

                    <li>
                        <img src="<?php echo PATH_IMG; ?>/img/icon-phone.png" alt="Hotline tư vấn" width="40" height="40">
                        <span>
                            Hotline tư vấn <br>
                            <strong><?php echo HOTLINE;?></strong>
                        </span>
                    </li>
                </ul>

            </div>

        </div>
    </div>
</div>