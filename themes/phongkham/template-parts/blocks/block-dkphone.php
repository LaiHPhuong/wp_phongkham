<!-- ĐK PHONE-->
<section class="section_dkphone">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <div class="boxform_ssphone">
                    <span>
                        Để lại số điện thoại tại đây, bác sĩ chuyên khoa sẽ liên hệ lại tư vấn ngay.<br>
                        Mọi thông tin đều được bảo mật tuyệt đối.
                    </span>
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="text" name="sodienthoai" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" placeholder="Nhập số điện thoại..." required="">

                        <input type="hidden" name="add_new_post" value="post" />
                        <?php wp_nonce_field( 'post_nonce', 'post_nonce_field' ); ?>

                        <button type="submit" name="btn_gui_sdt">Nhận tư vấn</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>