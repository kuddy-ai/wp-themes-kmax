<?php
/**
 * Table of Contents for single post
 */
if (!defined('ABSPATH')) exit;

$content = get_the_content();
$toc_items = [];

// Extract h2/h3 headings
preg_match_all('/<h([23])([^>]*)>(.*?)<\/h[23]>/is', $content, $matches, PREG_SET_ORDER);

if (empty($matches)) {
    return;
}

foreach ($matches as $match) {
    $level = (int) $match[1];
    $attrs = $match[2];
    $title = strip_tags($match[3]);

    // Try to get existing id from heading
    preg_match('/id=["\']([^"\']+)["\']/', $attrs, $id_match);
    $id = !empty($id_match[1]) ? $id_match[1] : sanitize_title($title);

    $toc_items[] = [
        'level' => $level,
        'title' => $title,
        'id' => $id,
    ];
}
?>
<section class="toc-widget">
    <div class="toc-header">
        <h4>文章目录</h4>
        <button class="toc-toggle" aria-label="切换目录"></button>
    </div>
    <nav class="toc-nav">
        <ol class="toc-list">
            <?php foreach ($toc_items as $item) : ?>
                <li class="toc-item toc-level-<?php echo esc_attr($item['level']); ?>">
                    <a href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['title']); ?></a>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
</section>
