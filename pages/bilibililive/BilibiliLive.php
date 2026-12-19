<?php
/**
 * Bilibili profile data for the "Bibo" layout.
 *
 * Profile data is fetched with the WordPress HTTP API and cached in a
 * transient, so a page view no longer makes four blocking API calls.
 */
class BilibiliLive {
	public $uid;
	public $usrname = '';      // Username.
	public $sign = '';         // Signature.
	public $isvip = false;
	public $level = 0;
	public $sex = '';
	public $advanter = '';     // Avatar URL.
	public $hangpicture = '';  // Avatar pendant.
	public $attation = 0;      // Following count.
	public $fans = 0;
	public $play = 0;          // Total plays.
	public $birthday = '';
	public $spacepicture = ''; // Space banner image.
	public $archivecount = 0;
	public $next_url = '';     // Offset for the next page of dynamics.

	const CACHE_TTL = 6 * HOUR_IN_SECONDS;

	public function __construct( $uid ) {
		$this->uid = absint( $uid );
		if ( ! $this->uid ) {
			return;
		}
		$key  = 'kratos_bili_profile_' . $this->uid;
		$data = get_transient( $key );
		if ( ! is_array( $data ) ) {
			$data = $this->fetch_profile();
			// Cache failures briefly so an API outage doesn't hammer Bilibili.
			set_transient( $key, $data, $data ? self::CACHE_TTL : 10 * MINUTE_IN_SECONDS );
		}
		foreach ( $data as $prop => $value ) {
			if ( property_exists( $this, $prop ) ) {
				$this->$prop = $value;
			}
		}
	}

	/**
	 * GET a Bilibili API endpoint and return its `data` member.
	 *
	 * @param string $url Endpoint URL.
	 * @return array
	 */
	private static function api( $url ) {
		$response = wp_safe_remote_get(
			$url,
			array(
				'timeout'    => 5,
				'user-agent' => 'Mozilla/5.0 (compatible; Kratos WordPress theme)',
				'headers'    => array( 'Referer' => 'https://www.bilibili.com/' ),
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}
		$json = json_decode( wp_remote_retrieve_body( $response ), true );
		return ( is_array( $json ) && isset( $json['data'] ) && is_array( $json['data'] ) ) ? $json['data'] : array();
	}

	/** Make a protocol-relative image URL absolute https. */
	private static function https( $url ) {
		$url = (string) $url;
		if ( '' === $url ) {
			return '';
		}
		return esc_url_raw( preg_replace( '#^(https?:)?//#i', 'https://', $url ) );
	}

	private function fetch_profile() {
		$uid   = $this->uid;
		$info  = self::api( "https://api.bilibili.com/x/space/acc/info?mid=$uid" );
		if ( ! $info ) {
			return array();
		}
		$stat  = self::api( "https://api.bilibili.com/x/space/upstat?mid=$uid" );
		$rel   = self::api( "https://api.bilibili.com/x/relation/stat?vmid=$uid" );
		$card  = self::api( "https://api.bilibili.com/x/web-interface/card?mid=$uid&photo=true" );

		return array(
			'usrname'      => sanitize_text_field( $info['name'] ?? '' ),
			'sign'         => sanitize_text_field( $info['sign'] ?? '' ),
			'isvip'        => ! empty( $info['vip']['status'] ),
			'level'        => min( 6, absint( $info['level'] ?? 0 ) ),
			'sex'          => sanitize_text_field( $info['sex'] ?? '' ),
			'advanter'     => self::https( $info['face'] ?? '' ),
			'birthday'     => sanitize_text_field( $info['birthday'] ?? '' ),
			'play'         => absint( $stat['archive']['view'] ?? 0 ),
			'attation'     => absint( $rel['following'] ?? 0 ),
			'fans'         => absint( $rel['follower'] ?? 0 ),
			'spacepicture' => self::https( $card['space']['l_img'] ?? '' ),
			'archivecount' => absint( $card['archive_count'] ?? 0 ),
		);
	}

	/**
	 * Fetch a page of the user's dynamics (posts), cached for 10 minutes.
	 *
	 * @param string $offset Dynamic ID to start after ('' for the newest).
	 * @return array Cards, as returned by the API.
	 */
	public function getlive( $offset ) {
		$offset = preg_replace( '/[^0-9]/', '', (string) $offset );
		if ( ! $this->uid ) {
			return array();
		}
		$key  = 'kratos_bili_dyn_' . $this->uid . '_' . ( $offset ? $offset : '0' );
		$data = get_transient( $key );
		if ( ! is_array( $data ) ) {
			$data = self::api( "https://api.vc.bilibili.com/dynamic_svr/v1/dynamic_svr/space_history?visitor_uid={$this->uid}&host_uid={$this->uid}&offset_dynamic_id=" . ( $offset ? $offset : '0' ) );
			set_transient( $key, $data, 10 * MINUTE_IN_SECONDS );
		}
		$cards = isset( $data['cards'] ) && is_array( $data['cards'] ) ? $data['cards'] : array();

		$this->hangpicture = self::https( $cards[0]['desc']['user_profile']['pendant']['image'] ?? '' );
		// The API pages in tens; the 10th card's ID is the offset for the next page.
		$next              = $cards[9]['desc']['dynamic_id_str'] ?? ( $cards[9]['desc']['dynamic_id'] ?? '' );
		$this->next_url    = preg_replace( '/[^0-9]/', '', (string) $next );
		return $cards;
	}
}

/**
 * Shared, per-request BilibiliLive instance for the configured user.
 *
 * @return BilibiliLive
 */
function kratos_bilibili_profile() {
	static $profile = null;
	if ( null === $profile ) {
		$profile = new BilibiliLive( kratos_option( 'bilibili_uid' ) );
	}
	return $profile;
}

/**
 * Public Bilibili profile of a commenter (avatar, pendant, level), cached
 * for a day. Used by the Bilibili UID field in the comment form.
 *
 * @param int $uid Bilibili user ID.
 * @return array{face:string,pendant:string,level:int}
 */
function kratos_bilibili_commenter( $uid ) {
	$uid     = absint( $uid );
	$empty   = array( 'face' => '', 'pendant' => '', 'level' => 0 );
	if ( ! $uid ) {
		return $empty;
	}
	$key     = 'kratos_bili_commenter_' . $uid;
	$profile = get_transient( $key );
	if ( is_array( $profile ) ) {
		return wp_parse_args( $profile, $empty );
	}
	$profile  = $empty;
	$response = wp_safe_remote_get(
		add_query_arg( array( 'mid' => $uid ), 'https://api.bilibili.com/x/web-interface/card' ),
		array(
			'timeout'    => 4,
			'user-agent' => 'Mozilla/5.0 (compatible; Kratos WordPress theme)',
			'headers'    => array( 'Referer' => 'https://www.bilibili.com/' ),
		)
	);
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$json = json_decode( wp_remote_retrieve_body( $response ), true );
		$card = isset( $json['data']['card'] ) && is_array( $json['data']['card'] ) ? $json['data']['card'] : array();
		$https = function ( $url ) {
			$url  = esc_url_raw( preg_replace( '#^(https?:)?//#i', 'https://', (string) $url ) );
			$host = (string) wp_parse_url( $url, PHP_URL_HOST );
			// Only Bilibili-hosted images.
			return preg_match( '/(^|\.)(hdslb\.com|bilibili\.com)$/i', $host ) ? $url : '';
		};
		$profile = array(
			'face'    => $https( $card['face'] ?? '' ),
			'pendant' => $https( $card['pendant']['image'] ?? '' ),
			'level'   => min( 6, absint( $card['level_info']['current_level'] ?? 0 ) ),
		);
	}
	set_transient( $key, $profile, $profile['face'] ? DAY_IN_SECONDS : HOUR_IN_SECONDS );
	return $profile;
}
