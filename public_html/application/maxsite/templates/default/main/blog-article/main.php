<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MaxSite CMS
 * (c) https://max-3000.com/ 
 * Собственный шаблон для статей блога
 */

if ($fn = mso_fe('main/blocks/_start.php')) require $fn;
if ($fn = mso_fe('main/blocks/body-start.php')) require $fn;
if (function_exists('ushka')) echo ushka('menu');
?>

<div class="layout-center-wrap my-main-container">
	<div class="layout-wrap my-container-content-sidebar">

		<!-- Хлебные крошки для статей блога -->
		<nav aria-label="breadcrumb" class="breadcrumb-nav blog-breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">Главная</a></li>
				<li class="breadcrumb-item"><a href="/blog">Блог</a></li>
				<li class="breadcrumb-item active" aria-current="page">
					<?php 
					// Получаем заголовок статьи через глобальную переменную
					global $MSO;
					$page_title = 'Статья';
					if (isset($MSO->data['mso_pages'][0]['page_title'])) {
						$page_title = $MSO->data['mso_pages'][0]['page_title'];
					}
					echo htmlspecialchars($page_title);
					?>
				</li>
			</ol>
		</nav>

		<!-- Заголовок статьи -->
		<div class="blog-article-header">
			<h1 class="blog-article-title">
				<?php 
				// Получаем заголовок статьи через глобальную переменную
				global $MSO;
				if (isset($MSO->data['mso_pages'][0]['page_title'])) {
					echo htmlspecialchars($MSO->data['mso_pages'][0]['page_title']);
				}
				?>
			</h1>
			<div class="blog-article-meta">
				<div class="blog-meta-row">
					<span class="blog-meta-date">
						📅
						<?php 
						// Получаем дату публикации через глобальную переменную
						global $MSO;
						if (isset($MSO->data['mso_pages'][0]['page_date_publish'])) {
							echo date('d.m.Y', strtotime($MSO->data['mso_pages'][0]['page_date_publish']));
						}
						?>
					</span>
					<span class="blog-meta-category">
						📁
						<a href="/blog">Блог</a>
					</span>
				</div>
			</div>
		</div>

		<div class="content blog-article-content">
			<?php 
			// Получаем содержимое статьи напрямую
			global $MSO;
			if (isset($MSO->data['mso_pages'][0]['page_content'])) {
				echo $MSO->data['mso_pages'][0]['page_content'];
			} else {
				echo '<!-- Содержимое статьи не найдено -->';
			}
			?>
		</div>

		<!-- Навигация по статьям -->
		<div class="blog-article-navigation">
			<div class="row">
				<div class="col-md-6">
					<a href="/blog" class="btn btn-primary">
						<i class="fa fa-arrow-left"></i> Вернуться к блогу
					</a>
				</div>
				<div class="col-md-6 text-right">
					<a href="/kontakty" class="btn btn-success">
						Записаться на процедуры <i class="fa fa-arrow-right"></i>
					</a>
				</div>
			</div>
		</div>

	</div>
</div>

<!-- Дополнительные стили для статей блога -->
<style>
.layout-center-wrap.my-main-container {
	padding-left: 30px;
	padding-right: 30px;
}

.layout-wrap.my-container-content-sidebar {
	padding-left: 30px;
	padding-right: 30px;
}
.blog-breadcrumb {
	margin-bottom: 20px;
	padding: 10px 0;
	border-bottom: 1px solid #eee;
	margin-top: 40px;
}

.blog-article-header {
	margin-bottom: 30px;
	padding-bottom: 20px;
	border-bottom: 2px solid #f0f0f0;
}

.blog-article-title {
	font-size: 2.5rem;
	font-weight: 700;
	color: #333;
	margin-bottom: 15px;
	line-height: 1.2;
}

.blog-article-meta {
	color: #666;
	/* font-size: 0.9rem; */
}

.blog-meta-row {
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 20px;
}

.blog-meta-date,
.blog-meta-category {
	font-size: 1.3rem !important;
	display: flex;
	align-items: center;
}

.blog-meta-category a {
	margin-left: 3px !important;
}

.blog-meta-category a {
	color: #666;
	text-decoration: none;
	transition: color 0.3s ease;
}

.blog-meta-category a:hover {
	color: #007bff;
}

.blog-article-meta a {
	color: #007bff;
	text-decoration: none;
}

.blog-article-meta a:hover {
	text-decoration: underline;
}

.blog-article-content {
	/* font-size: 1.1rem; */
	line-height: 1.6;
	margin-bottom: 40px;
}

.blog-article-content h2 {
	font-size: 1.8rem;
	font-weight: 600;
	color: #333;
	margin-top: 30px;
	margin-bottom: 15px;
}

.blog-article-content h3 {
	font-size: 1.4rem;
	font-weight: 600;
	color: #444;
	margin-top: 25px;
	margin-bottom: 12px;
}

.blog-article-content p {
	margin-bottom: 15px;
}

.blog-article-content ul, .blog-article-content ol {
	margin-bottom: 15px;
	padding-left: 25px;
}

.blog-article-content li {
	margin-bottom: 8px;
}

.blog-article-content a {
	color: #007bff;
	text-decoration: none;
}

.blog-article-content a:hover {
	text-decoration: underline;
}

.blog-article-navigation {
	margin-top: 40px;
	margin-bottom: 40px;
	padding-top: 30px;
	border-top: 1px solid #eee;
}

.blog-article-navigation .btn {
	padding: 12px 24px;
	/* font-size: 1rem; */
	border-radius: 5px;
	text-decoration: none;
	display: inline-block;
	transition: all 0.3s ease;
}

.blog-article-navigation .btn-primary {
	background-color: #007bff;
	color: white;
	border: 1px solid #007bff;
}

.blog-article-navigation .btn-primary:hover {
	background-color: #0056b3;
	border-color: #0056b3;
	color: white;
}

.blog-article-navigation .btn-success {
	background-color: #28a745;
	color: white;
	border: 1px solid #28a745;
}

.blog-article-navigation .btn-success:hover {
	background-color: #1e7e34;
	border-color: #1e7e34;
	color: white;
}

@media (max-width: 768px) {
	.layout-center-wrap.my-main-container {
		padding-left: 15px;
		padding-right: 15px;
	}
	
	.layout-wrap.my-container-content-sidebar {
		padding-left: 15px;
		padding-right: 15px;
	}
	
	.blog-article-title {
		font-size: 2rem;
	}
	
	.blog-article-navigation .col-md-6 {
		margin-bottom: 15px;
	}
	
	.blog-article-navigation .text-right {
		text-align: left !important;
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