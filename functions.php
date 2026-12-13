<?php

/**
 * Created by PhpStorm.
 * User: shado
 * Date: 1/14/2019
 * Time: 22:14
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;

//获取顶级分类
function gettopcategory($category)
{
    $db = Typecho_Db::get();
    $prefix = $db->getPrefix();
    $rs = $db->fetchRow($db->select()->from($prefix . 'metas')->where('slug = ?', $category)->limit(1));

    if ($rs['parent'] == 0) {
        return $rs['slug'];
    } else {
        $rs2 = $db->fetchRow($db->select()->from($prefix . 'metas')->where('mid = ?', $rs['parent'])->limit(1));
        return $rs2['slug'];
    }
}

function createCatalog($obj)
{    //为文章标题添加锚点
    global $catalog;
    global $catalog_count;
    $catalog = array();
    $catalog_count = 0;
    $obj = preg_replace_callback('/<h([1-6])(.*?)>(.*?)<\/h\1>/i', function ($obj) {
        global $catalog;
        global $catalog_count;
        $catalog_count++;
        $catalog[] = array('text' => trim(strip_tags($obj[3])), 'depth' => $obj[1], 'count' => $catalog_count);
        return '<h' . $obj[1] . $obj[2] . '><a id="cl-' . $catalog_count . '"></a>' . $obj[3] . '</h' . $obj[1] . '>';
    }, $obj);
    return $obj;
}

function themeInit($archive)
{
    if ($archive->is('single')) {
        $archive->content = createCatalog($archive->content);
    }
}

function cloverCommentAvatar($comments, $default)
{
    ob_start();
    $comments->gravatar(45, $default);
    echo preg_replace('~<img\b(?![^>]*\sloading\s*=)~i', '<img loading="lazy"', ob_get_clean());
}

function cloverArticleImages($html)
{
    return preg_replace_callback('~<(script|style|pre|code|picture|noscript)\b[^>]*>.*?</\1>(*SKIP)(*F)|<!--.*?-->(*SKIP)(*F)|<img\b(?:"[^"]*"|\'[^\']*\'|[^\'">])*>~is', function ($match) {
        $tag = $match[0];
        if (!preg_match('~\ssrc\s*=\s*(["\'])(.*?)\1~i', $tag, $src)
            || preg_match('~\s(?:srcset|data-src|loading|sizes)\s*=|\stype=["\']memo["\']~i', $tag)) return $tag;

        $attrs = ' loading="lazy" data-clover-image';
        if (!preg_match('~\sdecoding\s*=~i', $tag)) $attrs .= ' decoding="async"';
        if (preg_match('~^https://(cdn|image)\.idealclover\.cn/blog/([^\s"\'<>?#,]+\.(?:png|jpe?g))$~iD', $src[2], $url)) {
            static $sizes;
            if ($sizes === null) $sizes = json_decode(file_get_contents(__DIR__ . '/assets/image-sizes.json'), true);
            $size = $sizes[rawurldecode($url[2])] ?? null;
            if ($size && !preg_match('~\s(?:width|height)\s*=~i', $tag)) {
                $attrs .= ' width="' . $size[0] . '" height="' . $size[1] . '"';
                if (!preg_match('~\sstyle\s*=~i', $tag)) {
                    $attrs .= ' style="--image-ratio:' . $size[0] . '/' . $size[1] . '"';
                }
            }
            $base = 'https://' . $url[1] . '.idealclover.cn/blog/' . $url[2];
            $max = min($size[0] ?? 1600, 1600);
            $sources = [];
            foreach ([400, 640, 800, 1120, 1600] as $width) {
                $width = min($width, $max);
                $sources[] = $base . '?imageMogr2/thumbnail/' . $width . 'x/format/webp ' . $width . 'w';
                if ($width === $max) break;
            }
            $attrs .= ' sizes="auto, (max-width: 740px) 82vw, 728px" srcset="' . implode(', ', $sources) . '" data-clover-preview';
        }
        return '<img' . $attrs . substr($tag, 4);
    }, $html);
}

function cloverAssets($archive)
{
    $file = $archive->getThemeFile();
    $body = in_array($file, ['post.php', 'page.php', 'about.php', 'cross.php'], true);
    $html = $body ? $archive->content : '';
    if ($file === 'archive.php') {
        foreach ($archive->stack as $row) {
            $html .= explode('<!--more-->', $row['text'], 2)[0];
        }
    }
    return [
        'code' => (bool) preg_match('~<pre\b[^>]*>\s*<code\b|^\h*(```|\~\~\~)~im', $html),
        'gallery' => ($body && preg_match('~<img\b|data-fancybox~i', $html)) || $file === 'cross.php',
        'Meting_Plugin' => (bool) preg_match('~<meting-js\b|\[Meting\b|class=["\'][^"\']*\baplayer\b~i', $html),
        'DoubanBoard_Plugin' => (bool) preg_match('~\bdouban(?:board-list|-single|-book-list|-movie-list)\b~i', $html),
        'UnderlineComment_Plugin' => $body && $file !== 'cross.php',
        'AnotherLike_Plugin' => in_array($file, ['post.php', 'page.php', 'about.php', 'bilibili.php'], true),
    ];
}

function cloverRenderHook($archive, $hook, $assets)
{
    $plugins = Typecho_Plugin::export();
    $key = 'Widget_Archive:' . $hook;
    $filtered = $plugins;
    foreach ($plugins['handles'][$key] ?? [] as $weight => $callback) {
        if (is_array($callback) && is_string($callback[0]) && ($assets[$callback[0]] ?? true) === false) {
            unset($filtered['handles'][$key][$weight]);
        }
    }
    Typecho_Plugin::init($filtered);
    try {
        $archive->$hook();
    } finally {
        Typecho_Plugin::init($plugins);
    }
}
