<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
**************
* @since 1.0.0
*/


class ZetaFlixCache{


    /**
     * @since 1.0.0
     * @version 1.0
     */
    private $path;
    private $pathu;
    private $time;
    private $extn;
    private $blog;
    private $sche;
    public $type;
    public $cache;
    public $transients;
    public static $cenable;
    public static $tenable;

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function __construct(){
        // Cache data
        $this->path = WP_CONTENT_DIR.'/cache/zetaflix/';
		$this->pathu = get_template_directory().'/inc/core/omgdb/cache/updater/';
        $this->extn = '.cache';
        $this->time = zeta_get_option('cachetime', 86400 );
        $this->sche = zeta_get_option('cachescheduler','daily');
        $this->blog = get_current_blog_id();
        $this->type = zeta_get_option('cachetype', 'disk');
        $this->cache = zeta_get_option('cacheon');
        self::$cenable = $this->cache;
        $this->transients = zeta_get_option('transientson');
        self::$tenable = $this->transients;
        if($this->cache || $this->transients){
            // Verify cache folder
            if(!file_exists($this->path)) {
                mkdir($this->path, 0777, true);
            }
            // Admin menu and actions..
            if(current_user_can('manage_options')){
                add_action('admin_bar_menu', array($this,'menu'), 99);
                add_action('wp_ajax_zetaflix_cache', array($this,'ajax'));
            }
            // Schedule Event
            if(!wp_next_scheduled('zetaflix_clean_cache_expires')) {
                wp_schedule_event(time(), $this->sche,'zetaflix_clean_cache_expires');
            }
            // Schedule Action
            add_action('zetaflix_clean_cache_expires',array($this,'delete_expired'));
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function __destruct(){
        return true;
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function ajax(){
        $delet = zeta_isset($_GET,'delete');
        $nonce = zeta_isset($_GET,'nonce');
        $posti = zeta_isset($_GET,'pid');
        if($nonce && wp_verify_nonce($nonce,'zetaflix_cache_nonce')){
            $gdrive = new ZetaGdrive;
            switch ($delet) {
                case 'transient':
                    $this->transient();
                    break;
                case 'transient_slider':
                    $this->transient_slider();
                    break;
                case 'transient_trending':
                    $this->transient_trending();
                    break;
                case 'transient_featured':
                    $this->transient_featured();
                    break;
                case 'transient_topimdb':
                    $this->transient_topimdb();
                    break;
                case 'transient_genres':
                    $this->transient_genres();
                    break;
                case 'transient_years':
                    $this->transient_years();
                    break;
                case 'transient_movies':
                    $this->transient_movies();
                    break;
                case 'transient_tvshows':
                    $this->transient_tvshows();
                    break;
                case 'transient_seasons':
                    $this->transient_seasons();
                    break;
                case 'transient_episodes':
                    $this->transient_episodes();
                    break;
                case 'expired':
                    $gdrive->DeleteExpired();
                    $this->delete_expired();
                    break;
                case 'all':
                    $gdrive->DeleteAll();
                    $this->delete_all();
                    $this->transient();
                    break;
                case 'updater':
                    $this->delete_updater();
					break;
                case 'post':
                    $this->delete($posti.'_postmeta');
                    $this->transient();
                    break;
            }
        }
        wp_redirect(esc_url(zeta_isset($_SERVER,'HTTP_REFERER')),302);
        exit;
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public static function menu(){
        // Get Libraries
        global $wp_admin_bar, $post;
        // Create nonce
        $nonce = wp_create_nonce('zetaflix_cache_nonce');
        // Compose Menu
        if(self::$cenable) {
            $menus[] = array(
            'id'    => 'zetaflix',
            'title' => __z('ZetaFlix Cache'),
            'href' => admin_url('themes.php?page=zetaflix'),
            'meta' => array(
                    'class'  => 'zt_zetaflix_menu'
                    ),
            );
        }
        if(self::$tenable) {
            $menus[] = array(
                'id'    => 'zetaflix-transients',
                'title' => __z('ZetaFlix Transients'),
                'href' => admin_url('themes.php?page=zetaflix'),
                'meta' => array(
                'class'  => 'zt_zetaflix_menu'
                ),
            );
        }
        if(self::$cenable) {
            if(is_single()){
                $menus[] = array(
                    'id' => 'delete-post-cache',
                    'parent' => 'zetaflix',
                    'title'  => __z('Delete cache this Entry'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=post&pid='.$post->ID.'&nonce='.$nonce)
                );
            }
            $menus[] = array(
                'id'     => 'cache-expired',
                'parent' => 'zetaflix',
                'title'  => __z('Delete cache expired'),
                'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=expired&nonce='.$nonce)
            );
            $menus[] = array(
                'id'     => 'delete-all-cache',
                'parent' => 'zetaflix',
                'title'  => __z('Delete all cache'),
                'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=all&nonce='.$nonce)
            );
        }
        if(self::$tenable) {
            if(zeta_is_set('module_transients', 'slider', true)){
                $menus[] = array(
                    'id'     => 'delete-transient-slider',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear slider transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_slider&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'trending', true)){
            $menus[] = array(
                'id'     => 'delete-transient-trending',
                'parent' => 'zetaflix-transients',
                'title'  => __z('Clear trending transients'),
                'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_trending&nonce='.$nonce)
            );
            }
            if(zeta_is_set('module_transients', 'featured', true)){
                $menus[] = array(
                    'id'     => 'delete-transient-featured',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear featured transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_featured&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'genres', true)){
                $menus[] = array(
                    'id'     => 'delete-transient-genres',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear genres transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_genres&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'topimdb', true)){
                $menus[] = array(
                    'id'     => 'delete-transient-topidmb',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear topidmb transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_topimdb&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'topimdb', true)){
                $menus[] = array(
                    'id'     => 'delete-transient-topimdb',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear years transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_years&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'movies')){
                $menus[] = array(
                    'id'     => 'delete-transient-movies',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear movies transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_movies&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'tvshows')){
                $menus[] = array(
                    'id'     => 'delete-transient-tvshows',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear tvshows transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_tvshows&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'seasons')){
                $menus[] = array(
                    'id'     => 'delete-transient-seasons',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear tvshows > seasons transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_seasons&nonce='.$nonce)
                );
            }
            if(zeta_is_set('module_transients', 'episodes')){
                $menus[] = array(
                    'id'     => 'delete-transient-episodes',
                    'parent' => 'zetaflix-transients',
                    'title'  => __z('Clear tvshows > episodes transients'),
                    'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient_episodes&nonce='.$nonce)
                );
            }
            $menus[] = array(
                'id'     => 'delete-transient',
                'parent' => 'zetaflix-transients',
                'title'  => __z('Clear all transient options'),
                'href'   => admin_url('admin-ajax.php?action=zetaflix_cache&delete=transient&nonce='.$nonce)
            );
        }
        foreach(apply_filters('zetaflix_cache_menu',$menus) as $menu ){
            $wp_admin_bar->add_menu($menu);
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function transient(){
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_%\")");
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_slider(){
        delete_transient('zetaflix_transient_home_slider');
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_featured(){
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_home\_featured_%\")");

    }

    /**
     * @since 1.2.3
     * @version 1.0
     */
    public function transient_trending(){
        delete_transient('zetaflix_transient_home_trending');
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_genres(){
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_home\_genres_%\")");
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_years(){
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_home\_years_%\")");
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_topimdb(){
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_home\_top_%\")");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE `option_name` LIKE (\"%\_transient\_page\_top_%\")");

    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_movies(){
        delete_transient('zetaflix_transient_home_movies');
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_tvshows(){
        delete_transient('zetaflix_transient_home_tvshows');
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_seasons(){
        delete_transient('zetaflix_transient_home_seasons');
    }

    /**
     * @since 1.1.3
     * @version 1.0
     */
    public function transient_episodes(){
        delete_transient('zetaflix_transient_home_episodes');
    }
    

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function get($label){        
        if($this->type == 'database'){
            return $this->is($label);
        }else{
            if($this->is($label)){
                return file_get_contents($this->path.$this->safename($label).$this->extn);
            }
        }           
		return false;
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function set($label, $data){
        if($this->type == 'database'){
            zeta_set_transient($label, $data, 12 * $this->time);
        }else{
            $data = serialize($data);
            file_put_contents($this->path.$this->safename($label).$this->extn, $data);
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function is($label){
        if($this->type == 'database'){
            $data = zeta_get_transient($label);
            if ($data !== false && !empty($data)) {
                return zeta_get_transient($label);
            }
        }else{
            $filename = $this->path.$this->safename($label).$this->extn;
            if(file_exists($filename) && (filemtime($filename) + $this->time >= time())) return true;
        }
		return false;
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function delete($label){
        if($this->type == 'database'){
            delete_transient($label);
        }else{
            $file = $this->path.$this->safename($label).$this->extn;
            if(file_exists($file)) unlink($file);
        }
        return false;
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function delete_expired(){
        if($this->type == 'database'){
            global $wpdb;
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%_postmeta' AND option_name IN (SELECT REPLACE(option_name, '_transient_', '_transient_timeout_') FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%_postmeta' AND option_value < UNIX_TIMESTAMP())");
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%_postmeta' AND option_value < UNIX_TIMESTAMP()");
        }else{
            foreach(glob("{$this->path}/*{$this->extn}") as $file){
                if(is_file($file) && (filemtime($file) + $this->time <= time())) unlink($file);
            }
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function delete_all(){
        if($this->type == 'database'){
            global $wpdb;
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%_postmeta'");
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%_postmeta'");
        }else{
            foreach(glob("{$this->path}/*{$this->extn}") as $file){
                if(is_file($file)) unlink($file);
            }
        }
    }
	
    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function delete_updater(){
        foreach(glob("{$this->pathu}/*") as $file){
            if(is_file($file)) unlink($file);
        }
    }

    /**
     * @since 1.0.0
     * @version 1.0
     */
    public function safename($label){
        return md5($label);
    }
}

new ZetaFlixCache;
