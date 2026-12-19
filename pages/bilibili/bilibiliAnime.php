<?php
/**
 * The anime a Bilibili user follows, for the anime-tracking page template.
 *
 * Fetched with the WordPress HTTP API and cached for an hour.
 */
class bilibiliAnime {
	/** @var array[] Each item: title, cover, total, progress, evaluate, season_id. */
	public $items = array();
	public $sum   = 0;

	const PAGE_SIZE = 15;
	const MAX_PAGES = 20;

	/**
	 * @param int    $uid    Bilibili user ID.
	 * @param string $cookie Optional Bilibili cookie, needed when the list is private.
	 */
	public function __construct( $uid, $cookie = '' ) {
		$uid = absint( $uid );
		if ( ! $uid ) {
			return;
		}
		$key   = 'kratos_bili_anime_' . $uid;
		$items = get_transient( $key );
		if ( ! is_array( $items ) ) {
			$items = $this->fetch( $uid, (string) $cookie );
			set_transient( $key, $items, $items ? HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
		}
		$this->items = $items;
		$this->sum   = count( $items );
	}

	private function request( $uid, $page, $cookie ) {
		$headers = array( 'Referer' => 'https://www.bilibili.com/' );
		if ( '' !== $cookie ) {
			// Strip CR/LF so the setting can't inject extra headers.
			$headers['Cookie'] = preg_replace( '/[\r\n]+/', '', $cookie );
		}
		$response = wp_safe_remote_get(
			add_query_arg(
				array(
					'type'          => 1,
					'follow_status' => 0,
					'pn'            => $page,
					'ps'            => self::PAGE_SIZE,
					'vmid'          => $uid,
				),
				'https://api.bilibili.com/x/space/bangumi/follow/list'
			),
			array(
				'timeout'    => 5,
				'user-agent' => 'Mozilla/5.0 (compatible; Kratos WordPress theme)',
				'headers'    => $headers,
			)
		);
		if ( is_wp_error( $response ) ) {
			return array();
		}
		$json = json_decode( wp_remote_retrieve_body( $response ), true );
		return isset( $json['data'] ) && is_array( $json['data'] ) ? $json['data'] : array();
	}

	/**
	 * Episode number from a progress label like "看到第3话", or '' if none.
	 * Returns 'done' when the series is marked as finished.
	 */
	private static function progress( $label ) {
		$label = (string) $label;
		if ( preg_match( '/(\d+)/', $label, $m ) ) {
			return $m[1];
		}
		return false !== mb_strpos( $label, '完' ) ? 'done' : '';
	}

	private function fetch( $uid, $cookie ) {
		$items = array();
		$page  = 1;
		do {
			$data = $this->request( $uid, $page, $cookie );
			foreach ( (array) ( $data['list'] ?? array() ) as $row ) {
				$items[] = array(
					'title'     => sanitize_text_field( $row['title'] ?? '' ),
					'cover'     => esc_url_raw( preg_replace( '#^(https?:)?//#i', 'https://', (string) ( $row['cover'] ?? '' ) ) ),
					'total'     => sanitize_text_field( $row['new_ep']['title'] ?? '' ),
					'progress'  => self::progress( $row['progress'] ?? '' ),
					'evaluate'  => sanitize_text_field( $row['evaluate'] ?? '' ),
					'season_id' => absint( $row['season_id'] ?? 0 ),
				);
			}
			$total = absint( $data['total'] ?? 0 );
			++$page;
		} while ( $data && count( $items ) < $total && $page <= self::MAX_PAGES );
		return $items;
	}

	/**
	 * Watched percentage for an item (0–100).
	 *
	 * @param array $item Item from $items.
	 * @return int
	 */
	public static function percent( $item ) {
		if ( 'done' === $item['progress'] ) {
			return 100;
		}
		if ( '' === $item['progress'] ) {
			return 0;
		}
		if ( is_numeric( $item['total'] ) && (int) $item['total'] > 0 ) {
			return (int) min( 100, round( (int) $item['progress'] / (int) $item['total'] * 100 ) );
		}
		return 100;
	}
}
