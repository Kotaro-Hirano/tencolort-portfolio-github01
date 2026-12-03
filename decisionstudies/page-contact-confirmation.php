<?php

	session_start();

	// 入力値の整形
    function inputCheck($data) {
        return trim($data);
    }

    // HTML出力時のエスケープ
    function h($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

	// POST送信がある場合は配列を各変数に格納
	if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $sei = inputCheck($_POST["sei"]);
        $mei = inputCheck($_POST["mei"]);
        $company = inputCheck($_POST["company"]);
        $job = inputCheck($_POST["job"]);
        $tel1 = inputCheck($_POST["tel1"]);
        $tel2 = inputCheck($_POST["tel2"]);
        $tel3 = inputCheck($_POST["tel3"]);
        $email = inputCheck($_POST["email"]);
        $consultation = inputCheck($_POST["consultation"]);
        $consultation_other = '---';
        if (!empty($_POST["consultation_other"])) {$consultation_other = $_POST["consultation_other"];}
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
        $_SESSION['connectkey'] = true;//セキュリティ用

	} else {
		
        // POST送信がない場合は入力フォーム画面に遷移させる
        $contactpage = esc_url(home_url('/contact/'));
        header("Location:" . $contactpage);
        
	}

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

            <form id="form-contact" class="h-adr" action="<?php echo esc_url(home_url('/contact/contact-thanks/')); ?>" method="post" name="form_contact">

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

                                    <p><?php echo h($consultation_other); ?></p>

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