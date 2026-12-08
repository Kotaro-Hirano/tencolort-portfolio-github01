<?php

	session_start();

	// POST送信がある場合の処理
	if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_SESSION['connectkey']) && $_SESSION['connectkey'] === true) {

		// 変数を初期化
		$body = null;
		$body2 = null;

        //変数へセッションから代入
        $sei = $_SESSION['sei'];
        $mei = $_SESSION['mei'];
        $company = $_SESSION['company'];
        $job = $_SESSION['job'];
        $tel1 = $_SESSION['tel1'];
        $tel2 = $_SESSION['tel2'];
        $tel3 = $_SESSION['tel3'];
        $email = $_SESSION['email'];
        $consultation = $_SESSION['consultation'];
        $consultation_other = $_SESSION['consultation_other'];

		// 日本語をメールで送る場合のおまじない
		mb_language("ja");
		mb_internal_encoding("UTF-8");

		// 件名を変数subjectに格納（送信者用）
        $subject = "お問い合わせありがとうございます ｜ サンプル経営コンサルティング";

		// メール本文を変数に格納（送信者用）
		$auto_reply_text = "「サンプル経営コンサルティング」サイトからのお問い合わせありがとうございます。\n 以下の内容でお受けいたしました。\n担当よりご連絡させていただきますのでしばらくお待ちください。\n\n --＊-------------------＊--------------------＊-----------------＊--\n\n";
        $auto_reply_text .= "氏名：" .$sei." ".$mei. "\n\n";
        $auto_reply_text .= "会社名・団体名：" .$company. "\n\n";
        $auto_reply_text .= "職種、役職：" .$job. "\n\n";
        $auto_reply_text .= "携帯電話番号：" .$tel1."-".$tel2."-".$tel3. "\n\n";
        $auto_reply_text .= "メールアドレス：" .$email. "\n\n";
        $auto_reply_text .= "ご相談内容：" .$consultation. "\n\n";
        $auto_reply_text .= "ご相談内容詳細：" .$consultation_other. "\n\n";

		$auto_reply_text .= " --＊-------------------＊--------------------＊-----------------＊-- \n\nこのメールは サンプル経営コンサルティング (https://example.com) のお問い合わせフォームから送信されました\n\n※このメールアドレスは送信専用です。ご返信はできませんのでご了承ください。";

		// 件名を変数subjectに格納（管理者用）
		$subject2 = "［自動送信］サンプル経営コンサルティング サイトよりお問い合わせがありました";

        // メール本文を変数に格納（管理者用）
        $auto_reply_text2 = "サンプル経営コンサルティング サイトより、以下の内容でお問い合わせがありました。\n\n --＊-------------------＊--------------------＊-----------------＊--\n\n";
        $auto_reply_text2 .= "氏名：" .$sei." ".$mei. "\n\n";
        $auto_reply_text2 .= "会社名・団体名：" .$company. "\n\n";
        $auto_reply_text2 .= "職種、役職：" .$job. "\n\n";
        $auto_reply_text2 .= "携帯電話番号：" .$tel1."-".$tel2."-".$tel3. "\n\n";
        $auto_reply_text2 .= "メールアドレス：" .$email. "\n\n";
        $auto_reply_text2 .= "ご相談内容：" .$consultation. "\n\n";
        $auto_reply_text2 .= "ご相談内容詳細：" .$consultation_other. "\n\n";
        $auto_reply_text2 .= " --＊-------------------＊--------------------＊-----------------＊-- \n\nこのメールは SAMPLE CONSULTING (https://example.com) のお問い合わせフォームから送信されました";

		//echo $auto_reply_text;

		// メール本文をセット
		$body .= $auto_reply_text;
        $body2 .= $auto_reply_text2;

		// 送信元のメールアドレスを変数fromEmailに格納
		$fromEmail = "contact@example.com";

        // 管理者宛てのメールアドレスを変数sendEmailに格納
		$sendEmail = "admin@example.com";

        // ヘッダ情報を変数headersに格納する（送信者用）
        $headers = array(
            'From: サンプル経営コンサルティング <'.$fromEmail.'>',
            'Reply-To: <'.$fromEmail.'>'
        );

        // ヘッダ情報（管理者用：返信先をお客様のアドレスにする）
        $headers2 = array(
            'From: サンプル経営コンサルティング <'.$fromEmail.'>',
            'Reply-To: <'.$email.'>'
        );

        // 管理者宛てを先に送信し、成功した場合のみ完了とする
        $sent = wp_mail( $sendEmail, $subject2, $body2, $headers2 );// 管理者用

        if ($sent) {

            // 自動返信の失敗は記録のみ（問い合わせ自体は届いているため）
            if (!wp_mail( $email, $subject, $body, $headers )) {
                error_log('[contact] 自動返信メールの送信に失敗しました');
            }

            session_destroy();//セッション削除

        } else {

            // 再送信できるようセッションは残す
            error_log('[contact] 管理者宛てメールの送信に失敗しました');

        }

	} else {

		// 確認画面を経由していない場合は入力フォーム画面に遷移させる
		wp_safe_redirect(home_url('/contact/'));
		exit;

	}

?>

<?php get_header(); ?>

<section class="thanksmessage">

    <div class="message-wrap">

        <figure class="message-logo">

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="サンプル経営コンサルティング">

        </figure>

        <div class="message-read">

            <?php if ($sent) : ?>

            <p>お問い合わせの<br>メール送信が完了しました。<br>後日弊社担当より<br class="contents-sp">ご連絡を致しますので、<br>今しばらくお待ちください。</p>

            <?php else : ?>

            <p>申し訳ございません。<br>メールを送信できませんでした。<br>お手数ですが、前の画面に戻り<br class="contents-sp">もう一度送信してください。</p>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php get_footer(); ?>