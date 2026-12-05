<?php
/**
 * Optional photographs of the starter sites.
 *
 * Every starter site ships with SVG illustrations. Most sites also have a
 * set of photographs that replace those illustrations; the photographs are
 * too large to bundle with the plugin, so they are listed in the site's
 * photos.json (file name, size and SHA-256) and downloaded from
 * pumpmedya.com only when the user ticks "Download photos" on the import
 * screen (or passes --photos to WP-CLI). Nothing is requested otherwise.
 *
 * A photograph is saved next to the copied illustration in
 * wp-content/uploads/pumpmedya-sites/<slug>/images/ with the same base name
 * and a .webp extension; Assets::url() then prefers it. A file is kept only
 * when its size and SHA-256 match photos.json and it is a WebP image. A
 * failed download leaves the illustration in place.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Downloads and verifies starter site photographs.
 */
class Photos {

	/**
	 * Base URL of the photo sets. A set folder never changes once published.
	 */
	const BASE_URL = 'https://pumpmedya.com/downloads/pumppress/photos/';

	/**
	 * Largest file accepted, in bytes.
	 */
	const MAX_BYTES = 2097152;

	/**
	 * Seconds allowed for one download.
	 */
	const TIMEOUT = 30;

	/**
	 * The photo list of a site, or null when the site has none.
	 *
	 * @param array $site Site.
	 * @return array{set: string, files: array<string, array{bytes: int, sha256: string}>}|null
	 */
	public static function manifest( array $site ) {
		$file = $site['dir'] . 'photos.json';
		if ( ! is_file( $file ) ) {
			return null;
		}

		$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		if ( ! is_array( $data ) || empty( $data['set'] ) || empty( $data['files'] ) || ! is_array( $data['files'] ) ) {
			return null;
		}

		$set = (string) $data['set'];
		if ( ! preg_match( '/^[a-z0-9-]+$/', $set ) ) {
			return null;
		}

		$files = array();
		foreach ( $data['files'] as $name => $meta ) {
			$name = (string) $name;
			if ( ! preg_match( '/^[A-Za-z0-9._-]+\.webp$/', $name ) || ! is_array( $meta ) || empty( $meta['sha256'] ) || empty( $meta['bytes'] ) ) {
				continue;
			}
			$files[ $name ] = array(
				'bytes'  => (int) $meta['bytes'],
				'sha256' => strtolower( (string) $meta['sha256'] ),
			);
		}

		return empty( $files ) ? null : array(
			'set'   => $set,
			'files' => $files,
		);
	}

	/**
	 * Total download size of a site's photographs in bytes, 0 when none.
	 *
	 * @param array $site Site.
	 * @return int
	 */
	public static function total_bytes( array $site ) {
		$manifest = self::manifest( $site );
		if ( null === $manifest ) {
			return 0;
		}
		return (int) array_sum( wp_list_pluck( $manifest['files'], 'bytes' ) );
	}

	/**
	 * Download URL of one photograph.
	 *
	 * @param string $set  Photo set.
	 * @param string $slug Site slug.
	 * @param string $name File name.
	 * @return string
	 */
	public static function url( $set, $slug, $name ) {
		/**
		 * Filters the base URL photographs are downloaded from, for a mirror
		 * or a local test server. Must end with a slash.
		 *
		 * @param string $base_url Base URL.
		 */
		$base = (string) apply_filters( 'pumpmedya_sites_photos_base_url', self::BASE_URL );
		return $base . rawurlencode( $set ) . '/' . rawurlencode( $slug ) . '/' . rawurlencode( $name );
	}

	/**
	 * Downloads the site's photographs into uploads, or counts what a dry run
	 * would download. Errors are reported but never stop the import: the
	 * illustrations stay where a photograph is missing.
	 *
	 * @param array $site   Site.
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return void
	 */
	public static function import( array $site, array &$result, $dry ) {
		$manifest = self::manifest( $site );
		if ( null === $manifest ) {
			return;
		}

		$state   = get_option( Importer::OPTION_STATE, array() );
		$state   = is_array( $state ) ? $state : array();
		$written = isset( $state['photos'][ $site['slug'] ] ) && is_array( $state['photos'][ $site['slug'] ] ) ? $state['photos'][ $site['slug'] ] : array();
		$target  = Assets::dir( $site['slug'] ) . 'images/';
		$first   = empty( $written );
		$kept    = array();
		$saved   = 0;
		$failed  = 0;

		if ( ! $dry ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		foreach ( $manifest['files'] as $name => $meta ) {
			$dest = $target . $name;

			if ( is_file( $dest ) ) {
				$current = (string) hash_file( 'sha256', $dest );
				if ( $current === $meta['sha256'] ) {
					$written[ $name ] = $current;
					continue;
				}
				if ( ! isset( $written[ $name ] ) || $written[ $name ] !== $current ) {
					// Replaced by the site owner (or not ours): keep it.
					$kept[] = 'images/' . $name;
					continue;
				}
			}

			if ( $dry ) {
				++$saved;
				continue;
			}

			$error = self::download( self::url( $manifest['set'], $site['slug'], $name ), $meta, $dest );
			if ( '' !== $error ) {
				// Stop at the first failure: when the server cannot be
				// reached, every further request would only wait for the
				// timeout. A later import fetches what is missing.
				$failed = count( $manifest['files'] ) - (int) array_search( $name, array_keys( $manifest['files'] ), true );
				$result['errors'][] = sprintf(
					/* translators: 1: number of photos not downloaded, 2: reason. */
					_n(
						'%1$d photo could not be downloaded (%2$s). The illustration is used in its place; import again later to retry.',
						'%1$d photos could not be downloaded (%2$s). The illustrations are used in their place; import again later to retry.',
						$failed,
						'pumpmedya-sites'
					),
					$failed,
					$error
				);
				break;
			}

			$written[ $name ] = $meta['sha256'];
			++$saved;
		}

		$result['details']['photos'] = array(
			'files'  => count( $manifest['files'] ),
			'saved'  => $saved,
			'failed' => $failed,
			'kept'   => $kept,
			'bytes'  => self::total_bytes( $site ),
		);

		if ( ! $dry ) {
			$state['photos'][ $site['slug'] ] = $written;
			update_option( Importer::OPTION_STATE, $state, false );
		}

		if ( $saved > 0 || ! $first ) {
			$result[ $first ? 'created' : 'updated' ][] = 'photos';
		}
	}

	/**
	 * Downloads one file, checks it and moves it into place.
	 *
	 * @param string $url  URL.
	 * @param array  $meta Expected bytes and sha256.
	 * @param string $dest Destination path.
	 * @return string Empty on success, otherwise a short reason.
	 */
	private static function download( $url, array $meta, $dest ) {
		if ( $meta['bytes'] > self::MAX_BYTES ) {
			return __( 'file too large', 'pumpmedya-sites' );
		}

		$tmp = download_url( $url, self::TIMEOUT );
		if ( is_wp_error( $tmp ) ) {
			return $tmp->get_error_message();
		}

		$ok = filesize( $tmp ) === $meta['bytes']
			&& hash_file( 'sha256', $tmp ) === $meta['sha256']
			&& self::is_webp( $tmp );

		if ( ! $ok ) {
			wp_delete_file( $tmp );
			return __( 'the file did not match the expected photo', 'pumpmedya-sites' );
		}

		$saved = wp_mkdir_p( dirname( $dest ) ) && copy( $tmp, $dest );
		wp_delete_file( $tmp );

		return $saved ? '' : __( 'the uploads folder is not writable', 'pumpmedya-sites' );
	}

	/**
	 * Whether a file starts with the WebP signature.
	 *
	 * @param string $file Path.
	 * @return bool
	 */
	private static function is_webp( $file ) {
		$head = (string) file_get_contents( $file, false, null, 0, 12 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		return 12 === strlen( $head ) && 'RIFF' === substr( $head, 0, 4 ) && 'WEBP' === substr( $head, 8, 4 );
	}

	/**
	 * Path of the downloaded photograph that replaces an illustration, or ''
	 * when there is none.
	 *
	 * @param string $slug Site slug.
	 * @param string $path Clean relative path of the illustration, for example images/hero.svg.
	 * @return string Relative path of the photograph, for example images/hero.webp.
	 */
	public static function replacement( $slug, $path ) {
		if ( 0 !== strpos( $path, 'images/' ) || 'svg' !== strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) ) {
			return '';
		}
		$photo = substr( $path, 0, -3 ) . 'webp';
		return is_file( Assets::dir( $slug ) . $photo ) ? $photo : '';
	}
}
