<?php
$HL_Metabox_both =  new HL_Ajax_Metabox();

//Section 1
$section = array(
			'title' => 'Chi tiết đơn hàng',
			'post_type' => array('hl_order'),
			//'context' => 'side', // advanced ; side ; normal
			//'priority' => 'low', // low ; high; default
			'fields' => array(
								// field 1
								'hl_order_test' => array(
														'type' 	=> 'text', 
														'title'	=> 'Tiêu đề text',
														'placeholder' => 'Nhập dữ liệu'
													),
								
						)
			);
$HL_Metabox_both->add_section( $section );