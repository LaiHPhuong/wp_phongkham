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

                    APIsendphone($sdt,$note,$ip);

                    echo "<script>alert('Số điện thoại ".$data." của bạn đã được gửi đến chúng tôi. Chúng tôi sẽ gọi lại cho bạn trong thời gian sớm nhất!' );</script>";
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

                    APIsendphone($sdt,$note,$ip);

                    echo "<script>alert('Số điện thoại ".$data." của bạn đã được gửi đến chúng tôi. Chúng tôi sẽ gọi lại cho bạn trong thời gian sớm nhất!' );</script>";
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