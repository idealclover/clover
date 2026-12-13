<?php

/**
 * 关于
 *
 * @package custom
 */
?>
<?php if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>
<?php $this->need('components/header.php'); ?>

<style>
    .loading {
        width: 150px;
        height: 15px;
        margin: 0 auto;
        margin-top: 50px;
        margin-bottom: 50px;
    }

    .loading span {
        display: inline-block;
        width: 15px;
        height: 100%;
        margin-right: 5px;
        border-radius: 50%;
        background: #7e898b;
        -webkit-animation: load 1.04s ease infinite;
    }

    .loading span:last-child {
        margin-right: 0px;
    }

    @-webkit-keyframes load {
        0% {
            opacity: 1;
            -webkit-transform: scale(1.3);
        }

        100% {
            opacity: 0.2;
            -webkit-transform: scale(.3);
        }
    }

    .loading span:nth-child(1) {
        -webkit-animation-delay: 0.13s;
    }

    .loading span:nth-child(2) {
        -webkit-animation-delay: 0.26s;
    }

    .loading span:nth-child(3) {
        -webkit-animation-delay: 0.39s;
    }

    .loading span:nth-child(4) {
        -webkit-animation-delay: 0.52s;
    }

    .loading span:nth-child(5) {
        -webkit-animation-delay: 0.65s;
    }
</style>

<div class="container col-10 col-lg-9" id="main" role="main">
    <div class="row">
        <div class="col-12 col-lg-8">
            <article class="post single-post" itemscope itemtype="http://schema.org/BlogPosting">
                <section>
                    <div class="row">
                        <div class="col">
                            <h1 class="page-title" itemprop="name headline">
                                <a itemprop="url" class="text-body" href="<?php $this->permalink() ?>"><?php $this->title() ?></a>
                            </h1>
                            <?php if ($this->authorId == $this->user->uid) : ?>
                                <a class="edit-link" href="<?php $this->options->adminUrl(); ?>write-page.php?cid=<?php echo $this->cid; ?>" target="_blank"><?php _e("编辑") ?></a>
                            <?php endif; ?>
                        </div>

                        <div class="col float-right">
                            <?php if ($this->options->siteUrl == "https://idealclover.top/") : ?>
                                <div class="dropdown float-right">
                                    <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        切换语言
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item disabled" href="<?php $this->permalink(); ?>">中文</a>
                                        <a class="dropdown-item" href="<?php echo str_replace($this->options->siteUrl, "https://en.idealclover.top/", $this->permalink); ?>">English</a>
                                    </div>
                                </div>
                            <?php elseif ($this->options->siteUrl == "https://en.idealclover.top/") : ?>
                                <div class="dropdown float-right">
                                    <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Language
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item disabled" href="<?php $this->permalink(); ?>">English</a>
                                        <a class="dropdown-item" href="<?php echo str_replace($this->options->siteUrl, "https://idealclover.top/", $this->permalink); ?>">简体中文</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
                <hr />
                <div class="post-content" itemprop="articleBody">
                    <?php echo cloverArticleImages($this->content); ?>
                </div>
            </article>
            <?php AnotherLike_Plugin::theLike($this->cid); ?>
            <?php $this->need('components/comments.php'); ?>
        </div>
        <?php $this->need('components/sidebar.php'); ?>
    </div>
</div><!-- end #main-->
<?php $this->need('components/footer.php'); ?>
<script>
    async function loadFriendLinks() {
        const response = await fetch('https://idealclover.cn/linkList.json', { cache: 'no-cache' });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const data = await response.json();
        document.querySelectorAll('.linklist').forEach(list => {
            const { classify, status } = list.dataset;
            const groups = classify ? [data[classify]] : Object.values(data);
            const items = groups.flatMap(group => status ? group[status] : Object.values(group).flat());
            for (let i = items.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [items[i], items[j]] = [items[j], items[i]];
            }
            list.replaceChildren();
            for (const item of items) {
                if (!item || item.title === 'idealclover') continue;
                const link = document.createElement('a');
                link.href = item.htmlUrl;
                if (!['http:', 'https:'].includes(link.protocol)) continue;
                link.className = 'text-dark';
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.title = item.description || '';
                const card = document.createElement('span');
                card.className = 'linkcard';
                const avatar = new Image(36, 36);
                avatar.className = 'linkimg';
                avatar.alt = '';
                avatar.loading = 'lazy';
                avatar.referrerPolicy = 'no-referrer';
                const fallback = '<?php $this->options->themeUrl('assets/imgs/default.jpg'); ?>';
                avatar.addEventListener('error', () => { avatar.src = fallback; }, { once: true });
                avatar.src = item.avatarUrl || fallback;
                card.append(avatar, item.title);
                link.append(card);
                list.append(link);
            }
        });
    }

    loadFriendLinks().catch(() => {
        document.querySelectorAll('.linklist').forEach(list => {
            list.textContent = '友链加载失败，请刷新重试。';
        });
    });
</script>
