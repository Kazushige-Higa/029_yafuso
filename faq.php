<?php
require_once './common.php';

$page_title = 'よくある質問';
$page_meta_title = 'よくある質問｜やふそ屋台村 ちょうちん横丁';
$page_meta_description = 'やふそ屋台村 ちょうちん横丁のよくある質問。駐車場（無料・100台以上）、営業時間と定休日、代行・タクシーでの帰り方、一人飲み、子ども連れ、カラオケへの持ち込みなどにお答えします。';
$page_meta_image = $ogp_image;
$use_yafuso_layout = true;
$faq_file = __DIR__ . '/schema/faq.json';
$page_schema = json_decode(file_get_contents($faq_file), true, 512, JSON_THROW_ON_ERROR);
$updated = (new DateTimeImmutable('@' . filemtime($faq_file)))->setTimezone(new DateTimeZone('Asia/Tokyo'));

$faq_groups = [1 => '場所・営業', 5 => '車・帰り方', 9 => '使い方'];
$faq_links = [
    '各店のInstagram' => '/market_stalls.php',
    '屋台のご紹介' => '/market_stalls.php',
    '各店舗の欄' => '/market_stalls.php',
    'カラオケワールド ももたろう' => '/karaoke.php',
    '屋富祖' => '/about_yafuso.php',
    '出店をご検討の方へ' => '/vendors.php',
];

function faq_answer_html(string $answer, int $number, array $links): string
{
    $html = htmlspecialchars($answer, ENT_QUOTES, 'UTF-8');
    foreach ($links as $label => $path) {
        if (($label === '屋富祖' && $number !== 22) || $number === 20) {
            continue;
        }
        $url = htmlspecialchars(yafuso_url($path), ENT_QUOTES, 'UTF-8');
        $html = preg_replace('/' . preg_quote($label, '/') . '/u', '<a class="yafuso_info_link" href="' . $url . '">' . $label . '</a>', $html, 1);
    }
    return $html;
}
include_once './header.php';
?>
<main id="faq" class="yafuso_faq_029">
    <h1>よくある質問</h1>
    <p>最終更新日：<time datetime="<?= $updated->format('Y-m-d') ?>"><?= $updated->format('Y年n月j日') ?></time></p>
    <nav class="faq_categories" aria-label="質問のカテゴリー">
        <?php foreach ($faq_groups as $first => $label): ?>
            <a href="#faq-group-<?= $first ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
    <?php foreach ($page_schema['mainEntity'] as $index => $item): ?>
        <?php $number = $index + 1; ?>
        <?php if (isset($faq_groups[$number])): ?>
            <h2 id="faq-group-<?= $number ?>"><?= $faq_groups[$number] ?></h2>
        <?php endif; ?>
        <details>
            <summary><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></summary>
            <p><?= faq_answer_html($item['acceptedAnswer']['text'], $number, $faq_links) ?></p>
        </details>
    <?php endforeach; ?>
    <p>各店の最新の情報は、各店の Instagram でご確認ください。</p>
</main>
<?php include_once './footer.php'; ?>
