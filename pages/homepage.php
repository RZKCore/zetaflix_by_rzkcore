<?php 

/* ----------------------------------------------------
* Template Name: ZT - homepage
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
*
* @since 1.0.0
*
*/
get_header();
$modules = zeta_get_option('homepage');
$default = array(
	'genreslist'	=> false,
	'trending' 		=> false,
	'main-slider'   => false,
	'genreswidget'	=> false,
	'featured' 		=> false,
	'movies'        => false,
	'ads'           => false,
	'ads-2'         => false,
	'ads-3'         => false,
	'tvshows'       => false,
	'seasons'       => false,
	'episodes'      => false,
	'top-imdb'      => false,
);
$modules = (isset($modules['enabled'])) ? $modules['enabled'] : $default;
echo '<main>';
echo '<div class="module-wrapper">';
if(!empty($modules)){
	// Get template
	foreach($modules as $template => $template_name) {
		if($template == 'trending' || $template == 'genreslist'){				
			if($template == 'trending') $trending = zeta_query_trending_posts();
			if($template == 'genreslist') $genreslist = zeta_query_genres_list();
			include_once get_parent_theme_file_path('/inc/parts/modules/'.$template.'.php');
		}else{
			get_template_part('inc/parts/modules/'.$template);
		}
	}
}

echo '</div>';
echo '<div class="clearfix"></div>';
echo '</main>';

get_template_part('inc/parts/sidebar', null, array('homep' => true));


get_footer();


?>
