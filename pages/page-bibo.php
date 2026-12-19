<?php
/**
 * Template Name: Bilibili Dynamics Template
 *
 * The visitor's Bilibili dynamics (posts) in the Bibo layout. Visiting
 * this page switches the visitor to the Bibo layout (see
 * kratos_style_switch()).
 */

/**
 * Replace Bilibili emoji codes like [doge] with images, escaping the rest.
 *
 * @param string $text  Plain text from the API.
 * @param array  $card  API card (for its emoji list).
 * @return string Safe HTML.
 */
function kratos_bibo_format_text( $text, $card ) {
	$html   = nl2br( esc_html( (string) $text ) );
	$emojis = $card['display']['emoji_info']['emoji_details'] ?? array();
	foreach ( (array) $emojis as $emoji ) {
		if ( empty( $emoji['text'] ) || empty( $emoji['url'] ) ) {
			continue;
		}
		$img  = sprintf( '<img class="kratos-bibo-emoji" src="%s" alt="%s">', esc_url( $emoji['url'] ), esc_attr( $emoji['text'] ) );
		$html = str_replace( esc_html( $emoji['text'] ), $img, $html );
	}
	return $html;
}

/**
 * Turn an API card into a normalised item, or null if unsupported.
 *
 * @param array $card API card.
 * @return array|null
 */
function kratos_bibo_item( $card ) {
	$body = json_decode( $card['card'] ?? '', true );
	if ( ! is_array( $body ) ) {
		return null;
	}
	$desc = $card['desc'] ?? array();
	$id   = preg_replace( '/[^0-9]/', '', (string) ( $desc['dynamic_id_str'] ?? ( $desc['dynamic_id'] ?? '' ) ) );
	$item = array(
		'id'       => $id,
		'link'     => $id ? 'https://t.bilibili.com/' . $id : '',
		'text'     => '',
		'pictures' => array(),
		'aid'      => 0,
		'cid'      => 0,
		'share'    => absint( $desc['repost'] ?? 0 ),
		'like'     => absint( $desc['like'] ?? 0 ),
		'comment'  => absint( $desc['comment'] ?? 0 ),
		'view'     => absint( $desc['view'] ?? 0 ),
		'time'     => absint( $desc['timestamp'] ?? 0 ),
	);
	if ( ! empty( $body['item']['content'] ) ) {          // Text-only dynamic.
		$item['text'] = kratos_bibo_format_text( $body['item']['content'], $card );
	} elseif ( ! empty( $body['item']['description'] ) ) { // Dynamic with pictures.
		$item['text']     = kratos_bibo_format_text( $body['item']['description'], $card );
		$item['pictures'] = wp_list_pluck( (array) ( $body['item']['pictures'] ?? array() ), 'img_src' );
		$item['comment']  = absint( $body['item']['reply'] ?? $item['comment'] );
	} elseif ( ! empty( $body['aid'] ) ) {                 // Video upload.
		$item['text']    = kratos_bibo_format_text( $body['desc'] ?? '', $card );
		$item['aid']     = absint( $body['aid'] );
		$item['cid']     = absint( $body['cid'] ?? 0 );
		$item['link']    = 'https://www.bilibili.com/video/av' . $item['aid'];
		$item['share']   = absint( $body['stat']['share'] ?? 0 );
		$item['like']    = absint( $body['stat']['like'] ?? 0 );
		$item['comment'] = absint( $body['stat']['reply'] ?? 0 );
		$item['view']    = absint( $body['stat']['view'] ?? 0 );
		$item['time']    = absint( $body['pubdate'] ?? $item['time'] );
	} else {
		return null;
	}
	return $item;
}

$bili   = kratos_bilibili_profile();
$offset = preg_replace( '/[^0-9]/', '', kratos_request_text( 'id', 'get' ) );
$cards  = array_slice( $bili->getlive( $offset ), 0, 10 );
$space  = 'https://space.bilibili.com/' . absint( kratos_option( 'bilibili_uid' ) );
$wow    = kratos_option( 'animal_load' ) ? ' wow bounceInUp' : '';
$base   = get_permalink();

get_header();
kratos_layout_open( 'home' );

if ( ! $cards ) :
	?>
	<div class="kratos-hentry clearfix"><p><?php esc_html_e( 'No Bilibili dynamics could be loaded right now. Check the Bilibili UID in Theme Settings, or try again later.', 'kratos' ); ?></p></div>
	<?php
endif;

foreach ( $cards as $card ) :
	$item = kratos_bibo_item( $card );
	if ( ! $item ) {
		continue;
	}
	?>
	<div class="list<?php echo esc_attr( $wow ); ?>">
		<article class="post">
			<div class="entry-header pull-left">
				<a href="<?php echo esc_url( $space . '/dynamic' ); ?>" target="_blank" rel="noopener" class="user-head c-pointer" style="background-image:url(<?php echo esc_url( $bili->advanter ); ?>);border-radius:50%;">
					<?php if ( $bili->hangpicture ) : ?>
						<div class="user-decorator" style="background-image:url(<?php echo esc_url( $bili->hangpicture ); ?>);"></div>
					<?php endif; ?>
				</a>
			</div>
			<div class="entry-content">
				<div class="meta">
					<div class="author">
						<span class="author-name"><?php echo esc_html( $bili->usrname ); ?></span>
						<span class="is-author icon" aria-label="<?php esc_attr_e( 'Site author', 'kratos' ); ?>">M</span>
					</div>
					<time class="author-time" datetime="<?php echo esc_attr( wp_date( DATE_W3C, $item['time'] ) ); ?>"><?php echo esc_html( wp_date( 'Y-m-d H:i:s', $item['time'] ) ); ?></time>
				</div>
				<div class="summary">
					<?php if ( $item['aid'] ) : ?>
						<div class="video-container">
							<iframe src="<?php echo esc_url( add_query_arg( array( 'aid' => $item['aid'], 'cid' => $item['cid'], 'page' => 1, 'autoplay' => 0 ), 'https://player.bilibili.com/player.html' ) ); ?>" width="100%" height="498" loading="lazy" allowfullscreen title="<?php esc_attr_e( 'Bilibili video', 'kratos' ); ?>"></iframe>
						</div>
						<br><?php esc_html_e( 'Video intro:', 'kratos' ); ?>
					<?php endif; ?>
					<?php echo $item['text']; // Escaped in kratos_bibo_format_text(). ?>
					<?php foreach ( $item['pictures'] as $picture ) : ?>
						<br><img class="content-img" src="<?php echo esc_url( $picture ); ?>" alt="" loading="lazy">
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ( $item['link'] ) : ?><a href="<?php echo esc_url( $item['link'] ); ?>" target="_blank" rel="noopener"><?php endif; ?>
				<div class="status-webo">
					<ul class="items state">
						<li class="item fa fa-share-square-o"> <?php echo esc_html( number_format_i18n( $item['share'] ) ); ?></li>
						<li class="item fa fa-comment-o"> <?php echo esc_html( number_format_i18n( $item['comment'] ) ); ?></li>
						<li class="item fa fa-thumbs-o-up"> <?php echo esc_html( number_format_i18n( $item['like'] ) ); ?></li>
						<li class="item fa fa-eye kratos-last"> <?php echo esc_html( number_format_i18n( $item['view'] ) ); ?></li>
					</ul>
				</div>
			<?php if ( $item['link'] ) : ?></a><?php endif; ?>
		</article>
	</div>
	<?php
endforeach;

if ( $offset || $bili->next_url ) :
	?>
	<nav class="kratos-bibo-pager" aria-label="<?php esc_attr_e( 'Dynamics', 'kratos' ); ?>">
		<?php if ( $offset ) : ?>
			<a href="<?php echo esc_url( $base ); ?>"><span class="btn btn-primary"><?php esc_html_e( 'Newest', 'kratos' ); ?></span></a>
		<?php endif; ?>
		<?php if ( $bili->next_url ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'id', $bili->next_url, $base ) ); ?>"><span class="btn btn-primary"><?php esc_html_e( 'Next Page', 'kratos' ); ?></span></a>
		<?php endif; ?>
	</nav>
	<?php
endif;

kratos_layout_close( 'home' );
get_footer();
