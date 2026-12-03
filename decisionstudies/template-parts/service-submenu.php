<!-- Serviceページサブメニュー -->

<?php

    // ページごとのサブメニューにおけるタイトルタグ
    $titletag_interviews = 'p';
    $titletag_lecture = 'p';
    $titletag_management = 'p';
    $titletag_training = 'p';

    if ( is_page('interviews-comments') ) {

        $titletag_interviews = 'h1';

    } elseif(is_page('lecture-seminar')) {

        $titletag_lecture = 'h1';

    } elseif(is_page('management-branding')) {

        $titletag_management = 'h1';

    } elseif(is_page('training-development')) {

        $titletag_training = 'h1';

    }

?>

<div class="submenu">

    <div class="submenu-list">

        <a class="submenu-element submenu-element--interviews" href="<?php echo esc_url(home_url('/service/interviews-comments/')); ?>">

            <p class="submenu-index">1</p>

            <<?php echo($titletag_interviews); ?> class="submenu-title">取材・コメントのご依頼</<?php echo($titletag_interviews); ?>>

        </a>

        <a class="submenu-element submenu-element--lecture" href="<?php echo esc_url(home_url('/service/lecture-seminar/')); ?>">

            <p class="submenu-index">2</p>

            <<?php echo($titletag_lecture); ?> class="submenu-title">講演・セミナーのご依頼</<?php echo($titletag_lecture); ?>>

        </a>

        <a class="submenu-element submenu-element--management" href="<?php echo esc_url(home_url('/service/management-branding/')); ?>">

            <p class="submenu-index">3</p>

            <<?php echo($titletag_management); ?> class="submenu-title">経営・ブランディング相談</<?php echo($titletag_management); ?>>

        </a>

        <a class="submenu-element submenu-element--training" href="<?php echo esc_url(home_url('/service/training-development/')); ?>">

            <p class="submenu-index">4</p>

            <<?php echo($titletag_training); ?> class="submenu-title">企業研修・幹部育成</<?php echo($titletag_training); ?>>

        </a>

    </div>

</div>