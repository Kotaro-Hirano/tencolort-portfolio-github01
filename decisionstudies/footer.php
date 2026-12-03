</main>

<footer>

    <div class="footer-contents">

        <div class="footer-contents-blankbox contents-pc"></div>

        <div class="footer-menuline">

            <?php

                //メインメニュー
                get_template_part('template-parts/mainmenu');

            ?>

            <div class="footer-menuline-banner">

                <div class="contactbanner">

                    <a class="projectbanner" href="<?php echo esc_url(home_url('/contact/')); ?>">

                        <div class="projectbanner-txt">

                            <p class="projectbanner-txt__en">The Decision Project</p>

                            <p class="projectbanner-txt__jp">実践・参加</p>

                        </div>

                        <div class="linkicon">

                            <div class="linkicon__ring"></div>

                            <div class="linkicon__arrow"></div>

                        </div>

                    </a>

                </div>

            </div>

        </div>

        <div class="footer-contents-logoline">

            <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_whitecolor.svg" alt="決断学">

            </figure>

        </div>

    </div>

    <div class="copyrights">

        <p>Copyright © Tomohiro Okumura All Rights Reserved.</p>

    </div>

</footer>

<?php
    //FIXバナー
    get_template_part('template-parts/fix-banner');
?>

</div>
<!--container END-->

<?php wp_footer(); ?>

<script>new WOW().init();</script>

</body>

</html>