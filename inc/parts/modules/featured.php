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
$pmlk = get_post_type_archive_link('movies');
$totl = zeta_total_count('movies');
$mdmv = (zeta_is_true('featuredmodules', 'movies') == true) ? true : null;
$mdtv = (zeta_is_true('featuredmodules', 'tvshows') == true) ? true : null;
$mdss = (zeta_is_true('featuredmodules', 'seasons') == true) ? true : null;
$mdep = (zeta_is_true('featuredmodules', 'episodes') == true) ? true : null;
$sstl = zeta_get_option('poster_style_ss', 'vertical');
$pstl = zeta_get_option('poster_style', 'horizontal');
$lnk = ($mdss && $dflt == 'seasons' || !$mdtv && !$mdmv) ? get_post_type_archive_link('seasons') : (($mdtv && $dflt == 'tvshows' || !$mdmv && !$mdss) ? get_post_type_archive_link('tvshows') : $pmlk);



if(zeta_is_true('module_transient', 'featured') == true){
	if($mdmv){
		$movies = zeta_get_transient('zetaflix_transient_home_featured_movies');
		if(false === $movies){
			$movies = new WP_Query( array( 'post_type' => array('movies'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_movies', $movies, MINUTE_IN_SECONDS*60);
		}
	}
	if($mdtv){
		$tvshows = zeta_get_transient('zetaflix_transient_home_featured_tvshows');
		if(false === $tvshows){
			$tvshows = new WP_Query( array( 'post_type' => array('tvshows'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_tvshows', $tvshows, MINUTE_IN_SECONDS*60);
		}
	}
	if($mdss){
		$seasons = zeta_get_transient('zetaflix_transient_home_featured_seasons');
		if(false === $seasons){
			$seasons = new WP_Query( array( 'post_type' => array('seasons'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
			zeta_set_transient('zetaflix_transient_home_featured_seasons', $seasons, MINUTE_IN_SECONDS*60);
		}
	}
}else{
	if($mdmv){
		$movies = new WP_Query( array( 'post_type' => array('movies'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}
	if($mdtv){
		$tvshows = new WP_Query( array( 'post_type' => array('tvshows'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}
	if($mdss){
		$seasons = new WP_Query( array( 'post_type' => array('seasons'), 'meta_key' => 'zt_featured_post', 'meta_value' => '1', 'showposts' => $pitm, 'orderby' => $orde, 'order' => $ordr ) );
	}
}

if( $mdmv && $movies->have_posts() || $mdtv && $tvshows->have_posts() || $mdss && $seasons->have_posts() ):
?>

	<div class="home-module <?php echo $dspl;?> stream featured" data-module-id="featured-titles">	
		<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
			<div class="wrapper-box">
				<span><?php echo $titl; ?></span>
				<ul class="featured-menu">
					<?php if( $mdmv && $movies->have_posts() ) { ?><li><a <?php echo (($dflt == 'movies') ? 'class="active"' : '');?> data-tabid="movies"><?php _z('Movies');?></a></li><?php }?>
					<?php if( $mdtv && $tvshows->have_posts() ) { ?><li><a <?php echo (($dflt == 'tvshows' || !$mdmv) ? 'class="active"' : '');?> data-tabid="tvshows"><?php _z('TV Shows');?></a></li><?php }?>
					<?php if( $mdss && $seasons->have_posts() ) { ?><li><a <?php echo (($dflt == 'tvshows' || !$mdmv && !$mdtv) ? 'class="active"' : '');?> data-tabid="seasons"><?php _z('Seasons');?></a></li><?php }?>
				</ul>
				<a href="<?php echo $lnk; ?>" id="featured-archive"><?php _z('View All');?></a>
			</div>
		</div>
	<?php  if( $mdmv && $movies->have_posts() ) {?>
		<div class="<?php echo ($pstl == 'vertical') ? 'module-content' : 'hz-module-content';?> <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?> featured-tab <?php echo (($dflt == 'movies') ? 'show' : '');?>" data-tabid="movies">
			<?php while ( $movies->have_posts() ) { $movies->the_post();
			
			if($dspl == 'grid'){
				get_template_part('inc/parts/item_arch'); 
			}else{
				get_template_part('inc/parts/item'); 
			}
			
			} wp_reset_postdata(); ?>
			<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
		</div>
	<?php }?>
	<?php  if( $mdtv && $tvshows->have_posts() ) {?>
		<div class="<?php echo ($pstl == 'vertical') ? 'module-content' : 'module-content';?> <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?> featured-tab <?php echo (($dflt == 'tvshows' || !$mdmv) ? 'show' : '');?>" data-tabid="tvshows">
			<?php while ( $tvshows->have_posts() ) { $tvshows->the_post();
			
			if($dspl == 'grid'){
				get_template_part('inc/parts/item_arch'); 
			}else{
				get_template_part('inc/parts/item'); 
			}
			
			} wp_reset_postdata(); ?>
			<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
		</div>
	<?php }?>
	<?php  if( $mdss && $seasons->have_posts() ) {?>
		<div class=" <?php echo ($sstl == 'vertical') ? 'vt-module-content' : 'module-content';?> <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?> featured-tab <?php echo (($dflt == 'tvshows' || !$mdmv && !$mdtv) ? 'show' : '');?>" data-tabid="seasons">
			<?php while ( $seasons->have_posts() ) { $seasons->the_post();
			
			if($dspl == 'grid'){
				get_template_part('inc/parts/item_arch'); 
			}else{
				get_template_part('inc/parts/item'); 
			}
			
			} wp_reset_postdata(); ?>
			<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
		</div>
	<?php }?>

</div>
<?php endif; ?>






