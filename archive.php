<?php if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>

<?php $this->need('components/header.php'); ?>
<?php $db = Typecho_Db::get(); ?>

<div class="container col-10 col-lg-9" id="main" role="main">

    <div class="row">
        <div class="col-12 col-lg-8 list-sheet">
            <h1 class="archive-title"><?php $this->archiveTitle(['category'=>'%s', 'search'=>'搜索：%s', 'tag'=>'标签：%s', 'author'=>'%s 的文章'], '', ''); ?></h1>
            <?php if ($this->have()) : ?>
                <?php while ($this->next()) : ?>
                    <article class="post" itemscope itemtype="http://schema.org/BlogPosting">
                        <h2 class="post-title" itemprop="name headline">
                            <a itemprop="url" class="text-body" href="<?php $this->permalink() ?>"><?php $this->title() ?></a>
                        </h2>
                        <p class="post-meta">
                            <i class="fa fa-clock-o"></i> <?php $this->date('Y.m.d'); ?> |
                            <i class="fa fa-tags"></i> <?php $this->category(','); ?> |
                            <i class="fa fa-eye"></i> <?php echo ($db->fetchAll($db->select('views')->from('table.contents')->where('table.contents.cid = ?', $this->cid))[0]['views']);
                                                        _e(" 浏览") ?> |
                            <i class="fa fa-thumbs-o-up"></i> <?php AnotherLike_Plugin::theLike($this->cid, false); ?> <?php _e("赞") ?> |
                            <i class="fa fa-comments-o"></i> <?php $this->commentsNum(_t(' 0 条评论'), _t(' 1 条评论'), _t(' %d 条评论')); ?>
                            <!-- TODO: 输出点赞&浏览数-->
                        </p>
                        <div class="post-content" itemprop="articleBody">
                            <?php // Preserve the author's more break, links, formatting and plugin output.
                            echo preg_replace('/<img\b[^>]*>/i', '', $this->excerpt); ?>
                            <a class="read-on" href="<?php $this->permalink(); ?>">继续阅读 <span aria-hidden="true">→</span></a>
                        </div>
                    </article>

                <?php endwhile; ?>
            <?php else : ?>
                <article class="post">
                    <h2 class="post-title"><?php _e('没有找到内容'); ?></h2>
                    <a href="<?php $this->options->index('articles.html'); ?>">浏览归档 →</a>
                </article>
            <?php endif; ?>
            <?php $this->pageNav(_t('&laquo; 前一页'), _t('后一页 &raquo;')); ?>
        </div><!-- end #main -->
        <?php $this->need('components/sidebar.php'); ?>
    </div><!-- end #row -->
</div><!-- end #container -->

<?php $this->need('components/footer.php'); ?>
