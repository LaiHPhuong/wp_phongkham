<div id="hkt-pop-left">
	<a href="<?php echo LINK_CHAT ?>">
		<img src="<?=PATH_IMG?>/modules/banner_trai/banner-trai2.gif" alt="">
	</a>
	<span class="hkt-pop-left-close">x</span>
	<form action="" method="post" enctype="multipart/form-data">
		<input type="text" name="sodienthoai" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" placeholder="Nhập số điện thoại..." required="">

		<input type="hidden" name="add_new_post" value="post" />
		<?php wp_nonce_field( 'post_nonce', 'post_nonce_field' ); ?>
		
		<button type="submit" name="btn_gui_sdt"></button>
	</form>
</div>
<style>
	#hkt-pop-left {
		position: fixed;
		left: 0;
		top: 50px;
		z-index: 1000;
		display: none;
	}

	#hkt-pop-left.active {
		display: block;
	}

	span.hkt-pop-left-close {
		width: 25px;
		height: 25px;
		display: flex;
		background: var(--cl1);
		position: absolute;
		top: -10px;
		right: -10px;
		border-radius: 50%;
		align-items: center;
		color: #fff;
		justify-content: center;
		cursor: pointer;
		transition: all .7s;
		z-index: 10000;
	}

	span.hkt-pop-left-close:hover {
		transition: all 1s;
		transform: rotate(360deg);
	}

	div#hkt-pop-left form {
		width: 92%;
		position: absolute;
		left: 4%;
		top: 58%;
		text-align: center;
	}

	div#hkt-pop-left input {
		background: transparent;
		padding: 5px;
		line-height: initial;
		display: block;
		margin-bottom: 5px;
		max-width: 100%;
		border: none;
		outline: none;
	}

	div#hkt-pop-left button {
		background: transparent;
		width: 70%;
		display: inline-block;
		height: 23px;
		border: none;
	}
</style>

<script>
	$(document).ready(function() {

		var show_hkt_left = setTimeout(function() {
			$('#hkt-pop-left').addClass('active');
		}, 1000);

		$('.hkt-pop-left-close').click(function(e) {
			$('#hkt-pop-left').removeClass('active');
			return false;
		});
	});
</script>