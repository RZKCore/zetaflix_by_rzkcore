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
$dspl = zeta_get_option('tvshowsmdisplay','slider');
$dspl = apply_filters('module_poster_display_tv', $dspl);
$orde = zeta_get_option('tvmodorderby','date');
$ordr = zeta_get_option('tvmodorder','DESC');
$pitm = ($dspl == 'grid') ? zeta_get_option('tvshowsgitems','18') : zeta_get_option('tvshowsitems','14');
$titl = zeta_get_option('tvtitle',__z('TV Shows'));
$pmlk = get_post_type_archive_link('tvshows');
$totl = zeta_total_count('tvshows');

// Compose Query
if(zeta_is_set('module_transients', 'tvshows') == true){
	$query = zeta_get_transient('zetaflix_transient_home_tvshows');
	if(false === $query){
		$query = new WP_Query(array( 'post_type' => array('tvshows'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
		zeta_set_transient('zetaflix_transient_home_tvshows', $query, MINUTE_IN_SECONDS*5);
	}
}else{
	$query = new WP_Query(array( 'post_type' => array('tvshows'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
}
?>

<div class="home-module <?php echo $dspl;?> stream tvshows" data-module-id="featured-tvshows">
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

