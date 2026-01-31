<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MaxSite CMS
 * (c) https://max-3000.com/ 
 */

if ($fn = mso_fe('main/blocks/_start.php')) require $fn;
if ($fn = mso_fe('main/blocks/body-start.php')) require $fn;
// if ($fn = mso_fe('main/blocks/header.php')) require $fn;
// if ($fn = mso_fe('main/blocks/header-out.php')) require $fn;
if (function_exists('ushka')) echo ushka('menu');
?>



<div class="layout-center-wrap my-main-container">
	<div class="layout-wrap my-container-content-sidebar">
		<?php if ($fn = mso_fe('main/blocks/main-start.php')) require $fn; ?>

		<div class="content">
			<?php if ($fn = mso_fe('main/blocks/content.php')) require $fn; ?>
		</div>

		<?php if ($fn = mso_fe('main/blocks/main-end.php')) require $fn; ?>
	</div>
</div>
<?php
if (function_exists('ushka')) echo ushka('footer');
if ($fn = mso_fe('main/blocks/body-end.php')) require $fn;

?>

<?php 
  if (function_exists('ushka')) echo ushka('pop');
?>

</body></html><?php if ($fn = mso_fe('main/blocks/_end.php')) require $fn; ?>