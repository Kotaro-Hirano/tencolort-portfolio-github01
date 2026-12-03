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
        $subject = "お問い合わせありがとうございます ｜ 決断学 DECISION STUDIES";

		// メール本文を変数に格納（送信者用）
		$auto_reply_text = "「決断学 DECISION STUDIESS」サイトからのお問い合わせありがとうござます。\n 以下の内容でお受けいたしました。\n担当よりご連絡させていただきますのでしばらくお待ちください。\n\n --＊-------------------＊--------------------＊-----------------＊--\n\n";
        $auto_reply_text .= "氏名：" .$sei." ".$mei. "\n\n";
        $auto_reply_text .= "会社名・団体名：" .$company. "\n\n";
        $auto_reply_text .= "職種、役職：" .$job. "\n\n";
        $auto_reply_text .= "携帯電話番号：" .$tel1."-".$tel2."-".$tel3. "\n\n";
        $auto_reply_text .= "メールアドレス：" .$email. "\n\n";
        $auto_reply_text .= "ご相談内容：" .$consultation. "\n\n";
        $auto_reply_text .= "ご相談内容詳細：" .$consultation_other. "\n\n";

		$auto_reply_text .= " --＊-------------------＊--------------------＊-----------------＊-- \n\nこのメールは 決断学 DECISION STUDIESS のお問い合わせフォームから送信されました\n\n※このメールアドレスは送信専用です。ご返信はできませんのでご了承ください。";

		// 件名を変数subjectに格納（管理者用）
		$subject2 = "［自動送信］決断学 DECISION STUDIESS サイトよりお問い合わせがありました";

        // メール本文を変数に格納（管理者用）
        $auto_reply_text2 = "決断学 DECISION STUDIESS サイトより、以下の内容でお問い合わせがありました。\n\n --＊-------------------＊--------------------＊-----------------＊--\n\n";
        $auto_reply_text2 .= "氏名：" .$sei." ".$mei. "\n\n";
        $auto_reply_text2 .= "会社名・団体名：" .$company. "\n\n";
        $auto_reply_text2 .= "職種、役職：" .$job. "\n\n";
        $auto_reply_text2 .= "携帯電話番号：" .$tel1."-".$tel2."-".$tel3. "\n\n";
        $auto_reply_text2 .= "メールアドレス：" .$email. "\n\n";
        $auto_reply_text2 .= "ご相談内容：" .$consultation. "\n\n";
        $auto_reply_text2 .= "ご相談内容詳細：" .$consultation_other. "\n\n";
        $auto_reply_text2 .= " --＊-------------------＊--------------------＊-----------------＊-- \n\nこのメールは DECISION STUDIESS のお問い合わせフォームから送信されました";

		//echo $auto_reply_text;

		// メール本文をセット
		$body .= $auto_reply_text;
        $body2 .= $auto_reply_text2;

		// 送信元のメールアドレスを変数fromEmailに格納
		$fromEmail = "sample@sample.jp";

        // 管理者宛てのメールアドレスを変数sendEmailに格納
		$sendEmail = "sample@sample.jp";

        // ヘッダ情報を変数headerに格納する
        $headers = array(
            'From: 決断学 DECISION STUDIESS <'.$fromEmail.'>',
            'Reply-To: <'.$fromEmail.'>'
        );

        // // メール送信を行う（Wordpress関数にて）
        wp_mail( $email, $subject, $body, $headers );// 送信者用
        wp_mail( $sendEmail, $subject2, $body2, $headers );// 管理者用

	session_destroy();//セッション削除

} else {
	
    // POST送信がない場合は入力フォーム画面に遷移させる
    $contactpage = esc_url(home_url('/contact/'));
    header("Location:" . $contactpage);

}

?>

<?php get_header(); ?>

<section class="thanksmessage">

    <div class="message-wrap">

        <figure class="message-logo">

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="決断学 DECITION STUDIES">

        </figure>

        <div class="message-read">

            <p>お問い合わせの<br>メール送信が完了しました。<br>後日弊社担当より<br class="contents-sp">ご連絡を致しますので、<br>今しばらくお待ちください。</p>

        </div>

    </div>

</section>

<?php get_footer(); ?>