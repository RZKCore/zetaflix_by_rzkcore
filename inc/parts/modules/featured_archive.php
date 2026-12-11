<?php
/*
* -------------------------------------------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @aopyright: (c) 2023 Zetathemes. All rights reserved
* -------------------------------------------------------------------------------------
*
* @since 1.1.3
*
*/

// Compose data MODULE
$dflt = zeta_get_option('featuredmdefault', 'movies');
$orde = zeta_get_option('featuredmodorderby','date');
$ordr = zeta_get_option('featuredmodorder','DESC');
$dspl = zeta_get_option('featuredmdisplay','slider');
$dspl = apply_filters('module_poster_display_mv', $dspl);
$pitm = ($dspl == 'grid') ? zeta_get_option('featuredgitems','18') : zeta_get_option('featureditems','18');
$titl = zeta_get_option('featuredtitle', __z('Featured'));
$pmlk = get_query_var('post_type');
$totl = zeta_total_count('movies');
$mdmv = (zeta_is_true('featuredmodules', 'movies') == true) ? true : null;
$mdtv = (zeta_is_true('featuredmodules', 'tvshows') == true) ? true : null;	
$mdss = (zeta_is_true('featuredmodules', 'seasons') == true) ? true : null;
$mdep = (zeta_is_true('featuredmodules', 'episodes') == true) ? true : null;
$vars = array('featico' => zeta_get_option('featuredico'));

if(zeta_is_true('module_transient', 'featured') == true){
	if($pmlk == 'tvshows'){
		$ftquery = zeta_get_transient('zetaflix_transient_home_featured_tvshows');
		if(false === $ftquery){
			$ftquery = new WP_Query( array( 'post_type' => array('tvshows'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_tvshows', $ftquery, MINUTE_IN_SECONDS*60);
		}
	}elseif($pmlk == 'seasons'){
		$ftquery = zeta_get_transient('zetaflix_transient_home_featured_seasons');
		if(false === $ftquery){
			$ftquery = new WP_Query( array( 'post_type' => array('seasons'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_seasons', $ftquery, MINUTE_IN_SECONDS*60);
		}
	}else{
		$ftquery = zeta_get_transient('zetaflix_transient_home_featured_movies');
		if(false === $ftquery){
			$ftquery = new WP_Query( array( 'post_type' => array('movies'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_movies', $ftquery, MINUTE_IN_SECONDS*60);
		}
	}
}else{
	if($pmlk == 'tvshows'){
		$ftquery = new WP_Query( array( 'post_type' => array('tvshows'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}elseif($pmlk == 'seasons'){
		$ftquery = new WP_Query( array( 'post_type' => array('seasons'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}else{
		$ftquery = new WP_Query( array( 'post_type' => array('movies'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}
}

$featured = ($mdmv && isset($ftquery) && $ftquery->have_posts() || $mdtv && isset($ftquery) && $ftquery->have_posts() || $mdss && isset($ftquery) && $ftquery->have_posts()) ? true : false;

if( $featured === true):
?>

	<div class="home-module <?php echo $dspl;?> stream featured" data-module-id="featured-titles">	
		<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
			<div class="wrapper-box">
				<ul class="featured-menu">
					<li><a class="active" data-tabid="movies"><?php echo $titl; ?></a></li>
				</ul>
			</div>
		</div>
	<?php  if( $featured === true) {?>
		<div class="module-content <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?> featured-tab <?php echo (($dflt == 'movies') ? 'show' : '');?>" data-tabid="movies">
			<?php while ( $ftquery->have_posts() ) { $ftquery->the_post();
			
			if($dspl == 'grid'){
				get_template_part('inc/parts/item_arch', '', array('type' => 'featured')); 
			}else{
				get_template_part('inc/parts/item', '', array('type' => 'featured')); 
			}
			
			} wp_reset_postdata(); ?>
			<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
		</div>
	<?php }?>

</div>
<?php endif; ?>






