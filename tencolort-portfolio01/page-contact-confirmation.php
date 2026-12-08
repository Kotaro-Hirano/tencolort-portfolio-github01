<?php

	session_start();

	// POST値の取得（WordPressが付与する「\」を除去し、前後の空白も全角含め除去）
	function inputCheck($key) {
		$value = $_POST[$key] ?? '';
		if (!is_string($value)) return '';
		return preg_replace('/\A[\s\x{3000}]+|[\s\x{3000}]+\z/u', '', wp_unslash($value)) ?? '';
	}

	// HTML出力時のエスケープ
	function h($data) {
		return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
	}

	// エラー画面を表示して終了（「戻る」リンク付き）
	function contactError($messages) {
		$html = implode('<br>', array_map('esc_html', $messages));
		wp_die($html, '入力内容をご確認ください', array('response' => 400, 'back_link' => true));
	}

	// POST送信がない場合は入力フォーム画面に遷移させる
	if ($_SERVER["REQUEST_METHOD"] !== "POST") {
		wp_safe_redirect(home_url('/contact/'));
		exit;
	}

	// nonce・ハニーポットのチェック
	if (!wp_verify_nonce(inputCheck('contact_nonce'), 'contact_form') || inputCheck('contact_note') !== '') {
		contactError(array('送信を受け付けできませんでした。前の画面に戻り、ページを再読み込みしてからもう一度お試しください。'));
	}

	$sei = inputCheck('sei');
	$mei = inputCheck('mei');
	$company = inputCheck('company');
	$job = inputCheck('job');
	$tel1 = inputCheck('tel1');
	$tel2 = inputCheck('tel2');
	$tel3 = inputCheck('tel3');
	$email = inputCheck('email');
	$consultation = inputCheck('consultation');
	$consultation_other = inputCheck('consultation_other');

	$errors = array();

	// 1行項目：必須・100文字以内・改行禁止
	foreach (array('お名前（姓）' => $sei, 'お名前（名）' => $mei, '会社名・団体名' => $company, '職種、役職' => $job) as $label => $value) {
		if ($value === '' || mb_strlen($value, 'UTF-8') > 100 || preg_match('/[\r\n]/', $value)) {
			$errors[] = $label . 'は100文字以内で入力してください。';
		}
	}

	// 電話番号（form.jsと同じ条件・合計10桁または11桁）
	if (!preg_match('/\A0\d{1,4}\z/', $tel1) || !preg_match('/\A\d{1,4}\z/', $tel2) || !preg_match('/\A\d{3,4}\z/', $tel3) || !preg_match('/\A\d{10,11}\z/', $tel1 . $tel2 . $tel3)) {
		$errors[] = '携帯電話番号が正しくありません。';
	}

	// メールアドレス（カンマ区切りの複数指定もここで弾かれる）
	if (!is_email($email)) {
		$errors[] = 'メールアドレスが正しくありません。';
	}

	// ご相談内容（common-form.phpの選択肢と揃えること）
	$consultation_list = array(
		'取材・コメントを依頼する',
		'講演・セミナーを依頼する',
		'経営・業務改善について相談する',
		'企業研修・幹部育成について相談する',
		'セールス組織を強くしたい',
		'付加価値の高い商品を開発したい',
		'その他、相談したいことがある',
	);
	if (!in_array($consultation, $consultation_list, true)) {
		$errors[] = 'ご相談内容を選択してください。';
	}

	// 詳細は「その他」の場合のみ使用
	if ($consultation !== 'その他、相談したいことがある') {
		$consultation_other = '---';
	} elseif ($consultation_other === '' || mb_strlen($consultation_other, 'UTF-8') > 3000) {
		$errors[] = 'ご相談内容の詳細は3000文字以内で入力してください。';
	}

	if ($errors) {
		contactError($errors);
	}

	// チェックを通過した値だけをセッションに保存
	$_SESSION['sei'] = $sei;
	$_SESSION['mei'] = $mei;
	$_SESSION['company'] = $company;
	$_SESSION['job'] = $job;
	$_SESSION['tel1'] = $tel1;
	$_SESSION['tel2'] = $tel2;
	$_SESSION['tel3'] = $tel3;
	$_SESSION['email'] = $email;
	$_SESSION['consultation'] = $consultation;
	$_SESSION['consultation_other'] = $consultation_other;
	$_SESSION['connectkey'] = true;//確認画面を通過した印

?>

<?php get_header(); ?>

<section class="formarea">

    <div class="formcontents">

        <div class="form-titleline">

            <h1>入力内容のご確認</h1>

        </div>

        <div class="formread">
            
            <p>入力内容をご確認の上、<br class="contents-sp">送信をおねがいいたします。</p>

        </div>

        <div class="contact-body">

            <form id="form-contact" class="h-adr js-submit-once" action="<?php echo esc_url(home_url('/contact/contact-thanks/')); ?>" method="post" name="form_contact">

                <span class="p-country-name" style="display:none;">Japan</span>

                <div class="form-line form-line--name form_valid">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">お名前</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p><?php echo h($sei); ?> <?php echo h($mei); ?></p>

                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="form-line form-line--company">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">会社名・団体名</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p><?php echo h($company); ?></p>

                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="form-line form-line--job">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">職種、役職</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p><?php echo h($job); ?></p>

                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="form-line form-line--tel form_valid">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">携帯電話番号</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p class="number"><?php echo h($tel1); ?>-<?php echo h($tel2); ?>-<?php echo h($tel3); ?></p>

                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="form-line form-line--email form_valid">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">メールアドレス</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p><?php echo h($email); ?></p>

                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="form-line form-line--consultation form_valid">
                    
                    <div class="form-line-core">

                        <div class="form-heading">

                            <p class="form-heading__title">ご相談内容</p>

                            <p class="form-heading__required">（必須）</p>

                        </div>
                                
                        <div class="form-input">

                            <div class="form-input-core">

                                <p><?php echo h($consultation); ?></p>

                                <div class="radio-other">

                                    <p>ご相談内容詳細</p>

                                    <p><?php echo nl2br(h($consultation_other)); ?></p>

                                </div>
                                
                            </div>

                        </div>
                    
                    </div>
                        
                </div>

                <div class="buttonarea">

                    <button class="buttonarea__button buttonarea__button--send hover-btn" type="submit" name="form-property">

                        <span class="txt">送信</span>

                        <span class="arrowicon">

                            <span class="arrowicon__circle"></span>

                            <span class="arrowicon__arrow"></span>

                        </span>

                    </button>

                    <button class="buttonarea__button buttonarea__button--back" type="button" onclick="history.back(-1)">

                        <span class="txt">修正</span>

                        <span class="arrowicon">

                            <span class="arrowicon__circle"></span>

                            <span class="arrowicon__arrow"></span>

                        </span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

<?php get_footer(); ?>