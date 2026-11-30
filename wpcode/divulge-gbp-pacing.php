<?php
/**
 * Divulge GBP Pacing (WPCode PHP snippet: Auto Insert, Run Everywhere).
 * Works with the free "Post to Google My Business" plugin by Koen Reus.
 *
 * Spreads Google Business Profile posts through the day (updated 30 Nov 2026):
 * - the plugin no longer posts the moment something is published;
 * - instead one item goes out at each slot below (site time, Nairobi):
 *   10:00 newest blog post not yet shared, 14:00 newest trip not yet shared,
 *   18:00 a random blog post over 14 days old that was never shared;
 * - each item is shared once; if a slot has nothing, it falls back to the other type.
 */

if ( ! defined( 'DVG_GBP_SLOTS' ) ) {
	define( 'DVG_GBP_SLOTS', '10:post,14:trip,18:oldpost' );
}

if ( ! function_exists( 'dvg_gbp_slots' ) ) {
	function dvg_gbp_slots() {
		$out = array();
		foreach ( explode( ',', DVG_GBP_SLOTS ) as $s ) {
			list( $h, $t ) = array_map( 'trim', explode( ':', $s ) );
			$out[] = array( (int) $h, $t );
		}
		return $out;
	}
}

// Stop the plugin posting on publish; only our scheduled call may post.
add_filter( 'mbp_autopost_before_insert_subpost', function ( $subpost ) {
	return empty( $GLOBALS['dvg_gbp_sending'] ) ? false : $subpost;
}, 20 );

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_gbp_slot' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'dvg_gbp_slot' );
	}
} );

if ( ! function_exists( 'dvg_gbp_next' ) ) {
	function dvg_gbp_next( $pt ) {
		$args = array(
			'post_type'      => ( 'oldpost' === $pt ) ? 'post' : $pt,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array( array( 'key' => 'mbp_autopost_created', 'compare' => 'NOT EXISTS' ) ),
		);
		if ( 'oldpost' === $pt ) {
			$args['orderby']    = 'rand';
			$args['date_query'] = array( array( 'before' => '14 days ago' ) );
		}
		$q = get_posts( $args );
		return $q ? (int) $q[0] : 0;
	}
}

add_action( 'dvg_gbp_slot', function () {
	if ( ! class_exists( '\PGMB\PostTypes\AutoPostFactory' ) ) {
		return;
	}
	$today = wp_date( 'Y-m-d' );
	$hour  = (int) wp_date( 'G' );
	$done  = get_option( 'dvg_gbp_done', array() );
	if ( ! is_array( $done ) || ( isset( $done['d'] ) ? $done['d'] : '' ) !== $today ) {
		$done = array( 'd' => $today, 'slots' => array() );
	}
	foreach ( dvg_gbp_slots() as $i => $slot ) {
		if ( $hour < $slot[0] || in_array( $i, $done['slots'], true ) ) {
			continue;
		}
		$done['slots'][] = $i; // one try per slot per day
		update_option( 'dvg_gbp_done', $done, false );
		$other = ( 'trip' === $slot[1] ) ? 'post' : 'trip';
		$id    = dvg_gbp_next( $slot[1] );
		$id    = $id ? $id : dvg_gbp_next( $other );
		if ( ! $id ) {
			return;
		}
		$opt = get_option( 'mbp_quick_post_settings' );
		$tpl = ( is_array( $opt ) && ! empty( $opt['autopost_template'] ) ) ? $opt['autopost_template'] : '';
		$GLOBALS['dvg_gbp_sending'] = true;
		$f = new \PGMB\PostTypes\AutoPostFactory( $tpl );
		$f->create_autopost( $id );
		$GLOBALS['dvg_gbp_sending'] = false;
		update_post_meta( $id, 'mbp_autopost_created', true ); // never pick it twice
		return; // one post per run
	}
} );
