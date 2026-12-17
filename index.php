<?php
require_once './common.php';

$page_schema = json_decode(file_get_contents(__DIR__ . '/schema/index.json'), true, 512, JSON_THROW_ON_ERROR);
$page_title = "やふそ屋台村 ちょうちん横丁";
$page_meta_title = "やふそ屋台村 ちょうちん横丁｜浦添・屋富祖の屋内型屋台村";
$page_meta_description = $page_schema['@graph'][1]['description'];
$page_meta_image = $ogp_image;
$page_style = "";
$use_yafuso_layout = true;
$page_script = '<script src="js/slider_fullslider.js" defer></script><script src="js/notice_scroll.js" defer></script>';
?>
<?php include_once './header.php'; ?>

<main>
    <section>
        <div id="yafuso_top" class="yafuso_hero_029">
            <div class="yafuso_hero_photo_029 slider_fullslider_wrap" aria-hidden="true">
                <ul class="slider_fullslider yafuso_hero_slider_029">
                    <li class="slide active"><img decoding="async" src="<?php echo $img; ?>/03.webp" alt="ちょうちんが並ぶ屋台村で、食事とお酒を楽しむお客様" loading="eager" fetchpriority="high"></li>
                    <li class="slide"><img decoding="async" src="<?php echo $img; ?>/06.webp" alt="ちょうちんが並ぶ横丁で乾杯して楽しむお客様" loading="lazy"></li>
                    <li class="slide"><img decoding="async" src="<?php echo $img; ?>/tokunobu_2.webp" alt="屋台ラーメンとくのぶの料理イメージ" loading="lazy"></li>
                    <li class="slide"><img decoding="async" src="<?php echo $img; ?>/tebachu_1.webp" alt="屋台村で楽しめる手羽先料理" loading="lazy"></li>
                    <li class="slide"><img decoding="async" src="<?php echo $img; ?>/karaoke_generated_party.webp" alt="にぎやかで心地よい時間は、ここにある！" loading="lazy"></li>
                </ul>
            </div>
            <div class="yafuso_hero_inner_029 act inup">
                <p class="yafuso_hero_kicker_029 act01 blur">ディープな街屋富祖で飲もう！</p>
                <h1 class="act02 blur">
                    <span>やふそ屋台村</span>
                    ちょうちん横丁
                </h1>
                <div class="act04 inup">
                    <p class="yafuso_hero_lead_029">まったりひとり飲みから<br>仲間とわいわい！ハシゴ酒まで<br>にぎやかで心地よい時間は、ここにある！</p>
                    <div class="yafuso_hero_buttons_029">
                        <a href="#shops">【店舗一覧】をチェック！</a>
                        <a href="#access">【アクセス】58号線沿い！</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="yafuso_notice_title">
        <div class="yafuso_notice_029">
            <div class="yafuso_single_029 yafuso_notice_box_029">
                <h2 id="yafuso_notice_title" class="yafuso_notice_label_029 fs_22 fs_sp20">お知らせ</h2>
                <ul class="yafuso_notice_list_029" tabindex="0" aria-label="お知らせ一覧（スクロールして過去のお知らせを表示）">
                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-12-16">2026.12.16</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>「ひろきの餃子」も水曜日にお試しでランチ営業を始めました。</strong></p>
                            <p>ランチの営業時間は12:00〜14:00です。<br>
                                <a href="market_stalls.php#market_stalls_hiroki">店舗の詳しい情報はこちら</a></p>
                        </div>
                    </li>
                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-12-09">2026.12.09</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>屋台ラーメンとくのぶが「ひるのぶ」として昼営業を始めました。</strong></p>
                            <p>現在お試しで、毎週水曜日11:30から営業しています。ラストオーダーは14:00です。<br>
                                <a href="market_stalls.php#market_stalls_tokunobu">店舗の詳しい情報はこちら</a></p>
                        </div>
                    </li>
                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-12-09">2026.12.09</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>「JBOWL浦添店」がちょうちん横丁にオープンしました。</strong></p>
                            <p>もったり食感のアサイーボウルと、濃厚なグリークヨーグルトの専門店です。<br>
                                <a href="market_stalls.php#market_stalls_jbowl">店舗の詳しい情報はこちら</a></p>
                            <p><a href="https://www.instagram.com/jbowl_urasoe/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>Instagramで最新情報を見る</a></p>
                        </div>
                    </li>

                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-12-02">2026.12.02</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>「ひろきの餃子 屋富祖ちょうちん横丁店」を店舗紹介に追加しました。</strong></p>
                            <p>たれなしでもおいしい餃子を、ちょうちん横丁でお楽しみください。<br>
                                <a href="market_stalls.php#market_stalls_hiroki">店舗の詳しい情報はこちら</a></p>
                            <p><a href="https://www.instagram.com/hirokinogyoza/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>Instagramで最新情報を見る</a></p>
                        </div>
                    </li>
                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-10-02">2026.10.02</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>海鮮をメインとした居酒屋「屋富祖商店」がオープンしました。</strong></p>
                            <p>Instagramで最新情報配信中です。<br>
                                <a href="https://www.instagram.com/yafusoshoten/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>https://www.instagram.com/yafusoshoten/</a></p>
                        </div>
                    </li>
                    <li>
                        <time class="yafuso_notice_date_029 fs_16" datetime="2026-09-14">2026.09.14</time>
                        <div class="yafuso_notice_text_029 fs_16">
                            <p><strong>9/21・22・23日の連休の営業についてのお知らせ。</strong></p>
                            <p>連休や火曜祝日の場合は、連休・祝日期間中の最終日をお休みとさせていただきます。</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section>
        <div id="concept" class="yafuso_concept_029">
            <div class="yafuso_single_029 yafuso_concept_grid_029">
                <div class="yafuso_section_title_029 yafuso_section_title_center_029">
                    <span aria-hidden="true"></span>
                    <h2 class="act txt_split type_popup">飲む・食べる・歌う・遊ぶ</h2>
                </div>
                <div class="yafuso_concept_text_029 act inup">
                    <p><span class="red">浦添市屋富祖の屋台村<br class="sponly">『ちょうちん横丁』へようこそ！</span></p>
                    <p>まったりひとり飲みから、仲間とわいわい！<br class="sponly">ハシゴ酒まで、<br>
                        お酒やおつまみ・お食事を楽しみながら、<br>
                        にぎやかで心地よい時間をお過ごしください。</p>
                </div>
                <ul class="yafuso_feature_pills_029 act inup delay_1" aria-label="ちょうちん横丁の特徴">
                    <li><i class="fa-solid fa-martini-glass-citrus" aria-hidden="true"></i>せんべろあり！</li>
                    <li><i class="fa-solid fa-microphone-lines" aria-hidden="true"></i>カラオケ店併設♪</li>
                    <li><i class="fa-solid fa-yen-sign" aria-hidden="true"></i>コスパ◎</li>
                    <li><i class="fa-solid fa-snowflake" aria-hidden="true"></i>屋内で涼しい！</li>
                    <li><i class="fa-solid fa-route" aria-hidden="true"></i>アクセス良好◎</li>
                    <li><i class="fa-regular fa-clock" aria-hidden="true"></i>深夜2時まで営業</li>
                </ul>
            </div>
        </div>
    </section>

    <section>
        <div class="yafuso_top_gallery_029">
            <div>
                <div class="gallery_slider contain set4 right yafuso_top_gallery_slider_029">
                    <ul>
                        <li><img decoding="async" src="<?php echo $img; ?>/karaoke_momotaro16.webp" alt="カラオケワールドももたろうイメージ" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/01.webp" alt="屋台村の中で開かれたライブを楽しむお客様" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/karaoke_generated_party.webp" alt="カラオケワールドももたろうイメージ02" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/02.webp" alt="鳥居と「ちょうちん横丁」の看板がある、やふそ屋台村の入口（浦添市屋富祖・国道58号沿い）" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/03.webp" alt="ちょうちんが並ぶ屋台村で、食事とお酒を楽しむお客様" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/06.webp" alt="ちょうちんが並ぶ横丁で乾杯して楽しむお客様" loading="lazy"></li>
                    </ul>
                    <ul aria-hidden="true">
                        <li><img decoding="async" src="<?php echo $img; ?>/karaoke_momotaro16.webp" alt="カラオケワールドももたろうイメージ" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/01.webp" alt="屋台村の中で開かれたライブを楽しむお客様" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/karaoke_generated_party.webp" alt="カラオケワールドももたろうイメージ02" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/02.webp" alt="鳥居と「ちょうちん横丁」の看板がある、やふそ屋台村の入口（浦添市屋富祖・国道58号沿い）" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/03.webp" alt="ちょうちんが並ぶ屋台村で、食事とお酒を楽しむお客様" loading="lazy"></li>
                        <li><img decoding="async" src="<?php echo $img; ?>/06.webp" alt="ちょうちんが並ぶ横丁で乾杯して楽しむお客様" loading="lazy"></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div id="shops" class="yafuso_shops_029">
            <div class="yafuso_single_029">
                <div class="yafuso_section_title_029 yafuso_section_title_red_029 yafuso_section_title_center_029">
                    <span aria-hidden="true"></span>
                    <h2 class="act txt_split type_popup">屋台のご紹介</h2>
                </div>

                <div class="yafuso_shop_list_029">
                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_momotaro.webp" alt="カラオケワールドももたろうのSNSアイコン" loading="lazy">
                            <h3>カラオケワールド<br>
                                <span class="pink">ももたろう</span>
                            </h3>
                            <p class="yafuso_shop_lead_029">屋台村に隣接するカラオケ店♪<br>
                                屋台のお料理を持ち込み可能！</p>
                            <p class="yafuso_shop_campaign_029 blinking tcenter_sp">平日20時までのご来店で<br class="sponly">飲み放題1時間無料！</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>ダーツマシンあり</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>予約 098-879-1055</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>19:00 - 2:00（金・土・祝前日は 3:00 まで）</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/karaoke.momotaro/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@karaoke.momotaro
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_momotaro">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/karaoke.momotaro/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/karaoke_momotarou.webp" alt="カラオケワールドももたろうの店内イメージ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_okada.webp" alt="大衆横丁 おか田のSNSアイコン" loading="lazy">
                            <h3>大衆横丁 <span class="red">おか田</span></h3>
                            <p class="yafuso_shop_lead_029">大阪・西成スタイルのホルモン焼き。<br>
                                昔ながらの大衆酒場の雰囲気で、もつ煮込みが一番人気。</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>テーブルチャージなし</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>アサヒスーパードライあり</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>団体さまのご予約OK！</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>18:00 - 2:00</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/horumon_okada/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@horumon_okada
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_okada">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/horumon_okada/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/okada_0.webp" alt="大衆横丁 おか田の看板イメージ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_tokunobu.webp" alt="屋台ラーメンとくのぶのSNSアイコン" loading="lazy">
                            <h3>屋台ラーメン <span class="red">とくのぶ</span></h3>
                            <p class="yafuso_shop_lead_029">大量の煮干しと節類からとった、香り高い極上の正油スープ。<br>
                                今日をがんばる心と体に、じんわり染み渡る一杯です。</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>今日をがんばる心と体に、じんわり染み渡る活力の味</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>煮干し＆節系の香り高い、極上の正油スープ</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>ポテサラやめんまなど、店内仕込みのおつまみで赤星を楽しめます</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>ラーメン一杯だけでのご利用も、どうぞお気軽に</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>夜 18:00 - 2:00</span>
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>ひるのぶ（お試し営業）：毎週水曜日 11:30〜（L.O.14:00）</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/tokunobuyatairamen/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@tokunobuyatairamen
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_tokunobu">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/tokunobuyatairamen/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/tokunobu_1.webp" alt="屋台ラーメンとくのぶのラーメンイメージ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_tatan.webp" alt="居酒屋たーたんのSNSアイコン" loading="lazy">
                            <h3>居酒屋 <span class="red">たーたん</span></h3>
                            <p class="yafuso_shop_lead_029">沖縄料理とお肉料理がメイン。<br>
                                常時40〜50種類のフードメニューあり◎</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>日替わりおすすめあり</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>プレモルや角ハイ込みの飲み放題あり</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>18:00 - 2:00</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/ta_tan0301/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@ta_tan0301
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_tatan">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/ta_tan0301/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/tatan_3.webp" alt="居酒屋たーたんの看板イメージ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_tebachu.webp" alt="手羽先居酒屋てばちゅ〜のSNSアイコン" loading="lazy">
                            <h3>手羽先居酒屋<br><span class="red">てばちゅ〜</span></h3>
                            <p class="yafuso_shop_lead_029">こだわり調理の食べやすい手羽先が人気の居酒屋。<br>
                                気さくなスタッフ達が迎えてくれるので、お一人様から女性まで気軽に飲みに行けます！</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>女性でもふらっと入りやすい</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>横丁飲みの一軒目にも最適</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>金土祝前日は25:00まで</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>平日 18:00 - 24:00 / 金土祝前日 18:00 - 25:00</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/tebachu.tebasaki/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@tebachu.tebasaki
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_tebachu">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/tebachu.tebasaki/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/tebachu_1.webp" alt="手羽先居酒屋てばちゅ〜の看板イメージ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?php echo $img; ?>/sns_yafusoshoten.webp" alt="大衆酒場 屋富祖商店のSNSアイコン" loading="lazy">
                            <h3>大衆酒場<br><span class="red">屋富祖商店</span></h3>
                            <p class="yafuso_shop_lead_029">2026年10月2日オープン！海鮮をメインとした居酒屋。<br>
                                カツオの藁焼きや大将おまかせの刺身盛り、握り寿司に海鮮丼まで、旨い魚と旨い酒が楽しめます。</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>カツオの藁焼きを店内で焼き上げ</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>握り寿司1貫200円〜・一品物300円〜</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>飲み放題プラン・宴会コースあり</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>横丁に入って右手のお店です</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日</span>
                                <a href="https://www.instagram.com/yafusoshoten/" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>@yafusoshoten
                                </a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_yafusoshoten">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/yafusoshoten/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?php echo $img; ?>/yafusoshoten_1.webp" alt="大衆酒場 屋富祖商店の刺身盛り合わせ" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?= htmlspecialchars(yafuso_url('/image/sns_hiroki.webp'), ENT_QUOTES, 'UTF-8') ?>" alt="ひろきの餃子のSNSアイコン" loading="lazy">
                            <h3>ひろきの餃子<br><span class="red">屋富祖<br>ちょうちん横丁店</span></h3>
                            <p class="yafuso_shop_lead_029">たれなしでもおいしい餃子を、ちょうちん横丁で。香ばしく焼き上げた餃子を囲んで、気軽に一杯楽しみませんか。</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>たれなしでもおいしい餃子</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>夜の定休日は毎週月・火・水曜日</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>水曜ランチ（お試し）12:00〜14:00</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>夜 18:00〜23:00</span>
                                <a href="https://www.instagram.com/hirokinogyoza/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>@hirokinogyoza</a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_hiroki">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/hirokinogyoza/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?= htmlspecialchars(yafuso_url('/image/hiroki_gyoza.webp'), ENT_QUOTES, 'UTF-8') ?>" alt="ひろきの餃子の焼き餃子と具材の断面" loading="lazy">
                        </figure>
                    </article>

                    <article class="yafuso_shop_card_029 act inup">
                        <div class="yafuso_shop_body_029">
                            <img decoding="async" class="yafuso_shop_sns_icon_029" src="<?= htmlspecialchars(yafuso_url('/image/sns_jbowl.webp'), ENT_QUOTES, 'UTF-8') ?>" alt="JBOWL浦添店のSNSアイコン" loading="lazy">
                            <h3><span class="red">JBOWL</span>浦添店</h3>
                            <p class="yafuso_shop_lead_029">夜でも楽しめる、もったり食感のアサイーボウルと濃厚なグリークヨーグルトの専門店。横丁でのお食事や飲み会のあとに、スイーツはいかがですか。</p>
                            <ul class="yafuso_shop_points_029">
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>アサイーボウル＆グリークヨーグルト</li>
                                <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i>写真を撮って楽しめる撮影スペースあり</li>
                            </ul>
                            <div class="yafuso_shop_meta_029">
                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i>営業時間はInstagramストーリーでご案内</span>
                                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>毎週月曜日定休</span>
                                <a href="https://www.instagram.com/jbowl_urasoe/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>@jbowl_urasoe</a>
                            </div>
                            <div class="yafuso_shop_actions_029">
                                <a class="yafuso_shop_detail_button_029" href="market_stalls.php#market_stalls_jbowl">詳しくはコチラ</a>
                                <a class="yafuso_shop_sns_button_029" href="https://www.instagram.com/jbowl_urasoe/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i>フォローする</a>
                            </div>
                        </div>
                        <figure class="yafuso_shop_visual_029">
                            <img decoding="async" src="<?= htmlspecialchars(yafuso_url('/image/jbowl_bowl.webp'), ENT_QUOTES, 'UTF-8') ?>" alt="JBOWL浦添店のフルーツやビスケットを添えたボウル" loading="lazy">
                        </figure>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div id="scene" class="yafuso_scene_029">
            <div class="yafuso_single_029">
                <div class="yafuso_section_title_029 yafuso_section_title_center_029">
                    <span aria-hidden="true"></span>
                    <h2 class="act txt_split type_popup">こんな時には"屋台村"へ！</h2>
                </div>
                <ul class="yafuso_scene_grid_029 act inup">
                    <li>
                        <figure>
                            <img decoding="async" src="<?php echo $img; ?>/use_party_v2.webp" alt="飲み会・打ち上げのイメージ" loading="lazy">
                        </figure>
                        <div>
                            <h3><span>01</span>飲み会・打ち上げ</h3>
                            <p>友達・会社の同僚・サークル仲間と。食事の後の楽しいカラオケまで、全部ここで完結♪</p>
                        </div>
                    </li>
                    <li>
                        <figure>
                            <img decoding="async" src="<?php echo $img; ?>/use_date_v2.webp" alt="デート・女子会のイメージ" loading="lazy">
                        </figure>
                        <div>
                            <h3><span>02</span>カジュアルな飲みに◎</h3>
                            <p>横丁の中でハシゴ酒できて移動も楽！</p>
                        </div>
                    </li>
                    <li>
                        <figure>
                            <img decoding="async" src="<?php echo $img; ?>/use_karaoke_v2.webp" alt="カラオケ × 屋台村のイメージ" loading="lazy">
                        </figure>
                        <div>
                            <h3><span>03</span>カラオケ × 屋台村</h3>
                            <p>個室で歌いながら、屋台の本格フードを持ち込んで楽しめる特別体験。</p>
                        </div>
                    </li>
                    <li>
                        <figure>
                            <img decoding="async" src="<?php echo $img; ?>/use_solo_v2.webp" alt="一人飲み・ふらっと立ち寄りの店主イメージ" loading="lazy">
                        </figure>
                        <div>
                            <h3><span>04</span>一人飲み・ふらっと立ち寄り</h3>
                            <p>アットホームな空間で、まったり過ごしたいひとり時間にも◎</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

</main>

<?php include_once './footer.php'; ?>
