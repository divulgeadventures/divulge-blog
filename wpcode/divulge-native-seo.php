/**
 * Divulge Native SEO (translated titles and descriptions)
 *
 * Also needs the Cloudflare cache rule condition: not any(http.request.headers["x-gt-lang"][*] ne "")
 * (added 30 Dec 2026). Without it Cloudflare could show a translated title to English visitors.
 *
 * WPCode: Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet > paste everything below.
 * Insert Method: Auto Insert, Location: Run Everywhere > set to Active > Save.
 *
 * 1. Every hour, reads the approved titles and meta descriptions from translations/fr.md, it.md, es.md,
 *    de.md and nl.md in the GitHub repo.
 * 2. When GTranslate asks for a page (it sends the language in the X-GT-Lang header), puts that language's
 *    title and description into the page. Social sharing tags (og:, twitter:) stay with GTranslate.
 * 3. Protects both so GTranslate leaves them as written.
 *
 * Editing an English title no longer loses the translations. To change one, edit the .md file in the repo.
 * Needs the "Divulge Native SEO" rule in .htaccess (right after "# END LSCACHE"), so GTranslate skips
 * LiteSpeed's stored English page while visitors still get the fast stored copy:
 *   <IfModule LiteSpeed>
 *   RewriteEngine On
 *   RewriteCond %{HTTP:X-GT-Lang} !^$
 *   RewriteRule .* - [E=Cache-Control:no-cache]
 *   </IfModule>
 *
 * Normal visitors always get the English page unchanged. Deactivate the snippet to undo everything.
 *
 * Check it or run it now: Tools > Divulge Native SEO.
 */

// ---- Settings -------------------------------------------------------------
// 'all' = every page that has a text in the files, or comma-separated paths to limit it.
if ( ! defined( 'DVG_NSEO_PAGES' ) ) define( 'DVG_NSEO_PAGES', '/ngorongoro-crater-cost/' );
if ( ! defined( 'DVG_NSEO_LANGS' ) ) define( 'DVG_NSEO_LANGS', 'fr,it,es,de,nl' );
if ( ! defined( 'DVG_NSEO_SOURCE' ) ) define( 'DVG_NSEO_SOURCE', 'https://raw.githubusercontent.com/divulgeadventures/divulge-blog/main/translations/' );
// ---------------------------------------------------------------------------

if ( ! function_exists( 'dvg_nseo_pages' ) ) {
	function dvg_nseo_pages() {
		if ( 'all' === DVG_NSEO_PAGES ) {
			$paths = array();
			foreach ( (array) get_option( 'dvg_nseo_data', array() ) as $rows ) {
				$paths += (array) $rows;
			}
			ksort( $paths );
			return array_keys( $paths );
		}
		return array_filter( array_map( 'trim', explode( ',', DVG_NSEO_PAGES ) ) );
	}

	// Reads one .md file into array( '/path/' => array( title, description ) ). The newest block wins.
	function dvg_nseo_parse( $md, $lang ) {
		$out = array();
		foreach ( array_slice( preg_split( '/^### /m', str_replace( "\r", '', $md ) ), 1 ) as $block ) {
			if ( ! preg_match( '#^/' . preg_quote( $lang, '#' ) . '(/\S*)[^\n]*status: (?:pasted|to paste|live)#', $block, $p ) ) {
				continue;
			}
			if ( preg_match( '/^- Title[^:\n]*: (.+)$/m', $block, $t ) && preg_match( '/^- Meta description[^:\n]*: (.+)$/m', $block, $d ) ) {
				$out[ $p[1] ] = array( trim( $t[1] ), trim( $d[1] ) );
			}
		}
		return $out;
	}

	function dvg_nseo_sync() {
		$old = (array) get_option( 'dvg_nseo_data', array() );
		$new = $old;
		$log = array();
		foreach ( explode( ',', DVG_NSEO_LANGS ) as $lang ) {
			$r = wp_remote_get( DVG_NSEO_SOURCE . $lang . '.md', array( 'timeout' => 20 ) );
			if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
				$log[] = $lang . ': could not read the file, kept the last good copy';
				continue;
			}
			$rows = dvg_nseo_parse( wp_remote_retrieve_body( $r ), $lang );
			if ( ! $rows ) {
				$log[] = $lang . ': no texts found in the file, kept the last good copy';
				continue;
			}
			$new[ $lang ] = $rows;
			$log[]        = $lang . ': ' . count( $rows ) . ' pages';
		}
		if ( $new !== $old ) {
			update_option( 'dvg_nseo_data', $new, false );
		}
		update_option( 'dvg_nseo_log', array( 'time' => wp_date( 'j M Y, H:i' ), 'log' => $log ), false );
		return $log;
	}

	// Swaps the title and description tags in the finished page. Returns the page untouched if anything is off.
	function dvg_nseo_swap( $html, $title, $desc ) {
		$end = stripos( $html, '</head>' );
		if ( false === $end ) {
			return $html;
		}
		$head = substr( $html, 0, $end );
		$new  = preg_replace_callback( '#<title\b[^>]*>.*?</title>#is', function () use ( $title ) {
			return '<title class="notranslate" translate="no">' . esc_html( $title ) . '</title>';
		}, $head, 1 );
		if ( null === $new ) {
			return $html;
		}
		// GTranslate ignores "notranslate" on descriptions and looks for name="description" in lower case.
		// HTML treats the name the same in any case, so "Description" keeps the approved text as written.
		$new = preg_replace_callback( '#<meta\b[^>]*\bname=(["\'])description\1[^>]*>#i', function () use ( $desc ) {
			return '<meta name="Description" class="notranslate" translate="no" content="' . esc_attr( $desc ) . '" />';
		}, $new, 1 );
		return ( null === $new ) ? $html : $new . substr( $html, $end );
	}
}

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_nseo_sync' ) ) {
		wp_schedule_event( time() + 30, 'hourly', 'dvg_nseo_sync' );
	}
} );
add_action( 'dvg_nseo_sync', 'dvg_nseo_sync' );

add_action( 'template_redirect', function () {
	if ( is_admin() || is_user_logged_in() || is_feed() || is_404() ) {
		return;
	}
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	if ( ! in_array( $path, dvg_nseo_pages(), true ) ) {
		return;
	}

	$lang = isset( $_SERVER['HTTP_X_GT_LANG'] ) ? strtolower( trim( (string) $_SERVER['HTTP_X_GT_LANG'] ) ) : '';
	if ( '' === $lang ) {
		return; // a normal visitor
	}
	// For every language, also those without a text here: GTranslate shares one stored original between
	// languages, so "no-cache" is needed each time. It also keeps translated copies out of LiteSpeed.
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	do_action( 'litespeed_control_set_nocache', 'Divulge Native SEO' );
	if ( ! headers_sent() ) {
		header( 'Cache-Control: no-cache, no-store, must-revalidate, max-age=0' );
	}
	$data = (array) get_option( 'dvg_nseo_data', array() );
	if ( ! in_array( $lang, explode( ',', DVG_NSEO_LANGS ), true ) || empty( $data[ $lang ][ $path ] ) ) {
		return;
	}
	list( $title, $desc ) = $data[ $lang ][ $path ];
	if ( ! headers_sent() ) {
		header( 'X-DVG-Native-SEO: ' . $lang );
	}
	ob_start( function ( $html ) use ( $title, $desc ) {
		return dvg_nseo_swap( $html, $title, $desc );
	} );
}, 0 );

// Tools > Divulge Native SEO: "Sync now" button and the last result.
add_action( 'admin_menu', function () {
	add_management_page( 'Divulge Native SEO', 'Divulge Native SEO', 'manage_options', 'dvg-native-seo', function () {
		if ( isset( $_POST['dvg_nseo_now'] ) && check_admin_referer( 'dvg_nseo_now' ) ) {
			dvg_nseo_sync();
			echo '<div class="notice notice-success"><p>Synced.</p></div>';
		}
		$last = get_option( 'dvg_nseo_log' );
		$data = (array) get_option( 'dvg_nseo_data', array() );
		echo '<div class="wrap"><h1>Divulge Native SEO</h1><p>Uses the approved translated titles and descriptions from GitHub. Runs every hour.</p><form method="post">';
		wp_nonce_field( 'dvg_nseo_now' );
		echo '<p><button type="submit" name="dvg_nseo_now" value="1" class="button button-primary">Sync now</button></p></form>';
		echo '<p><strong>Last sync:</strong> ' . ( $last ? esc_html( $last['time'] . ' | ' . implode( ' | ', $last['log'] ) ) : 'not run yet' ) . '</p>';
		foreach ( dvg_nseo_pages() as $path ) {
			echo '<h2>' . esc_html( $path ) . '</h2><table class="widefat striped"><tbody>';
			foreach ( explode( ',', DVG_NSEO_LANGS ) as $lang ) {
				$row = isset( $data[ $lang ][ $path ] ) ? $data[ $lang ][ $path ] : array( 'No text in the file', '' );
				echo '<tr><td>' . esc_html( $lang ) . '</td><td>' . esc_html( $row[0] ) . '</td><td>' . esc_html( $row[1] ) . '</td></tr>';
			}
			echo '</tbody></table>';
		}
		echo '</div>';
	} );
} );
