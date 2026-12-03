// JavaScript Document

const spWidth = 768;//タブレット-SPブレイクポイント用変数
const tabWidth = 1024;//PC-タブレットブレイクポイント用変数

//画面サイズごとの関数呼び出し
$(function() {
  
	openMenu();
  scroll();
  scrollmotion();
  parallaxBkImg();
  letter();
  lowMv();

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

//ページ外へのアンカーリンク
$(window).on('load', function() {
	window.setTimeout(function(){
		const winW = $(window).width();
		// let headerHight = 100; //ヘッダの高さ
    let headerHight = $('header').height()
		/*ページ内＃リンク*/
    $('a[href^="#"]').click(function(){
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'body' : href);
        var position = target.offset().top - headerHight; //ヘッダの高さ分位置をずらす
        $("html, body").animate({scrollTop:position}, 550, "swing");
        return false;
    });
	  /*ページ外＃リンク*/      
    var url = $(location).attr('href');
    if (url.indexOf("?id=") == -1) {
        // スムーズスクロール以外の処理（必要なら）
    }else{
        // スムーズスクロールの処理
        var url_sp = url.split("?id=")
        var hash     = '#' + url_sp[url_sp.length - 1];
        var target2        = $(hash);
        var position2        = target2.offset().top-headerHight;
        $("html, body").animate({scrollTop:position2}, 550, "swing");
    }
	}, 300);
  
});

window.onload = function () {
	//wow.jsのバグ解消用（読み込み時に一瞬要素が表示されてしまうため読み込み完了後にクラスを付与する）
	$('.fadeInUp').addClass('animate__fadeInUp').removeClass('fadeInUp');
	$('.fadeInRight').addClass('animate__fadeInRight').removeClass('fadeInRight');
	$('.fadeInLeft').addClass('animate__fadeInLeft').removeClass('fadeInLeft');
};

//メニュー開閉
function openMenu() {

  // メインメニュー処理
  $("#menu-button").click(function () {

    // 現在のbodyタグのoverflowスタイルを確認
    if ($("body").css("overflow") === "hidden") {
      // overflowがhiddenならbodyのスタイルを元に戻す
      $("body").css({ height: "", overflow: "" });
    } else {
      // overflowがhiddenでなければbodyにheight:100%とoverflow:hiddenを設定しスクロールを無効にする
      $("body").css({ height: "100%", overflow: "hidden" });
    }

    $("header").toggleClass("menuOpen");

  });

  $('.mainmenu a').click(function(){

    $("body").css({ height: "", overflow: "" });
    $("header").removeClass("menuOpen");

  });

};

//スクロールにおける処理
var scroll = function () {

  // スクロールした場合
  $(window).scroll(function () {

    const winHeight = $(window).height();// 画面の高さ
    const footerTop = $('footer').offset().top;// ページ上部からフッターまでの距離

    if ($(this).scrollTop() > 100) {

      // 背景色有・メニュー切り替え
      $("body").addClass("scroll");

    } else {

      // 背景色無・メニュー切り替え
      $("body").removeClass("scroll");

    }

    if ( ($(this).scrollTop() + winHeight) > footerTop ) {

      // 固定バナー表示
      $("body").addClass("footerarea");

    } else {
      
      // 固定バナー非表示
      $("body").removeClass("footerarea");

    }

  });

};

//スクロールにおけアニメーション用
var scrollmotion = function () {

	const winHeight = $(window).height();// 画面の高さ

	// スクロールした場合
	$(window).scroll(function () {

		$('.scrollmotion').each(function() {

			var elementTop = $(this).offset().top;// ページ上部からフッターまでの距離

			if ( ($(window).scrollTop()) > elementTop ) {

				// 固定バナー表示
				$(this).addClass("scrollactive");

			}

		});

	});

};

// 背景パララックス
var parallaxBkImg = function(){

   $(window).on('load resize', function() {

     $(window).on('load scroll', function(){

       var $winTop = $(window).scrollTop();
       var $target = $('.cd-fixed-bg');
       var $winWidth = $(window).width();

       if($winWidth < 768) {

         $target.each(function(index){

           var $position = $winTop - $target.eq(index).offset().top;

           if($winTop > $target.eq(index).offset().top - 800) {

             $target.eq(index).css({

               'background-position-y': $position * .4
         
             });
           }

         });

       }

     });

   });

 };

 // CONTACT　手紙クリック時のアニメーション＆画面遷移
function letter() {
		
	$('.letter-img').on('click', function (e) {
		
		$(this).addClass('open');//手紙が開くアニメーショントリガー

		setTimeout(function() {

			//アニメーション終了と同時に画面遷移（変数pathはphpより受け取り）
			window.location.href = path;

		}, 1800);

	});
	
};

// 下層ページMVタイトル
function lowMv() {

  $(".common-mv").addClass("mvlowactive");

};