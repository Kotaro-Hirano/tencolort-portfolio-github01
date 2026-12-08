// JavaScript Document

// const spWidth = 768;//タブレット-SPブレイクポイント用変数
// const tabWidth = 1024;//PC-タブレットブレイクポイント用変数

//画面サイズごとの関数呼び出し
$(function() {

	consultationother();
	preventDoubleSubmit();
  
	var windowWitdh = $(window).width();//画面横幅サイズ

	if(windowWitdh > tabWidth) {
    // PC
  } else if(windowWitdh >= spWidth) {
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
			  } else if(windowWitdh >= spWidth) {
			    // タブレット
			  } else {
			    // SP
			  }
								
			});		
		}, 200);
	});

});

// 確認画面の送信ボタン連打による二重送信を防止
function preventDoubleSubmit() {

	let sending = false;

	$('.js-submit-once').on('submit', function(e) {

		if (sending) {
			e.preventDefault();
			return;
		}

		sending = true;

	});

	// 「戻る」で画面が復元された場合は再度送信可能にする
	$(window).on('pageshow', function(e) {
		if (e.originalEvent.persisted) sending = false;
	});

};

// ご相談内容における具体的内容入力欄
function consultationother() {

	const $textarea = $('#consultation_otherdetails_textarea');

	// 選択状態に合わせて入力可否を切り替え
	function toggleTextarea() {

		const isOther = $('input[name="consultation"]:checked').val() === 'その他、相談したいことがある';

		$textarea.prop('disabled', !isOther).toggleClass('active', isOther);

		return isOther;

	}

	toggleTextarea();

	// 「戻る」で入力内容が復元された場合にも反映
	$(window).on('pageshow', toggleTextarea);

	$('input[name="consultation"]').on('change', function() {

		if (!toggleTextarea()) $textarea.val('');

	});

};