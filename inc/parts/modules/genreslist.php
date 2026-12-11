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


$dspl = zeta_get_option('genreslmdisplay','slider');
$dspl = apply_filters('module_poster_display_genreslist', $dspl);
$titl = zeta_get_option('genresltitle');
$pmlk = zeta_get_option('genreslarch_show');
$arch = home_url().'/'.get_option('zt_genre_slug', 'genre').'/';

?>

<div class="home-module <?php echo $dspl;?> stream genreslist" data-module-id="featured-genreslist">
	<?php if($titl || $pmlk){?>
	<div class="module-title <?php echo (!$titl) ? 'no-title' : null ;?>">
		<div class="wrapper-box">
			<span><?php echo ($titl) ? $titl : '&nbsp;'; ?></span>
			<?php if($pmlk){?><a href="<?php echo $arch; ?>"><?php _z('View All');?></a><?php }?>
		</div>
	</div>
	<?php }?>
	<?php if (! empty( $genreslist ) && ! is_wp_error( $genreslist ) ) {?>
	<div class="hz-module-content <?php echo ($dspl == 'slider') ? 'owl-carousel' : null;?>">
		<?php 
			$top = 1;
			$module = 'trending';	
			
			foreach ( $genreslist as $genre ) {
				include get_template_directory() . '/inc/parts/item_g.php';
				$top++;
			}
		?>
		<?php echo ($dspl != 'slider') ? '<div class="clearfix"></div>' : null;?>
	</div>
	<?php }?>
</div>
