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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">経営幹部、管理職、若手リーダーに向けて、<br>「数字」「会議」<br>「育成」「改善」の力を<br>高める<br>研修プログラムを提供しています。<br>講義だけで終わらせず、<br>自社の課題を題材に<br>取り組むことを<br>基本としています。</p>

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

                                        <h3 class="intro-content-list-titleline__title">決算書の読み方入門</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>自社の決算書を使い、利益とお金の流れを自分の言葉で説明できるようにする。</p>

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

                                        <h3 class="intro-content-list-titleline__title">お客様の声の集め方</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>アンケートと聞き取りの方法を学び、改善のヒントを見つける。</p>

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

                                        <h3 class="intro-content-list-titleline__title">営業活動の見える化</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>案件の進み具合を共有し、チームで支え合える営業の仕組みをつくる。</p>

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

                                        <h3 class="intro-content-list-titleline__title">業務改善の基礎</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>仕事の流れを書き出し、無駄や重複を見つける手順を身につける。</p>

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

                                        <h3 class="intro-content-list-titleline__title">伝わる資料づくり</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>結論、理由、依頼事項を一枚にまとめる練習を行う。</p>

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

                                        <h3 class="intro-content-list-titleline__title">管理職の会議運営</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>限られた時間で決めるための準備と、進行の型を習得する。</p>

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

                                        <h3 class="intro-content-list-titleline__title">若手リーダー育成</h3>

                                    </div>

                                    <div class="intro-content-list-readline">

                                        <p>小さな改善活動を最後までやり切り、成果を発表する。</p>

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

                    <p>管理職が増えた<br>成長中の企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--01">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person01.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>営業組織を<br>整えたい企業</p>

                </div>

            </div>

             <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>後継者育成を<br>始めたい企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>業務改善を<br>進める企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--02">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person02.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>商工団体・<br>教育機関</p>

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

                        <h3 class="features-list-titleline__title">自社の課題を題材にした演習</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">少人数で発言しやすい進め方</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">研修後の実践を三か月フォロー</h3>

                    </div>

                </div>

            </div>

            <div class="features-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                <div class="features-list-arrow contents-pc">

                    <div class="features-list-arrow__icon"></div>

                </div>

                <div class="features-list-details">

                    <div class="features-list-titleline">

                        <h3 class="features-list-titleline__title">社内で使い続けられる教材を提供</h3>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>