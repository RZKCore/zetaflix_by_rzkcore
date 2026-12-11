<?php 
$homepage = zeta_get_option('mainpage');
$bname = get_option('blogname');
$bdesc = get_option('blogdescription');
$blogpage = zeta_get_option('pageblog');
$logo = zeta_compose_image_option('headlogo');
$logo = ($logo) ? "<img src='{$logo}' alt='{$bname}'/>" : "<img src='".ZETA_URI."/assets/img/logo.png' alt='{$bname}'/>";
$share = zeta_is_true('homepage_settings', 'shrbtns');
$hname = zeta_get_option('homepage_titl');
$hdesc = zeta_get_option('homepage_desc');

$ad1 = zeta_compose_ad('_zetaflix_adhomesrch', '_zetaflix_adhome');
$ad2 = zeta_compose_ad('_zetaflix_adhomesrch2', '_zetaflix_adhome');

echo ($ad1) ? '<div class="home-module module-home-ads">'.$ad1.'</div>' : false;

?>
<div class="homesearch-wrapper">
    <div class="homesearch-body<?php echo (zeta_is_true('homepage_settings', 'slhtbg') == true) ? ' slht' : null;?>">
        <div class="homesearch-search">
            <div class="search-logo">
                <a href="<?php echo apply_filters('site_logo_url', home_url());?>" alt="<?php echo $bname;?>"><?php echo $logo;?></a>
                <?php echo ($bdesc) ? '<h1 class="logo-desc">'.$bdesc.'</h1>' : '';?>
            </div>
            <div class="search-box">
                <form method="get" id="homesearchform" action="<?php echo esc_url(home_url()); ?>">
                    <input type="text" id="home-search" data-form="homesearchform" class="main-search" placeholder="<?php _z('Search...');?>" name="s" id="s" value="<?php echo get_search_query(); ?>" autocomplete="off">
                    <button type="submit" class="homesearch-button"><i class="fa-regular fa-magnifying-glass"></i></button>
                </form>
                <div class="homesearch-results hz"></div>
            </div>
            <a href="<?php echo get_permalink($homepage);?>" class="search-btn"><?php _z('Go to Homepage');?> <i class="fa-regular fa-arrow-right"></i> </a>
        </div>
        <?php if($share == true){?>
        <div class="homesearch-share">
            <?php echo zeta_social_share('', false, true);?>
        </div>
        <?php }?>
        
        <div class="homesearch-desc">
           <h3 class="heading"><?php echo ($hname) ? $hname : (($name = get_bloginfo('name')) ? $name : '' ).( ($desc = get_bloginfo('description')) ? ' - '.$desc : '' );?></h3>
            <?php echo $hdesc ;?>
        </div>
        
        <div class="clearfix"></div>
    </div>    
</div>
<?php 

    echo ($ad2) ? '<div class="home-module module-home-ads">'.$ad2.'</div>' : false;

?>