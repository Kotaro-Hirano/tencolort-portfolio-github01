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

                <h2>Start<br>the <span>Project</span></h2>

            </div>

            <div class="txtline">

                <p>相談内容がまとまっていなくても構いません。<br>まずは、今お困りのことを<br>そのままお聞かせください。<br>サンプル経営コンサルティングでは、<br>計画・業務・組織・人材などに関する<br>課題について、<br>経営者と現場の皆様との<br><span>対話を大切</span>にしています。</p>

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

            <h3>サンプル経営コンサルティングは、<br>このようなテーマに取り組んでいます。</h3>

        </div>

        <div class="programsimage">

            <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/prpgrams_img.jpg" alt="SAMPLE Programs">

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

                            <p>Business<br>Strategy</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>中期計画<br class="contents-sp">・新規事業</p>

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

                            <p>Organization<br>& People</p>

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

                            <p>Lecture<br>& Seminar</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>講演・企業研修<br class="contents-sp">・勉強会</p>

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

                            <p>Business<br>Advisory</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>経営者・経営幹部<br class="contents-sp">の相談相手</p>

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

                            <p>Leader<br>Training</p>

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

                            <p>Process<br>Design</p>

                        </div>

                    </div>

                    <div class="programslist-read">

                        <p>業務改善<br class="contents-sp">・システム導入</p>

                    </div>


                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>