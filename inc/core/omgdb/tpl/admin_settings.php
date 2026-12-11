<div class="wrap omegadb-settings">
    <nav class="omgdb-menu">
        <ul id="omgdb-nav-settings" class="items">
            <li id="settab-general" data-tab="general" class="nav-tab nav-tab-active"><?php _z('General'); ?></li>
            <li id="settab-featimg" data-tab="featimg" class="nav-tab"><?php _z('Featured Image'); ?></li>
            <li id="settab-titles" data-tab="titles" class="nav-tab"><?php _z('Titles and Content'); ?></li>
            <li id="settab-permalinks" data-tab="permalinks" class="nav-tab"><?php _z('Permalink Names'); ?></li>
            <li id="settab-updater" data-tab="updater" class="nav-tab"><?php _z('Meta Updater'); ?></li>
            <li id="settab-requests" data-tab="requests" class="nav-tab"><?php _z('Requests'); ?></li>
            <li id="settab-advanced" data-tab="advanced" class="nav-tab"><?php _z('Advanced'); ?></li>
            <li id="settab-diagnostics" data-tab="diagnostics" class="nav-tab"><?php _z('Diagnostics'); ?></li>
        </ul>
    </nav>
    <?php 
	if(empty($this->get_option('omegadb'))){ ?>
    <div class="notice notice-info is-dismissible">
        <p><?php _z('Register on our platform to obtain an API key'); ?> <a href="<?php echo OMEGADB_HOME; ?>" target="_blank"><strong><?php _z('Click here'); ?></strong></a></p>
        <button type="button" class="notice-dismiss">
            <span class="screen-reader-text"></span>
        </button>
    </div>
    <?php } ?>
    <?php if(empty($this->get_option('themoviedb'))){ ?>
    <div class="notice notice-info is-dismissible">
        <p><?php _z('Get API Key (v3 auth) for Themoviedb'); ?> <a href="https://www.themoviedb.org/settings/api" target="_blank"><strong><?php _z('Click here'); ?></strong></a></p>
        <button type="button" class="notice-dismiss">
            <span class="screen-reader-text"></span>
        </button>
    </div>
    <?php } ?>
    <form id="omegadb-settings">
        <div id="omgdb-setting-general" class="tab-content on">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_general.php'); ?>
        </div>
        <div id="omgdb-setting-featimg" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_featimg.php'); ?>
        </div>
        <div id="omgdb-setting-titles" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_titles.php'); ?>
        </div>
        <div id="omgdb-setting-permalinks" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_permalinks.php'); ?>
        </div>
        <div id="omgdb-setting-updater" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_updater.php'); ?>
        </div>
        <div id="omgdb-setting-requests" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_requests.php'); ?>
        </div>
        <div id="omgdb-setting-advanced" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_advanced.php'); ?>
        </div>
        <div id="omgdb-setting-diagnostics" class="tab-content">
            <?php require_once get_parent_theme_file_path('/inc/core/omgdb/tpl/form_setting_diagnostics.php'); ?>
        </div>
        <hr>
        <p>
            <input type="hidden" name="action" value="omegadb_savesetting">
            <input type="hidden" name="cnonce" value="<?php echo wp_create_nonce('omegadb-save-settings'); ?>">
            <input type="submit" class="button button-primary" value="<?php _z('Save Changes'); ?>" id="omgdbbtn-savesettings">
            <a href="<?php echo esc_url(wp_nonce_url(get_admin_url(get_current_blog_id(),'admin-ajax.php?action=omegadb_clean_cache'),'omegadb-admin-actions','_ajax_nonce')); ?>" class="button button-secundary"><?php _z('Delete cache'); ?></a>
            <span id="omgdbssrespnc"></span>
        </p>
    </form>
</div>
<script>
jQuery(function($){
    $('#omegadb-test-connections').on('click', function(){
        var button = $(this), results = $('#omegadb-connection-results');
        button.prop('disabled', true);
        results.empty().append($('<p>').text('<?php echo esc_js(__z('Checking providers…')); ?>'));
        $.ajax({url: omegadb.ajaxurl, type: 'POST', dataType: 'json', data: {action: 'omegadb_test_connections'}})
            .done(function(response){
                results.empty();
                if(response && response.success && response.data && response.data.connections){
                    $.each(response.data.connections, function(key, item){
                        var row = $('<p>').addClass('omegadb-connection-' + item.status).text(item.label + ': ' + item.message);
                        results.append(row);
                    });
                }else{
                    results.append($('<p>').text('<?php echo esc_js(__z('Could not complete the connection check.')); ?>'));
                }
            })
            .fail(function(){results.empty().append($('<p>').text('<?php echo esc_js(__z('Could not reach the server.')); ?>'));})
            .always(function(){button.prop('disabled', false);});
    });
});
</script>
