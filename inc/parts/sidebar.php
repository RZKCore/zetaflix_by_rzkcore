 <?php 
$sidebar = zeta_get_option('sidebar_display');
$blog = zeta_get_option('pageblog');
$scroll = zeta_get_option('sidebar_scroll', 'fixed');
$class = ($scroll == 'scroll') ? 'class="scrolling"' : null;
$home = (isset($args['homep'])) ? $args['homep'] : null;
$single = (is_singular() && isset($args['ptyp'])) ? $args['ptyp'] : null;
$archive = get_queried_object();
$archive = (isset($archive)) ? get_queried_object()->name : null;
$archive = (isset($archive)) ? $archive : null;

$topratings = zeta_get_option('pageratings');
$topimdb = zeta_get_option('pagetopimdb');
$popular = zeta_get_option('pagetrending');

$home = (isset($args['homep'])) ? $args['homep'] : null;

$sidebar = apply_filters('site_sidebar', $sidebar);
if($sidebar == true && !is_404()){  
	
	if($home){
		if(zeta_is_true('sidebar_location','home') === true && is_active_sidebar( 'sidebar-home' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-home');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
		}
	}elseif(is_page('blog') || isset($args['blog_arch'])){
		 if(zeta_is_true('sidebar_location','blog_archive') === true && is_active_sidebar( 'sidebar-blog-archive' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-blog-archive');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
		 }
	}elseif($single == 'blog'){
		if(zeta_is_true('sidebar_location','post') === true && is_active_sidebar( 'sidebar-blog-single' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-blog-single');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
		}
	}elseif( is_page( $topratings ) || is_page( $topimdb ) || is_page( $popular) ) {

			//zt_widgets_default('archive');
		if(zeta_is_true('sidebar_location','archive') === true && is_active_sidebar( 'sidebar-archive' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-archive'); 
			echo '<div class="clearfix"></div>';
			echo '</aside>';
        }
	}elseif($archive === 'movies' && zeta_is_true('sidebar_location','archive') === true || $single == 'movies' && zeta_is_true('sidebar_location','movies') === true){		
		if(is_active_sidebar( 'sidebar-movies' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-movies'); 
			echo '<div class="clearfix"></div>';
			echo '</aside>';       
       }        
	}elseif($archive === 'tvshows' && zeta_is_true('sidebar_location','archive') === true || $single == 'tvshows' && zeta_is_true('sidebar_location','tvshows') === true){		
		if(zeta_is_true('sidebar_location','tvshows') === true && is_active_sidebar( 'sidebar-tvshows' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-tvshows');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
        }
	}elseif($archive === 'seasons' && zeta_is_true('sidebar_location','archive') === true || $single  == 'seasons' && zeta_is_true('sidebar_location','seasons') === true){		
		if(zeta_is_true('sidebar_location','seasons') === true && is_active_sidebar( 'sidebar-seasons' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-seasons');	
			echo '<div class="clearfix"></div>';
			echo '</aside>';
		}
	}elseif($archive === 'episodes' && zeta_is_true('sidebar_location','archive') === true || $single == 'episodes' && zeta_is_true('sidebar_location','episodes') === true){		
		if(zeta_is_true('sidebar_location','episodes') === true && is_active_sidebar( 'sidebar-episodes' )){
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-episodes');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
		}
	}elseif(empty($archive) && empty($single)){		
			echo '<aside '.$class.'>';	
			dynamic_sidebar('sidebar-home');
			echo '<div class="clearfix"></div>';
			echo '</aside>';
	}	


}


?>
