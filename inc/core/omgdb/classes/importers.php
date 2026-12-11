<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
* @since 3.4
*/


class OmegadbImporters extends OmegadbHelpers{
    /**
     * @since 1.0.0
     * @version 1.0
     */
    protected $tmdbkey = '';
    protected $omgdbkey = '';
    protected $apilang = '';
    protected $repeatd = '';

    /**
     * @since 1.0.0
     * @version 1.0
     */
    var $type = '';
    var $data = '';

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function __construct($type = '', $data = array()){
        // Vars
        $this->type = $type;
        $this->data = $data;
        // Application
        $this->App();
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function App(){
        // Properties
        $this->apilang = $this->get_option('language','en-US');
        $this->tmdbkey = $this->get_option('themoviedb','');
        $this->omgdbkey = $this->get_option('omegadb');
        $this->repeatd = $this->get_option('repeated');
        // Define Response
        $hide_response = isset($this->data['hr']) ? true : false;
        // Verify
        switch($this->type){
            case 'movie':
            case 'movies':
                $api_response = $this->Movies($this->data['id'], $this->data['ed']);
                break;
            case 'tvshows':
            case 'tvshow':
            case 'tv':
                $api_response = $this->TVShows($this->data['id'], $this->data['ed']);
                break;
            case 'seasons':
                $api_response = $this->Seasons($this->data['id'], $this->data['se'], $this->data['nm'], $this->data['ed']);
                break;
            case 'episodes':
                $api_response = $this->Episodes($this->data['id'], $this->data['se'], $this->data['ep'], $this->data['nm'], $this->data['ed']);
                break;
            default:
                $api_response = array('response' => false,'message' => __('Unknown action', 'zetaflix'));
                break;
        }
        // Send Json
        if(!$hide_response){
            wp_send_json($api_response);
        }
    }


    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function Movies($tmdb = '', $edit = ''){
        $tmdb_backdrop_path = '';
        // Verify String
        if(!empty($tmdb)){
            // Start timer
            $mtime = microtime(TRUE);
            // Composer ID from TMDb or IMDb
            $tmdb = $this->Compose_Title_ID($tmdb);
            // Fix ID Verificator
            $coid = 0;
            $skey = str_replace('tt', '', $tmdb, $coid);
            $skey = ($coid == 1) ? 'ids' : 'idtmdb';
            // Set TMDb ID
            if(isset($tmdb)){
                // Verify nonexistence
                $existing_id = $this->VeryTMDb($skey,$tmdb,'movies');
                if(!$existing_id || $this->repeatd == true){
                    if($existing_id && empty($edit)){
                        $edit = $existing_id;
                    }
                    // Api Parameters TMDb
                    $tmdb_args = array(
                        'append_to_response'     => 'images,trailers,credits',
                        'include_image_language' => $this->apilang.',null',
                        'language'               => $this->apilang,
                        'api_key'                => $this->tmdbkey
                    );
                    // Remote Data TMDb
                    $json_tmdb = $this->RemoteJson($tmdb_args, OMEGADB_TMDBAPI.'/movie/'.$tmdb);
                    // Main data required
                    $imdb_id = $this->Disset($json_tmdb,'imdb_id');
                    $trailer = isset($json_tmdb['trailers']['youtube']) ? $json_tmdb['trailers']['youtube'] : false;
                    // Compose YouTube Traiter
                    $youtube = '';
                    if($trailer){
                        foreach($trailer as $key){
                            $youtube .= '['. $key['source'].']';
                            break;
                        }
                    }
                    // Api Parameters IMDb
                    $imdb_args = array(
                        'key'  => $this->omgdbkey,
                        'imdb' => $imdb_id
                    );
                    // Remote Data IMDb
                    $json_imdb = $this->RemoteJson($imdb_args, OMEGADB_OMGDBAPI);
                    // Compose IMDb Data
                    //$imdb_rdata   = $this->Disset($json_imdb,'imdb_rating');
            		//$imdb_rated   = $this->Disset($json_imdb,'rated');
                    //$imdb_votes   = $this->Disset($json_imdb,'imdb_votes');
                    //$imdb_rating  = $this->Disset($json_imdb,'imdb_rating');
                    $imdb_votes   = $this->Disset($json_imdb,'votes');
                    $imdb_rating  = $this->Disset($json_imdb,'rating');
            		$imdb_rated   = $this->Disset($json_imdb,'rated');
            		$imdb_country = $this->Disset($json_imdb,'country');

                    

                    // Compose TMDb Data
                    $tmdb_poster_path    = '';
                    $tmdb_backdrop_path  = '';
                    $tmdb_id             = $this->Disset($json_tmdb,'id');
                    $tmdb_runtime		 = $this->Disset($json_tmdb,'runtime');
            		$tmdb_tagline		 = $this->Disset($json_tmdb,'tagline');
            		$tmdb_title	         = $this->Disset($json_tmdb,'title');
            		$tmdb_overview       = $this->Disset($json_tmdb,'overview');
            		$tmdb_vote_count     = $this->Disset($json_tmdb,'vote_count');
                    $tmdb_vote_average   = $this->Disset($json_tmdb,'vote_average');
					$tmdb_vote_check     = explode(".", $tmdb_vote_average);
					$tmdb_vote_average	 = (strlen($tmdb_vote_check[1]) > 1) ? $tmdb_vote_check[0].'.'.substr($tmdb_vote_check[1], 0, 1) : $tmdb_vote_average;
            		$tmdb_release_date   = $this->Disset($json_tmdb,'release_date');
            		$tmdb_original_title = $this->Disset($json_tmdb,'original_title');
                    $tmdb_poster_path    = $this->Disset($json_tmdb,'poster_path');
                    $tmdb_backdrop_path  = $this->Disset($json_tmdb,'backdrop_path');
                    $tmdb_genres         = $this->Disset($json_tmdb,'genres');
                    $tmdb_country        = $this->Disset($json_tmdb,'production_countries');
                    $tmdb_year           = substr($tmdb_release_date, 0, 4);
                    $tmdb_upimage        = $this->getImportImageURL('mv', $tmdb_poster_path, $tmdb_backdrop_path );
                    $tmdb_images         = isset($json_tmdb['images']['backdrops']) ? $json_tmdb['images']['backdrops'] : false;
                    // Fixing Title
                    $tmdb_title = $tmdb_title ? $tmdb_title : $tmdb_original_title;
                    // Compose Images
                    $images = '';
                    if($tmdb_images){
                        $image_count = 1;
                        $backdrop_limit = $this->get_option('backdroplimit', 10);
                        foreach ($tmdb_images as $image) {
                            if ($image_count > $backdrop_limit) break; 
                            $path = $this->Disset($image, 'file_path');
                            $images .= $path;
                            if ($image_count < $backdrop_limit) {
                                $images .= "\n";
                            }
                            $image_count++;
                        }
                    }
                    // Compose Genres
                    $genres = array();
                    if($tmdb_genres){
                        foreach($tmdb_genres as $genre){
                            $genres[] = $this->Disset($genre,'name');
                        }
                    }
					
                    // API TMDb Credits
                    $tmdb_credits = $this->Disset($json_tmdb,'credits');
                    // TMDb Credits Data
                    $tmdb_cast = $this->Disset($tmdb_credits,'cast');
                    $tmdb_crew = $this->Disset($tmdb_credits,'crew');
                    // Compose Cast
                    $taxn_cast = '';
                    $meta_cast = '';
                    if($tmdb_cast){
                        $cast_count = 1;
                        $cast_limit = $this->get_option('castlimit', 10);
                        foreach($tmdb_cast as $cast) {
                                // Pre Data
                                $name = $this->Disset($cast,'name');
                                $chrt = $this->Disset($cast,'character');
                                $ppat = $this->Disset($cast,'profile_path');
                                $path = ($ppat == NULL) ? 'null' : $ppat;
                                // Set Data
                                if($cast_count <= $cast_limit){
                                    $taxn_cast .= $name.',';
                                }
                                $meta_cast .= '['.$path.';'.$name.','.$chrt.']';
                                // Counter
                                $cast_count++;
                        }
                    }
                    // Compose Director
                    $taxn_dire = '';
                    $meta_dire = '';
                    if($tmdb_crew){
                        $director_count = 1;
                        $director_limit = $this->get_option('directorlimit', 5);
                        foreach ($tmdb_crew as $crew){
                            // Pre data
                            $name = $this->Disset($crew,'name');
                            $detp = $this->Disset($crew,'department');
                            $ppth = $this->Disset($crew,'profile_path');
                            $path = ($ppth == NULL) ? 'null' : $ppth;
                            if($detp == 'Directing'){
                                if ($director_count <= $director_limit) {
                                    $taxn_dire .= $name.',';
                                }
                                $meta_dire .= '['.$path.';'.$name.']';
                                $director_count++;
                            }
                        }
                    }

					$countries = '';
					if($tmdb_country){
                        $country_count = 1;
                        $country_limit = $this->get_option('countrylimit', 5);
						foreach($tmdb_country as $country){
                            if ($country_count > $country_limit) break; 
							$countries .= $this->Disset($country,'name').',';
                            $country_count++;
						}
					}


                    // Preparing data / Title composer
                    $post_date = $this->get_option('release') == true ? $tmdb_release_date : false;
                    $opt_title = $this->get_option('titlemovies','{name}');
                    $data_name = array(
                        'name'=>$tmdb_title,
                        'year' => $tmdb_year
                    );

                    // Content composer
                    $opt_content = $this->get_option('composer-content-movies','{synopsis}');
                    $dat_content = array(
                        'title_original' => $tmdb_original_title,
                        'title'          => $tmdb_title,
                        'synopsis'       => $this->TextCleaner($tmdb_overview),
                        'year'           => $tmdb_year
                    );
                    if(zeta_get_option('classic_editor') == true){
                        $set_content = apply_filters('the_content', $this->Tags($opt_content, $dat_content));
                    } else {
                        $set_content = $this->Tags($opt_content, $dat_content);
                    }
                    // Post data
                    $post_data = array(
                        'ID'           => $edit,
                        'post_author'  => $this->SetUserPost(),
                        'post_status'  => $this->get_option('pstatusmovies','publish'),
                        'post_title'   => $this->TextCleaner($this->Tags($opt_title, $data_name)),
            			'post_content' => $set_content,
            			'post_date'    => $post_date,
            			'post_type'	   => 'movies'
                    );

                    // Title Defined
                    if(!empty($tmdb_title)){ 

                        //Preparing data / Permalink composer
                        $opt_pmlk  = $this->get_option('permalinkmovies');
                        $data_pmlk = array(
                            'post_id' => $edit,
                            'name'  =>$tmdb_title,
                            'year' => $tmdb_year,
                            'imdb_id' => $imdb_id,
                            'tmdb_id' => $tmdb_id
                        );
                        // Insert Post 
                        if(!empty($edit)){
                            $post_data['ID'] = $edit;
                            if(!empty($opt_pmlk)){
                                $post_data['post_id'] = $edit;
                                $post_data['post_name'] = $this->ComposePermalink($edit, 'movies', $opt_pmlk, $data_pmlk);
                            }
                            $post_id = wp_update_post($post_data);
                        }else{
                            $post_id = wp_insert_post($post_data);
                            if ( ! empty($opt_pmlk) && preg_match('/\{post_id\}/', $opt_pmlk) ) {
                                // force update the slug
                                wp_update_post(array(
                                    'ID'        => $post_id,
                                    'post_name' => $this->ComposePermalink($post_id, 'movies', $opt_pmlk, $data_pmlk) // makes it a valid WP slug
                                ));
                            }
                        }

                        // WordPress No error
                        if(!is_wp_error($post_id)){
                            // Set taxonomies
                            wp_set_post_terms($post_id, $taxn_dire, 'ztdirector', false);
                			wp_set_post_terms($post_id, $tmdb_year, 'ztyear', false);
                			wp_set_post_terms($post_id, $taxn_cast, 'ztcast', false);
							wp_set_post_terms($post_id, $countries, 'ztcountry', false);
                            // Insert Generes
                            if($this->get_option('genres') == true){
                                wp_set_object_terms($post_id, $genres, 'genres', false);
                            }
                            // Set metada
                            $insert_postmeta = array(
                                'ids'            => $imdb_id,
                				'idtmdb'         => $tmdb_id,
                				'zt_poster'      => $tmdb_poster_path,
                				'zt_backdrop'    => $tmdb_backdrop_path,
                				'imagenes'       => $images,
                				'youtube_id'     => $youtube,
                				'imdbRating'     => $imdb_rating,
                				'imdbVotes'      => $imdb_votes,
                				'Rated'          => $imdb_rated,
                				'Country'        => $imdb_country,
                				'original_title' => $tmdb_original_title,
                				'release_date'   => $tmdb_release_date,
                				'vote_average'   => $tmdb_vote_average,
                				'vote_count'     => $tmdb_vote_count,
                				'tagline'        => $tmdb_tagline,
                				'runtime'        => $tmdb_runtime,
                				'zt_cast'        => $meta_cast,
                				'zt_dir'         => $meta_dire,
                            );
                            // Add Post Metas
                            foreach($insert_postmeta as $meta => $value){
                                if($meta == 'imagenes'){
                                    if(!empty($value)) add_post_meta($post_id, $meta, esc_attr($value), false);
                                }else{
                                    if(!empty($value)) add_post_meta($post_id, $meta, sanitize_text_field($value), false);
                                }
                            }
                            // Upload Poster
                            if(!empty($tmdb_upimage)) $this->UploadImage($tmdb_upimage, $post_id, true, false);
                            ############################################################
                            $response = array(
                                'response'  => true,
                                'type'      => __('Movie', 'zetaflix'),
                                'status'    => __('Imported', 'zetaflix'),
                                'editlink'  => admin_url('post.php?post='.$post_id.'&action=edit'),
                                'permalink' => get_permalink($post_id),
                                'title'     => get_the_title($post_id),
                                'mtime'     => $this->TimeExe($mtime)
                            );
                            ############################################################
                        } else {
                            $response = array(
                                'response' => false,
                                'message' => __('Error WordPress', 'zetaflix')
                            );
                        }
                    } else {
                        $response = array(
                            'response' => false,
                            'message' => __('The title is not defined', 'zetaflix')
                        );
                    }
                } else {
                    $response = array(
                        'response' => false,
                        'message' => __('This title already exists in the database', 'zetaflix')
                    );
                }
            } else {
                $response = array(
                    'response' => false,
                    'message' => __('This link is not valid', 'zetaflix')
                );
            }
        } else {
            $response = array(
                'response' => false,
                'message' => __('TMDb ID is not defined', 'zetaflix')
            );
        }
        // Json Response composer
        return $response;
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function TVShows($tmdb = '', $edit = ''){
        $tmdb_backdrop_path = '';
        // Verify String
        if(!empty($tmdb)){
            // Start timer
            $mtime = microtime(TRUE);
            // Compose ID from TMDb
            $tmdb = $this->Compose_Title_ID($tmdb);
            // Set TMDb ID
            if(isset($tmdb)){
                // Verify nonexistence
                $existing_id = $this->VeryTMDb('ids',$tmdb,'tvshows');
                if(!$existing_id || $this->repeatd == true){
                    if($existing_id && empty($edit)){
                        $edit = $existing_id;
                    }
                    // Omgdb Parameters
                    $omgdb_args = array(
                        'check' => $this->omgdbkey
                    );
                    // Remote Data
                    $json_omgdb = $this->RemoteJson($omgdb_args,OMEGADB_OMGDBAPI);
                    // Api verification
                    if($this->Disset($json_omgdb,'response')){
                        // Api Parameters TMDb
                        $tmdb_args = array(
                            'append_to_response'     => 'images,videos,credits',
                            'include_image_language' => $this->apilang.',null',
                            'language'               => $this->apilang,
                            'api_key'                => $this->tmdbkey
                        );
                        // Remote Data TMDb
                        $json_tmdb = $this->RemoteJson($tmdb_args, OMEGADB_TMDBAPI.'/tv/'.$tmdb);
                        // Compose TMDb Data
                        $tmdb_id              = $this->Disset($json_tmdb,'id');
                        $tmdb_name            = $this->Disset($json_tmdb,'name');
                        $tmdb_genres          = $this->Disset($json_tmdb,'genres');
						$tmdb_country        = $this->Disset($json_tmdb,'production_countries');
                        $tmdb_networks        = $this->Disset($json_tmdb,'networks');
                        $tmdb_companies       = $this->Disset($json_tmdb,'production_companies');
                        $tmdb_creators        = $this->Disset($json_tmdb,'created_by');
                        $tmdb_runtimes        = $this->Disset($json_tmdb,'episode_run_time');
                        $tmdb_number_episodes = $this->Disset($json_tmdb,'number_of_episodes');
                        $tmdb_number_seasons  = $this->Disset($json_tmdb,'number_of_seasons');
                        $tmdb_first_air_date  = $this->Disset($json_tmdb,'first_air_date');
                        $tmdb_last_air_date   = $this->Disset($json_tmdb,'last_air_date');
                        $tmdb_overview        = $this->Disset($json_tmdb,'overview');
                        $tmdb_original_name   = $this->Disset($json_tmdb,'original_name');
                        $tmdb_vote_average    = $this->Disset($json_tmdb,'vote_average');
						$tmdb_vote_check      = explode(".", $tmdb_vote_average);
						$tmdb_vote_average	  = (strlen($tmdb_vote_check[1]) > 1) ? $tmdb_vote_check[0].'.'.substr($tmdb_vote_check[1], 0, 1) : $tmdb_vote_average;
                        $tmdb_vote_count      = $this->Disset($json_tmdb,'vote_count');
                        $tmdb_poster_path     = $this->Disset($json_tmdb,'poster_path');
                        $tmdb_backdrop_path   = $this->Disset($json_tmdb,'backdrop_path');
                        $tmdb_year            = substr($tmdb_first_air_date, 0, 4);
                        $tmdb_upimage         = $this->getImportImageURL('tv', $tmdb_poster_path, $tmdb_backdrop_path );
                        $tmdb_images          = isset($json_tmdb['images']['backdrops']) ? $json_tmdb['images']['backdrops'] : false;
                        // Fixing Title
                        $tmdb_name = $tmdb_name ? $tmdb_name : $tmdb_original_name;
                        // Compose Images
                        $images = '';
                        if($tmdb_images){
                            $image_count = 1;
                            $backdrop_limit = $this->get_option('backdroplimit', 10);
                            foreach ($tmdb_images as $image) {
                                if ($image_count > $backdrop_limit) break; 
                                $path = $this->Disset($image, 'file_path');
                                $images .= $path;
                                if ($image_count < $backdrop_limit) {
                                    $images .= "\n";
                                }
                                $image_count++;
                            }
                        }
                        // Compose Creators
                        $taxn_creator = '';
                        $meta_creator = '';
                        if($tmdb_creators){
                            $creator_count = 1;
                            $creator_limit = $this->get_option('creatorlimit', 5);
                            foreach($tmdb_creators as $creator){
                                // Pre Data
                                $name = $this->Disset($creator,'name');
                                $ppat = $this->Disset($creator,'profile_path');
                                $path = ($ppat == NULL) ? 'null' : $ppat;
                                // Set Data
                                if($creator_count <= $creator_limit){
                                    $taxn_creator .= $name.',';
                                }
                                $meta_creator .= '['.$path.';'.$name.']';
                                $creator_count++;
                            }
                        }
                        // Compose Genres
                        $genres = array();
                        if($tmdb_genres){
                            foreach($tmdb_genres as $genre){
                                $genres[] = $this->Disset($genre,'name');
                            }
                        }
                        // Compose Networks
                        $networks = '';
                        if($tmdb_networks){
                            $network_count = 1;
                            $network_limit = $this->get_option('networklimit', 5);
                            foreach($tmdb_networks as $network){
                                if($network_count <= $network_limit){
                                    $networks .= $this->Disset($network,'name').',';
                                }
                                $network_count++;
                            }
                        }
						
					
                        $country = '';
                        $countries = '';
						if($tmdb_country){
                            $country_count = 1;
                            $country_limit = $this->get_option('countrylimit', 5);
							foreach($tmdb_country as $country){
                                if($country_count <= $country_limit){
								    $countries .= $this->Disset($country,'name').',';
                                }
                                $country_count++;
							}
						}
						
                        // Compose Companies
                        $companies = '';
                        if($tmdb_companies){
                            $studio_count = 1;
                            $studio_limit = $this->get_option('studiolimit', 5);
                            foreach($tmdb_companies as $companie){
                                if($studio_count <= $studio_limit){
                                    $companies .= $this->Disset($companie,'name').',';
                                }
                                $studio_count++;
                            }
                        }
                        // Compose Runtime
                        $runtime = '';
                        if($tmdb_runtimes){
                            foreach($tmdb_runtimes as $time){
                                $runtime .= $time;
                                break;
                            }
                        }
                        // Remote Data TMDb Credits
                        $tmdb_credits = $this->Disset($json_tmdb,'credits');
                        // All Cast
                        $tmdb_cast = $this->Disset($tmdb_credits,'cast');
                        // Compose Cast
                        $taxn_cast = '';
                        $meta_cast = '';
                        if($tmdb_cast){
                            $cast_count = 1;
                            $cast_limit = $this->get_option('castlimit', 10);
                            foreach($tmdb_cast as $cast) {
                                if($cast_count <= $cast_limit){
                                    // Pre Data
                                    $name = $this->Disset($cast,'name');
                                    $chrt = $this->Disset($cast,'character');
                                    $ppat = $this->Disset($cast,'profile_path');
                                    $path = ($ppat == NULL) ? 'null' : $ppat;
                                    // Set Data
                                    $taxn_cast .= $name.',';
                                    $meta_cast .= '['.$path.';'.$name.','.$chrt.']';
                                    // Counter
                                    $cast_count++;
                                }
                            }
                        }
                        // Remote Data TMDb Credits
                        $tmdb_videos = $this->Disset($json_tmdb,'videos');
                        // All Videos
                        $tmdb_videos = $this->Disset($tmdb_videos,'results');
                        // Compose Video YouTube
                        $youtube = '';
                        if($tmdb_videos){
                            foreach($tmdb_videos as $video){
                                $youtube .= '['.$this->Disset($video,'key').']';
                                break;
                            }
                        }
                        // Preparing data
                        $post_date = $this->get_option('release') == true ? $tmdb_first_air_date : false;
                        $opt_title = $this->get_option('titletvshows','{name}');
                        $data_name = array(
                            'name'=> $tmdb_name,
                            'year'=> $tmdb_year
                        );
                        // Content composer
                        $opt_content = $this->get_option('composer-content-tvshows','{synopsis}');
                        $dat_content = array(
                            'title_original' => $tmdb_original_name,
                            'title'          => $tmdb_name,
                            'synopsis'       => $this->TextCleaner($tmdb_overview),
                            'year'           => $tmdb_year
                        );
                        if(zeta_get_option('classic_editor') == true){
                            $set_content = apply_filters('the_content', $this->Tags($opt_content, $dat_content));
                        } else {
                            $set_content = $this->Tags($opt_content, $dat_content);
                        }
                        // Post data
                        $post_data = array(
                            'ID'           => $edit,
                            'post_author'  => $this->SetUserPost(),
                            'post_status'  => $this->get_option('pstatustvshows','publish'),
                            'post_title'   => $this->TextCleaner($this->Tags($opt_title, $data_name)),
                			'post_content' => $set_content,
                			'post_date'    => $post_date,
                			'post_type'	   => 'tvshows'
                        );
                        // Show Name defined
                        if(!empty($tmdb_name)){
                            //Preparing data / Permalink composer
                            $opt_pmlk  = $this->get_option('permalinktvshows');
                            $data_pmlk = array(
                                'post_id' => $edit,
                                'name'    => $tmdb_name,
                                'year'    => $tmdb_year,
                                'imdb_id' => $imdb_id,
                                'tmdb_id' => $tmdb_id
                            );
                            // Insert Post 
                            if(!empty($edit)){
                                $post_data['ID'] = $edit;
                                if(!empty($opt_pmlk)){
                                    $post_data['post_id'] = $edit;
                                    $post_data['post_name'] = $this->ComposePermalink($edit, 'c', $opt_pmlk, $data_pmlk);
                                }
                                $post_id = wp_update_post($post_data);
                            }else{
                                $post_id = wp_insert_post($post_data);
                                if ( ! empty($opt_pmlk) && preg_match('/\{post_id\}/', $opt_pmlk) ) {
                                    // force update the slug
                                    wp_update_post(array(
                                        'ID'        => $post_id,
                                        'post_name' => $this->ComposePermalink($post_id, 'tvshows', $opt_pmlk, $data_pmlk) // makes it a valid WP slug
                                    ));
                                }
                            }
                            // WordPress No Error
                            if(!is_wp_error($post_id)){
                                // Insert taxonomies
                    			wp_set_post_terms($post_id, $tmdb_year, 'ztyear', false);
                    			wp_set_post_terms($post_id, $networks, 'ztnetworks', false);
                    			wp_set_post_terms($post_id, $companies, 'ztstudio', false);
                    			wp_set_post_terms($post_id, $taxn_cast, 'ztcast', false);
                    			wp_set_post_terms($post_id, $taxn_creator, 'ztcreator', false);
								wp_set_post_terms($post_id, $countries, 'ztcountry', false);
                                // Insert Generes
                                if($this->get_option('genres') == true){
                                    wp_set_object_terms($post_id, $genres, 'genres', false);
                                }
                                // Set Data
                                $insert_postmeta = array(
                                    'ids'					=> $tmdb_id,
                                    'imagenes'				=> $images,
                    				'youtube_id'			=> $youtube,
                                    'episode_run_time'		=> $runtime,
                    				'zt_poster'				=> $tmdb_poster_path,
                    				'zt_backdrop'			=> $tmdb_backdrop_path,
                    				'first_air_date'		=> $tmdb_first_air_date,
                    				'last_air_date'			=> $tmdb_last_air_date,
                    				'number_of_episodes'	=> $tmdb_number_episodes,
                    				'number_of_seasons'		=> $tmdb_number_seasons,
                    				'original_name'			=> $tmdb_original_name,
                    				'imdbRating'			=> $tmdb_vote_average,
                    				'imdbVotes'				=> $tmdb_vote_count,
                    				'zt_cast'				=> $meta_cast,
                    				'zt_creator'			=> $meta_creator,
                                );
                                // Add Post Metas
                                foreach($insert_postmeta as $meta => $value){
                                    if($meta == 'imagenes'){
                                        if(!empty($value)) add_post_meta($post_id, $meta, esc_attr($value), false);
                                    }else{
                                        if(!empty($value)) add_post_meta($post_id, $meta, sanitize_text_field($value), false);
                                    }
                                }
                                // Upload Poster
                                if(!empty($tmdb_upimage)) $this->UploadImage($tmdb_upimage, $post_id, true, false);
                                ############################################################
                                $response = array(
                                    'response'  => true,
                                    'type'      => 'Show',
                                    'status'    => __('Imported', 'zetaflix'),
                                    'editlink'  => admin_url('post.php?post='.$post_id.'&action=edit'),
                                    'permalink' => get_permalink($post_id),
                                    'title'     => get_the_title($post_id),
                                    'mtime'     => $this->TimeExe($mtime)
                                );
                                ############################################################
                            } else {
                                $response = array(
                                    'response' => false,
                                    'message' => __('Error WordPress', 'zetaflix')
                                );
                            }
                        } else {
                            $response = array(
                                'response' => false,
                                'message' => __('The title is not defined', 'zetaflix')
                            );
                        }
                    } else{
                        $response = array(
                            'response' => false,
                            'message' => $this->Disset($json_omgdb,'message')
                        );
                    }
                } else {
                    $response = array(
                        'response' => false,
                        'message' => __('This title already exists in the database', 'zetaflix')
                    );
                }
            } else {
                $response = array(
                    'response' => false,
                    'message' => __('This link is not valid', 'zetaflix')
                );
            }
        } else {
            $response = array(
                'response' => false,
                'message' => __('TMDb ID is not defined', 'zetaflix')
            );
        }
        // Json Response composer
        return $response;
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function Seasons($tmdb = '', $season = '', $name = '', $edit = ''){
        $tmdb_backdrop_path = '';
        // Verify all Strings
        if(isset($tmdb) && isset($season) && isset($name)){
            // Start timer
            $mtime = microtime(TRUE);
            // Verify nonexistence
            $existing_id = $this->VeryTMDbSE($tmdb, $season);
            if(!$existing_id || $this->repeatd == true){
                if($existing_id && empty($edit)){
                    $edit = $existing_id;
                }
                // Api Parameters TMDb
                $tmdb_args = array(
                    'append_to_response'     => 'images',
                    'language'               => $this->apilang,
                    'include_image_language' => $this->apilang.',null',
                    'api_key'                => $this->tmdbkey,
                );
                // Remote Data TMDb
                $json_tmdb = $this->RemoteJson($tmdb_args, OMEGADB_TMDBAPI.'/tv/'.$tmdb.'/season/'.$season);
                if(!$this->Disset($json_tmdb,'status_code')){
                    // Compose TMDb Data TVShow > Season
                    $tmdb_number      = $this->Disset($json_tmdb,'season_number');
                    $tmdb_overview    = $this->Disset($json_tmdb,'overview');
                    $tmdb_poster_path = $this->Disset($json_tmdb,'poster_path');
                    $tmdb_airdate     = $this->Disset($json_tmdb,'air_date');
                    $tmdb_upimage     = $this->getImportImageURL('ss', $tmdb_poster_path, $tmdb_backdrop_path );
                    // Preparin Data
                    $data_name = array('name' => $name, 'season' => $tmdb_number);
                    $opt_title = $this->get_option('titleseasons',__('{name}: Season {season}', 'zetaflix'));
                    // Set content
                    if(zeta_get_option('classic_editor') == true){
                        $set_content = $tmdb_overview ? apply_filters('the_content', $this->TextCleaner($tmdb_overview)) : false;
                    } else {
                        $set_content = $tmdb_overview ? '<!-- wp:paragraph --><p>'.$this->TextCleaner($tmdb_overview).'</p><!-- /wp:paragraph -->' : false;
                    }
                    // POST Data
                    $post_data = array(
                        'ID'           => $edit,
                        'post_status'  => $this->get_option('pstatusseasons','publish'),
                        'post_title'   => $this->TextCleaner($this->Tags($opt_title,$data_name)),
                        'post_author'  => $this->SetUserPost(),
                        'post_content' => $set_content,
                        'post_type'	   => 'seasons',
                    );
                    
                    //Preparing data / Permalink composer
                    $opt_pmlk  = $this->get_option('permalinkseasons');
                    $data_pmlk = array(
                        'post_id'       => $edit,
                        'tvshow_name'   => $name,
                        'tmdb_id'       => $tmdb,
                        'season_number' => $tmdb_number
                    );

                    // Insert Post
                    if(!empty($edit)){
                        if(!empty($opt_pmlk)){
                            $post_data['post_id'] = $edit;
                            $post_data['post_name'] = $this->ComposePermalink($edit, 'seasons', $opt_pmlk, $data_pmlk);
                        }
                        $post_id = wp_update_post($post_data);
                    }else{                        
                        if(!empty($opt_pmlk)){
                            $post_data['post_id'] = $post_id;
                            $post_data['post_name'] = $this->ComposePermalink($post_id, 'seasons', $opt_pmlk, $data_pmlk);
                            $post_id = wp_insert_post($post_data);
                            if ( ! empty($opt_pmlk) && preg_match('/\{post_id\}/', $opt_pmlk) && $post_id) {
                                    wp_update_post(array( 'ID' => $post_id, 'post_name' => $this->ComposePermalink($post_id, 'seasons', $opt_pmlk, $data_pmlk)));
                            }
                        }else{
                            $post_id = wp_insert_post($post_data);
                        }
                    }
                    // WordPress No Error			
					
                    if(!is_wp_error($post_id)){						
						
                        // Set Data
                        $insert_postmeta = array(
                            'ids'		=> $tmdb,
    						'temporada' => $tmdb_number,
                            'serie'     => $name,
    						'air_date'	=> $tmdb_airdate,
    						'zt_poster' => $tmdb_poster_path
                        );
                        // Add Post Metas
                        foreach ($insert_postmeta as $meta => $value) {
    						if(!empty($value)) add_post_meta($post_id, $meta, sanitize_text_field($value), false);
    					}
                        // Upload Poster
                        if(!empty($tmdb_upimage)) $this->UploadImage($tmdb_upimage, $post_id, true, false);
                        // Detele Cache
                        omegadb_clean_tile($tmdb);
                        ############################################################
                        $response = array(
                            'response'  => true,
                            'editlink'  => admin_url('post.php?post='.$post_id.'&action=edit'),
                            'permalink' => get_permalink($post_id),
                            'title'     => get_the_title($post_id),
                            'mtime'     => $this->TimeExe($mtime)
                        );
                        ############################################################
                    } else {
                        $response = array(
                            'response' => false,
                            'message' => __('Error WordPress', 'zetaflix')
                        );
                    }
                }else{
                    $response = array(
                        'response' => true,
                        'message' => $this->Disset($json_tmdb,'status_message')
                    );
                }
            } else {
                $response = array(
                    'response' => true,
                    'mtime'    => $this->TimeExe($mtime),
                    'message'  => __('This season already exists in database', 'zetaflix')
                );
            }
        } else {
            $response = array(
                'response' => false,
                'message' => __('Complete required data', 'zetaflix')
            );
        }
        // Json Response composer
        return $response;
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function Episodes($tmdb = '', $season = '', $episode = '', $name = '', $edit = ''){
        $tmdb_backdrop_path = '';
        $tmdb_still_path = '';
        // Verify all Strings
        if($tmdb && $season && $episode && $name){
            // Start timer
            $mtime = microtime(TRUE);
            // Verify nonexistence
            $existing_id = $this->VeryTMDbEP($tmdb, $season, $episode);
            if(!$existing_id || $this->repeatd == true){
                if($existing_id && empty($edit)){
                    $edit = $existing_id;
                }
                // Api Parameters TMDb
                $tmdb_args = array(
                    'append_to_response'     => 'images',
                    'language'               => $this->apilang,
                    'include_image_language' => $this->apilang.',null',
                    'api_key'                => $this->tmdbkey,
                );
                // Remote Data TMDb
                $json_tmdb = $this->RemoteJson($tmdb_args, OMEGADB_TMDBAPI.'/tv/'.$tmdb.'/season/'.$season.'/episode/'.$episode);
                // Verify Status code
                if(!$this->Disset($json_tmdb,'status_code')){


					$season_tmdb = $this->RemoteJson($tmdb_args, OMEGADB_TMDBAPI.'/tv/'.$tmdb.'/season/'.$season);
					if(!$this->Disset($season_tmdb,'status_code')){
						$tmdb_poster_path = $this->Disset($season_tmdb,'poster_path');
					}
                    
                    // Compose TMDb Data TVShow > Season > Episode
                    $tmdb_name           = $this->Disset($json_tmdb,'name');
                    $tmdb_air_date       = $this->Disset($json_tmdb,'air_date');
                    $tmdb_season_number  = $this->Disset($json_tmdb,'season_number');
                    $tmdb_spisode_number = $this->Disset($json_tmdb,'episode_number');
                    $tmdb_overview       = $this->Disset($json_tmdb,'overview');
                    $tmdb_still_path     = $this->Disset($json_tmdb,'still_path');
                    $tmdb_images         = isset($json_tmdb['images']['stills']) ? $json_tmdb['images']['stills'] : false;
                    $tmdb_upimage        = $this->getImportImageURL('ep', $tmdb_poster_path, $tmdb_still_path );
                    // Compose Images
                    $images = '';
                    if($tmdb_images){
                        $image_count = 1;
                        $backdrop_limit = $this->get_option('backdroplimit', 10);
                        foreach ($tmdb_images as $image) {
                            if ($image_count > $backdrop_limit) break; 
                            $path = $this->Disset($image, 'file_path');
                            $images .= $path;
                            if ($image_count < $backdrop_limit) {
                                $images .= "\n";
                            }
                            $image_count++;
                        }
                    }
                    // Preparing Title
                    $data_name = array('name' => $name, 'season' => $tmdb_season_number, 'episode' => $tmdb_spisode_number);
                    $opt_title = $this->get_option('titlepisodes','{name}: {season}x{episode}');
                    // Set content
                    if(zeta_get_option('classic_editor') == true){
                        $set_content = $tmdb_overview ? apply_filters('the_content', $this->TextCleaner($tmdb_overview)) : false;
                    } else {
                        $set_content = $tmdb_overview ? '<!-- wp:paragraph --><p>'.$this->TextCleaner($tmdb_overview).'</p><!-- /wp:paragraph -->' : false;
                    }
                    // Post data
                    $post_data = array(
                        'ID'            => $edit,
                        'post_status'   => $this->get_option('pstatusepisodes','publish'),
                        'post_author'	=> $this->SetUserPost(),
        				'post_title'	=> $this->TextCleaner($this->Tags($opt_title,$data_name)),
        				'post_content'	=> $set_content,
        				'post_type'		=> 'episodes'
        			);

                    //Preparing data / Permalink composer
                    $opt_pmlk  = $this->get_option('permalinkepisodes');
                    $data_pmlk = array(
                        'post_id'       => $edit,
                        'tvshow_name'   => $name,
                        'tmdb_id'       => $tmdb,
                        'season_number' => $tmdb_season_number,
                        'episode_number' => $tmdb_spisode_number
                    );

                    // Insert Post
                    if(!empty($edit)){
                        if(!empty($opt_pmlk)){
                            $post_data['post_id'] = $edit;
                            $post_data['post_name'] = $this->ComposePermalink($edit, 'episodes', $opt_pmlk, $data_pmlk);
                        }
                        $post_id = wp_update_post($post_data);
                    }else{                        
                        if(!empty($opt_pmlk)){
                            $post_data['post_id'] = $post_id;
                            $post_data['post_name'] = $this->ComposePermalink($post_id, 'episodes', $opt_pmlk, $data_pmlk);
                            $post_id = wp_insert_post($post_data);
                            if ( ! empty($opt_pmlk) && preg_match('/\{post_id\}/', $opt_pmlk) && $post_id ) {
                                    wp_update_post(array( 'ID' => $post_id, 'post_name' => $this->ComposePermalink($post_id, 'episodes', $opt_pmlk, $data_pmlk)));
                            }
                        }else{
                            $post_id = wp_insert_post($post_data);
                        }
                    }


                    // WordPress No Error
                    if(!is_wp_error($post_id)){
                        // Set Data						
                        $insert_postmeta = array(
                            'ids'			=> $tmdb,
            				'temporada'		=> $tmdb_season_number,
            				'episodio'		=> $tmdb_spisode_number,
                            'serie'         => $name,
            				'episode_name'	=> $tmdb_name,
            				'air_date'		=> $tmdb_air_date,
            				'imagenes'		=> $images,
							'zt_poster'		=> $tmdb_poster_path,
            				'zt_backdrop'	=> $tmdb_still_path,
                        );
                        // Add Postmeta
                        foreach($insert_postmeta as $meta => $value){
                            if($meta == 'imagenes'){
                                if(!empty($value)) add_post_meta($post_id, $meta, esc_attr($value), false);
                            }else{
                                if(!empty($value)) add_post_meta($post_id, $meta, sanitize_text_field($value), false);
                            }
            			}
                        // Upload Poster
                        if(!empty($tmdb_upimage)) $this->UploadImage($tmdb_upimage, $post_id, true, false);
                        // Detele Cache
                        omegadb_clean_tile($tmdb);
                        ############################################################
                        $response = array(
                            'response'  => true,
                            'editlink'  => admin_url('post.php?post='.$post_id.'&action=edit'),
                            'permalink' => get_permalink($post_id),
                            'title'     => get_the_title($post_id),
                            'mtime'     => $this->TimeExe($mtime)
                        );
                        ############################################################
                    } else {
                        $response = array(
                            'response' => false,
                            'message' => __('Error WordPress', 'zetaflix')
                        );
                    }
                } else {
                    $response = array(
                        'response' => true,
                        'message' => $this->Disset($json_tmdb,'status_message')
                    );
                }
            } else{
                $response = array(
                    'response' => true,
                    'mtime'    => $this->TimeExe($mtime),
                    'message'  => __('This episode already exists in database', 'zetaflix')
                );
            }
        } else {
            $response = array(
                'response' => false,
                'message' => __('Complete required data', 'zetaflix')
            );
        }
        // Json Response composer
        return $response;
    }
}
