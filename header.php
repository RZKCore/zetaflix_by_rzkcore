<?php 
$home = null;
$single = null;
$archive = null;
$page = null;
$ptyp = null;
$sidebarr = null;
$homesearch_hdr = zeta_is_true('homepage_settings', 'nohdr');
$homesearch = zeta_get_option('homepage_search');
$mainpage = zeta_get_option('mainpage');
$style	= zeta_get_option('poster_style','horizontal');
$home = false;

if($homesearch && (is_front_page() || is_home() || is_page($mainpage))  || !$homesearch && is_front_page() || is_home()){

	$home = true;

}elseif(is_tax()){

	$taxonomy = true;

	$archive = true;

}elseif(is_search()){

	$search = true;

	$archive = true;

}elseif(is_page()){

	if($homesearch && !is_page($mainpage) || !$homesearch){
		$page_post = array(true, get_the_id());

		$page1 = zeta_get_option('pageratings');

		$page2 = zeta_get_option('pagetopimdb');

		$page3 = zeta_get_option('pagetrending');

		if(is_page(array($page1,$page2,$page3))){

			$archive = true;

		}

		$page = true;
	}

}elseif(is_archive()){	

	$ptyp = get_queried_object()->name;

	if($homesearch && !is_page($mainpage) || !$homesearch){
	$page = true;
	}
	
	switch ($ptyp){

		case 'movies':
		case 'tvshows':

			$archive = true;
			break;

		case 'requests':

			$style = 'vertical';
			break;

		case 'episodes':

			$archive = true;
			$style	= zeta_get_option('poster_style_ep','horizontal');
			break;
			
		case 'seasons':		
			$archive = true;
			$style = zeta_get_option('poster_style_ss', 'vertical');
			break;

	}



}elseif(is_singular()){

	$ptyp = get_queried_object()->post_type;

	$single = true;

	$blog_post = (isset($ptyp) == 'post') ? array(true, get_the_id()) : false;	

	
}


$hcod = get_option('_zetaflix_header_code');

$account = zeta_get_option('pageaccount');


$style2 = zeta_get_option('similar_style','vertical');
$style2 = apply_filters('body_class_style2', $style2);

$style = (isset($single)) ? (($style2 != 'vertical') ? $style : $style2) : $style;


$style = apply_filters('body_class_style', $style);
$style = (get_query_var('is_archive_genres')) ? 'horizontal' : $style;


$rtlon = (is_rtl()) ? true : false;
$homepage = ($home == true && !get_query_var('is_archive_genres')) ? 'home' : null;
$loggedin = (is_user_logged_in()) ? 'loggedin' : 'guest';

$search_style = zeta_get_option('search_style', 'default');
$search_bar_style = zeta_get_option('search_bar_style', 'fullw');
$search_bar_size = (isset($search_bar_style) && $search_bar_style === 'fulls') ? true : null;
$search_bar_style = (isset($search_bar_style) && $search_bar_style === 'fulls') ? 'fullw' : $search_bar_style;

$sidebarr = zeta_get_option('sidebar_display');
$width = zeta_get_option('full_width');

$rtl = ($rtlon == true || isset($_GET['rtl']) && $_GET['rtl'] == 'on') ? ' rtl-on' : '';
$rtld = ($rtlon == true || isset($_GET['rtl']) && $_GET['rtl'] == 'on') ? 'dir="rtl"' : '';

$sidebar_pos = (zeta_get_option('sidebar_position', 'right') == 'left') ? 'sb-l' : 'sb-r';
$sidebar = check_sidebar($sidebarr, $home, $archive, array($single, $ptyp), $page);
$sidebar = apply_filters('body_class_sidebar', $sidebar);
$sliderr = zeta_get_option('slidershow');

$page = (isset($page) && $page == true || get_query_var('is_archive_genres')) ? 'page' : NULL;

$splashscreen = zeta_get_option('splashscreen');
$splash = zeta_get_option('watch_splash');
$playfake = zeta_get_option('playfake');

$watch = '';



$slider = (isset($sliderr) != true) ? 'no-slider' : NULL;

$slider = (isset($home)) ? $slider : NULL;

$body_width = (isset($width) == true) ? 'full-w' : 'fix-w';
$body_width = apply_filters('body_class_width', $body_width);

$single = (isset($single) == true) ? 'single' : NULL;

$archive = ( get_query_var('is_archive_genres') || isset($archive) == true || isset($taxonomy) == true || isset($search) == true || is_page() && !$homesearch || $homesearch && is_page() && get_the_id() != $mainpage ) ? 'archive' : NULL;


$bnme = get_option('blogname');
$blogpage = zeta_get_option('pageblog');
$blog = (get_the_id() === $blogpage || (isset($ptyp) && $ptyp == 'post')) ? 'blog' : null; 
$blogtax = (is_tag() || is_category()) ? 'blogtax' : null; 
$display = zeta_get_option('pageaccount_display');
$searchbar_style = zeta_get_option('search_bar_style', 'fullw');
$fvic = zeta_compose_image_option('favicon');
$logo = zeta_compose_image_option('headlogo');
$logo = ($logo) ? "<img src='{$logo}' alt='{$bnme}'/>" : "<img src='".ZETA_URI."/assets/img/logo.png' alt='{$bnme}'/>";
$hmpgsrch = ($homesearch == true && is_home() && !get_query_var('is_archive_genres')) ? 'hmpg-srch' : '';
$hmpgsrchbg = ($homesearch == true && is_home() && !get_query_var('is_archive_genres')) ? ( ($bg = zeta_get_option('homepage_bg')) ? 'hmpg-srch-bg' : '' ) : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>" />
<?php if(isset($toic)) echo "<link rel='apple-touch-icon' href='{$toic}'/>\n"; ?>
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="mobile-web-app-capable" content="yes">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<?php zetaflix_meta_theme_color(isset($styl)); ?>
<?php if($fvic) echo "<link rel='shortcut icon' href='{$fvic}' type='image/x-icon' />\n"; ?>
<?php get_template_part('inc/zeta_seo'); ?>
<?php if($single == true) { zeta_facebook_image("w780", $post->ID); } ?>
<?php wp_head();?>
<?php echo stripslashes($hcod); ?>

</head>
<body class="<?php echo $sidebar_pos; ?> <?php echo $body_width;?> <?php echo $rtl;?> <?php echo $hmpgsrch;?> <?php echo $hmpgsrchbg;?>" <?php echo $rtld;?>>
<?php if($homesearch && (is_home() && $homesearch_hdr != true || !is_home() ) || !$homesearch){?>
  <header id="header">
    <div class="topbar">
      <div class="wrapper">
        <div class="tb-left">
          <a class="mobile-control"><i class="fas fa-bars"></i></a>
          <div class="logo">
            <a href="<?php echo apply_filters('site_logo_url', home_url());?>"><?php echo $logo;?></a>
          </div>
		  <?php wp_nav_menu(array('walker' => new Zeta_Walker_Nav_Menu(), 'theme_location'=>'header','menu_class'=>'main-menu', 'container'=>false, 'fallback_cb'=>false)); ?>
        </div>
        <div class="tb-right">
		<?php if($homesearch && !is_home() || !$homesearch){?>
          <div class="search-wrap">
            <span class="search-btn"><i class="fas fa-search"></i></span>
          </div>
		<?php }?>
          <div class="user-wrap">
			<?php zeta_user_menu($account, $loggedin);?>
          </div>
        </div>
      </div>
    </div>
	<?php if($homesearch && !is_home() || !$homesearch){
		?>
    <div class="search-box <?php echo $search_bar_style;?> <?php echo $search_style;?>">
      <form method="get" id="searchform" action="<?php echo esc_url(home_url()); ?>">
        <input type="text" class="main-search" data-form="searchform" placeholder="<?php _z('Search...');?>" name="s" id="s" value="<?php echo get_search_query(); ?>" autocomplete="off" data-screen="<?php echo (isset($search_bar_size)) ? 'fulls' : '' ?>">
		<?php echo ($searchbar_style === 'fullw' || $searchbar_style === 'fulls') ? '<a class="search-close-btn"><i class="fa-solid fa-xmark"></i></a>' : null;?>
      </form>
      <div class="search-results hz"></div>
    </div>
	<?php }?>
  </header>
<?php }?>
<div id="search-content" class="main-content <?php echo $sidebar;?> <?php echo $style;?> <?php echo $homepage;?> <?php echo $slider;?> <?php echo $single;?> <?php echo isset($play);?> <?php echo $watch;?> <?php echo $page;?> <?php echo $archive;?> <?php echo $blog;?> <?php echo $blogtax;?>" style="display: none;">
	<div class="wrapper">
		<main>
			<div class="display-page-heading">
				<h3>Search Results</h3>
			</div>
			<div class="display-page result">
				<div class="page-body">
					<div class="clearfix"></div>
				</div>
				<div class="page-nav">
					<div class="pagination"></div>
				</div>
			</div>
			<div class="clearfix"></div>
		</main>
	</div>
</div>

<?php if( isset($sliderr) && ( $homesearch && !is_home() && !is_front_page() && is_page($mainpage) || !$homesearch && (is_home() || is_front_page())  )  ) include_once get_parent_theme_file_path('/inc/parts/modules/main-slider.php');?>
<?php echo compose_page_heading(isset($page_post), isset($blog_post));?>
<div id="main-content" class="main-content <?php echo $sidebar;?> <?php echo $style;?> <?php echo $homepage;?> <?php echo $slider;?> <?php echo $single;?> <?php echo isset($play);?> <?php echo $watch;?> <?php echo $page;?> <?php echo $archive;?> <?php echo $blog;?> <?php echo $blogtax;?>">
<div class="wrapper">