	<?php 

	get_header();
	$search = zeta_get_option('homepage_search');
	$modules = zeta_get_option('homepage');
	$default = array(
		'trending' 		=> false,
		'main-slider'   => false,
		'featured' 		=> false,
		'movies'        => false,
		'ads'           => false,
		'ads-2'         => false,
		'ads-3'         => false,
		'tvshows'       => false,
		'seasons'       => false,
		'episodes'      => false,
		'top-imdb'      => false,
		'blog'          => false
	);
	$modules = (isset($modules['enabled'])) ? $modules['enabled'] : $default;
	echo ($search) ? '<style></style><main class="homesearch">' : '<main>';
	if($search){
		get_template_part('inc/parts/modules/home_search');
	}else{
		$trending = zeta_query_trending_posts();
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
	}
	echo '<div class="clearfix"></div>';
	echo '</main>';
	if(!$search) get_template_part('inc/parts/sidebar', null, array('homep' => true));

	get_footer();

