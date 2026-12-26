/**
 * Divulge – Old-address fixes (WPCode snippet 15915: PHP Snippet, Auto Insert, Run Everywhere)
 * WordPress remembers old post addresses and Rank Math keeps saved shortcuts; both can send an
 * old address to the wrong page before any Rank Math rule runs. Addresses listed here go straight
 * to the right page (301). Add a line to fix another one.
 */
// Runs as soon as WPCode loads the snippet: before Rank Math's saved shortcuts and WordPress's old-address memory.
$dvg_old_map = array(
	'/destination/mount-kilimanjaro/' => '/mount-kilimanjaro/',
	'/destination/kilimanjaro/'       => '/mount-kilimanjaro/',
);
$dvg_old_path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : '';
$dvg_old_path = rtrim( (string) $dvg_old_path, '/' ) . '/';
if ( ! is_admin() && isset( $dvg_old_map[ $dvg_old_path ] ) ) {
	header( 'X-Redirect-By: Divulge old-address fix' );
	header( 'Location: ' . home_url( $dvg_old_map[ $dvg_old_path ] ), true, 301 );
	exit;
}
