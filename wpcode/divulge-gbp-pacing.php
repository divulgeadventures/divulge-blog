<?php
/**
 * Divulge GBP Pacing (WPCode PHP snippet: Auto Insert, Run Everywhere).
 * Works with the free "Post to Google My Business" plugin by Koen Reus.
 */

// ===========================================================================
// Google Business Profile pacing (added 30 Nov 2026), for the free
// "Post to Google My Business" plugin (Koen Reus):
// - at most DVG_GBP_PER_DAY auto-posts per day (extra new posts wait in the pool);
// - from 15:00 each day, if fewer than that went out, one older post or trip
//   that was never shared is sent, so past content reaches Google for free.
// ===========================================================================
if ( ! defined( 'DVG_GBP_PER_DAY' ) ) define( 'DVG_GBP_PER_DAY', 2 );

if ( ! function_exists( 'dvg_gbp_count' ) ) {
	function dvg_gbp_count( $add = 0 ) {
		$today = wp_date( 'Y-m-d' );
		$c     = get_option( 'dvg_gbp_day', array() );
		if ( ! is_array( $c ) || ( isset( $c['d'] ) ? $c['d'] : '' ) !== $today ) {
			$c = array( 'd' => $today, 'n' => 0, 'ids' => array() );
		}
		if ( $add ) {
			$c['n']    += 1;
			$c['ids'][] = (int) $add;
			update_option( 'dvg_gbp_day', $c, false );
		}
		return (int) $c['n'];
	}
}

add_filter( 'mbp_autopost_before_insert_subpost', function ( $subpost ) {
	if ( ! $subpost || ! is_object( $subpost ) || ! method_exists( $subpost, 'get_parent' ) ) {
		return $subpost;
	}
	if ( dvg_gbp_count() >= DVG_GBP_PER_DAY ) {
		return false; // over today's limit: stays in the pool for a later day
	}
	dvg_gbp_count( $subpost->get_parent() );
	return $subpost;
}, 20 );

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_gbp_backfill' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'dvg_gbp_backfill' );
	}
} );

add_action( 'dvg_gbp_backfill', function () {
	if ( (int) wp_date( 'G' ) < 15 || dvg_gbp_count() >= DVG_GBP_PER_DAY || ! class_exists( '\PGMB\PostTypes\AutoPostFactory' ) ) {
		return;
	}
	$types = array( 'trip', 'post' );
	if ( (int) wp_date( 'z' ) % 2 ) {
		$types = array_reverse( $types ); // alternate days: trips first, then posts first
	}
	$id = 0;
	foreach ( $types as $pt ) {
		$q = get_posts( array(
			'post_type'      => $pt,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array( array( 'key' => 'mbp_autopost_created', 'compare' => 'NOT EXISTS' ) ),
		) );
		if ( $q ) {
			$id = (int) $q[0];
			break;
		}
	}
	if ( ! $id ) {
		return;
	}
	$opt = get_option( 'mbp_quick_post_settings' );
	$tpl = ( is_array( $opt ) && ! empty( $opt['autopost_template'] ) ) ? $opt['autopost_template'] : '';
	$f   = new \PGMB\PostTypes\AutoPostFactory( $tpl );
	$f->create_autopost( $id );
	update_post_meta( $id, 'mbp_autopost_created', true ); // never pick it twice
} );
