<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
*
* @since 1.0.0
*
*/
get_header();




$adarchive 		= zeta_compose_ad('_zetaflix_adarchive', '_zetaflix_adarchive');
$adarchive2 	= zeta_compose_ad('_zetaflix_adarchive2', '_zetaflix_adarchive');
$sidebar 		= zeta_get_option('sidebar_position_archives','right');
$featarch		= zeta_get_option('featuredmarch');
$feat = ($featarch == true && zeta_is_true('featuredmodules', 'movies') == true) ? true : false;
echo '<main>';
//HEADING
echo '<div class="display-page-heading">';
echo '<h3>'.__z('Movies').'</h3>';
if(!have_posts()){
	echo '<p class="no-result">'.__z('No Content Available').'</p>';
}
echo '</div>';
if(have_posts()){
//BODY
	echo '<div class="display-page result">';
	if($adarchive) echo '<div class="content-ads module-archive-ads">'.$adarchive.'</div>';
	echo '<div class="page-body">';
	if($feat === true){
		echo '<div class="module-wrapper">';
		get_template_part('inc/parts/modules/featured_archive');
		echo '</div>';
		echo '<div class="archive-heading"><h3>'.__z('Recently Added').'</h3></div>';
	}
	if($feat === true) echo '<div class="module-wrapper">';
		while(have_posts()){
			the_post();
			get_template_part('inc/parts/item_arch');
		}	
	if($feat === true) echo '</div>';
	echo '<div class="clearfix"></div>';
	echo '</div>';
	if($adarchive2) echo '<div class="content-ads module-archive-ads">'.$adarchive2.'</div>';
	echo '<div class="page-nav">';
	zeta_pagination();
	echo '</div>';
	echo '</div>';
}

echo '</main>';

get_template_part('inc/parts/sidebar', null, array('archv' => 'movies'));

get_footer();
