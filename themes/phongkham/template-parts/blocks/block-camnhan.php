<!-- CẢM NHẬN KHÁCH HÀNG -->
<section class="section_camnhan">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">

                <div class="title_sectionhome">
                    <span>Cảm nhận bệnh nhân</span>
                    <p>Sau khi điều trị</p>
                </div>

                <div class="slick_camnhan">
                    <?php for ($i=0; $i < 5; $i++) { ?>
                        <div class="item_camnhan">

                            <div class="camnhan_info">
                                <div class="camnhan_img">
                                    <img src="<?php echo PATH_IMG; ?>/img/camnhan-1.jpg" alt="Cảm nhận khách hàng" width="70" height="70">
                                </div>
                                <div class="camnhan_name">
                                    <span>NGUYỄN Thị Tình</span>
                                    <p>Bán hàng, TP.Pleiku, Gia Lai</p>
                                </div>
                            </div> 

                            <div class="camnhan_des">
                                <p>
                                    Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat 
                                </p>
                                <div class="camnhan_note">
                                    <img src="<?php echo PATH_IMG; ?>/img/note.png" alt="Cảm nhận khách hàng" width="45" height="28">
                                </div>
                            </div>
                        </div>
                    <?php }?>
                </div>



            </div>
        </div>
    </div>
</section>