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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">経営、営業、ブランド、組織、デザインを横断し、<br>「人と組織が動き出す瞬間＝決断の構造」をテーマに<br>講演・セミナーを行っています。<br>単なるノウハウ提供ではなく、<br>「なぜ人は動かないのか」<br>「どうすれば人は決めるのか」を<br>構造的に理解することを<br>目的としています。</p>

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

                                        <h3 class="intro-content-list-titleline__title">決断が動けば、人生が動く</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>人が行動できない本質的な理由と、意思決定を前に進めるための構造を解説します。</p>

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

                                        <h3 class="intro-content-list-titleline__title">人は、なぜ決められないのか</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>顧客・社員・経営者それぞれの「決められない理由」を分解し、意思決定の障壁を明らかにします。</p>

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

                                        <h3 class="intro-content-list-titleline__title">経営者の決断と組織の動かし方</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>経営者の意思決定が、どのように組織全体の行動に波及するのかを整理します。</p>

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

                                        <h3 class="intro-content-list-titleline__title">顧客が最後に決める瞬間</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>営業・マーケティングにおける「最後の1秒」をどう設計するかを解説します。</p>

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

                                        <h3 class="intro-content-list-titleline__title">ブランドは、顧客の未来をどう変えるのか</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>ブランドとは単なる認知ではなく、「未来の選択肢の設計」であるという視点を共有します。</p>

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

                                        <h3 class="intro-content-list-titleline__title">デザインはなぜ人の感情を動かすのか</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>見た目ではなく、意思決定に影響するデザインの本質を解説します。</p>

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

                                        <h3 class="intro-content-list-titleline__title">次世代クリエイターをどう育てるか</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>bud brandの取り組みを通じて、教育と環境設計のあり方を考えます。</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="intro-content-logo">

                    <figure>

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="決断学 DECISION STUDIES">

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

                    <p>営業責任者<br>マーケティング<br>責任者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--03">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person03.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>事業開発<br>担当者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>デザイナー<br>クリエイター</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>教育機関<br>研究機関</p>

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

        <div class="okumura">

            <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/okumura.webp" alt="奥村 友裕">
            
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

                        <h3 class="features-list-titleline__title">抽象論ではなく「構造」で話す</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">事例を通じて再現可能な思考を提示</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">その場で思考が整理される設計</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">参加者自身の意思決定に変化が起きることを重視</h3>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>