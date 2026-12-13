<?php
/**
 * 愿未来能让人有所期待。
 *
 * @package clover
 * @author idealclover
 * @version 0.0.1
 * @link https://idealclover.top
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('components/header.php');
$entrances = ['blog' => '技术', 'testing' => '测评', 'thinking' => '随想', 'life' => '生活'];
?>
<main id="main" class="portal" data-enter>
    <section class="identity">
        <a class="portrait" href="<?php $this->options->index('about.html'); ?>" aria-label="关于翠翠">
            <img src="<?php $this->options->themeUrl('assets/imgs/portrait.png'); ?>" alt="" width="180" height="180">
            <svg viewBox="0 0 220 220" aria-hidden="true">
                <circle class="orbit" cx="110" cy="110" r="106" stroke="currentColor" stroke-dasharray="3 6" stroke-width="1.5" fill="none"/>
                <defs><path id="spark" d="M0-12Q1-1 10 0Q1 1 0 12Q-1 1-10 0Q-1-1 0-12"/></defs>
                <use href="#spark" x="23" y="47"/><use href="#spark" x="187" y="37" fill="#edb948"/>
                <g transform="translate(181 184) rotate(24)" fill="#39a975" stroke="white" stroke-width="5" paint-order="stroke" stroke-linejoin="round">
                    <?php foreach ([0,90,180,270] as $angle): ?><use href="#petal" transform="rotate(<?php echo $angle; ?>)"/><?php endforeach; ?>
                </g>
            </svg>
        </a>
        <div>
            <h1><button type="button" class="scramble" id="title" aria-label="idealclover，重播随机文字">idealclover</button></h1>
            <button type="button" class="scramble" id="head" aria-label="严肃活泼，热忱真诚，重播随机文字">严肃活泼，热忱真诚</button>
            <a class="about-link" href="<?php $this->options->index('about.html'); ?>">关于我 <span aria-hidden="true">→</span></a>
        </div>
    </section>
    <nav class="doors" aria-label="文章分类">
        <?php foreach ($entrances as $slug => $label): ?>
            <a class="door <?php echo $slug; ?>" href="<?php $this->options->index('category/' . $slug . '/'); ?>">
                <?php echo $label; ?><span class="arrow" aria-hidden="true"></span>
                <?php require __DIR__ . '/components/landscape.php'; ?>
            </a>
        <?php endforeach; ?>
    </nav>
</main>
<?php $this->need('components/footer.php'); ?>
