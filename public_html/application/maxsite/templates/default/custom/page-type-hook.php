<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MaxSite CMS
 * (c) https://max-3000.com/
 * Хук для определения типа страницы как blog-post для статей блога
 */

// Хук для определения типа страницы после friendly_urls
function custom_page_type_hook($args = array())
{
	global $MSO;
	
	// Проверяем, если это страница и она находится в категории "Блог"
	if (isset($MSO->data['friendly_urls']['page'])) {
		$page = $MSO->data['friendly_urls']['page'];
		
		// Проверяем, если страница имеет категорию "Блог" (category_slug = 'blog')
		if (isset($page['page_categories'])) {
			$categories = explode(',', $page['page_categories']);
			
			foreach ($categories as $cat_id) {
				// Получаем информацию о категории
				$CI =& get_instance();
				$CI->db->select('category_slug');
				$CI->db->where('category_id', $cat_id);
				$query = $CI->db->get('category');
				
				if ($query->num_rows() > 0) {
					$category = $query->row_array();
					
					if ($category['category_slug'] == 'blog') {
						$MSO->data['type'] = 'blog-post';
						break;
					}
				}
			}
		}
	}
	
	return $args;
}

// Регистрируем хук на более ранней стадии
if (function_exists('mso_hook_add')) {
	mso_hook_add('content_init', 'custom_page_type_hook');
}