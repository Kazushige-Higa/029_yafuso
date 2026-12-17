<aside class="sidewrap">
    
    <div class="child border bc_eee">
        <div class="p5 bg_white">
            <figure class="tcenter">
                <img src="<?php echo $img; ?>/logo.webp" alt="やふそ屋台村 ちょうちん横丁">
            </figure>
            <p class='tcenter'>
                <span class='bold base_color border_bottom fs_25 fs_sp25'>
                    やふそ屋台村<br>ちょうちん横丁
                </span>
            </p>
            <p class="text">
                浦添市屋富祖、国道58号沿いの屋内型屋台村です。店舗やイベントの新着情報をお届けします。
            </p>
            <div class='space_1 space_sp1'></div>
            <button class='btn_mini radius center'><a href='<?php echo htmlspecialchars(yafuso_url('/'), ENT_QUOTES, 'UTF-8'); ?>'>Top page</a></button>
        </div>
    </div>

    <div class="child">
        <div class="title">ブログ新着情報</div>
        <?php
        $sidebar_blog_posts = microcms_get("/blog?limit=3&orders=-publishedAt");
        ?>
        <ul class="post_list_mini">
            <?php if ($sidebar_blog_posts && !empty($sidebar_blog_posts->contents)): ?>
                <?php foreach ($sidebar_blog_posts->contents as $side_post): ?>
                    <?php
                    $side_date_source = !empty($side_post->publishedAt) ? $side_post->publishedAt : (!empty($side_post->createdAt) ? $side_post->createdAt : '');
                    $side_timestamp = ($side_date_source !== '') ? strtotime($side_date_source) : false;
                    ?>
                    <li>
                        <a href='<?php echo htmlspecialchars(yafuso_url('/news/') . rawurlencode($side_post->id), ENT_QUOTES, 'UTF-8'); ?>'>
                            <figure class="img">
                                <?php if (isset($side_post->thumbnail->url)): ?>
                                    <img src="<?php echo htmlspecialchars($side_post->thumbnail->url, ENT_QUOTES, 'UTF-8'); ?>?w=200" alt="<?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php else: ?>
                                    <img src="<?php echo $img; ?>/no-img.jpg" alt="<?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php endif; ?>
                            </figure>
                            <div class="detail">
                                <div class="title">
                                    <?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <time class="date" datetime="<?php echo $side_timestamp ? date('Y-m-d', $side_timestamp) : ''; ?>">
                                    <?php echo $side_timestamp ? date('Y.m.d', $side_timestamp) : '-'; ?>
                                </time>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <div class="child">
        <div class="title">制作実績新着情報</div>
        <?php
        $sidebar_works_posts = microcms_get("/works?limit=3&orders=-publishedAt");
        ?>
        <ul class="post_list_mini">
            <?php if ($sidebar_works_posts && !empty($sidebar_works_posts->contents)): ?>
                <?php foreach ($sidebar_works_posts->contents as $side_post): ?>
                    <?php
                    $side_date_source = !empty($side_post->publishedAt) ? $side_post->publishedAt : (!empty($side_post->createdAt) ? $side_post->createdAt : '');
                    $side_timestamp = ($side_date_source !== '') ? strtotime($side_date_source) : false;
                    ?>
                    <li>
                        <a href='<?php echo htmlspecialchars(yafuso_url('/works/') . rawurlencode($side_post->id), ENT_QUOTES, 'UTF-8'); ?>'>
                            <figure class="img">
                                <?php if (isset($side_post->thumbnail->url)): ?>
                                    <img src="<?php echo htmlspecialchars($side_post->thumbnail->url, ENT_QUOTES, 'UTF-8'); ?>?w=200" alt="<?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php else: ?>
                                    <img src="<?php echo $img; ?>/no-img.jpg" alt="<?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php endif; ?>
                            </figure>
                            <div class="detail">
                                <div class="title">
                                    <?php echo htmlspecialchars($side_post->title, ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <time class="date" datetime="<?php echo $side_timestamp ? date('Y-m-d', $side_timestamp) : ''; ?>">
                                    <?php echo $side_timestamp ? date('Y.m.d', $side_timestamp) : '-'; ?>
                                </time>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <div class="child">
        <div class="title">アーカイブ</div>

        <?php
        // Build archive counts by month (YYYY-MM) from both blog and works posts
        $archive_counts = [];
        $archive_limit = 100;
        foreach (['/blog', '/works'] as $archive_endpoint) {
            $archive_offset = 0;
            $archive_total = 0;

            do {
                $archive_response = microcms_get($archive_endpoint . "?limit=" . $archive_limit . "&offset=" . $archive_offset);
                if (!$archive_response || empty($archive_response->contents)) {
                    break;
                }

                foreach ($archive_response->contents as $archive_post) {
                    $archive_date = '';
                    if (!empty($archive_post->publishedAt)) {
                        $archive_date = $archive_post->publishedAt;
                    } elseif (!empty($archive_post->createdAt)) {
                        $archive_date = $archive_post->createdAt;
                    }

                    if ($archive_date === '') {
                        continue;
                    }

                    $archive_timestamp = strtotime($archive_date);
                    if ($archive_timestamp === false) {
                        continue;
                    }

                    $archive_key = date('Y-m', $archive_timestamp);
                    if (!isset($archive_counts[$archive_key])) {
                        $archive_counts[$archive_key] = 0;
                    }
                    $archive_counts[$archive_key]++;
                }

                $archive_offset += $archive_limit;
                $archive_total = isset($archive_response->totalCount) ? (int)$archive_response->totalCount : $archive_offset;
            } while ($archive_offset < $archive_total);
        }

        if (!empty($archive_counts)) {
            krsort($archive_counts);
        }
        ?>

        <?php if (!empty($archive_counts)): ?>
            <div class="blog_month">
                <ul>
                    <?php foreach ($archive_counts as $archive_key => $archive_count): ?>
                        <?php
                        list($archive_year, $archive_month) = explode('-', $archive_key);
                        ?>
                        <li>
                            <a href='entry_list.php?type=all&archive=<?php echo urlencode($archive_key); ?>'><?php echo (int)$archive_year; ?>年<?php echo (int)$archive_month; ?>月</a>&nbsp;<span class="post-count"><?php echo (int)$archive_count; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

</aside>
