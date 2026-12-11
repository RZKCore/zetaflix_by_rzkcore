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

// Compose Module Data
$mvte = zeta_get_option('topimdbminvt','100');
$rangt = zeta_get_option('topimdbrangt','12');
$items = zeta_get_option('topimdbitems','10');
$layou = zeta_get_option('topimdblayout','movtv');
$tpage = zeta_compose_pagelink('pagetopimdb');

// Compose Data
$date = date('Y-m-d', strtotime("-$rangt months"));

$query_movies = array(
    'post_type' => 'movies',
    'showposts' => 10,
    'meta_key'  => 'imdbRating',
    'orderby'   => 'meta_value_num',
    'order'     => 'DESC',
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key' => 'release_date',
            'value' => $date,
            'compare' => '>='
        ),
        array(
            'key' => 'imdbVotes',
            'value' => $mvte,
            'type' => 'numeric',
            'compare' => '>='
        )
    )
);
$query_tvshows = array(
    'post_type'  => 'tvshows',
    'showposts'  => 10,
    'meta_key' 	 => 'imdbRating',
    'orderby'    => 'meta_value_num',
    'order'      => 'DESC',
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key' => 'last_air_date',
            'value' => $date,
            'compare' => '>='
        ),
        array(
            'key' => 'imdbVotes',
            'value' => $mvte,
            'type' => 'numeric',
            'compare' => '>='
        )
    )
);


if(zeta_is_set('module_transients', 'topimdb', true) == true){
    // Transient data
    $home_topmovies = zeta_get_transient('zetaflix_transient_home_top_movies');
    $home_toptvshow = zeta_get_transient('zetaflix_transient_home_top_tvshow');

    // Query for Movies
    if(false === $home_topmovies){
        $home_topmovies = new WP_Query($query_movies);
        $home_topmovies = wp_list_pluck($home_topmovies->posts,'ID');
        zeta_set_transient('zetaflix_transient_home_top_movies',$home_topmovies, 1 * HOUR_IN_SECONDS);
    }

    // Query for TV Shows
    if(false === $home_toptvshow){
        $home_toptvshow = new WP_Query($query_tvshows);
        $home_toptvshow = wp_list_pluck($home_toptvshow->posts,'ID');
        zeta_set_transient('zetaflix_transient_home_top_tvshow',$home_toptvshow, 1 * HOUR_IN_SECONDS);
    }
}else{
    $home_topmovies = new WP_Query($query_movies);
    $home_topmovies = wp_list_pluck($home_topmovies->posts,'ID');
    $home_toptvshow = new WP_Query($query_tvshows);
    $home_toptvshow = wp_list_pluck($home_toptvshow->posts,'ID');
}

echo "<div class='home-module top-imdb'>";

// Compose Templates
switch($layou){

	case 'movtv':
		echo "<div class='top-imdb-list tleft'>";
		echo "<h3>".__z('TOP Movies')." <a class='view_all' href='{$tpage}'>".__z('View all')."</a></h3>";
        if($home_topmovies){
            $num = 1;
            foreach($home_topmovies as $key => $post_id) {
                zeta_topimdb_item($num, $post_id);
                $num++;
            }
        }
		echo "</div><div class='top-imdb-list tright'>";
		echo "<h3>".__z('TOP TVShows')." <a class='view_all' href='{$tpage}'>".__z('View all')."</a></h3>";
        if($home_toptvshow){
            $num = 1;
            foreach($home_toptvshow as $key => $post_id) {
                zeta_topimdb_item($num, $post_id);
                $num++;
            }
        }
		echo "</div>";
	break;

	case 'movie':
		echo "<div class='top-imdb-list single'>";
		echo "<h3>".__z('TOP Movies')." <a class='view_all' href='{$tpage}'>".__z('View all')."</a></h3>";
        if($home_topmovies){
            $num = 1;
            foreach($home_topmovies as $key => $post_id) {
                zeta_topimdb_item($num, $post_id);
                $num++;
            }
        }
		echo "</div>";
	break;

	case 'tvsho':
		echo "<div class='top-imdb-list single'>";
		echo "<h3>".__z('TOP TVShows')." <a class='view_all' href='{$tpage}'>".__z('View all')."</a></h3>";
        if($home_toptvshow){
            $num = 1;
            foreach($home_toptvshow as $key => $post_id) {
                zeta_topimdb_item($num, $post_id);
                $num++;
            }
        }
		echo "</div>";
	break;
}


echo "</div >";
// End Module TOP IMDb
