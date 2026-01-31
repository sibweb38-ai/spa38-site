<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
/**
 * MaxSite CMS
 * (c) https://max-3000.com/ 
 * Шаблон для главной страницы блога (no-sidebar)
 */

// Устанавливаем мета-теги для страницы блога
mso_head_meta('title', 'Блог СПА салона Место под Солнцем в Иркутске');
mso_head_meta('description', 'Блог СПА салона Место под Солнцем в Иркутске. Советы по релаксации, спа-процедурам, массажу и уходу за телом. Достигните гармонии и красоты.');

if ($fn = mso_fe('main/blocks/_start.php')) require $fn;
if ($fn = mso_fe('main/blocks/body-start.php')) require $fn;
if (function_exists('ushka')) echo ushka('menu');
?>

<div class="layout-center-wrap my-main-container">
	<div class="layout-wrap my-container-content-sidebar">
		<?php if ($fn = mso_fe('main/blocks/main-start.php')) require $fn; ?>

		<!-- Заголовок блога -->
		<div class="blog-header">
			<h1>Блог СПА</h1>
			<p>Полезные статьи о здоровье, красоте и релаксе</p>
      </div>
          
		<div class="content">
			<div class="blog-articles-grid">
				<?php 
				// Используем систему юнитов MaxSite CMS для вывода статей блога
				$blog_units = '
[unit]
file = last-pages.php
limit = 10
cat_id = 2
exclude_page_id = 
thumb = true
thumb_width = 400
thumb_height = 200
thumb_class = blog-article-image
thumb_link = true
content = true
content_chars = 150
content_cut = ...
line1 = <div class="blog-article-card"><div class="blog-article-image">[thumb]</div><div class="blog-article-content">
line2 = <h3><a href="[page_url]">[title]</a></h3><div class="blog-article-meta"><div class="blog-meta-row"><span class="blog-meta-date">📅 [date]</span><span class="blog-meta-category">📁 <a href="/blog">Блог</a></span></div></div>
line3 = <div class="blog-article-excerpt">[content]</div><div class="blog-article-read-more"><a href="[page_url]" class="btn btn-primary">Читать далее</a></div></div></div>
line4 =
line5 =
[/unit]
				';
				
				// Выводим юниты с помощью функции mso_units_out
				mso_units_out($blog_units);
				?>
			</div>
        </div>

		<?php if ($fn = mso_fe('main/blocks/main-end.php')) require $fn; ?>
    </div>
  </div>

<!-- Стили для главной страницы блога -->
<style>
.blog-header {
	text-align: center;
	margin-top: 60px;
	margin-bottom: 40px;
	padding-bottom: 20px;
	border-bottom: 2px solid #f0f0f0;
}

.blog-header h1 {
	font-size: 2.5rem;
	font-weight: 700;
	color: #333;
	margin-bottom: 10px;
}

.blog-header p {
	/* font-size: 1.1rem; */
	color: #666;
	margin: 0;
}

.layout-center-wrap.my-main-container {
	padding-left: 30px;
	padding-right: 30px;
}

.layout-wrap.my-container-content-sidebar {
	padding-left: 30px;
	padding-right: 30px;
}

.blog-articles-grid {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	gap: 30px;
	margin-top: 30px;
	margin-bottom: 40px;
}

/* Переопределяем стили юнитов MaxSite CMS */
.blog-articles-grid .layout-center {
	display: contents !important;
}

.blog-articles-grid .flex {
	display: contents !important;
}

.blog-articles-grid .w32 {
	width: auto !important;
}

.blog-articles-grid .w48-tablet {
	width: auto !important;
}

.blog-articles-grid .pad5-rl {
	padding: 0 !important;
}

.blog-articles-grid .pad20 {
	padding: 0 !important;
}

.blog-articles-grid .mar15-tb {
	margin: 0 !important;
}

.blog-articles-grid .bor1px {
	border: none !important;
}

.blog-articles-grid .bor-solid {
	border: none !important;
}

.blog-articles-grid .bor-gray400 {
	border: none !important;
}

.blog-articles-grid .rounded {
	border-radius: 0 !important;
}


.blog-article-card {
	background: #fff;
	border-radius: 10px;
	box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
	overflow: hidden;
	transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.blog-article-card:hover {
	box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
}

.blog-article-image {
	width: 100%;
	height: 200px;
	overflow: hidden;
}

.blog-article-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.3s ease;
}

/* Исправляем отображение изображений в юнитах */
.blog-articles-grid .blog-article-image img {
	width: 100% !important;
	height: 200px !important;
	object-fit: cover !important;
}

/* Если изображение не загружается, показываем заглушку */
.blog-article-image:empty::before {
	content: '';
	display: block;
	width: 100%;
	height: 200px;
	background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
	background-image: url('/assets/images/spa-home0.jpg');
	background-size: cover;
	background-position: center;
}

.blog-article-card:hover .blog-article-image img {
	transform: scale(1.05);
}

.blog-article-content {
	padding: 20px;
}

/* Исправляем отображение контента в юнитах */
.blog-articles-grid .blog-article-content {
	padding: 20px !important;
}

.blog-articles-grid .mso-page-content {
	display: none !important;
}

/* Переопределяем размеры текста в юнитах */
.blog-articles-grid .t90 {
	font-size: 1.2rem !important;
}

.blog-articles-grid .italic {
	font-style: normal !important;
	font-size: 1.2rem !important;
}

.blog-articles-grid .im-calendar {
	font-size: 1.2rem !important;
}

.blog-articles-grid time {
	font-size: 1.2rem !important;
}

/* Агрессивное переопределение всех мелких размеров */
.blog-articles-grid * {
	font-size: inherit !important;
}

.blog-articles-grid h4 {
	font-size: 2.2rem !important;
	font-weight: 700 !important;
}

.blog-articles-grid p {
	font-size: 1.4rem !important;
	line-height: 1.7 !important;
}

.blog-article-content h3 {
	font-size: 2.2rem !important;
	font-weight: 700 !important;
	color: #333 !important;
	margin-bottom: 20px !important;
	line-height: 1.2 !important;
}

.blog-article-content h3 a {
	color: #333 !important;
	text-decoration: none !important;
	transition: color 0.3s ease !important;
	font-size: 2.2rem !important;
	font-weight: 700 !important;
}

.blog-article-content h3 a:hover {
	color: #007bff !important;
}

.blog-article-meta {
	color: #666 !important;
	font-size: 1.3rem !important;
	margin-bottom: 20px !important;
}

.blog-meta-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	flex-wrap: wrap;
	gap: 10px;
}

.blog-meta-date,
.blog-meta-category {
	font-size: 1.3rem !important;
	display: flex;
	align-items: center;
}

.blog-meta-date p,
.blog-meta-date time {
	margin: 0 !important;
	padding: 0 !important;
	font-size: inherit !important;
	line-height: inherit !important;
	display: inline !important;
	margin-left: 3px !important;
}

.blog-meta-category a {
	margin-left: 3px !important;
}

.blog-meta-category a {
	color: #666 !important;
	text-decoration: none !important;
	transition: color 0.3s ease !important;
}

.blog-meta-category a:hover {
	color: #007bff !important;
}

.blog-meta-category a {
	color: #666 !important;
	text-decoration: none !important;
	transition: color 0.3s ease !important;
}

.blog-meta-category a:hover {
	color: #007bff !important;
}

.blog-article-excerpt {
	font-size: 1.4rem !important;
	line-height: 1.7 !important;
	color: #555 !important;
	margin-bottom: 25px !important;
	display: -webkit-box;
	-webkit-line-clamp: 3;
	-webkit-box-orient: vertical;
	overflow: hidden;
	text-overflow: ellipsis;
}

.blog-article-read-more {
	margin-top: 15px;
}

.blog-article-read-more .btn {
	padding: 15px 30px !important;
	font-size: 1.5rem !important;
	border-radius: 5px !important;
	text-decoration: none !important;
	display: inline-block !important;
	transition: all 0.3s ease !important;
	font-weight: 600 !important;
}

.blog-article-read-more .btn-primary {
	background-color: #007bff;
	color: white;
	border: 1px solid #007bff;
}

.blog-article-read-more .btn-primary:hover {
	background-color: #0056b3;
	border-color: #0056b3;
	color: white;
}

@media (max-width: 768px) {
	.blog-header h1 {
		font-size: 2rem;
	}
	
	.layout-center-wrap.my-main-container {
		padding-left: 15px;
		padding-right: 15px;
	}
	
	.layout-wrap.my-container-content-sidebar {
		padding-left: 15px;
		padding-right: 15px;
	}
	
	.blog-articles-grid {
		grid-template-columns: 1fr;
		gap: 20px;
	}
	
	.blog-article-content h3 {
		font-size: 1.2rem;
	}
	
	.blog-article-image {
		height: 180px;
	}
}

@media (max-width: 420px) {
	.layout-center-wrap > .layout-wrap {
		padding-right: 0px !important;
		padding-left: 0px !important;
	}
}
</style>

<?php 
  if (function_exists('ushka')) echo ushka('footer');
if ($fn = mso_fe('main/blocks/body-end.php')) require $fn;
  ?>

<?php 
  if (function_exists('ushka')) echo ushka('pop');
?>

</body></html><?php if ($fn = mso_fe('main/blocks/_end.php')) require $fn; ?>