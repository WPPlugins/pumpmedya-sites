<?php
/**
 * WP-CLI commands.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists and imports PumpPress starter sites.
 */
class CLI_Command {

	/**
	 * Lists the available starter sites.
	 *
	 * ## OPTIONS
	 *
	 * [--format=<format>]
	 * : Output format.
	 * ---
	 * default: table
	 * options:
	 *   - table
	 *   - csv
	 *   - json
	 *   - yaml
	 * ---
	 *
	 * ## EXAMPLES
	 *
	 *     wp pumpmedya-sites list
	 *
	 * @subcommand list
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Named arguments.
	 * @return void
	 */
	public function list_( $args, $assoc_args ) {
		$active = (string) get_option( Importer::OPTION_ACTIVE, '' );
		$rows   = array();

		foreach ( Site_Registry::all() as $site ) {
			$rows[] = array(
				'slug'   => $site['slug'],
				'name'   => $site['name'],
				'sector' => $site['sector'],
				'pages'  => count( $site['pages'] ),
				'active' => $site['slug'] === $active ? 'yes' : 'no',
			);
		}

		\WP_CLI\Utils\format_items(
			isset( $assoc_args['format'] ) ? $assoc_args['format'] : 'table',
			$rows,
			array( 'slug', 'name', 'sector', 'pages', 'active' )
		);
	}

	/**
	 * Imports a starter site.
	 *
	 * Copies the site's images to uploads and creates or updates its pages,
	 * front page, navigation, header, footer and global styles. Items changed
	 * by the site owner since the last import are skipped, and so is a front
	 * page the owner chose. Needs the PumpPress theme unless --force is given.
	 *
	 * ## OPTIONS
	 *
	 * <slug>
	 * : Site slug, see `wp pumpmedya-sites list`.
	 *
	 * [--dry-run]
	 * : List what would be created, updated and skipped without writing anything.
	 *
	 * [--credit]
	 * : Add a small "PumpPress by Pumpmedya" credit link to the footer.
	 *
	 * [--photos]
	 * : Download the site's photographs from pumpmedya.com and use them
	 * instead of the bundled illustrations.
	 *
	 * [--force]
	 * : Import even when the active theme is not PumpPress. The site's header,
	 * footer, colors and fonts then replace those of the active theme.
	 *
	 * [--format=<format>]
	 * : Output format.
	 * ---
	 * default: text
	 * options:
	 *   - text
	 *   - json
	 * ---
	 *
	 * ## EXAMPLES
	 *
	 *     wp pumpmedya-sites import harbour --dry-run
	 *     wp pumpmedya-sites import harbour --user=admin
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Named arguments.
	 * @return void
	 */
	public function import( $args, $assoc_args ) {
		$slug = sanitize_key( $args[0] );
		if ( null === Site_Registry::get( $slug ) ) {
			\WP_CLI::error( sprintf( 'Unknown site "%s". Run `wp pumpmedya-sites list`.', $slug ) );
		}

		$dry    = (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false );
		$json   = isset( $assoc_args['format'] ) && 'json' === $assoc_args['format'];
		$result = Importer::import(
			$slug,
			array(
				'dry_run' => $dry,
				'credit'  => (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'credit', false ),
				'photos'  => (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'photos', false ),
				'force'   => (bool) \WP_CLI\Utils\get_flag_value( $assoc_args, 'force', false ),
			)
		);

		if ( 'uploads' === $result['refused'] ) {
			if ( $json ) {
				\WP_CLI::line( (string) wp_json_encode( $result ) );
			}
			\WP_CLI::error( implode( ' ', $result['errors'] ) );
		}

		if ( 'theme' === $result['refused'] ) {
			if ( $json ) {
				\WP_CLI::line( (string) wp_json_encode( $result ) );
			}
			\WP_CLI::error( sprintf( 'The active theme is not PumpPress (%s). Activate PumpPress, or add --force to import into this theme anyway.', get_template() ) );
		}

		if ( $json ) {
			\WP_CLI::line( (string) wp_json_encode( $result ) );
		} else {
			$verbs = $dry
				? array(
					'created' => 'Would create',
					'updated' => 'Would update',
					'skipped' => 'Would skip',
				)
				: array(
					'created' => 'Created',
					'updated' => 'Updated',
					'skipped' => 'Skipped',
				);
			foreach ( array( 'created', 'updated' ) as $group ) {
				foreach ( $result[ $group ] as $item ) {
					\WP_CLI::line( $verbs[ $group ] . ': ' . $item );
				}
			}
			foreach ( $result['skipped'] as $item ) {
				$reason = isset( $result['reasons'][ $item ] ) ? $result['reasons'][ $item ] : '';
				\WP_CLI::line( $verbs['skipped'] . ': ' . $item . ' (' . Importer::reason_text( $reason ) . ')' );
			}
			foreach ( $result['errors'] as $error ) {
				\WP_CLI::warning( $error );
			}
			if ( ! empty( $result['skipped'] ) ) {
				\WP_CLI::warning( $dry ? 'Skipped items would be left as they are.' : 'Skipped items were left as they are.' );
			}
		}

		$summary = sprintf(
			$dry ? 'Dry run for %s, nothing was written: %d to create, %d to update, %d to skip.' : 'Imported %s: %d created, %d updated, %d skipped.',
			$slug,
			count( $result['created'] ),
			count( $result['updated'] ),
			count( $result['skipped'] )
		);

		if ( ! empty( $result['errors'] ) ) {
			\WP_CLI::error( $summary . ' ' . count( $result['errors'] ) . ' errors.' );
		}

		if ( ! $json ) {
			\WP_CLI::success( $summary );
		}
	}
}
