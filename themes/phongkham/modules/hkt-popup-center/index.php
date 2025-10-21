<div id="hkt-popup-center">
	<img src="<?=PATH_IMG?>/modules/hkt-popup-center/hkt-popup-center-new.gif" alt="phong kham da khoa mien trung">
	<!-- form -->
	<form action="" method="post" enctype="multipart/form-data">
		<input type="text" name="sodienthoai" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" placeholder="Nhập số điện thoại..." required="">

		<input type="hidden" name="add_new_post" value="post" />
		<?php wp_nonce_field( 'post_nonce', 'post_nonce_field' ); ?>
		
		<button type="submit" name="btn_gui_sdt"></button>
	</form>

	<!-- link -->

	<div class="hkt-pop-center-link">
		<a href="<?php echo LINK_CHAT ?>"></a>
	</div>
	<div id="hkt-popup-center-closer">

	</div>
</div>

<style type="text/css">
	img {
		max-width: 100%;
	}

	div#hkt-popup-center {
		position: fixed;
		top: 20%;
		left: 50%;
		transform: translateX(-50%);
		z-index: 10000;
		max-width: 430px;
		display: none;
	}

	.hkt-pop-center-link a {
		height: 40px;
		position: relative;
		display: block;
	}

	#hkt-popup-center.dis {
		display: none;
	}

	#hkt-popup-center.act {
		display: block;
	}

	#hkt-popup-center-closer {
		width: 30px;
		height: 30px;
		position: absolute;
		top: 10px;
		right: 7px;
		border-radius: 50%;
	}

	#hkt-popup-center form{
		position: absolute;
		top: 54%;
		left: 5%;
		width: 90%;
		box-sizing: border-box;
		height: 40px;
	}

	#hkt-popup-center form input {
		position: absolute;
		width: 80%;
		padding: 11px;
		outline: none;
		border: none;
		background: transparent;
	}

	#hkt-popup-center form button {
		position: absolute;
		right: 0;
		width: 20%;
		height: 96%;
		border: none;
		background: transparent;
	}

	.hkt-pop-center-link {
		position: absolute;
		height: 40px;
		width: 100%;
		bottom: 13px;
	}
</style>

<script type="text/javascript">
	var hkt_popup_center = document.getElementById("hkt-popup-center");
	var hkt_center_closer = document.getElementById("hkt-popup-center-closer");

	setTimeout(function() {
		hkt_popup_center.classList.add('act');
	}, 5000);

	hkt_center_closer.addEventListener("click", function() {
		hkt_popup_center.classList.remove("act");
	});
</script>