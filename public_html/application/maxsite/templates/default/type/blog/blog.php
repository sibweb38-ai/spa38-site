<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MaxSite CMS
 * (c) https://max-3000.com/
 * Тип страницы: blog (главная страница блога)
 */

// Устанавливаем мета-теги для страницы блога
mso_head_meta('title', 'Блог СПА салона Место под Солнцем в Иркутске');
mso_head_meta('description', 'Блог СПА салона Место под Солнцем в Иркутске. Советы по релаксации, спа-процедурам, массажу и уходу за телом. Достигните гармонии и красоты.');

// Используем специальный шаблон для главной страницы блога
if ($fn = mso_fe('main/blog/main.php')) {
	require $fn;
	return;
}

// Если специальный шаблон не найден, используем стандартный
if ($fn = mso_page_foreach('page-main-start')) {
	require $fn;
	return;
} else {
	if ($fn = mso_find_ts_file('main/main-start.php')) require $fn;
}

if (!mso_get_val('page_content_only', false)) echo '<div class="mso-type-page">';

if ($fn = mso_page_foreach('page-do')) require $fn;

// Выводим список статей блога
$par = [
	'cut' => true,
	'cat_order' => 'category_id_parent',
	'cat_order_asc' => 'asc',
	'type' => 'blog', // только статьи блога
	'limit' => 10, // количество статей на странице
	'pagination' => true
];

$pages = mso_get_pages($par, $pagination);

if ($pages) {
	echo '<div class="blog-list">';
	
	foreach ($pages as $page) {
		echo '<article class="blog-item">';
		echo '<h2><a href="' . getinfo('siteurl') . $page['page_slug'] . '">' . $page['page_title'] . '</a></h2>';
		
		if ($page['page_content']) {
			// Обрезаем контент до 200 символов
			$content = strip_tags($page['page_content']);
			$content = mb_substr($content, 0, 200);
			if (mb_strlen($page['page_content']) > 200) {
				$content .= '...';
			}
			echo '<p>' . $content . '</p>';
		}
		
		echo '<div class="blog-meta">';
		echo '<span class="blog-date">' . date('d.m.Y', strtotime($page['page_date_publish'])) . '</span>';
		echo '<a href="' . getinfo('siteurl') . $page['page_slug'] . '" class="blog-read-more">Читать далее</a>';
		echo '</div>';
		echo '</article>';
	}
	
	echo '</div>';
	
	// Пагинация
	if ($pagination) {
		echo '<div class="blog-pagination">';
		echo $pagination;
		echo '</div>';
	}
} else {
	echo '<p>Статьи блога не найдены.</p>';
}

if ($fn = mso_page_foreach('page-posle')) require $fn;
if (!mso_get_val('page_content_only', false)) echo '</div><!-- /div.mso-type-page -->';
if ($fn = mso_find_ts_file('main/main-end.php')) require $fn;

# end of file
