<?php
/**
 * Omegadb Diagnostics tab template.
 *
 * Displays Omegadb/environment versions, cache status, WP-Cron status,
 * required capabilities, and provider connection status.
 */
if (!defined('ABSPATH')) exit;

$cache_dir = defined('OMEGADB_CACHE_DIR') ? OMEGADB_CACHE_DIR : get_parent_theme_file_path('/inc/core/omgdb/cache');
$cache_exists = is_dir($cache_dir);
$cache_writable = $cache_exists && wp_is_writable($cache_dir);
$cache_files = 0;
if ($cache_exists) {
    $glob = glob(trailingslashit($cache_dir) . '*');
    if (is_array($glob)) {
        $cache_files = count(array_filter($glob, 'is_file'));
    }
}

$cron_disabled = defined('DISABLE_WP_CRON') && DISABLE_WP_CRON;
$caps = array(
    'manage_options' => current_user_can('manage_options'),
    'edit_posts'     => current_user_can('edit_posts'),
    'upload_files'   => current_user_can('upload_files'),
);
?>
<h2><?php _z('Omegadb Diagnostics'); ?></h2>
<p><?php _z('System status, cache, cron, permissions, and provider connectivity.'); ?></p>
<table class="form-table omegadb-diagnostics-table">
    <tbody>
        <tr>
            <th scope="row"><?php _z('Omegadb Version'); ?></th>
            <td><code><?php echo esc_html(defined('OMGDB_VERSION') ? OMGDB_VERSION : 'unknown'); ?></code></td>
        </tr>
        <tr>
            <th scope="row"><?php _z('Theme / WordPress / PHP'); ?></th>
            <td>
                <code>ZetaFlix <?php echo esc_html(defined('ZETA_VERSION') ? ZETA_VERSION : 'unknown'); ?></code> &middot;
                <code>WP <?php echo esc_html(get_bloginfo('version')); ?></code> &middot;
                <code>PHP <?php echo esc_html(PHP_VERSION); ?></code>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _z('Cache Directory'); ?></th>
            <td>
                <?php if ($cache_writable) : ?>
                    <span class="omegadb-diag-ok"><?php _z('Writable'); ?></span>
                <?php elseif ($cache_exists) : ?>
                    <span class="omegadb-diag-warn"><?php _z('Not writable'); ?></span>
                <?php else : ?>
                    <span class="omegadb-diag-warn"><?php _z('Directory not found'); ?></span>
                <?php endif; ?>
                &mdash; <code><?php echo esc_html($cache_dir); ?></code>
                (<?php echo esc_html(sprintf(__z('%d cached files'), $cache_files)); ?>)
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _z('WP-Cron'); ?></th>
            <td>
                <?php if ($cron_disabled) : ?>
                    <span class="omegadb-diag-warn"><?php _z('Disabled (DISABLE_WP_CRON is true)'); ?></span>
                <?php else : ?>
                    <span class="omegadb-diag-ok"><?php _z('Enabled'); ?></span>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _z('Permissions'); ?></th>
            <td>
                <?php foreach ($caps as $cap => $allowed) : ?>
                    <code><?php echo esc_html($cap); ?></code>:
                    <strong><?php echo $allowed ? esc_html(__z('OK')) : esc_html(__z('Missing')); ?></strong>
                    &nbsp;
                <?php endforeach; ?>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _z('Provider Connections'); ?></th>
            <td>
                <p><?php _z('Use the "Check connections" button in the General tab to test TMDb and Omegadb without exposing saved keys.'); ?></p>
            </td>
        </tr>
    </tbody>
</table>
