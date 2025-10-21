<?php
    $root = "http://".$_SERVER['HTTP_HOST'];
    $root .= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);

    define("BASE_URL","$root");
    
    define("DOMAIN",'benhviendakhoagialai.vn');

    define('NAMECTY', 'Phòng Khám Đa Khoa Tây Nguyên - Phòng Khám Đa Khoa Gia Lai');
    define('ADDRESS', '111 Trần Phú, P.Diên Hồng, TP.Pleiku, Gia Lai');
    define('ADDRESS2', '111 Trần Phú, P.Diên Hồng,<br>TP.Pleiku, Gia Lai');
    define('MAP', 'https://maps.app.goo.gl/U2derrgY3uWVvQHP9');
    define('TIMEWORK', '08:00 - 20:00 (cả tuần)');
    define('HOTLINE', '02693748888');
    define('EMAIL', 'taynguyenclinic@gmail.com');
    define('KEYWORDS', 'phòng khám đa khoa Tây Nguyên, đa khoa Tây Nguyên, phòng khám Tây Nguyên');
    define('DESCRIPTION', 'Phòng Khám Đa Khoa TÂY NGUYÊN điều trị các bệnh Phụ Khoa, Nam Khoa, bệnh trĩ, tai mũi họng, bệnh xã hội tốt nhất ..tại Thành Phố Gia Lai');

    define('actual_link', "https://benhviendakhoagialai.vn/");

    // define('LINK_CHAT', "https://ktz.zoossoft.net/LR/Chatpre.aspx?id=KTZ24441621&lng=en&p=" . actual_link);
    define('LINK_CHAT', "https://tuvan.phongkhamdakhoataynguyen.vn/LR/Chatpre.aspx?id=NIW95856058&lng=en" . actual_link);
    define('LINK_CHAT2', "https://tuvan.phongkhamdakhoataynguyen.vn/LR/Chatpre.aspx?id=NIW95856058&lng=en" . actual_link);

    define('PATH_IMG', get_template_directory_uri());
    define('NOIMAGE', get_template_directory_uri()."/img/no-image.jpg");
?>