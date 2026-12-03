// JavaScript Document

//画面サイズごとの関数呼び出し
$(function() {

	pickup_slide();
	profile_slide();
	field_tab_slide();
	field_main_slide();
	field_sub_slide();
	world_slide();
	budbrand_roop_slide();
	budbrand_slide();
	service_scroll();
	books_slide();
	profileopen();
  
	var windowWitdh = $(window).width();//画面横幅サイズ

	if(windowWitdh > tabWidth) {
    // PC
  } else if(w <= tabWidth && w >= x) {
    // タブレット
  } else {
    // SP
  }
	
	var timer = false;

	//画面リサイズ時に呼び出し
	$(window).on('load resize',function() {
		
		if (timer !== false) {
			clearTimeout(timer);
		}
		
		timer = setTimeout(function() {

			$(function() {
				
				var windowWitdh = $(window).width();//画面横幅サイズ
				
				if(windowWitdh > tabWidth) {
			    // PC
			  } else if(w <= tabWidth && w >= x) {
			    // タブレット
			  } else {
			    // SP
			  }
								
			});		
		}, 200);
	});

});

//MVアニメーショントリガー
$(window).on('load', function() {

  $('.mv').addClass('active');
	
});

//PICK UP! slick設定
function pickup_slide() {
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.pickup-list').slick({

		autoplay: true, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 4, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		centerMode: true,
		centerPadding: '10%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		responsive: [
	      {
	        breakpoint: 768,
	        settings: {
				slidesToShow: 1, //表示するスライドの数
				centerPadding: '23%',
	        }
	      }
	    ]

	});
	
	$(window).on('resize orientationchange', function() {

		$('.pickup-list').slick('resize');

	});
	
};

// Profile slick設定
function profile_slide() {

	$('.profile-slide').slick({

		autoplay: true, // 自動でスクロール
		autoplaySpeed: 0, // 自動再生のスライド切り替えまでの時間を設定
		speed: 10000, // スライドが流れる速度を設定
		cssEase: "linear", // スライドの流れ方を等速に設定
		slidesToShow: 3, // 表示するスライドの数
		swipe: false, // 操作による切り替えはさせない
		arrows: false, // 矢印非表示
		pauseOnFocus: false, // スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, // スライダーにマウスホバーした時にスライドを停止させるか
		centerMode: true,
		centerPadding: '10%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		responsive: [
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 2, // 画面幅750px以下でスライド3枚表示
					centerPadding: '16%',//センターモード時、見切れたコンテンツの幅をpx指定できる
				}
			}
		]

	});

};

// Field タブ slick設定
function field_tab_slide() {

	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.field-listtab').slick({

		autoplay: false, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 1, //表示するスライドの数
		swipe: false, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		centerMode: true,
		centerPadding: '30%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		asNavFor: ".field-mainslide", // メインスライドと同期
		responsive: [
			{
				breakpoint: 768,
				settings: {
					centerPadding: '25%',//センターモード時、見切れたコンテンツの幅をpx指定できる
				}
			}
		]

	});
	
	$(window).on('resize orientationchange', function() {

		$('.field-listtab').slick('resize');

	});

};

// Field メインスライド slick設定
function field_main_slide() {

	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.field-mainslide').slick({

		autoplay: false, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 1, //表示するスライドの数
		swipe: false, // 操作による切り替えはさせない
		arrows: false, //矢印非表示
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		asNavFor: ".field-listtab", // タブスライドと同期

	});
	
	$(window).on('resize orientationchange', function() {

		$('.field-mainslide').slick('resize');

	});

};

// Field サブスライド slick設定
function field_sub_slide() {
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.field-subslide').slick({

		autoplay: false, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 3, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		responsive: [
	      {
	        breakpoint: 768,
	        settings: {
				centerMode: true,
				slidesToShow: 1, //表示するスライドの数
				centerPadding: '23%',
	        }
	      }
	    ]

	});
	
	$(window).on('resize orientationchange', function() {

		$('.field-subslide').slick('resize');

	});
	
};

//WORLD slick設定
function world_slide() {
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.world-list').slick({

		autoplay: false, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 3, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		responsive: [
	      {
	        breakpoint: 768,
	        settings: {
				slidesToShow: 1, //表示するスライドの数
				centerMode: true,
				centerPadding: '9%',
	        }
	      }
	    ]

	});
	
	$(window).on('resize orientationchange', function() {

		$('.world-list').slick('resize');

	});
	
};

// budbrand ループスライド slick設定
function budbrand_roop_slide() {

	$('.roop-slide').slick({

		autoplay: true, // 自動でスクロール
		autoplaySpeed: 0, // 自動再生のスライド切り替えまでの時間を設定
		speed: 10000, // スライドが流れる速度を設定
		cssEase: "linear", // スライドの流れ方を等速に設定
		slidesToShow: 9, // 表示するスライドの数
		swipe: false, // 操作による切り替えはさせない
		arrows: false, // 矢印非表示
		pauseOnFocus: false, // スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, // スライダーにマウスホバーした時にスライドを停止させるか
		centerMode: true,
		centerPadding: '5%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		responsive: [
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 4, // 画面幅750px以下でスライド3枚表示
					centerPadding: '17.5%',//センターモード時、見切れたコンテンツの幅をpx指定できる
				}
			}
		]

	});

};

// budbrand slick設定
function budbrand_slide() {
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.budbrand-detailslist-slide').slick({

		autoplay: true, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 3, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,
		responsive: [
	      {
	        breakpoint: 768,
	        settings: {
				centerMode: true,
				slidesToShow: 1, //表示するスライドの数
				centerPadding: '23%',
	        }
	      }
	    ]

	});
	
	$(window).on('resize orientationchange', function() {

		$('.budbrand-detailslist-slide').slick('resize');

	});
	
};

// Serviceスクロール
function service_scroll() {

	var scrollAnim2 = function () {
		
		//下スクロール時
		$('.service-list-arrows-element--next').on('click', function (e) {
			
			let scroll_position = $('.service-list').scrollTop();//現在のスクロール量
			
			$('.service-list-element').each(function(index) {
				
				let scroll_element = $(this).position().top;//対象要素の上からの距離
				let distance = scroll_position + scroll_element;//移動距離

				if(1 < scroll_element){//現在の位置が表示されている要素の２番目の場合
					
					$('.service-list').stop(true).animate({scrollTop:distance});//指定の要素までスクロール
					return false;
					
				}
				
			});

		});
		
		//上スクロール時
		$('.service-list-arrows-element--prev').on('click', function (e) {
			
			let scroll_position = $('.service-list').scrollTop();//現在のスクロール量
			
			$($(".service-list-element").get().reverse()).each(function(index) {//リストの下から順に処理
				
				let scroll_element = $(this).position().top;//対象要素の上からの距離
				let distance = scroll_position + scroll_element;//移動距離

				if(-1 > scroll_element){//現在の位置が表示されている要素の1番目の場合
					
					$('.service-list').stop(true).animate({scrollTop:distance});//指定の要素までスクロール
					return false;
					
				}
				
			});

		});
		
	};
	
	scrollAnim2();
	
};

//BOOKS slick設定
function books_slide() {

	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

    $('.books-list')

    .on("init", function (event, slick) {

      })
      
      .slick({

     	autoplay: true, //自動でスクロール
		autoplaySpeed: 5000, //自動再生のスライド切り替えまでの時間を設定
		speed: 1000, //スライドが流れる速度を設定
		slidesToShow: 1, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,

      })
      .on("beforeChange", function (event, slick, currentSlide, nextSlide) {

        var slideNo = 'slide' + nextSlide;
        var slideNoOld = 'slide' + currentSlide;
        $(".books-list").removeClass(slideNoOld);
        $(".books-list").addClass(slideNo);
    
      });

  $(window).on('resize orientationchange', function() {

    $('.books-list').slick('resize');

  });

};

 // Profile表示
function profileopen() {

	$('#profile-open').on('click', function (e) {

		if($('#profile-contents').hasClass('open')){

			// プロフィール非表示
			$('#profile-contents').removeClass('open');
			$(this).children('p').text("Profile");
			$('.profile-body--before').slideDown();
			$('.profile-body--after').slideUp();

		} else {

			// プロフィール表示
			$('#profile-contents').addClass('open');
			$(this).children('p').text("Back");
			$('.profile-body--before').slideUp();
			$('.profile-body--after').slideDown();

		}

	});
	
};