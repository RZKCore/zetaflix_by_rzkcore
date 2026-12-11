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

// All Postmeta
$classlinks = new ZetaLinks;
$postmeta = zeta_postmeta_tvshows($post->ID);
$adsingle = zeta_compose_ad('_zetaflix_adsingle', '_zetaflix_adsingle');
$adsingle2 = zeta_compose_ad('_zetaflix_adsingle2', '_zetaflix_adsingle');
$adsingle3 = zeta_compose_ad('_zetaflix_adsingle3', '_zetaflix_adsingle');

// Movies Meta data 
$release = zeta_isset($postmeta,'release_date');    
$trailer = zeta_isset($postmeta,'youtube_id');
$player  = zeta_isset($postmeta,'players');
$player  = maybe_unserialize($player);
$images  = zeta_isset($postmeta,'imagenes');
$ssnum   = zeta_isset($postmeta, 'number_of_seasons');
$epnum   = zeta_isset($postmeta, 'number_of_episodes');
$views   = zeta_isset($postmeta,'zt_views_count');
$tviews  = ($views) ? sprintf( __z('%s Views'), $views) : __z('0 Views');
$pviews  = (zeta_get_option('view_count_mode', 'regular') == 'regular') ? ZetaFlixViews::Meta($post->ID).' '.__z('views') : ZetaFlixViews::Meta($post->ID);

$backdrop = omegadb_get_poster('', $post->ID, '', 'zt_backdrop', 'original');
$poster = omegadb_get_poster('', $post->ID);

$keywords = get_the_term_list($post->ID, 'ztkeywords');
$quality = get_the_term_list( $post->ID, 'ztquality');

$pratings = zeta_get_option('post_rating');
$pageplay = zeta_get_option('pagewatchplay');
$pageplay = get_permalink($pageplay);

$watch = get_query_var('watch');
$watch_location = zeta_get_option('watch_location', 'same');

//  Image
$dynamicbg  = omegadb_get_rand_image($images);
// Options
$player_ads = zeta_compose_ad('_zetaflix_adplayer', '_zetaflix_adplayer');
$player_wht = zeta_get_option('playsize','bigger');
// Sidebar
$sidebar = zeta_get_option('sidebar_position_single','right');

$season = get_query_var('season');
?>
<?php zeta_breadcrumb( $post->ID, 'tvshows', __z('TV Shows')); ?>
<?php if($adsingle2) echo '<div class="content-ads module-single-ads">'.$adsingle2.'</div>'; ?> 
<?php ZetaPlayer::notice($post->ID);?>
<?php  ZetaPlayer::viewer($post->ID, 'tv', $player, $trailer, $player_wht, $tviews, $player_ads, $dynamicbg); ?>
<?php get_template_part('inc/parts/single/listas/seasons_episodes'); ?>

<div class="content-body">
<main>
  <div class="content-info" itemprop="itemReviewed" itemscope itemtype="http://schema.org/TVSeries">   
  <?php if($release){?><meta itemprop="dateCreated" content="<?php echo date('F j, Y', strtotime($release)); ?>"> <?php }?>
    <div class="content-col left">
      <div class="content-poster">
        <img itemprop="image" class="poster-img" src="<?php echo $poster;?>" title="<?php the_title(); ?>">
      </div>
<?php echo ($trailer) ? '<div class="content-trailer">'.zeta_trailer_button($trailer).'</div>' : null;?>
      <div class="clearfix"></div>
    </div>
    <div class="content-col right">
      <div class="info-details">
        <div class="details-title">
          <h3><?php the_title(); ?></h3>
        </div>
        <div class="details-rating v2">
        <?php echo ($pratings == true ) ? do_shortcode('[starstruck_shortcode]') : null; ?>
        </div>

        <div class="details-data">
          <?php echo ($quality) ? '<span class="data-quality">'.strip_tags($quality).'</span>' : null;?>
          <?php if($d = zeta_isset($post->ID,'imdbRating')) { ?>
            <span class="data-imdb v2">
                <?php echo __z('TMDb:').' '.$d;?>
                <b id="repimdb"></b>
        	    <?php if(current_user_can('administrator')) { ?><a data-id="<?php echo $post->ID; ?>" data-imdb="<?php echo zeta_isset($post->ID, 'ids'); ?>" id="update_imdb_rating"><i class="fa-solid fa-arrows-rotate"></i></a><?php } ?>
            </span>
          <?php }?>
          <?php 
		  if($d = zeta_isset($post->ID,'episode_run_time')) echo "<span itemprop='duration' class='data-runtime'>{$d} ".__z('min')."</span>";?>
	  <?php echo "<span class='data-views' ".(zeta_get_option('view_count_mode', 'regular') == 'ajax' ? "style='display:none'" : "").">".$pviews."</span>"; ?> 
        </div>
        <div class="details-genre">
            <?php echo get_the_term_list($post->ID, 'genres', '', ', ', ''); ?>
        </div>
        <div class="details-desc">
    			<p><?php the_content();?></p>
    		</div>

		<div class="details-info">
          <div class="info-col">
			<?php echo zeta_istax($post->ID, 'ztcreator', __z('Creator'));?>
             <?php echo zeta_istax($post->ID, 'ztcast', __z('Stars'));?>
			  <?php echo zeta_istax($post->ID, 'ztnetworks', __z('Networks'));?>
        <?php echo ($ssnum) ? '<p><strong>'.__z('Seasons').':</strong><a>'.$ssnum.'</a></p>' : null;?>
          </div>
          <div class="info-col">
            <?php echo zeta_istax($post->ID, 'ztcountry', __z('Country'));?>
            <?php echo zeta_istax($post->ID, 'ztyear', __z('Year'));?>
            <?php echo zeta_istax($post->ID, 'ztstudio', __z('Studios'));?>
            <?php echo ($epnum) ? '<p><strong>'.__z('Episodes').':</strong><a>'.$epnum.'</a></p>' : null;?>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>

  </div>

<?php echo ($keywords) ? '<div class="content-keywords">'.$keywords.'</div>' : null; ?>
<?php echo (!$images || (ZETA_THEME_SOCIAL_SHARE != true OR zeta_is_true('permits', 'socl') != true)) ? "<div  class='content-sep px'></div>" : null;?>

  <?php zeta_social_share($post->ID); ?>
  
  <?php omegadb_get_gallery_images($images, $post->post_type); ?>

  <?php if(ZETA_THEME_DOWNLOAD_MOD) get_template_part('inc/parts/single/links'); ?>

  <?php if(ZETA_THEME_RELATED) get_template_part('inc/parts/single/relacionados'); ?>

  <!-- Movie comments -->
  <?php get_template_part('inc/parts/comments'); ?>

  
  
  <div class="clearfix"></div>
</main>


<?php get_template_part('inc/parts/sidebar', null, array('ptyp' => 'tvshows')); ?>

<div class="clearfix"></div>
<?php if($adsingle3) echo '<div class="content-ads module-single-ads">'.$adsingle3.'</div>'; ?> 
</div>
