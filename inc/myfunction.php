<?php
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
//Integrate QPlayer  into the theme
if(!is_plugin_active('QPlayer/QPlayer.php')) if(kratos_option('openmusicplug')) include ("QPlayer/QPlayer.php");
if(!is_plugin_active('tinymce-advanced/tinymce-advanced.php')) if(kratos_option('open_tinymce')) include ("tinymce-advanced/tinymce-advanced.php");
/*Integrated code beautification plugin*/
if(!is_plugin_active('enlighter/Enlighter.php')) if(kratos_option('open_enlighter')) include ("enlighter/Enlighter.php");

//Word count
function count_words ($text = '') {
    global $post;
    if ( '' == $text && $post ) {
        $text = $post->post_content;
    }
    $word_count = count(preg_split('/\s+/u', strip_tags($text), -1, PREG_SPLIT_NO_EMPTY));
    return $word_count . ' words';
}
//Filter specific category posts on homepage
function excludeCat($query) {
  // Only the front-end main blog query. Previously this also hit admin screens,
  // widgets and every secondary query that happened to run on the home page.
  if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) return;
  $filter = trim((string) kratos_option('filter')); // e.g. "-3,-5" to hide categories 3 and 5
  if ( '' !== $filter && preg_match('/^-?\d+(,\s*-?\d+)*$/', $filter) ) {
    $query->set('cat', $filter);
  }
}
add_filter('pre_get_posts', 'excludeCat');


/**
 * Floating table of contents for posts with h2/h3 headings.
 *
 * Headings get anchor IDs (existing IDs are kept) and the TOC uses plain
 * links, so it works without JavaScript. Dragging/closing the box is
 * handled in static/js/kratos-extras.js.
 */
function article_index($content) {
    if ( ! is_single() || ! in_the_loop() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) ) {
        return $content;
    }
    $items = array();
    $h2    = 0;
    $h3    = 0;
    $content = preg_replace_callback(
        '/<h([23])((?:\s[^>]*)?)>(.*?)<\/h\1>/is',
        function ( $m ) use ( &$items, &$h2, &$h3 ) {
            $level = (int) $m[1];
            $attrs = $m[2];
            $title = trim( wp_strip_all_tags( $m[3] ) );
            if ( '' === $title ) {
                return $m[0];
            }
            if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attrs, $id ) ) {
                $anchor = $id[2];
            } else {
                $anchor = 'title-' . count( $items );
                $attrs .= ' id="' . $anchor . '"';
            }
            if ( 2 === $level ) {
                ++$h2;
                $h3     = 0;
                $number = $h2;
            } else {
                ++$h3;
                $number = max( 1, $h2 ) . '.' . $h3;
            }
            $items[] = sprintf(
                '<li class="%s"><a href="#%s" title="%s">%s: %s</a></li>',
                3 === $level ? 'index-ul-li' : '',
                esc_attr( $anchor ),
                esc_attr( $title ),
                esc_html( $number ),
                esc_html( $title )
            );
            return '<h' . $level . $attrs . '>' . $m[3] . '</h' . $level . '>';
        },
        $content
    );
    if ( ! $items ) {
        return $content;
    }
    $wow = ( ! kratos_is_bibo() && kratos_option( 'animal_load' ) ) ? ' class="wow shake"' : '';
    $toc = '<nav id="article-index"' . $wow . ' aria-label="' . esc_attr__( 'Table of contents', 'kratos' ) . '">'
        . '<div id="article-index-move">' . esc_html__( 'Article TOC', 'kratos' ) . ' <a id="category-close" href="#" role="button" aria-label="' . esc_attr__( 'Close', 'kratos' ) . '">[x]</a></div>'
        . '<ol id="index-ul">' . implode( "\n", $items ) . '</ol></nav>';
    return $toc . $content;
}
if(kratos_option('opencontent')) add_filter( 'the_content', 'article_index');

//Display random avatars
function local_random_avatar( $avatar, $id_or_email, $size, $default, $alt) {
    if (is_numeric($id_or_email) || (is_string($id_or_email) && strpos($id_or_email, '@'))) {
        return $avatar;
    }
    if (is_object($id_or_email) && (isset($id_or_email->user_id) && $id_or_email->user_id != 0)) {
        return $avatar;
    }
    if (is_object($id_or_email) && isset($id_or_email->comment_ID)) {
        $comment_ID = $id_or_email->comment_ID;
        $photo = esc_url(get_comment_meta($comment_ID, 'photo', true));
        $hang = esc_url(get_comment_meta($comment_ID, 'hang', true));
        $uid = absint(get_comment_meta($comment_ID, 'uid', true));
        $level = min(6, absint(get_comment_meta($comment_ID, 'level', true)));
        if ($uid) {
            return '<div class="entry-header pull-left"><a bilibili="" href="https://space.bilibili.com/'.$uid.'/dynamic" target="_blank" rel="nofollow noopener" class="user-head c-pointer" style="background-image: url(\''.$photo.'\'); border-radius: 50%;" data-userinfo-popup-inited="true"><div class="user-decorator" style="background-image: url(\''.$hang.'\');"></div></a><a href="https://www.bilibili.com/blackboard/help.html" target="_blank" rel="nofollow noopener" lvl="'.$level.'" class="h-level m-level"></a></div>';
        }
    }

    if (is_object($id_or_email) && !isset($id_or_email->comment_ID)) {
        return $avatar;
    }

    /*Below is the display of local random and custom avatars for anonymous comments*/
    if (kratos_option('random_avatar')) {
        $images = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', kratos_option('random_avatar')))));
        $random = mt_rand(0, count($images) - 1);
        $avatar_url = $images[$random];
    } else {
        $imgs = getfilecouts(dirname(dirname(__FILE__)).'/static/images/avatar/*');
        if (empty($imgs)) return $avatar;
        $random = mt_rand(0, count($imgs) - 1);
        $avatar_url = get_bloginfo('template_url') . "/static/images/avatar/" . substr($imgs[$random], strripos($imgs[$random], '/') + 1);
    }
    return "<img alt='".esc_attr($alt)."' src='".esc_url($avatar_url)."' class='avatar avatar-".esc_attr($size)." photo' height='".esc_attr($size)."' width='".esc_attr($size)."'/><div style='position: absolute;'><a href='//www.bilibili.com/blackboard/help.html#Member level related' target='_blank' lvl='0' class='n-level m-level'></a></div>";
}
add_filter( 'get_avatar' , 'local_random_avatar' , 1 , 5 );

//Remove carriage returns and line breaks
function trimall($str){
    $qian=array(" ","　","\t","\n","\r");
    return str_replace($qian, '', $str);
}

//Custom excerpt display function
function showSummary($content)
{
    //First clear HTML comments and carriage returns/line breaks
    $content=trim(wp_strip_all_tags((string)$content));
    if($content==='') return '';
    //Check if the beginning is an information box
   if($content[0]=='[' && strpos($content,']')!==false && strpos($content,'[',1)!==false)
   {
       /*If so, return the content of the info box*/
       $content=substr($content,strpos($content,']')+1);
       $content=substr($content,0,strpos($content,'['));
       return esc_html($content);
   }
   else //If not an info box, then just truncate the characters
   {
       return esc_html(wp_trim_words($content,(int)kratos_option('w_num',110)));
   }
}

//Send email when publishing an article
function send_email($new,$old,$post)
{

    if($new=="publish" && ($old=="auto-draft" || $old=="draft") && $post->post_title!="")
    {
        $to=array_filter(array_map('trim',explode(",",(string)get_option('email_list'))),'is_email');
        if(empty($to)) return;
        $subject = 'A blogger you follow has published a new article! φ(>ω<*)--'.wp_strip_all_tags($post->post_title);
        $permalink = get_permalink($post->ID);
        $message='
                    <style>.qmbox img.wp-smiley{width:auto!important;height:auto!important;max-height:8em!important;margin-top:-4px;display:inline}
</style>
            <div style="background:#ececec;width:100%;padding:50px 0;text-align:center">
                <div style="background:#fff;width:750px;text-align:left;position:relative;margin:0 auto;font-size:14px;line-height:1.5">
                    <div style="zoom:1;padding:25px 40px;background:#518bcb; border-bottom:1px solid #467ec3;">
                        <h1 style="color:#fff;font-size:25px;line-height:30px;margin:0"><a href="'.home_url().'" style="text-decoration:none;color:#FFF">'.get_bloginfo('name').'</a></h1>
                        <img style="position: relative;left: 423px;top:25px;" src="">
                        <h3 style="position: relative;color:#FFF;left: 263px;bottom: -25px;">(〃\'▽\'〃)A blogger you follow has an article update! ( • ̀ω•́ )✧--</h3>
                    </div>
                    <div style="padding:35px 40px 30px">
                        <h2 style="font-size:18px;margin:5px 0">Article Title: '.esc_html($post->post_title).'</h2>
                        <hr>
						<h3 style="font-size:18px;margin:5px 0">Excerpt: </h3>
                        <p style="color:#313131;line-height:20px;font-size:15px;margin:20px 0">'.showSummary($post->post_content).'</p>
						<h4><a href="'.esc_url($permalink).'">Click to view original</a></h4>
                        <br  />
                        <div style="font-size:13px;color:#a0a0a0;padding-top:10px">This email is automatically sent by the system. If you did not perform this action, please ignore this email.</div>
                        <div class="qmSysSign" style="padding-top:20px;font-size:12px;color:#a0a0a0">
                            <p style="color:#a0a0a0;line-height:18px;font-size:12px;margin:5px 0">'.get_bloginfo('name').'</p>
                            <p style="color:#a0a0a0;line-height:18px;font-size:12px;margin:5px 0"><span style="border-bottom:1px dashed #ccc" t="5" times="">'.date("Y-m-d",time()).'</span></p>
                        </div>
                    </div>
                </div>
            </div>
        ';
        $headers = array('Content-Type: text/html; charset=UTF-8');
        // Send individually so subscribers don't see each other's addresses.
        foreach($to as $address) wp_mail($address,$subject,$message,$headers);
    }
}
//Open email subscription service to registered users
function open_email($user) {
    $list=array_map('trim',explode(',',(string)get_option('email_list')));
    //Check if user is already subscribed
    if(!in_array($user->user_email,$list,true))
    {
        ?>
        <h3>Enable Email Subscription</h3>
        <label><input type="checkbox" name="openemail" value="1" />You will be notified when the webmaster publishes a new article!</label>
        <?php
    }
    else
    {
        ?>
        <h3>Enable Email Subscription</h3>
        <label><input type="checkbox" name="openemail" value="1" checked="checked" />You will be notified when the webmaster publishes a new article!</label>
        <?php
    }
}

//Add users to my list
function emaillist_add($email)
{
    $email = sanitize_email($email);
    if(!is_email($email)) return 0;
    $list = array_filter(array_map('trim',explode(',',(string)get_option('email_list'))));
    if(in_array($email,$list,true)) return 0;
    $list[] = $email;
    update_option('email_list',implode(',',$list));
    return 1;
}
//Remove users from my list
function emaillist_remove($email)
{
    $email = sanitize_email($email);
    $list = array_filter(array_map('trim',explode(',',(string)get_option('email_list'))));
    $index = array_search($email,$list,true);
    if(false===$index) return 0;
    unset($list[$index]);
    update_option('email_list',implode(',',$list));
    return 1;
}

//Operations after update
function update_email_setting($id)
{
    //Determine if there is data submission
    // Runs inside WordPress' own profile update, which has already verified its nonce.
    if(!empty($_POST) && current_user_can('edit_user',$id)) {
        //Get user email
        $user=get_userdata($id);
        if(!$user) return;
        if(!empty($_POST['openemail']))
           emaillist_add($user->user_email);
        else
            emaillist_remove($user->user_email);
    }
}
if(kratos_option('openpassage'))
{
    add_action('show_user_profile', 'open_email');
    add_action('personal_options_update', 'update_email_setting');
    add_action('transition_post_status','send_email',1,3);
}


//Get files in a folder and return as an array of filenames
function getfilecouts($url)
{
    $sl=array();//Create a variable, let it default to 0;
    $arr = (array) glob($url);//Store all files under that path in an array;
    foreach ($arr as $v)//Loop through it, Put the array$arrassigned to$v;
    {
       if(is_file($v))//First use an if to check if the file in the folder is a file; it might be a folder;
        {
            array_push($sl,$v);

       }
    }
    return $sl;//After this method is completed, return a value$sl,this value is the number of all files under this path;
}


//Get hot articles
function most_hot_posts($days=30,$nums=5){
    $posts = kratos_popular_posts($days,$nums);
    if(empty($posts)){
        echo '<li>No data for now</li>';
        return;
    }
    foreach($posts as $hot){
        echo '<h4 class="title nowrap"><a class="list-group-item visible-lg" title="'.esc_attr(get_the_title($hot)).'" href="'.esc_url(get_permalink($hot)).'" rel="bookmark">'.esc_html(get_the_title($hot)).'</a></h4>';
    }
}
/*Bilibili UID comment function*/
//Store data
add_action('wp_insert_comment','wp_insert_weibo',10,2);
function wp_insert_weibo($comment_ID,$commmentdata) {
    $uid = absint(kratos_request_text('uid','post'));
    if(!$uid) return;
    $bilibiliphoto = esc_url_raw(kratos_request_text('photo','post'));
    $avatarshang = esc_url_raw(kratos_request_text('hang','post'));
    $level = min(6,absint(kratos_request_text('level','post')));
    // Only Bilibili-hosted images may be used for the comment avatar and pendant.
    foreach(array('bilibiliphoto','avatarshang') as $var){
        $host = wp_parse_url($$var,PHP_URL_HOST);
        if($$var && (!$host || !preg_match('/(^|\.)(hdslb\.com|bilibili\.com)$/i',$host))) $$var = '';
    }
    update_comment_meta($comment_ID,'uid',$uid);
//    update_comment_meta($comment_ID,'nickname',$nickname);
    update_comment_meta($comment_ID,'photo',$bilibiliphoto);
    update_comment_meta($comment_ID,'hang',$avatarshang);
    update_comment_meta($comment_ID,'level',$level);
}
//Show UID in background
add_filter( 'manage_edit-comments_columns', 'my_comments_columns' );
add_action( 'manage_comments_custom_column', 'output_my_comments_columns', 10, 2 );
function my_comments_columns( $columns ){
    $columns[ 'uid' ] = __( 'uid' );        //UID represents the column name
//    $columns[ 'nickname' ] = __( 'Nickname' );
    $columns[ 'photo' ] = __( 'Photo Address' );
    $columns[ 'hang' ] = __( 'Avatar Pendant' );
    $columns[ 'level' ] = __( 'Level' );
    return $columns;
}
function output_my_comments_columns( $column_name, $comment_id ){
    switch( $column_name ) {
        case "uid" :
            echo esc_html( get_comment_meta( $comment_id, 'uid', true ) );
            break;
//        case "nickname" :
//            echo esc_html( get_comment_meta( $comment_id, 'nickname', true ) );
//            break;
        case "photo" :
            echo esc_html( get_comment_meta( $comment_id, 'photo', true ) );
            break;
        case "hang" :
            echo esc_html( get_comment_meta( $comment_id, 'hang', true ) );
            break;
        case "level" :
            echo esc_html( get_comment_meta( $comment_id, 'level', true ) );
            break;
    }
}

//Colored Tag Cloud
function colorCloud($text) {
    $text = preg_replace_callback('|<a (.+?)>|i', 'colorCloudCallback', $text);
    $text=preg_replace('/<a /','<a ',$text);
    return $text;
}
function colorCloudCallback($matches) {
    $text = $matches[1];
//Define the range of our background colors here...
//$color = dechex(rand(0,16777215));randomly pick one from all colors
    $a = array('8D7EEA','F99FB2','AEE05B','E8D368','F75D78','55DCAB','F75DB1','ABABAF','7EA8EA');
    $co = array_rand($a,2);
    $color = $a[$co[0]];
//Random color code ends, now assign colors to each tag to generate background colors
    $pattern = '/style=(\'|\")(.*)(\'|\")/i';
    $text = preg_replace($pattern, "style=\"background:#{$color};\"", $text);
    return "<a $text>";
}
//Hook PHP code onto the wp_tag_cloud hook
add_filter('wp_tag_cloud', 'colorCloud', 1);



//Enable page comment function
function open_comments_for_pages( $status, $post_type, $comment_type ) {
    if ( 'page' === $post_type ) {
        $status = 'open';
    }
    return $status;
}
add_filter('get_default_comment_status', 'open_comments_for_pages', 10, 3 );




?>