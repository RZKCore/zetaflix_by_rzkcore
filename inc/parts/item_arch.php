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


$posttype = $post->post_type;
$postslug = $post->post_name;

switch($posttype) {

    case 'movies':
        $postmeta = zeta_postmeta_movies($post->ID);
		$posterStyle = zeta_get_option('poster_style','horizontal');
		$posterStyle = apply_filters('module_poster_style', $posterStyle);
		$posterSource =  zeta_get_option('poster_source','meta');
		$posterSource = apply_filters('module_poster_source', $posterSource);
		
        break;
    case 'tvshows':
        $postmeta = zeta_postmeta_tvshows($post->ID);
		$posterStyle = zeta_get_option('poster_style','horizontal');
		$posterStyle = apply_filters('module_poster_style', $posterStyle);
		$posterSource =  zeta_get_option('poster_source','meta');
		$posterSource = apply_filters('module_poster_source', $posterSource);
        break;
    case 'seasons':
        $postmeta = zeta_postmeta_seasons($post->ID);
		$posterStyle = zeta_get_option('poster_style_ss','vertical');
		$posterStyle = apply_filters('module_poster_style_ss', $posterStyle);
		$posterSource =  zeta_get_option('poster_source_ss','thumb');
		$posterSource = apply_filters('module_poster_source_ss', $posterSource);
		
        break;
    case 'episodes':
        $postmeta = zeta_postmeta_episodes($post->ID);
		$posterStyle = zeta_get_option('poster_style_ep','horizontal');
		$posterStyle = apply_filters('module_poster_style_ep', $posterStyle);
		$posterSource =  zeta_get_option('poster_source_ep','meta');
		$posterSource = apply_filters('module_poster_source_ep', $posterSource);		
        break;
}

$tvmssepnum = zeta_get_option('tvmssepnum');
$tvepsnum  = ($tvmssepnum && $posttype == 'tvshows') ? true : false;
$tvssnum   = ($tvmssepnum && $num = get_post_meta($post->ID, 'number_of_seasons', true)) ? 'S'.$num : '';
$tvepnum   = ($tvmssepnum && $num = get_post_meta($post->ID, 'number_of_episodes', true)) ? 'EP'.$num : '';
$data_qual = zeta_is_true('poster_data','quality');
$quality   = ($data_qual) ? get_the_term_list( $post->ID, 'ztquality') : null;
$quality   = ($quality) ? zeta_format_tags($quality, '<span class="item-quality">', '</span>') : null;
$quality   = ($data_qual) ? apply_filters('poster_data_quality', $quality) : null;
$data_titl = zeta_is_true('poster_data','title');
$urating = zeta_isset(isset($postmeta), '_starstruck_avg');
$imdbrat = zeta_isset(isset($postmeta), 'imdbRating');
$release = zeta_isset(isset($postmeta), 'release_date');
$airdate = zeta_isset(isset($postmeta), 'first_air_date');
$viewsco = zeta_isset(isset($postmeta), 'zt_views_count');
$runtime = zeta_isset(isset($postmeta), 'runtime');
$maxwidth = zeta_get_option('max_width','1200');
$playicon = zeta_get_option('play_icon','play1');
$featicon = (!empty(zeta_get_option('featuredico'))) ? (isset($args) && isset($args['type']) && $args['type'] == 'featured') ? true : false : false;
$postrpos = zeta_get_option('poster_data_position', 'tleft');
$imdbrat = ($imdbrat) ? $imdbrat : '0';
$poster_meta = ($posterSource == 'meta') ? 'zt_backdrop' : 'zt_poster';
$poster = omegadb_get_poster($posttype, $post->ID, '', $poster_meta);
// End PHP
?>
<div id="item-<?php echo $post->ID;?>" class="display-item">
	<div class="item-box">
	      <a href="<?php the_permalink();?>" data-url="<?php echo $postslug;?>" data-ptype="<?php echo $posttype;?>" title="<?php the_title(); ?>"></a>
	   <div class="item-desc-hover <?php echo $playicon;?>">
		  <?php zt_useritem_btn($post->ID, $posttype, $post->post_name);?>
	   </div>

	   
	   <img data-original="<?php echo $poster; ?>" class="thumb mli-thumb" alt="<?php the_title(); ?>" src="<?php echo $poster; ?>">
	   
	      <div class="item-desc">
	<?php if($data_titl){?>
	  <div class="item-desc-title">
		<h3><?php the_title();?></h3>
	  </div>
	<?php }?>
	
	<?php if($data_qual || $tvepsnum || $featicon == true){?>
      <div class="item-desc-hl">
		<?php if($featicon == true && isset($args) && isset($args['type']) && $args['type'] == 'featured'){?>
		<div class="desc-feat <?php echo ($postrpos == 'tright') ? 'left' : 'right';?>">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16"><path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path></svg>
		</div>
		<?php }?>
         <div class="desc-hl-<?php echo ($postrpos == 'tright') ? 'right' : 'left';?>">
			<?php echo $quality; ?>
			<?php echo (!empty($tvepsnum) && !empty($tvssnum) && !empty($tvepnum)) ? '<span class="item-quality">'.$tvssnum.(!empty($tvssnum) ? ' ': '').$tvepnum.'</span>' : null; ?>
         </div>
      </div>
	<?php }?>
   </div>
   </div>
</div>