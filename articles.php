<?php

/**
 * 归档
 *
 * @package custom
 */
?>
<?php if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>

<?php $this->need('components/header.php'); ?>

<div class="container col-10 col-lg-9" id="main" role="main">

    <div class="row">
        <div class="col-12 col-lg-8 list-sheet">
            <h1 class="archive-title">文章归档</h1>
            <?php
            $this->widget('Widget_Contents_Post_Recent', 'pageSize=10000')->to($archives);
            $year = 0;
            $output = '<section class="timeline" id="archives">';
            while ($archives->next()) :
                $year_tmp = date('Y', $archives->created);
                if ($year != $year_tmp) {
                    $year = $year_tmp;
                    $output .= '<time class="timeline-item timeline-item--year">' . $year . ' 年</time>';
                }
                $output .= '<article class="timeline-item"><a class="timeline-item__link" href="' . $archives->permalink . '">'
                    . '<time class="timeline-item__time" datetime="' . date('Y-m-d', $archives->created) . '">' . date('m-d', $archives->created) . '</time>'
                    . '<h2 class="timeline-item__title">' . $archives->title . '</h2></a></article>';
            endwhile;
            $output .= '</section>';
            echo $output;
            ?>
        </div><!-- end #main -->
        <?php $this->need('components/sidebar.php'); ?>
    </div><!-- end #row -->
</div><!-- end #container -->
<?php $this->need('components/footer.php'); ?>
