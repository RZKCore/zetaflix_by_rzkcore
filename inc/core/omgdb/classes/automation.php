<?php
/**
 * Omegadb Configurable Automation
 *
 * Disabled by default. Runs scheduled imports via WP-Cron only when explicitly enabled.
 */
if (!defined('ABSPATH')) exit;

if (!class_exists('OmegadbAutomation')) {
    class OmegadbAutomation {

        const SETTINGS_KEY = '_omegadb_automation_settings';
        const STATE_KEY    = '_omegadb_automation_state';
        const CRON_HOOK    = 'omegadb_scheduled_import';

        public function __construct() {
            add_action(self::CRON_HOOK, array($this, 'run_scheduled'));
            add_action('wp_ajax_omegadb_automation_status', array($this, 'ajax_status'));
            add_action('wp_ajax_omegadb_automation_run_now', array($this, 'ajax_run_now'));
        }

        public static function get_settings() {
            $defaults = array(
                'enabled'     => false,
                'interval'    => 'hourly',
                'batch_limit' => 5,
            );
            $saved = get_option(self::SETTINGS_KEY, array());
            return wp_parse_args(is_array($saved) ? $saved : array(), $defaults);
        }

        public static function sync_schedule() {
            $settings = self::get_settings();
            $timestamp = wp_next_scheduled(self::CRON_HOOK);

            if (empty($settings['enabled'])) {
                if ($timestamp) {
                    wp_unschedule_event($timestamp, self::CRON_HOOK);
                }
                return;
            }

            if (!$timestamp) {
                $interval = in_array($settings['interval'], array('hourly', 'twicedaily', 'daily'), true)
                    ? $settings['interval']
                    : 'hourly';
                wp_schedule_event(time() + 60, $interval, self::CRON_HOOK);
            }
        }

        public function run_scheduled() {
            $settings = self::get_settings();
            if (empty($settings['enabled'])) {
                return;
            }
            $this->execute_run('cron');
        }

        private function execute_run($source = 'cron') {
            $queue = get_option(OmegadbBatchQueue::OPTION_KEY, array());
            $status = 'idle';
            $message = __z('No pending items in queue');

            if (!empty($queue) && is_array($queue) && !in_array($queue['status'], array('paused', 'cancelled', 'completed'), true)) {
                $status = 'ok';
                $message = sprintf(__z('Queue %s checked (%s)'), $queue['id'], $queue['status']);
            }

            $state = array(
                'last_run'     => current_time('mysql'),
                'last_source'  => $source,
                'last_status'  => $status,
                'last_message' => $message,
                'next_run'     => wp_next_scheduled(self::CRON_HOOK) ? date_i18n('Y-m-d H:i:s', wp_next_scheduled(self::CRON_HOOK)) : '',
            );
            update_option(self::STATE_KEY, $state, false);
            return $state;
        }

        public function ajax_status() {
            if (!current_user_can('manage_options')) {
                wp_send_json_error(array('message' => __z('Insufficient permissions')), 403);
            }
            check_ajax_referer('omegadb-admin-actions', '_ajax_nonce');
            wp_send_json_success(array(
                'settings' => self::get_settings(),
                'state'    => get_option(self::STATE_KEY, array()),
            ));
        }

        public function ajax_run_now() {
            if (!current_user_can('manage_options')) {
                wp_send_json_error(array('message' => __z('Insufficient permissions')), 403);
            }
            check_ajax_referer('omegadb-admin-actions', '_ajax_nonce');
            $state = $this->execute_run('manual');
            wp_send_json_success(array('state' => $state));
        }
    }

    new OmegadbAutomation();
}
