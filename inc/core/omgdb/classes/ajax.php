<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
* @since 1.0.0
*/

class OmegadbAjax extends OmegadbHelpers{

    /**
     * Require an editor nonce and the capability needed by a mutating AJAX action.
     * @since 1.0.3
     */
    private function authorize_action($capability = 'edit_posts', $post_id = 0){
        if(!is_user_logged_in() || !current_user_can($capability)){
            wp_send_json_error(array('message' => __z('You are not allowed to perform this action')), 403);
        }
        if($post_id && !current_user_can('edit_post', absint($post_id))){
            wp_send_json_error(array('message' => __z('You are not allowed to edit this content')), 403);
        }
        check_ajax_referer('omegadb-admin-actions', '_ajax_nonce');
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function __construct(){
        add_action('wp_ajax_omegadb_genereditor', array(&$this,'genereditor'));
        add_action('wp_ajax_omegadb_updatedimdb', array(&$this,'updatedimdb'));
        add_action('wp_ajax_omegadb_savesetting', array(&$this,'savesettings'));
        add_action('wp_ajax_omegadb_insert_tmdb', array(&$this,'tmdbinsert'));
		add_action('wp_ajax_omegadb_update_tvss', array(&$this,'tvssupdate'));
        add_action('wp_ajax_omegadb_generate_se', array(&$this,'tmdbseasons'));
        add_action('wp_ajax_omegadb_generate_ep', array(&$this,'tmdbepisodes'));
        add_action('wp_ajax_omegadb_generate_te', array(&$this,'tmdbseasepis'));
        add_action('wp_ajax_omegadb_clean_cache', array(&$this,'cleancaching'));
		add_action('wp_ajax_omegadb_test_connections', array(&$this,'test_connections'));
		add_action('wp_ajax_omegadb_api_proxy', array(&$this,'api_proxy'));
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function cleancaching(){
        $this->authorize_action('manage_options');
        foreach((array) glob(OMEGADB_CACHE_DIR."*") as $file){
            if(is_file($file)){
                wp_delete_file($file);
            }
        }
        wp_safe_redirect(wp_get_referer() ?: admin_url());
        exit;
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function tmdbseasepis(){
        $parent_id = absint($this->Disset($_POST,'pare'));
        $this->authorize_action('edit_posts', $parent_id);
        if(!empty($_POST)){
            $type = sanitize_key($this->Disset($_POST,'type'));
            $tmdb = $this->Disset($_POST,'tmdb');
            $name = $this->Disset($_POST,'name');
            $seas = $this->Disset($_POST,'seas');
            $item = $this->Disset($_POST,'item');
			$epis = ($this->get_option('epscheck')) ? $this->Disset($_POST,'epis') : $item;
            $totl = $this->Disset($_POST,'totl');
            $post = $parent_id;
            $meta = get_post_meta( $post,'clgnrt',true);
            if(!$meta){
                update_post_meta($post, 'clgnrt', '1');
            }
            switch($type){
                case 'seasons':
                    new OmegadbImporters('seasons', array('id' => $tmdb, 'se' => $item, 'nm' => $name, 'ed' => false));
                    break;

                case 'episodes':
                    new OmegadbImporters('episodes', array('id' => $tmdb, 'se' => $seas, 'ep' => $epis, 'nm' => $name, 'ed' => false));
                    break;
            }
        }
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function genereditor(){
        $post_id = absint($this->Disset($_POST,'idpost'));
        $this->authorize_action('edit_posts', $post_id);
        $type = sanitize_key($this->Disset($_POST,'typept'));
        $post = $post_id;
        $tmdb = $this->Disset($_POST,'tmdbid');
        $seas = $this->Disset($_POST,'season');
        $epis = $this->Disset($_POST,'episde');
        $name = $this->Disset($_POST,'tvname');
        switch($type){
            case 'movies':
            case 'tvshows':
                new OmegadbImporters($type, array('id' => $tmdb, 'ed' => $post));
                break;
            case 'seasons':
                new OmegadbImporters('seasons', array('id' => $tmdb, 'se' => $seas, 'nm' => $name, 'ed' => $post));
                break;
            case 'episodes':
                new OmegadbImporters('episodes', array('id' => $tmdb, 'se' => $seas, 'ep' => $epis, 'nm' => $name, 'ed' => $post));
                break;
            default:
                wp_send_json(array('response' => false,'message' => __z('Complete required data')));
                break;
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function updatedimdb(){
        $post_id = absint($this->Disset($_POST,'id'));
        $this->authorize_action('edit_posts', $post_id);
        // POST Data
        $post = $post_id;
        $imdb = $this->Disset($_POST,'imdb');
        if($post && $imdb){
            // Api Rest
            $rest = self::UpdateIMDb($imdb,$post);
            // HTML
            if($this->Disset($rest,'imdb')){
                echo $this->Disset($rest,'rating');
            } else {
                echo $this->Disset($rest,'message');
            }
        }
        wp_die();
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function savesettings(){
        $this->authorize_action('manage_options');
        // POST Data
        $nonce_value = $this->Disset($_POST,'cnonce');
        $nonce = is_scalar($nonce_value) ? sanitize_text_field(wp_unslash((string) $nonce_value)) : '';
        $stngs = $this->Disset($_POST,'omgdbettings');
        $relod = false;
        // Verifications
        if(is_array($stngs) && wp_verify_nonce($nonce,'omegadb-save-settings')){
            $stored_settings = get_option(OMEGADB_OPTIONS, array());
            $stored_settings = is_array($stored_settings) ? $stored_settings : array();
            foreach(array('omegadb', 'themoviedb') as $secret_name){
                $remove_name = 'remove_'.$secret_name;
                if(!empty($stngs[$remove_name])){
                    $stngs[$secret_name] = '';
                }elseif(isset($stngs[$secret_name]) && is_scalar($stngs[$secret_name]) && trim((string) wp_unslash($stngs[$secret_name])) !== ''){
                    $stngs[$secret_name] = sanitize_text_field(wp_unslash($stngs[$secret_name]));
                }else{
                    $stngs[$secret_name] = isset($stored_settings[$secret_name]) ? $stored_settings[$secret_name] : '';
                }
                unset($stngs[$remove_name]);
            }
            if($this->Disset($stngs,'omegadb') !== $this->get_option('omegadb')){
                delete_transient('omegadb_activator');
                $relod = true;
            }
            if($this->Disset($stngs,'themoviedb') !== $this->get_option('themoviedb')){
                delete_transient('themoviedb_activator');
                $relod = true;
            }
            if($this->Disset($stngs,'updatermethod') !== $this->get_option('updatermethod')){
                wp_clear_scheduled_hook('omegadb_cron_metaupdater');
                $relod = true;
            }
            $update = update_option(OMEGADB_OPTIONS,$stngs);
            if($update){
                $response = array(
                    'response' => true,
                    'message' => __z('Settings saved'),
                    'reload' => $relod
                );
            }else{
                $response = array(
                    'response' => true,
                    'message' => __z('No changes to save'),
                    'reload' => $relod
                );
            }
        } else {
            $response = array(
                'response' => false,
                'message' => __z('Validation is not completed'),
                'reload' => $relod
            );
        }
        // The Json Response
        wp_send_json($response);
    }

    /** Test both configured providers without returning or logging credentials. */
    public function test_connections(){
        $this->authorize_action('manage_options');
        $results = array(
            'tmdb' => $this->test_tmdb_connection(),
            'omegadb' => $this->test_omegadb_connection(),
        );
        wp_send_json_success(array('connections' => $results));
    }

    private function test_tmdb_connection(){
        $key = (string) $this->get_option('themoviedb', '');
        if($key === '') return array('label' => 'TMDb', 'status' => 'missing', 'message' => __z('API key is not configured'));
        $url = add_query_arg('api_key', $key, OMEGADB_TMDBAPI.'/configuration');
        $response = wp_remote_get($url, array('timeout' => 12, 'redirection' => 2, 'sslverify' => true));
        if(is_wp_error($response)) return array('label' => 'TMDb', 'status' => 'error', 'message' => __z('Connection could not be completed (timeout or network error)'));
        $code = (int) wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);
        if($code === 200 && is_array($body) && !empty($body['images'])){
            return array('label' => 'TMDb', 'status' => 'ok', 'message' => __z('Connection and API key verified'));
        }
        if($code === 429){
            return array('label' => 'TMDb', 'status' => 'error', 'message' => __z('Rate limit exceeded (HTTP 429)'));
        }
        return array('label' => 'TMDb', 'status' => 'invalid', 'message' => sprintf(__z('API key was rejected or the provider returned HTTP %d'), $code));
    }

    private function test_omegadb_connection(){
        $key = (string) $this->get_option('omegadb', '');
        if($key === '') return array('label' => 'Omegadb', 'status' => 'missing', 'message' => __z('API key is not configured'));
        $url = add_query_arg('check', $key, OMEGADB_OMGDBAPI.'/');
        $response = wp_remote_get($url, array('timeout' => 12, 'redirection' => 2, 'sslverify' => true));
        if(is_wp_error($response)) return array('label' => 'Omegadb', 'status' => 'error', 'message' => __z('Connection could not be completed (timeout or network error)'));
        $code = (int) wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);
        if($code === 200 && is_array($body) && !empty($body['status'])){
            return array('label' => 'Omegadb', 'status' => 'ok', 'message' => __z('Connection and API key verified'));
        }
        if($code === 429){
            return array('label' => 'Omegadb', 'status' => 'error', 'message' => __z('Rate limit exceeded (HTTP 429)'));
        }
        return array('label' => 'Omegadb', 'status' => 'invalid', 'message' => sprintf(__z('API key was rejected or the provider returned HTTP %d'), $code));
    }

    /** Proxy only the fixed provider endpoints used by the Omegadb admin UI. */
    public function api_proxy(){
        $this->authorize_action('edit_posts');
        if(strtoupper($this->Disset($_SERVER, 'REQUEST_METHOD')) !== 'GET'){
            wp_send_json(array('status_code' => 7, 'status_message' => __z('Unsupported request')));
        }
        $service_value = $this->Disset($_REQUEST, 'service');
        $path_value = $this->Disset($_REQUEST, 'path');
        $query_value = $this->Disset($_REQUEST, 'query');
        $service = is_scalar($service_value) ? sanitize_key(wp_unslash((string) $service_value)) : '';
        $path = is_scalar($path_value) ? (string) wp_unslash($path_value) : '';
        $query_string = is_scalar($query_value) ? (string) wp_unslash($query_value) : '';
        parse_str($query_string, $query);
        $args = array();
        $secret = '';

        if($service === 'tmdb'){
            $secret = (string) $this->get_option('themoviedb', '');
            if($secret === '' || !preg_match('#^/(?:movie|tv)/[1-9][0-9]*(?:/season/[0-9]+(?:/episode/[0-9]+)?)?$#', $path)){
                wp_send_json(array('status_code' => 7, 'status_message' => __z('TMDb key is missing or the requested resource is not allowed')));
            }
            foreach(array('language', 'append_to_response', 'include_image_language') as $name){
                if(isset($query[$name]) && is_scalar($query[$name])) $args[$name] = sanitize_text_field((string) $query[$name]);
            }
            $args['api_key'] = $secret;
            $url = add_query_arg($args, OMEGADB_TMDBAPI.$path);
        }elseif($service === 'omegadb'){
            if(!in_array($path, array('', '/'), true)){
                wp_send_json(array('status' => 0, 'error' => __z('Requested resource is not allowed')));
            }
            if(isset($query['stats']) && $query['stats'] === 'all'){
                $args['stats'] = 'all';
            }else{
                $secret = (string) $this->get_option('omegadb', '');
                if($secret === '') wp_send_json(array('status' => 0, 'error' => __z('Omegadb key is not configured')));
                if(isset($query['check'])){
                    $args['check'] = $secret;
                }elseif(isset($query['imdb']) && is_scalar($query['imdb'])){
                    $external_id = sanitize_text_field((string) $query['imdb']);
                    if(!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $external_id)){
                        wp_send_json(array('response' => false, 'message' => __z('Invalid external ID')));
                    }
                    $args['key'] = $secret;
                    $args['imdb'] = $external_id;
                }else{
                    wp_send_json(array('status' => 0, 'error' => __z('Requested provider operation is not allowed')));
                }
            }
            $url = add_query_arg($args, OMEGADB_OMGDBAPI.'/');
        }else{
            wp_send_json_error(array('message' => __z('Provider is not allowed')), 400);
        }

        $response = wp_remote_get($url, array('timeout' => 15, 'redirection' => 2, 'sslverify' => true));
        if(is_wp_error($response)){
            wp_send_json(array('status_code' => 0, 'status_message' => __z('Provider connection failed')));
        }
        $body = (string) wp_remote_retrieve_body($response);
        if($secret !== '') $body = str_replace($secret, '[redacted]', $body);
        $data = json_decode($body, true);
        if(!is_array($data)){
            wp_send_json(array('status_code' => wp_remote_retrieve_response_code($response), 'status_message' => __z('Provider returned an invalid response')));
        }
        wp_send_json($data);
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function tmdbinsert(){
        $this->authorize_action('edit_posts');
        // Post Data
        $type = sanitize_key($this->Disset($_REQUEST,'ptype'));
        $tmdb = $this->Disset($_REQUEST,'ptmdb');
        // Nonce condiction
        if($type && $tmdb){
            new OmegadbImporters($type, array('id' => $tmdb, 'ed' => false));
        }else{
            wp_send_json(array('response' => false,'message' => __z('Complete required data')));
        }
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function tmdbseasons(){
        $parent_id = absint($this->Disset($_REQUEST,'post'));
        $this->authorize_action('edit_posts', $parent_id);
        // Post Data
        $tmdb = $this->Disset($_REQUEST,'tmdb');
        $tmse = $this->Disset($_REQUEST,'tmse');
        $tnam = $this->Disset($_REQUEST,'name');
        $post = $parent_id;
        $meta = get_post_meta( $post,'clgnrt',true);
        if(!$meta){
            update_post_meta( $post, 'clgnrt', '1');
        }
        // Verify
        if($tmdb && $tmse && $tnam){
            $season_data = array(
                'id' => $tmdb,
                'se' => $tmse,
                'nm' => $tnam,
                'ed' => false,
            );
            new OmegadbImporters('seasons',$season_data);
        } else {
            wp_send_json(array('response' => false,'message' => __z('Complete required data')));
        }
    }

    /**
     * @since 1.0.0
     * @version 1.1
     */
    public function tmdbepisodes(){
        $parent_id = absint($this->Disset($_REQUEST,'post'));
        $this->authorize_action('edit_posts', $parent_id);
        // Post Data
        $tmdb = $this->Disset($_REQUEST,'tmdb');
        $tmse = $this->Disset($_REQUEST,'tmse');
        $tmep = $this->Disset($_REQUEST,'tmep');
        $tnam = $this->Disset($_REQUEST,'name');
        $post = $parent_id;
        $meta = get_post_meta( $post,'clgnrt',true);
        if(!$meta){
            update_post_meta( $post, 'clgnrt', '1');
        }
        // Verify
        if($tmdb && $tmse && $tmep && $tnam){
            $episode_data = array(
                'id' => $tmdb,
                'se' => $tmse,
                'ep' => $tmep,
                'nm' => $tnam,
                'ed' => false,
            );
            new OmegadbImporters('episodes',$episode_data);
        }else{
            wp_send_json(array('response' => false,'message' => __z('Complete required data')));
        }
    }
	
    public function tvssupdate(){
        $post_id = absint($this->Disset($_REQUEST,'id'));
        $this->authorize_action('edit_posts', $post_id);
        // Post Data
		
        $type = sanitize_key($this->Disset($_REQUEST,'type'));
        $pid = $post_id;
		
		$status = 0;
		$update_tvid = false;
		$update_ssid = false;
		$tvid = 0;
		$ssid = 0;
        // Nonce condiction
        if($type && $pid){
			// Transient data

			$ids = get_post_meta($pid, 'ids', true);
			if($ids){
				
				if($type == 'tvss' OR $type == 'tvid'){

					$tv_args = array('numberposts' => 1, 'fields' => 'ids', 'post_type' => 'tvshows', 'post_status' => 'publish', 'meta_query' => array('relation' => 'AND', array('key' => 'ids','value' => $ids, 'compare' => '=')));								
					
						$tvfiles = (array) glob(OMEGADB_CACHE_UPD_DIR.'*_tvshow.'.$ids);
						$tvfile = $tvfiles ? $tvfiles[0] : '';
						if($tvfile && is_file($tvfile) && filemtime($tvfile) + OMEGADB_CACHE_TIM >= time()){
							$tvid = file_get_contents($tvfile);
							$tvid = maybe_unserialize($tvid);
							$tvid = absint($tvid);
						}else{
							$tv_ids = get_posts($tv_args);
							$tvid = !empty($tv_ids[0]) ? absint($tv_ids[0]) : 0;

							if($tvid){
								wp_mkdir_p(OMEGADB_CACHE_UPD_DIR);
								file_put_contents(OMEGADB_CACHE_UPD_DIR.$tvid.'_tvshow.'.$ids,serialize($tvid), LOCK_EX);
							}

						}
					
					if($tvid){
						$update_tvid = update_post_meta($pid, 'tvshowid', $tvid);
					}				
				
				}			
				
				if($type == 'tvss' OR $type == 'ssid' OR $type == 'sside'){
					$ss = get_post_meta($pid, 'temporada', true);	
					if($ss){

						$ss_args = array('numberposts' => 1, 'fields' => 'ids', 'post_type' => 'seasons', 'post_status' => 'publish', 'meta_query' => array('relation' => 'AND', array('key' => 'ids','value' => $ids, 'compare' => '='), array('key' => 'temporada','value' => $ss, 'compare' => '=')) );
						
						$ssfiles = (array) glob(OMEGADB_CACHE_UPD_DIR.'*_season_'.$ss.'.'.$ids);
						$ssfile = $ssfiles ? $ssfiles[0] : '';
						if($ssfile && is_file($ssfile) && filemtime($ssfile) + OMEGADB_CACHE_TIM >= time()){
							$ssid = file_get_contents($ssfile);
							$ssid = maybe_unserialize($ssid);
							$ssid = absint($ssid);
						}else{
							$season_ids = get_posts($ss_args);
							$ssid = !empty($season_ids[0]) ? absint($season_ids[0]) : 0;

							if($ssid){
								wp_mkdir_p(OMEGADB_CACHE_UPD_DIR);
								file_put_contents(OMEGADB_CACHE_UPD_DIR.$ssid.'_season_'.$ss.'.'.$ids,serialize($ssid), LOCK_EX);
							}
						}
											
						if($ssid){
							$update_ssid = update_post_meta($pid, 'seasonid', $ssid);
						}
					}
				
				}			
				
			switch($type){
				case 'tvss':
				$status = ($tvid && $update_tvid == true && $ssid && $update_ssid == true) ? 1 : 0;
				break;
				case 'tvid':
				$status = ($tvid && $update_tvid == true) ? 1 : 0;
				break;
				case 'ssid':
				case 'sside':
				$status = ($ssid && $update_ssid == true) ? 1 : 0;
				break;
				default:
				$status = 0;
			}

            wp_send_json(array('status' => $status, 'id' => $pid, 'ssid' => $ssid, 'tvid' => $tvid));

        }else{
            wp_send_json(array('status' => 0,'message' => __z('Complete required data')));
        }
		
		}
    }
}

new OmegadbAjax;
