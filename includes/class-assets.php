<?php
/**
 * Starter site images in uploads.
 *
 * On import, the files of sites/<slug>/images/ are copied to
 * wp-content/uploads/pumpmedya-sites/<slug>/images/, and patterns rendered
 * during the import reference them there. Imported pages, headers and
 * footers therefore keep working after the plugin is deactivated or
 * deleted. The copy is idempotent: a file is written when it is missing or
 * when the copy in uploads is still the one the plugin wrote (an older
 * version); a file the site owner replaced is left alone. The md5 of every
 * file the plugin wrote is kept in the pumppress_sites_state option.
 *
 * SVG files stay plain files in uploads: no attachments are created and SVG
 * uploads are not enabled.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Copies site images to uploads and builds their URLs.
 */
class Assets {

	/**
	 * Site folders copied to uploads.
	 */
	const FOLDERS = array( 'images' );

	/**
	 * File types copied to uploads.
	 */
	const EXTENSIONS = array( 'svg', 'jpg', 'jpeg', 'png', 'webp', 'avif', 'gif' );

	/**
	 * Uploads folder of a site, with trailing slash.
	 *
	 * @param string $slug Site slug.
	 * @return string
	 */
	public static function dir( $slug ) {
		$uploads = wp_get_upload_dir();
		return trailingslashit( $uploads['basedir'] ) . 'pumpmedya-sites/' . $slug . '/';
	}

	/**
	 * Whether starter site images can be written to uploads. Checks the
	 * plugin's folder, or the closest parent folder that exists, without
	 * creating anything (a dry run must not write).
	 *
	 * @return bool
	 */
	public static function writable() {
		$uploads = wp_get_upload_dir();
		if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) ) {
			return false;
		}
		// A fresh install has no uploads folder until the first upload, so the
		// closest folder that exists decides (WordPress creates the rest).
		$dir = trailingslashit( $uploads['basedir'] ) . 'pumpmedya-sites';
		while ( ! is_dir( $dir ) ) {
			$parent = dirname( $dir );
			if ( $parent === $dir ) {
				return false;
			}
			$dir = $parent;
		}
		return wp_is_writable( $dir );
	}

	/**
	 * Uploads URL of a site, with trailing slash.
	 *
	 * @param string $slug Site slug.
	 * @return string
	 */
	public static function base_url( $slug ) {
		$uploads = wp_get_upload_dir();
		return trailingslashit( $uploads['baseurl'] ) . 'pumpmedya-sites/' . $slug . '/';
	}

	/**
	 * URL of a site file for patterns: the downloaded photograph that replaces
	 * an illustration when there is one (see Photos), then the copy in
	 * uploads when it exists, otherwise the file in the plugin (for example
	 * in the pattern inserter before the site was imported).
	 *
	 * @param string $slug          Site slug.
	 * @param string $relative_path Path relative to the site folder, for example images/logo.svg.
	 * @return string URL, or an empty string for an unknown site or unsafe path.
	 */
	public static function url( $slug, $relative_path ) {
		$path = Site_Registry::clean_relative_path( $relative_path );
		if ( '' === $path || null === Site_Registry::get( $slug ) ) {
			return '';
		}

		$photo = Photos::replacement( $slug, $path );
		if ( '' !== $photo ) {
			return self::base_url( $slug ) . $photo;
		}

		if ( self::is_copied_path( $path ) && is_file( self::dir( $slug ) . $path ) ) {
			return self::base_url( $slug ) . $path;
		}

		return Site_Registry::asset_url( $slug, $path );
	}

	/**
	 * Copies the site's images to uploads, or lists what a dry run would copy.
	 *
	 * Adds "assets" to created (first copy) or updated, and the file names
	 * the owner replaced to details['assets']['kept'].
	 *
	 * Photographs: when sites ship JPG or WebP photos, they should become
	 * media library attachments (media_handle_sideload() with a copy of the
	 * file) so WordPress makes the responsive sizes, and the patterns should
	 * reference the attachment ID. Photographs (class Photos) are plain
	 * files as well, for the same reason.
	 *
	 * @param array $site   Site.
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return void
	 */
	public static function import( array $site, array &$result, $dry ) {
		$files = self::files( $site );
		if ( empty( $files ) ) {
			return;
		}

		$state   = get_option( Importer::OPTION_STATE, array() );
		$state   = is_array( $state ) ? $state : array();
		$written = isset( $state['assets'][ $site['slug'] ] ) && is_array( $state['assets'][ $site['slug'] ] ) ? $state['assets'][ $site['slug'] ] : array();
		$target  = self::dir( $site['slug'] );
		$first   = empty( $written );
		$kept    = array();
		$copied  = 0;

		foreach ( $files as $path ) {
			$source = $site['dir'] . $path;
			$dest   = $target . $path;
			$hash   = (string) md5_file( $source );

			if ( is_file( $dest ) ) {
				$current = (string) md5_file( $dest );
				if ( $current === $hash ) {
					$written[ $path ] = $hash;
					continue;
				}
				if ( ! isset( $written[ $path ] ) || $written[ $path ] !== $current ) {
					// Replaced by the site owner (or not ours): keep it.
					$kept[] = $path;
					continue;
				}
			}

			if ( $dry ) {
				++$copied;
				continue;
			}

			if ( ! wp_mkdir_p( dirname( $dest ) ) || ! copy( $source, $dest ) ) {
				$result['errors'][] = 'assets ' . sprintf(
					/* translators: %s: file path inside the starter site. */
					__( 'could not copy %s to the uploads folder.', 'pumpmedya-sites' ),
					$path
				);
				continue;
			}

			$written[ $path ] = $hash;
			++$copied;
		}

		$result['details']['assets'] = array(
			'files'  => count( $files ),
			'copied' => $copied,
			'kept'   => $kept,
			'url'    => self::base_url( $site['slug'] ),
		);

		if ( ! $dry ) {
			$state['assets'][ $site['slug'] ] = $written;
			update_option( Importer::OPTION_STATE, $state, false );
		}

		$result[ $first ? 'created' : 'updated' ][] = 'assets';
	}

	/**
	 * Files of a site that are copied to uploads, relative to the site folder.
	 *
	 * @param array $site Site.
	 * @return string[]
	 */
	public static function files( array $site ) {
		$files = array();
		foreach ( self::FOLDERS as $folder ) {
			foreach ( (array) glob( $site['dir'] . $folder . '/*' ) as $file ) {
				$path = $folder . '/' . basename( $file );
				if ( is_file( $file ) && self::is_copied_path( $path ) ) {
					$files[] = $path;
				}
			}
		}
		sort( $files );
		return $files;
	}

	/**
	 * Whether a relative path is in a copied folder and has a copied type.
	 *
	 * @param string $path Clean relative path.
	 * @return bool
	 */
	private static function is_copied_path( $path ) {
		$parts = explode( '/', $path );
		if ( count( $parts ) < 2 || ! in_array( $parts[0], self::FOLDERS, true ) ) {
			return false;
		}
		return in_array( strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ), self::EXTENSIONS, true );
	}
}
