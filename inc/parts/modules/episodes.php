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
$orde = zeta_get_option('episodesmodorderby','date');
$ordr = zeta_get_option('episodesmodorder','DESC');
$titl = zeta_get_option('episodestitle',__z('Episodes'));
$dspl = zeta_get_option('episodesmdisplay','slider');
$dspl = apply_filters('module_poster_display_ep', $dspl);
$pitm = ($dspl == 'grid') ? zeta_get_option('episodesgitems','14') : zeta_get_option('episodesitems','18');
$auto = zeta_is_true('episodesmodcontrol','autopl');
$slid = zeta_is_true('episodesmodcontrol','slider');
$pmlk = get_post_type_archive_link('episodes');
$totl = zeta_total_count('episodes');
//$class = ($poster == 'vertical') ? 'module-content' : 'hz-module-content';
$styl = zeta_get_option('poster_style_ep', 'horizontal');
$style	= zeta_get_option('poster_style','horizontal');

// Compose Query
if(zeta_is_set('module_transients', 'episodes') == true){
	$query = zeta_get_transient('zetaflix_transient_home_episodes');
	if(false === $query){
		$query = new WP_Query(array( 'post_type' => array('episodes'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
		zeta_set_transient('zetaflix_transient_home_episodes', $query, MINUTE_IN_SECONDS*5);
	}
}else{
	$query = new WP_Query(array( 'post_type' => array('episodes'), 'posts_per_page' => $pitm, 'orderby' => $orde, 'order' => $ordr ));
}
?>

<div class="home-module <?php echo $dspl;?> stream episodes" data-module-id="featured-episodes">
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
					get_template_part('inc/parts/item_epis'); 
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
