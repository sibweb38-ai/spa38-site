<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

# type_foreach на случай, если при включеном плагине friendly_urls не выводится описание рубрики на страницах рубрик

// описание рубрики
if ($category_desc = mso_get_cat_key('category_desc', mso_segment(1)))
	echo '<div class="category_desc">' . $category_desc . '</div>';
			
if (function_exists('ushka')) echo ushka('category_' . mso_get_cat_key('category_slug'));

?>
