<?php get_header(); ?>

    <?php

        // メインビジュアル
        get_template_part(
            'template-parts/common', 
            'lowmv', 
            array(
                'class_mv' => 'common-mv--verticaltitle',
                'pagetitle_jp' => 'コンタクト',
                'pagetitle_en'  => 'Contact',
            )
        );

    ?>

    <section class="intro">

        <div class="readline">

            <div class="titleline">

                <h2>Start<br>the <span>Dialoge</span></h2>

            </div>

            <div class="txtline">

                <p>まだ答えがなくても構いません。<br>経営課題は、多くの場合、 「何が問題なのか」を<br>整理するところから始まります。<br>Decision Studiesでは、 <br>経営・組織・ブランド・教育などに関する<br>意思決定について、<br>企業・経営者・経営幹部の皆様との<br><span>対話を大切</span>にしています。</p>

            </div>

        </div>

        <div class="imgline">

            <figure>

                <picture>

                    <source srcset="<?php echo get_template_directory_uri(); ?>/asset/img/contact/intoro_img01_pc.jpg" media="(min-width: 768px)">
                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/intoro_img01_sp.jpg" alt="">

                </picture>

            </figure>

        </div>

    </section>

    <section class="programs">

        <div class="programs-title">

            <h3>Decision Studiesは、<br>このようなテーマを実践しています。</h3>

        </div>

        <div class="programsimage">

            <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/prpgrams_img.jpg" alt="DECISION STUDIES Programs">

            </figure>

        </div>

        <div class="programslist">
            
            <div class="programslist-line programslist-line--left">

                <div class="programslist-element programslist-element--01 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon01.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Brand<br>Decision</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>ブランド・マーケティング<br class="contents-sp">・商品開発</p>

                    </div>


                </div>

                <div class="programslist-element programslist-element--02 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon02.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Organization<br>Design</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>組織づくり・人材育成</p>

                    </div>


                </div>

                <div class="programslist-element programslist-element--03 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon03.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Lecture<br>& Keynote</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>講演・企業研修<br class="contents-sp">・イベント登壇</p>

                    </div>


                </div>

            </div>

            <div class="programslist-line programslist-line--right">

                <div class="programslist-element programslist-element--04 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon04.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Executive<br>Dialogue</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>経営者・経営幹部との<br class="contents-sp">対話・壁打ち</p>

                    </div>


                </div>

                <div class="programslist-element programslist-element--05 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon05.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Decision<br>Leadership</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>管理職・リーダー育成</p>

                    </div>


                </div>

                <div class="programslist-element programslist-element--06 wow animate__fadeIn" data-wow-delay="0.3s">

                    <div class="programslist-banner">

                        <div class="programslist-banner-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/programs_icon06.webp" alt="">

                            </figure>

                        </div>

                        <div class="programslist-banner-title">

                            <p>Decision<br>Sales</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>営業・顧客心理<br class="contents-sp">・営業組織改革</p>

                    </div>


                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>