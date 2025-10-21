$(document).ready(function() {

	const _BASE_URL = $('#base_url').val();
	
	$('.slider_home').slick({
		infinite: true,
		slidesToShow: 1,
		slidesToScroll: 1,
		infinite:true,
		arrows: false
	});

	$('.slick_cosovatchat').slick({
		infinite: true,
		slidesToShow: 4,
		slidesToScroll: 4,
		infinite:true,
		prevArrow:'.cosovatchat-prev',
		nextArrow:'.cosovatchat-next',
		responsive: [
		{
			breakpoint: 900,
			settings: {
				slidesToShow: 4,
				slidesToScroll: 4,
			}
		},
		{
			breakpoint: 580,
			settings: {
				slidesToShow: 2,
				slidesToScroll: 2,
			}
		},
		]
	});

	$('.slick_camnhan').slick({
		infinite: true,
		slidesToShow: 3,
		slidesToScroll: 3,
		infinite:true,
		arrows: false,
		dots: true,
		responsive: [
		{
			breakpoint: 900,
			settings: {
				slidesToShow: 2,
				slidesToScroll: 2,
			}
		},
		{
			breakpoint: 580,
			settings: {
				slidesToShow: 1,
				slidesToScroll: 1,
			}
		},
		]
	});

	$('.gioithieu_right li .title_gtr').on('click', function () {
		$(this).parent().find('> .descr_gtr').slideToggle("fast");
		$(this).toggleClass('show_open');
		return false;
	});

	//NAM KHOA
	$(".namkhoatab_item").click(function (event) {
		if (!$(this).hasClass("active")) {
			$(".namkhoatab_item").removeClass("active");
			$(this).addClass("active");

			let id = $(this).data("id");
			$.ajax({
				url: _BASE_URL+"/ajax/namkhoa.php",
				type: "POST",
				dataType: "text",
				data: {
					id: id,
				},
				success: function (response) {
					$("#ajax_namkhoa").html(response);
				},
			});
		}
	});

	$('.namkhoa_tab').slick({
		dots: false,
		arrows: true,
        infinite: false, //ko lặp lại
        variableWidth: true,
    });

    //PHỤ KHOA
	$(".phukhoatab_item").click(function (event) {
		if (!$(this).hasClass("active")) {
			$(".phukhoatab_item").removeClass("active");
			$(this).addClass("active");

			let id = $(this).data("id");
			$.ajax({
				url: _BASE_URL+"/ajax/phukhoa.php",
				type: "POST",
				dataType: "text",
				data: {
					id: id,
				},
				success: function (response) {
					$("#ajax_phukhoa").html(response);
				},
			});
		}
	});

	$('.phukhoa_tab').slick({
		dots: false,
		arrows: true,
        infinite: false, //ko lặp lại
        variableWidth: true,
    });

    //BỆNH XÃ HỘI
	$(".benhxahoitab_item").click(function (event) {
		if (!$(this).hasClass("active")) {
			$(".benhxahoitab_item").removeClass("active");
			$(this).addClass("active");

			let id = $(this).data("id");
			$.ajax({
				url: _BASE_URL+"/ajax/benhxahoi.php",
				type: "POST",
				dataType: "text",
				data: {
					id: id,
				},
				success: function (response) {
					$("#ajax_benhxahoi").html(response);
				},
			});
		}
	});

	$('.benhxahoi_tab').slick({
		dots: false,
		arrows: true,
        infinite: false, //ko lặp lại
        variableWidth: true,
    });

    //PHÁ THAI
	$(".phathaitab_item").click(function (event) {
		if (!$(this).hasClass("active")) {
			$(".phathaitab_item").removeClass("active");
			$(this).addClass("active");

			let id = $(this).data("id");
			$.ajax({
				url: _BASE_URL+"/ajax/phathai.php",
				type: "POST",
				dataType: "text",
				data: {
					id: id,
				},
				success: function (response) {
					$("#ajax_phathai").html(response);
				},
			});
		}
	});

	$('.phathai_tab').slick({
		dots: false,
		arrows: true,
        infinite: false, //ko lặp lại
        variableWidth: true,
    });

    //BỆNH TRĨ
	$(".benhtritab_item").click(function (event) {
		if (!$(this).hasClass("active")) {
			$(".benhtritab_item").removeClass("active");
			$(this).addClass("active");

			let id = $(this).data("id");
			$.ajax({
				url: _BASE_URL+"/ajax/benhtri.php",
				type: "POST",
				dataType: "text",
				data: {
					id: id,
				},
				success: function (response) {
					$("#ajax_benhtri").html(response);
				},
			});
		}
	});

	$('.benhtri_tab').slick({
		dots: false,
		arrows: true,
        infinite: false, //ko lặp lại
        variableWidth: true,
    });

    $('.count').each(function () {
		var $this = $(this);
		jQuery({ Counter: 0 }).animate({ Counter: $this.attr('data-stop') }, {
			duration: 10000,
			easing: 'swing',
			step: function (now) {
				$this.text(Math.ceil(now));
			}
		});
	});

	/////////////////////////////////////////////
	/////////////////////////////////////////////
	/////////////////////////////////////////////


    // MENU MOBILE
	$('#trigger_mobile').on('click', function (e) {
        e.stopPropagation();
        e.preventDefault();
        $('.menu_mobile').toggleClass('open_sidebar_menu');
        $('.opacity_menu').toggleClass('open_opacity');
    });
    $('.opacity_menu').on('click', function (e) {
        $('.menu_mobile').removeClass('open_sidebar_menu');
        $('.opacity_menu').removeClass('open_opacity');
    });
    $('.ulmenu_mobile li.active').addClass('open').children('ul').show();
	$('.ulmenu_mobile li.has-sub>a').on('click', function(){
		$(this).removeAttr('href');
		var element = $(this).parent('li');
		if (element.hasClass('open')) {
			element.removeClass('open');
			element.find('li').removeClass('open');
			element.find('ul').slideUp(200);

		}
		else {
			element.addClass('open');
			element.children('ul').slideDown(200);
			element.siblings('li').children('ul').slideUp(200);
			element.siblings('li').removeClass('open');
			element.siblings('li').find('li').removeClass('open');
			element.siblings('li').find('ul').slideUp(200);

		}
	});
	$('.ulmenumobile li .p2u_down').on('click', function () {
        $(this).parent().find('> .sub-menu').slideToggle("fast");
        $(this).toggleClass('show_open');
        return false;
    });
	

	$('#search_mobile').on('click', function () {
        $('.formsearch_mobile').toggleClass('show_search');
    });



	//menu sibar
	$('.listcategogy_sidebar li.active').addClass('open').children('ul').show();
	$('.listcategogy_sidebar li.has-sub>a').on('click', function(){
		$(this).removeAttr('href');
		var element = $(this).parent('li');
		if (element.hasClass('open')) {
			element.removeClass('open');
			element.find('li').removeClass('open');
			element.find('ul').slideUp(200);

		}
		else {
			element.addClass('open');
			element.children('ul').slideDown(200);
			element.siblings('li').children('ul').slideUp(200);
			element.siblings('li').removeClass('open');
			element.siblings('li').find('li').removeClass('open');
			element.siblings('li').find('ul').slideUp(200);

		}
	});

	// ảnh gây shock
	$(".shock").each(function(){
		$(this).wrap("<span class='shock_wrap'></span>");
	})
	$(".shock_wrap").append('<span class="shock_block"><span>Hình ảnh có nội dung gây shock !! Cân nhắc trước khi xem <div style="clear:both;height:7%"></div><div style="text-align:center;display:block"><a class="shock_click" href="#">Click vào xem</a></div></span></span>');
	$(".shock_click").click(function(){
		$(this).parent().parent().parent().animate({"opacity":0},500);
		return false;
	});
	
});