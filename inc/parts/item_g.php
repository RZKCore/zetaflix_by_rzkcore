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
$posterDisplay  = zeta_get_option('genreslmdisplay', 'slider');
$posterStyle	= zeta_get_option('poster_style','horizontal');
$posterStyle	= apply_filters('module_poster_style', $posterStyle);
$genre_name		= esc_html( $genre->name );
$genre_imag		= get_term_meta($genre->term_id, 'bgimage', true);
$genre_imag		= ($genre_imag) ? esc_attr($genre_imag): ZETA_URI.'/assets/img/no/zt_taxdrop.png';
$genre_url		= home_url().'/'.get_option('zt_genre_slug', 'genre').'/'.$genre->slug.'/';
$playicon		= zeta_get_option('play_icon','play1');
?>
<div id="item-<?php echo $post->ID;?>" class="<?php echo ($posterDisplay == 'grid') ? 'display-item' : 'module-item';?>">
<div class="item-loader"></div>
<div class="<?php echo ($posterDisplay == 'grid') ? 'item-box' : null;?> item-data">

	<a href="<?php echo $genre_url;?>" class="<?php echo $playicon;?>" title="<?php echo $genre_name; ?>"></a>

		<img class="thumb mli-thumb vertical" alt="<?php echo $genre_name; ?>" src="<?php echo $genre_imag;?>" style="display: inline-block;">
	

   <div class="item-desc">

	  <div class="item-desc-title <?php echo (isset($class)) ? $class : '';?>">
		<h3><?php echo $genre_name;?></h3>
	  </div>
   </div>


</div>
</div>



















