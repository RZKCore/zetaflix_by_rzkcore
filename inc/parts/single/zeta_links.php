<?php
$scheme = zeta_get_option('zt_color_scheme');
switch($scheme){
	case "blue":
		$primary = "#0097ff";
		break;
	case "green":
		$primary = "#25bd02";
		break;
	case "pink":
		$primary = "#f732cd";
		break;
	case "orange":
		$primary = "#ff7800";
		break;
	case "yellow":
		$primary = "#e3b909";
		break;
    default:
        $primary = "#b60108";
        break;
}
?>
<?php 
$bnme = get_option('blogname');
$logo = zeta_compose_image_option('headlogo');
$logo = ($logo) ? $logo : ZETA_URI."/assets/img/logo.png";
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

    <head>
		<meta content="text/html; charset=UTF-8" http-equiv="Content-Type">
        <meta charset="<?php bloginfo('charset'); ?>" />
        <meta name="robots" content="noindex, follow">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0">
        <title><?php echo wp_kses_post($titl); ?></title>
		  <link rel="stylesheet" href="<?php echo ZETA_URI,'/assets/css/main.link.css'; ?>" />
		  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
        <script type='text/javascript'>
            var Link = <?php echo $json; ?>;
        </script>
        <?php if($ganl){ ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $ganl; ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo $ganl; ?>');
        </script>
        <?php } ?>
        <style type='text/css'>
            :root {
                --main-color:<?php echo $clor; ?>;
            }
            .wait-done a {
                background-color: <?php echo $primary;?>
            }
        </style>
    </head>
<body>
    <div class="link-redirector">
        <div class="wrapper">
            <div class="redirector-heading">
                <img src="<?php echo $logo;?>" alt="<?php echo $bnme;?>"/>
            </div>
            <?php if($adst) echo "<div class='ads top'>{$adst}</div>"; ?>
            <div class="redirector-body">
                <h3 class="redirect-msg"><?php echo sprintf( __z('You are going to %s'), "<strong>".$domn."</strong>"); ?></h3>
                <div class="wait-done">
                    <a href="<?php echo $murl; ?>"><?php _z('Continue');?></a>
                  <a href="<?php echo $prml; ?>" class="prev-lnk"><?php echo $titl; ?></a>
                </div>
                <span class="wait-msg"><?php _z('Please wait until time runs out.');?></span>
                <div id="countdown"></div>
                <script type="text/javascript" charset="utf-8">
                    jQuery(document).ready(function ($) {
                    var countdown = $("#countdown").countdown360({
                        strokeWidth: 4, 
                        radius: 60,
                        seconds: <?php echo $time; ?>,
                        fontColor: '#FFFFFF',
                        fillStyle: "#1a1a1a",   
                        strokeStyle: "<?php echo $primary;?>",
                        fontSize: 40,
                        autostart: true,
                        smooth: true, 
                        onComplete: function () { 
                            $('.wait-done').fadeIn();
                            $('.wait-msg').hide();
                            $('#countdown').hide();
                            }
                    });
                    countdown.start();
                    });
                </script>
            </div>
            <?php if($adsb) echo "<div class='ads bottom'>{$adsb}</div>"; ?>
            <div class="redirector-foot">
            </div>
        </div>
    </div>
<script src="<?php echo ZETA_URI,'/assets/js/countdown.js'; ?>" type="text/javascript" charset="utf-8"></script>
</body>
</html>
