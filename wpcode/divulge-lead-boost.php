/**
 * Divulge Lead Boost
 * WPCode: Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet > paste everything below.
 * Insert Method: Auto Insert, Location: Run Everywhere > set to Active > Save.
 *
 * 1. Trip prices: replaces every old "Price on request" wording on priced trips with the trip's live
 *    "From USD x" price (description, overview, FAQs, cost notes, SEO description). Runs a minute after
 *    activation and then daily, so it also catches any trip changed later. Originals are backed up.
 * 2. Trip pages: a trust line under the review bar (TRA licence, 7th place free for groups, pay separately).
 * 3. Blog posts: hides the sitewide "Featured Trips" widget (it always showed the same Rwanda trips) and
 *    shows 3 safaris that match the post, with prices; trip boxes that link one trip also get its price.
 * 4. Free "Kenya & Tanzania Safari Price Guide 2027" (PDF) signup box on blog posts, and anywhere with
 *    the shortcode [divulge_guide]. The guide is emailed, bookings@ gets each lead, and the lead is
 *    recorded in Matomo ("Lead" / "Guide download") and the Meta Pixel (Lead).
 *
 * 5. Guide leads get automatic follow-ups from the sales address on Day 1, Day 3 and Day 7 (with an unsubscribe link);
 *    press "Stop follow-ups" in Tools > Divulge Lead Boost once a lead replies.
 * Team building packages are excluded from all of the above (and put back as they were).
 * Tools > Divulge Lead Boost: run the price fix now, see the log, download subscribers (CSV).
 * Public read-only log (no emails): /wp-json/dvg/v1/lead-boost-log
 */

if ( ! defined( 'DVG_LB_LICENCE' ) )    define( 'DVG_LB_LICENCE', 'TRA1/47/C01/25894' );
if ( ! defined( 'DVG_LB_NOTIFY' ) )     define( 'DVG_LB_NOTIFY', 'sales@divulgeadventures.com' );
// Reply check: the password of the mailbox above (sales@). Leave empty to turn the automatic reply check off.
if ( ! defined( 'DVG_LB_IMAP_PASS' ) )  define( 'DVG_LB_IMAP_PASS', '' );
if ( ! defined( 'DVG_LB_GUIDE_SRC' ) )  define( 'DVG_LB_GUIDE_SRC', 'https://raw.githubusercontent.com/divulgeadventures/divulge-blog/main/assets/kenya-tanzania-safari-price-guide-2027.pdf' );

/* ---------- 1. "Price on request" -> live From price ---------- */

function dvg_lb_price( $id ) {
	$p = (float) get_post_meta( $id, '_s_price', true );
	if ( $p <= 0 ) {
		$p = (float) get_post_meta( $id, 'wp_travel_engine_setting_trip_price', true );
	}
	return $p > 0 ? number_format( $p ) : '';
}

// True when text still has old "price on request" wording (or a leftover "we quote personally" sentence).
function dvg_lb_needs( $s ) {
	return is_string( $s ) && ( stripos( $s, 'price on request' ) !== false || stripos( $s, 'one fixed price' ) !== false || stripos( $s, 'quote every group personally' ) !== false );
}

function dvg_lb_fix_text( $html, $p ) {
	if ( ! dvg_lb_needs( $html ) ) {
		return $html;
	}
	$box  = 'From USD ' . $p . ' per adult sharing (budget friendly, low season, mid-range lodges).';
	$tags = '((?:\s*<\/?(?:strong|b|em|span)[^>]*>)*)';
	// "Price on request." (often in bold) plus the "we prepare every quote personally" sentence after it.
	$html = preg_replace_callback(
		'/(?:Price on request\.|From USD [\d,]+ per adult sharing \(budget friendly, low season, mid-range lodges\)\.)' . $tags . '\s*(The cost depends|Group prices depend)[^<]*?(fixed price|every group personally)\./iu',
		function ( $m ) use ( $box ) {
			if ( stripos( $m[2], 'group' ) !== false ) {
				return $box . $m[1] . ' For every 6 paying travellers the 7th place is free, travellers can pay separately, and we confirm the final group price in your written quote.';
			}
			return $box . $m[1] . ' Your final price depends on your travel dates, group size and the lodges you choose, and we confirm it in your written quote.';
		},
		$html
	);
	$html = preg_replace( '/Price on request;/iu', 'From USD ' . $p . ' per adult sharing;', $html );
	$html = preg_replace( '/Price on request\./iu', $box, $html );
	$html = preg_replace( '/price on request/iu', 'from USD ' . $p . ' per adult sharing', $html );
	return $html;
}

// Team building packages are left out of everything this snippet does.
function dvg_lb_is_tb( $id ) {
	if ( preg_match( '/team[\s-]*building/i', get_the_title( $id ) ) ) {
		return true;
	}
	foreach ( get_object_taxonomies( 'trip' ) as $tax ) {
		$terms = get_the_terms( $id, $tax );
		if ( is_array( $terms ) ) {
			foreach ( $terms as $t ) {
				if ( preg_match( '/team[\s-]*building/i', $t->slug . ' ' . $t->name ) ) {
					return true;
				}
			}
		}
	}
	return false;
}

// Puts a team building trip back exactly as it was before this snippet changed it.
function dvg_lb_restore( $id ) {
	$b = get_post_meta( $id, '_dvg_lb_backup', true );
	if ( ! is_array( $b ) ) {
		return '';
	}
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_content' => $b['post_content'], 'post_excerpt' => $b['post_excerpt'] ), array( 'ID' => $id ) );
	if ( isset( $b['settings'] ) && is_array( $b['settings'] ) ) {
		update_post_meta( $id, 'wp_travel_engine_setting', wp_slash( $b['settings'] ) );
	}
	if ( isset( $b['rank_math_description'] ) ) {
		update_post_meta( $id, 'rank_math_description', wp_slash( $b['rank_math_description'] ) );
	}
	delete_post_meta( $id, '_dvg_lb_backup' );
	clean_post_cache( $id );
	return $id . ' (team building: restored)';
}

function dvg_lb_fix_deep( $v, $p, &$hit ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = dvg_lb_fix_deep( $x, $p, $hit );
		}
		return $v;
	}
	if ( dvg_lb_needs( $v ) ) {
		$hit = true;
		return dvg_lb_fix_text( $v, $p );
	}
	return $v;
}

function dvg_lb_run_prices() {
	$ids     = get_posts( array( 'post_type' => 'trip', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ), 'numberposts' => -1, 'fields' => 'ids' ) );
	$changed = array();
	$noprice = array();
	foreach ( $ids as $id ) {
		if ( dvg_lb_is_tb( $id ) ) {
			$r = dvg_lb_restore( $id );
			if ( $r ) {
				$changed[] = $r;
			}
			continue;
		}
		$post = get_post( $id );
		$set  = get_post_meta( $id, 'wp_travel_engine_setting', true );
		$desc = (string) get_post_meta( $id, 'rank_math_description', true );
		$all  = $post->post_content . $post->post_excerpt . $desc . ( is_array( $set ) ? wp_json_encode( $set ) : '' );
		if ( ! dvg_lb_needs( $all ) ) {
			continue;
		}
		$p = dvg_lb_price( $id );
		if ( '' === $p ) {
			$noprice[] = $id;
			continue;
		}
		if ( ! metadata_exists( 'post', $id, '_dvg_lb_backup' ) ) {
			update_post_meta( $id, '_dvg_lb_backup', wp_slash( array( 'time' => current_time( 'mysql' ), 'post_content' => $post->post_content, 'post_excerpt' => $post->post_excerpt, 'settings' => $set, 'rank_math_description' => $desc ) ) );
		}
		$fields = array();
		$upd    = array( 'ID' => $id );
		if ( dvg_lb_needs( $post->post_content ) ) {
			$upd['post_content'] = dvg_lb_fix_text( $post->post_content, $p );
			$fields[]            = 'description';
		}
		if ( dvg_lb_needs( $post->post_excerpt ) ) {
			$upd['post_excerpt'] = dvg_lb_fix_text( $post->post_excerpt, $p );
			$fields[]            = 'excerpt';
		}
		if ( count( $upd ) > 1 ) {
			// Direct update: no revision, no "post updated" hooks, so nothing gets re-shared to social or Google.
			global $wpdb;
			unset( $upd['ID'] );
			$wpdb->update( $wpdb->posts, $upd, array( 'ID' => $id ) );
		}
		if ( is_array( $set ) ) {
			$hit = false;
			$new = dvg_lb_fix_deep( $set, $p, $hit );
			if ( $hit ) {
				update_post_meta( $id, 'wp_travel_engine_setting', wp_slash( $new ) );
				$fields[] = 'overview/FAQs';
			}
		}
		if ( dvg_lb_needs( $desc ) ) {
			update_post_meta( $id, 'rank_math_description', dvg_lb_fix_text( $desc, $p ) );
			$fields[] = 'SEO description';
		}
		clean_post_cache( $id );
		$changed[] = $id . ' (USD ' . $p . ': ' . implode( ', ', $fields ) . ')';
	}
	if ( $changed && function_exists( 'dvg_fix_purge_caches' ) ) {
		dvg_fix_purge_caches();
	} elseif ( $changed ) {
		do_action( 'litespeed_purge_all' );
	}
	$log   = get_option( 'dvg_lb_log', array() );
	$log[] = array( 'time' => current_time( 'mysql' ), 'trips_fixed' => count( $changed ), 'fixed' => $changed, 'no_price_left_unchanged' => $noprice );
	update_option( 'dvg_lb_log', array_slice( $log, -10 ), false );
	dvg_lb_guide_url( true );
	return $changed;
}

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_lb_daily' ) ) {
		wp_schedule_event( time() + 60, 'daily', 'dvg_lb_daily' );
	}
} );
add_action( 'dvg_lb_daily', 'dvg_lb_run_prices' );

/* ---------- 2. Trust line on trip pages ---------- */

add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! is_singular( 'trip' ) || ! in_the_loop() || ! is_main_query() || dvg_lb_is_tb( get_the_ID() ) ) {
		return $content;
	}
	$done  = true;
	$tick  = '<span style="color:#C97A3D; font-weight:bold;">&#10003;</span> ';
	$items = array(
		'Licensed tour operator, TRA ' . DVG_LB_LICENCE,
		'Groups: every 7th place free',
		'Travellers can pay separately',
	);
	$line = '<p class="dvg-trust-line" style="margin:6px 0 14px; font-size:14px; line-height:1.9; color:#043D0E;">' . $tick . implode( ' &nbsp; ' . $tick, array_map( 'esc_html', $items ) ) . '</p>';
	return $line . $content;
}, 9 );

/* ---------- 3. Blog posts: matching trips with prices ---------- */

function dvg_lb_countries() {
	return array(
		'Kenya'    => array( 'kenya', 'masai mara', 'maasai mara', 'amboseli', 'samburu', 'tsavo', 'nakuru', 'naivasha', 'nairobi', 'diani', 'mombasa', 'lamu', 'watamu', 'laikipia', 'ol pejeta', 'meru', 'lewa', 'hell', 'mount kenya', 'mt kenya', 'shimba' ),
		'Tanzania' => array( 'tanzania', 'serengeti', 'ngorongoro', 'tarangire', 'manyara', 'zanzibar', 'kilimanjaro', 'arusha', 'ndutu', 'ruaha', 'nyerere', 'natron' ),
		'Uganda'   => array( 'uganda', 'bwindi', 'kibale', 'murchison', 'queen elizabeth', 'kidepo' ),
		'Rwanda'   => array( 'rwanda', 'volcanoes', 'akagera', 'nyungwe', 'kigali', 'kivu' ),
		'Botswana' => array( 'botswana', 'okavango', 'chobe', 'moremi', 'kalahari', 'victoria falls' ),
		'Namibia'  => array( 'namibia', 'etosha', 'sossusvlei', 'damaraland', 'skeleton coast' ),
	);
}

// The country a post is mostly about ('' if none).
function dvg_lb_country( $post_id ) {
	$title = strtolower( get_the_title( $post_id ) );
	$body  = strtolower( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$best  = '';
	$top   = 0;
	foreach ( dvg_lb_countries() as $c => $words ) {
		$s = 0;
		foreach ( $words as $w ) {
			$s += 6 * substr_count( $title, $w ) + substr_count( $body, $w );
		}
		if ( $s > $top ) {
			$top  = $s;
			$best = $c;
		}
	}
	return $best;
}

// On Botswana and Namibia posts: links to Kenya and Tanzania, the destinations we want to rank most.
function dvg_lb_east_africa_box( $post_id ) {
	if ( ! in_array( dvg_lb_country( $post_id ), array( 'Botswana', 'Namibia' ), true ) ) {
		return '';
	}
	$a = 'style="color:#043D0E; font-weight:bold;"';
	return '<div class="dvg-ea-links" style="background-color:#eef4ef; border-left:5px solid #043D0E; border-radius:6px; padding:16px 20px; margin:25px 0;">'
		. '<p style="margin:0 0 8px; font-size:17px; font-weight:bold; color:#043D0E;">Thinking about East Africa too?</p>'
		. '<p style="margin:0; font-size:15px; line-height:1.7; color:#333333;">Kenya and Tanzania share the Great Migration and Africa’s best-known parks. See our <a href="https://divulgeadventures.com/destinations/kenya-safari/" ' . $a . '>Kenya safari packages</a> and <a href="https://divulgeadventures.com/destinations/tanzania-safari/" ' . $a . '>Tanzania safari packages</a>, or see both countries on the <a href="https://divulgeadventures.com/trip/12-days-magical-kenya-tanzania-safari/" ' . $a . '>12 Day Magical Kenya and Tanzania Safari</a>.</p></div>';
}

function dvg_lb_days( $title ) {
	return preg_match( '/(\d+)\s*-?\s*days?/i', $title, $m ) ? (int) $m[1] : 0;
}

function dvg_lb_match_trips( $post_id ) {
	$key  = 'dvg_lb_mt4_' . $post_id;
	$hit  = get_transient( $key );
	if ( is_array( $hit ) ) {
		return $hit;
	}
	$title = strtolower( get_the_title( $post_id ) );
	$body  = strtolower( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$best  = dvg_lb_country( $post_id );
	$countries = $best ? array( $best ) : array( 'Kenya', 'Tanzania' );
	$terms     = array();
	foreach ( $countries as $c ) {
		$t = get_term_by( 'name', $c, 'destination' );
		if ( $t ) {
			$terms[] = (int) $t->term_id;
		}
	}
	$q = array( 'post_type' => 'trip', 'post_status' => 'publish', 'numberposts' => 80, 'fields' => 'ids' );
	if ( $terms ) {
		$q['tax_query'] = array( array( 'taxonomy' => 'destination', 'field' => 'term_id', 'terms' => $terms ) );
	}
	$words   = $best ? dvg_lb_countries()[ $best ] : array();
	$daytrip = ( strpos( $title, 'day trip' ) !== false || strpos( $title, 'excursion' ) !== false );
	$scored  = array();
	foreach ( get_posts( $q ) as $tid ) {
		if ( '' === dvg_lb_price( $tid ) || dvg_lb_is_tb( $tid ) ) {
			continue;
		}
		$tt   = strtolower( get_the_title( $tid ) );
		$days = dvg_lb_days( $tt );
		if ( ! $daytrip && $days > 0 && $days < 3 ) {
			continue;
		}
		$s = 0;
		foreach ( $words as $w ) {
			if ( strpos( $tt, $w ) !== false ) {
				$s += strpos( $title, $w ) !== false ? 10 : ( substr_count( $body, $w ) > 1 ? 2 : 0 );
			}
		}
		foreach ( array( 'migration', 'river crossing', 'honeymoon', 'family', 'luxury', 'budget', 'beach', 'gorilla', 'chimp', 'birding', 'photograph', 'camera', 'walking', 'fly-in', 'climb', 'trek', 'student', 'study', 'group', 'golf', 'yoga', 'camping', 'incentive', 'corporate', 'club', 'celebration', 'school', 'team building' ) as $theme ) {
			if ( strpos( $tt, $theme ) === false ) {
				continue;
			}
			// Themed trips (incentive, club, family...) only rank high on posts about that theme.
			$s += strpos( $title, $theme ) !== false ? 8 : -6;
		}
		$scored[ $tid ] = $s * 1000 + $tid / 100000;
	}
	arsort( $scored );
	$ids = array_slice( array_keys( $scored ), 0, 3 );
	set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

function dvg_lb_trip_cards( $post_id ) {
	$ids = dvg_lb_match_trips( $post_id );
	if ( ! $ids ) {
		return '';
	}
	$cards = '';
	foreach ( $ids as $tid ) {
		$url   = get_permalink( $tid );
		$img   = get_the_post_thumbnail_url( $tid, 'medium_large' );
		$name  = get_the_title( $tid );
		$days  = dvg_lb_days( $name );
		$cards .= '<div style="flex:1 1 220px; background:#ffffff; border:1px solid #e3d6c6; border-radius:10px; overflow:hidden; display:flex; flex-direction:column;">'
			. ( $img ? '<a href="' . esc_url( $url ) . '"><img src="' . esc_url( $img ) . '" alt="' . esc_attr( $name ) . '" loading="lazy" style="width:100%; height:160px; object-fit:cover; display:block; margin:0;" /></a>' : '' )
			. '<div style="padding:14px; display:flex; flex-direction:column; flex:1;">'
			. '<a href="' . esc_url( $url ) . '" style="color:#043D0E; font-weight:bold; font-size:15px; line-height:1.4; text-decoration:none;">' . esc_html( $name ) . '</a>'
			. '<p style="margin:8px 0 12px; font-size:14px; color:#333333;">' . ( $days ? $days . ' days &middot; ' : '' ) . '<strong style="color:#C97A3D;">From USD ' . esc_html( dvg_lb_price( $tid ) ) . '</strong> per adult</p>'
			. '<a href="' . esc_url( $url ) . '" style="margin-top:auto; display:inline-block; text-align:center; background-color:#043D0E; color:#ffffff; padding:10px 18px; border-radius:30px; text-decoration:none; font-weight:bold; font-size:14px;">View itinerary</a>'
			. '</div></div>';
	}
	return '<div class="dvg-match-trips" style="background-color:#f6efe7; border-radius:10px; padding:20px; margin:25px 0;">'
		. '<p style="margin:0 0 14px; font-size:18px; font-weight:bold; color:#043D0E;">Safaris that match this guide</p>'
		. '<div style="display:flex; flex-wrap:wrap; gap:14px;">' . $cards . '</div></div>';
}

// Adds the trip's From price to green trip boxes that link straight to one trip.
function dvg_lb_price_boxes( $content ) {
	return preg_replace_callback( '#(<div style="background-color:\#eef4ef;[^"]*">)(.*?)(</div>)#is', function ( $m ) {
		if ( stripos( $m[2], 'From USD' ) !== false || ! preg_match( '#href="https?://(?:www\.)?divulgeadventures\.com/trip/([^/"]+)/?"#i', $m[2], $s ) ) {
			return $m[0];
		}
		$trip = get_page_by_path( $s[1], OBJECT, 'trip' );
		$p    = ( $trip && ! dvg_lb_is_tb( $trip->ID ) ) ? dvg_lb_price( $trip->ID ) : '';
		if ( '' === $p ) {
			return $m[0];
		}
		$price = '<p style="margin:0 0 14px 0; font-size:16px; font-weight:bold; color:#C97A3D;">From USD ' . esc_html( $p ) . ' per adult sharing</p>';
		$inner = preg_replace( '#<a #i', $price . '<a ', $m[2], 1 );
		return $m[1] . $inner . $m[3];
	}, $content );
}

// Inserts $html before the $n-th <h2 (counted from the end when $n < 0); appends if there are too few.
function dvg_lb_insert( $content, $html, $n ) {
	preg_match_all( '#<h2[\s>]#i', $content, $mm, PREG_OFFSET_CAPTURE );
	$h = $mm[0];
	if ( count( $h ) < 3 ) {
		return $content . $html;
	}
	$i   = $n < 0 ? count( $h ) + $n : min( $n, count( $h ) - 1 );
	$pos = $h[ max( 1, $i ) ][1];
	return substr( $content, 0, $pos ) . $html . substr( $content, $pos );
}

add_filter( 'the_content', function ( $content ) {
	if ( is_admin() || is_feed() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	static $done = false;
	if ( $done ) {
		return $content;
	}
	$done    = true;
	$id      = get_the_ID();
	$content = dvg_lb_price_boxes( $content );
	if ( strpos( $content, 'dvg-guide-box' ) === false ) {
		$content = dvg_lb_insert( $content, dvg_lb_guide_box(), 2 );
	}
	return dvg_lb_insert( $content, dvg_lb_east_africa_box( $id ) . dvg_lb_trip_cards( $id ), -1 );
}, 30 );

// Guide box at the end of the homepage and the Group Safaris pages.
add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! in_the_loop() || ! is_main_query() || strpos( $content, 'dvg-guide-box' ) !== false ) {
		return $content;
	}
	$id    = get_queried_object_id();
	$group = get_page_by_path( 'group-safaris' );
	$gid   = $group ? (int) $group->ID : 0;
	if ( ! is_front_page() && ! ( is_page() && $gid && ( $id === $gid || (int) wp_get_post_parent_id( $id ) === $gid ) ) ) {
		return $content;
	}
	$done = true;
	return $content . '<div style="max-width:860px; margin:30px auto; padding:0 16px;">' . dvg_lb_guide_box() . '</div>';
}, 40 );

// Hide the "Featured Trips" sidebar widget on blog posts (the matching trips above replace it).
add_filter( 'widget_display_callback', function ( $instance, $widget, $args ) {
	if ( ! is_singular( 'post' ) || ! is_array( $instance ) ) {
		return $instance;
	}
	$text = ( isset( $instance['title'] ) ? $instance['title'] : '' ) . ' ' . ( isset( $instance['content'] ) ? $instance['content'] : '' );
	if ( stripos( $text, 'featured trip' ) !== false || ( isset( $widget->id_base ) && stripos( $widget->id_base, 'featured' ) !== false && stripos( $widget->id_base, 'trip' ) !== false ) ) {
		if ( ! get_option( 'dvg_lb_widget_hidden' ) ) {
			update_option( 'dvg_lb_widget_hidden', $widget->id_base, false );
		}
		return false;
	}
	return $instance;
}, 10, 3 );

/* ---------- 4. Free price guide signup ---------- */

// The guide PDF is copied from GitHub into the Media Library (so links point at divulgeadventures.com,
// which helps the email reach the inbox). It is copied again whenever assets/guide-version.txt changes.
function dvg_lb_guide_url( $fetch = false ) {
	$g = get_option( 'dvg_lb_guide', array() );
	if ( ! $fetch ) {
		return ! empty( $g['url'] ) ? $g['url'] : DVG_LB_GUIDE_SRC;
	}
	$r   = wp_remote_get( str_replace( 'kenya-tanzania-safari-price-guide-2027.pdf', 'guide-version.txt', DVG_LB_GUIDE_SRC ), array( 'timeout' => 15 ) );
	$ver = ( ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) ) ? trim( wp_remote_retrieve_body( $r ) ) : '1';
	if ( ! empty( $g['url'] ) && isset( $g['ver'] ) && $g['ver'] === $ver ) {
		return $g['url'];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = download_url( DVG_LB_GUIDE_SRC, 90 );
	if ( is_wp_error( $tmp ) ) {
		return ! empty( $g['url'] ) ? $g['url'] : DVG_LB_GUIDE_SRC;
	}
	$att = media_handle_sideload( array( 'name' => 'divulge-kenya-tanzania-safari-price-guide-2027.pdf', 'tmp_name' => $tmp ), 0, 'Kenya and Tanzania Safari Price Guide 2027' );
	if ( is_wp_error( $att ) ) {
		@unlink( $tmp );
		return ! empty( $g['url'] ) ? $g['url'] : DVG_LB_GUIDE_SRC;
	}
	if ( ! empty( $g['id'] ) ) {
		wp_delete_attachment( (int) $g['id'], true );
	}
	$g = array( 'ver' => $ver, 'id' => $att, 'url' => wp_get_attachment_url( $att ) );
	update_option( 'dvg_lb_guide', $g, false );
	return $g['url'];
}

function dvg_lb_guide_box() {
	$ok   = isset( $_GET['dvg_guide'] ) && 'ok' === $_GET['dvg_guide'];
	$here = esc_url( ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . strtok( $_SERVER['REQUEST_URI'], '?' ) );
	$wrap = '<div id="dvg-guide" class="dvg-guide-box" style="background-color:#043D0E; color:#ffffff; border-radius:10px; padding:22px; margin:25px 0;">';
	if ( $ok ) {
		return $wrap . '<p style="margin:0 0 10px; font-size:18px; font-weight:bold; color:#ffffff;">Your safari price guide is on its way</p>'
			. '<p style="margin:0 0 16px; font-size:14px; color:#ffffff; line-height:1.6;">We have emailed it to you. You can also open it now. Can’t see our email? Check your spam or promotions folder and mark it as not spam, so our itinerary and quote reach you too.</p>'
			. '<a href="' . esc_url( dvg_lb_guide_url() ) . '" target="_blank" rel="noopener" style="display:inline-block; background-color:#C97A3D; color:#ffffff; padding:12px 28px; border-radius:30px; text-decoration:none; font-weight:bold;">Open the Price Guide (PDF)</a>'
			. '<script>window._paq=window._paq||[];_paq.push(["trackEvent","Lead","Guide download",location.pathname]);if(typeof fbq==="function"){fbq("track","Lead",{content_name:"Price guide"});}</script></div>';
	}
	$in = 'width:100%; box-sizing:border-box; padding:11px 12px; border-radius:6px; border:0; margin:0 0 10px; font-size:15px; color:#1b1b1b; background:#ffffff;';
	return $wrap
		. '<p style="margin:0 0 6px; font-size:13px; font-weight:bold; letter-spacing:1px; color:#C97A3D;">FREE PDF</p>'
		. '<p style="margin:0 0 8px; font-size:19px; font-weight:bold; color:#ffffff;">Kenya &amp; Tanzania Safari Price Guide 2027</p>'
		. '<p style="margin:0 0 14px; font-size:14px; color:#ffffff; line-height:1.6;">Real "from" prices for 18 popular safaris, how seasons and lodge levels change the cost, and how groups save. Sent straight to your inbox.</p>'
		. '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. '<input type="hidden" name="action" value="dvg_guide" /><input type="hidden" name="back" value="' . $here . '" />'
		. '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute; left:-9999px;" aria-hidden="true" />'
		. '<input type="text" name="fname" placeholder="First name" required style="' . $in . '" />'
		. '<input type="email" name="email" placeholder="Email address" required style="' . $in . '" />'
		. '<select name="when" style="' . $in . '"><option value="">When are you thinking of travelling?</option><option>Jan - Mar 2027</option><option>Apr - Jun 2027</option><option>Jul - Oct 2027</option><option>Nov - Dec 2027</option><option>2028 or later</option><option>Not sure yet</option></select>'
		. '<label style="display:block; font-size:13px; line-height:1.5; margin:2px 0 12px; color:#ffffff;"><input type="checkbox" name="agree" value="1" required style="margin-right:6px;" />Email me the guide and occasional safari tips from Divulge Adventures. I can unsubscribe at any time.</label>'
		. '<button type="submit" style="background-color:#C97A3D; color:#ffffff; padding:12px 28px; border:0; border-radius:30px; font-weight:bold; font-size:15px; cursor:pointer;">Send Me the Free Guide</button>'
		. '</form></div>';
}
add_shortcode( 'divulge_guide', 'dvg_lb_guide_box' );

function dvg_lb_guide_submit() {
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : home_url( '/' );
	if ( strpos( $back, home_url() ) !== 0 ) {
		$back = home_url( '/' );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$name  = isset( $_POST['fname'] ) ? sanitize_text_field( wp_unslash( $_POST['fname'] ) ) : '';
	$name  = function_exists( 'mb_convert_case' ) ? mb_convert_case( mb_strtolower( $name, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' ) : ucwords( strtolower( $name ) );
	$when  = isset( $_POST['when'] ) ? sanitize_text_field( wp_unslash( $_POST['when'] ) ) : '';
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$rk    = 'dvg_lb_rl_' . md5( $ip );
	$tries = (int) get_transient( $rk );
	if ( ! empty( $_POST['website'] ) || ! is_email( $email ) || empty( $_POST['agree'] ) || $tries >= 5 ) {
		wp_safe_redirect( $back . '#dvg-guide' );
		exit;
	}
	set_transient( $rk, $tries + 1, HOUR_IN_SECONDS );
	$subs   = get_option( 'dvg_lb_subs', array() );
	$subs[] = array( 'time' => current_time( 'mysql' ), 'ts' => time(), 'name' => $name, 'email' => $email, 'when' => $when, 'page' => $back, 'fu' => 0, 'stop' => 0, 'tok' => wp_generate_password( 20, false ) );
	update_option( 'dvg_lb_subs', array_slice( $subs, -5000 ), false );

	$pdf     = dvg_lb_guide_url();
	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Adventures <' . DVG_LB_NOTIFY . '>', 'Reply-To: ' . DVG_LB_NOTIFY );
	$hi      = $name ? 'Hi ' . esc_html( $name ) . ',' : 'Hello,';
	$body    = '<p>' . $hi . '</p><p>Thank you for downloading our Kenya &amp; Tanzania Safari Price Guide 2027.</p>'
		. '<p><a href="' . esc_url( $pdf ) . '" style="background:#C97A3D;color:#ffffff;padding:10px 22px;border-radius:24px;text-decoration:none;font-weight:bold;">Open the Price Guide (PDF)</a></p>'
		. '<p>Every safari in the guide can be tailored to your dates, group and budget. Reply to this email, message us on <a href="https://wa.me/254706223888">WhatsApp +254 706 223888</a> or <a href="https://divulgeadventures.com/safari-proposal-request/">request your free quote</a>, and we will send you a day-by-day itinerary with an exact price.</p>'
		. '<p>Kind regards,<br />Erick M<br />Tour Consultant, Divulge Adventures<br />+254 706 223888 | bookings@divulgeadventures.com<br /><a href="https://www.divulgeadventures.com">www.divulgeadventures.com</a></p>';
	$GLOBALS['dvg_lb_mail'] = true; // adds a plain-text version (see phpmailer_init below)
	wp_mail( $email, 'Your Kenya & Tanzania Safari Price Guide 2027', $body, $headers );
	wp_mail( DVG_LB_NOTIFY, 'New guide lead: ' . ( $name ? $name : $email ), '<p>Name: ' . esc_html( $name ) . '<br />Email: ' . esc_html( $email ) . '<br />Travelling: ' . esc_html( $when ? $when : 'not given' ) . '<br />Signed up on: ' . esc_html( $back ) . '</p>', array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Website <' . DVG_LB_NOTIFY . '>', 'Reply-To: ' . $email ) );
	$GLOBALS['dvg_lb_mail'] = false;

	wp_safe_redirect( add_query_arg( 'dvg_guide', 'ok', $back ) . '#dvg-guide' );
	exit;
}
add_action( 'phpmailer_init', function ( $m ) {
	if ( ! empty( $GLOBALS['dvg_lb_mail'] ) && $m->isHTML() ) {
		$txt       = preg_replace( '#<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>#i', '$2 ($1)', str_replace( array( '<br />', '</p>' ), array( "\n", "\n\n" ), $m->Body ) );
		$m->AltBody = trim( html_entity_decode( wp_strip_all_tags( $txt ), ENT_QUOTES, 'UTF-8' ) );
	}
} );
add_action( 'admin_post_nopriv_dvg_guide', 'dvg_lb_guide_submit' );
add_action( 'admin_post_dvg_guide', 'dvg_lb_guide_submit' );

/* ---------- Automatic follow-ups for guide leads ---------- */
// Day 1, Day 3 and Day 7 emails from the sales address. Stops when the lead replies by email,
// unsubscribes, or you press "Stop follow-ups" (Tools > Divulge Lead Boost), e.g. after a WhatsApp reply.

function dvg_lb_mail_wrap( $html, $tok ) {
	$unsub = add_query_arg( 'dvg_unsub', $tok, home_url( '/' ) );
	return $html . '<p>Kind regards,<br />Erick M<br />Tour Consultant, Divulge Adventures<br />WhatsApp +254 706 223888 | ' . DVG_LB_NOTIFY . '<br /><a href="https://www.divulgeadventures.com">www.divulgeadventures.com</a></p>'
		. '<p style="font-size:12px;color:#777777;">You are receiving this because you downloaded our safari price guide. <a href="' . esc_url( $unsub ) . '" style="color:#777777;">Unsubscribe</a></p>';
}

function dvg_lb_send_fu( $r, $subject, $html ) {
	$unsub = add_query_arg( 'dvg_unsub', $r['tok'], home_url( '/' ) );
	$h     = array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Adventures <' . DVG_LB_NOTIFY . '>', 'Reply-To: ' . DVG_LB_NOTIFY, 'List-Unsubscribe: <' . $unsub . '>, <mailto:' . DVG_LB_NOTIFY . '?subject=unsubscribe>' );
	$GLOBALS['dvg_lb_mail'] = true;
	$ok = wp_mail( $r['email'], $subject, dvg_lb_mail_wrap( $html, $r['tok'] ), $h );
	$GLOBALS['dvg_lb_mail'] = false;
	return $ok;
}

function dvg_lb_topic( $r ) {
	$pid = url_to_postid( $r['page'] );
	return array( $pid, $pid ? get_the_title( $pid ) : '' );
}

// Stops follow-ups for any lead who has emailed the sales mailbox since signing up (checked hourly, no credits used).
function dvg_lb_check_replies( &$subs ) {
	if ( ! DVG_LB_IMAP_PASS ) {
		return 'off (no mailbox password set)';
	}
	if ( ! function_exists( 'imap_open' ) ) {
		return 'not available (the PHP IMAP extension is off on the server)';
	}
	$open = array();
	foreach ( $subs as $i => $r ) {
		if ( isset( $r['fu'] ) && empty( $r['stop'] ) && $r['fu'] < 3 ) {
			$open[] = $i;
		}
	}
	if ( ! $open ) {
		return 'ok, no open leads (' . current_time( 'mysql' ) . ')';
	}
	imap_timeout( IMAP_OPENTIMEOUT, 8 );
	imap_timeout( IMAP_READTIMEOUT, 8 );
	$mb    = false;
	$errs  = array();
	$saved = get_option( 'dvg_lb_imap_box' );
	$boxes = array(
		'{127.0.0.1:993/imap/ssl/novalidate-cert}INBOX',
		'{127.0.0.1:143/imap/notls}INBOX',
		'{127.0.0.1:143/imap/tls/novalidate-cert}INBOX',
		'{localhost:993/imap/ssl/novalidate-cert}INBOX',
		'{localhost:143/imap/notls}INBOX',
		'{198.54.114.253:993/imap/ssl/novalidate-cert}INBOX',
		'{' . gethostname() . ':993/imap/ssl/novalidate-cert}INBOX',
	);
	if ( $saved ) {
		array_unshift( $boxes, $saved );
	}
	foreach ( array_unique( $boxes ) as $box ) {
		$mb = @imap_open( $box, DVG_LB_NOTIFY, DVG_LB_IMAP_PASS, OP_READONLY, 1 );
		if ( $mb ) {
			update_option( 'dvg_lb_imap_box', $box, false );
			break;
		}
		$e      = imap_errors();
		$errs[] = preg_replace( '/[{}]|INBOX|\/imap|novalidate-cert/', '', $box ) . ' = ' . ( $e ? end( $e ) : 'failed' );
	}
	if ( ! $mb ) {
		return 'could not open the mailbox. Tried: ' . implode( ' | ', $errs );
	}
	$n = 0;
	foreach ( $open as $i ) {
		$since = gmdate( 'j-M-Y', (int) $subs[ $i ]['ts'] - DAY_IN_SECONDS );
		$found = imap_search( $mb, 'FROM "' . str_replace( '"', '', $subs[ $i ]['email'] ) . '" SINCE "' . $since . '"' );
		if ( $found ) {
			$subs[ $i ]['stop'] = 3;
			$n++;
		}
	}
	imap_close( $mb );
	imap_errors();
	return 'ok (' . current_time( 'mysql' ) . '), ' . $n . ' new repl' . ( 1 === $n ? 'y' : 'ies' ) . ' found';
}

function dvg_lb_run_followups() {
	$subs = get_option( 'dvg_lb_subs', array() );
	$now  = time();
	$sent = 0;
	$before = wp_json_encode( $subs );
	update_option( 'dvg_lb_reply_check', dvg_lb_check_replies( $subs ), false );
	if ( wp_json_encode( $subs ) !== $before ) {
		$sent++; // make sure the stops are saved
	}
	foreach ( $subs as $i => $r ) {
		if ( ! isset( $r['fu'] ) || ! empty( $r['stop'] ) || $r['fu'] >= 3 || empty( $r['ts'] ) ) {
			continue; // older test signups have no follow-up data and are skipped
		}
		$age  = $now - (int) $r['ts'];
		$hi   = $r['name'] ? 'Hi ' . esc_html( $r['name'] ) . ',' : 'Hello,';
		$when = $r['when'] && 'Not sure yet' !== $r['when'] ? 'travelling in ' . esc_html( $r['when'] ) : 'planning a safari';
		list( $pid, $topic ) = dvg_lb_topic( $r );
		$about = $topic ? ' I saw you were reading about ' . esc_html( $topic ) . '.' : '';
		if ( 0 === (int) $r['fu'] && $age >= DAY_IN_SECONDS ) {
			$html = '<p>' . $hi . '</p><p>Thank you for downloading our Kenya &amp; Tanzania Safari Price Guide.' . $about . ' You mentioned you are ' . $when . '.</p>'
				. '<p>To put together a free itinerary and exact quote for you, could you tell me:</p><ol><li>How many people are travelling, and are there any children?</li><li>Roughly how many days do you have?</li><li>Would you like a beach finish (Zanzibar, Diani or Watamu) after the safari?</li></ol>'
				. '<p>Just reply to this email, or message me on <a href="https://wa.me/254706223888">WhatsApp +254 706 223888</a> if that is easier.</p>';
			dvg_lb_send_fu( $r, 'Your safari plans' . ( $r['when'] && 'Not sure yet' !== $r['when'] ? ' for ' . $r['when'] : '' ), $html );
			$subs[ $i ]['fu'] = 1;
			$sent++;
		} elseif ( 1 === (int) $r['fu'] && $age >= 3 * DAY_IN_SECONDS ) {
			$ids   = $pid && 'post' === get_post_type( $pid ) ? dvg_lb_match_trips( $pid ) : array( 7380, 7364 );
			$items = '';
			foreach ( array_slice( $ids, 0, 2 ) as $tid ) {
				$price  = dvg_lb_price( $tid );
				$items .= '<li><a href="' . esc_url( get_permalink( $tid ) ) . '">' . esc_html( get_the_title( $tid ) ) . '</a>' . ( $price ? ', from USD ' . esc_html( $price ) . ' per adult' : '' ) . '</li>';
			}
			$html = '<p>' . $hi . '</p><p>In case it helps while you plan, here are two safaris our guests love:</p><ul>' . $items . '</ul>'
				. '<p>Both are private and can be changed to suit your dates, group and lodge level. If you are travelling as a group, for every 6 paying travellers the 7th place is free.</p>'
				. '<p>Would you like me to tailor one of these for you? Reply with your dates and group size and I will send a day-by-day itinerary with an exact price.</p>';
			dvg_lb_send_fu( $r, 'Two safari ideas for you', $html );
			$subs[ $i ]['fu'] = 2;
			$sent++;
		} elseif ( 2 === (int) $r['fu'] && $age >= 7 * DAY_IN_SECONDS ) {
			$html = '<p>' . $hi . '</p><p>I will not keep filling your inbox, so this is my last note for now.</p>'
				. '<p>Whenever you are ready to plan, reply to this email or send me a quick message on <a href="https://wa.me/254706223888">WhatsApp +254 706 223888</a>, or <a href="https://divulgeadventures.com/safari-proposal-request/">request your free quote</a>. Our Nairobi team will send you an itinerary within 24 hours.</p>';
			dvg_lb_send_fu( $r, 'Whenever you are ready to plan your safari', $html );
			$subs[ $i ]['fu'] = 3;
			$sent++;
		}
	}
	if ( $sent ) {
		update_option( 'dvg_lb_subs', $subs, false );
	}
}
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_lb_fu' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'dvg_lb_fu' );
	}
	if ( isset( $_GET['dvg_unsub'] ) ) {
		$tok  = sanitize_text_field( wp_unslash( $_GET['dvg_unsub'] ) );
		$subs = get_option( 'dvg_lb_subs', array() );
		foreach ( $subs as $i => $r ) {
			if ( ! empty( $r['tok'] ) && hash_equals( $r['tok'], $tok ) ) {
				$subs[ $i ]['stop'] = 2;
				update_option( 'dvg_lb_subs', $subs, false );
			}
		}
		wp_die( 'You have been unsubscribed from Divulge Adventures emails. You can still reach us any time on WhatsApp +254 706 223888.', 'Unsubscribed', array( 'response' => 200 ) );
	}
} );
add_action( 'dvg_lb_fu', 'dvg_lb_run_followups' );

/* ---------- Admin page and public log ---------- */

add_action( 'admin_menu', function () {
	add_management_page( 'Divulge Lead Boost', 'Divulge Lead Boost', 'manage_options', 'dvg-lead-boost', function () {
		if ( isset( $_POST['dvg_lb_fu_now'] ) && check_admin_referer( 'dvg_lb' ) ) {
			dvg_lb_run_followups();
			echo '<div class="notice notice-success"><p>Reply check and follow-ups run: ' . esc_html( get_option( 'dvg_lb_reply_check', '' ) ) . '</p></div>';
		}
		if ( isset( $_POST['dvg_lb_run'] ) && check_admin_referer( 'dvg_lb' ) ) {
			$c = dvg_lb_run_prices();
			echo '<div class="notice notice-success"><p>Price fix done: ' . count( $c ) . ' trip(s) updated.</p></div>';
		}
		if ( isset( $_GET['dvg_stop'] ) && check_admin_referer( 'dvg_stop' ) ) {
			$all = get_option( 'dvg_lb_subs', array() );
			$k   = (int) $_GET['dvg_stop'];
			if ( isset( $all[ $k ] ) ) {
				$all[ $k ]['stop'] = 1;
				update_option( 'dvg_lb_subs', $all, false );
				echo '<div class="notice notice-success"><p>Follow-ups stopped for ' . esc_html( $all[ $k ]['email'] ) . '.</p></div>';
			}
		}
		$subs = get_option( 'dvg_lb_subs', array() );
		echo '<div class="wrap"><h1>Divulge Lead Boost</h1><p>Automatic reply check: ' . esc_html( get_option( 'dvg_lb_reply_check', 'not run yet' ) ) . '</p>';
		echo '<h2>Guide leads (latest 30)</h2><table class="widefat striped"><thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Travelling</th><th>Follow-ups</th><th></th></tr></thead><tbody>';
		$labels = array( 'Day 1 due', 'Day 1 sent', 'Day 3 sent', 'All sent' );
		foreach ( array_slice( array_reverse( $subs, true ), 0, 30, true ) as $k => $r ) {
			$stops = array( 1 => 'Stopped', 2 => 'Unsubscribed', 3 => 'Replied (stopped)' );
			$st    = ! isset( $r['fu'] ) ? 'n/a' : ( ! empty( $r['stop'] ) ? $stops[ (int) $r['stop'] ] : $labels[ min( 3, (int) $r['fu'] ) ] );
			$btn = ( isset( $r['fu'] ) && empty( $r['stop'] ) && (int) $r['fu'] < 3 ) ? '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'tools.php?page=dvg-lead-boost&dvg_stop=' . $k ), 'dvg_stop' ) ) . '">Stop follow-ups</a>' : '';
			echo '<tr><td>' . esc_html( $r['time'] ) . '</td><td>' . esc_html( $r['name'] ) . '</td><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( $r['when'] ) . '</td><td>' . esc_html( $st ) . '</td><td>' . $btn . '</td></tr>';
		}
		echo '</tbody></table><form method="post">';
		wp_nonce_field( 'dvg_lb' );
		echo '<p><button class="button button-primary" name="dvg_lb_run" value="1">Run the price fix now</button> <button class="button" name="dvg_lb_fu_now" value="1">Check replies and send follow-ups now</button></p></form>';
		echo '<p>Guide subscribers: <strong>' . count( $subs ) . '</strong> &nbsp; <a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dvg_lb_csv' ), 'dvg_lb_csv' ) ) . '">Download CSV</a></p>';
		echo '<h2>Recent runs</h2><pre style="white-space:pre-wrap;">' . esc_html( wp_json_encode( get_option( 'dvg_lb_log', array() ), JSON_PRETTY_PRINT ) ) . '</pre></div>';
	} );
} );

add_action( 'admin_post_dvg_lb_csv', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'dvg_lb_csv' ) ) {
		wp_die( 'Not allowed' );
	}
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=divulge-guide-subscribers.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'time', 'name', 'email', 'when', 'page' ) );
	foreach ( get_option( 'dvg_lb_subs', array() ) as $r ) {
		fputcsv( $out, array( $r['time'], $r['name'], $r['email'], $r['when'], $r['page'] ) );
	}
	exit;
} );

add_action( 'rest_api_init', function () {
	register_rest_route( 'dvg/v1', '/lead-boost-log', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$log = get_option( 'dvg_lb_log', array() );
			return array(
				'runs'                => $log,
				'featured_widget_hidden' => get_option( 'dvg_lb_widget_hidden', '' ),
				'guide'               => get_option( 'dvg_lb_guide', array() ),
				'guide_subscribers'   => count( get_option( 'dvg_lb_subs', array() ) ),
				'reply_check'         => get_option( 'dvg_lb_reply_check', 'not run yet' ),
			);
		},
	) );
} );
