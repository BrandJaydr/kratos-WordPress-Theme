<?php
/*
Plugin Name: QPlayer
Plugin URI: https://github.com/Jrohy/QPlayer-WordPress-Plugin
Version: 1.3.4.2
Author: Jrohy
Author URI: https://32mb.space
Description:A simple, beautiful, and cute floating music player that supports Netease Music parsing
*/

define('QPlayer_URL', get_bloginfo('template_directory')."/inc/QPlayer");
define('QPlayer_VER', '1.3.4.2');

require dirname(__FILE__) . '/option.php';


add_action('admin_menu', 'QPlayer_menu');
add_action('wp_footer', 'kratos_qplayer_footer', 5);
add_filter('plugin_action_links', 'QPlayer_plugin_setting', 10, 2);




function QPlayer_menu() {
    add_options_page('QPlayer', 'QPlayer','manage_options', 'QPlayer_page', 'QPlayer_page');
}

//Settingslink
function QPlayer_plugin_setting( $links, $file )
{
    if($file == 'QPlayer/QPlayer.php'){
        $settings_link = '<a href="' . admin_url( 'options-general.php?page=QPlayer_page' ) . '">' . __('Settings') . '</a>';
        array_unshift( $links, $settings_link ); // before other links
    }
    return $links;
}


function kratos_qplayer_footer(){
    // Nothing to play until songs are added in Settings > QPlayer.
    if ( '' === trim( (string) get_option('musicList') ) ) return;
    wp_enqueue_style( 'qplayer', QPlayer_URL.'/css/player.css',array(),QPlayer_VER);
    get_option('random')?$random="true":$random="false";
    echo kratos_option('open_music') ?'<div id="QPlayer" style="z-index:999999;transform: translateX(250px);">': '<div id="QPlayer" style="z-index:999999">';
	echo '<div id="pContent">
           <div id="randomstatus" class="'.$random.'" style="display:none"></div>
			<div id="player">
				<span class="cover"></span>
				<div class="ctrl">
					<div class="musicTag marquee">
						<strong>Title</strong>
						 <span> - </span>
						<span class="artist">Artist</span>
					</div>
					<div class="progressa">
						<div class="timer left">0:00</div>
						<div class="contr">
							<div class="rewind icon"></div>
							<div class="playback icon"></div>
							<div class="fastforward icon"></div>
						</div>
						<div class="right">
							<div class="liebiao icon"></div>
							<span class="downvolume fa fa-volume-down">                             
                            </span>
                            <span  class="upvolume fa fa-volume-up">
                            </span>
						</div>
					</div>
				</div>
			</div>
			<div class="ssBtn">';
			echo kratos_option('open_music')? '<div class="adf on"></div>' : '<div class="adf"></div>';
	echo '</div>
		</div>
		<ol id="playlist"></ol>
		</div>
         ';
         
    $qplayer_color = sanitize_hex_color( (string) get_option('color') );
    if($qplayer_color) {
        echo '<style>
        #pContent .ssBtn {
            background-color:'.$qplayer_color.'!important;
        }
        #playlist li.playing, #playlist li:hover{
            border-left-color:'.$qplayer_color.';
        }
        </style>';
    }
    if (get_option('css') != '') {
        echo '<style>'.wp_strip_all_tags(get_option('css')).'</style>' . "\n";
    }

    echo '
        <script>
          var autoplay = '.(get_option('autoPlay')?1:0).';
          var playlist = ['.get_option('musicList').'];
          var isRotate = '.(get_option('rotate')?1:0).';
        </script> ' . "\n";
    wp_enqueue_script( 'qplayer-marquee', QPlayer_URL.'/js/jquery.marquee.min.js',array('jquery'),QPlayer_VER, true);
    wp_enqueue_script( 'qplayer', QPlayer_URL.'/js/player.js',array('jquery','qplayer-marquee'),QPlayer_VER, true);

    if (get_option('js') != '') {
        echo '<script>'.get_option('js').'</script>' . "\n";
    }
}

?>