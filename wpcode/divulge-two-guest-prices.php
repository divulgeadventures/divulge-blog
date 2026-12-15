/**
 * Divulge Two-Guest Prices (15 Dec 2026)
 * Shows "from" prices for 2 guests under the Mid-range / Luxury / Premium Luxury box on trip pages.
 *
 * WPCode: Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet > paste everything below.
 * Insert Method: Auto Insert, Location: Run Everywhere > set to Active > Save. Then clear the site cache.
 *
 * Price per adult = the trip's 6-guest tier price + the extra vehicle share.
 * Vehicle USD 250 a day: 2 guests pay 125 each instead of 41.67, so USD 83.33 more a day, + 8% markup = USD 90.
 * The list below is trip ID => days the vehicle is used. A trip that is not listed shows nothing extra.
 * Not listed on purpose: Botswana and Namibia (market prices), Lamu, and club, golf and incentive group trips.
 */
if ( ! defined( 'DVG_TWO_GUEST_PER_DAY' ) ) define( 'DVG_TWO_GUEST_PER_DAY', 90 );

if ( ! function_exists( 'dvg_two_guest_days' ) ) {
	function dvg_two_guest_days() {
		return array(
			2762 => 7, 6824 => 4, 6840 => 5, 7356 => 10, 7364 => 6, 7371 => 9, 7380 => 12, 7460 => 7, 7467 => 7,
			7473 => 7, 7739 => 2, 7883 => 5, 8068 => 8, 8080 => 7, 8112 => 5, 8130 => 11, 8696 => 4, 8708 => 4,
			8716 => 4, 8737 => 7, 8738 => 9, 8770 => 10, 8771 => 6, 9481 => 8, 9482 => 6, 9493 => 5, 9499 => 6,
			9504 => 7, 9511 => 5, 9518 => 4, 9527 => 8, 9532 => 8, 9538 => 8, 9539 => 8, 11536 => 2, 11537 => 2,
			11538 => 2, 11539 => 2, 11541 => 2, 11542 => 3, 11543 => 3, 11544 => 3, 11548 => 4, 11550 => 4,
			11551 => 5, 11552 => 5, 11553 => 6, 11555 => 6, 11556 => 6, 11557 => 6, 11558 => 7, 11559 => 8,
			11560 => 8, 11561 => 9, 11564 => 11, 11806 => 3, 11813 => 4, 11820 => 5, 11827 => 7, 11835 => 5,
			11843 => 4, 11846 => 8, 11854 => 9, 11859 => 9, 11861 => 15, 11865 => 17, 11870 => 17, 11874 => 12,
			11878 => 14, 11881 => 14, 11883 => 16, 11885 => 17, 11887 => 17, 11889 => 19, 11891 => 19, 11893 =>
			5, 11896 => 9, 11898 => 15, 11900 => 11, 11902 => 12, 11904 => 17, 11906 => 18, 12049 => 2, 12051 =>
			2, 12053 => 3, 12055 => 3, 12057 => 3, 12059 => 3, 12061 => 3, 12063 => 4, 12065 => 5, 12067 => 6,
			12069 => 6, 12072 => 7, 12074 => 9, 13055 => 6, 13075 => 6, 13077 => 6, 13087 => 7, 13684 => 4,
			13688 => 5, 13690 => 6, 13696 => 8, 13698 => 10, 13700 => 7, 13744 => 3, 13746 => 4, 13752 => 7,
			13754 => 4, 13756 => 4,
		);
	}
}

if ( ! function_exists( 'dvg_two_guest_box' ) ) {
	function dvg_two_guest_box( $id, $tiers ) {
		$days = dvg_two_guest_days();
		if ( empty( $days[ $id ] ) || ! is_array( $tiers ) || empty( $tiers['mid'] ) ) {
			return '';
		}
		$parts = array();
		foreach ( array( 'mid' => 'Mid-range', 'luxury' => 'Luxury', 'premium' => 'Premium Luxury' ) as $k => $label ) {
			if ( ! empty( $tiers[ $k ] ) ) {
				$p       = (int) ( ceil( ( (int) $tiers[ $k ] + $days[ $id ] * DVG_TWO_GUEST_PER_DAY ) / 10 ) * 10 );
				$parts[] = $label . ' from <strong>$' . number_format( $p ) . '</strong>';
			}
		}
		return '<div class="dvg-two-guests" style="margin:0 0 18px;padding:14px 16px;border-left:5px solid #C97A3D;border-radius:6px;background:#f6efe7;color:#1b1b1b"><strong style="color:#043D0E">Travelling as 2 guests?</strong> ' . implode( ', ', $parts ) . '. <span style="font-size:13px;color:#555">Per adult sharing, low season (April to May), with a private vehicle for the two of you. Other seasons cost more; we confirm your exact price.</span></div>';
	}
}

// Priority 23 runs just before the tier box (24), which is then placed above this line.
add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! is_singular( 'trip' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$box = dvg_two_guest_box( (int) get_the_ID(), get_post_meta( get_the_ID(), 'dvg_tiers', true ) );
	if ( '' === $box ) {
		return $content;
	}
	$done = true;
	return $box . $content;
}, 23 );
