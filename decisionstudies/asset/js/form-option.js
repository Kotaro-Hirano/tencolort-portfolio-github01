// JavaScript Document

//画面サイズごとの関数呼び出し
$(function() {

	consultationother();
  
	var windowWitdh = $(window).width();//画面横幅サイズ
	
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

// ご相談内容における具体的内容入力欄
function consultationother() {

	$('#consultation_otherdetails_textarea').prop('disabled', true);
	
	$('input[name="consultation"]').change(function() {

		var val = $(this).val();

		if (val === 'その他、相談したいことがある') {

			$('#consultation_otherdetails_textarea').prop('disabled', false);
			$('#consultation_otherdetails_textarea').addClass('active');

		} else {

			$('#consultation_otherdetails_textarea').prop('disabled', true);
			$('#consultation_otherdetails_textarea').removeClass('active');
			$('#consultation_otherdetails_textarea').val('');

		}

	});

};