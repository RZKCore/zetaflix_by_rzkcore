<?php
/**
 * ZetaFlix RC updater. Uses its own admin screen and installer instead of
 * registering updates in WordPress' theme update transient.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zetaflix_Native_Updater {
	private $api;
	private $version;
	private $slug = 'zetaflix';
	private $page = 'zetaflix-native-updates';
	private $result_key = 'zetaflix_native_rc_update';

	public function __construct( $api, $version ) {
		$this->api = esc_url_raw( $api );
		$this->version = (string) $version;
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_zetaflix_native_check', array( $this, 'handle_check' ) );
		add_action( 'admin_post_zetaflix_native_install', array( $this, 'handle_install' ) );
		add_action( 'admin_post_zetaflix_native_channel', array( $this, 'handle_channel' ) );
	}

	private function get_channel() {
		$channel = get_option( 'zetaflix_update_channel', 'rc' );
		return in_array( $channel, array( 'stable', 'rc' ), true ) ? $channel : 'rc';
	}

	public function handle_channel() {
		$this->authorize_request( 'zetaflix_native_channel' );
		$channel = isset( $_POST['channel'] ) ? sanitize_key( wp_unslash( $_POST['channel'] ) ) : 'rc';
		if ( ! in_array( $channel, array( 'stable', 'rc' ), true ) ) {
			$channel = 'rc';
		}
		update_option( 'zetaflix_update_channel', $channel, false );
		delete_transient( $this->result_key );
		wp_safe_redirect( admin_url( 'themes.php?page=' . $this->page_slug ) );
		exit;
	}

	public function menu() {
		add_theme_page( 'ZetaFlix Updates', 'ZetaFlix Updates', 'manage_options', $this->page, array( $this, 'render' ) );
	}

	private function request_update() {
		$channel = $this->get_channel();
		$repo    = apply_filters( 'zetaflix_github_update_repo', 'RZKCore/zetaflix_by_rzkcore' );
		$api_url = 'https://api.github.com/repos/' . ltrim( (string) $repo, '/' ) . '/releases?per_page=10';

		$response = wp_remote_get( $api_url, array(
			'timeout'     => 25,
			'redirection' => 2,
			'sslverify'   => true,
			'headers'     => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'ZetaFlix-Updater/' . $this->version,
			),
		) );
		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'connection', 'Não foi possível conectar ao GitHub.' );
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			return new WP_Error( 'http', 'O GitHub respondeu com HTTP ' . $code . '.' );
		}
		$releases = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $releases ) ) {
			return new WP_Error( 'invalid_response', 'Resposta inválida do GitHub.' );
		}

		$want_prerelease = ( 'rc' === $channel );
		$matched = null;
		foreach ( $releases as $item ) {
			if ( ! is_array( $item ) || ! empty( $item['draft'] ) ) {
				continue;
			}
			if ( (bool) ( $item['prerelease'] ?? false ) !== $want_prerelease ) {
				continue;
			}
			$ver = ltrim( (string) ( $item['tag_name'] ?? '' ), 'vV' );
			if ( '' === $ver || version_compare( $this->version, $ver, '>=' ) ) {
				continue;
			}
			$zip_url = '';
			if ( ! empty( $item['assets'] ) && is_array( $item['assets'] ) ) {
				foreach ( $item['assets'] as $asset ) {
					$name = strtolower( (string) ( $asset['name'] ?? '' ) );
					if ( str_ends_with( $name, '.zip' ) && ! empty( $asset['browser_download_url'] ) ) {
						$zip_url = (string) $asset['browser_download_url'];
						break;
					}
				}
			}
			if ( '' !== $zip_url ) {
				$matched = array(
					'new_version' => $ver,
					'package'     => $zip_url,
					'changelog'   => (string) ( $item['body'] ?? '' ),
				);
				break;
			}
		}

		if ( ! $matched ) {
			return new WP_Error( 'current', 'Este ZetaFlix já está na versão ' . strtoupper( $channel ) . ' mais recente.' );
		}

		$package = wp_parse_url( $matched['package'] );
		$allowed_hosts = array( 'github.com', 'objects.githubusercontent.com', 'release-assets.githubusercontent.com' );
		if ( ! is_array( $package ) || 'https' !== strtolower( $package['scheme'] ?? '' ) || empty( $package['host'] ) || ! in_array( strtolower( $package['host'] ), $allowed_hosts, true ) ) {
			return new WP_Error( 'package_host', 'O endereço do pacote não é um host oficial do GitHub.' );
		}

		return $matched;
	}

	public function handle_check() {
		$this->authorize_request( 'zetaflix_native_check' );
		$data = $this->request_update();
		set_transient( $this->result_key, is_wp_error( $data ) ? array( 'error' => $data->get_error_message() ) : array( 'update' => $data ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=' . $this->page ) );
		exit;
	}

	public function handle_install() {
		$this->authorize_request( 'zetaflix_native_install' );
		if ( empty( $_POST['database_backup_confirm'] ) || '1' !== sanitize_text_field( wp_unslash( $_POST['database_backup_confirm'] ) ) ) {
			$this->finish_with_error( 'Confirme que existe um backup recente do banco antes de instalar a atualização.' );
		}
		$data = $this->request_update();
		if ( is_wp_error( $data ) ) {
			$this->finish_with_error( $data->get_error_message() );
		}
		if ( ! class_exists( 'ZipArchive' ) ) {
			$this->finish_with_error( 'A hospedagem precisa habilitar a extensão ZIP do PHP.' );
		}
		$download = wp_remote_get( esc_url_raw( $data['package'] ), array( 'timeout' => 90, 'redirection' => 5, 'sslverify' => true ) );
		if ( is_wp_error( $download ) ) {
			$this->finish_with_error( 'Falha ao baixar o pacote de atualização do GitHub: ' . $download->get_error_message() );
		}
		$download_code = (int) wp_remote_retrieve_response_code( $download );
		if ( 200 !== $download_code ) {
			$this->finish_with_error( 'Falha ao baixar o pacote de atualização do GitHub (HTTP ' . $download_code . ').' );
		}
		$zip_bytes = wp_remote_retrieve_body( $download );
		if ( ! is_string( $zip_bytes ) || '' === $zip_bytes || strlen( $zip_bytes ) > 80 * 1024 * 1024 ) {
			$this->finish_with_error( 'O pacote está vazio ou excede o limite de 80 MB.' );
		}
		if ( ! empty( $data['sha256'] ) && ! hash_equals( strtolower( (string) $data['sha256'] ), hash( 'sha256', $zip_bytes ) ) ) {
			$this->finish_with_error( 'O SHA-256 do pacote não confere; nenhum arquivo foi alterado.' );
		}
		$work = rtrim( sys_get_temp_dir(), DIRECTORY_SEPARATOR ) . DIRECTORY_SEPARATOR . 'zetaflix-update-' . wp_generate_password( 16, false, false );
		$zip_path = $work . '.zip';
		if ( ! @file_put_contents( $zip_path, $zip_bytes, LOCK_EX ) || ! @mkdir( $work, 0700 ) ) {
			@unlink( $zip_path );
			$this->finish_with_error( 'Não foi possível preparar os arquivos temporários da atualização.' );
		}
		$archive = new ZipArchive();
		if ( true !== $archive->open( $zip_path ) ) {
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( 'O pacote baixado não é um ZIP válido.' );
		}
		$has_style = false;
		$expanded_bytes = 0;
		if ( $archive->numFiles > 5000 ) {
			$archive->close();
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( 'O ZIP contém arquivos demais para uma atualização do tema.' );
		}
		for ( $i = 0; $i < $archive->numFiles; $i++ ) {
			$name = $archive->getNameIndex( $i );
			if ( false === $name || false !== strpos( $name, "\\" ) || preg_match( '#(^/|(^|/)\.\.?(/|$)|^[A-Za-z]:)#', $name ) ) {
				$archive->close();
				$this->cleanup( $work, $zip_path );
				$this->finish_with_error( 'O ZIP contém um caminho de arquivo inválido.' );
			}
			$os = 0;
			$attributes = 0;
			if ( $archive->getExternalAttributesIndex( $i, $os, $attributes ) && ZipArchive::OPSYS_UNIX === $os && 0120000 === ( ( $attributes >> 16 ) & 0170000 ) ) {
				$archive->close();
				$this->cleanup( $work, $zip_path );
				$this->finish_with_error( 'O ZIP contém um link simbólico, que não é permitido.' );
			}
			if ( 'zetaflix/style.css' === $name ) {
				$has_style = true;
			}
			$entry = $archive->statIndex( $i );
			$expanded_bytes += isset( $entry['size'] ) ? (int) $entry['size'] : 0;
			if ( $expanded_bytes > 100 * 1024 * 1024 ) {
				$archive->close();
				$this->cleanup( $work, $zip_path );
				$this->finish_with_error( 'O conteúdo descompactado excede o limite de 100 MB.' );
			}
		}
		if ( ! $has_style || ! $archive->extractTo( $work ) ) {
			$archive->close();
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( 'O ZIP não contém a pasta esperada do tema ZetaFlix.' );
		}
		$archive->close();
		$incoming = $work . DIRECTORY_SEPARATOR . $this->slug;
		$style = @file_get_contents( $incoming . DIRECTORY_SEPARATOR . 'style.css' );
		if ( ! is_string( $style ) || ! preg_match( '/^Version:\s*([^\r\n]+)/mi', $style, $match ) || trim( $match[1] ) !== (string) $data['new_version'] ) {
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( 'A versão dentro do ZIP não corresponde à versão anunciada pelo servidor.' );
		}
		$target = get_template_directory();
		$backup = $work . DIRECTORY_SEPARATOR . 'backup';
		if ( ! $this->copy_tree( $target, $backup ) ) {
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( 'Não foi possível criar o backup local antes da atualização.' );
		}
		if ( ! $this->copy_tree( $incoming, $target ) || ! $this->installed_version_matches( $target, (string) $data['new_version'] ) ) {
			$this->remove_tree( $target );
			$restored = $this->copy_tree( $backup, $target ) && $this->installed_version_matches( $target, $this->version );
			$this->cleanup( $work, $zip_path );
			$this->finish_with_error( $restored ? 'A instalação falhou. Os arquivos anteriores foram restaurados.' : 'A instalação falhou e a restauração automática também falhou. Restaure o backup do tema imediatamente.' );
		}
		$this->cleanup( $work, $zip_path );
		delete_transient( $this->result_key );
		wp_safe_redirect( admin_url( 'themes.php?page=' . $this->page . '&updated=1&version=' . rawurlencode( (string) $data['new_version'] ) ) );
		exit;
	}

	private function authorize_request( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Acesso negado.' );
		}
		check_admin_referer( $action );
	}

	private function finish_with_error( $message ) {
		set_transient( $this->result_key, array( 'error' => $message ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=' . $this->page ) );
		exit;
	}

	private function copy_tree( $source, $destination ) {
		if ( ! is_dir( $source ) || ( ! is_dir( $destination ) && ! @mkdir( $destination, 0755, true ) ) ) {
			return false;
		}
		$items = @scandir( $source );
		if ( false === $items ) {
			return false;
		}
		foreach ( $items as $item ) {
			if ( '.' === $item || '..' === $item ) {
				continue;
			}
			$from = $source . DIRECTORY_SEPARATOR . $item;
			$to = $destination . DIRECTORY_SEPARATOR . $item;
			if ( is_link( $from ) ) {
				continue;
			}
			if ( is_dir( $from ) ) {
				if ( ! $this->copy_tree( $from, $to ) ) {
					return false;
				}
			} elseif ( ! @copy( $from, $to ) ) {
				return false;
			}
		}
		return true;
	}

	private function installed_version_matches( $directory, $expected ) {
		$style = @file_get_contents( $directory . DIRECTORY_SEPARATOR . 'style.css' );
		return is_string( $style ) && preg_match( '/^Version:\s*([^\r\n]+)/mi', $style, $match ) && trim( $match[1] ) === $expected;
	}

	private function remove_tree( $path ) {
		if ( ! is_dir( $path ) || is_link( $path ) ) {
			return;
		}
		foreach ( scandir( $path ) as $item ) {
			if ( '.' === $item || '..' === $item ) {
				continue;
			}
			$child = $path . DIRECTORY_SEPARATOR . $item;
			if ( is_dir( $child ) && ! is_link( $child ) ) {
				$this->remove_tree( $child );
			} else {
				@unlink( $child );
			}
		}
		@rmdir( $path );
	}

	private function cleanup( $work, $zip ) {
		$this->remove_tree( $work );
		@unlink( $zip );
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$result  = get_transient( $this->result_key );
		$channel = $this->get_channel();
		$license = trim( (string) get_option( $this->slug . '_license_key', '' ) );
		$license_status = (string) get_option( $this->slug . '_license_key_status', '' );
		$license_active = ( '' !== $license && 'valid' === $license_status );
		$checked_at = ( is_array( $result ) && ! empty( $result['checked_at'] ) )
			? date_i18n( 'd/m/Y H:i', (int) $result['checked_at'] )
			: 'Ainda não verificado';

		echo '<div class="wrap">';
		echo '<h1>ZetaFlix Updates</h1>';
		echo '<p>Gerencie o canal de atualizações e instale novas versões do tema via <strong>RZKStore</strong> com backup automático.</p>';

		if ( isset( $_GET['updated'] ) && '1' === $_GET['updated'] ) {
			echo '<div class="notice notice-success is-dismissible"><p>ZetaFlix atualizado com sucesso para <strong>' . esc_html( sanitize_text_field( wp_unslash( $_GET['version'] ?? '' ) ) ) . '</strong>.</p></div>';
		}
		if ( is_array( $result ) && ! empty( $result['error'] ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $result['error'] ) . '</p></div>';
		}

		echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin:16px 0 24px;max-width:1080px;">';
		echo '<div class="card" style="margin:0;padding:18px;box-sizing:border-box;"><h3 style="margin:0 0 8px;font-size:13px;color:#646970;text-transform:uppercase;letter-spacing:.4px;">Versão instalada</h3><p style="font-size:20px;font-weight:600;margin:0;color:#1d2327;">' . esc_html( $this->version ) . '</p></div>';
		echo '<div class="card" style="margin:0;padding:18px;box-sizing:border-box;"><h3 style="margin:0 0 8px;font-size:13px;color:#646970;text-transform:uppercase;letter-spacing:.4px;">Canal ativo</h3><p style="font-size:20px;font-weight:600;margin:0 0 12px;color:#1d2327;">' . esc_html( strtoupper( $channel ) ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">';
		echo '<input type="hidden" name="action" value="zetaflix_native_channel">';
		wp_nonce_field( 'zetaflix_native_channel' );
		echo '<select name="channel" style="max-width:100%;flex:1 1 130px;"><option value="rc"' . selected( $channel, 'rc', false ) . '>RC (Pré-lançamento)</option><option value="stable"' . selected( $channel, 'stable', false ) . '>Stable (Produção)</option></select>';
		echo '<button class="button">Salvar</button></form></div>';
		echo '<div class="card" style="margin:0;padding:18px;box-sizing:border-box;"><h3 style="margin:0 0 8px;font-size:13px;color:#646970;text-transform:uppercase;letter-spacing:.4px;">Licença RZKStore</h3><p style="font-size:16px;font-weight:600;margin:0 0 10px;">' . ( $license_active ? '<span style="display:inline-block;padding:2px 8px;border-radius:3px;background:#edfaef;color:#00a32a;">Ativa</span>' : '<span style="display:inline-block;padding:2px 8px;border-radius:3px;background:#fcf0f1;color:#d63638;">Inativa / Pendente</span>' ) . '</p>';
		echo '<a class="button button-secondary" href="' . esc_url( admin_url( 'themes.php?page=' . $this->slug . '-license' ) ) . '">Gerenciar licença</a></div>';
		echo '<div class="card" style="margin:0;padding:18px;box-sizing:border-box;"><h3 style="margin:0 0 8px;font-size:13px;color:#646970;text-transform:uppercase;letter-spacing:.4px;">Última verificação</h3><p style="font-size:14px;margin:0 0 12px;color:#1d2327;">' . esc_html( $checked_at ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="zetaflix_native_check">';
		wp_nonce_field( 'zetaflix_native_check' );
		echo '<button class="button button-primary">Verificar atualização (' . esc_html( strtoupper( $channel ) ) . ')</button></form></div>';
		echo '</div>';

		if ( is_array( $result ) && ! empty( $result['update'] ) ) {
			$update = $result['update'];
			echo '<div class="card" style="max-width:960px;padding:20px;margin-top:16px;">';
			echo '<h2 style="margin-top:0;">Nova versão disponível: ' . esc_html( $update['new_version'] ) . '</h2>';
			if ( ! empty( $update['sha256'] ) ) {
				echo '<p><strong>SHA-256:</strong> <code>' . esc_html( $update['sha256'] ) . '</code></p>';
			}
			if ( ! empty( $update['changelog'] ) ) {
				echo '<h4>Notas da versão</h4><div style="background:#f6f7f7;border:1px solid #dcdcde;padding:12px;border-radius:4px;margin-bottom:16px;white-space:pre-line;">' . esc_html( $update['changelog'] ) . '</div>';
			}
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="zetaflix_native_install">';
			wp_nonce_field( 'zetaflix_native_install' );
			echo '<p><label><input type="checkbox" name="database_backup_confirm" value="1" required> Confirmei que há um backup recente do banco de dados.</label></p>';
			echo '<p><button class="button button-primary button-large">Criar backup dos arquivos e instalar ' . esc_html( $update['new_version'] ) . '</button></p>';
			echo '</form></div>';
		} elseif ( is_array( $result ) && empty( $result['error'] ) ) {
			echo '<div class="notice notice-info inline" style="max-width:960px;"><p>Seu tema já está na versão mais recente do canal <strong>' . esc_html( strtoupper( $channel ) ) . '</strong>.</p></div>';
		}

		echo '<p class="description" style="max-width:960px;margin-top:16px;">A instalação cria backup automático dos arquivos do tema e restaura a versão anterior caso a cópia falhe.</p>';
		echo '</div>';
	}
}
