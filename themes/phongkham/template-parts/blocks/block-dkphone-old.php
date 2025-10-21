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

<?php if( $_SERVER['REQUEST_METHOD'] == 'POST' && !empty( $_POST['add_new_post'] ) && isset( $_POST['post_nonce_field'] ) && wp_verify_nonce( $_POST['post_nonce_field'], 'post_nonce' )) {

    $data = $_POST['sodienthoai'];
    $tv = "qwertyuioplkjhgfdsazxcvbnm></!@#$%^&*()+-*/";
    $c =1;

    if(strlen($data)>12 || strlen($data)<10){
        echo "<script> alert('mời bạn nhập lại số điện thoại'); </script>";
        echo "<script>window.location.href='".actual_link."'</script>";
    }
    else{

        for ($i=0; $i < strlen($tv); $i++) { 
            if(strpos($data,$tv[$i])!==false){
                $c=2;
                break;
            }           
        }

        if($c==2){
            echo "<script> alert('mời bạn nhập lại số điện thoại'); </script>";
            echo "<script>window.location.href='".actual_link."'</script>";
        }

        else{
            if(strlen($data)==10){
                if(substr($data,0,2)=='09' || substr($data,0,2)=='08' || substr($data,0,2)=='03' || substr($data,0,2)=='05' || substr($data,0,2)=='07'){

                    $sdt=$data."---http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
                    $ip = getClientIP();
                    $note = 'chưa';

                    $post = array(
                        'post_type' => 'pp_dkphone',
                        'post_title'    => wp_strip_all_tags($sdt),
                        'post_content'  => $note,
                        'post_status'   => 'pending',
                    );
                    $post_id = wp_insert_post($post);
                    update_post_meta($post_id, 'p2u_field_textip', $ip);
                    echo "<script> alert('Chúng tôi sẽ liên hệ tư vấn cho bạn trong thời gian sớm nhất !'); </script>";
                    echo "<script>window.location.href='".actual_link."'</script>";
                }
                else{
                    echo "<script> alert('mời bạn nhập lại số điện thoại'); </script>";
                    echo "<script>window.location.href='".actual_link."'</script>";
                }
            }

            if(strlen($data)==11){
                if(substr($data,0,2)=='01'){

                    $sdt=$data."---http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
                    $ip = getClientIP();
                    $note = 'chưa';

                    $post = array(
                        'post_type' => 'pp_dkphone',
                        'post_title'    => wp_strip_all_tags($sdt),
                        'post_content'  => $note,
                        'post_status'   => 'pending',
                    );
                    $post_id = wp_insert_post($post);
                    update_post_meta($post_id, 'p2u_field_textip', $ip);
                    echo "<script> alert('Chúng tôi sẽ liên hệ tư vấn cho bạn trong thời gian sớm nhất !'); </script>";
                    echo "<script>window.location.href='".actual_link."'</script>";
                }
                else{
                    echo "<script> alert('mời bạn nhập lại số điện thoại'); </script>";
                    echo "<script>window.location.href='".actual_link."'</script>";
                }
            }
        }
    }

}?>