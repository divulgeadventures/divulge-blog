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
 *    shows 3 safaris of 4 days or more that match the post (longer ones first, no climbs unless the post is
 *    about climbing), with prices; trip boxes that link one trip also get its price.
 * 4. Free "Kenya & Tanzania Safari Price Guide 2027" (PDF) signup box on blog posts, and anywhere with
 *    the shortcode [divulge_guide]. The guide is emailed, bookings@ gets each lead, and the lead is
 *    recorded in Matomo ("Lead" / "Guide download") and the Meta Pixel (Lead).
 *
 * 5. Guide leads get automatic follow-ups from the sales address on Day 1, Day 3 and Day 7 (with an unsubscribe link);
 *    press "Stop follow-ups" in Tools > Divulge Lead Boost once a lead replies.
 * 6. The guide comes in English, Spanish, German, French, Italian and Dutch: the language of the page
 *    (/es/, /de/, /fr/, /it/, /nl/) picks the PDF and the guide email. Optional WhatsApp number field.
 * 7. A pop-up guide offer on blog posts and trips (after 15 s, when leaving or at 60% of the page,
 *    once per visitor every 14 days).
 * 8. Quote form in 2 steps: contact details first. If someone stops after step 1, bookings@ gets an
 *    "Unfinished quote request" email after 45 minutes with their details.
 * 9. Homepage: a short quote form with a wildlife photo beside the free guide form. Requests go to bookings@
 *    and the client gets a confirmation email.
 * 10. Homepage slider: features six long Kenya and Tanzania safaris (runs once; afterwards change them with the
 *    "Featured" tick box on each trip, or in the slider's own settings in Elementor).
 * 11. Trip pages of 4 days or more: a short booking and payment summary, taken from the Terms and Conditions page.
 * 12. Short quote form (name, email, WhatsApp, when, travellers) near the top of every trip page and under the
 *     matching trips on blog posts. Goes to bookings@ like the homepage form.
 * 13. Kenya and Tanzania pages list safaris of 7 to 12 days first, then 4 to 6 days; day trips and climbs come last.
 * Team building packages are excluded from all of the above (and put back as they were).
 * Tools > Divulge Lead Boost: run the price fix now, see the log, download subscribers (CSV).
 * Public read-only log (no emails): /wp-json/dvg/v1/lead-boost-log
 */

if ( ! defined( 'DVG_LB_LICENCE' ) )    define( 'DVG_LB_LICENCE', 'TRA1/47/C01/25894' );
if ( ! defined( 'DVG_LB_NOTIFY' ) )     define( 'DVG_LB_NOTIFY', 'sales@divulgeadventures.com' );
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
	return is_string( $s ) && ( stripos( $s, 'price on request' ) !== false || stripos( $s, 'price is on request' ) !== false || stripos( $s, 'one fixed price' ) !== false || stripos( $s, 'quote every group personally' ) !== false );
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
	// "The price is on request" inside a sentence.
	$html = preg_replace_callback( '/\b(the )?price is on request(, so we )?/iu', function ( $m ) use ( $p ) {
		$cap = 'T' === substr( $m[0], 0, 1 ) || 'P' === substr( $m[0], 0, 1 );
		return ( $cap ? 'Prices' : 'prices' ) . ' start from USD ' . $p . ' per adult sharing' . ( empty( $m[2] ) ? '' : ', and we ' );
	}, $html );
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
	foreach ( dvg_lb_langs() as $l ) {
		dvg_lb_guide_url( true, $l );
	}
	dvg_lb_asset( 'home-quote-lion-buffalo.jpg' );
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
		'Licensed tour operator, No. ' . DVG_LB_LICENCE,
		'Groups: every 7th place free',
		'Travellers can pay separately',
	);
	$line = '<p class="dvg-trust-line" style="margin:6px 0 14px; font-size:14px; line-height:1.9; color:#043D0E;">' . $tick . implode( ' &nbsp; ' . $tick, array_map( 'esc_html', $items ) ) . '</p>';
	return $line . $content;
}, 9 );

/* ---------- 11. Booking terms on trips of 4 days or more (from /terms-and-conditions/) ---------- */

add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! is_singular( 'trip' ) || ! in_the_loop() || ! is_main_query() || dvg_lb_is_tb( get_the_ID() ) || dvg_lb_trip_days( get_the_ID() ) < 4 ) {
		return $content;
	}
	$done = true;
	// Hidden here (this spot is above the overview) and moved below the enquiry form by the script in the footer.
	return $content . '<div class="dvg-terms-box" hidden style="background-color:#f6efe7; border-left:5px solid #C97A3D; border-radius:6px; padding:16px 20px; margin:25px 0; color:#333333; font-size:15px; line-height:1.7;">'
		. '<p style="margin:0 0 8px; font-size:17px; font-weight:bold; color:#043D0E;">Booking and payment at a glance</p>'
		. '<ul style="margin:0 0 10px 18px; padding:0;">'
		. '<li><strong>Quote:</strong> free, tailor-made for your dates and group.</li>'
		. '<li><strong>Deposit:</strong> 30% to 40% to confirm your booking.</li>'
		. '<li><strong>Balance:</strong> due 2 to 4 weeks before the safari starts.</li>'
		. '<li><strong>Cancellation:</strong> 60 days or more before your start date, only the deposit is charged and what you paid is held as a travel credit for 18 months (less lodge charges and a US$250 admin fee). Charges are 50% at 30 to 59 days, 75% at 15 to 29 days and 100% at 14 days or less, on the amount already paid. Moving to a new date 15 days or more ahead has no charge. We recommend travel insurance.</li>'
		. '</ul><p style="margin:0;"><a href="https://divulgeadventures.com/terms-and-conditions/" style="color:#043D0E; font-weight:bold;">Read the full booking terms</a></p></div>';
}, 35 );

/* ---------- 12. Short quote form on trips and blog posts ---------- */

function dvg_lb_quick_box( $dest = '', $trip = false ) {
	$wrap = '<div id="dvg-quick" class="dvg-quick-box" style="background-color:#f6efe7; border:1px solid #e3d6c6; border-top:5px solid #C97A3D; border-radius:10px; padding:20px; margin:22px 0; color:#333333;">';
	if ( isset( $_GET['dvg_quick'] ) && 'ok' === $_GET['dvg_quick'] ) {
		return $wrap . '<p style="margin:0 0 8px; font-size:19px; font-weight:bold; color:#043D0E;">Thank you, your request is with our team</p>'
			. '<p style="margin:0 0 14px; font-size:15px; line-height:1.6;">We will send your free itinerary and price within 24 hours. Can’t wait? Chat with us now.</p>'
			. '<a href="https://wa.me/254706223888" target="_blank" rel="noopener" style="display:inline-block; background-color:#25D366; color:#ffffff; padding:12px 26px; border-radius:30px; text-decoration:none; font-weight:bold;">Chat on WhatsApp</a>'
			. '<script>window._paq=window._paq||[];_paq.push(["trackEvent","Lead","Quote form submitted",location.pathname]);if(typeof gtag==="function"){gtag("event","generate_lead",{form:"quick quote"});}if(typeof fbq==="function"){fbq("track","Lead",{content_name:"Quick quote"});}</script></div>';
	}
	$in  = 'width:100%; box-sizing:border-box; padding:11px 12px; border-radius:6px; border:1px solid #d9c9b5; margin:0; font-size:16px; color:#1b1b1b; background:#ffffff;';
	$sel = function ( $name, $first, $opts ) use ( $in ) {
		$o = '<option value="">' . $first . '</option>';
		foreach ( $opts as $x ) {
			$o .= '<option>' . esc_html( $x ) . '</option>';
		}
		return '<select name="' . $name . '" aria-label="' . esc_attr( $first ) . '" style="' . $in . '">' . $o . '</select>';
	};
	return $wrap
		. '<p style="margin:0 0 4px; font-size:19px; font-weight:bold; line-height:1.35; color:#043D0E;">' . ( $trip ? 'Get your exact price for this safari' : 'Want a price for your own dates?' ) . '</p>'
		. '<p style="margin:0 0 14px; font-size:15px; line-height:1.55;">Free tailor-made itinerary within 24 hours. Nothing to pay and no obligation.</p>'
		. '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. '<input type="hidden" name="action" value="dvg_quick" /><input type="hidden" name="back" class="dvg-back" value="' . esc_url( get_permalink() ) . '" /><input type="hidden" name="lang" class="dvg-lang" value="en" />'
		. ( $trip ? '<input type="hidden" name="dest" value="' . esc_attr( $dest ) . '" />' : '' )
		. '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute; left:-9999px;" aria-hidden="true" />'
		. '<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:10px; margin:0 0 12px;">'
		. '<input type="text" name="qname" placeholder="Your name" aria-label="Your name" autocomplete="name" required style="' . $in . '" />'
		. '<input type="email" name="email" placeholder="Email address" aria-label="Email address" autocomplete="email" required style="' . $in . '" />'
		. '<input type="tel" name="wa" placeholder="WhatsApp number" aria-label="WhatsApp number" autocomplete="tel" required minlength="7" style="' . $in . '" />'
		. ( $trip ? '' : $sel( 'dest', 'Where to?', array( 'Kenya', 'Tanzania', 'Kenya & Tanzania', 'Uganda', 'Rwanda', 'Botswana', 'Namibia', 'Not sure yet' ) ) )
		. $sel( 'when', 'When?', array( 'Jan - Mar 2027', 'Apr - Jun 2027', 'Jul - Oct 2027', 'Nov - Dec 2027', '2028 or later', 'Not sure yet' ) )
		. $sel( 'pax', 'How many travellers?', array( '1', '2', '3-4', '5-6', '7-12', '13+' ) )
		. '</div>'
		. '<label style="display:block; font-size:13px; line-height:1.5; margin:0 0 12px;"><input type="checkbox" name="agree" value="1" required style="margin-right:6px;" />I agree to the <a href="https://divulgeadventures.com/privacy-policy/" target="_blank" rel="noopener" style="color:#043D0E;">privacy policy</a>.</label>'
		. '<button type="submit" style="width:100%; background-color:#C97A3D; color:#ffffff; padding:14px 24px; border:0; border-radius:30px; font-weight:bold; font-size:16px; cursor:pointer;">Get My Free Quote</button>'
		. '</form></div>';
}

// Trip pages: right under the short introduction, above the Overview tabs.
add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! is_singular( 'trip' ) || ! in_the_loop() || ! is_main_query() || dvg_lb_is_tb( get_the_ID() ) ) {
		return $content;
	}
	$done = true;
	return $content . dvg_lb_quick_box( get_the_title(), true );
}, 34 );

// Moves the booking terms below the trip's enquiry form.
add_action( 'wp_footer', function () {
	if ( is_singular( 'trip' ) ) {
		echo '<script>(function(){var b=document.querySelector(".dvg-terms-box"),f=document.getElementById("wte_enquiry_form_scroll_wrapper");if(b&&f&&f.parentNode){f.parentNode.insertBefore(b,f.nextSibling);b.hidden=false;}})();</script>';
	}
}, 60 );

/* ---------- 13. Kenya and Tanzania pages: long safaris first ---------- */

function dvg_lb_trip_order( $term_id ) {
	$key = 'dvg_lb_order_' . $term_id;
	$ids = get_transient( $key );
	if ( is_array( $ids ) && $ids ) {
		return $ids;
	}
	$score = array();
	foreach ( get_posts( array( 'post_type' => 'trip', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'destination', 'field' => 'term_id', 'terms' => $term_id ) ) ) ) as $id ) {
		$t = get_the_title( $id );
		$d = dvg_lb_trip_days( $id );
		if ( dvg_lb_is_tb( $id ) || $d < 2 ) {
			$s = 0;
		} elseif ( dvg_lb_is_climb( $t ) ) {
			$s = 10;
		} elseif ( $d < 4 ) {
			$s = 20;
		} elseif ( preg_match( '/birding|student|study tour|incentive|club|golf|budget/i', $t ) ) {
			$s = 30;
		} else {
			$s = ( $d >= 7 && $d <= 12 ) ? 60 : ( $d < 7 ? 50 : 40 );
		}
		if ( 'yes' === get_post_meta( $id, 'wp_travel_engine_featured_trip', true ) ) {
			$s += 5;
		}
		$score[ $id ] = $s * 1000000 + $id;
	}
	arsort( $score );
	$ids = array_keys( $score );
	set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_tax( 'destination' ) || ! empty( $_GET['wte_orderby'] ) ) {
		return;
	}
	$slug = (string) $q->get( 'destination' );
	if ( ! preg_match( '/kenya|tanzania/i', $slug ) ) {
		return;
	}
	$term = get_term_by( 'slug', basename( $slug ), 'destination' );
	$ids  = $term ? dvg_lb_trip_order( (int) $term->term_id ) : array();
	if ( $ids ) {
		$q->set( 'post__in', $ids );
		$q->set( 'orderby', 'post__in' );
		$q->set( 'meta_key', '' );
	}
}, 999 );

/* ---------- 10. Homepage slider: long Kenya and Tanzania safaris ---------- */

if ( ! defined( 'DVG_LB_HOME_SET' ) ) define( 'DVG_LB_HOME_SET', '2026-12-22b' ); // change the date to apply the list below again

function dvg_lb_home_trips() {
	return array(
		'12-days-magical-kenya-tanzania-safari',
		'10-day-kenya-tanzania-safari-masai-mara-serengeti',
		'8-day-midrange-tanzania-safari',
		'8-days-tanzania-zanzibar-classic-safari-beach',
		'amboseli-nakuru-masai-mara-safari',
		'7-day-luxury-mara-river-crossing-safari',
	);
}

// Swaps a list of trip IDs in the slider's settings (only used if the slider lists trips by hand).
function dvg_lb_home_walk( $els, $ids, &$log ) {
	foreach ( $els as $i => $el ) {
		if ( isset( $el['widgetType'] ) && 0 === strpos( $el['widgetType'], 'wptravelengine-trips-slider' ) && isset( $el['settings'] ) && is_array( $el['settings'] ) ) {
			foreach ( $el['settings'] as $k => $v ) {
				if ( ! is_array( $v ) || ! $v || count( array_filter( $v, 'is_numeric' ) ) !== count( $v ) ) {
					continue;
				}
				$trips = array_filter( $v, function ( $x ) {
					return 'trip' === get_post_type( (int) $x );
				} );
				if ( count( $trips ) === count( $v ) ) {
					$els[ $i ]['settings'][ $k ] = array_map( 'strval', $ids );
					$log[] = 'slider list "' . $k . '" updated';
				}
			}
		}
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			$els[ $i ]['elements'] = dvg_lb_home_walk( $el['elements'], $ids, $log );
		}
	}
	return $els;
}

add_action( 'init', function () {
	if ( get_option( 'dvg_lb_home_set' ) === DVG_LB_HOME_SET || ! post_type_exists( 'trip' ) ) {
		return;
	}
	update_option( 'dvg_lb_home_set', DVG_LB_HOME_SET );
	$ids = array();
	foreach ( dvg_lb_home_trips() as $slug ) {
		$t = get_page_by_path( $slug, OBJECT, 'trip' );
		if ( $t && 'publish' === $t->post_status ) {
			$ids[] = (int) $t->ID;
		}
	}
	$log = array( 'trips found: ' . implode( ', ', $ids ) );
	if ( count( $ids ) < 4 ) {
		$log[] = 'stopped: fewer than 4 trips found, nothing changed';
		update_option( 'dvg_lb_home_log', $log, false );
		return;
	}
	$key = 'wp_travel_engine_featured_trip';
	$old = get_page_by_path( '8-days-rwanda-safari', OBJECT, 'trip' ); // was in the slider: shows how "Featured" is stored
	if ( $old ) {
		foreach ( get_post_meta( $old->ID ) as $k => $v ) {
			if ( false !== stripos( $k, 'featured' ) && 'yes' === $v[0] ) {
				$key = $k;
			}
		}
	}
	$log[] = 'featured field: ' . $key;
	$was = get_posts( array( 'post_type' => 'trip', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => $key, 'meta_value' => 'yes' ) );
	if ( ! get_option( 'dvg_lb_home_backup' ) ) {
		update_option( 'dvg_lb_home_backup', $was, false ); // trips featured before this change
	}
	foreach ( array_diff( $was, $ids ) as $id ) {
		delete_post_meta( $id, $key );
		clean_post_cache( $id );
	}
	foreach ( $ids as $id ) {
		update_post_meta( $id, $key, 'yes' );
		clean_post_cache( $id );
	}
	$log[] = 'featured before: ' . ( $was ? implode( ', ', $was ) : 'none found' );
	$front = (int) get_option( 'page_on_front' );
	$data  = $front ? json_decode( (string) get_post_meta( $front, '_elementor_data', true ), true ) : null;
	if ( is_array( $data ) ) {
		$n   = count( $log );
		$new = dvg_lb_home_walk( $data, $ids, $log );
		if ( count( $log ) > $n ) {
			update_post_meta( $front, '_dvg_lb_home_elementor_backup', wp_slash( wp_json_encode( $data ) ) );
			update_post_meta( $front, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
		}
	}
	update_option( 'dvg_lb_home_log', $log, false );
	dvg_lb_run_prices(); // also fixes the "price is on request" sentences straight away
	if ( function_exists( 'dvg_fix_purge_caches' ) ) {
		dvg_fix_purge_caches();
	} else {
		do_action( 'litespeed_purge_all' );
	}
}, 99 );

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

// Trip length: from the title, or the trip's own duration setting.
function dvg_lb_trip_days( $trip_id ) {
	$d = dvg_lb_days( get_the_title( $trip_id ) );
	if ( ! $d ) {
		$set = get_post_meta( $trip_id, 'wp_travel_engine_setting', true );
		if ( is_array( $set ) && ! empty( $set['trip_duration'] ) && ( empty( $set['trip_duration_unit'] ) || 'days' === $set['trip_duration_unit'] ) ) {
			$d = (int) $set['trip_duration'];
		}
	}
	return $d;
}

// Mountain climbs and treks (gorilla and chimp trekking do not count).
function dvg_lb_is_climb( $text ) {
	return (bool) preg_match( '/climb|kilimanjaro .*route|(mount|mt\.?) (kenya|meru)|lemosho|machame|marangu|rongai|margherita|rwenzori|lakes trek|chogoria|sirimon/i', $text );
}

function dvg_lb_match_trips( $post_id ) {
	$key  = 'dvg_lb_mt6_' . $post_id;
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
	$climb   = preg_match( '/climb|conquer|hiking|trekking|^(mount|mt\.?) |(kilimanjaro|mount kenya) routes?/i', $title ) && ! preg_match( '/gorilla|chimp/i', $title );
	$scored  = array();
	foreach ( get_posts( $q ) as $tid ) {
		if ( '' === dvg_lb_price( $tid ) || dvg_lb_is_tb( $tid ) ) {
			continue;
		}
		$tt   = strtolower( get_the_title( $tid ) );
		$days = dvg_lb_trip_days( $tid );
		if ( $days < 4 || ( ! $climb && dvg_lb_is_climb( $tt ) ) ) {
			continue; // Owner, 22 Dec 2026: only trips of 4 days or more.
		}
		$s = $days >= 7 ? 5 : 0; // longer safaris first
		if ( $climb && dvg_lb_is_climb( $tt ) ) {
			$s += 12;
		}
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
	$ids = array_values( array_filter( (array) $ids, function ( $t ) { return 'publish' === get_post_status( $t ); } ) ); // retired (draft) trips never show
	if ( ! $ids ) {
		return '';
	}
	$cards = '';
	foreach ( $ids as $tid ) {
		$url   = get_permalink( $tid );
		$img   = get_the_post_thumbnail_url( $tid, 'medium_large' );
		$name  = get_the_title( $tid );
		$days  = dvg_lb_trip_days( $tid );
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
	// Trips about halfway down the post, where more readers see them; the East Africa links stay near the end.
	$content = dvg_lb_insert( $content, dvg_lb_east_africa_box( $id ), -1 );
	return dvg_lb_insert( $content, dvg_lb_trip_cards( $id ) . ( preg_match( '/team[\s-]*building/i', get_the_title( $id ) ) ? '' : dvg_lb_quick_box() ), max( 3, (int) floor( preg_match_all( '#<h2[\s>]#i', $content ) / 2 ) ) );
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
	if ( is_front_page() ) {
		return $content . dvg_lb_home_duo();
	}
	return $content . '<div style="max-width:860px; margin:30px auto; padding:0 16px;">' . dvg_lb_guide_box() . '</div>';
}, 40 );

// Image kept in the blog repo's /assets folder, copied once into the Media Library.
function dvg_lb_asset( $file ) {
	$src = str_replace( 'kenya-tanzania-safari-price-guide-2027.pdf', $file, DVG_LB_GUIDE_SRC );
	$all = get_option( 'dvg_lb_assets', array() );
	if ( ! empty( $all[ $file ] ) ) {
		return $all[ $file ];
	}
	if ( ! is_admin() && ! wp_doing_cron() ) {
		return $src; // copied on the next daily run or "Run the price fix now"
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = download_url( $src, 60 );
	if ( is_wp_error( $tmp ) ) {
		return $src;
	}
	$att = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, 'Lion tackling a buffalo in the Masai Mara' );
	if ( is_wp_error( $att ) ) {
		@unlink( $tmp );
		return $src;
	}
	update_post_meta( $att, '_wp_attachment_image_alt', 'Lion tackling a buffalo in the Masai Mara' );
	$all[ $file ] = wp_get_attachment_url( $att );
	update_option( 'dvg_lb_assets', $all, false );
	return $all[ $file ];
}

// Homepage: short quote form (with photo) beside the free guide form.
function dvg_lb_home_duo() {
	$ok   = isset( $_GET['dvg_quick'] ) && 'ok' === $_GET['dvg_quick'];
	$here = esc_url( ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . strtok( $_SERVER['REQUEST_URI'], '?' ) );
	$in   = 'width:100%; box-sizing:border-box; padding:8px 10px; border-radius:6px; border:1px solid #e3d6c6; margin:0; font-size:14px; color:#1b1b1b; background:#ffffff;';
	$grid = '<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:8px; margin:0 0 10px;">';
	$up     = 'https://divulgeadventures.com/wp-content/uploads/';
	$slides = array(
		array( dvg_lb_asset( 'home-quote-lion-buffalo.jpg' ), 'Lion tackling a buffalo in the Masai Mara' ),
		array( $up . '2026/02/serengeti-wildebeest-migration-river-crossing-1024x683.jpg', 'Wildebeest crossing the Mara River during the Great Migration' ),
		array( $up . '2026/10/leopard-sleeping-next-to-its-catch-on-a-tree-branch-in-the-masai-mara-1024x683.jpg', 'Leopard resting beside its catch in the Masai Mara' ),
		array( $up . '2026/06/lion-standing-in-open-grassland-at-sunset.jpg', 'Lion standing in golden grass at sunset' ),
		array( $up . '2026/10/tanzania-park-fees.jpg', 'Cheetah on a fallen tree in the Serengeti' ),
		array( $up . '2026/10/herd-of-elephants-crossing-the-plains-below-kilimanjaro.jpg', 'Elephants crossing the plains below Kilimanjaro' ),
		array( $up . '2026/10/wildebeest-crossing-the-mara-river-during-the-great-migration.jpg', 'Wildebeest herds on the move in the Great Migration' ),
		array( $up . '2026/10/leopard-on-a-tree-branch-in-the-masai-mara.jpg', 'Leopard on a tree branch in the Masai Mara' ),
		array( $up . '2026/10/male-lion-walking-across-the-plains-of-the-masai-mara.jpg', 'Male lion walking across the Masai Mara plains' ),
		array( $up . '2026/10/male-lion-on-a-rock-in-the-serengeti.jpg', 'Male lion resting on a rock in the Serengeti' ),
	);
	$imgs = '';
	$dots = '';
	foreach ( $slides as $i => $sl ) {
		$imgs .= '<img src="' . esc_url( $sl[0] ) . '" alt="' . esc_attr( $sl[1] ) . '" ' . ( $i ? 'loading="lazy" ' : '' ) . 'style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; margin:0; opacity:' . ( $i ? '0' : '1' ) . '; transition:opacity .8s ease;" />';
		$dots .= '<button type="button" aria-label="Photo ' . ( $i + 1 ) . '" style="width:9px; height:9px; padding:0; border:0; border-radius:50%; margin:0 3px; cursor:pointer; background:' . ( $i ? 'rgba(255,255,255,.55)' : '#ffffff' ) . ';"></button>';
	}
	$img = '<div class="dvg-slider" style="position:absolute; inset:0;">' . $imgs
		. '<div style="position:absolute; left:0; right:0; bottom:10px; text-align:center; line-height:0;">' . $dots . '</div></div>'
		. '<script>(function(){var w=document.querySelectorAll(".dvg-slider");w.forEach(function(el){if(el.dataset.on)return;el.dataset.on=1;var im=el.querySelectorAll("img"),d=el.querySelectorAll("button"),n=0,t;function go(k){im[n].style.opacity=0;d[n].style.background="rgba(255,255,255,.55)";n=(k+im.length)%im.length;im[n].style.opacity=1;d[n].style.background="#fff";}function play(){clearInterval(t);t=setInterval(function(){go(n+1);},4500);}d.forEach(function(b,i){b.addEventListener("click",function(){go(i);play();});});el.addEventListener("mouseenter",function(){clearInterval(t);});el.addEventListener("mouseleave",play);play();});})();</script>';
	if ( $ok ) {
		$quote = '<div style="padding:22px;"><p style="margin:0 0 10px; font-size:19px; font-weight:bold; color:#043D0E;">Thank you, your request is with our team</p>'
			. '<p style="margin:0 0 16px; font-size:14px; color:#333333; line-height:1.6;">We will send your free tailor-made itinerary and quote within 24 hours. Can’t wait? Chat with us now.</p>'
			. '<a href="https://wa.me/254706223888" target="_blank" rel="noopener" style="display:inline-block; background-color:#25D366; color:#ffffff; padding:12px 26px; border-radius:30px; text-decoration:none; font-weight:bold;">Chat on WhatsApp</a>'
			. '<script>window._paq=window._paq||[];_paq.push(["trackEvent","Lead","Quote form submitted",location.pathname]);if(typeof fbq==="function"){fbq("track","Lead",{content_name:"Homepage quick quote"});}</script></div>';
	} else {
		$sel = function ( $name, $first, $opts ) use ( $in ) {
			$o = '<option value="">' . $first . '</option>';
			foreach ( $opts as $x ) {
				$o .= '<option>' . esc_html( $x ) . '</option>';
			}
			return '<select name="' . $name . '" style="' . $in . '">' . $o . '</select>';
		};
		$quote = '<div style="padding:16px 18px;"><p style="margin:0 0 4px; font-size:12px; font-weight:bold; letter-spacing:1px; color:#C97A3D;">FREE QUOTE IN 24 HOURS</p>'
			. '<p style="margin:0 0 10px; font-size:17px; font-weight:bold; color:#043D0E;">Plan your private safari</p>'
			. '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
			. '<input type="hidden" name="action" value="dvg_quick" /><input type="hidden" name="back" class="dvg-back" value="' . $here . '" /><input type="hidden" name="lang" class="dvg-lang" value="en" />'
			. '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute; left:-9999px;" aria-hidden="true" />'
			. $grid
			. '<input type="text" name="qname" placeholder="Full name" required style="' . $in . '" />'
			. '<input type="email" name="email" placeholder="Email address" required style="' . $in . '" />'
			. '<input type="tel" name="wa" placeholder="WhatsApp number" aria-label="WhatsApp number" autocomplete="tel" required minlength="7" style="' . $in . '" />'
			. $sel( 'dest', 'Destination', array( 'Kenya', 'Tanzania', 'Kenya & Tanzania', 'Uganda', 'Rwanda', 'Botswana', 'Namibia', 'Not sure yet' ) )
			. $sel( 'when', 'When?', array( 'Jan - Mar 2027', 'Apr - Jun 2027', 'Jul - Oct 2027', 'Nov - Dec 2027', '2028 or later', 'Not sure yet' ) )
			. $sel( 'pax', 'Travellers', array( '1', '2', '3-4', '5-6', '7-12', '13+' ) )
			. '</div>'
			. '<label style="display:block; font-size:12px; line-height:1.5; margin:0 0 10px; color:#333333;"><input type="checkbox" name="agree" value="1" required style="margin-right:6px;" />I agree to the <a href="https://divulgeadventures.com/privacy-policy/" target="_blank" rel="noopener" style="color:#043D0E;">privacy policy</a>.</label>'
			. '<button type="submit" style="background-color:#C97A3D; color:#ffffff; padding:10px 24px; border:0; border-radius:30px; font-weight:bold; font-size:14px; cursor:pointer;">Get My Free Quote</button>'
			. '</form></div>';
	}
	$GLOBALS['dvg_lb_inline'] = true;
	return '<div class="dvg-home-duo" style="width:100%; box-sizing:border-box; margin:24px 0; padding:0 16px; display:flex; flex-wrap:wrap; gap:16px; align-items:stretch;">'
		. '<div id="dvg-quick" style="flex:1 1 340px; background:#f6efe7; border-radius:10px; overflow:hidden; display:flex; flex-direction:column; justify-content:center;">' . $quote . '</div>'
		. '<div style="flex:1.3 1 360px; position:relative; min-height:240px; border-radius:10px; overflow:hidden; background:#e9e2d6;">' . $img . '</div>'
		. '<div style="flex:1 1 340px; display:flex;"><div style="width:100%;">' . dvg_lb_guide_html( 'duo' ) . '</div></div>'
		. '</div>';
}

// Homepage quick quote: emails bookings@ (reply goes to the client) and confirms to the client.
function dvg_lb_quick_submit() {
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : home_url( '/' );
	if ( strpos( $back, home_url() ) !== 0 ) {
		$back = home_url( '/' );
	}
	$f = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	};
	$email = sanitize_email( $f( 'email' ) );
	$name  = $f( 'qname' );
	$name  = function_exists( 'mb_convert_case' ) ? mb_convert_case( mb_strtolower( $name, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' ) : ucwords( strtolower( $name ) );
	$wa    = preg_replace( '/[^0-9+ ]/', '', $f( 'wa' ) );
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$rk    = 'dvg_lb_qq_' . md5( $ip );
	if ( ! empty( $_POST['website'] ) || ! is_email( $email ) || empty( $_POST['agree'] ) || strlen( preg_replace( '/[^0-9]/', '', $wa ) ) < 7 || (int) get_transient( $rk ) >= 5 ) {
		wp_safe_redirect( $back . '#dvg-quick' );
		exit;
	}
	set_transient( $rk, (int) get_transient( $rk ) + 1, HOUR_IN_SECONDS );
	$row  = array( 'time' => current_time( 'mysql' ), 'name' => $name, 'email' => $email, 'wa' => $wa, 'dest' => $f( 'dest' ), 'when' => $f( 'when' ), 'pax' => $f( 'pax' ), 'lang' => sanitize_key( $f( 'lang' ) ), 'page' => $back );
	$all  = get_option( 'dvg_lb_quick', array() );
	$all[] = $row;
	update_option( 'dvg_lb_quick', array_slice( $all, -2000 ), false );
	$wa_link = $wa ? '<a href="https://wa.me/' . preg_replace( '/[^0-9]/', '', $wa ) . '">' . esc_html( $wa ) . '</a>' : 'not given';
	wp_mail( 'bookings@divulgeadventures.com', 'New quote request (website): ' . ( $name ? $name : $email ),
		'<p>Name: ' . esc_html( $name ) . '<br />Email: ' . esc_html( $email ) . '<br />WhatsApp: ' . $wa_link . '<br />Destination: ' . esc_html( $row['dest'] ? $row['dest'] : 'not given' ) . '<br />Travelling: ' . esc_html( $row['when'] ? $row['when'] : 'not given' ) . '<br />Travellers: ' . esc_html( $row['pax'] ? $row['pax'] : 'not given' ) . '<br />Language: ' . esc_html( strtoupper( $row['lang'] ? $row['lang'] : 'en' ) ) . '<br />Sent from: ' . esc_url( $back ) . '</p><p>Reply to this email to answer the client directly.</p>',
		array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Website <bookings@divulgeadventures.com>', 'Reply-To: ' . $email ) );
	$GLOBALS['dvg_lb_mail'] = true;
	wp_mail( $email, 'We have received your safari request',
		'<p>' . ( $name ? 'Hi ' . esc_html( $name ) . ',' : 'Hello,' ) . '</p><p>Thank you for your safari request. Our Nairobi team will send you a free tailor-made itinerary and quote within 24 hours.</p><p>To make it fit perfectly, just reply with anything you would like us to know: your dates, the lodge level you prefer, or a sighting on your wish list. You can also reach us on <a href="https://wa.me/254706223888">WhatsApp +254 706 223888</a>.</p><p>Kind regards,<br />Erick M<br />Tour Consultant, Divulge Adventures<br />+254 706 223888 | bookings@divulgeadventures.com<br /><a href="https://www.divulgeadventures.com">www.divulgeadventures.com</a></p>',
		array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Adventures <bookings@divulgeadventures.com>', 'Reply-To: bookings@divulgeadventures.com' ) );
	$GLOBALS['dvg_lb_mail'] = false;
	wp_safe_redirect( add_query_arg( 'dvg_quick', 'ok', $back ) . '#dvg-quick' );
	exit;
}
add_action( 'admin_post_nopriv_dvg_quick', 'dvg_lb_quick_submit' );
add_action( 'admin_post_dvg_quick', 'dvg_lb_quick_submit' );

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
function dvg_lb_langs() {
	return array( 'en', 'es', 'de', 'fr', 'it', 'nl' );
}

// Guide PDF for one language ('en' = English). Copied from GitHub into the Media Library on the daily run.
function dvg_lb_guide_url( $fetch = false, $lang = 'en' ) {
	$lang = in_array( $lang, dvg_lb_langs(), true ) ? $lang : 'en';
	$opt  = 'en' === $lang ? 'dvg_lb_guide' : 'dvg_lb_guide_' . $lang;
	$src  = 'en' === $lang ? DVG_LB_GUIDE_SRC : str_replace( '.pdf', '-' . $lang . '.pdf', DVG_LB_GUIDE_SRC );
	$g    = get_option( $opt, array() );
	if ( ! $fetch ) {
		if ( ! empty( $g['url'] ) ) {
			return $g['url'];
		}
		return 'en' === $lang ? DVG_LB_GUIDE_SRC : dvg_lb_guide_url( false, 'en' );
	}
	static $ver = null;
	if ( null === $ver ) {
		$r   = wp_remote_get( str_replace( 'kenya-tanzania-safari-price-guide-2027.pdf', 'guide-version.txt', DVG_LB_GUIDE_SRC ), array( 'timeout' => 15 ) );
		$ver = ( ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) ) ? trim( wp_remote_retrieve_body( $r ) ) : '';
	}
	if ( ! empty( $g['url'] ) && ( '' === $ver || ( isset( $g['ver'] ) && $g['ver'] === $ver ) ) ) {
		return $g['url'];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = download_url( $src, 90 );
	if ( is_wp_error( $tmp ) ) {
		return ! empty( $g['url'] ) ? $g['url'] : $src;
	}
	$file = 'divulge-kenya-tanzania-safari-price-guide-2027' . ( 'en' === $lang ? '' : '-' . $lang ) . '.pdf';
	$att  = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, 'Kenya and Tanzania Safari Price Guide 2027 (' . strtoupper( $lang ) . ')' );
	if ( is_wp_error( $att ) ) {
		@unlink( $tmp );
		return ! empty( $g['url'] ) ? $g['url'] : $src;
	}
	// The previous PDF is kept, so links in emails already sent keep working.
	$g = array( 'ver' => $ver, 'id' => $att, 'url' => wp_get_attachment_url( $att ) );
	update_option( $opt, $g, false );
	return $g['url'];
}

function dvg_lb_guide_map() {
	$m = array();
	foreach ( dvg_lb_langs() as $l ) {
		$m[ $l ] = dvg_lb_guide_url( false, $l );
	}
	return $m;
}

// $mode: '' = in the page, 'pop' = inside the pop-up offer.
function dvg_lb_guide_html( $mode = '' ) {
	$ok   = isset( $_GET['dvg_guide'] ) && 'ok' === $_GET['dvg_guide'];
	$here = esc_url( ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . strtok( $_SERVER['REQUEST_URI'], '?' ) );
	$id   = 'pop' === $mode ? 'dvg-guide-pop' : 'dvg-guide';
	$margin = 'pop' === $mode ? '0' : ( 'duo' === $mode ? '0; height:100%; box-sizing:border-box; display:flex; flex-direction:column; justify-content:center' : '25px 0' );
	$wrap   = '<div id="' . $id . '" class="dvg-guide-box" style="background-color:#043D0E; color:#ffffff; border-radius:10px; padding:' . ( 'duo' === $mode ? '16px 18px' : '22px' ) . '; margin:' . $margin . ';">';
	if ( $ok ) {
		return $wrap . '<p style="margin:0 0 10px; font-size:18px; font-weight:bold; color:#ffffff;">Your safari price guide is on its way</p>'
			. '<p style="margin:0 0 16px; font-size:14px; color:#ffffff; line-height:1.6;">We have emailed it to you. You can also open it now. Can’t see our email? Check your spam or promotions folder and mark it as not spam, so our itinerary and quote reach you too.</p>'
			. '<a data-dvg-pdf="1" href="' . esc_url( dvg_lb_guide_url() ) . '" target="_blank" rel="noopener" style="display:inline-block; background-color:#C97A3D; color:#ffffff; padding:12px 28px; border-radius:30px; text-decoration:none; font-weight:bold;">Open the Price Guide (PDF)</a>'
			. '<script>try{localStorage.setItem("dvg_signed","1")}catch(e){}window._paq=window._paq||[];_paq.push(["trackEvent","Lead","Guide download",location.pathname]);if(typeof fbq==="function"){fbq("track","Lead",{content_name:"Price guide"});}</script></div>';
	}
	$duo = 'duo' === $mode;
	$in  = $duo ? 'width:100%; box-sizing:border-box; padding:8px 10px; border-radius:6px; border:0; margin:0; font-size:14px; color:#1b1b1b; background:#ffffff;' : 'width:100%; box-sizing:border-box; padding:11px 12px; border-radius:6px; border:0; margin:0 0 10px; font-size:15px; color:#1b1b1b; background:#ffffff;';
	$g1  = $duo ? '<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:8px; margin:0 0 10px;">' : '';
	$g2  = $duo ? '</div>' : '';
	return $wrap
		. ( 'pop' === $mode ? '<button type="button" class="dvg-pop-x" aria-label="Close" style="float:right; background:none; border:0; color:#ffffff; font-size:26px; line-height:1; cursor:pointer; margin:-10px -8px 0 0;">&times;</button>' : '' )
		. '<p style="margin:0 0 4px; font-size:' . ( $duo ? '12px' : '13px' ) . '; font-weight:bold; letter-spacing:1px; color:#C97A3D;">FREE PDF</p>'
		. '<p style="margin:0 0 8px; font-size:' . ( $duo ? '17px' : '19px' ) . '; font-weight:bold; color:#ffffff;">Kenya &amp; Tanzania Safari Price Guide 2027</p>'
		. ( $duo ? '<p style="margin:0 0 10px; font-size:13px; color:#ffffff; line-height:1.5;">Real prices for 18 popular safaris, seasons and lodge levels explained.</p>' : '<p style="margin:0 0 14px; font-size:14px; color:#ffffff; line-height:1.6;">Real "from" prices for 18 popular safaris, how seasons and lodge levels change the cost, and how groups save. Sent straight to your inbox.</p>' )
		. '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. '<input type="hidden" name="action" value="dvg_guide" /><input type="hidden" name="back" class="dvg-back" value="' . $here . '" /><input type="hidden" name="lang" class="dvg-lang" value="en" />'
		. '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute; left:-9999px;" aria-hidden="true" />'
		. $g1 . '<input type="text" name="fname" placeholder="First name" required style="' . $in . '" />'
		. '<input type="email" name="email" placeholder="Email address" required style="' . $in . '" />'
		. '<input type="tel" name="wa" placeholder="' . ( $duo ? 'WhatsApp number' : 'WhatsApp number' ) . '" aria-label="WhatsApp number" autocomplete="tel" required minlength="7" style="' . $in . '" />'
		. '<select name="when" style="' . $in . '"><option value="">' . ( $duo ? 'When?' : 'When are you thinking of travelling?' ) . '</option><option>Jan - Mar 2027</option><option>Apr - Jun 2027</option><option>Jul - Oct 2027</option><option>Nov - Dec 2027</option><option>2028 or later</option><option>Not sure yet</option></select>' . $g2
		. '<label style="display:block; font-size:13px; line-height:1.5; margin:2px 0 12px; color:#ffffff;"><input type="checkbox" name="agree" value="1" required style="margin-right:6px;" />Email me the guide and occasional safari tips from Divulge Adventures. I can unsubscribe at any time.</label>'
		. '<button type="submit" style="background-color:#C97A3D; color:#ffffff; padding:12px 28px; border:0; border-radius:30px; font-weight:bold; font-size:15px; cursor:pointer;">Send Me the Free Guide</button>'
		. '</form></div>';
}

function dvg_lb_guide_box() {
	$GLOBALS['dvg_lb_inline'] = true;
	return dvg_lb_guide_html();
}
add_shortcode( 'divulge_guide', function () {
	return dvg_lb_guide_box();
} );

// The guide email in the visitor's language.
function dvg_lb_guide_email( $lang, $name, $pdf ) {
	$t = array(
		'en' => array( 'Your Kenya & Tanzania Safari Price Guide 2027', 'Hi %s,', 'Hello,', 'Thank you for downloading our Kenya &amp; Tanzania Safari Price Guide 2027.', 'Open the Price Guide (PDF)', 'Every safari in the guide can be tailored to your dates, group and budget. Reply to this email, message us on %1$s or %2$s, and we will send you a day-by-day itinerary with an exact price.', 'request your free quote', 'Kind regards,' ),
		'es' => array( 'Su guía de precios de safaris en Kenia y Tanzania 2027', 'Hola %s:', 'Hola:', 'Gracias por descargar nuestra Guía de precios de safaris en Kenia y Tanzania 2027.', 'Abrir la guía de precios (PDF)', 'Cada safari de la guía se puede adaptar a sus fechas, grupo y presupuesto. Responda a este correo, escríbanos por %1$s o %2$s, y le enviaremos un itinerario día a día con el precio exacto.', 'pida su presupuesto gratuito', 'Saludos cordiales,' ),
		'de' => array( 'Ihr Safari-Preisratgeber Kenia & Tansania 2027', 'Hallo %s,', 'Hallo,', 'vielen Dank, dass Sie unseren Safari-Preisratgeber Kenia &amp; Tansania 2027 heruntergeladen haben.', 'Preisratgeber öffnen (PDF)', 'Jede Safari im Ratgeber lässt sich an Ihre Reisedaten, Gruppe und Ihr Budget anpassen. Antworten Sie auf diese E-Mail, schreiben Sie uns per %1$s oder %2$s, und wir senden Ihnen einen Tagesablauf mit genauem Preis.', 'fordern Sie Ihr kostenloses Angebot an', 'Mit freundlichen Grüßen' ),
		'fr' => array( 'Votre guide des prix des safaris Kenya & Tanzanie 2027', 'Bonjour %s,', 'Bonjour,', 'Merci d’avoir téléchargé notre Guide des prix des safaris au Kenya et en Tanzanie 2027.', 'Ouvrir le guide des prix (PDF)', 'Chaque safari du guide peut être adapté à vos dates, votre groupe et votre budget. Répondez à cet e-mail, écrivez-nous sur %1$s ou %2$s, et nous vous enverrons un itinéraire jour par jour avec le prix exact.', 'demandez votre devis gratuit', 'Bien cordialement,' ),
		'it' => array( 'La tua guida ai prezzi dei safari Kenya & Tanzania 2027', 'Ciao %s,', 'Ciao,', 'grazie per aver scaricato la nostra Guida ai prezzi dei safari in Kenya e Tanzania 2027.', 'Apri la guida ai prezzi (PDF)', 'Ogni safari della guida può essere adattato alle tue date, al tuo gruppo e al tuo budget. Rispondi a questa email, scrivici su %1$s oppure %2$s, e ti invieremo un itinerario giorno per giorno con il prezzo esatto.', 'richiedi il tuo preventivo gratuito', 'Cordiali saluti,' ),
		'nl' => array( 'Uw prijsgids safari Kenia & Tanzania 2027', 'Hallo %s,', 'Hallo,', 'bedankt voor het downloaden van onze Prijsgids safari Kenia &amp; Tanzania 2027.', 'Prijsgids openen (PDF)', 'Elke safari in de gids kan worden aangepast aan uw data, groep en budget. Beantwoord deze e-mail, stuur ons een bericht via %1$s of %2$s, en wij sturen u een dag-tot-dag programma met de exacte prijs.', 'vraag uw gratis offerte aan', 'Met vriendelijke groet,' ),
	);
	$x    = isset( $t[ $lang ] ) ? $t[ $lang ] : $t['en'];
	$lp   = 'en' === $lang ? '' : '/' . $lang;
	$hi   = $name ? sprintf( $x[1], esc_html( $name ) ) : $x[2];
	$body = '<p>' . $hi . '</p><p>' . $x[3] . '</p>'
		. '<p><a href="' . esc_url( $pdf ) . '" style="background:#C97A3D;color:#ffffff;padding:10px 22px;border-radius:24px;text-decoration:none;font-weight:bold;">' . $x[4] . '</a></p>'
		. '<p>' . sprintf( $x[5], '<a href="https://wa.me/254706223888">WhatsApp +254 706 223888</a>', '<a href="https://divulgeadventures.com' . $lp . '/safari-proposal-request/">' . $x[6] . '</a>' ) . '</p>'
		. '<p>' . $x[7] . '<br />Erick M<br />Tour Consultant, Divulge Adventures<br />+254 706 223888 | bookings@divulgeadventures.com<br /><a href="https://www.divulgeadventures.com">www.divulgeadventures.com</a></p>';
	return array( $x[0], $body );
}

function dvg_lb_guide_submit() {
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : home_url( '/' );
	if ( strpos( $back, home_url() ) !== 0 ) {
		$back = home_url( '/' );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$name  = isset( $_POST['fname'] ) ? sanitize_text_field( wp_unslash( $_POST['fname'] ) ) : '';
	$name  = function_exists( 'mb_convert_case' ) ? mb_convert_case( mb_strtolower( $name, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' ) : ucwords( strtolower( $name ) );
	$when  = isset( $_POST['when'] ) ? sanitize_text_field( wp_unslash( $_POST['when'] ) ) : '';
	$wa    = isset( $_POST['wa'] ) ? preg_replace( '/[^0-9+ ]/', '', wp_unslash( $_POST['wa'] ) ) : '';
	$lang  = isset( $_POST['lang'] ) && in_array( $_POST['lang'], dvg_lb_langs(), true ) ? $_POST['lang'] : 'en';
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$rk    = 'dvg_lb_rl_' . md5( $ip );
	$tries = (int) get_transient( $rk );
	if ( ! empty( $_POST['website'] ) || ! is_email( $email ) || empty( $_POST['agree'] ) || strlen( preg_replace( '/[^0-9]/', '', $wa ) ) < 7 || $tries >= 5 ) {
		wp_safe_redirect( $back . '#dvg-guide' );
		exit;
	}
	set_transient( $rk, $tries + 1, HOUR_IN_SECONDS );
	$subs   = get_option( 'dvg_lb_subs', array() );
	$subs[] = array( 'time' => current_time( 'mysql' ), 'ts' => time(), 'name' => $name, 'email' => $email, 'wa' => $wa, 'lang' => $lang, 'when' => $when, 'page' => $back, 'fu' => 0, 'stop' => 0, 'tok' => wp_generate_password( 20, false ) );
	update_option( 'dvg_lb_subs', array_slice( $subs, -5000 ), false );

	list( $subject, $body ) = dvg_lb_guide_email( $lang, $name, dvg_lb_guide_url( false, $lang ) );
	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Adventures <' . DVG_LB_NOTIFY . '>', 'Reply-To: ' . DVG_LB_NOTIFY );
	$GLOBALS['dvg_lb_mail'] = true; // adds a plain-text version (see phpmailer_init below)
	wp_mail( $email, $subject, $body, $headers );
	$wa_link = $wa ? '<a href="https://wa.me/' . preg_replace( '/[^0-9]/', '', $wa ) . '">' . esc_html( $wa ) . '</a>' : 'not given';
	wp_mail( DVG_LB_NOTIFY, 'New guide lead: ' . ( $name ? $name : $email ), '<p>Name: ' . esc_html( $name ) . '<br />Email: ' . esc_html( $email ) . '<br />WhatsApp: ' . $wa_link . '<br />Language: ' . strtoupper( $lang ) . '<br />Travelling: ' . esc_html( $when ? $when : 'not given' ) . '<br />Signed up on: ' . esc_html( $back ) . '</p>', array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Website <' . DVG_LB_NOTIFY . '>', 'Reply-To: ' . $email ) );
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
// Day 1, Day 3 and Day 7 emails from the sales address. Stops when the lead unsubscribes
// or you press "Stop follow-ups" (Tools > Divulge Lead Boost) after they reply.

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

function dvg_lb_run_followups() {
	$subs = get_option( 'dvg_lb_subs', array() );
	$now  = time();
	$sent = 0;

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

/* ---------- Pop-up offer, page language and the 2-step quote form ---------- */

add_action( 'wp_footer', function () {
	if ( is_admin() || is_feed() ) {
		return;
	}
	$skip  = is_page( array( 'safari-proposal-request', 'group-safari-inquiry', 'contact-divulge-adventures' ) );
	$ok    = isset( $_GET['dvg_guide'] ) && 'ok' === $_GET['dvg_guide'];
	$popup = ! $skip && ! $ok && ( is_singular( 'post' ) || is_singular( 'trip' ) );
	// After a pop-up signup on a page without an in-page box, show the thank-you in the pop-up.
	$show_ok = $ok && empty( $GLOBALS['dvg_lb_inline'] ) && ! $skip;
	if ( $popup || $show_ok ) {
		echo '<div id="dvg-pop" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(0,0,0,.55); align-items:center; justify-content:center; padding:16px;" role="dialog" aria-modal="true"><div style="max-width:440px; width:100%; max-height:92vh; overflow:auto;">' . dvg_lb_guide_html( 'pop' ) . '</div></div>';
	}
	?>
<script>
(function(){
	var m = location.pathname.match(/^\/(es|de|fr|it|nl)(\/|$)/), lang = m ? m[1] : 'en';
	var guides = <?php echo wp_json_encode( dvg_lb_guide_map() ); ?>;
	document.querySelectorAll('.dvg-lang').forEach(function(i){ i.value = lang; });
	document.querySelectorAll('.dvg-back').forEach(function(i){ i.value = location.href.split('?')[0].split('#')[0]; });
	document.querySelectorAll('[data-dvg-pdf]').forEach(function(a){ if (guides[lang]) a.href = guides[lang]; });
	function ls(k, v){ try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch(e){ return null; } }

	/* Pop-up offer: once per visitor every 14 days, after 15 s, on leaving (desktop) or at 60% of the page. */
	var pop = document.getElementById('dvg-pop');
	if (pop) {
		var close = function(){ pop.style.display = 'none'; };
		pop.addEventListener('click', function(e){ if (e.target === pop || (e.target.className && String(e.target.className).indexOf('dvg-pop-x') > -1)) close(); });
		document.addEventListener('keydown', function(e){ if (e.key === 'Escape') close(); });
		var open = function(){ pop.style.display = 'flex'; };
		if (<?php echo $show_ok ? 'true' : 'false'; ?>) { open(); }
		else if (<?php echo $popup ? 'true' : 'false'; ?> && !ls('dvg_signed') && !document.getElementById('dvg-guide-pop').querySelector('[data-dvg-pdf]')) {
			var last = parseInt(ls('dvg_pop') || '0', 10), ready = false, shown = false;
			if (Date.now() - last > 14 * 864e5) {
				setTimeout(function(){ ready = true; }, 15000);
				var fire = function(){ if (!ready || shown) return; shown = true; ls('dvg_pop', String(Date.now())); open(); };
				document.addEventListener('mouseout', function(e){ if (!e.relatedTarget && e.clientY <= 0) fire(); });
				window.addEventListener('scroll', function(){
					var h = document.documentElement.scrollHeight - window.innerHeight;
					if (h > 0 && window.scrollY / h > 0.6) fire();
				}, { passive: true });
			}
		}
	}

	/* 2-step quote form: contact details first, the trip details after "Continue". */
	var form = document.getElementById('briefForm'), email = document.getElementById('email');
	if (form && email && !form.dataset.dvgSteps) {
		form.dataset.dvgSteps = '1';
		var contact = email.closest('.field-group');
		var groups = Array.prototype.filter.call(form.querySelectorAll('.field-group'), function(g){ return g !== contact; });
		var submit = document.getElementById('submitBtn');
		if (contact && groups.length) {
			form.insertBefore(contact, groups[0]);
			var lab = contact.querySelector('.fg-label');
			if (lab) lab.textContent = lab.textContent.replace(/^\s*\d+/, '01');
			groups.forEach(function(g, i){
				var l = g.querySelector('.fg-label');
				if (l) l.textContent = l.textContent.replace(/^\s*\d+/, ('0' + (i + 2)).slice(-2));
				g.style.display = 'none';
			});
			if (submit) submit.style.display = 'none';
			var words = { en: 'Continue to trip details →', es: 'Continuar con los detalles del viaje →', de: 'Weiter zu den Reisedetails →', fr: 'Continuer vers les détails du voyage →', it: 'Continua con i dettagli del viaggio →', nl: 'Verder naar de reisdetails →' };
			var btn = document.createElement('button');
			btn.type = 'button'; btn.className = 'submit-btn'; btn.textContent = words[lang] || words.en;
			btn.style.marginTop = '22px';
			contact.appendChild(btn);
			btn.addEventListener('click', function(){
				var name = document.getElementById('name');
				if ((name && !name.reportValidity()) || !email.reportValidity()) return;
				var d = new FormData();
				d.append('action', 'dvg_partial');
				d.append('name', name ? name.value : '');
				d.append('email', email.value);
				var pc = document.getElementById('phoneCode'), pn = document.getElementById('phoneNumber');
				d.append('phone', (pc ? pc.value.split(' ')[0] : '') + ' ' + (pn ? pn.value : ''));
				d.append('page', location.href.split('?')[0]);
				d.append('lang', lang);
				try { navigator.sendBeacon('<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>', d); } catch(e){}
				window._paq = window._paq || []; _paq.push(['trackEvent', 'Lead', 'Quote form started', location.pathname]);
				groups.forEach(function(g){ g.style.display = ''; });
				if (submit) submit.style.display = '';
				btn.remove();
				groups[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		}
	}
})();
</script>
	<?php
}, 50 );

// Step 1 of the quote form: remember who started it.
function dvg_lb_partial() {
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$rk    = 'dvg_lb_pr_' . md5( $ip );
	if ( ! is_email( $email ) || (int) get_transient( $rk ) >= 10 ) {
		exit;
	}
	set_transient( $rk, (int) get_transient( $rk ) + 1, HOUR_IN_SECONDS );
	$all = get_option( 'dvg_lb_partials', array() );
	$k   = strtolower( $email );
	if ( empty( $all[ $k ] ) || ! empty( $all[ $k ]['done'] ) || ! empty( $all[ $k ]['alerted'] ) ) {
		$all[ $k ] = array(
			'ts'    => time(),
			'name'  => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email' => $email,
			'phone' => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
			'page'  => isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '',
			'lang'  => isset( $_POST['lang'] ) ? sanitize_key( $_POST['lang'] ) : 'en',
			'done'  => 0,
			'alerted' => 0,
		);
	}
	// Keep the list small: drop entries older than 30 days.
	foreach ( $all as $x => $r ) {
		if ( time() - (int) $r['ts'] > 30 * DAY_IN_SECONDS ) {
			unset( $all[ $x ] );
		}
	}
	update_option( 'dvg_lb_partials', $all, false );
	exit;
}
add_action( 'admin_post_nopriv_dvg_partial', 'dvg_lb_partial' );
add_action( 'admin_post_dvg_partial', 'dvg_lb_partial' );

// The full quote form was sent: no "unfinished" alert for this person.
function dvg_lb_quote_done() {
	$email = isset( $_POST['email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : '';
	$all   = get_option( 'dvg_lb_partials', array() );
	if ( $email && isset( $all[ $email ] ) ) {
		$all[ $email ]['done'] = 1;
		update_option( 'dvg_lb_partials', $all, false );
	}
}
add_action( 'admin_post_nopriv_divulge_safari_proposal', 'dvg_lb_quote_done', 1 );
add_action( 'admin_post_divulge_safari_proposal', 'dvg_lb_quote_done', 1 );

// Hourly: tell bookings@ about anyone who gave their details but did not finish the quote form within 45 minutes.
add_action( 'dvg_lb_fu', function () {
	$all = get_option( 'dvg_lb_partials', array() );
	$chg = false;
	foreach ( $all as $k => $r ) {
		if ( ! empty( $r['done'] ) || ! empty( $r['alerted'] ) || time() - (int) $r['ts'] < 45 * MINUTE_IN_SECONDS ) {
			continue;
		}
		$digits = preg_replace( '/[^0-9]/', '', $r['phone'] );
		$phone  = strlen( $digits ) > 7 ? '<a href="https://wa.me/' . $digits . '">' . esc_html( trim( $r['phone'] ) ) . '</a>' : 'not given';
		wp_mail(
			'bookings@divulgeadventures.com',
			'Unfinished quote request: ' . ( $r['name'] ? $r['name'] : $r['email'] ),
			'<p>This visitor filled in their contact details on the quote form but did not send the trip details. A quick personal message often turns them into a booking.</p><p>Name: ' . esc_html( $r['name'] ) . '<br />Email: ' . esc_html( $r['email'] ) . '<br />Phone/WhatsApp: ' . $phone . '<br />Language: ' . esc_html( strtoupper( $r['lang'] ) ) . '<br />Page: ' . esc_html( $r['page'] ) . '<br />Started: ' . esc_html( wp_date( 'j M Y, H:i', (int) $r['ts'] ) ) . '</p>',
			array( 'Content-Type: text/html; charset=UTF-8', 'From: Divulge Website <bookings@divulgeadventures.com>', 'Reply-To: ' . $r['email'] )
		);
		$all[ $k ]['alerted'] = 1;
		$chg                  = true;
	}
	if ( $chg ) {
		update_option( 'dvg_lb_partials', $all, false );
	}
}, 20 );

/* ---------- Admin page and public log ---------- */

add_action( 'admin_menu', function () {
	add_management_page( 'Divulge Lead Boost', 'Divulge Lead Boost', 'manage_options', 'dvg-lead-boost', function () {
		if ( isset( $_POST['dvg_lb_fu_now'] ) && check_admin_referer( 'dvg_lb' ) ) {
			dvg_lb_run_followups();
			echo '<div class="notice notice-success"><p>Follow-ups checked and sent where due.</p></div>';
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
		echo '<div class="wrap"><h1>Divulge Lead Boost</h1><p>When a lead replies (email or WhatsApp), press Stop follow-ups next to their name.</p>';
		echo '<h2>Guide leads (latest 30)</h2><table class="widefat striped"><thead><tr><th>Date</th><th>Name</th><th>Email</th><th>WhatsApp</th><th>Lang</th><th>Travelling</th><th>Follow-ups</th><th></th></tr></thead><tbody>';
		$labels = array( 'Day 1 due', 'Day 1 sent', 'Day 3 sent', 'All sent' );
		foreach ( array_slice( array_reverse( $subs, true ), 0, 30, true ) as $k => $r ) {
			$stops = array( 1 => 'Stopped', 2 => 'Unsubscribed', 3 => 'Replied (stopped)' );
			$st    = ! isset( $r['fu'] ) ? 'n/a' : ( ! empty( $r['stop'] ) ? $stops[ (int) $r['stop'] ] : $labels[ min( 3, (int) $r['fu'] ) ] );
			$btn = ( isset( $r['fu'] ) && empty( $r['stop'] ) && (int) $r['fu'] < 3 ) ? '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'tools.php?page=dvg-lead-boost&dvg_stop=' . $k ), 'dvg_stop' ) ) . '">Stop follow-ups</a>' : '';
			echo '<tr><td>' . esc_html( $r['time'] ) . '</td><td>' . esc_html( $r['name'] ) . '</td><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( isset( $r['wa'] ) ? $r['wa'] : '' ) . '</td><td>' . esc_html( isset( $r['lang'] ) ? strtoupper( $r['lang'] ) : 'EN' ) . '</td><td>' . esc_html( $r['when'] ) . '</td><td>' . esc_html( $st ) . '</td><td>' . $btn . '</td></tr>';
		}
		echo '</tbody></table><form method="post">';
		wp_nonce_field( 'dvg_lb' );
		echo '<p><button class="button button-primary" name="dvg_lb_run" value="1">Run the price fix now</button> <button class="button" name="dvg_lb_fu_now" value="1">Send due follow-ups now</button></p></form>';
		echo '<p>Homepage quote requests: <strong>' . count( get_option( 'dvg_lb_quick', array() ) ) . '</strong> (each one is also emailed to bookings@)</p>';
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
	fputcsv( $out, array( 'time', 'name', 'email', 'whatsapp', 'language', 'when', 'page' ) );
	foreach ( get_option( 'dvg_lb_subs', array() ) as $r ) {
		fputcsv( $out, array( $r['time'], $r['name'], $r['email'], isset( $r['wa'] ) ? $r['wa'] : '', isset( $r['lang'] ) ? $r['lang'] : 'en', $r['when'], $r['page'] ) );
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
				'homepage_trips'      => get_option( 'dvg_lb_home_log', array() ),
				'featured_widget_hidden' => get_option( 'dvg_lb_widget_hidden', '' ),
				'guides'              => dvg_lb_guide_map(),
				'unfinished_quotes'   => count( get_option( 'dvg_lb_partials', array() ) ),
				'quick_quotes'        => count( get_option( 'dvg_lb_quick', array() ) ),
				'guide_subscribers'   => count( get_option( 'dvg_lb_subs', array() ) ),
			);
		},
	) );
} );
