<?php

/**
 * Created by PhpStorm.
 * User: shado
 * Date: 1/14/2019
 * Time: 0:31
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>
<!DOCTYPE HTML>
<html class="no-js" lang="zh-CN">

<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="renderer" content="webkit">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $directory = $this->is('page', 'articles'); $assets = cloverAssets($this); ?>
    <title><?php if ($directory) echo '文章目录 - '; else $this->archiveTitle(array(
                'category' => _t('%s'),
                'search'   => _t('包含关键字 %s 的文章'),
                'tag'      => _t('标签 %s 下的文章'),
                'author'   => _t('%s 发布的文章')
            ), '', ' - '); ?><?php $this->options->title(); ?>
    </title>

    <!--twitter card begin-->
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@idealclover" />
    <meta name="twitter:creator" content="@idealclover" />
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php $this->permalink() ?>" />
    <meta property="og:title" itemprop="name" content="<?php if ($directory) echo '文章目录'; else $this->archiveTitle('', ''); ?>" />
    <meta property="og:image" itemprop="image" content="<?php $this->options->themeUrl('assets/favicon/android-chrome-192x192.png?v=3'); ?>">
    <?php if ($this->is('post')) : ?>
        <!-- <meta itemprop="image" content="<?php // echo Content::returnHeaderImgSrc($this, 'post', 0, true);
                                                ?>"> -->
        <meta name="description" itemprop="description" property="og:description" content="<?php $this->excerpt(); ?>">
    <?php else : ?>
        <meta name="description" property="og:description" itemprop="description" content="<?php $this->options->description(); ?>">
    <?php endif; ?>
    <!--twitter card end-->

    <meta name="apple-mobile-web-app-capable" content="no">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="idealclover">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php $this->options->themeUrl('assets/favicon/apple-touch-icon.png?v=3'); ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="<?php $this->options->themeUrl('assets/favicon/favicon-32x32.png?v=3'); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php $this->options->themeUrl('assets/favicon/favicon-16x16.png?v=3'); ?>">
    <link rel="icon" type="image/svg+xml" sizes="any" href="<?php $this->options->themeUrl('assets/favicon/clover.svg?v=3'); ?>">
    <link rel="mask-icon" href="<?php $this->options->themeUrl('assets/favicon/safari-pinned-tab.svg?v=3') ?>" color="#35ac76">
    <meta name="msapplication-TileColor" content="#f5f8f3">
    <meta name="theme-color" content="#f5f8f3">
    <link rel="manifest" href="https://idealclover.top/manifest.json">

    <link crossorigin="anonymous" integrity="sha384-9Z9AuAj0Xi0z7WFOSgjjow8EnNY9wPNp925TVLlAyWhvZPsf5Ks23Ex0mxIrWJzJ" href="https://lib.baomitu.com/normalize/8.0.1/normalize.min.css" rel="stylesheet">
    <link crossorigin="anonymous" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" href="https://lib.baomitu.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link crossorigin="anonymous" integrity="sha512-5bGVgbI2xuyCes5Q7colxgLChuX/2lidwyC6zFo0Fu7Nb46xf55YcMwojQel2JBxaJoa3w0d14dKek6TbGROfQ==" href="https://lib.baomitu.com/bootswatch/4.6.0/flatly/bootstrap.min.css" rel="stylesheet">
    <?php if ($assets['gallery']) : ?>
    <link crossorigin="anonymous" integrity="sha384-Q8BgkilbsFGYNNiDqJm69hvDS7NCJWOodvfK/cwTyQD4VQA0qKzuPpvqNER1UC0F" href="https://lib.baomitu.com/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet">
    <?php endif; ?>
    <?php if ($assets['code']) : ?>
    <link crossorigin="anonymous" integrity="sha512-UPcL+5Ec/OV1+OGGgpK9ZS1NLz/sXczHAYUkSaSMQjgIYufontU+rYGAkK9B//Oze4cFTLfLnzNtsI+cG2FwjQ==" href="https://lib.baomitu.com/highlight.js/10.7.3/styles/dracula.min.css" rel="stylesheet">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('assets/styles/main.min.css?version=25010701'); ?>">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="<?php $this->options->themeUrl('assets/styles/clover.woff2'); ?>">
    <script crossorigin="anonymous" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" src="https://lib.baomitu.com/jquery/3.6.0/jquery.min.js"></script>
    <?php if ($assets['gallery']) : ?>
    <script>
        document.addEventListener('error', event => {
            const img = event.target;
            if (!img.matches?.('img[data-clover-preview][srcset]')) return;
            img.removeAttribute('srcset');
            img.removeAttribute('sizes');
        }, true);
    </script>
    <?php endif; ?>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-112910356-3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-112910356-3');
        window.heap = window.heap || [], heap.load = function(e, t) {
            window.heap.appid = e, window.heap.config = t = t || {};
            var r = document.createElement("script");
            r.type = "text/javascript", r.async = !0, r.src = "https://cdn.heapanalytics.com/js/heap-" + e + ".js";
            var a = document.getElementsByTagName("script")[0];
            a.parentNode.insertBefore(r, a);
            for (var n = function(e) {
                    return function() {
                        heap.push([e].concat(Array.prototype.slice.call(arguments, 0)))
                    }
                }, p = ["addEventProperties", "addUserProperties", "clearEventProperties", "identify", "resetIdentity", "removeEventProperty", "setEventProperties", "track", "unsetEventProperty"], o = 0; o < p.length; o++) heap[p[o]] = n(p[o])
        };
        heap.load("852527073");
    </script>
    <!-- 通过自有函数输出HTML头部信息 -->
    <?php cloverRenderHook($this, 'header', $assets); ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('assets/styles/clover.css?v=261213.7'); ?>">
</head>

<?php $portal = $this->getThemeFile() === 'index.php'; ?>
<body id="top" class="<?php echo $portal ? 'entrance' : 'reading'; ?>">
    <script>
        (function () {
            var mode;
            try { mode = localStorage.getItem('darkSwitch'); } catch (_) {}
            document.body.dataset.theme = mode || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        })();
    </script>
    <a class="skip" href="#main">跳到主要内容</a>
    <header class="mast">
        <nav class="site-nav" aria-label="主导航">
            <a class="brand" href="<?php $this->options->siteUrl(); ?>">
                <svg viewBox="-38 -38 76 76" width="36" height="36" aria-hidden="true">
                    <defs><path id="petal" d="M0 0C-5-3-23-15-18-26Q-14-36 0-30Q14-36 18-26C23-15 5-3 0 0"/></defs>
                    <image href="<?php $this->options->themeUrl('assets/favicon/clover.svg?v=3'); ?>" x="-38" y="-38" width="76" height="76"/>
                </svg>idealclover
            </a>
            <button type="button" class="menu-toggle" hidden aria-controls="sections" aria-expanded="false" aria-label="导航菜单">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 17h18"/></svg>
            </button>
            <div id="sections">
                <a <?php if ($this->is('index')) echo 'aria-current="page"'; ?> href="<?php $this->options->siteUrl(); ?>">主页</a>
                <a <?php if ($directory) echo 'aria-current="page"'; ?> href="<?php $this->options->index('articles.html'); ?>">目录</a>
                <?php $category = $this->widget('Widget_Metas_Category_List');
                while ($category->next()) : if ($category->levels === 0) : ?>
                    <a <?php if ($this->is('category',$category->slug)) echo 'aria-current="page"'; ?> href="<?php $category->permalink(); ?>"><?php $category->name(); ?></a>
                <?php endif; endwhile; ?>
                <a <?php if ($this->is('page','about')) echo 'aria-current="page"'; ?> href="<?php $this->options->index('about.html'); ?>">关于</a>
            </div>
            <button class="search-toggle" type="button" aria-label="搜索" title="搜索" aria-haspopup="dialog" hidden>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/></svg>
            </button>
            <button id="darkSwitch" type="button" aria-label="深色模式" title="切换明暗模式" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 14A9 9 0 0 1 10 3a9 9 0 1 0 11 11Z"/></svg>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M5 19l1-1M18 6l1-1"/></svg>
            </button>
            <?php if (!$portal): ?>
                <button class="sidebar-toggle" type="button" aria-label="收起侧栏" title="收起侧栏" aria-controls="blog-sidebar" aria-expanded="true" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M15 4v16h3q3 0 3-3V7q0-3-3-3Z"/></svg>
                </button>
            <?php endif; ?>
        </nav>
        <?php if ($this->is('post')) : ?><div class="read-progress" aria-hidden="true"></div><?php endif; ?>
    </header>
    <?php if (!$portal): ?>
    <aside class="subscribe-note" id="banner" hidden>
        <a href="https://listmonk.idealclover.cn/subscription/form" rel="noreferrer" target="_blank">用邮箱订阅翠翠的博客吧！</a>
        <button type="button" aria-label="关闭订阅提示">×</button>
    </aside>
    <?php endif; ?>
    <script src="<?php $this->options->themeUrl('assets/scripts/clover.js?v=261213.7'); ?>"></script>
    <?php
    if ($this->is('single')) {
        $cid = $this->cid;
        $db = Typecho_Db::get();
        $row = $db->fetchRow($db->select('views')->from('table.contents')->where('cid = ?', $cid));
        $db->query($db->update('table.contents')->rows(array('views' => (int) $row['views'] + 1))->where('cid = ?', $cid));
    }
    ?>
