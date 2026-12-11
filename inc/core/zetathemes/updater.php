<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @aopyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
* @since 1.0.0
*
*/

class Zetathemes_updater {

	/**
	 * @since 1.0.0
	 * @version 1.1
	 */
	private $remote_api_url;
	private $request_data;
	private $response_key;
	private $theme_slug;
	private $license_key;
	private $version;
	private $author;
	private $license;
	private $item_name;
	protected $strings = null;

	/**
	 * @since 1.0.0
	 * @version 1.1
	 */
	function __construct( $args = array(), $strings = array()){
		$args = wp_parse_args($args, array(
			'remote_api_url'	=> 'https://cdn.bescraper.top/api',
			'request_data'		=> array(),
			'theme_slug'		=> get_template(),
			'item_name'			=> '',
			'license'			=> '',
			'version'			=> '',
			'author'			=> ''
		));
		extract( $args );
		$this->license	      = $license;
		$this->item_name	  = $item_name;
		$this->version		  = $version;
		$this->theme_slug	  = sanitize_key( $theme_slug );
		$this->author		  = $author;
		$this->remote_api_url = $remote_api_url;
		$this->response_key   = $this->theme_slug.'-update-response';
		$this->strings		  = $strings;
		add_filter('site_transient_update_themes', array( &$this, 'theme_update_transient'));
		add_filter('delete_site_transient_update_themes', array( &$this, 'delete_theme_update_transient'));
		add_action('load-update-core.php', array( &$this, 'delete_theme_update_transient'));
		add_action('load-themes.php', array( &$this, 'delete_theme_update_transient'));
		add_action('upgrader_process_complete', array( &$this, 'after_theme_upgrade'), 10, 2);
	}

	/**
	 * @since 1.0.0
	 * @version 1.1
	 */
	function theme_update_transient( $value ) {
		$update_data = $this->check_for_update();
		// Check if $value is an object and has response property
		if ( is_object( $value ) && isset( $value->response ) && is_array( $value->response ) ) {
			if ( $update_data ) {
				$value->response[ $this->theme_slug ] = $update_data;
			}
		} else {
			// Initialize $value as an object with response array if it doesn't exist
			$value = new stdClass();
			$value->response = array();
			if ( $update_data ) {
				$value->response[ $this->theme_slug ] = $update_data;
			}
		}
		return $value;
	}

	/**
	 * @since 1.0.0
	 * @version 1.1
	 */
	function delete_theme_update_transient() {
		delete_transient( $this->response_key );
	}

	/** Clear cached metadata after this theme is successfully upgraded. */
	function after_theme_upgrade( $upgrader, $options ) {
		if ( ! is_array( $options ) || 'theme' !== ( $options['type'] ?? '' ) || 'update' !== ( $options['action'] ?? '' ) ) {
			return;
		}
		$themes = isset( $options['themes'] ) && is_array( $options['themes'] ) ? $options['themes'] : array();
		if ( ! in_array( $this->theme_slug, $themes, true ) ) {
			return;
		}
		$this->delete_theme_update_transient();
		delete_site_transient( 'update_themes' );
		wp_clean_themes_cache( true );
	}

	/**
	 * @since 1.0.0
	 * @version 1.1
	 */
	function check_for_update() {
		if ( empty( $this->license ) || ! is_string( $this->license ) ) {
			return false;
		}
		$update_data = zeta_get_transient($this->response_key);
		if ( false === $update_data || ! is_object( $update_data ) ) {
			$api_params = array(
				'edd_action' 	=> 'get_version',
				'license' 		=> $this->license,
				'name' 			=> $this->item_name,
				'slug' 			=> $this->theme_slug,
				'author'		=> $this->author,
				'product'		=> 'zetaflix',
				// RZKStore publishes this theme on the RC channel. Without this
				// field the API falls back to stable and hides prereleases.
				'channel'		=> 'rc',
				'current_version' => $this->version,
				'url'			=> home_url()
			);
			$response = wp_remote_post($this->remote_api_url, array(
				'timeout' => 20,
				'redirection' => 0,
				'sslverify' => true,
				'headers' => array('Accept' => 'application/json'),
				'body' => $api_params
			));
			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				$data = new stdClass;
				$data->new_version = $this->version;
				zeta_set_transient( $this->response_key, $data, strtotime('+30 minutes') );
				return false;
			}
			$update_data = json_decode( wp_remote_retrieve_body( $response ) );
			if ( ! is_object( $update_data ) || empty( $update_data->new_version ) || ! isset( $update_data->package ) ) {
				$data = new stdClass;
				$data->new_version = $this->version;
				zeta_set_transient( $this->response_key, $data, strtotime('+30 minutes') );
				return false;
			}
			$package_url = wp_parse_url( $update_data->package );
			if ( ! is_array( $package_url ) || empty( $package_url['scheme'] ) || 'https' !== strtolower( $package_url['scheme'] ) || empty( $package_url['host'] ) ) {
				return false;
			}
			if ( isset( $update_data->sections ) ) {
				$update_data->sections = maybe_unserialize( $update_data->sections );
			}
			zeta_set_transient( $this->response_key, $update_data, strtotime('+12 hours') );
		}
		if ( ! isset( $update_data->new_version ) || version_compare( $this->version, $update_data->new_version, '>=' ) ) {
			return false;
		}
		if ( empty( $update_data->package ) ) {
			return false;
		}
		return (array) $update_data ;
	}
}
