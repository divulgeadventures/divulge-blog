/**
 * Divulge Site Fixes
 * Applies small, approved site fixes written as JSON files in the GitHub repo's /fixes folder,
 * so changes can be made from a phone without wp-admin or Chrome.
 *
 * WPCode: Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet > paste everything below.
 * Insert Method: Auto Insert, Location: Run Everywhere > set to Active > Save.
 *
 * The site checks /fixes hourly and applies each new file once (in name order).
 * Run it on demand (admins only): Tools > Divulge Site Fixes > Apply now, or /wp-admin/?dvg_fixes=1
 * Results: Tools > Divulge Site Fixes, or the public read-only log at /wp-json/dvg/v1/fixes-log
 *
 * Supported change types (each change in a file's "changes" list):
 *  - post:            { "type":"post", "id":123, "expect_title":"Old", "title":"New", "new_slug":"new-slug" }
 *                     Trips, posts and pages only. A slug change keeps a 301 redirect from the old address.
 *  - image_alt:       { "type":"image_alt", "id":456, "expect_alt":"Old alt", "alt":"New alt", "title":"Optional new title" }
 *  - remove_term:     { "type":"remove_term", "id":123, "term_name":"Gorilla Trekking" }  (removes it from any category type on that trip/post)
 *  - elementor_text:  { "type":"elementor_text", "page":"front" or 789, "find":"Old text", "replace":"New text", "count":1 }
 *  - rankmath_option: { "type":"rankmath_option", "group":"general", "key":"bing_verify", "expect":"000000", "value":"" }
 *  - trip_tiers:      { "type":"trip_tiers", "id":123, "source_trip":8080, "mid":2070, "luxury":2900, "premium":4100 }
 *                     Sets Mid-range, Luxury and Premium Luxury packages (low-season from prices); Mid-range becomes the "From" price.
 *  - trip_price:      { "type":"trip_price", "id":123, "source_trip":8080, "price":2070, "sale_price":0, "dry_run":true }
 *                     Gives a trip a "From" price (copies the package set-up of a priced trip). dry_run only reports.
 *  - tier_lead:       { "type":"tier_lead", "id":123, "lead":"luxury", "expect_price":2850 }
 *                     Shows that level's price as the trip's "From" price and puts it first. The other levels stay available.
 *  - trip_fact:       { "type":"trip_fact", "id":123, "find":"Engligh", "replace":"English", "count":1 }
 *                     Find and replace inside the trip's Trip Info facts only (e.g. the Language line). count = expected matches.
 *  - trip_cost:       { "type":"trip_cost", "id":123, "find":"before and after", "replace":"on the first night", "count":1 }
 *                     Find and replace inside the trip's Includes/Excludes lists only. count = expected matches.
 *  - page_draft:      { "type":"page_draft", "slug":"my-page", "title":"My Page", "elementor":[...], "seo_title":"", "seo_desc":"", "focus_keyword":"", "featured_image":123 }
 *                     Creates a new page as a DRAFT that opens in Elementor. Never publishes and never changes a page that already exists.
 *  - seo_meta:        { "type":"seo_meta", "id":123, "expect_seo_title":"Old SEO title", "seo_title":"New", "seo_desc":"New meta description" }
 *                     Rank Math SEO title and meta description only. Skipped unless both contain the page's focus keyword. Backup kept.
 * Every "expect..." value is checked first; if the site does not match, that change is skipped and logged.
 */

// ---- Settings -------------------------------------------------------------
if ( ! defined( 'DVG_FIX_OWNER' ) )  define( 'DVG_FIX_OWNER', 'divulgeadventures' );
if ( ! defined( 'DVG_FIX_REPO' ) )   define( 'DVG_FIX_REPO', 'divulge-blog' );
if ( ! defined( 'DVG_FIX_BRANCH' ) ) define( 'DVG_FIX_BRANCH', 'main' );
if ( ! defined( 'DVG_FIX_TOKEN' ) )  define( 'DVG_FIX_TOKEN', '' ); // leave empty for a public repo
// ---------------------------------------------------------------------------

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dvg_site_fixes' ) ) {
		wp_schedule_event( time() + 120, 'hourly', 'dvg_site_fixes' );
	}
	if ( '6' !== get_option( 'dvg_fixes_version' ) && ! get_transient( 'dvg_fixes_soon' ) ) {
		set_transient( 'dvg_fixes_soon', 1, HOUR_IN_SECONDS );
		wp_schedule_single_event( time() + 5, 'dvg_site_fixes', array( 'update' ) ); // run right after this snippet is updated
	}
} );
add_action( 'dvg_site_fixes', 'dvg_fixes_run' );

if ( ! function_exists( 'dvg_fix_gh_get' ) ) {
	function dvg_fix_gh_get( $url, $raw = false ) {
		$headers = array(
			'User-Agent' => 'Divulge-Site-Fixes',
			'Accept'     => $raw ? 'application/vnd.github.raw+json' : 'application/vnd.github+json',
		);
		if ( DVG_FIX_TOKEN ) {
			$headers['Authorization'] = 'Bearer ' . DVG_FIX_TOKEN;
		}
		$r = wp_remote_get( $url, array( 'headers' => $headers, 'timeout' => 25 ) );
		if ( is_wp_error( $r ) ) {
			return new WP_Error( 'dvg_fix_http', $r->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $r );
		if ( 404 === $code ) {
			return new WP_Error( 'dvg_fix_404', 'No /fixes folder on GitHub yet.' );
		}
		if ( 200 !== $code ) {
			return new WP_Error( 'dvg_fix_http', 'GitHub returned HTTP ' . $code );
		}
		return wp_remote_retrieve_body( $r );
	}
}

if ( ! function_exists( 'dvg_fix_purge_caches' ) ) {
	function dvg_fix_purge_caches( $post_id = 0 ) {
		if ( $post_id ) {
			clean_post_cache( $post_id );
		}
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		do_action( 'litespeed_purge_all' );
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
	}
}

if ( ! function_exists( 'dvg_fix_apply' ) ) {
	// Applies one change and returns a one-line result.
	function dvg_fix_apply( $c ) {
		$type = isset( $c['type'] ) ? $c['type'] : '';

		if ( 'post' === $type ) {
			$id = isset( $c['id'] ) ? (int) $c['id'] : 0;
			$p  = $id ? get_post( $id ) : null;
			if ( ! $p || ! in_array( $p->post_type, array( 'trip', 'post', 'page' ), true ) ) {
				return 'post ' . $id . ': not found (only trips, posts and pages).';
			}
			if ( isset( $c['expect_title'] ) && $c['expect_title'] !== $p->post_title ) {
				return 'post ' . $id . ': skipped, title is now "' . $p->post_title . '" (expected "' . $c['expect_title'] . '").';
			}
			$args = array( 'ID' => $id );
			$out  = array();
			if ( ! empty( $c['title'] ) && $c['title'] !== $p->post_title ) {
				$args['post_title'] = sanitize_text_field( $c['title'] );
				$out[]              = 'title "' . $p->post_title . '" -> "' . $args['post_title'] . '"';
			}
			$old_url = get_permalink( $id );
			if ( ! empty( $c['new_slug'] ) && sanitize_title( $c['new_slug'] ) !== $p->post_name ) {
				$args['post_name'] = sanitize_title( $c['new_slug'] );
				$out[]             = 'slug ' . $p->post_name . ' -> ' . $args['post_name'];
			}
			if ( count( $args ) === 1 ) {
				return 'post ' . $id . ': nothing to change.';
			}
			$r = wp_update_post( $args, true );
			if ( is_wp_error( $r ) ) {
				return 'post ' . $id . ': error ' . $r->get_error_message();
			}
			if ( isset( $args['post_name'] ) ) {
				$old_path = trailingslashit( (string) wp_parse_url( $old_url, PHP_URL_PATH ) );
				$redirs   = get_option( 'dvg_fix_redirects', array() );
				$redirs   = is_array( $redirs ) ? $redirs : array();
				$redirs[ $old_path ] = (int) $id;
				update_option( 'dvg_fix_redirects', $redirs, false );
				$out[] = '301 from ' . $old_path . ' to ' . get_permalink( $id );
			}
			dvg_fix_purge_caches( $id );
			return 'post ' . $id . ': ' . implode( '; ', $out ) . '.';
		}

		if ( 'image_alt' === $type ) {
			$id = isset( $c['id'] ) ? (int) $c['id'] : 0;
			if ( ! $id || 'attachment' !== get_post_type( $id ) ) {
				return 'image ' . $id . ': not found.';
			}
			$now = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			if ( isset( $c['expect_alt'] ) && $c['expect_alt'] !== $now ) {
				return 'image ' . $id . ': skipped, alt is now "' . $now . '".';
			}
			update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $c['alt'] ) );
			if ( ! empty( $c['title'] ) ) {
				wp_update_post( array( 'ID' => $id, 'post_title' => sanitize_text_field( $c['title'] ) ) );
			}
			dvg_fix_purge_caches( $id );
			return 'image ' . $id . ': alt "' . $now . '" -> "' . sanitize_text_field( $c['alt'] ) . '".';
		}

		if ( 'remove_term' === $type ) {
			$id = isset( $c['id'] ) ? (int) $c['id'] : 0;
			$p  = $id ? get_post( $id ) : null;
			if ( ! $p || ! in_array( $p->post_type, array( 'trip', 'post' ), true ) || empty( $c['term_name'] ) ) {
				return 'remove_term ' . $id . ': not found.';
			}
			$out = array();
			foreach ( get_object_taxonomies( $p->post_type ) as $tax ) {
				$terms = wp_get_object_terms( $id, $tax );
				if ( is_wp_error( $terms ) ) {
					continue;
				}
				foreach ( $terms as $t ) {
					if ( 0 === strcasecmp( html_entity_decode( $t->name ), $c['term_name'] ) ) {
						wp_remove_object_terms( $id, (int) $t->term_id, $tax );
						$left  = wp_get_object_terms( $id, $tax, array( 'fields' => 'names' ) );
						$out[] = 'removed "' . $t->name . '" from ' . $tax . ' (still has: ' . ( $left && ! is_wp_error( $left ) ? implode( ', ', $left ) : 'none' ) . ')';
					}
				}
			}
			dvg_fix_purge_caches( $id );
			return '"' . $p->post_title . '" (' . $id . '): ' . ( $out ? implode( '; ', $out ) : 'did not have "' . $c['term_name'] . '"' ) . '.';
		}

		if ( 'elementor_text' === $type ) {
			$id = ( isset( $c['page'] ) && 'front' === $c['page'] ) ? (int) get_option( 'page_on_front' ) : ( isset( $c['page'] ) ? (int) $c['page'] : 0 );
			if ( ! $id || ! get_post( $id ) || empty( $c['find'] ) || ! isset( $c['replace'] ) ) {
				return 'elementor_text: page not found.';
			}
			$want = isset( $c['count'] ) ? (int) $c['count'] : 1;
			$data = (string) get_post_meta( $id, '_elementor_data', true );
			$f    = substr( wp_json_encode( (string) $c['find'] ), 1, -1 );
			$rp   = substr( wp_json_encode( (string) $c['replace'] ), 1, -1 );
			$n    = $data ? substr_count( $data, $f ) : 0;
			if ( $n !== $want ) {
				return 'elementor_text page ' . $id . ': skipped, found "' . $c['find'] . '" ' . $n . ' time(s), expected ' . $want . '.';
			}
			update_post_meta( $id, '_dvg_fix_backup_' . gmdate( 'YmdHis' ), wp_slash( $data ) );
			update_post_meta( $id, '_elementor_data', wp_slash( str_replace( $f, $rp, $data ) ) );
			$content = get_post_field( 'post_content', $id );
			if ( false !== strpos( $content, $c['find'] ) ) {
				wp_update_post( array( 'ID' => $id, 'post_content' => str_replace( $c['find'], $c['replace'], $content ) ) );
			}
			delete_post_meta( $id, '_elementor_css' );
			dvg_fix_purge_caches( $id );
			return 'elementor_text page ' . $id . ': "' . $c['find'] . '" -> "' . $c['replace'] . '" (backup kept).';
		}

		if ( 'rankmath_option' === $type ) {
			$group = isset( $c['group'] ) ? sanitize_key( $c['group'] ) : '';
			$name  = 'rank-math-options-' . $group;
			$opt   = get_option( $name );
			$key   = isset( $c['key'] ) ? (string) $c['key'] : '';
			if ( ! is_array( $opt ) || '' === $key ) {
				return 'rankmath_option: option ' . $name . ' not found.';
			}
			if ( ! array_key_exists( $key, $opt ) ) {
				$similar = array_filter( array_keys( $opt ), function ( $k ) use ( $key ) {
					return false !== stripos( $k, substr( $key, 0, 4 ) );
				} );
				return 'rankmath_option: no key "' . $key . '" in ' . $name . ' (similar keys: ' . ( $similar ? implode( ', ', $similar ) : 'none' ) . ').';
			}
			if ( isset( $c['expect'] ) && (string) $c['expect'] !== (string) $opt[ $key ] ) {
				return 'rankmath_option ' . $key . ': skipped, value is now "' . $opt[ $key ] . '".';
			}
			$old         = $opt[ $key ];
			$opt[ $key ] = sanitize_text_field( (string) $c['value'] );
			update_option( $name, $opt );
			dvg_fix_purge_caches();
			return 'rankmath_option ' . $key . ': "' . $old . '" -> "' . $opt[ $key ] . '".';
		}

		if ( 'trip_price' === $type ) {
			return dvg_fix_trip_price( $c );
		}

		if ( 'trip_tiers' === $type ) {
			return dvg_fix_trip_tiers( $c );
		}

		if ( 'tier_lead' === $type ) {
			return dvg_fix_tier_lead( $c );
		}

		if ( 'trip_fact' === $type ) {
			return dvg_fix_trip_fact( $c );
		}

		if ( 'trip_cost' === $type ) {
			return dvg_fix_trip_cost( $c );
		}

		if ( 'page_draft' === $type ) {
			return dvg_fix_page_draft( $c );
		}

		if ( 'faq_replace' === $type ) {
			// Replaces text inside the imported FAQ schema (_dvg_faq). pairs: [[find, replace], ...]; generic: also cheapest -> best-value.
			$id  = isset( $c['id'] ) ? (int) $c['id'] : 0;
			$faq = $id ? get_post_meta( $id, '_dvg_faq', true ) : '';
			if ( empty( $faq ) || ! is_array( $faq ) ) {
				return 'faq ' . $id . ': no FAQ schema.';
			}
			$pairs = isset( $c['pairs'] ) && is_array( $c['pairs'] ) ? $c['pairs'] : array();
			$drop  = isset( $c['drop'] ) && is_array( $c['drop'] ) ? $c['drop'] : array();
			$n     = 0;
			$new   = array();
			foreach ( $faq as $f ) {
				foreach ( array( 'q', 'a' ) as $k ) {
					$t = $f[ $k ];
					foreach ( $pairs as $pr ) {
						if ( is_array( $pr ) && 2 === count( $pr ) ) {
							$t = str_replace( $pr[0], $pr[1], $t );
						}
					}
					if ( ! empty( $c['generic'] ) ) {
						$t = preg_replace( array( '/\b(is|are) cheapest\b/', '/\bthe cheapest\b/', '/\bThe cheapest\b/', '/\bCheapest\b/', '/\bcheapest\b/' ), array( '$1 the best value', 'the best-value', 'The best-value', 'Best-value', 'best-value' ), $t );
					}
					foreach ( $drop as $d ) {
						$pos = strpos( $t, $d );
						if ( false !== $pos ) {
							$end = strpos( $t, '. ', $pos );
							$t   = trim( substr( $t, 0, $pos ) . ( false === $end ? '' : substr( $t, $end + 2 ) ) );
						}
					}
					$t = trim( preg_replace( '/ {2,}/', ' ', $t ) );
					if ( $t !== $f[ $k ] ) {
						$n++;
					}
					$f[ $k ] = $t;
				}
				$new[] = $f;
			}
			update_post_meta( $id, '_dvg_faq', $new );
			return 'faq ' . $id . ': ' . $n . ' text(s) changed.';
		}

		if ( 'seo_meta' === $type ) {
			return dvg_fix_seo_meta( $c );
		}

		return 'unknown change type "' . $type . '", skipped.';
	}
}

if ( ! function_exists( 'dvg_fix_seo_meta' ) ) {
	// Changes only the Rank Math SEO title and meta description of a published trip, post or page.
	// Never touches the focus keyword, content, URL or schema. Skips the change (and logs why) when:
	// the stored SEO title differs from expect_seo_title, the page has no focus keyword, or the new
	// title or description does not contain that keyword. The old values are kept as a backup.
	function dvg_fix_seo_meta( $c ) {
		$id = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$p  = $id ? get_post( $id ) : null;
		if ( ! $p || ! in_array( $p->post_type, array( 'trip', 'post', 'page' ), true ) || 'publish' !== $p->post_status ) {
			return 'seo_meta ' . $id . ': not found or not published.';
		}
		$old_t = (string) get_post_meta( $id, 'rank_math_title', true );
		$old_d = (string) get_post_meta( $id, 'rank_math_description', true );
		if ( isset( $c['expect_seo_title'] ) && $c['expect_seo_title'] !== $old_t ) {
			return 'seo_meta ' . $id . ': skipped, SEO title is now "' . $old_t . '" (expected "' . $c['expect_seo_title'] . '").';
		}
		$kws = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, 'rank_math_focus_keyword', true ) ) ) );
		$kw  = strtolower( (string) reset( $kws ) );
		if ( '' === $kw ) {
			return 'seo_meta ' . $id . ': skipped, no Rank Math focus keyword set.';
		}
		$new_t = isset( $c['seo_title'] ) ? sanitize_text_field( $c['seo_title'] ) : '';
		$new_d = isset( $c['seo_desc'] ) ? sanitize_text_field( $c['seo_desc'] ) : '';
		if ( '' === $new_t && '' === $new_d ) {
			return 'seo_meta ' . $id . ': nothing to change.';
		}
		foreach ( array( 'title' => $new_t, 'description' => $new_d ) as $what => $val ) {
			if ( '' !== $val && false === strpos( strtolower( $val ), $kw ) ) {
				return 'seo_meta ' . $id . ': skipped, new ' . $what . ' does not contain the focus keyword "' . $kw . '".';
			}
		}
		update_post_meta( $id, '_dvg_seo_backup_' . gmdate( 'YmdHis' ), array( 'title' => $old_t, 'description' => $old_d ) );
		$out = array();
		if ( '' !== $new_t && $new_t !== $old_t ) {
			update_post_meta( $id, 'rank_math_title', $new_t );
			$out[] = 'SEO title "' . $old_t . '" -> "' . $new_t . '"';
		}
		if ( '' !== $new_d && $new_d !== $old_d ) {
			update_post_meta( $id, 'rank_math_description', $new_d );
			$out[] = 'meta description updated';
		}
		dvg_fix_purge_caches( $id );
		return 'seo_meta "' . $p->post_title . '" (' . $id . '): ' . ( $out ? implode( '; ', $out ) : 'already up to date' ) . ' (keyword "' . $kw . '" kept, backup kept).';
	}
}

if ( ! function_exists( 'dvg_fix_swap_ids' ) ) {
	// Recursively replaces one post ID with another inside a meta value (ints and numeric strings).
	function dvg_fix_swap_ids( $v, $from, $to ) {
		if ( is_array( $v ) ) {
			$out = array();
			foreach ( $v as $k => $x ) {
				$nk         = ( (string) $k === (string) $from ) ? $to : $k;
				$out[ $nk ] = dvg_fix_swap_ids( $x, $from, $to );
			}
			return $out;
		}
		if ( ( is_int( $v ) || ( is_string( $v ) && ctype_digit( $v ) ) ) && (int) $v === (int) $from ) {
			return is_int( $v ) ? (int) $to : (string) $to;
		}
		return $v;
	}
}

if ( ! function_exists( 'dvg_fix_set_prices' ) ) {
	// In a WP Travel Engine "package-categories" style array: sets every price, and the sale price (or turns sale off).
	function dvg_fix_set_prices( $v, $price, $sale ) {
		if ( ! is_array( $v ) ) {
			return $v;
		}
		foreach ( $v as $k => $x ) {
			if ( in_array( $k, array( 'prices', 'price' ), true ) && is_array( $x ) ) {
				foreach ( $x as $i => $old ) {
					if ( '' !== (string) $old ) {
						$v[ $k ][ $i ] = (string) $price;
					}
				}
			} elseif ( in_array( $k, array( 'sale_prices', 'sale_price' ), true ) && is_array( $x ) ) {
				foreach ( $x as $i => $old ) {
					if ( '' !== (string) $old ) {
						$v[ $k ][ $i ] = $sale ? (string) $sale : '';
					}
				}
			} elseif ( in_array( $k, array( 'enabled_sale', 'sale_enabled' ), true ) && is_array( $x ) ) {
				foreach ( $x as $i => $unused ) {
					$v[ $k ][ $i ] = $sale ? '1' : '';
				}
			} elseif ( is_array( $x ) ) {
				$v[ $k ] = dvg_fix_set_prices( $x, $price, $sale );
			}
		}
		return $v;
	}
}

if ( ! function_exists( 'dvg_fix_short' ) ) {
	function dvg_fix_short( $v ) {
		$s = is_scalar( $v ) ? (string) $v : wp_json_encode( $v );
		return strlen( $s ) > 400 ? substr( $s, 0, 400 ) . '...' : $s;
	}
}

if ( ! function_exists( 'dvg_fix_trip_price' ) ) {
	// { "type":"trip_price", "id":13756, "source_trip":8080, "price":2070, "sale_price":0, "dry_run":true }
	// Gives a trip with no package a "From" price by copying the package set-up of a priced trip (source_trip),
	// or updates the prices of the trip's own package if it already has one. dry_run only reports.
	function dvg_fix_trip_price( $c ) {
		$id    = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$src   = isset( $c['source_trip'] ) ? (int) $c['source_trip'] : 0;
		$price = isset( $c['price'] ) ? (int) $c['price'] : 0;
		$sale  = ! empty( $c['sale_price'] ) ? (int) $c['sale_price'] : 0;
		$dry   = ! empty( $c['dry_run'] );
		if ( 'trip' !== get_post_type( $id ) || 'trip' !== get_post_type( $src ) || $price <= 0 ) {
			return 'trip_price ' . $id . ': needs a trip id, a priced source_trip and a price.';
		}
		$eff  = $sale ? $sale : $price;
		$note = array();
		$keep = '/price|package|pax|sale|primary|categor|_s_/i';

		if ( $dry ) {
			foreach ( get_post_meta( $src ) as $k => $vals ) {
				if ( preg_match( $keep, $k ) ) {
					$note[] = 'source trip meta ' . $k . ' = ' . dvg_fix_short( maybe_unserialize( $vals[0] ) );
				}
			}
			$s = get_post_meta( $src, 'wp_travel_engine_setting', true );
			if ( is_array( $s ) ) {
				foreach ( $s as $k => $x ) {
					if ( preg_match( $keep, $k ) ) {
						$note[] = 'source trip setting ' . $k . ' = ' . dvg_fix_short( $x );
					}
				}
			}
		}

		$own = get_post_meta( $id, 'packages_ids', true );
		$own = is_array( $own ) ? array_values( array_filter( $own ) ) : array();
		if ( $own ) {
			$pkg = (int) $own[0];
			$cat = get_post_meta( $pkg, 'package-categories', true );
			if ( $dry ) {
				$note[] = 'trip already has package ' . $pkg . '; package-categories = ' . dvg_fix_short( $cat ) . '; would set price ' . $price . ( $sale ? ', sale ' . $sale : '' ) . '.';
				return 'trip_price ' . $id . ' (dry run): ' . implode( ' || ', $note );
			}
			if ( ! is_array( $cat ) ) {
				return 'trip_price ' . $id . ': package ' . $pkg . ' has no package-categories, skipped.';
			}
			update_post_meta( $pkg, 'package-categories', dvg_fix_set_prices( $cat, $price, $sale ) );
		} else {
			$sp = get_post_meta( $src, 'packages_ids', true );
			$sp = is_array( $sp ) ? array_values( array_filter( $sp ) ) : array();
			if ( ! $sp || ! get_post( (int) $sp[0] ) ) {
				return 'trip_price ' . $id . ': source trip ' . $src . ' has no package to copy.';
			}
			$sp  = (int) $sp[0];
			$spo = get_post( $sp );
			if ( $dry ) {
				$note[] = 'source package ' . $sp . ' (type ' . $spo->post_type . ', parent ' . $spo->post_parent . ', title "' . $spo->post_title . '")';
				foreach ( get_post_meta( $sp ) as $k => $vals ) {
					if ( '_edit_lock' !== $k && '_edit_last' !== $k ) {
						$note[] = 'source package meta ' . $k . ' = ' . dvg_fix_short( maybe_unserialize( $vals[0] ) );
					}
				}
				$note[] = 'would create a copy for trip ' . $id . ' at price ' . $price . ( $sale ? ', sale ' . $sale : '' ) . '.';
				return 'trip_price ' . $id . ' (dry run): ' . implode( ' || ', $note );
			}
			$pkg = wp_insert_post( array(
				'post_type'   => $spo->post_type,
				'post_status' => $spo->post_status,
				'post_title'  => $spo->post_title,
				'post_parent' => ( (int) $spo->post_parent === $src ) ? $id : (int) $spo->post_parent,
				'post_author' => (int) $spo->post_author,
			), true );
			if ( is_wp_error( $pkg ) ) {
				return 'trip_price ' . $id . ': could not create package: ' . $pkg->get_error_message();
			}
			foreach ( get_post_meta( $sp ) as $k => $vals ) {
				if ( in_array( $k, array( '_edit_lock', '_edit_last' ), true ) ) {
					continue;
				}
				$v = dvg_fix_swap_ids( dvg_fix_swap_ids( maybe_unserialize( $vals[0] ), $src, $id ), $sp, $pkg );
				if ( 'package-categories' === $k ) {
					$v = dvg_fix_set_prices( $v, $price, $sale );
				}
				update_post_meta( $pkg, $k, $v );
			}
			update_post_meta( $id, 'packages_ids', array( $pkg ) );
			update_post_meta( $id, 'primary_package', $pkg );
			$note[] = 'created package ' . $pkg . ' (copied from ' . $sp . ')';
		}
		// Plain price fields used for listings, sorting and the trip schema (same keys as the source trip).
		update_post_meta( $id, 'wp_travel_engine_setting_trip_price', (string) $eff );
		update_post_meta( $id, 'wp_travel_engine_setting_trip_actual_price', (string) $price );
		update_post_meta( $id, '_s_price', (string) $eff );
		update_post_meta( $id, '_s_has_sale', $sale ? 'yes' : 'no' );
		dvg_fix_purge_caches( $id );
		$note[] = 'from price USD ' . $eff . ( $sale ? ' (regular ' . $price . ')' : '' );
		return 'trip_price "' . get_the_title( $id ) . '" (' . $id . '): ' . implode( '; ', $note ) . '.';
	}
}


if ( ! function_exists( 'dvg_fix_trip_tiers' ) ) {
	// Three packages per trip (Mid-range, Luxury, Premium Luxury), each copied from the source trip's package set-up.
	function dvg_fix_trip_tiers( $c ) {
		$id  = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$src = isset( $c['source_trip'] ) ? (int) $c['source_trip'] : 0;
		$tiers = array(
			'mid'     => array( 'Mid-range', isset( $c['mid'] ) ? (int) $c['mid'] : 0 ),
			'luxury'  => array( 'Luxury', isset( $c['luxury'] ) ? (int) $c['luxury'] : 0 ),
			'premium' => array( 'Premium Luxury', isset( $c['premium'] ) ? (int) $c['premium'] : 0 ),
		);
		if ( 'trip' !== get_post_type( $id ) || 'trip' !== get_post_type( $src ) || $tiers['mid'][1] <= 0 ) {
			return 'trip_tiers ' . $id . ': needs a trip id, a priced source_trip and at least a mid price.';
		}
		$sp = get_post_meta( $src, 'packages_ids', true );
		$sp = is_array( $sp ) ? array_values( array_filter( $sp ) ) : array();
		if ( ! $sp || ! get_post( (int) $sp[0] ) ) {
			return 'trip_tiers ' . $id . ': source trip ' . $src . ' has no package to copy.';
		}
		$sp  = (int) $sp[0];
		$spo = get_post( $sp );
		if ( ! empty( $c['dry_run'] ) ) {
			return 'trip_tiers ' . $id . ' (dry run): would create ' . implode( ', ', array_map( function ( $t ) { return $t[0] . ' $' . $t[1]; }, array_filter( $tiers, function ( $t ) { return $t[1] > 0; } ) ) ) . '.';
		}
		// Reuse this trip's own tier packages if an earlier run made them.
		$made = get_post_meta( $id, 'dvg_tier_packages', true );
		$made = is_array( $made ) ? $made : array();
		$ids  = array();
		$out  = array();
		foreach ( $tiers as $k => $t ) {
			if ( $t[1] <= 0 ) {
				continue;
			}
			$pkg = ( ! empty( $made[ $k ] ) && get_post( (int) $made[ $k ] ) ) ? (int) $made[ $k ] : 0;
			if ( ! $pkg ) {
				$pkg = wp_insert_post( array( 'post_type' => $spo->post_type, 'post_status' => $spo->post_status, 'post_title' => $t[0], 'post_author' => (int) $spo->post_author ), true );
				if ( is_wp_error( $pkg ) ) {
					return 'trip_tiers ' . $id . ': could not create package: ' . $pkg->get_error_message();
				}
				foreach ( get_post_meta( $sp ) as $mk => $vals ) {
					if ( in_array( $mk, array( '_edit_lock', '_edit_last' ), true ) ) {
						continue;
					}
					update_post_meta( $pkg, $mk, dvg_fix_swap_ids( dvg_fix_swap_ids( maybe_unserialize( $vals[0] ), $src, $id ), $sp, $pkg ) );
				}
			} else {
				wp_update_post( array( 'ID' => $pkg, 'post_title' => $t[0] ) );
			}
			$cat = get_post_meta( $pkg, 'package-categories', true );
			if ( is_array( $cat ) ) {
				update_post_meta( $pkg, 'package-categories', dvg_fix_set_prices( $cat, $t[1], 0 ) );
			}
			$made[ $k ] = $pkg;
			$ids[]      = $pkg;
			$out[]      = $t[0] . ' $' . $t[1];
		}
		update_post_meta( $id, 'dvg_tier_packages', $made );
		update_post_meta( $id, 'packages_ids', $ids );
		update_post_meta( $id, 'primary_package', $made['mid'] );
		update_post_meta( $id, 'dvg_tiers', array( 'mid' => $tiers['mid'][1], 'luxury' => $tiers['luxury'][1], 'premium' => $tiers['premium'][1] ) ); // resets any tier_lead: add a tier_lead change after it if needed
		$from = $tiers['mid'][1];
		update_post_meta( $id, 'wp_travel_engine_setting_trip_price', (string) $from );
		update_post_meta( $id, 'wp_travel_engine_setting_trip_actual_price', (string) $from );
		update_post_meta( $id, '_s_price', (string) $from );
		update_post_meta( $id, '_s_has_sale', 'no' );
		dvg_fix_purge_caches( $id );
		return 'trip_tiers "' . get_the_title( $id ) . '" (' . $id . '): ' . implode( ', ', $out ) . '.';
	}
}

if ( ! function_exists( 'dvg_fix_page_draft' ) ) {
	function dvg_fix_page_draft( $c ) {
		$slug = isset( $c['slug'] ) ? sanitize_title( $c['slug'] ) : '';
		if ( ! $slug || empty( $c['title'] ) || empty( $c['elementor'] ) || ! is_array( $c['elementor'] ) ) {
			return 'page_draft: needs a slug, a title and the Elementor content.';
		}
		$old = get_posts( array( 'post_type' => array( 'page', 'post' ), 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ), 'numberposts' => 1 ) );
		if ( $old ) {
			return 'page_draft ' . $slug . ': skipped, it already exists (' . $old[0]->ID . ', ' . $old[0]->post_status . ').';
		}
		$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
		$id    = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => sanitize_text_field( $c['title'] ), 'post_name' => $slug, 'post_author' => $admin ? (int) $admin[0] : 1, 'comment_status' => 'closed' ), true );
		if ( is_wp_error( $id ) ) {
			return 'page_draft ' . $slug . ': error ' . $id->get_error_message();
		}
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.20.0' );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $c['elementor'] ) ) );
		if ( ! empty( $c['template'] ) && in_array( $c['template'], array( 'elementor_header_footer', 'elementor_canvas', 'default' ), true ) ) {
			update_post_meta( $id, '_wp_page_template', $c['template'] );
		}
		if ( ! empty( $c['featured_image'] ) && 'attachment' === get_post_type( (int) $c['featured_image'] ) ) {
			set_post_thumbnail( $id, (int) $c['featured_image'] );
		}
		foreach ( array( 'seo_title' => 'rank_math_title', 'seo_desc' => 'rank_math_description', 'focus_keyword' => 'rank_math_focus_keyword' ) as $k => $m ) {
			if ( ! empty( $c[ $k ] ) ) {
				update_post_meta( $id, $m, sanitize_text_field( $c[ $k ] ) );
			}
		}
		return 'page_draft "' . $c['title'] . '" (' . $id . '): draft created, open it in Pages > Edit with Elementor.';
	}
}

// Short quote form for Elementor pages: [dvg_quote_form]
add_action( 'init', function () {
	if ( ! shortcode_exists( 'dvg_quote_form' ) ) {
		add_shortcode( 'dvg_quote_form', function () {
			return function_exists( 'dvg_lb_quick_box' ) ? dvg_lb_quick_box() : '<p><a href="https://divulgeadventures.com/safari-proposal-request/">Get a free quote</a></p>';
		} );
	}
} );

if ( ! function_exists( 'dvg_fix_tier_lead' ) ) {
	function dvg_fix_tier_lead( $c ) {
		$id    = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$lead  = isset( $c['lead'] ) ? (string) $c['lead'] : '';
		$tiers = get_post_meta( $id, 'dvg_tiers', true );
		$made  = get_post_meta( $id, 'dvg_tier_packages', true );
		if ( 'trip' !== get_post_type( $id ) || ! in_array( $lead, array( 'mid', 'luxury', 'premium' ), true ) || ! is_array( $tiers ) || ! is_array( $made ) || empty( $tiers[ $lead ] ) || empty( $made[ $lead ] ) || ! get_post( (int) $made[ $lead ] ) ) {
			return 'tier_lead ' . $id . ': needs a trip that already has that price level.';
		}
		$from = (int) $tiers[ $lead ];
		if ( isset( $c['expect_price'] ) && (int) $c['expect_price'] !== $from ) {
			return 'tier_lead ' . $id . ': skipped, ' . $lead . ' is now $' . $from . '.';
		}
		$ids = array( (int) $made[ $lead ] );
		foreach ( array( 'mid', 'luxury', 'premium' ) as $k ) {
			if ( $k !== $lead && ! empty( $tiers[ $k ] ) && ! empty( $made[ $k ] ) ) {
				$ids[] = (int) $made[ $k ];
			}
		}
		$tiers['lead'] = $lead;
		update_post_meta( $id, 'dvg_tiers', $tiers );
		update_post_meta( $id, 'packages_ids', $ids );
		update_post_meta( $id, 'primary_package', (int) $made[ $lead ] );
		update_post_meta( $id, 'wp_travel_engine_setting_trip_price', (string) $from );
		update_post_meta( $id, 'wp_travel_engine_setting_trip_actual_price', (string) $from );
		update_post_meta( $id, '_s_price', (string) $from );
		update_post_meta( $id, '_s_has_sale', 'no' );
		dvg_fix_purge_caches( $id );
		return 'tier_lead "' . get_the_title( $id ) . '" (' . $id . '): leads with ' . $lead . ', from $' . $from . '.';
	}
}

if ( ! function_exists( 'dvg_fix_trip_fact' ) ) {
	// Find and replace inside the Trip Info facts (wp_travel_engine_setting['trip_facts']) only.
	function dvg_fix_trip_fact( $c ) {
		$id   = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$find = isset( $c['find'] ) ? (string) $c['find'] : '';
		$rep  = isset( $c['replace'] ) ? (string) $c['replace'] : '';
		$want = isset( $c['count'] ) ? (int) $c['count'] : 1;
		$set  = get_post_meta( $id, 'wp_travel_engine_setting', true );
		if ( 'trip' !== get_post_type( $id ) || '' === $find || ! is_array( $set ) || empty( $set['trip_facts'] ) || ! is_array( $set['trip_facts'] ) ) {
			return 'trip_fact ' . $id . ': trip or Trip Info facts not found.';
		}
		$n    = 0;
		$walk = function ( $v ) use ( &$walk, &$n, $find, $rep ) {
			if ( is_array( $v ) ) {
				foreach ( $v as $k => $x ) {
					$v[ $k ] = $walk( $x );
				}
				return $v;
			}
			if ( is_string( $v ) && false !== strpos( $v, $find ) ) {
				$n += substr_count( $v, $find );
				return str_replace( $find, $rep, $v );
			}
			return $v;
		};
		$facts = $walk( $set['trip_facts'] );
		if ( $n !== $want ) {
			return 'trip_fact ' . $id . ': skipped, found "' . $find . '" ' . $n . ' time(s) in Trip Info, expected ' . $want . '.';
		}
		update_post_meta( $id, '_dvg_fix_backup_facts_' . gmdate( 'YmdHis' ), wp_slash( $set['trip_facts'] ) );
		$set['trip_facts'] = $facts;
		update_post_meta( $id, 'wp_travel_engine_setting', wp_slash( $set ) );
		dvg_fix_purge_caches( $id );
		return 'trip_fact "' . get_the_title( $id ) . '" (' . $id . '): "' . $find . '" -> "' . $rep . '" (backup kept).';
	}
}

if ( ! function_exists( 'dvg_fix_trip_cost' ) ) {
	// Find and replace inside the Includes/Excludes lists (wp_travel_engine_setting['cost']) only.
	function dvg_fix_trip_cost( $c ) {
		$id   = isset( $c['id'] ) ? (int) $c['id'] : 0;
		$find = isset( $c['find'] ) ? (string) $c['find'] : '';
		$rep  = isset( $c['replace'] ) ? (string) $c['replace'] : '';
		$want = isset( $c['count'] ) ? (int) $c['count'] : 1;
		$set  = get_post_meta( $id, 'wp_travel_engine_setting', true );
		if ( 'trip' !== get_post_type( $id ) || '' === $find || ! is_array( $set ) || empty( $set['cost'] ) || ! is_array( $set['cost'] ) ) {
			return 'trip_cost ' . $id . ': trip or Includes/Excludes not found.';
		}
		$n    = 0;
		$walk = function ( $v ) use ( &$walk, &$n, $find, $rep ) {
			if ( is_array( $v ) ) {
				foreach ( $v as $k => $x ) {
					$v[ $k ] = $walk( $x );
				}
				return $v;
			}
			if ( is_string( $v ) && false !== strpos( $v, $find ) ) {
				$n += substr_count( $v, $find );
				return str_replace( $find, $rep, $v );
			}
			return $v;
		};
		$cost = $walk( $set['cost'] );
		if ( $n !== $want ) {
			return 'trip_cost ' . $id . ': skipped, found "' . $find . '" ' . $n . ' time(s) in Includes/Excludes, expected ' . $want . '.';
		}
		update_post_meta( $id, '_dvg_fix_backup_cost_' . gmdate( 'YmdHis' ), wp_slash( $set['cost'] ) );
		$set['cost'] = $cost;
		update_post_meta( $id, 'wp_travel_engine_setting', wp_slash( $set ) );
		dvg_fix_purge_caches( $id );
		return 'trip_cost "' . get_the_title( $id ) . '" (' . $id . '): "' . $find . '" -> "' . $rep . '" (backup kept).';
	}
}

if ( ! function_exists( 'dvg_tiers_table' ) ) {
	function dvg_tiers_table( $tiers, $caption = '' ) {
		$g = '#043D0E';
		$o = '#C97A3D';
		$h = '<div class="dvg-tiers" style="margin:18px 0;padding:16px;border:1px solid #e3e3e3;border-radius:12px;background:#fff">';
		if ( $caption ) {
			$h .= '<p style="margin:0 0 10px;font-weight:600;color:' . $g . '">' . $caption . '</p>';
		}
		static $css = false;
		if ( ! $css ) {
			$css = true;
			$h  .= '<style>.dvg-tier{transition:border-color .25s,transform .25s,box-shadow .25s}.dvg-tier-row:hover .dvg-tier{border-color:#e3e3e3!important}.dvg-tier-row .dvg-tier:hover{border-color:' . $o . '!important;transform:translateY(-3px);box-shadow:0 8px 20px rgba(4,61,14,.12)}.dvg-tier-row .dvg-tier.is-sel{border-color:' . $o . '!important;background:#fdf6f0}.dvg-tier-pick{display:block;margin-top:6px;font-size:12px;font-weight:600;color:' . $o . '}</style><script>document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest(".dvg-tier");if(!b){return;}var row=b.parentNode;row.querySelectorAll(".dvg-tier").forEach(function(x){x.classList.remove("is-sel");x.style.borderColor="#e3e3e3";});b.classList.add("is-sel");var line="Preferred safari style: "+b.getAttribute("data-style")+" (from $"+b.getAttribute("data-price")+" per adult)";var w=document.getElementById("wte_enquiry_form_scroll_wrapper")||document.getElementById("dvg-enquiry");if(!w){return;}var ta=w.querySelector("textarea");if(ta){var v=ta.value.replace(/^Preferred safari style:[^\n]*\n?/,"");ta.value=line+"\n"+v;}w.querySelectorAll("input").forEach(function(f){if(/subject/i.test((f.name||"")+(f.id||""))&&f.type!=="hidden"){f.value=f.value.replace(/ \| .*$/,"")+" | "+b.getAttribute("data-style");}});w.scrollIntoView({behavior:"smooth",block:"start"});var n=w.querySelector("input[name=name]")||w.querySelector("input:not([type=hidden]):not([readonly]):not([name=website]):not([name*=subject])");if(n){setTimeout(function(){n.focus({preventScroll:true});},600);}});document.addEventListener("keydown",function(e){if((e.key==="Enter"||e.key===" ")&&e.target.classList&&e.target.classList.contains("dvg-tier")){e.preventDefault();e.target.click();}});</script>';
		}
		$h .= '<div class="dvg-tier-row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px">';
		$levels = array( 'mid' => 'Mid-range', 'luxury' => 'Luxury', 'premium' => 'Premium Luxury' );
		if ( ! empty( $tiers['lead'] ) && isset( $levels[ $tiers['lead'] ] ) ) {
			$levels = array( $tiers['lead'] => $levels[ $tiers['lead'] ] ) + $levels; // the leading level comes first
		}
		foreach ( $levels as $k => $label ) {
			if ( empty( $tiers[ $k ] ) ) {
				continue;
			}
			$bd = ( 'premium' === $k ) ? $o : '#e3e3e3';
			$h .= '<div class="dvg-tier" role="button" tabindex="0" data-style="' . esc_attr( $label ) . '" data-price="' . esc_attr( number_format( (int) $tiers[ $k ] ) ) . '" style="border:2px solid ' . $bd . ';border-radius:10px;padding:12px;cursor:pointer"><span style="display:block;font-size:13px;color:#555">' . $label . '</span>';
			$h .= '<span style="display:block;font-size:22px;font-weight:600;color:' . $g . '">from $' . esc_html( number_format( (int) $tiers[ $k ] ) ) . '</span><span class="dvg-tier-pick">Select &rarr;</span></div>';
		}
		$h .= '</div><p style="margin:10px 0 0;font-size:13px;color:#555">' . ( in_array( (int) get_the_ID(), array( 13742 ), true ) ? 'Per adult sharing, low season (April to May), including return flights and boat transfers. Other seasons cost more; we confirm your exact price.' : 'Per adult sharing, low season (April to May), based on a full vehicle of 6 guests. Other seasons and smaller groups cost more; we confirm your exact price.' ) . '</p></div>';
		return $h;
	}
}

// Trip pages: tier prices under the title (just after the review bar).
add_filter( 'the_content', function ( $content ) {
	static $done = false;
	if ( $done || is_admin() || is_feed() || ! is_singular( 'trip' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$t = get_post_meta( get_the_ID(), 'dvg_tiers', true );
	if ( ! is_array( $t ) || empty( $t['mid'] ) ) {
		return $content;
	}
	$done = true;
	return dvg_tiers_table( $t, 'Choose your safari style' ) . $content;
}, 24 );

if ( ! function_exists( 'dvg_fixes_run' ) ) {
	function dvg_fixes_run() {
		if ( get_transient( 'dvg_fixes_lock' ) ) {
			return array( 'Another run is in progress.' );
		}
		set_transient( 'dvg_fixes_lock', 1, 5 * MINUTE_IN_SECONDS );
		$done = get_option( 'dvg_fixes_done', array() );
		$done = is_array( $done ) ? $done : array();
		$hist = get_option( 'dvg_fixes_log', array() );
		$hist = is_array( $hist ) ? $hist : array();
		if ( '6' !== get_option( 'dvg_fixes_version' ) ) {
			// Files an older version of this snippet did not understand are tried again once.
			foreach ( $hist as $h ) {
				if ( isset( $h['file'], $h['results'] ) && false !== strpos( implode( ' ', (array) $h['results'] ), 'unknown change type' ) ) {
					$done = array_values( array_diff( $done, array( $h['file'] ) ) );
				}
			}
			update_option( 'dvg_fixes_version', '6', false );
		}
		$log  = array();

		$list = dvg_fix_gh_get( sprintf( 'https://api.github.com/repos/%s/%s/contents/fixes?ref=%s', rawurlencode( DVG_FIX_OWNER ), rawurlencode( DVG_FIX_REPO ), rawurlencode( DVG_FIX_BRANCH ) ) );
		if ( is_wp_error( $list ) ) {
			delete_transient( 'dvg_fixes_lock' );
			update_option( 'dvg_fixes_last', array( 'time' => current_time( 'mysql' ), 'msg' => $list->get_error_message() ), false );
			return array( $list->get_error_message() );
		}
		$files = json_decode( $list, true );
		$files = is_array( $files ) ? $files : array();
		usort( $files, function ( $a, $b ) {
			return strcmp( $a['name'], $b['name'] );
		} );
		foreach ( $files as $f ) {
			if ( empty( $f['name'] ) || substr( $f['name'], -5 ) !== '.json' || in_array( $f['name'], $done, true ) ) {
				continue;
			}
			$body = dvg_fix_gh_get( $f['download_url'], true );
			if ( is_wp_error( $body ) ) {
				$log[] = $f['name'] . ': ' . $body->get_error_message();
				continue; // try again next run
			}
			$j       = json_decode( $body, true );
			$results = array();
			if ( ! is_array( $j ) || empty( $j['changes'] ) || ! is_array( $j['changes'] ) ) {
				$results[] = 'Not a valid fixes file (needs a "changes" list).';
			} else {
				foreach ( $j['changes'] as $c ) {
					$results[] = is_array( $c ) ? dvg_fix_apply( $c ) : 'Invalid change, skipped.';
				}
			}
			$done[] = $f['name'];
			array_unshift( $hist, array( 'file' => $f['name'], 'time' => current_time( 'mysql' ), 'results' => $results ) );
			$log[] = $f['name'] . ': ' . implode( ' | ', $results );
		}
		update_option( 'dvg_fixes_done', $done, false );
		update_option( 'dvg_fixes_log', array_slice( $hist, 0, 30 ), false );
		update_option( 'dvg_fixes_last', array( 'time' => current_time( 'mysql' ), 'msg' => $log ? count( $log ) . ' file(s) applied' : 'Nothing new' ), false );
		delete_transient( 'dvg_fixes_lock' );
		return $log ? $log : array( 'Nothing new in /fixes.' );
	}
}

// 301 redirects for old addresses after a slug change (backup for WordPress's own old-slug redirect).
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$redirs = get_option( 'dvg_fix_redirects', array() );
	if ( ! $redirs || ! is_array( $redirs ) ) {
		return;
	}
	$path = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
	if ( isset( $redirs[ $path ] ) && 'publish' === get_post_status( $redirs[ $path ] ) ) {
		wp_safe_redirect( get_permalink( $redirs[ $path ] ), 301 );
		exit;
	}
}, 1 );

// Public read-only results log (no private data): /wp-json/dvg/v1/fixes-log
add_action( 'rest_api_init', function () {
	register_rest_route( 'dvg/v1', '/fixes-log', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			return array(
				'last'      => get_option( 'dvg_fixes_last' ),
				'next'      => wp_next_scheduled( 'dvg_site_fixes' ) ? wp_date( 'c', wp_next_scheduled( 'dvg_site_fixes' ) ) : null,
				'files'     => get_option( 'dvg_fixes_log', array() ),
			);
		},
	) );
} );

// Tools > Divulge Site Fixes
add_action( 'admin_menu', function () {
	add_management_page( 'Divulge Site Fixes', 'Divulge Site Fixes', 'manage_options', 'dvg-site-fixes', function () {
		$ran = null;
		if ( isset( $_POST['dvg_fixes_now'] ) && check_admin_referer( 'dvg_fixes_now' ) ) {
			$ran = dvg_fixes_run();
		}
		echo '<div class="wrap"><h1>Divulge Site Fixes</h1><p>Applies fix files from GitHub (' . esc_html( DVG_FIX_OWNER . '/' . DVG_FIX_REPO ) . '/fixes). Runs automatically every hour.</p>';
		if ( $ran ) {
			echo '<div class="notice notice-success"><p>' . implode( '<br>', array_map( 'esc_html', (array) $ran ) ) . '</p></div>';
		}
		echo '<form method="post">';
		wp_nonce_field( 'dvg_fixes_now' );
		echo '<p><button type="submit" name="dvg_fixes_now" value="1" class="button button-primary">Apply now</button></p></form><h2>Recent files</h2>';
		foreach ( (array) get_option( 'dvg_fixes_log', array() ) as $e ) {
			echo '<p><strong>' . esc_html( $e['file'] ) . '</strong> (' . esc_html( $e['time'] ) . ')<br>' . implode( '<br>', array_map( 'esc_html', (array) $e['results'] ) ) . '</p>';
		}
		echo '</div>';
	} );
} );

// Manual run for admins: /wp-admin/?dvg_fixes=1
add_action( 'admin_init', function () {
	if ( isset( $_GET['dvg_fixes'] ) && current_user_can( 'manage_options' ) ) {
		dvg_fixes_run();
		wp_safe_redirect( admin_url( 'tools.php?page=dvg-site-fixes' ) );
		exit;
	}
} );

// ===========================================================================
// Destination pages: price bands, booking terms and a short enquiry form,
// shown just above the "Plan Your ... Today" call to action (added 30 Nov 2026).
// Prices are read live from the trips in that destination, so they stay current.
// ===========================================================================
if ( ! defined( 'DVG_ENQUIRY_TO' ) ) define( 'DVG_ENQUIRY_TO', 'bookings@divulgeadventures.com' );

if ( ! function_exists( 'dvg_trip_price_of' ) ) {
	function dvg_trip_price_of( $id ) {
		$p = get_post_meta( $id, 'wp_travel_engine_setting_trip_price', true );
		if ( ! is_numeric( $p ) || (float) $p <= 0 ) {
			$p = get_post_meta( $id, '_s_price', true );
		}
		return ( is_numeric( $p ) && (float) $p > 0 ) ? (int) round( (float) $p ) : 0;
	}
}

if ( ! function_exists( 'dvg_trip_tier' ) ) {
	// "budget", "luxury" or "mid", from the trip's categories (any trip taxonomy) or its title.
	function dvg_trip_tier( $id ) {
		$names = array( get_the_title( $id ) );
		foreach ( get_object_taxonomies( 'trip' ) as $tax ) {
			$t = wp_get_object_terms( $id, $tax, array( 'fields' => 'names' ) );
			if ( ! is_wp_error( $t ) ) {
				$names = array_merge( $names, $t );
			}
		}
		$all = strtolower( implode( ' | ', $names ) );
		if ( false !== strpos( $all, 'luxury' ) ) {
			return 'luxury';
		}
		if ( false !== strpos( $all, 'budget' ) ) {
			return 'budget';
		}
		return 'mid';
	}
}

if ( ! function_exists( 'dvg_is_safari_trip' ) ) {
	// Price bands only use safaris of 2+ days: no day trips, team building, excursions, hikes or climbs.
	function dvg_is_safari_trip( $id ) {
		$s    = get_post_meta( $id, 'wp_travel_engine_setting', true );
		$days = ( is_array( $s ) && isset( $s['trip_duration'] ) ) ? (int) $s['trip_duration'] : 0;
		$unit = ( is_array( $s ) && isset( $s['trip_duration_unit'] ) ) ? strtolower( (string) $s['trip_duration_unit'] ) : 'days';
		if ( false !== strpos( $unit, 'hour' ) || $days < 2 ) {
			return false;
		}
		$names = array( get_the_title( $id ) );
		foreach ( get_object_taxonomies( 'trip' ) as $tax ) {
			$t = wp_get_object_terms( $id, $tax, array( 'fields' => 'names' ) );
			if ( ! is_wp_error( $t ) ) {
				$names = array_merge( $names, $t );
			}
		}
		return ! preg_match( '/team building|excursion|day trip|climb|hike|hiking/i', implode( ' | ', $names ) );
	}
}

if ( ! function_exists( 'dvg_dest_bands' ) ) {
	function dvg_dest_bands( $term ) {
		$key  = 'dvg_bands2_' . $term->term_id;
		$hit  = get_transient( $key );
		if ( is_array( $hit ) ) {
			return $hit;
		}
		$ids  = get_posts( array(
			'post_type'      => 'trip',
			'post_status'    => 'publish',
			'posts_per_page' => 300,
			'fields'         => 'ids',
			'tax_query'      => array( array( 'taxonomy' => $term->taxonomy, 'field' => 'term_id', 'terms' => (int) $term->term_id, 'include_children' => true ) ),
		) );
		$best = array();
		foreach ( $ids as $id ) {
			$price = dvg_trip_price_of( $id );
			if ( ! $price || ! dvg_is_safari_trip( $id ) ) {
				continue;
			}
			$tier = dvg_trip_tier( $id );
			if ( ! isset( $best[ $tier ] ) || $price < $best[ $tier ]['price'] ) {
				$best[ $tier ] = array( 'price' => $price, 'title' => get_the_title( $id ), 'url' => get_permalink( $id ) );
			}
		}
		set_transient( $key, $best, 6 * HOUR_IN_SECONDS );
		return $best;
	}
}
add_action( 'save_post_trip', function () {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_dvg\\_bands%' OR option_name LIKE '\\_transient\\_timeout\\_dvg\\_bands%'" );
} );

if ( ! function_exists( 'dvg_dest_sample' ) ) {
	// The destination's sample trip for the tier table: a safari with tier prices, closest to 4 days.
	function dvg_dest_sample( $term ) {
		$ids  = get_posts( array( 'post_type' => 'trip', 'post_status' => 'publish', 'posts_per_page' => 300, 'fields' => 'ids', 'meta_key' => 'dvg_tiers',
			'tax_query' => array( array( 'taxonomy' => $term->taxonomy, 'field' => 'term_id', 'terms' => (int) $term->term_id, 'include_children' => true ) ) ) );
		$best = null;
		foreach ( $ids as $id ) {
			$t = get_post_meta( $id, 'dvg_tiers', true );
			if ( ! is_array( $t ) || empty( $t['mid'] ) || ! dvg_is_safari_trip( $id ) ) {
				continue;
			}
			$s    = get_post_meta( $id, 'wp_travel_engine_setting', true );
			$days = ( is_array( $s ) && isset( $s['trip_duration'] ) ) ? (int) $s['trip_duration'] : 0;
			$score = abs( $days - 4 ) * 100000 + (int) $t['mid'];
			if ( ! $best || $score < $best['score'] ) {
				$best = array( 'score' => $score, 'tiers' => $t, 'title' => get_the_title( $id ), 'url' => get_permalink( $id ) );
			}
		}
		return $best;
	}
}

if ( ! function_exists( 'dvg_dest_box_html' ) ) {
	function dvg_dest_box_html( $term ) {
		$bands  = dvg_dest_bands( $term );
		$sample = dvg_dest_sample( $term );
		$name  = preg_replace( '/\s+(safaris?|gorilla trek(king)?|tours?)$/i', '', $term->name );
		$g     = '#043D0E';
		$o     = '#C97A3D';
		$h     = '<section id="dvg-prices" style="margin:32px 0;padding:20px;border:1px solid #e3e3e3;border-radius:12px;background:#fff">';
		if ( $sample ) {
			$h .= '<h2 style="margin:0 0 4px;color:' . $g . '">' . esc_html( $name ) . ' safari prices at a glance</h2>';
			$h .= dvg_tiers_table( $sample['tiers'], 'Example: <a href="' . esc_url( $sample['url'] ) . '">' . esc_html( $sample['title'] ) . '</a>' );
		} elseif ( $bands ) {
			$h .= '<h2 style="margin:0 0 4px;color:' . $g . '">' . esc_html( $name ) . ' safari prices at a glance</h2>';
			$h .= '<p style="margin:0 0 14px;color:#555;font-size:15px">Low-season "from" prices per adult sharing. Each trip page shows its full price.</p>';
			$h .= '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">';
			foreach ( array( 'budget' => 'Budget', 'mid' => 'Mid-range', 'luxury' => 'Luxury' ) as $k => $label ) {
				if ( empty( $bands[ $k ] ) ) {
					continue;
				}
				$b  = $bands[ $k ];
				$bd = ( 'luxury' === $k ) ? '2px solid ' . $o : '1px solid #e3e3e3';
				$h .= '<a href="' . esc_url( $b['url'] ) . '" style="display:block;text-decoration:none;border:' . $bd . ';border-radius:10px;padding:12px;color:#1a1a1a">';
				$h .= '<span style="display:block;font-size:13px;color:#555">' . esc_html( $label ) . '</span>';
				$h .= '<span style="display:block;font-size:24px;font-weight:600;color:' . $g . '">from $' . esc_html( number_format( $b['price'] ) ) . '</span>';
				$h .= '<span style="display:block;font-size:13px;color:#555">' . esc_html( $b['title'] ) . '</span></a>';
			}
			$h .= '</div>';
		}
		$h .= '<h3 style="margin:20px 0 8px;color:' . $g . '">Before you book</h3><ul style="margin:0 0 0 18px;padding:0;font-size:15px;line-height:1.7">';
		$h .= '<li>Included: private Land Cruiser and guide, park fees, meals and lodges as listed on each trip</li>';
		$h .= '<li>Deposit of 30% to 40% to confirm; balance due 2 to 4 weeks before travel</li>';
		$h .= '<li>Cancellation: 90 days or more before travel, deposit kept; 90 to 60 days, 50%; 59 to 31 days, 75%; 30 days or less, 100%</li>';
		$h .= '<li>Not included: international flights, travel insurance and tips</li></ul>';
		$h .= '<p style="margin:6px 0 0;font-size:13px"><a href="' . esc_url( home_url( '/terms-and-conditions/' ) ) . '">Full terms and conditions</a></p>';

		// Short enquiry form.
		$sent = isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'];
		$h   .= '<div id="dvg-enquiry" class="dvg-df">';
		$h   .= '<style>.dvg-df{margin:26px 0 0;background:#fff;border:1px solid #e6e1da;border-top:5px solid #043D0E;border-radius:14px;padding:26px;box-shadow:0 6px 24px rgba(4,61,14,.08)}.dvg-df h3{margin:0 0 4px!important;color:#043D0E;font-size:22px}.dvg-df .dvg-df-sub{margin:0 0 18px;color:#666;font-size:14px}.dvg-df form{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 18px}.dvg-df .dvg-f{display:flex;flex-direction:column;min-width:0}.dvg-df .dvg-full{grid-column:1/-1}.dvg-df label{font-size:13px;font-weight:600;color:#043D0E;text-transform:uppercase;letter-spacing:.4px;margin:0 0 6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.dvg-df label b{color:#C97A3D}.dvg-df input,.dvg-df textarea{width:100%;box-sizing:border-box;padding:13px 15px;border:1px solid #d6d0c8;border-radius:10px;background:#faf8f5;color:#222;font-size:15px;line-height:1.4;font-family:inherit;transition:border-color .2s,box-shadow .2s}.dvg-df ::placeholder{color:#8a857e;opacity:1}.dvg-df input:focus,.dvg-df textarea:focus{outline:0;border-color:#C97A3D;box-shadow:0 0 0 3px rgba(201,122,61,.2);background:#fff}.dvg-df textarea{min-height:140px;resize:vertical}.dvg-df button{grid-column:1/-1;padding:15px 20px;border:0;border-radius:10px;background:#C97A3D;color:#fff;font-size:17px;font-weight:700;letter-spacing:.3px;cursor:pointer;transition:background .2s}.dvg-df button:hover{background:#043D0E}@media(max-width:860px){.dvg-df form{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.dvg-df{padding:18px}.dvg-df form{grid-template-columns:1fr}}</style>';
		$h   .= '<h3>Ask about a ' . esc_html( $name ) . ' safari</h3><p class="dvg-df-sub">Tell us your plans and we will send you a tailored proposal, usually within 24 hours.</p>';
		if ( $sent ) {
			$h .= '<p style="padding:12px;border-radius:8px;background:#eef5ee;color:' . $g . '">Thank you. Your enquiry has reached our Nairobi office and we will reply by email shortly.</p>';
		} else {
			$fld = function ( $label, $req, $input, $full = false ) {
				return '<div class="dvg-f' . ( $full ? ' dvg-full' : '' ) . '"><label>' . $label . ( $req ? ' <b>*</b>' : '' ) . '</label>' . $input . '</div>';
			};
			$h .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			$h .= '<input type="hidden" name="action" value="dvg_dest_enquiry"><input type="hidden" name="dest" value="' . esc_attr( $name ) . '">';
			$h .= '<input type="hidden" name="back" value="' . esc_attr( get_term_link( $term ) ) . '"><input type="hidden" name="t" value="' . time() . '">';
			$h .= wp_nonce_field( 'dvg_dest_enquiry', '_dvgn', true, false );
			$h .= '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px" aria-hidden="true">';
			$h .= $fld( 'Subject', true, '<input required name="subject" value="' . esc_attr( $name . ' safari enquiry' ) . '" placeholder="What would you like to ask about?">', true );
			$h .= $fld( 'Your name', true, '<input required name="name" placeholder="Enter your name">' );
			$h .= $fld( 'Your email', true, '<input required type="email" name="email" placeholder="Enter your email">' );
			$h .= $fld( 'WhatsApp number', false, '<input type="tel" name="phone" inputmode="tel" pattern="^\\+?[0-9 ()-]{7,20}$" title="Include your country code, for example +44 7700 900123" placeholder="+44 7700 900123">' );
			$h .= $fld( 'Travel month and year', false, '<input name="when" placeholder="e.g. August 2027">' );
			$h .= $fld( 'No. of adults', false, '<input type="number" min="1" name="adults" placeholder="Number of adults">' );
			$h .= $fld( 'No. of children', false, '<input type="number" min="0" name="children" placeholder="Number of children">' );
			$h .= $fld( 'Your message', false, '<textarea name="message" rows="4" placeholder="Your travel dates, number of travellers and anything else we should know"></textarea>', true );
			$h .= '<button type="submit">Send enquiry</button></form>';
		}
		$h .= '</div>';
		return $h . '</section>';
	}
}

add_action( 'template_redirect', function () {
	if ( ! is_tax( 'destination' ) ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term || empty( $term->term_id ) ) {
		return;
	}
	ob_start( function ( $html ) use ( $term ) {
		if ( false !== strpos( $html, 'id="dvg-prices"' ) ) {
			return $html;
		}
		if ( ! preg_match( '/<h[23][^>]*>(?:(?!<\/h[23]>).){0,200}Plan Your/is', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return $html; // no call-to-action heading found: leave the page unchanged
		}
		$pos = $m[0][1];
		return substr( $html, 0, $pos ) . dvg_dest_box_html( $term ) . substr( $html, $pos );
	} );
}, 5 );

// Enquiry form handler: emails the office, then returns the visitor to the page.
foreach ( array( 'admin_post_dvg_dest_enquiry', 'admin_post_nopriv_dvg_dest_enquiry' ) as $hook ) {
	add_action( $hook, function () {
		$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : home_url( '/' );
		$back = wp_validate_redirect( $back, home_url( '/' ) );
		$ok   = isset( $_POST['_dvgn'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_dvgn'] ) ), 'dvg_dest_enquiry' );
		$bot  = ! empty( $_POST['website'] ) || ( time() - (int) ( isset( $_POST['t'] ) ? $_POST['t'] : 0 ) ) < 4;
		$mail = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( $ok && ! $bot && is_email( $mail ) ) {
			$f = function ( $k ) {
				return isset( $_POST[ $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : '';
			};
			$body = "New enquiry from the " . $f( 'dest' ) . " destination page\n\n"
				. 'Name: ' . $f( 'name' ) . "\nEmail: " . $mail . "\nPhone/WhatsApp: " . $f( 'phone' )
				. "\nTravel: " . $f( 'when' ) . "\nAdults: " . $f( 'adults' ) . "\nChildren: " . $f( 'children' )
				. "\n\nMessage:\n" . $f( 'message' ) . "\n\nPage: " . $back;
			$subj = $f( 'subject' ) ? $f( 'subject' ) : $f( 'dest' );
			$body = 'Subject: ' . $subj . "\n" . $body;
			wp_mail( DVG_ENQUIRY_TO, 'Safari enquiry: ' . $subj . ' - ' . $f( 'name' ), $body, array( 'Reply-To: ' . $f( 'name' ) . ' <' . $mail . '>' ) );
		}
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#dvg-enquiry' );
		exit;
	} );
}

// Public read-only list of trips and their "from" prices, used to find trips with no price.
add_action( 'rest_api_init', function () {
	register_rest_route( 'dvg/v1', '/trip-prices', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$out = array();
			foreach ( get_posts( array( 'post_type' => 'trip', 'post_status' => 'publish', 'posts_per_page' => 500, 'fields' => 'ids' ) ) as $id ) {
				$out[] = array( 'id' => $id, 'slug' => get_post_field( 'post_name', $id ), 'title' => get_the_title( $id ), 'price' => dvg_trip_price_of( $id ), 'tier' => dvg_trip_tier( $id ), 'tiers' => get_post_meta( $id, 'dvg_tiers', true ) ?: null );
			}
			return $out;
		},
	) );
} );

// Trip pages: brand styling for the WP Travel Engine enquiry form (added 30 Nov 2026).
add_action( 'wp_head', function () {
	if ( ! is_singular( 'trip' ) ) {
		return;
	}
	echo '<style id="dvg-enquiry-style">
#wte_enquiry_form_scroll_wrapper{background:#fff;border:1px solid #e6e1da;border-top:5px solid #043D0E;border-radius:14px;padding:28px;margin:28px 0;box-shadow:0 6px 24px rgba(4,61,14,.08)}
#wte_enquiry_form_scroll_wrapper form{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:18px 20px!important;background:transparent!important;padding:0!important}
#wte_enquiry_form_scroll_wrapper form>*{margin:0!important;width:100%!important;max-width:100%!important;min-width:0!important;float:none!important;grid-column:auto!important}
#wte_enquiry_form_scroll_wrapper form div{width:100%!important;max-width:100%!important;box-sizing:border-box}
#wte_enquiry_form_scroll_wrapper h1,#wte_enquiry_form_scroll_wrapper h2,#wte_enquiry_form_scroll_wrapper h3,#wte_enquiry_form_scroll_wrapper h4,#wte_enquiry_form_scroll_wrapper h5,#wte_enquiry_form_scroll_wrapper .title{color:#043D0E;font-size:22px!important;line-height:1.3!important;margin:0 0 4px!important;font-weight:700}
#wte_enquiry_form_scroll_wrapper form>*:has(h1,h2,h3,h4,h5,.title),#wte_enquiry_form_scroll_wrapper form>h1,#wte_enquiry_form_scroll_wrapper form>h2,#wte_enquiry_form_scroll_wrapper form>h3,#wte_enquiry_form_scroll_wrapper form>h4,#wte_enquiry_form_scroll_wrapper form>h5,#wte_enquiry_form_scroll_wrapper form>*:first-child:has(h1,h2,h3,h4,h5),#wte_enquiry_form_scroll_wrapper form>*:has(textarea),#wte_enquiry_form_scroll_wrapper form>*:has([type=submit]),#wte_enquiry_form_scroll_wrapper form>*:has(button),#wte_enquiry_form_scroll_wrapper form>*:last-child,#wte_enquiry_form_scroll_wrapper form>*:not(:has(input:not([type=hidden]),select,textarea,button)){grid-column:1/-1!important}
#wte_enquiry_form_scroll_wrapper label{display:block!important;font-size:13px!important;font-weight:600;color:#043D0E;text-transform:uppercase;letter-spacing:.4px;margin:0 0 6px!important;white-space:nowrap}
#wte_enquiry_form_scroll_wrapper label *{display:inline!important;color:#C97A3D}
#wte_enquiry_form_scroll_wrapper input:not([type=submit]):not([type=checkbox]):not([type=radio]):not([type=hidden]),#wte_enquiry_form_scroll_wrapper select,#wte_enquiry_form_scroll_wrapper textarea{display:block!important;width:100%!important;max-width:100%!important;min-width:0!important;height:auto!important;box-sizing:border-box!important;padding:13px 15px!important;border:1px solid #d6d0c8!important;border-radius:10px!important;background:#faf8f5!important;color:#222!important;font-size:15px!important;line-height:1.4!important;transition:border-color .2s,box-shadow .2s}
#wte_enquiry_form_scroll_wrapper ::placeholder{color:#8a857e!important;opacity:1}
#wte_enquiry_form_scroll_wrapper input:focus,#wte_enquiry_form_scroll_wrapper select:focus,#wte_enquiry_form_scroll_wrapper textarea:focus{outline:0;border-color:#C97A3D!important;box-shadow:0 0 0 3px rgba(201,122,61,.2)!important;background:#fff!important}
#wte_enquiry_form_scroll_wrapper textarea{min-height:140px!important;resize:vertical}
#wte_enquiry_form_scroll_wrapper [type=submit],#wte_enquiry_form_scroll_wrapper button{display:block!important;width:100%!important;max-width:100%!important;padding:15px 20px!important;border:0!important;border-radius:10px!important;background:#C97A3D!important;color:#fff!important;font-size:17px!important;font-weight:700!important;letter-spacing:.3px;cursor:pointer;transition:background .2s,transform .1s}
#wte_enquiry_form_scroll_wrapper [type=submit]:hover,#wte_enquiry_form_scroll_wrapper button:hover{background:#043D0E!important}
#wte_enquiry_form_scroll_wrapper [type=submit]:active{transform:scale(.99)}
@media(max-width:640px){#wte_enquiry_form_scroll_wrapper{padding:18px}#wte_enquiry_form_scroll_wrapper form{grid-template-columns:1fr!important}}
</style>';
} );

// Trip pages: fill the required Enquiry Subject with the trip name and hide it (added 30 Nov 2026).
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'trip' ) ) {
		return;
	}
	echo '<script id="dvg-tiers-move">(function(){var t=document.querySelector(".dvg-tiers");if(!t){return;}var hs=document.querySelectorAll("h2,h3,h4");for(var i=0;i<hs.length;i++){if(hs[i].textContent.trim().toLowerCase()==="highlights"&&!t.contains(hs[i])){hs[i].parentNode.insertBefore(t,hs[i]);return;}}var c=document.querySelectorAll(".post-data.overview,[class*=overview],[id*=overview]");for(var k=0;k<c.length;k++){var el=c[k];if(/^(A|LI|UL|NAV|SPAN)$/.test(el.tagName)||el.contains(t)||el.closest("nav,ul")){continue;}var ps=el.querySelectorAll("p");if(!ps.length){continue;}var last=ps[ps.length-1];last.parentNode.insertBefore(t,last.nextSibling);return;}})();</script>';
	$subject = 'Enquiry: ' . wp_strip_all_tags( get_the_title() );
	echo '<script id="dvg-enquiry-subject">(function(){var w=document.getElementById("wte_enquiry_form_scroll_wrapper");if(!w){return;}w.querySelectorAll("input,textarea").forEach(function(f){var n=(f.name||"")+" "+(f.id||"");if(!/subject/i.test(n)||f.type==="hidden"){return;}f.value=' . wp_json_encode( $subject ) . ';var b=f.closest("form>*");if(b&&!b.querySelector("textarea,[type=submit],button")){b.style.display="none";}else{f.style.display="none";var l=w.querySelector("label[for=\'"+f.id+"\']");if(l){l.style.display="none";}}});})();</script>';
} );
