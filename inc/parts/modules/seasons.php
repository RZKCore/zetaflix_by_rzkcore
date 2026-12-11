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
$orde = zeta_get_option('seasonsmodorderby','date');
$ordr = zeta_get_option('seasonsmodorder','DESC');
$dspl = zeta_get_option('seasonsmdisplay','slider');
$dspl = apply_filters('module_poster_display_ss', $dspl);
$styl = zeta_get_option('poster_style_ss', 'vertical');
$pitm = ($dspl == 'grid') ? zeta_get_option('seasonsgitems','18') : zeta_get_option('seasonsitems','18');
$titl = zeta_get_option('seasonstitle',__z('Seasons'));
$pmlk = get_post_type_archive_link('seasons');
$totl = zeta_total_count('seasons');
$style	= zeta_get_option('poster_style','horizontal');

// Compose Query
if(zeta_is_set('module_transients', 'seasons') == true){
	$query = zeta_get_transient('zetaflix_transient_home_seasons');
	if(false === $query){
		$query = new WP_Query(array( 'post_type' => array('seasons'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
		zeta_set_transient('zetaflix_transient_home_seasons', $query, MINUTE_IN_SECONDS*5);
	}
}else{
	$query = new WP_Query(array( 'post_type' => array('seasons'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
}
?>

<div class="home-module <?php echo $dspl;?> stream seasons" data-module-id="featured-seasons">
	<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
		<div class="wrapper-box">
			<span><?php echo $titl; ?></span>
			<a href="<?php echo $pmlk; ?>"><?php _z('View All');?></a>
		</div>
	</div>
	<?php if ($query->have_posts()) {?>
		<div class="<?php echo ($styl != 'vertical') ? 'hz-module-content' : 'vt-module-content';?> <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?>">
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
