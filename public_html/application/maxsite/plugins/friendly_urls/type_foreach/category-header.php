<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

# type_foreach на случай, если при включеном плагине friendly_urls не выводится заголовок на страницах рубрик

echo '<h1 class="category">'
	. htmlspecialchars(mso_get_cat_key('category_name', mso_segment(1))) 
	. '</h1>';

?> 
