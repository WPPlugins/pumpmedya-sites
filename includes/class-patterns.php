<?php
/**
 * Registers the active starter site's patterns as block patterns.
 *
 * Only the site that was imported last (pumppress_active_site) is
 * registered, and only where patterns are used: admin screens (the block and
 * site editors) and REST requests (the editors load patterns over REST).
 * Front end requests register nothing. The site gets its own pattern
 * category, named after it.
 *
 * Every sites/<slug>/patterns/*.php file is registered as
 * "pumpmedya-sites/<slug>-<file name>". Pattern headers come from the cached
 * registry (see Site_Registry) and use the same fields as theme patterns:
 *
 *   Title:          Required. Translated through the site's site.php.
 *   Description:    Optional. Translated through the site's site.php.
 *   Categories:     Optional, extra categories (comma separated).
 *   Keywords:       Optional, comma separated.
 *   Viewport Width: Optional.
 *   Inserter:       "no" keeps the pattern out of the inserter (use it for
 *                   header and footer patterns, which hold the
 *                   {{navigation_ref}} token).
 *
 * Content is loaded lazily by WordPress from the file (filePath).
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Block pattern registration.
 */
class Patterns {

	const PREFIX = 'pumpmedya-sites';

	/**
	 * Whether the patterns were registered in this request.
	 *
	 * @var bool
	 */
	private static $done = false;

	/**
	 * Hooks registration.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_in_admin' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Registers on admin screens only.
	 *
	 * @return void
	 */
	public static function register_in_admin() {
		if ( is_admin() ) {
			self::register();
		}
	}

	/**
	 * Category slug of a site.
	 *
	 * @param string $slug Site slug.
	 * @return string
	 */
	public static function category( $slug ) {
		return self::PREFIX . '-' . $slug;
	}

	/**
	 * Registers the active site's category and patterns.
	 *
	 * @return void
	 */
	public static function register() {
		if ( self::$done ) {
			return;
		}
		self::$done = true;

		$site = Site_Registry::get( (string) get_option( Importer::OPTION_ACTIVE, '' ) );
		if ( null === $site || empty( $site['patterns'] ) ) {
			return;
		}

		$category = self::category( $site['slug'] );
		register_block_pattern_category(
			$category,
			array(
				'label'       => $site['name'],
				/* translators: %s: starter site name. */
				'description' => sprintf( __( 'Sections from the %s starter site.', 'pumpmedya-sites' ), $site['name'] ),
			)
		);

		foreach ( $site['patterns'] as $name => $headers ) {
			if ( empty( $headers['inserter'] ) || '' === $headers['title'] ) {
				continue;
			}

			$file = $site['dir'] . 'patterns/' . $name . '.php';
			if ( ! is_readable( $file ) ) {
				continue;
			}

			$extra      = array_diff( (array) $headers['categories'], array( self::PREFIX ) );
			$properties = array(
				'title'      => $headers['title'],
				'categories' => array_values( array_unique( array_merge( array( $category ), $extra ) ) ),
				'filePath'   => $file,
			);
			if ( '' !== $headers['description'] ) {
				$properties['description'] = $headers['description'];
			}
			if ( ! empty( $headers['keywords'] ) ) {
				$properties['keywords'] = $headers['keywords'];
			}
			if ( ! empty( $headers['viewportWidth'] ) ) {
				$properties['viewportWidth'] = (int) $headers['viewportWidth'];
			}

			register_block_pattern( self::PREFIX . '/' . $site['slug'] . '-' . $name, $properties );
		}
	}
}
