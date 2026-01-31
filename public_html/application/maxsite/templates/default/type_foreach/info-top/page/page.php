<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MaxSite CMS
 * (c) https://max-3000.com/
 */

$p->format('edit', '<i class="fas fa-edit t-white hover-t-gray200" title="Edit page"></i>', '<div class="b-right mar10-t blog-post-edit">', '</div>');
$p->format('title', '<h1 class="blog-post-title-overlay">', '</h1>', false);
$p->format('cat', ', ', '<span class="blog-post-meta-icon"><i class="fas fa-folder-open"></i> ', '</span>');
$p->format('date', 'j F Y г.', '<span class="blog-post-meta-icon"><i class="far fa-calendar-alt"></i> <time datetime="[page_date_publish_iso]">', '</time></span>');

// Выводим изображение автоматически, если оно загружено (как в списке блога)
// Используем его как фон с затемнением, поверх которого заголовок и мета-информация
// Используем большое разрешение для качественного фона на Retina экранах
$_width = 2560; // большое разрешение для качественного фона (Retina/4K)
$_height = 800; // увеличенная высота для лучшего качества

$image_for_page = $p->meta_val('image_for_page');

if ($image_for_page) {
    // Генерируем большое изображение для фона с высоким качеством
    $thumb = thumb_generate($image_for_page, $_width, $_height, false, 'resize_full_crop_center');
    
    // Если не удалось сгенерировать большое, используем оригинал
    if (!$thumb) {
        $thumb = $image_for_page;
    }
    
    if ($thumb) {
        // Контейнер с фоновым изображением
        echo '<div class="blog-post-hero-wrapper" style="background-image: url(' . htmlspecialchars($thumb) . ');">';
        echo '<div class="blog-post-hero-overlay"></div>'; // затемнение
        echo '<div class="blog-post-hero-content">';
        
        // Редактирование (если доступно)
        $p->line('[edit]');
        
        // Заголовок H1
        $p->html('<div class="blog-post-hero-title-wrapper">');
        $p->line('[title]');
        $p->html('</div>');
        
        // Мета-информация (категория и дата)
        $p->html('<div class="blog-post-hero-meta">');
        $p->line('[cat][date]');
        $p->html('</div>');
        
        echo '</div>'; // .blog-post-hero-content
        echo '</div>'; // .blog-post-hero-wrapper
    } else {
        // Если изображение не загружено, выводим обычный заголовок
        $p->html('<header class="mar50-t mar20-b blog-post-header">');
        $p->line('[edit][title]');
        $p->div_start('t-gray600 t110 mso-clearfix blog-post-meta');
        $p->line('[cat][date]');
        $p->div_end('');
        $p->html('</header>');
    }
} else {
    // Если изображение не загружено, выводим обычный заголовок
    $p->format('edit', '<i class="fas fa-edit t-gray600 hover-t-black" title="Edit page"></i>', '<div class="b-right mar10-t">', '</div>');
    $p->format('title', '<h1 class="t-gray800 mar50-t t220">', '</h1>', false);
    $p->format('cat', ', ', '<span class="far fa-bookmark t110" title="' . tf('Рубрика записи') . '" style="font-size: 1.2rem;">', '</span>');
    $p->format('date', 'j F Y г.', '<time class="mar10-l b-right t110" datetime="[page_date_publish_iso]" style="font-size: 1.1rem;">', '</time>');
    
    $p->html('<header class="mar50-t mar20-b blog-post-header">');
    $p->line('[edit][title]');
    $p->div_start('t-gray600 t110 mso-clearfix blog-post-meta');
    $p->line('[cat][date]');
    $p->div_end('');
    $p->html('</header>');
}

mso_set_val('show_thumb_type_page', false); // отключить вывод миниатюры в тексте записи

# end of file
