<?php
/**
 * Starter site registry.
 *
 * Every folder under sites/ that holds a site.json file is one starter site:
 *
 *   sites/<slug>/site.json      Structure: pages, menu, header and footer patterns, styles file.
 *   sites/<slug>/site.php       Translatable texts: name, sector, description, page and pattern titles.
 *   sites/<slug>/styles.json    A theme.json fragment (settings and styles), no custom CSS.
 *   sites/<slug>/style.css      Optional CSS theme.json cannot express, loaded while the site is active.
 *   sites/<slug>/patterns/*.php Block markup, one file per pattern.
 *   sites/<slug>/images/        Images referenced by patterns, copied to uploads on import.
 *   sites/<slug>/fonts/         Optional site only font files referenced by styles.json.
 *   sites/_fonts/<family>/      Shared font library: woff2 files, OFL.txt and font.json.
 *
 * Folders whose name starts with an underscore are not starter sites: _fonts
 * is the shared font library, the others are test fixtures, registered only
 * when the PUMPPRESS_SITES_FIXTURES constant is defined.
 *
 * The parsed site.json files and pattern file headers are cached in a
 * transient keyed by the plugin version and the modification time of the
 * sites folder. With PUMPPRESS_SITES_FIXTURES defined the key also covers the
 * modification time of every site.json, site.php and pattern file, so edits
 * show at once during development. Translated texts are applied per request
 * and never cached.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads the starter sites shipped with the plugin.
 */
class Site_Registry {

	const CACHE_KEY = 'pumppress_sites_registry';

	/**
	 * Per-request copy of the cached, untranslated sites.
	 *
	 * @var array|null
	 */
	private static $raw = null;

	/**
	 * Per-request cache of every site, translated and filtered.
	 *
	 * @var array|null
	 */
	private static $sites = null;

	/**
	 * Per-request cache of single translated sites, keyed by slug.
	 *
	 * @var array<string, array|null>
	 */
	private static $single = array();

	/**
	 * Per-request cache of decoded styles.json files, keyed by slug.
	 *
	 * @var array<string, array>
	 */
	private static $styles = array();

	/**
	 * Per-request cache of font library families, keyed by folder name.
	 *
	 * @var array<string, array|null>
	 */
	private static $fonts = array();

	/**
	 * Returns every registered site, keyed by slug.
	 *
	 * Each site is the parsed site.json, normalized, with the texts of
	 * site.php applied, plus `patterns` (pattern headers keyed by file name),
	 * `dir` (absolute path with trailing slash) and `url` (with trailing slash).
	 *
	 * @return array<string, array>
	 */
	public static function all() {
		if ( null !== self::$sites ) {
			return self::$sites;
		}

		$sites = array();
		foreach ( self::raw_sites() as $slug => $raw ) {
			$sites[ $slug ] = self::localize( $raw );
		}

		/**
		 * Filters the registered starter sites.
		 *
		 * @param array $sites Sites keyed by slug.
		 */
		self::$sites = (array) apply_filters( 'pumppress_sites_registry', $sites );

		return self::$sites;
	}

	/**
	 * Returns one site, or null when it is not registered.
	 *
	 * Translates only that site unless the registry is filtered.
	 *
	 * @param string $slug Site slug.
	 * @return array|null
	 */
	public static function get( $slug ) {
		$slug = (string) $slug;

		if ( null === self::$sites && ! has_filter( 'pumppress_sites_registry' ) ) {
			if ( ! array_key_exists( $slug, self::$single ) ) {
				$raw                   = self::raw_sites();
				self::$single[ $slug ] = isset( $raw[ $slug ] ) ? self::localize( $raw[ $slug ] ) : null;
			}
			return self::$single[ $slug ];
		}

		$sites = self::all();
		return isset( $sites[ $slug ] ) ? $sites[ $slug ] : null;
	}

	/**
	 * Clears the per-request caches and the stored registry cache.
	 *
	 * @return void
	 */
	public static function reset() {
		self::$raw    = null;
		self::$sites  = null;
		self::$single = array();
		self::$styles = array();
		self::$fonts  = array();
		delete_transient( self::CACHE_KEY );
	}

	/**
	 * Absolute path of the sites folder, with trailing slash.
	 *
	 * @return string
	 */
	public static function sites_dir() {
		return PUMPPRESS_SITES_DIR . 'sites/';
	}

	/**
	 * Returns the decoded styles.json of a site.
	 *
	 * @param string $slug Site slug.
	 * @return array Empty array when the site has no valid styles file.
	 */
	public static function styles( $slug ) {
		$slug = (string) $slug;
		if ( isset( self::$styles[ $slug ] ) ) {
			return self::$styles[ $slug ];
		}

		$site = self::get( $slug );
		if ( null === $site || '' === $site['styles'] ) {
			return array();
		}

		$data                  = self::read_json( $site['dir'] . $site['styles'] );
		self::$styles[ $slug ] = is_array( $data ) ? $data : array();

		return self::$styles[ $slug ];
	}

	/**
	 * Returns a family of the shared font library, sites/_fonts/<family>/.
	 *
	 * Each library folder holds the woff2 files, their OFL.txt and a
	 * font.json with the font faces (sources relative to the folder). Sites
	 * reference a family by its folder name in styles.json
	 * ("fontLibrary": "lexend"), so starter sites share font files.
	 *
	 * @param string $family Library folder name.
	 * @return array|null Decoded font.json plus `url` (folder URL), or null.
	 */
	public static function font_library( $family ) {
		$family = (string) $family;
		if ( array_key_exists( $family, self::$fonts ) ) {
			return self::$fonts[ $family ];
		}

		self::$fonts[ $family ] = null;
		if ( self::is_valid_name( $family ) ) {
			$data = self::read_json( self::sites_dir() . '_fonts/' . $family . '/font.json' );
			if ( is_array( $data ) && ! empty( $data['fontFace'] ) && is_array( $data['fontFace'] ) ) {
				$data['url']            = PUMPPRESS_SITES_URL . 'sites/_fonts/' . $family . '/';
				self::$fonts[ $family ] = $data;
			}
		}

		return self::$fonts[ $family ];
	}

	/**
	 * Absolute path of a pattern file of a site, or null when it does not exist.
	 *
	 * @param string $slug    Site slug.
	 * @param string $pattern Pattern name (file name without .php).
	 * @return string|null
	 */
	public static function pattern_file( $slug, $pattern ) {
		$site = self::get( $slug );
		if ( null === $site || ! self::is_valid_name( $pattern ) ) {
			return null;
		}

		$file = $site['dir'] . 'patterns/' . $pattern . '.php';
		return is_readable( $file ) ? $file : null;
	}

	/**
	 * Renders a pattern file and returns its block markup.
	 *
	 * Pattern files are PHP so they can use translation functions, the shared
	 * block library (includes/blocks.php) and the pumppress_sites_asset_url()
	 * and pumppress_sites_page_url() helpers.
	 *
	 * @param string $slug    Site slug.
	 * @param string $pattern Pattern name.
	 * @return string Markup, or an empty string when the pattern is missing.
	 */
	public static function render_pattern( $slug, $pattern ) {
		$file = self::pattern_file( $slug, $pattern );
		if ( null === $file ) {
			return '';
		}

		// A pattern file either returns its markup as a string (patterns
		// assembled from the block builders) or is a static template with
		// escaped PHP tags. Nothing is sent to the browser here: the markup
		// is captured and saved as post content by the importer.
		ob_start();
		$returned = include $file;
		$markup   = (string) ob_get_clean();
		if ( is_string( $returned ) ) {
			$markup .= $returned;
		}
		return trim( $markup );
	}

	/**
	 * Public URL of a file inside a site folder of the plugin.
	 *
	 * Used for fonts and admin previews. Images in patterns use
	 * Assets::url() instead, which points at the copy in uploads.
	 *
	 * @param string $slug          Site slug.
	 * @param string $relative_path Path relative to the site folder.
	 * @return string URL, or an empty string for an unknown site or unsafe path.
	 */
	public static function asset_url( $slug, $relative_path ) {
		$site = self::get( $slug );
		$path = self::clean_relative_path( $relative_path );

		if ( null === $site || '' === $path ) {
			return '';
		}

		return $site['url'] . $path;
	}

	/**
	 * Normalizes a relative path and rejects anything that leaves the folder.
	 *
	 * @param string $path Relative path, optionally starting with "./" or "file:./".
	 * @return string Clean path, or an empty string when unsafe.
	 */
	public static function clean_relative_path( $path ) {
		$path = str_replace( '\\', '/', (string) $path );
		if ( 0 === strpos( $path, 'file:' ) ) {
			$path = substr( $path, 5 );
		}
		$path = ltrim( preg_replace( '#^(\./)+#', '', $path ), '/' );

		if ( '' === $path || preg_match( '#(^|/)\.\.?(/|$)#', $path ) || ! preg_match( '#^[A-Za-z0-9._/-]+$#', $path ) ) {
			return '';
		}

		return $path;
	}

	/**
	 * Whether a pattern or page name is a safe file name.
	 *
	 * @param string $name Name.
	 * @return bool
	 */
	public static function is_valid_name( $name ) {
		return is_string( $name ) && 1 === preg_match( '/^[a-z0-9][a-z0-9-]*$/', $name );
	}

	/**
	 * Untranslated sites from the cache, rebuilt when the key changed.
	 *
	 * @return array<string, array>
	 */
	private static function raw_sites() {
		if ( null !== self::$raw ) {
			return self::$raw;
		}

		$key    = self::cache_key();
		$cached = get_transient( self::CACHE_KEY );
		if ( is_array( $cached ) && isset( $cached['key'], $cached['sites'] ) && $key === $cached['key'] && is_array( $cached['sites'] ) ) {
			self::$raw = $cached['sites'];
			return self::$raw;
		}

		self::$raw = self::build();
		set_transient(
			self::CACHE_KEY,
			array(
				'key'   => $key,
				'sites' => self::$raw,
			),
			DAY_IN_SECONDS
		);

		return self::$raw;
	}

	/**
	 * Cache key: plugin version plus a cheap fingerprint of the site files.
	 *
	 * @return string
	 */
	private static function cache_key() {
		$dir   = self::sites_dir();
		$mtime = is_dir( $dir ) ? (int) filemtime( $dir ) : 0;
		$key   = PUMPPRESS_SITES_VERSION . '|' . ( defined( 'PUMPPRESS_SITES_FIXTURES' ) ? 'fixtures' : 'sites' ) . '|' . $mtime;

		if ( defined( 'PUMPPRESS_SITES_FIXTURES' ) ) {
			$files = array_merge(
				(array) glob( $dir . '*', GLOB_ONLYDIR ),
				(array) glob( $dir . '*/site.json' ),
				(array) glob( $dir . '*/site.php' ),
				(array) glob( $dir . '*/patterns/*.php' )
			);
			$parts = array();
			foreach ( $files as $file ) {
				$parts[] = $file . ':' . (int) filemtime( $file );
			}
			$key .= '|' . md5( implode( ',', $parts ) );
		}

		return $key;
	}

	/**
	 * Reads every site.json and the headers of its pattern files.
	 *
	 * @return array<string, array>
	 */
	private static function build() {
		$sites = array();
		$files = glob( self::sites_dir() . '*/site.json' );

		foreach ( (array) $files as $file ) {
			$folder = basename( dirname( $file ) );

			if ( 0 === strpos( $folder, '_' ) && ! defined( 'PUMPPRESS_SITES_FIXTURES' ) ) {
				continue;
			}

			$site = self::parse( $file, $folder );
			if ( null !== $site ) {
				$site['patterns']       = self::read_pattern_headers( dirname( $file ) . '/patterns/' );
				$site['stylesheet']     = is_readable( dirname( $file ) . '/style.css' ) ? 'style.css' : '';
				$sites[ $site['slug'] ] = $site;
			}
		}

		ksort( $sites );

		return $sites;
	}

	/**
	 * Reads the headers of a site's pattern files.
	 *
	 * @param string $dir Patterns folder with trailing slash.
	 * @return array<string, array> Headers keyed by pattern name.
	 */
	private static function read_pattern_headers( $dir ) {
		$patterns = array();

		foreach ( (array) glob( $dir . '*.php' ) as $file ) {
			$name = basename( $file, '.php' );
			if ( ! self::is_valid_name( $name ) ) {
				continue;
			}

			$headers = get_file_data(
				$file,
				array(
					'title'         => 'Title',
					'description'   => 'Description',
					'categories'    => 'Categories',
					'keywords'      => 'Keywords',
					'viewportWidth' => 'Viewport Width',
					'inserter'      => 'Inserter',
				)
			);

			$patterns[ $name ] = array(
				'title'         => (string) $headers['title'],
				'description'   => (string) $headers['description'],
				'categories'    => self::split( $headers['categories'] ),
				'keywords'      => self::split( $headers['keywords'] ),
				'viewportWidth' => (int) $headers['viewportWidth'],
				'inserter'      => ! in_array( strtolower( trim( (string) $headers['inserter'] ) ), array( 'no', 'false' ), true ),
			);
		}

		ksort( $patterns );

		return $patterns;
	}

	/**
	 * Adds paths, URLs and the translated texts of site.php to a cached site.
	 *
	 * sites/<slug>/site.php returns:
	 *
	 *   return array(
	 *       'name'        => __( 'Harbour', 'pumpmedya-sites' ),
	 *       'sector'      => __( 'Restaurant', 'pumpmedya-sites' ),
	 *       'description' => __( '...', 'pumpmedya-sites' ),
	 *       'pages'       => array( 'home' => __( 'Home', 'pumpmedya-sites' ) ),
	 *       'patterns'    => array(
	 *           'home' => array(
	 *               'title'       => __( 'Harbour home', 'pumpmedya-sites' ),
	 *               'description' => __( '...', 'pumpmedya-sites' ),
	 *           ),
	 *       ),
	 *   );
	 *
	 * site.json keeps the structure and the English fallback. Pattern headers
	 * without an entry are translated like core translates theme pattern
	 * headers.
	 *
	 * @param array $site Cached site.
	 * @return array
	 */
	private static function localize( array $site ) {
		if ( empty( $site['dir'] ) ) {
			$site['dir'] = self::sites_dir() . $site['slug'] . '/';
		}
		if ( empty( $site['url'] ) ) {
			$site['url'] = PUMPPRESS_SITES_URL . 'sites/' . $site['slug'] . '/';
		}

		$texts = array();
		if ( is_readable( $site['dir'] . 'site.php' ) ) {
			$texts = include $site['dir'] . 'site.php';
			$texts = is_array( $texts ) ? $texts : array();
		}

		foreach ( array( 'name', 'sector', 'description' ) as $key ) {
			if ( isset( $texts[ $key ] ) && is_string( $texts[ $key ] ) && '' !== $texts[ $key ] ) {
				$site[ $key ] = $texts[ $key ];
			}
		}

		foreach ( array_keys( $site['pages'] ) as $page_slug ) {
			if ( isset( $texts['pages'][ $page_slug ] ) && is_string( $texts['pages'][ $page_slug ] ) && '' !== $texts['pages'][ $page_slug ] ) {
				$site['pages'][ $page_slug ]['title'] = $texts['pages'][ $page_slug ];
			}
		}

		$patterns = isset( $site['patterns'] ) && is_array( $site['patterns'] ) ? $site['patterns'] : array();
		foreach ( $patterns as $name => $pattern ) {
			foreach ( array( 'title', 'description' ) as $field ) {
				if ( isset( $texts['patterns'][ $name ][ $field ] ) && is_string( $texts['patterns'][ $name ][ $field ] ) ) {
					$patterns[ $name ][ $field ] = $texts['patterns'][ $name ][ $field ];
				} elseif ( '' !== $pattern[ $field ] ) {
					$patterns[ $name ][ $field ] = 'title' === $field
						? translate_with_gettext_context( $pattern[ $field ], 'Pattern title', 'pumpmedya-sites' ) // phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction,WordPress.WP.I18n.NonSingularStringLiteralText -- Same fallback core uses for pattern file headers.
						: translate_with_gettext_context( $pattern[ $field ], 'Pattern description', 'pumpmedya-sites' ); // phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction,WordPress.WP.I18n.NonSingularStringLiteralText -- Same as above.
				}
			}
		}
		$site['patterns'] = $patterns;

		return $site;
	}

	/**
	 * Parses and normalizes one site.json file.
	 *
	 * @param string $file   Absolute path of site.json.
	 * @param string $folder Folder name, which must match the slug.
	 * @return array|null Null when the file is invalid.
	 */
	private static function parse( $file, $folder ) {
		$data = self::read_json( $file );
		if ( ! is_array( $data ) || empty( $data['slug'] ) || $data['slug'] !== $folder || sanitize_key( $folder ) !== $folder ) {
			return null;
		}

		$pages = array();
		foreach ( isset( $data['pages'] ) ? (array) $data['pages'] : array() as $page ) {
			if ( ! is_array( $page ) || empty( $page['slug'] ) || ! self::is_valid_name( $page['slug'] ) || empty( $page['pattern'] ) || ! self::is_valid_name( $page['pattern'] ) ) {
				continue;
			}
			$pages[ $page['slug'] ] = array(
				'slug'     => $page['slug'],
				'title'    => isset( $page['title'] ) ? (string) $page['title'] : $page['slug'],
				'pattern'  => $page['pattern'],
				'front'    => ! empty( $page['front'] ),
				'template' => isset( $page['template'] ) ? sanitize_key( $page['template'] ) : 'page-no-title',
			);
		}

		$menu = array();
		foreach ( isset( $data['menu'] ) ? (array) $data['menu'] : array() as $page_slug ) {
			if ( is_string( $page_slug ) && isset( $pages[ $page_slug ] ) ) {
				$menu[] = $page_slug;
			}
		}

		return array(
			'slug'           => $folder,
			'name'           => isset( $data['name'] ) ? (string) $data['name'] : $folder,
			'sector'         => isset( $data['sector'] ) ? (string) $data['sector'] : '',
			'description'    => isset( $data['description'] ) ? (string) $data['description'] : '',
			'pages'          => $pages,
			'menu'           => $menu,
			'header_pattern' => isset( $data['header_pattern'] ) && self::is_valid_name( $data['header_pattern'] ) ? $data['header_pattern'] : '',
			'footer_pattern' => isset( $data['footer_pattern'] ) && self::is_valid_name( $data['footer_pattern'] ) ? $data['footer_pattern'] : '',
			'styles'         => isset( $data['styles'] ) ? self::clean_relative_path( $data['styles'] ) : '',
			// Raster logo (PNG, JPG or WebP) set as the site logo on import; the
			// Site Logo block cannot show SVG. Must be inside a copied folder.
			'logo'           => isset( $data['logo'] ) && preg_match( '/\.(png|jpe?g|webp)$/i', (string) $data['logo'] ) ? self::clean_relative_path( $data['logo'] ) : '',
		);
	}

	/**
	 * Splits a comma separated header value.
	 *
	 * @param string $value Header value.
	 * @return string[]
	 */
	private static function split( $value ) {
		return array_values( array_filter( array_map( 'trim', explode( ',', (string) $value ) ) ) );
	}

	/**
	 * Reads and decodes a local JSON file.
	 *
	 * @param string $file Absolute path.
	 * @return mixed Decoded data, or null.
	 */
	private static function read_json( $file ) {
		if ( ! is_readable( $file ) ) {
			return null;
		}

		return wp_json_file_decode( $file, array( 'associative' => true ) );
	}
}
