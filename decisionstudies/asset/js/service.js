// JavaScript Document

//画面サイズごとの関数呼び出し
$(function() {

	const spWidth = 768;//タブレット-SPブレイクポイント用変数
	const tabWidth = 1024;//PC-タブレットブレイクポイント用変数

	submenu_slide();
	new ScrollHint(".js-scroll");
  
	var windowWitdh = $(window).width();//画面横幅サイズ

	if(windowWitdh > tabWidth) {
		// PC
	} else if( tabWidth >= windowWitdh && windowWitdh >= spWidth ) {
		// タブレット
	} else {
		// SP
		morebtn();
		person_slide();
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
				} else if( tabWidth >= windowWitdh && windowWitdh >= spWidth ) {
					// タブレット
				} else {
					// SP
				}
								
			});		
		}, 200);
	});

});

//サブメニュー slick設定
function submenu_slide() {

	var url = $(location).attr('href'); // URL取得
	var last = url.split('/').at(-2);   // ページのスラッグを取得（配列の最後から二番目）
	switch(last){
		// 最初に表示するスライド番号をページごとに格納
		case 'interviews-comments' : firstnumber = 0; break;//取材・コメントのご依頼ページの場合
		case 'lecture-seminar' : firstnumber = 1; break;//講演・セミナーのご依頼ページの場合
		case 'management-branding' : firstnumber = 2; break;//経営・ブランディング相談ページの場合
		case 'training-development' : firstnumber = 3; break;//企業研修・幹部育成ページの場合
		default : firstnumber = 0;//上記以外
	}
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.submenu-list').slick({

		initialSlide: firstnumber, // 最初に表示するスライド番号（ページごとに変更）
		autoplay: false, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 1, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		centerMode: true,
		centerPadding: '21%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,

	});
	
	$(window).on('resize orientationchange', function() {

		$('.submenu-list').slick('resize');

	});
	
};

//MOREボタン
function morebtn() {

	// Closeボタン非表示
	$('.moreclose-btn').hide();

	// 表示させる要素の総数をlengthメソッドで取得
	var numberListLen = $(".more-list .more-element").length;
	// デフォルトの表示数
	var defaultNum = 6;
	// ボタンクリックで追加表示させる数
	var addNum = 8;
	// 現在の表示数
	var currentNum = 0;

	$(".more").each(function() {

		// デフォルトの表示数が要素数より大きい場合はmoreボタンを非表示
		if(defaultNum >= numberListLen){

		$(this).find(".more-btn").hide();

		}

		// defaultNumの数だけ要素を表示
		// defaultNumよりインデックスが大きい要素は隠す
		$(this).find(".more-element:not(:lt("+defaultNum+"))").slideUp();

		// 初期表示ではデフォルト値が現在の表示数となる
		currentNum = defaultNum;

		// moreボタンがクリックされた時の処理
		$(".more-btn a").click(function() {
		// 現在の表示数に追加表示数を加えていく
		currentNum += addNum;

		// 現在の表示数に追加表示数を加えた数の要素を表示する
		$(this).parent('.more-btn').parents('.more').find(".more-element:lt("+currentNum+")").slideDown();

		// 表示数の総数よりcurrentNumが多い=全て表示された時の処理
		if(numberListLen <= currentNum) {
			// 現在の表示数をデフォルト表示数へ戻す
			currentNum = defaultNum;
			// インデックス用の値をセット
			indexNum = currentNum - 1;

			// moreボタンを隠し、closeボタンを表示する
			$(".more-btn").slideUp();
			$('.moreclose-btn').slideDown();

		}

		});

		// Closeボタンがクリックされた時の処理
		$(".moreclose-btn a").click(function() {

		morebtn();
		$('.more-btn').slideDown();

		});

	});
	
};
  
  //対象 slick設定
function person_slide() {
	
	var arrow_url_r = '<div class="slide-arrow slide-arrow--prev"><div class="triangle"><span></span></div></div>';
	var arrow_url_l = '<div class="slide-arrow slide-arrow--next"><div class="triangle"><span></span></div></div>';

	$('.subject-list').slick({

		autoplay: true, //自動でスクロール
		autoplaySpeed: 3000, //自動再生のスライド切り替えまでの時間を設定
		speed: 500, //スライドが流れる速度を設定
		slidesToShow: 3, //表示するスライドの数
		swipe: true, // 操作による切り替えはさせない
		arrows: true, //矢印非表示
		centerMode: true,
		centerPadding: '4%',//センターモード時、見切れたコンテンツの幅をpx指定できる
		pauseOnFocus: false, //スライダーをフォーカスした時にスライドを停止させるか
		pauseOnHover: false, //スライダーにマウスホバーした時にスライドを停止させるか
		prevArrow: arrow_url_r,
		nextArrow: arrow_url_l,

	});
	
	$(window).on('resize orientationchange', function() {

		$('.subject-list').slick('resize');

	});
	
};