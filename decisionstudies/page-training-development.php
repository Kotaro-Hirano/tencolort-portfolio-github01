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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">経営幹部、営業責任者、次世代リーダーに向けて、<br>「意思決定」「顧客理解」<br class="contents-sp">「ブランド思考」「言語化力」を<br class="contents-pc">高める<br class="contents-sp">研修プログラムを提供しています。<br>単なるスキル研修ではなく、<br>「組織が動き出す思考構造」を<br>身につけることを<br class="contents-sp">目的としています。</p>

            </div>
            
            <div class="mainread-img">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/training/intro.jpg" alt="">

                </figure>

            </div>

        </section>

        <section class="intro-content">

            <div class="section-title">

                <h2>研修<br>プログラム例</h2>

            </div>

            <div class="intro-content-wrap">

                <div class="intro-content-listline">

                    <div class="intro-content-listtitle">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/training/title_program.webp" alt="Program">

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

                                        <h3 class="intro-content-list-titleline__title">意思決定の構造理解</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>人が決める瞬間に何が起きているのかを理解し、組織の意思決定速度を高める。</p>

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

                                        <h3 class="intro-content-list-titleline__title">顧客理解の再構築</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>顧客が本当に見ているもの・感じているものを再定義する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">営業における決断設計</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>「売る」ではなく「決めてもらう」ための営業構造を設計する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">ブランド思考の基礎</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>ブランドを「見た目」ではなく「選択構造」として理解する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">言語化力トレーニング</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>経営者の構想や現場の気づきを、意思決定可能な言葉に変換する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">幹部の意思決定力強化</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>判断の質とスピードを上げるための思考フレームを習得する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">次世代リーダー育成</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>自ら考え、決め、動かすリーダーを育てるための基礎設計。</p>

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

            <h2>対象企業・組織</h2>

        </div>

        <div class="subject-list">

            <div class="subject-list-element subject-list-element--03">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person03.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>成長フェーズの<br>スタートアップ</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--01">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person01.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>中堅〜大手企業の<br>営業組織</p>

                </div>

            </div>

             <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>経営幹部育成を<br>強化したい企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>ブランド再構築を<br>進める企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--02">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person02.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>教育・<br>人材育成機関</p>

                </div>

            </div>

        </div>

    </section>

    <section class="features cd-fixed-bg">

        <div class="section-title">

            <h2>研修の特徴</h2>

        </div>

        <div class="features-list">

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">現場の課題に直結する設計</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">抽象論ではなく構造理解</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">その場で思考が変わる体験設計</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">組織に持ち帰れる言語化を重視</h3>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>