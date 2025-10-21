//------------------------------------------
    //Metabox Admin JS
//------------------------------------------
jQuery(document).ready(function() {
	w366_mtb_init_remove_item();
	w366_mtb_init_sortable();
	
	/*repeater field*/
	w366_mtb_init_repeater_field();
});

function w366_mtb_init_sortable(){
	var sClass = '.js-w366-mtb-sortable';
	var sClass_item = 'sortable-item';
	
	var arr_childs = jQuery(sClass).children();
	jQuery(arr_childs).each(function(index, element) {
        jQuery(this).addClass(sClass_item);
    });
	
	jQuery(sClass).sortable({
		stop: function (event, ui) {
			
		}
	});
}

/*
 *
 */
function w366_mtb_init_remove_item(){
	jQuery(".w366-mtb-group .item .remove").click(function(e) {
		//if( confirm("Bạn có chắc muốn xoá hay không? ") ){
        	jQuery(this).parent().remove();
		//}
    });
}


/*
 *
 */
function w366_mtb_init_repeater_field(){
	jQuery(".js-w366-mtb-repeater-btn").click(function(e) {
		var e_container = jQuery(jQuery(this).data("parent"));
       	var e_item = jQuery(e_container).find(".w366-mtb-repeater-item").get(0);
		var e_new_item = jQuery(e_item).clone();
			jQuery(e_new_item).addClass("clone");
			//reset value
			jQuery(e_new_item).find("input").val("");
			jQuery(e_new_item).find("textarea").val("");
			jQuery(jQuery(this).data("parent") + " .w366-mtb-data").append(e_new_item);
		
		//Callback
		w366_mtb_init_remove_item();
    });
}

function w366_mtb_init_file( e ){ //alert(id); return false;
	var input_id = jQuery(e).prev(); 
	
	//e.preventDefault();
	var frame_multiple_wop = false;
	
	if (frame_multiple_wop) {
		frame_multiple_wop.open();
		return;
	}
	
	//Select many photos
	var is_multiple = false;
	
	frame_multiple_wop = wp.media({
		multiple: is_multiple,
		library: {
				//type: [ 'pdf', 'doc', 'docs', 'xls' , 'xlsx']
		}
	});

	// Register Event
	frame_multiple_wop.on( "select", function() {
		var selection = frame_multiple_wop.state().get('selection');
			selection.map( function( attachment ) {
				attachment = attachment.toJSON();
				//console.log(attachment);
				//acction
				var filename = attachment.filename;
				var url = attachment.url;
				var icon_url = attachment.icon;
				var size = attachment.filesizeHumanReadable;
				var e_data_bao = jQuery(input_id).prev();
				
				jQuery(e_data_bao).remove();
				var e_data_bao = '<div class="w366-mtb-bao-file"><img src="'+icon_url+'" /><span>'+filename+'</span> ('+size+')</div>';
					jQuery(input_id).before(e_data_bao);
				
				jQuery(input_id).val(url);
				
			});
			
			// Close the media frame_multiple_wop
			frame_multiple_wop.close();
	});
	
	// Show media frame_multiple_wop
	frame_multiple_wop.open();
	
	
	return false;
}