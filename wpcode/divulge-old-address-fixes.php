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
	// 31 Dec 2026: budget trips retired (Divulge is private mid-range, luxury and premium only).
	'/trip/4-day-budget-kenya-safari-masai-mara-lake-nakuru/' => '/trip/4-day-naivasha-nakuru-masai-mara-safari/',
	'/trip/5-day-budget-tanzania-camping-safari/' => '/trip/5-days-northern-tanzania-safari/',
	'/trip/5-day-budget-namibia-camping-safari/' => '/trip/5-days-namibia-adventure/',
	'/trip/7-day-botswana-family-camping-safari/' => '/trip/7-day-moremi-khwai-and-savuti/',
	'/trip/budget-rwanda-safari/' => '/trip/9-days-rwanda-safari/',
	'/trip/3-day-budget-uganda-safari-murchison-falls/' => '/trip/8-day-luxury-uganda-gorilla-chimpanzee-safari/',
	'/activities/budget-safaris/' => '/activities/luxury-safaris/',
	'/tanzania-safari-guide/' => '/tanzania-safari-cost/',
);
$dvg_old_path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : '';
$dvg_old_path = rtrim( (string) $dvg_old_path, '/' ) . '/';
if ( ! is_admin() && isset( $dvg_old_map[ $dvg_old_path ] ) ) {
	header( 'X-Redirect-By: Divulge old-address fix' );
	header( 'Location: ' . home_url( $dvg_old_map[ $dvg_old_path ] ), true, 301 );
	exit;
}
