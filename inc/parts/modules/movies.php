<?php
/*
* -------------------------------------------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @aopyright: (c) 2023 Zetathemes. All rights reserved
* -------------------------------------------------------------------------------------
*
* @since 1.0.0
*
*/

// Compose data MODULE

$orde = zeta_get_option('moviesmodorderby','date');
$ordr = zeta_get_option('moviesmodorder','DESC');
$dspl = zeta_get_option('moviesmdisplay','slider');
$dspl = apply_filters('module_poster_display_mv', $dspl);
$pitm = ($dspl == 'grid') ? zeta_get_option('moviesgitems','18') : zeta_get_option('moviesitems','18');
$titl = zeta_get_option('moviestitle',__z('Movies'));
$pmlk = get_post_type_archive_link('movies');
$totl = zeta_total_count('movies');

// Compose Query

if(zeta_is_set('module_transients', 'movies') == true){
	$query = zeta_get_transient('zetaflix_transient_home_movies');
	if(false === $query){
		$query = new WP_Query(array( 'post_type' => array('movies'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
		zeta_set_transient('zetaflix_transient_home_movies', $query, MINUTE_IN_SECONDS*5);
	}
}else{
	$query = new WP_Query(array( 'post_type' => array('movies'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
}
?>

<div class="home-module <?php echo $dspl;?> stream movies" data-module-id="featured-movies">
	<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
		<div class="wrapper-box">
			<span><?php echo $titl; ?></span>
			<a href="<?php echo $pmlk; ?>"><?php _z('View All');?></a>
		</div>
	</div>
	<?php if ($query->have_posts()) {?>
	<div class="module-content <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?>">
		<?php 
			while ($query->have_posts()) {
				$query->the_post();
				
				if ($dspl == 'grid') {
					get_template_part('inc/parts/item_arch'); 
				} else {
					get_template_part('inc/parts/item'); 
				}
			}
			wp_reset_postdata();
		?>
		<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
	</div>
	<?php }?>
</div>
