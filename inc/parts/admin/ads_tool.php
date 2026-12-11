<div class="wrap zetaads">
    <h1><?php _e('Ad code manager', 'zetaflix'); ?></h1>
    <div id="ad-manage-codes" class="updated hidden">
        <p><strong><?php _e('Settings saved.', 'zetaflix'); ?></strong></p>
    </div>
    <nav class="menu">
        <ul id="zetaadmenu" class="items">
            <li data-tab="integrations" class="nav-tab nav-tab-active"><?php _e('Code integrations', 'zetaflix'); ?></li>
            <li data-tab="homepage" class="nav-tab"><?php _e('Homepage', 'zetaflix'); ?></li>
            <li data-tab="singlepost" class="nav-tab"><?php _e('Single Post', 'zetaflix'); ?></li>
			<li data-tab="archives" class="nav-tab"><?php _e('Archives', 'zetaflix'); ?></li>
            <li data-tab="videoplayer" class="nav-tab"><?php _e('Video Player', 'zetaflix'); ?></li>
            <li data-tab="linksmodule" class="nav-tab"><?php _e('Links redirection', 'zetaflix'); ?></li>
        </ul>
    </nav>

    <form id="zetaadmanage">
        <div id="zetaad-integrations" class="tab-content on">
            <h3><?php _e('Header code integration', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_header_code', $headcode); ?>
            <p><?php _e('Enter the code which you need to place before closing tag. (ex: Google Webmaster Tools verification, Bing Webmaster Center, BuySellAds Script, Alexa verification etc.)', 'zetaflix'); ?></p>
            <hr>
            <h3><?php _e('Footer code integration', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_footer_code', $footcode); ?>
            <p><?php _e('Enter the codes which you need to place in your footer. (ex: Google Analytics, Clicky, STATCOUNTER, Woopra, Histats, etc.)', 'zetaflix'); ?></p>
        </div>

        <div id="zetaad-homepage" class="tab-content">
            <?php $this->select('_zetaflix_adhome_show', $adhomeshw, array('guest' => __z('Guests only'), 'reg' => __z('Registered users only'), 'all' => __z('All users')), 'all'); ?>

            <h3><?php _z('Homepage Search > Ad Block Top [Desktop]'); ?></h3>
            <?php $this->textarea('_zetaflix_adhomesrch', $adhmsrcdk, __z('Use HTML code')); ?>
            <h3><?php _z('Homepage Search > Ad Block Top [Mobile]'); ?></h3>
            <?php $this->textarea('_zetaflix_adhomesrch_mobile', $adhmsrcmb, __z('Use HTML code')); ?>
            <p><?php _z('This is an optional field'); ?></p>
			<hr>
            <h3><?php _z('Homepage Search > Ad Block Bottom [Desktop]'); ?></h3>
            <?php $this->textarea('_zetaflix_adhomesrch2', $adhmsrcdk2, __z('Use HTML code')); ?>
            <h3><?php _z('Homepage Search > Ad Block Bottom [Mobile]'); ?></h3>
            <?php $this->textarea('_zetaflix_adhomesrch2_mobile', $adhmsrcmb2, __z('Use HTML code')); ?>
            <p><?php _z('This is an optional field'); ?></p>
			<hr>
            
            <h3><?php _e('Homepage > Ad Block #1 [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome', $adhomedk, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Homepage > Ad Block #1 [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome_mobile', $adhomemb, __('Use HTML code', 'zetaflix')); ?>
			<hr>
            <h3><?php _e('Homepage > Ad Block #2 [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome2', $adhomedk2, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Homepage > Ad Block #2 [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome2_mobile', $adhomemb2, __('Use HTML code', 'zetaflix')); ?>
			<hr>
            <h3><?php _e('Homepage > Ad Block #3 [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome3', $adhomedk3, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Homepage > Ad Block #3 [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adhome3_mobile', $adhomemb3, __('Use HTML code', 'zetaflix')); ?>
        </div>

        <div id="zetaad-singlepost" class="tab-content">
            <?php $this->select('_zetaflix_adsingle_show', $adsingshw, array('guest' => __z('Guests only'), 'reg' => __z('Registered users only'), 'all' => __z('All users')), 'all'); ?>
            <h3><?php _e('Single > Ad Block - Top [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle2', $adsingdk2, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Single > Ad Block - Top [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle2_mobile', $adsingmb2, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
            <h3><?php _e('Single > Ad Block - Middle [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle', $adsingdk, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Single > Ad Block - Middle [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle_mobile', $adsingmb, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
            <h3><?php _e('Single > Ad Block - Bottom [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle3', $adsingdk3, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Single > Ad Block - Bottom [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adsingle3_mobile', $adsingmb3, __('Use HTML code', 'zetaflix')); ?>
        </div>
		
        <div id="zetaad-archives" class="tab-content">
            <?php $this->select('_zetaflix_adarchive_show', $adarchshw, array('guest' => __z('Guests only'), 'reg' => __z('Registered users only'), 'all' => __z('All users')), 'all'); ?>
            <h3><?php _e('Archive > Ad Block - Top [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adarchive', $adarchdk, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Archive > Ad Block - Top [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adarchive_mobile', $adarchmb, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
            <h3><?php _e('Archive > Ad Block - Bottom [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adarchive2', $adarchdk2, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Archive > Ad Block - Bottom [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adarchive2_mobile', $adarchmb2, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
        </div>

        <div id="zetaad-videoplayer" class="tab-content">
            <?php $this->select('_zetaflix_adplayer_show', $adplayshw, array('guest' => __z('Guests only'), 'reg' => __z('Registered users only'), 'all' => __z('All users')), 'all'); ?>
            <h3><?php _e('Video Player > Ad Block #1 [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adplayer', $adplaydk, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Video Player > Ad Block #1 [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adplayer_mobile', $adplaymb, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
        </div>
        <div id="zetaad-linksmodule" class="tab-content">
            <?php $this->select('_zetaflix_adlink_show', $adlinkshw, array('guest' => __z('Guests only'), 'reg' => __z('Registered users only'), 'all' => __z('All users')), 'all'); ?>
            <h3><?php _e('Links > Ad Block - Top [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adlinktop', $adlinktd, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Links > Ad Block - Top [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adlinktop_mobile', $adlinktm, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
            <hr>
            <h3><?php _e('Links > Ad Block - Bottom [Desktop]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adlinkbottom', $adlinkbd, __('Use HTML code', 'zetaflix')); ?>
            <h3><?php _e('Links > Ad Block - Bottom [Mobile]', 'zetaflix'); ?></h3>
            <?php $this->textarea('_zetaflix_adlinkbottom_mobile', $adlinkbm, __('Use HTML code', 'zetaflix')); ?>
            <p><?php _e('This is an optional field', 'zetaflix'); ?></p>
        </div>
        <hr>
        <div class="control">
            <input id="zetaadsavebutton" type="submit" class="button button-primary" data-text="<?php _e('Save changes', 'zetaflix'); ?>" value="<?php _e('Save changes', 'zetaflix'); ?>">
            <input type="hidden" name="nonce" value="<?php echo $nonce; ?>">
            <input type="hidden" name="action" value="zetaadmanage">
        </div>
    </form>

</div>
