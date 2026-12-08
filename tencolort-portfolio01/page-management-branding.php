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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">中期計画の策定、利益の改善、<br>業務の標準化、人材の育成など、<br>経営と現場に関わる<br>課題を整理するための相談窓口です。<br>「何から始めればよいか分からない」<br>という段階でも相談できます。<br>ご相談の内容に応じて、<br>課題の整理から実行計画づくり、<br>現場への定着まで<br>お手伝いします。</p>

            </div>
            
            <div class="mainread-img">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/intro.jpg" alt="">

                </figure>

            </div>

        </section>

        <section class="subread">

            <div class="subread-img contents-pc">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="サンプル経営コンサルティング">

                </figure>

            </div>

            <div class="subread-txt">

                <p class="wow animate__fadeIn" data-wow-delay=".3s">ご相談では、はじめに<br class="contents-sp">決算書や業務の資料を確認し、<br>経営者と現場の方の<br class="contents-sp">両方からお話を伺います。<br>そのうえで、次のような課題に対して<br class="contents-sp">具体的な進め方をご提案します。</p>

            </div>

        </section>

        <section class="intro-content more">

            <div class="section-title">

                <h2>相談できる<br>内容</h2>

            </div>

            <div class="intro-content-wrap">

                <div class="intro-content-listline">

                    <div class="intro-content-listwrap more-list">

                        <div class="intro-content-list intro-content-list--top">

                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">1.</p>

                                            <h3 class="intro-content-list-titleline__title">中期計画を現場の行動に落とし込みたい</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>計画の目標を部門ごとの行動と期限に分け、毎月の会議で確認できる形に整えます。担当者が迷わないように、<span>最初の三か月の進め方</span>を具体的に決め、定着するまで会議にも同席します。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">2.</p>

                                            <h3 class="intro-content-list-titleline__title">売上はあるのに利益が残らない</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>商品別、取引先別に採算を整理し、<span>利益を圧迫している要因</span>を見つけます。価格、仕入れ、作業時間のどこから見直すかを決め、効果を毎月の数字で確認します。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">3.</p>

                                            <h3 class="intro-content-list-titleline__title">特定の人しかできない仕事を減らしたい</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>担当者への聞き取りをもとに手順書をつくり、ほかの人でも進められるようにします。<br>急な休みや退職があっても、仕事が止まらない体制を目指します。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">4.</p>

                                            <h3 class="intro-content-list-titleline__title">会議が長く、結論が出ない</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>議題、資料、参加者を見直し、決める会議と共有する会議を分けます。<br>実際の会議に同席しながら、<span>時間内に決める進め方</span>を身につけていただきます。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list intro-content-list--middle">

                            <div class="intro-content-list-element intro-content-list-element--05 more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">5.</p>

                                            <h3 class="intro-content-list-titleline__title">営業と製造の連携がうまくいかない</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>受注から納品までの情報の流れを図にして、伝達漏れや手戻りが起きている場所を特定します。両部門で共通の管理表を使い、予定の変更にも早く対応できるようにします。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="intro-content-list-element intro-content-list-element--06 more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">6.</p>

                                            <h3 class="intro-content-list-titleline__title">業務改善プロジェクト（重点領域）</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>現場の方と一緒にチームをつくり、半年を目安に改善を進めます。</p>

                                            <ul>

                                                <li>業務の棚卸し</li>

                                                <li>作業時間の測定</li>

                                                <li>手順書と教育計画の作成</li>

                                                <li>定例会議の運営支援</li>

                                                <li>効果の確認と次の課題の設定</li>

                                            </ul>

                                            <p>プロジェクトの終了後も、社内のメンバーだけで改善を続けられる状態を目指します。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="intro-content-list-element intro-content-list-element--07 more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">7.</p>

                                            <h3 class="intro-content-list-titleline__title">事業承継の準備</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>引き継ぐ仕事、人、お金を整理し、後継者と一緒に数年単位の計画をつくります。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        
                        </div>

                        <div class="intro-content-list intro-content-list--bottom">

                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">8.</p>

                                            <h3 class="intro-content-list-titleline__title">新規事業の検討</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>市場の調査と小さな試行を行い、続けるかどうかの判断材料をそろえます。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">9.</p>

                                            <h3 class="intro-content-list-titleline__title">システムの選定と導入</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>必要な機能を整理し、複数の製品を同じ基準で比較できるようにします。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">10.</p>

                                            <h3 class="intro-content-list-titleline__title">評価制度の見直し</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>期待する役割を明確にし、上司と部下が納得して話し合える制度に整えます。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">11.</p>

                                            <h3 class="intro-content-list-titleline__title">採用計画の作成</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>必要な人材と時期を整理し、募集の方法と入社後の育成計画を決めます。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">12.</p>

                                            <h3 class="intro-content-list-titleline__title">在庫と仕入れの管理</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>在庫の動きを分類し、発注のタイミングと適正な量の目安をつくります。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            
                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">13.</p>

                                            <h3 class="intro-content-list-titleline__title">資金繰りの見通しづくり</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>入金と支払いの予定を一覧にし、半年先までのお金の動きを確認できるようにします。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="intro-content-list-element more-element wow animate__fadeInUp">

                                <div class="intro-content-list-arrow">

                                    <div class="intro-content-list-arrow__icon"></div>

                                </div>

                                <div class="intro-content-list-details">

                                    <div class="intro-content-list-details-wrap">

                                        <div class="intro-content-list-titleline">

                                            <p class="intro-content-list-titleline__index">14.</p>

                                            <h3 class="intro-content-list-titleline__title">経営情報の共有</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>幹部が同じ数字を見て話せるように、毎月確認する指標と資料の形式をそろえます。</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="moreline contents-sp">

                <div class="linkbtn more-btn">

                    <p>More</p>

                    <a class="arrowicon">

                        <div class="arrowicon__circle"></div>

                        <div class="arrowicon__arrow"></div>

                    </a>

                </div>

                <div class="linkbtn moreclose-btn">

                    <p>Close</p>

                    <a class="arrowicon">

                        <div class="arrowicon__circle"></div>

                        <div class="arrowicon__arrow"></div>

                    </a>

                </div>

            </div>

        </section>

        <div class="logoline contents-sp">

            <figure>

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="サンプル経営コンサルティング">

            </figure>

        </div>

    </div>

    <section class="progress">

        <div class="section-title">

            <h2>相談の進め方</h2>

        </div>

        <figure class="speaker">

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/speaker.png" alt="見本 太郎">

        </figure>

        <div class="progress-slide js-scroll">

            <div class="progress-list">

                <div class="progress-list-element progress-list-element--01">

                    <div class="progress-list-element__index">

                        <p>01</p>

                    </div>

                    <div class="progress-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/progress_icon01.webp" alt="">

                        </figure>

                    </div>

                    <div class="progress-list-element__read">

                        <p>お問い合わせ<br>（フォーム<br>またはメール）</p>

                    </div>

                    <div class="partition partition--left">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/partition.webp" alt="">

                        </figure>

                    </div>

                </div>

                <div class="progress-list-element progress-list-element--02">

                    <div class="progress-list-element__index">

                        <p>02</p>

                    </div>

                    <div class="progress-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/progress_icon02.webp" alt="">

                        </figure>

                    </div>

                    <div class="progress-list-element__read">

                        <p>オンライン<br>または訪問での<br>初回面談<br>（60分）</p>

                    </div>

                    <div class="partition partition--left">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/partition.webp" alt="">

                        </figure>

                    </div>

                </div>

                <div class="progress-list-element progress-list-element--03">

                    <div class="progress-list-element__index">

                        <p>03</p>

                    </div>

                    <div class="progress-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/progress_icon03.webp" alt="">

                        </figure>

                    </div>

                    <div class="progress-list-element__read">

                        <p>資料の確認・<br>課題整理</p>

                    </div>

                    <div class="partition partition--left">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/partition.webp" alt="">

                        </figure>

                    </div>

                </div>

                <div class="progress-list-element progress-list-element--04">

                    <div class="progress-list-element__index">

                        <p>04</p>

                    </div>

                    <div class="progress-list-element__icon">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/progress_icon04.webp" alt="">

                        </figure>

                    </div>

                    <div class="progress-list-element__read">

                        <p>ご提案後<br>必要に応じて<br>継続支援</p>

                    </div>

                    <div class="partition partition--left">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/partition.webp" alt="">

                        </figure>

                    </div>

                    <div class="partition partition--right">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/management/partition.webp" alt="">

                        </figure>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="subject">

        <div class="section-title">

            <h2>対象企業・組織</h2>

        </div>

        <div class="subject-list">

            <div class="subject-list-element subject-list-element--02">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person01.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>次の成長に<br>向けた計画を<br>つくりたい企業</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>利益の改善に<br>取り組みたい<br>企業</p>

                </div>

            </div>
            
            <div class="subject-list-element subject-list-element--03">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>業務の手順を<br>そろえたい<br>責任者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person02.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>会議や報告が<br>多すぎる<br>組織</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--01">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person03.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>後継者への<br>引き継ぎを<br>始める企業</p>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>