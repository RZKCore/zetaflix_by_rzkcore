<?php 

$account = zeta_get_option('pageaccount');
$theme = zeta_get_option('theme_color', 'preset');
if($theme == 'preset') {
	switch($scheme){
		case "blue":
			$primary = "#0097ff";
			$secondary = "#004fa9";
			break;
		case "green":
			$primary = "#25bd02";
			$secondary = "#1b9100";
			break;
		case "pink":
			$primary = "#f732cd";
			$secondary = "#b90b94";
			break;
		case "orange":
			$primary = "#ff7800";
			$secondary = "#d16200";
			break;
		case "yellow":
			$primary = "#e3b909";
			$secondary = "#c49e00";
			break;
		default: 
			$primary = '#ff0000';
			$secondary = '#a90000';
	}
}else{
	$primary = zeta_get_option('zt_color1_hex', '#ff0000');
	$secondary = zeta_get_option('zt_color2_hex', '#a90000');
}
?>
<style type="text/css">
<?php if($scheme){?>

<?php if((is_page($account))){?>

a:hover {
	color: <?php echo color($primary, "0.75");?>!important;
}
<?php } ?>
*::-moz-selection {
    background-color: <?php echo color($primary, "0.65");?>!important;
	color: #fff;
}
::-moz-selection {
    background-color: <?php echo color($primary, "0.65");?>!important;
	color: #fff;
}
::selection {
    background-color: <?php echo color($primary, "0.65");?>!important;
	color: #fff;
}
.module-title a:hover,
.main-menu li a:hover,
.search-btn.active,
a:hover, 
.module-title a:hover, 
.main-menu li a:hover, 
.search-btn.active,
.results-list li:hover .result-item-row .result-title,
.info-user .user-edit,
.zt-report-form fieldset .field-desc.mini,
.related-item:hover>.related-data .data-imdb i,
.user-menu li a:hover,
.genre-list li a:hover, .genre-list li a:hover .g-icon svg,
.genre-list li a:hover>.g-total,
.display-page-heading .heading-submenu li a:hover,
.icons-gallery .gallery-images .image-icon.active:after,
a:hover{
	color: <?php echo $primary;?>;
}
.links-table tr:hover>td a {
	color: <?php echo $primary;?>!important;
}
.sidebar-title span:before,
.form_zt_user fieldset input[type=submit],
.requests .display-item .info-box .get_content_omegadb
 {
	background-color: <?php echo $primary;?>;
}
.form_zt_user fieldset input[type=submit]:hover {
	background-color: <?php echo $secondary;?>;
}
.contact input[type=submit] {
	background-color: <?php echo $primary;?>;
	border-color: <?php echo $primary;?>;
}
.contact input[type=submit]:hover {
	background-color: <?php echo color($primary, "0.55");?>;
	border-color: <?php echo $primary;?>;
}
.btnBtn,
#profile-settings .settings-menu li a.active,
.control .send_links,
.homesearch-search .search-box .homesearch-button,
.homesearch-search .search-btn:hover {
	background-color: <?php echo $primary;?>;
	border-color: <?php echo $primary;?>;
}
.homesearch-search .search-box .homesearch-button:hover,
.homesearch-search .search-btn,
.top-list li:hover>.top-item .top-item-right .top-row .top-view a .top-watch-btn {
	background-color: <?php echo $secondary;?>;
	border-color: <?php echo $secondary;?>;	
}
.featured-menu li a.active,
.player-display .preplayer .ldng,
.top-txt,
.footer-links-list li a:hover,
.requests .discover .fixbox .box form button.filter span.fa-spin {
	color: <?php echo $primary;?>!important;
}

.featured-menu li a.active,
.control .add_row {
	border-color: <?php echo $primary;?>!important;
	background-color: <?php echo color($primary, "0.15");?>!important;
	color: <?php echo $primary;?>!important;
}
.control .add_row:hover {
	background-color: <?php echo color($primary, "0.35");?>!important;
}
.play-lists li.active a{
	color: <?php echo $primary;?>!important;
	border-color: <?php echo $primary;?>!important;
	background-color: <?php echo $primary;?>!important;
}
.user-avatar,
.results-list .result-view-more a,
#guest-modal .modal-body fieldset.submit input,
.profile-info .info-avatar .avatar-edit,
#profile-links .pending a i,
.edit-field input[type=submit],
.play-lists li.active a,
.zt-report-form fieldset label.selected, 
.comments-form .form-submit .field-btn-submit,
.top-list-nav li.active:before,
.top-rank,
.icons-buttons input[type=submit]:hover, .icons-buttons button:hover,
.links-tabs li.active a,
.content-trailer .btn-trailer, 
.btn-fake,
.top-dt,
.top-imdb-list .display-item:hover,
.item-desc .item-quality, .item-desc .item-language,
.pagination .current,
.footer-socials a:hover>.socials-icon,
.form_zt_user fieldset input[type=submit],
.post-more,
.post-terms .terms-tags li a:hover,
.requests nav #discoverclic, 
.requests nav #closediscoverclic {
	background-color: <?php echo $primary;?>
}
#guest-modal .modal-body fieldset.submit input:hover,
.results-list .result-view-more a:hover,
.profile-info .info-avatar .avatar-edit:hover,
#profile-settings fieldset input[type=submit]:hover,
#profile-links .pending a:hover>i,
.profile-page .load_more:hover,
.zt-report-form fieldset label.selected:hover,
.control .send_links:hover, 
.comments-form .form-submit .field-btn-submit:hover,
.details-rating.v2 .rating-data .data-hover,
.content-trailer .btn-trailer:hover,
.btn-fake:hover,
.top-imdb-list .display-item:hover,
.form_zt_user fieldset input[type=submit]:hover,
.modal-close a:hover {
    background-color: <?php echo $secondary;?>; 
}
.info-user .user-edit,
.profile-page .profile-menu a.active:before,
.tab-page .links-table tbody .link-row-edit td h3, 
.links-table tbody .link-row-edit td h3,
.edit-field input[type=submit],
.play-lists li.active a,
.genre-list li a:hover>.g-total,
.links-tabs li.active a,
.top-imdb-list h3,
.link-not.link-opt,
.add_links_new .add_links_toggle, 
.add-links .control .add_row.new{
	border-color: <?php echo $primary;?>;
}
#profile-settings .settings-menu li a.active:before {
	border-top-color: <?php echo $primary;?>; 
}
.details-rating.v2 .rating-data .data-hover:before {
	border-color: transparent <?php echo $secondary;?> transparent transparent
}
.top-rank:before {
	border-right-color: <?php echo $primary;?>
}
.top-rank:before {
	border-left-color: <?php echo $primary;?>
}
.top-list li::before {
	background: linear-gradient(270deg, transparent 37%, <?php echo color($secondary, '0.35');?> 100%)
}
.link-not.link-opt,
.add_links_new .add_links_toggle:hover, .add-links .control .add_row.new:hover {
	background-color: <?php echo color($primary, '0.15');?>
}
.add_links_new .add_links_toggle, .add-links .control .add_row.new {
	background-color: <?php echo color($primary, '0.05');?>;
	color: 	<?php echo $primary;?>
}
.homesearch-search .search-btn {
	color: #fff;
}
.display-page-heading h3 .count {
	background: <?php echo $primary;?>;
}
.genreslist .item-desc-title {
    background-image: linear-gradient(rgba(0, 0, 0, 0), <?php echo color($primary, "0.45");?>);
}
.top-imdb-list .display-item:hover, .fix-w .vertical .top-imdb-list .display-item:hover, .fix-w .horizontal .top-imdb-list .display-item:hover {
	background: <?php echo color($primary, "0.45");?>;
}
.terms .item-box:hover {
	color: 	<?php echo $primary;?>
}
.seasons-select.active {
    background-color: <?php echo $primary;?>;
	border-color: <?php echo $primary;?>;
}
.full .episodes-list li.active {
	background-color: <?php echo $primary;?>;
    border-color: <?php echo $primary;?>;
}
.full .episodes-list li.active a:hover {
	background-color: <?php echo $primary;?>;
    border-color: <?php echo $primary;?>;
}
.episode-navigation .nav a:hover {
	background-color: <?php echo $primary;?>;
}
.episodes-list li.active a {
	background-color: <?php echo $primary;?>;
}
<?php }?>
</style>