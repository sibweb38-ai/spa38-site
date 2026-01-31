<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 *  * MaxSite CMS
 * (c) https://max-3000.com/
 * вывод миниатюр Еще записи по теме
 */

echo '<div class="hide-print mso-page-other-pages clearfix">';
echo '<h2 class="mso-page-other-pages-title mar30-t mar20-b">' . mso_get_option('page_other_pages', 'templates', tf('Еще записи по теме')) . '</h2>';

echo '<div class="flex flex-wrap mso-page-other-pages-grid">';

$w = 400; // увеличенная ширина для лучшего качества фона
$h = 250; // увеличенная высота для лучшего качества фона

foreach ($bl_pages as $pm) {
	$url = mso_page_meta('image_for_page', $pm['page_meta'], '', '', '', false);

	if ($img = thumb_generate($url, $w, $h, mso_holder($w, $h, false, '#CCCCCC'))) {
		$url = $img;
	}

	$href_page = getinfo('siteurl') . 'page/' . $pm['page_slug'];
	$page_title = htmlspecialchars($pm['page_title']);

	// Структура с изображением как фоном и названием поверх
	echo '<div class="mso-page-other-pages-item w31 w49-tablet w100-phone mar30-b">';
	echo '<a href="' . $href_page . '" class="mso-page-other-pages-link" title="' . $page_title . '" style="background-image: url(' . htmlspecialchars($url) . ');">';
	echo '<div class="mso-page-other-pages-overlay"></div>'; // затемнение
	echo '<div class="mso-page-other-pages-content">';
	echo '<span class="mso-page-other-pages-title-text">' . $page_title . '</span>';
	echo '</div>'; // .mso-page-other-pages-content
	echo '</a>'; // .mso-page-other-pages-link
	echo '</div>'; // .mso-page-other-pages-item
}

echo '</div></div>';

# end of file
