// JavaScript Document

//
//◎バリデーション設定方法
//
//input要素をクラス「form_valid」で囲う（inputは複数設置可能）。
//「form_valid」内にエラーメッセージ表示用の要素を用意してクラス「errortxt」を設定する（「errortxt」は「form_valid」内に一つ）。
//バリデーションを設定するinputに対応するクラスを付与する。
//それぞれのバリデーションに対応するクラスは以下の通り。
//
//・必須：「check_required」（ラジオボタンの場合は同じnameの1要素[input]にクラスを付与する・入力が制御（できない）場合は無効になる）
//・カナ：「check_kana」
//・ひらがな：「check_hiragana」
//・電話番号（分割無しハイフン無し）：「check_phone_all」
//・電話番号（三分割それぞれ）：「check_phone_head」「check_phone_middle」「check_phone_bottom」
//・郵便番号（二分割それぞれ）：「check_post_head」「check_post_bottom」
//・メールアドレス：「check_email」
//
//バリデーションエラーが発生した場合formタグにクラス「input_error_form」、それぞれの項目におけるクラス「form_valid」に「input_error_formline」が付与される。
//入力エラーが出た場合に任意の要素を表示したい場合はID「inputerror」を付与しすることでエラー時に表示可能。

let flag = true;

function validate(table) {

    flag = true; // バリデーションフラグを初期化
	errorMessageReset(); // エラー表示をリセット
	trimInputs(table); // 前後の空白を除去

    check_required(table); // 必須項目チェック
	check_phone_head(table); // 電話番号チェック（３分割１つ目）
	check_phone_middle(table); // 電話番号チェック（３分割２つ目）
	check_phone_bottom(table); // 電話番号チェック（３分割３つ目）
	check_phone_total(table); // 電話番号チェック（３分割の合計桁数）
	check_email(table); // メールアドレスチェック
	// check_kana(target_table);
	// check_hiragana(target_table);
	// check_phone_all(target_table);
	// check_post_head(target_table);
	// check_post_bottom(target_table);

    return flag;

}

//
//
// 入力チェック関数
//
//

//入力値の前後の空白（全角含む）を除去
function trimInputs(targetTable) {

    targetTable.querySelectorAll('input[type="text"], textarea').forEach(targetElement => {

        targetElement.value = targetElement.value.trim();

    });

}

//必須の入力をチェック
function check_required(targetTable) {

    targetTable.querySelectorAll('.check_required').forEach(targetElement => {

        // disabled（入力不可）の場合はチェックしない
        if (targetElement.disabled) return;

        if (targetElement.matches('input[type="text"]')) { // テキストボックスの場合

            if (targetElement.value === '') {

                const errorWord = '未入力です';

                errorMessage(targetTable, targetElement, errorWord);

                flag = false;

            }

        } else if (targetElement.matches('textarea')) { // テキストエリアの場合

			if (targetElement.value === '') {

				const errorWord = '未入力です';

				errorMessage(targetTable, targetElement, errorWord);

				flag = false;

			}

		} else if (targetElement.matches('input[type="radio"]')) {	// ラジオボタンの場合

			const targetName = targetElement.name;
			const targetRadio = `input[type="radio"][name="${targetName}"]:checked`;

			if (!targetTable.querySelector(targetRadio)) {

				const errorWord = '未選択です';
				errorMessage(targetTable, targetElement, errorWord);
				flag = false;

			}
		}

		// if($(target_element).is(':checkbox')) {//チェックボックスの場合

		// 	if($(target_element).parents('.form_valid').find('input:checked').length == 0){

		// 		var error_word = '未入力です';
		// 		errorMessage(target_table,target_element,error_word);
		// 		flag = false;
				
		// 	}

		// }

		//  if($(target_element).is('[type=date]')) {//カレンダーの場合

		// 	if ($(target_element).val() === '') {

		// 		var error_word = '未入力です';
		// 		errorMessage(target_table,target_element,error_word);
		// 		flag = false;
	
		// 	}

		// }

		// if($(target_element).is('select')) {//セレクトボックスの場合

		// 	if ($(target_element).val() === '') {

		// 		var error_word = '未入力です';
		// 		errorMessage(target_table,target_element,error_word);
		// 		flag = false;
	
		// 	}

		// }

    });

}

//電話番号チェック（3分割1つ目）
function check_phone_head(targetTable) {

    targetTable.querySelectorAll('.check_phone_head').forEach(targetElement => {

        const value = targetElement.value;

        if (value !== '' && !validateNumber(value)) {

            const errorWord = '半角数字のみを入力してください';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        } else if (value !== '' && !validatePhone_head(value)) {

            const errorWord = '電話番号が正しくありません';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        }

    });

}

//電話番号チェック（3分割2つ目）
function check_phone_middle(targetTable) {

    targetTable.querySelectorAll('.check_phone_middle').forEach(targetElement => {

        const value = targetElement.value;

        if (value !== '' && !validateNumber(value)) {

            const errorWord = '半角数字のみを入力してください';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        } else if (value !== '' && !validatePhone_middle(value)) {

            const errorWord = '電話番号が正しくありません';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        }

    });

}

//電話番号チェック（3分割3つ目）
function check_phone_bottom(targetTable) {

    targetTable.querySelectorAll('.check_phone_bottom').forEach(targetElement => {

        const value = targetElement.value;

        if (value !== '' && !validateNumber(value)) {

            const errorWord = '半角数字のみを入力してください';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        } else if (value !== '' && !validatePhone_bottom(value)) {

            const errorWord = '電話番号が正しくありません';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        }

    });

}

//電話番号チェック（3分割の合計が10桁または11桁）
function check_phone_total(targetTable) {

    const head = targetTable.querySelector('.check_phone_head');
    const middle = targetTable.querySelector('.check_phone_middle');
    const bottom = targetTable.querySelector('.check_phone_bottom');

    if (!head || !middle || !bottom) return;

    // 個別のチェックでエラーがある場合はそちらのメッセージを優先
    if (!validatePhone_head(head.value) || !validatePhone_middle(middle.value) || !validatePhone_bottom(bottom.value)) return;

    if (!/^\d{10,11}$/.test(head.value + middle.value + bottom.value)) {

        errorMessage(targetTable, head, '電話番号が正しくありません');

        flag = false;

    }

}

//メールアドレスをチェック
function check_email(targetTable) {

    targetTable.querySelectorAll('.check_email').forEach(targetElement => {

        const value = targetElement.value;

        if (value !== '' && !validateMail(value)) {

            const errorWord = 'メールアドレスが正しくありません';

            errorMessage(targetTable, targetElement, errorWord);

            flag = false;

        }

    });

}

// //カナ入力をチェック
// function check_kana(target_table){

// 	$('.check_kana', target_table).each(function() {

// 		var target_element = $(this);

// 		if( (!validateKana($(target_table).find(target_element).val())) && ($(target_table).find(target_element).val()!=="") ){
			
// 			var error_word = 'カタカナ以外の文字が入っています';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;
			
// 		}

// 	})

// }

// //ひらがな入力をチェック
// function check_hiragana(target_table){

// 	$('.check_hiragana', target_table).each(function() {

// 		var target_element = $(this);

// 		if( (!validateHiragana($(target_table).find(target_element).val())) && ($(target_table).find(target_element).val()!=="") ){
			
// 			var error_word = 'ひらがな以外の文字が入っています';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;
			
// 		}

// 	})

// }

// //電話番号チェック（分割無しハイフン無し）
// function check_phone_all(target_table){

// 	$('.check_phone_all', target_table).each(function() {

// 		var target_element = $(this);

// 		if( (!validateNumber($(target_table).find('.check_phone_all').val())) && ($(target_table).find(target_element).val()!=="") ){
				
// 			var error_word = '半角数字のみを入力してください';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;

// 		} else if(!validatePhone_full($(target_table).find('.check_phone_all').val()) && ($(target_table).find(target_element).val()!=="") ){
			
// 			var error_word = '電話番号が正しくありません';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;

// 		}

// 	})

// }

// //郵便番号チェック（2分割1つ目）
// function check_post_head(target_table){

// 	$('.check_post_head', target_table).each(function() {

// 		var target_element = $(this);

// 		if( (!validateNumber($(target_table).find(target_element).val())) && ($(target_table).find(target_element).val()!=="") ){
				
// 			var error_word = '半角数字のみを入力してください';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;

// 		} else if(!validatePost3($(target_table).find(target_element).val())) {
			
// 			var error_word2 = '郵便番号がただしくありません';
// 			errorMessage(target_table,target_element,error_word2);
// 			flag = false;
			
// 		}

// 	})

// }

// //郵便番号チェック（2分割2つ目）
// function check_post_bottom(target_table){

// 	$('.check_post_bottom', target_table).each(function() {

// 		var target_element = $(this);

// 		if( (!validateNumber($(target_table).find(target_element).val())) && ($(target_table).find(target_element).val()!=="") ){
				
// 			var error_word = '半角数字のみを入力してください';
// 			errorMessage(target_table,target_element,error_word);
// 			flag = false;

// 		} else if(!validatePost4($(target_table).find(target_element).val())) {
			
// 			var error_word2 = '郵便番号がただしくありません';
// 			errorMessage(target_table,target_element,error_word2);
// 			flag = false;
			
// 		}

// 	})

// }

//
//
// エラー処理用関数
//
//

//エラーメッセージ表示用関数
function errorMessage(targetTable, targetElement, errorWord) {

    const formValid = targetElement.closest('.form_valid');

    const errorText = formValid.querySelector('.errortxt');
    const inputError = document.querySelector('#inputerror');

    errorText.style.display = 'block';
    inputError.style.display = 'block';

    errorText.textContent = errorWord;

    targetTable.classList.add('input_error_form');
    formValid.classList.add('input_error_formline');

}

//エラーメッセージリセット用関数
function errorMessageReset() {

    // エラーメッセージを非表示にしてテキストをクリア
    document.querySelectorAll('.errortxt').forEach(element => {

        element.style.display = 'none';

        element.querySelector('p')?.replaceChildren();

    });

    // 入力エラーを非表示
    document.querySelector('#inputerror').style.display = 'none';

    // フォームのエラークラスを削除
    document.querySelectorAll('form').forEach(element => {
        element.classList.remove('input_error_form');
    });

    // 入力項目のエラークラスを削除
    document.querySelectorAll('.form_valid').forEach(element => {
        element.classList.remove('input_error_formline');
    });

}

//
//
// バリデート関数
//
//

//半角数字チェック（バリデート関数）
function validateNumber(value) {

    return /^[0-9]+$/.test(value);

}

//電話番号チェック1（分割）（バリデート関数）
//0から始まる2桁以上4桁以下
function validatePhone_head(value) {

    return /^0\d{1,4}$/.test(value);

}

//電話番号チェック2（分割）（バリデート関数）
//１桁以上4桁以下
function validatePhone_middle(value) {

    return /^\d{1,4}$/.test(value);

}

//電話番号チェック3（分割）（バリデート関数）
//3桁以上4桁以下
function validatePhone_bottom(value) {

    return /^\d{3,4}$/.test(value);

}

//メールアドレスチェック（バリデート関数）
function validateMail(value) {

    return /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)+$/.test(value);

}

// //ひらがなチェック（バリデート関数）
// function validateHiragana(val){
// 	if (val.match(/^[ぁ-んー]+$/) == null) {
// 		return false;
// 	} else {
// 		return true;
// 	}
// }

// //カタカナチェック（バリデート関数）
// function validateKana(val){
// 	if (val.match(/^[ァ-ヶー]+$/) == null) {
// 		return false;
// 	} else {
// 		return true;
// 	}
// }

// //電話番号チェック（バリデート関数）
// //ハイフンなしで桁数だけ見る
// //国内プレフィックス(0)に市外・市内局番や加入者番号(9～10)
// //合計で10桁か11桁
// function validatePhone_full(val){
// 	if (val.match(/^(0{1}\d{9,10})$/) == null) {
// 		return false;
// 	} else {
// 		return true;
// 	}
// }

// //郵便番号3桁をチェック（バリデート関数）
// function validatePost3(val){

// 	let post3_pattern = /^[0-9]{3}$/;

// 	if(post3_pattern.test(val)){

// 		return true;

// 	} else {

// 		return false;

// 	}
// }

// //郵便番号4桁をチェック（バリデート関数）
// function validatePost4(val){

// 	let post4_pattern = /^[0-9]{4}$/;

// 	if(post4_pattern.test(val)){

// 		return true;

// 	} else {

// 		return false;

// 	}
// }