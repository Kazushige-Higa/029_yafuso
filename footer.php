<?php if (!empty($use_yafuso_layout)) : ?>
    <footer>
        <section>
            <div id="access" class="yafuso_access_029 bg_img type2 bg_black bg_blur">
                <div class="yafuso_single_029">
                    <div class="yafuso_section_title_029">
                        <span aria-hidden="true"></span>
                        <h2 class="act txt_split type_popup">アクセス・営業情報</h2>
                    </div>
                    <div class="yafuso_access_grid_029">
                        <div class="yafuso_access_panel_029">
                            <dl>
                                <div>
                                    <dt><i class="fa-solid fa-location-dot" aria-hidden="true"></i>住所</dt>
                                    <dd><?php echo htmlspecialchars($postalCode, ENT_QUOTES, 'UTF-8'); ?> <?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <div>
                                    <dt><i class="fa-solid fa-building" aria-hidden="true"></i>目印</dt>
                                    <dd>「マルシンV1」の大きな看板が目印</dd>
                                </div>
                                <div>
                                    <dt><i class="fa-regular fa-clock" aria-hidden="true"></i>営業時間</dt>
                                    <dd>火〜日 18:00〜2:00（店により異なります）</dd>
                                </div>
                                <div>
                                    <dt><i class="fa-regular fa-calendar" aria-hidden="true"></i>定休日</dt>
                                    <dd>月曜日</dd>
                                </div>
                                <div>
                                    <dt><i class="fa-solid fa-phone" aria-hidden="true"></i>お問い合わせ</dt>
                                    <dd>お問い合わせは各店へお願いします。各店の連絡先・SNSは「<a class="yafuso_info_link" href="<?= htmlspecialchars(yafuso_url('/market_stalls.php'), ENT_QUOTES, 'UTF-8') ?>">屋台のご紹介</a>」のページをご覧ください。<br>
                                        <a class="yafuso_info_link" href="<?= htmlspecialchars(yafuso_url('/faq.php'), ENT_QUOTES, 'UTF-8') ?>">よくある質問はこちら</a>
                                        <div class="yafuso_access_notice_029">
                                            <h3><i class="fa-solid fa-car" aria-hidden="true"></i>無料駐車場100台以上</h3>
                                            <p>屋台村と同じ敷地内に、無料駐車場が100台以上あります。営業終了までご利用いただけます。</p>
                                            <div class="yafuso_drunk_driving_notice_029">
                                                <img decoding="async" src="<?php echo $img; ?>/stop_icon.webp" alt="飲酒運転禁止" loading="lazy">
                                                <div>
                                                    <h4>飲酒運転禁止</h4>
                                                    <p><strong>飲酒運転は絶対におやめください。</strong><br>
                                                        お酒を楽しまれた後は代行・タクシーのご利用をおすすめします。</p>
                                                </div>
                                            </div>
                                        </div>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                        <div class="yafuso_map_panel_029">
                            <div class="yafuso_map_embed_029">
                                <?php echo $gmap; ?>
                            </div>
                            <a href="<?php echo htmlspecialchars($maplink, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                Googleマップを開く
                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="yafuso_footer_029">
            <a class="yafuso_footer_logo_029 act inup" href="<?= htmlspecialchars(yafuso_url('/'), ENT_QUOTES, 'UTF-8') ?>" aria-label="やふそ屋台村 ちょうちん横丁 トップ">
                <img decoding="async" src="<?php echo $img; ?>/logo.webp" alt="やふそ屋台村 ちょうちん横丁" loading="lazy">
            </a>
            <nav class="yafuso_footer_nav_029" aria-label="フッターナビゲーション">
                <a href="<?= htmlspecialchars(yafuso_url('/'), ENT_QUOTES, 'UTF-8') ?>">トップページ</a>
                <a href="<?= htmlspecialchars(yafuso_url('/concept.php'), ENT_QUOTES, 'UTF-8') ?>">コンセプト</a>
                <a href="<?= htmlspecialchars(yafuso_url('/about_yafuso.php'), ENT_QUOTES, 'UTF-8') ?>">屋富祖とは</a>
                <a href="<?= htmlspecialchars(yafuso_url('/market_stalls.php'), ENT_QUOTES, 'UTF-8') ?>">屋台のご紹介</a>
                <a href="<?= htmlspecialchars(yafuso_url('/karaoke.php'), ENT_QUOTES, 'UTF-8') ?>">カラオケワールド ももたろう</a>
                <a href="<?= htmlspecialchars(yafuso_url('/vendors.php'), ENT_QUOTES, 'UTF-8') ?>">出店をご検討の方へ</a>
            </nav>
            <p>© 2026 有限会社 丸真産業</p>
        </div>
    </footer>
</div>
<?php endif; ?>
<script src="<?= htmlspecialchars(yafuso_url('/js/javascript.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
<script src="<?= htmlspecialchars(yafuso_url('/js/bg_parallax.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php echo $page_script ?? ''; ?>
</body>

</html>
