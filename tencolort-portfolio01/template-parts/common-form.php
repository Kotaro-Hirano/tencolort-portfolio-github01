<?php //共通フォーム用テンプレート ?>
<?php

    // フォームのご相談内容初期値用変数
    $consultation_initial = '';

    if ( is_page('interviews-comments')  ) {

        // 取材・コメントを依頼する
        $consultation_initial = 'interviews';

    } elseif ( is_page('lecture-seminar')  ) {

        // 講演・セミナーを依頼する
        $consultation_initial = 'lecture';

    } elseif ( is_page('management-branding')  ) {

        // 経営・業務改善について相談する
        $consultation_initial = 'management';

    } elseif ( is_page('training-development')  ) {

        // 企業研修・幹部育成について相談する
        $consultation_initial = 'training';

    }

?>

<div class="common-formcontents">

    <div class="formtitle">

        <p>コンタクト</p>

        <h2>CONTACT</h2>

    </div>

    <div class="formread">

        <p>お気軽にご相談ください。</p>

    </div>

    <div class="contact-body">

        <form id="form-contact" class="h-adr" action="<?php echo esc_url(home_url('/contact/contact-confirmation/')); ?>" method="post" name="form_contact" onsubmit="return validate(this)">

            <span class="p-country-name" style="display:none;">Japan</span>

            <?php wp_nonce_field('contact_form', 'contact_nonce'); ?>

            <?php // bot対策用の隠し項目（人は入力しない） ?>
            <div style="display:none;" aria-hidden="true">
                <input type="text" name="contact_note" value="" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-line form-line--name form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">お名前</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="form-input-core">

                            <p><input class="check_required" type="text" name="sei" value="" placeholder="姓"></p>

                            <p><input class="check_required" type="text" name="mei" value="" placeholder="名"></p>

                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="form-line form-line--company form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">会社名・団体名</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="form-input-core">

                            <p><input class="check_required" type="text" name="company" value=""></p>

                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="form-line form-line--job form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">職種、役職</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="form-input-core">

                            <p><input class="check_required" type="text" name="job" value=""></p>

                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="form-line form-line--tel form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">携帯電話番号</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="form-input-core">

                            <p class="number"><input class="check_required check_phone_head" type="text" inputmode="numeric" name="tel1" value=""></p>

                            <p class="haifun">-</p>

                            <p class="number"><input class="check_required check_phone_middle" type="text" inputmode="numeric" name="tel2" value=""></p>

                            <p class="haifun">-</p>

                            <p class="number"><input class="check_required check_phone_bottom" type="text" inputmode="numeric" name="tel3" value=""></p>

                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="form-line form-line--email form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">メールアドレス</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="form-input-core">

                            <p><input class="check_required check_email" type="text" inputmode="email" name="email" value=""></p>

                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="form-line form-line--consultation form_valid">
                
                <div class="form-line-core">

                    <div class="form-heading">

                        <p class="form-heading__title">ご相談内容</p>

                        <p class="form-heading__required">（必須）</p>

                    </div>
                            
                    <div class="form-input">

                        <div class="consultation-read">

                            <p>該当する項目を選択してください</p>

                        </div>

                        <div class="form-input-core">

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="取材・コメントを依頼する" class="check_required radioButton" <?php echo ($consultation_initial === 'interviews') ? 'checked' : ''; ?> />取材・コメントを依頼する
                            </label>

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="講演・セミナーを依頼する" class="radioButton" <?php echo ($consultation_initial === 'lecture') ? 'checked' : ''; ?> />講演・セミナーを依頼する
                            </label>

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="経営・業務改善について相談する" class="radioButton" <?php echo ($consultation_initial === 'management') ? 'checked' : ''; ?> />経営・業務改善について相談する
                            </label>

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="企業研修・幹部育成について相談する" class="radioButton" <?php echo ($consultation_initial === 'training') ? 'checked' : ''; ?> />企業研修・幹部育成について相談する
                            </label>

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="セールス組織を強くしたい" class="radioButton" />セールス組織を強くしたい
                            </label>

                            <label class="radioItem">
                                <input type="radio" name="consultation" value="付加価値の高い商品を開発したい" class="radioButton" />付加価値の高い商品を開発したい
                            </label>

                            <div class="radio-other">

                                <label class="radioItem">
                                    <input type="radio" name="consultation" value="その他、相談したいことがある" class="radioButton" />その他、相談したいことがある
                                </label>

                                <p class="consultation-otherdetails">
                                    
                                    <textarea id="consultation_otherdetails_textarea" class="check_required" name="consultation_other" rows="4" value="" placeholder="具体的にご記入ください"></textarea>
                                
                                    </p>

                            </div>
                            
                        </div>

                        <div class="errorline"><p class="errortxt"></p></div>

                    </div>
                
                </div>
                    
            </div>

            <div class="buttonarea">

                <button class="buttonarea__button buttonarea__button--send hover-btn" type="submit" name="form-property">

                    <span class="txt">確認画面へ</span>

                    <span class="arrowicon">

                        <span class="arrowicon__circle"></span>

                        <span class="arrowicon__arrow"></span>

                    </span>

                </button>

            </div>

            <div id="inputerror" class="inputerror">

                <p>入力内容をご確認ください</p>

            </div>

        </form>

    </div>

    <section class="messageline">

        <div class="message">

            <p>最初のご相談では、現在の状況を伺います。<br>まだ整理できていない課題でも構いません。<br>サンプル経営コンサルティングは、皆様に合った進め方を<br>一緒に考えます。</p>

        </div>

        <div class="fukidashi">

            <figure class="fukidashi__img">

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/contact/fukidashi.webp" alt="">

            </figure>

        </div>

    </section>

</div>