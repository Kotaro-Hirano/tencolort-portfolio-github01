<?php get_header(); ?>

    <?php

        // メインビジュアル
        get_template_part(
            'template-parts/common', 
            'lowmv', 
            array(
                'class_mv' => 'common-mv--horizontaltitle',
                'pagetitle_jp' => 'ご依頼・ご相談',
                'pagetitle_en'  => 'Service',
            )
        );

    ?>

    <?php get_template_part( 'template-parts/service', 'submenu' ); //サブメニュー ?>

    <div class="intro">

        <section class="mainread">

            <div class="mainread-txt">

                <p class="wow animate__fadeIn" data-wow-delay=".3s">戦略、業務、組織、人材をテーマに、<br>「明日から試せること」を持ち帰れる<br>講演・セミナーを行っています。<br>事例の紹介だけで終わらせず、<br>自社に当てはめて考える時間を設け、<br>参加した方が<br>最初の一歩を決められる内容に<br>しています。</p>

            </div>
            
            <div class="mainread-img">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/intro.jpg" alt="">

                </figure>

            </div>

        </section>

        <section class="intro-content">

            <div class="section-title">

                <h2>講演テーマ例</h2>

            </div>

            <div class="intro-content-wrap">

                <div class="intro-content-listline">

                    <div class="intro-content-listtitle">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/title_theme.webp" alt="Theme">

                        </figure>
                    
                    </div>

                    <div class="intro-content-list">

                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">1.</p>

                                        <h3 class="intro-content-list-titleline__title">計画を、現場の力に</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>計画が使われなくなる理由と、毎月の仕事に組み込むための手順を紹介します。</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.1s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">2.</p>

                                        <h3 class="intro-content-list-titleline__title">利益が残る会社の数字の見方</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>決算書が苦手な方に向けて、まず見るべき数字を三つに絞って解説します。</p>

                                    </div>

                                </div>

                            </div>

                        </div>
                        
                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.2s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">3.</p>

                                        <h3 class="intro-content-list-titleline__title">社長がいなくても進む会議のつくり方</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>議題の決め方、資料の準備、決定事項の残し方を、演習を交えて学びます。</p>

                                    </div>

                                </div>

                            </div>

                        </div>
                        
                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.3s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">4.</p>

                                        <h3 class="intro-content-list-titleline__title">業務改善は「やめること」から</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>仕事の棚卸しを行い、減らせる作業を見つける方法をお伝えします。</p>

                                    </div>

                                </div>

                            </div>

                        </div>
                        
                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.4s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">5.</p>

                                        <h3 class="intro-content-list-titleline__title">小さな会社のシステム導入</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>費用と効果の見積もり方、現場に定着させるための準備を整理します。</p>

                                    </div>

                                </div>

                            </div>

                        </div>
                        
                        <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.5s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">6.</p>

                                        <h3 class="intro-content-list-titleline__title">若手が育つ職場の共通点</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>日々の声かけ、仕事の任せ方、振り返りの進め方を具体例で紹介します。</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                         <div class="intro-content-list-element wow animate__fadeInRightBig" data-wow-delay="0.6s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-details-wrap">

                                    <div class="intro-content-list-titleline">

                                        <p class="intro-content-list-titleline__index">7.</p>

                                        <h3 class="intro-content-list-titleline__title">起業前に知っておきたいお金の話</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>開業に必要な資金の考え方と、最初の一年の資金繰りを学びます。</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="intro-content-logo">

                    <figure>

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="サンプル経営コンサルティング">

                    </figure>

                </div>

            </div>

        </section>

    </div>

    <section class="subject">

        <div class="section-title">

            <h2>対　象</h2>

        </div>

        <div class="subject-list">

            <div class="subject-list-element subject-list-element--01">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person01.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>経営者<br>経営幹部</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--02">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person02.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>営業責任者<br>製造部門<br>責任者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--03">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person03.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>人事・総務<br>担当者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>起業を<br>目指す方</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>商工団体<br>教育機関</p>

                </div>

            </div>

        </div>

    </section>

    <section class="format">

        <div class="format-graph">

            <div class="format-title">

                <h2>実施形式</h2>

            </div>
            
            <figure class="format-graph__bk wow animate__fadeIn" data-wow-delay="0.5s">

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_bk.webp" alt="">

            </figure>

            <div class="format-list wow animate__fadeIn" data-wow-delay="0.5s">

                <div class="format-list-element format-list-element--01">

                    <div class="format-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_icon01.webp" alt="">
                        
                        </figure>

                    </div>

                    <div class="format-list-element__title">

                        <p>セミナー<br>（ワークショップ<br>形式含む）</p>

                    </div>

                </div>

                <div class="format-list-element format-list-element--02">

                    <div class="format-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_icon02.webp" alt="">
                        
                        </figure>

                    </div>

                    <div class="format-list-element__title">

                        <p>オンライン<br>講演対応可</p>

                    </div>

                </div>

                <div class="format-list-element format-list-element--03">

                    <div class="format-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_icon03.webp" alt="">
                        
                        </figure>

                    </div>

                    <div class="format-list-element__title">

                        <p>少人数勉強会形式<br>対応可</p>

                    </div>

                </div>

                <div class="format-list-element format-list-element--04">

                    <div class="format-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_icon04.webp" alt="">
                        
                        </figure>

                    </div>

                    <div class="format-list-element__title">

                        <p>パネル<br>ディスカッション</p>

                    </div>

                </div>

                <div class="format-list-element format-list-element--05">

                    <div class="format-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/lecture/format_icon05.webp" alt="">
                        
                        </figure>

                    </div>

                    <div class="format-list-element__title">

                        <p>講演<br>（60〜120分）</p>

                    </div>

                </div>

            </div>

        </div>

        <div class="speaker">

            <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/speaker.png" alt="見本 太郎">
            
            </figure>

        </div>

    </section>

    <section class="features cd-fixed-bg">

        <div class="section-title">

            <h2>講演の特徴</h2>

        </div>

        <div class="features-list">

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">専門用語に頼らず、身近な言葉で話す</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">すぐに使えるチェックシートを配布</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">自社に当てはめて考える時間を確保</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">終了後の質問にもメールで対応</h3>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>