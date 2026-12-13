<?php

/**
 * 愿未来能让人有所期待。
 *
 * @package clover
 * @author idealclover
 * @version 0.0.1
 * @link https://idealclover.top
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>

<?php $this->need('components/header.php'); ?>
<main id="main" class="lost">
    <h1>404</h1><p>没有找到这个页面。</p>
    <a class="btn btn-primary" href="<?php $this->options->siteUrl(); ?>">回到首页</a>
    <a class="btn btn-outline-dark" href="<?php $this->options->index('articles.html'); ?>">浏览目录</a>
</main>
<?php $this->need('components/footer.php'); ?>