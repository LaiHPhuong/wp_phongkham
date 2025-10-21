<?php
define('HL_MTB_PREFIX', 'hl_mtb_');

//Include Helper
require_once (dirname(__FILE__) . '/inc/helper_get.php');

class HL_Ajax_Metabox {
	public $arr_sections = array();
	public $arr_type = array('text', 'textarea', 'repeater', 'select', 'checkbox', 'radio', 'checkboxs', 'editor', 'file');
	public $prefix = HL_MTB_PREFIX;
	
	function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'register_admin_css_js' ));
		$this->arr_sections = $arr_sections;
		add_action( 'add_meta_boxes', array($this, 'add_metabox_post_type') );
		add_action( 'save_post', array($this, 'save'), 10, 2 );
	}
	
	public function get_css_uri(){
		$str_path = str_replace("\\","/", dirname(__FILE__) );
		$arr_path = explode("/themes/", $str_path); 
		$uri_css = get_theme_root_uri() . '/'. $arr_path[1] . '/assets/css';
		return $uri_css;
	}
	
	public function get_js_uri(){
		$str_path = str_replace("\\","/", dirname(__FILE__) );
		$arr_path = explode("/themes/", $str_path); 
		$uri_js = get_theme_root_uri() . '/'. $arr_path[1] . '/assets/js';
		return $uri_js;
	}
	
	function register_admin_css_js(){
		// Css ---------------
		wp_register_style( $this->prefix.'admin-styles.css', $this->get_css_uri() . '/admin-styles.css', false, '1.0.0' );
		wp_enqueue_style( $this->prefix.'admin-styles.css' );
		
		// Js ---------------
		wp_enqueue_script( $this->prefix.'admin-script.js', $this->get_js_uri() . '/admin-script.js' , array(), '1.0', true );
	}
	
	function set_arr_sections( $new_sections ){
		$this->arr_sections = $new_sections;
	}
	
	function get_arr_sections(){
		return $this->arr_sections;
	}
	
	function add_section( $section ){
		$arr_sections = $this->get_arr_sections();
		$arr_sections[] = $section;
		$this->arr_sections = $arr_sections;
	}
	
	//Save meta option
	function save_text( $field, $post_id ){
		$key = $field['key'];
		if(isset($_POST[$key]) ){
			update_post_meta( $post_id, $key, $_POST[$key] );
		}
	}
	
	function save_default( $field, $post_id ){
		$key = $field['key'];
		update_post_meta( $post_id, $key, $_POST[$key] );
	}
	
	
	function save_repeater( $field, $post_id ){
		$repeater_fields = $field['fields'];
		if(isset($_POST) ){
			$arr_data = array();
			$key = $field['key'];
			foreach($repeater_fields as $k => $f){
				$repeater_key = $key. '_' . $k;
				$arr_val_repeater_key = $_POST[$repeater_key];
				foreach($arr_val_repeater_key as $j => $v){
					if(!$arr_data[$j]){
						$arr_data[$j] = array($k => $v); 
					}else{
						$old = $arr_data[$j];
						$old[$k] = $v;
						$arr_data[$j] = $old;
					}
				}
			}

			if($arr_data){
				$field_type = $field['type'];
				$arr_field_data = array('type'=>$field_type, 'arr_data'=>$arr_data);
				update_post_meta( $post_id, $key, serialize($arr_field_data) );
			}
		}
	}
	
	function save_field($field, $post_id){
		$type = $field['type'];
		if( in_array($type, $this->arr_type) ){
			switch($type){
				case "repeater":
					$this->save_repeater( $field, $post_id );
				break;
				
				case "checkbox":
					$this->save_default( $field, $post_id );
				break;
				
				case "checkboxs":
					$this->save_default( $field, $post_id );
				break;
				
				default:
					$this->save_text( $field, $post_id );
				break;
			}
		}
	}
	
	function save( $post_id, $post ){
		if($_POST){
			$post_type = $post->post_type;
			$arr_sections = $this->get_arr_sections();
			if($arr_sections){
				$file_template_php = basename( get_post_meta( get_the_ID() , '_wp_page_template', true) );
				foreach( $arr_sections as $section ){
					$arr_post_type = $section['post_type'];
					if($file_template_php && in_array($file_template_php, $arr_post_type ) ){
						$arr_post_type[] = 'page';
					}
					
					if( in_array($post_type, $arr_post_type) ){
						$arr_fields = $section['fields'];
						foreach($arr_fields as $k => $field){ 
							$field['key'] = $this->prefix . $k;
							$this->save_field($field, $post_id);
						}
					}
				}
			}
		}
	}
	//Save meta option end----------------------------------------

	function add_metabox_post_type() {
		$arr_sections = $this->get_arr_sections();
		if($arr_sections){
			$arr_post_type_all = array();
			$file_template_php = basename( get_post_meta( get_the_ID() , '_wp_page_template', true) );
			foreach( $arr_sections as $section ){
				$id = uniqid( sanitize_title( $section['title'] ) . "_" );
				$title = __( $section['title'], 'website366com' );
				$arr_post_type = $section['post_type']; // array
				
				if($file_template_php && in_array($file_template_php, $arr_post_type ) ){
					$arr_post_type[] = 'page';
				}
				$context = ($section['context']) ? $section['context'] : 'normal'; // advanced ; side ; normal
				$priority = ($section['priority']) ? $section['priority'] : 'default'; // low ; high; default
				$callback_args =  array( $section );
				add_meta_box( $id, $title, array($this, 'create_metabox_html'), $arr_post_type, $context, $priority, $callback_args);
			}
		}
	}
	
	//Create meta field
	function create_text( $field, $post_id){
		$key = $field['key'];
		$title = $field['title']; 
		$placeholder = $field['placeholder'];
		$val = get_post_meta($post_id, $key, true);
		$is_repeater = $field['is_repeater'];
		$data = $field['data'];
		if($data){
			$val = $data;
		}
	?>
    	<p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <input type="text" name="<?= $key ?><?php if($is_repeater) echo '[]'; ?>" id="<?= $key ?>" value="<?= $val ?>" style="width:100%" placeholder="<?= $placeholder ?>" class="w366-mtb-text">
        </p>
    <?php
	}
	
	function create_textarea( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$placeholder = $field['placeholder'];
		$val = get_post_meta($post_id, $key, true);
		$is_repeater = $field['is_repeater'];
		$data = $field['data'];
		if($data){
			$val = $data;
		}
	?>
    	<p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <textarea class="w366-mtb-textarea" rows="1" cols="40" name="<?= $key ?><?php if($is_repeater) echo '[]'; ?>" id="<?= $key ?>" style="width:100%" placeholder="<?= $placeholder ?>"><?= $val ?></textarea>
        </p>
    <?php
	}
	
	function create_select( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$arr_options = $field['options'];
		$val = get_post_meta($post_id, $key, true);
	?>
    	<p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <select class="w366-mtb-select" name="<?= $key ?>" id="<?= $key ?>">
                <?php 
				if($arr_options){
					foreach($arr_options as $v => $label){
					?>
                    	<option <?php if($val == $v){ ?>selected<?php } ?> value="<?= $v ?>"><?= $label ?></option>
                    <?php
					}
				}
				?>
            </select>
        </p>
    <?php
	}
	
	function create_checkbox( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$val = get_post_meta($post_id, $key, true);
	?>
    	<p>
        	<input type="checkbox" class="w366-mtb-checkbox" <?php if($val){ ?>checked<?php } ?> name="<?= $key ?>" id="<?= $key ?>" />
            <label for="<?= $key ?>"><?= $title ?></label>
        </p>
    <?php
	}
	
	function create_multiple_checkbox( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$horizontal = $field['horizontal'];
		$arr_options = $field['options'];
		$val = get_post_meta($post_id, $key, true);
		if(!is_array($val)) $val = array();
		?>
        <p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <ul class="w366-mtb-radio <?php if($horizontal) echo 'horizontal'; ?>">
            <?php 
			if($arr_options){
				$j = 0;
				foreach($arr_options as $v => $label){
				?>
					<li><input <?php if( in_array($v, $val) ){ ?> checked <?php } ?> type="checkbox" id="<?= $key.$v ?>" name="<?= $key ?>[]" value="<?= $v ?>" /> <label for="<?= $key.$v ?>"><?= $label ?></label></li>
				<?php
					$j++;
				}
			}
			?>
            </ul>
        </p>
        <?php
	}
	
	function create_radio( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$horizontal = $field['horizontal'];
		$arr_options = $field['options'];
		$val = get_post_meta($post_id, $key, true);
	?>
    	<p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <ul class="w366-mtb-radio <?php if($horizontal) echo 'horizontal'; ?>">
            <?php 
			if($arr_options){
				$j = 0;
				foreach($arr_options as $v => $label){
					$checked = '';
					if($val){
						if($val == $v) $checked = 'checked';
					}else{
						if(!$j)$checked = 'checked';
					}
					
				?>
					<li><input <?= $checked ?> type="radio" id="<?= $key.$v ?>" name="<?= $key ?>" value="<?= $v ?>" /> <label for="<?= $key.$v ?>"><?= $label ?></label></li>
				<?php
					$j++;
				}
			}
			?>
            </ul>
        </p>
    <?php
	}
	
	function create_repeater( $field, $post_id ){
		$repeater_fields = $field['fields'];
		if($repeater_fields){
			$title = $field['title'];
			$key = $field['key'];
			$arr_val = unserialize(get_post_meta($post_id, $key, true)); 
			echo '<div id="'.$key.'" class="w366-mtb-group repeater">';
					echo '<h4 class="w366-mtb-title">'.$title.'</h4>';
					echo '<div class="w366-mtb-data js-w366-mtb-sortable">';
						if($arr_val){  //var_dump($arr_val);exit;
							$arr_data = $arr_val['arr_data'];
							foreach($arr_data as $j => $repeater_it){
								if($repeater_it){
									echo '<div class="w366-mtb-repeater-item item sortable-item">
											<span class="dashicons dashicons-no-alt remove"></span>';
												foreach($repeater_it as $field_key => $field_data){
													$f = $repeater_fields[$field_key];
													$f['key'] = $key. '_' . $field_key;
													$f['is_repeater'] = 1;
													$f['data'] = $field_data;
													$this->create_field( $f, $post_id);
												}
									echo '</div>';
								}
							}
						}else{
							echo '<div class="w366-mtb-repeater-item item sortable-item">
									<span class="dashicons dashicons-no-alt remove"></span>';
										foreach($repeater_fields as $k => $f){
											$f['key'] = $key. '_' . $k; // name repeater field include name of parent
											$f['is_repeater'] = 1;
											$this->create_field( $f, $post_id);
										}
							echo '</div>';
						}
					echo '</div>';
					echo '<button type="button" class="button js-w366-mtb-repeater-btn" data-parent="#'.$key.'">Thêm</button>';
			echo '</div>';
		}
	}
	
	function create_editor( $field, $post_id ){
		$key = $field['key'];
		$title = $field['title'];
		$default = $field['default'];
		$val = get_post_meta($post_id, $key, true);
		$editor_id = $key;
	?>
    	<p>
            <label for="<?= $key ?>"><?= $title ?></label>
            <?php 
				$settings = array( 
									'media_buttons' => true, 
									'editor_height'=> ($field['height']) ? $field['height'] : 300,
									);
				wp_editor( $val, $editor_id, $settings ); 
			?>
        </p>
    <?php
	}
	
	function create_file( $field, $post_id){
		$key = $field['key'];
		$title = $field['title']; 
		$placeholder = $field['placeholder'];
		$val = get_post_meta($post_id, $key, true);
		$is_repeater = $field['is_repeater'];
		$data = $field['data']; 
		if($data){
			$val = $data;
		}
		
		$file_id = uniqid('file_id_');
	?>
    	<div class="w366-mtb-file-p">
        	<?php 
			if($val){
				$id_attachment = attachment_url_to_postid($val);
				$filename = basename ( get_attached_file( $id_attachment ) );
				$size = size_format ( filesize( get_attached_file( $id_attachment ) ) );
				
				//var_dump( wp_get_attachment_image($id_attachment, '', true) );
			?>
            <div class="w366-mtb-bao-file">
            	<?php echo wp_get_attachment_image($id_attachment, '', true);?><span><?php echo $filename; ?></span> (<?php echo $size; ?>)
            </div>
            <?php
			}
			?>
            <input rel="<?php echo $file_id; ?>" type="text" name="<?= $key ?><?php if($is_repeater) echo '[]'; ?>" id="<?= $key ?>" value="<?= $val ?>" style="width:100%;" placeholder="<?= $placeholder ?>" class="w366-mtb-file">
            <button id="<?php echo $file_id; ?>" type="button" class="button" onClick="w366_mtb_init_file(this);">Tải file lên</button>
        </div>
        <p></p>
    <?php
	}
	
	function create_field( $field, $post_id ){
		$type = $field['type'];
		if( in_array($type, $this->arr_type) ){
			switch($type){
				case "text":
					$this->create_text( $field, $post_id );
				break;
				
				case "textarea":
					$this->create_textarea( $field, $post_id );
				break;
				
				case "select":
					$this->create_select( $field, $post_id );
				break;
				
				case "checkbox":
					$this->create_checkbox( $field, $post_id );
				break;
				
				case "checkboxs":
					$this->create_multiple_checkbox( $field, $post_id );
				break;
				
				case "radio":
					$this->create_radio( $field, $post_id );
				break;
				
				case "repeater":
					$this->create_repeater( $field, $post_id );
				break;
				
				case "editor":
					$this->create_editor( $field, $post_id );
				break;
				
				case "file":
					$this->create_file( $field, $post_id );
				break;
			}
		}
	}
	
	//Create meta field end-----------------------------------------
	
	function create_metabox_html( $post, $callback_args ){
		$post_id = $post->ID;
		$arr_fields = $callback_args['args'][0]['fields'];
		if($arr_fields){
			foreach($arr_fields as $k => $field){ 
				$field['key'] = $this->prefix . $k;
				$this->create_field( $field, $post_id);
			}
		}else{
		?>
        	<p>Chưa có field nào của section này được khai báo</p>
        <?php
		}
	}
}

function hl_get_field( $field_key ){
	global $post;
	
	$post_id = $post->ID;
	$key = HL_MTB_PREFIX . $field_key;
	$val = get_post_meta($post_id, $key, true);
	
	return $val;
}

//Include Option Metabox
require_once ( dirname(__FILE__) .'/options/options.php' );