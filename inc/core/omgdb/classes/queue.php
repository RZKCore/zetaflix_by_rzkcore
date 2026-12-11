<?php
/**
 * Omegadb Batch Queue
 *
 * Manages small-batch imports with pause, resume, cancel, and dry-run simulation.
 */
if (!defined('ABSPATH')) exit;

if (!class_exists('OmegadbBatchQueue')) {
    class OmegadbBatchQueue extends OmegadbHelpers {

        const OPTION_KEY = '_omegadb_batch_queue';
        const BATCH_SIZE = 3;

        public function __construct() {
            add_action('wp_ajax_omegadb_queue_create', array($this, 'ajax_create'));
            add_action('wp_ajax_omegadb_queue_step', array($this, 'ajax_step'));
            add_action('wp_ajax_omegadb_queue_control', array($this, 'ajax_control'));
        }

        private function authorize() {
            if (!current_user_can('edit_posts')) {
                wp_send_json_error(array('message' => __z('Insufficient permissions')), 403);
            }
            check_ajax_referer('omegadb-admin-actions', '_ajax_nonce');
        }

        public function ajax_create() {
            $this->authorize();
            $raw_items = isset($_POST['items']) && is_array($_POST['items']) ? $_POST['items'] : array();
            $dry_run = !empty($_POST['dry_run']);

            $items = array();
            foreach ($raw_items as $item) {
                if (!is_array($item)) continue;
                $type = isset($item['type']) ? sanitize_key($item['type']) : '';
                $tmdb = isset($item['tmdb']) ? sanitize_text_field($item['tmdb']) : '';
                if (!in_array($type, array('movies', 'tvshows', 'seasons', 'episodes'), true) || $tmdb === '') {
                    continue;
                }
                $items[] = array(
                    'type'    => $type,
                    'tmdb'    => $tmdb,
                    'season'  => isset($item['season']) ? absint($item['season']) : 0,
                    'episode' => isset($item['episode']) ? absint($item['episode']) : 0,
                    'name'    => isset($item['name']) ? sanitize_text_field($item['name']) : '',
                    'status'  => 'pending',
                    'post_id' => 0,
                    'message' => '',
                );
            }

            if (empty($items)) {
                wp_send_json_error(array('message' => __z('No valid items provided for queue')), 400);
            }

            $queue = array(
                'id'         => wp_generate_uuid4(),
                'status'     => 'queued',
                'dry_run'    => $dry_run,
                'cursor'     => 0,
                'items'      => $items,
                'created_at' => current_time('mysql'),
                'updated_at' => current_time('mysql'),
            );
            update_option(self::OPTION_KEY, $queue, false);
            wp_send_json_success(array('queue' => $this->summarize($queue)));
        }

        public function ajax_step() {
            $this->authorize();
            $queue = get_option(self::OPTION_KEY, array());
            if (empty($queue) || !is_array($queue)) {
                wp_send_json_error(array('message' => __z('No active queue found')), 404);
            }
            if (in_array($queue['status'], array('paused', 'cancelled', 'completed'), true)) {
                wp_send_json_success(array('queue' => $this->summarize($queue)));
            }

            $queue['status'] = 'running';
            $total = count($queue['items']);
            $processed = 0;

            while ($queue['cursor'] < $total && $processed < self::BATCH_SIZE) {
                $idx = $queue['cursor'];
                $item = $queue['items'][$idx];

                if ($item['status'] === 'pending') {
                    $queue['items'][$idx] = $this->process_item($item, !empty($queue['dry_run']));
                    $processed++;
                }
                $queue['cursor']++;
            }

            if ($queue['cursor'] >= $total) {
                $queue['status'] = 'completed';
            }
            $queue['updated_at'] = current_time('mysql');
            update_option(self::OPTION_KEY, $queue, false);

            wp_send_json_success(array('queue' => $this->summarize($queue)));
        }

        public function ajax_control() {
            $this->authorize();
            $command = isset($_POST['command']) ? sanitize_key($_POST['command']) : 'status';
            $queue = get_option(self::OPTION_KEY, array());
            if (empty($queue) || !is_array($queue)) {
                wp_send_json_success(array('queue' => null));
            }

            if ($command === 'pause' && $queue['status'] === 'running') {
                $queue['status'] = 'paused';
            } elseif ($command === 'resume' && $queue['status'] === 'paused') {
                $queue['status'] = 'queued';
            } elseif ($command === 'cancel' && !in_array($queue['status'], array('completed', 'cancelled'), true)) {
                $queue['status'] = 'cancelled';
            }

            $queue['updated_at'] = current_time('mysql');
            update_option(self::OPTION_KEY, $queue, false);
            wp_send_json_success(array('queue' => $this->summarize($queue)));
        }

        private function process_item($item, $dry_run) {
            $existing_id = $this->find_existing($item);

            if ($dry_run) {
                $item['status'] = 'simulated';
                $item['post_id'] = (int) $existing_id;
                $item['message'] = $existing_id ? __z('Would update existing post') : __z('Would create new post');
                return $item;
            }

            $importer = new OmegadbImporters();
            $result = null;
            if ($item['type'] === 'movies') {
                $result = $importer->Movies($item['tmdb'], $existing_id ? $existing_id : '');
            } elseif ($item['type'] === 'tvshows') {
                $result = $importer->TVShows($item['tmdb'], $existing_id ? $existing_id : '');
            } elseif ($item['type'] === 'seasons') {
                $result = $importer->Seasons($item['tmdb'], $item['season'], $item['name'], $existing_id ? $existing_id : '');
            } elseif ($item['type'] === 'episodes') {
                $result = $importer->Episodes($item['tmdb'], $item['season'], $item['episode'], $item['name'], $existing_id ? $existing_id : '');
            }

            if (is_array($result) && !empty($result['post_id'])) {
                $item['status'] = 'done';
                $item['post_id'] = (int) $result['post_id'];
                $item['message'] = $existing_id ? __z('Updated') : __z('Imported');
            } else {
                $item['status'] = 'failed';
                $item['message'] = __z('Import failed or skipped');
            }
            return $item;
        }

        private function find_existing($item) {
            if ($item['type'] === 'movies') {
                $skey = (strpos($item['tmdb'], 'tt') === 0) ? 'ids' : 'idtmdb';
                return $this->VeryTMDb($skey, $item['tmdb'], 'movies');
            }
            if ($item['type'] === 'tvshows') {
                return $this->VeryTMDb('ids', $item['tmdb'], 'tvshows');
            }
            if ($item['type'] === 'seasons') {
                return $this->VeryTMDbSE($item['tmdb'], $item['season']);
            }
            if ($item['type'] === 'episodes') {
                return $this->VeryTMDbEP($item['tmdb'], $item['season'], $item['episode']);
            }
            return 0;
        }

        private function summarize($queue) {
            $counts = array('pending' => 0, 'done' => 0, 'simulated' => 0, 'failed' => 0);
            foreach ($queue['items'] as $item) {
                $st = isset($item['status']) ? $item['status'] : 'pending';
                if (!isset($counts[$st])) $counts[$st] = 0;
                $counts[$st]++;
            }
            return array(
                'id'         => $queue['id'],
                'status'     => $queue['status'],
                'dry_run'    => !empty($queue['dry_run']),
                'cursor'     => (int) $queue['cursor'],
                'total'      => count($queue['items']),
                'counts'     => $counts,
                'updated_at' => $queue['updated_at'],
            );
        }
    }

    new OmegadbBatchQueue();
}
