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

$orde = zeta_get_option('trendingmodorderby','date');
$ordr = zeta_get_option('trendingmodorder','DESC');
$dspl = zeta_get_option('trendingmdisplay','slider');
$fltr = zeta_get_option('trendingfilterby', 'views');
$mvte = zeta_get_option('trendingminvt', '1');
$rngt = zeta_get_option('trendingrangt', '12');
$dspl = apply_filters('module_poster_display_trending', $dspl);
$pitm = zeta_get_option('trendingitems','20');
$titl = zeta_get_option('trendingtitle',__z('Top 20'));
$pmlk = get_post_type_archive_link('movies');
$totl = zeta_total_count('movies');
$ptyp = (zeta_get_option('trendingcontents', 'all') == 'all') ? array('movies', 'tvshows') : ( (zeta_get_option('trendingcontents', 'all') == 'tvshows') ? array('tvshows') : array('movies') ) ;


?>


<div class="home-module stream movies trending" data-module-id="featured-trending">
	<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
		<div class="wrapper-box">
			<span><?php echo $titl; ?></span>
		</div>
	</div>
	<?php if (isset($trending) && $trending->have_posts()) {?>
	<div class="hz-module-content owl-carousel owl-trending-init">
		<?php 
			$top = 1;
			$module = 'trending';	
			while ($trending->have_posts()) {
				$trending->the_post();		
				include get_template_directory() . '/inc/parts/item.php';
				$top++;
			}
			wp_reset_postdata();
		?>
		<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
	</div>
	<?php }?>
</div>
