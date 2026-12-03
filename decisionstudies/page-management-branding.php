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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">事業の方向性、顧客が決めない理由、<br>ブランドの再設計、経営者の構想の言語化など、<br>経営とブランドに関わる<br class="contents-sp">課題を整理するための相談窓口です。<br>「何が問題か分からない状態」からでも<br class="contents-sp">相談可能です。<br>また本相談では、単なる戦略立案にとどまらず、<br>営業利益・売上の向上に直結する<br>「意思決定と営業構造の再設計」まで<br>一貫して扱います。</p>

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

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="決断学 DECISION STUDIES">

                </figure>

            </div>

            <div class="subread-txt">

                <p class="wow animate__fadeIn" data-wow-delay=".3s">本相談は、経営・ブランド領域と<br class="contents-sp">営業成果領域を分断せず、<br>「なぜ売上が伸びる／伸びないのか」という<br>意思決定構造そのものの設計支援として提供します。<br>特に以下のような課題に対して、<br>実務レベルでの改善を行います。</p>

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

                                            <h3 class="intro-content-list-titleline__title">営業が「頑張っているのに売上が伸びない」状態の解消</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>営業活動量はあるにもかかわらず成果につながらない場合、その原因は個人のスキルではなく、「顧客が決断できない構造」が設計されているケースが多くあります。 その構造を分解し、<span>決断が自然に生まれる営業プロセス</span>へと再設計します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">利益率を下げずに売上を伸ばす設計</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>値引き依存や競争過多の状態から脱却し、「選ばれる理由」を言語化・構造化することで、<span>価格競争に巻き込まれない営業設計</span>を行います。結果として、売上だけでなく営業利益の改善にも直結する状態を目指します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">営業組織の“属人化”からの脱却</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>トップ営業に依存している状態や、個人の経験値に依存した営業体制を見直し、再現性のある営業プロセス・判断基準・提案構造を設計します。<br>これにより、組織全体の営業力を底上げします。</p>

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

                                            <h3 class="intro-content-list-titleline__title">「提案しているのに決まらない」問題の解消</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>提案内容そのものではなく、顧客の意思決定プロセスに焦点を当て、なぜ最後の一歩で止まるのかを構造的に分析します。<br>その上で、<span>“決まる提案”の設計思想</span>へと転換します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">営業とブランドの分断の解消</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>マーケティング・営業・ブランドがバラバラに動いている状態を統合し、「顧客が最終的に決断するまでの一貫したストーリー」を設計します。 これにより、問い合わせから受注までの歩留まりを改善します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">営業組織へのコンサルティング（重点領域）</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>本領域は、単なるアドバイスではなく、営業組織そのものの変革支援です。</p>

                                            <ul>

                                                <li>営業戦略の再設計</li>

                                                <li>提案構造の改善</li>

                                                <li>トップ営業の思考の言語化と横展開</li>

                                                <li>営業会議・意思決定プロセスの再構築</li>

                                                <li>KPI設計の見直し（売上ではなく“決断率”の設計）</li>

                                            </ul>

                                            <p>これにより、短期的な売上改善だけでなく、中長期的な営業利益の最大化を目指します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">経営者の構想の言語化</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>頭の中にはあるが、社内・外部に伝わらない構想を整理し、意思決定可能な言葉に変換します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">ブランドの再設計</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>既存ブランドの強み・弱みを整理し、「選ばれる理由」を再定義します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">顧客が決めない理由の分析</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>商談・問い合わせはあるが成約しない理由を、心理・構造の両面から分析します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">組織が動かない問題の整理</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>会議はしているが決まらない、動かない状態の構造的要因を明らかにします。</p>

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

                                            <h3 class="intro-content-list-titleline__title">商品・サービスの価値再定義</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>価格競争に陥っている状態から脱し、「選ばれる意味」を再設計します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">デザイン・表現の再構築</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>Webサイト、資料、広告などが成果につながらない原因を整理し、改善方向を設計します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">新規事業・プロジェクト設計</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>新規事業のコンセプト、ターゲット、提供価値を構造的に整理します。</p>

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

                                            <h3 class="intro-content-list-titleline__title">経営幹部との認識統一</h3>

                                        </div>

                                        <div class="intro-content-list-readline">

                                            <p>経営者の意図と現場の理解のズレを整理し、意思決定の共通言語を作ります。</p>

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

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="決断学 DECISION STUDIE">

            </figure>

        </div>

    </div>

    <section class="progress">

        <div class="section-title">

            <h2>相談の進め方</h2>

        </div>

        <figure class="okumura">

            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/okumura.webp" alt="奥村 友裕">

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

                        <p>事前ヒアリング<br>（フォーム<br>またはメール）</p>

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

                        <p>オンライン<br>または対面での<br>初回セッション<br>（60〜90分）</p>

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

                        <p>論点整理・<br>構造化</p>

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

                        <p>必要に応じて<br>継続支援または<br>プロジェクト化</p>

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

                    <p>売上はあるが、<br>次の成長軸が<br>見えない経営者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--04">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person04.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>ブランドの<br>方向性に<br>迷っている企業</p>

                </div>

            </div>
            
            <div class="subject-list-element subject-list-element--03">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person05.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>営業成果が<br>伸び悩んでいる<br>事業責任者</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--05">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person02.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>社内の<br>意思決定が<br>遅い組織</p>

                </div>

            </div>

            <div class="subject-list-element subject-list-element--01">

                <div class="subject-list-element__person">

                    <figure >

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/person03.webp" alt="">

                    </figure>

                </div>

                <div class="subject-list-element__title">

                    <p>新規事業の<br>方向性を整理<br>したいチーム</p>

                </div>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>