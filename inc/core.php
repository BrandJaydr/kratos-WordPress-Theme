<?php
//Init theme
add_action('load-themes.php','Init_theme');
function Init_theme(){
  global $pagenow;
  if('themes.php'==$pagenow&&isset($_GET['activated'])){
    wp_redirect(admin_url('themes.php?page=kratos'));
    exit;
  }
}
//The admin control module
if(!function_exists('optionsframework_init')){
    define('OPTIONS_FRAMEWORK_DIRECTORY',get_template_directory_uri().'/inc/theme-options/');
    require_once (get_template_directory().'/inc/theme-options/options-framework.php');
    $optionsfile = locate_template('options.php');
    load_template($optionsfile);
}
function kratos_options_menu_filter($menu){
  $menu['mode'] = 'menu';
  $menu['page_title'] ='Theme Settings';
  $menu['menu_title'] ='Theme Settings';
  $menu['menu_slug'] = 'kratos';
  return $menu;
}
add_filter('optionsframework_menu','kratos_options_menu_filter');
//The menu navigation registration
function kratos_register_nav_menu(){
    register_nav_menus(array('header_menu'=>'Top Menu'));
    add_theme_support('title-tag');
}
add_action('after_setup_theme','kratos_register_nav_menu');
//Highlighting the active menu
function kratos_active_menu_class($classes){
    if(in_array('current-menu-item',$classes) OR in_array('current-menu-ancestor',$classes)) $classes[] = 'active';
    return $classes;
}
add_filter('nav_menu_css_class','kratos_active_menu_class');
//Disable automatic formatting
remove_filter('the_content','wpautop');
remove_filter('the_content','wptexturize');
//Support chinese tags
add_action('parse_request','kratos_chinese_tag_names_parse_request');
add_filter('get_pagenum_link','kratos_chinese_tag_names_get_pagenum_link');
function kratos_chinese_convencoding($str,$to='UTF-8',$from='GBK'){
    // Only legacy GBK-encoded requests (old IIS setups) need converting. Converting
    // strings that are already UTF-8 garbled every non-ASCII slug and search term.
    if(!is_string($str)||$str===''||(function_exists('mb_check_encoding')&&mb_check_encoding($str,'UTF-8'))) return $str;
    if(function_exists('mb_convert_encoding')){
        $str = mb_convert_encoding($str,$to,$from);
    }else if(function_exists('iconv')){
        $str = iconv($from,$to."//IGNORE",$str);
    }
    return $str;
}
function kratos_chinese_tag_names_parse_request($obj){
    if($obj->did_permalink==false) return;
    if(isset($obj->request)) $obj->request = kratos_chinese_convencoding($obj->request,get_option('blog_charset'));
    if(isset($obj->query_vars)) foreach ($obj->query_vars as $key => &$value){
        if($key=='s') continue;
        $value = kratos_chinese_convencoding($value,get_option('blog_charset'));
    }
}
function kratos_chinese_tag_names_get_pagenum_link($result){
    $result = kratos_chinese_convencoding($result,get_option('blog_charset'));
    return $result;
}
//Disable google fonts
function kratos_disable_open_sans($translations,$text,$context,$domain){
    if('Open Sans font: on or off'==$context&&'on'==$text) $translations = 'off';
    return $translations;
}
add_filter('gettext_with_context','kratos_disable_open_sans',888,4);
//Support webp upload
add_filter('upload_mimes','kratos_upload_webp');
function kratos_upload_webp ($existing_mimes=array()){
  $existing_mimes['webp']='image/webp';
  return $existing_mimes;
}
//The length and suffix
function kratos_excerpt_length($length){return 170;}
add_filter('excerpt_length','kratos_excerpt_length');
function kratos_excerpt_more($more){return '……';}
add_filter('excerpt_more','kratos_excerpt_more');
//Layout style switching (classic Kratos <-> Bibo). Runs before any output so the
//redirects and cookies actually work (header.php used to send them mid-render).
function kratos_style_switch(){
    $pagelink = kratos_option('bibo_pagelink');
    $style = kratos_request_text('style','get');
    if(!$pagelink){
        if(isset($_COOKIE['goto_bibo'])) setcookie('goto_bibo','0',time()-3600,COOKIEPATH?COOKIEPATH:'/',COOKIE_DOMAIN);
        return;
    }
    $path = COOKIEPATH?COOKIEPATH:'/';
    if('krato'===$style||'kratos'===$style){
        setcookie('goto_bibo','0',time()-3600,$path,COOKIE_DOMAIN);
        wp_safe_redirect(home_url('/'));
        exit;
    }
    if('bibo'===$style){
        setcookie('goto_bibo','1',time()+YEAR_IN_SECONDS,$path,COOKIE_DOMAIN);
        wp_redirect(esc_url_raw($pagelink));
        exit;
    }
    $on_pagelink = is_singular()&&untrailingslashit(get_permalink())===untrailingslashit($pagelink);
    if(!$on_pagelink&&(is_home()||is_front_page())&&(kratos_option('bibo_gotobibo')||kratos_is_bibo())){
        wp_redirect(esc_url_raw($pagelink));
        exit;
    }
}
add_action('template_redirect','kratos_style_switch');
//Load scripts
function kratos_theme_scripts(){
    $url2 = get_bloginfo('template_directory');
    if(kratos_option('fa_url')) $fadir = kratos_option('fa_url'); else $fadir = $url2.'/static/css/font-awesome.min.css';
    $jqdir = kratos_option('jq_url');

    if(!is_admin()){
        wp_enqueue_style('fontawe',$fadir,array(),'4.7.0');
        wp_enqueue_style('kratos',$url2.'/static/css/kratos.min.css',array(),KRATOS_VERSION);
        if($jqdir){
            wp_enqueue_script('theme-jq',esc_url_raw($jqdir),array(),null);
        }else{
            // Alias of WordPress' bundled jQuery so plugins and the theme share one copy.
            wp_register_script('theme-jq',false,array('jquery'),KRATOS_VERSION);
            wp_enqueue_script('theme-jq');
            // Theme scripts still use the global $ (jQuery's noConflict mode removes it).
            wp_add_inline_script('jquery-core','window.$=window.jQuery;');
        }
        wp_enqueue_script('theme',$url2.'/static/js/theme.min.js',array('theme-jq'),KRATOS_VERSION);
        wp_enqueue_script('kratos',$url2.'/static/js/kratos.js',array('theme-jq','theme'),KRATOS_VERSION);
        if(kratos_option('page_pjax')) wp_enqueue_script('pjax',$url2.'/static/js/pjax.js',array(),KRATOS_VERSION);
    }

    $site_sa_h = 0;
    if(kratos_option('site_sa')&&!wp_is_mobile()){if(kratos_option('head_mode')=='pic') $site_sa_h = 61; else $site_sa_h = 103;}
    $d2kratos = array(
         'thome'=> get_stylesheet_directory_uri(),
         'ctime'=> kratos_option('createtime'),
        'alipay'=> kratos_option('alipayqr_url'),
        'wechat'=> kratos_option('wechatpayqr_url'),
          'copy'=> kratos_option('copy_notice'),
      'ajax_url'=> admin_url('admin-ajax.php'),
         'order'=> get_option('comment_order'),
           'owo'=> $url2,
       'site_sh'=> $site_sa_h,
         'love'=> wp_create_nonce('kratos-love-nonce')
    );
    wp_localize_script('kratos','xb',$d2kratos);
}
add_action('wp_enqueue_scripts','kratos_theme_scripts');
//Remove clutter from <head>. Canonical URLs, feed links, REST discovery and oEmbed
//discovery are deliberately kept: SEO, feed readers and plugins depend on them.
remove_action('wp_head','wp_generator');
remove_action('wp_head','rsd_link');
remove_action('wp_head','wlwmanifest_link');
remove_action('wp_head','index_rel_link');
remove_action('wp_head','parent_post_rel_link',10,0);
remove_action('wp_head','start_post_rel_link',10,0);
remove_action('wp_head','adjacent_posts_rel_link_wp_head',10,0);
remove_action('admin_print_scripts','print_emoji_detection_script');
remove_action('admin_print_styles','print_emoji_styles');
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');
remove_action('embed_head','print_emoji_detection_script');
remove_filter('the_content','wptexturize'); 
remove_filter('the_content_feed','wp_staticize_emoji');
remove_filter('comment_text_rss','wp_staticize_emoji');
remove_filter('wp_mail','wp_staticize_emoji_for_email');
add_filter('emoji_svg_url','__return_false');
if(!kratos_option('use_gutenberg')){
    add_filter('use_block_editor_for_post','__return_false');
    remove_action('wp_enqueue_scripts','wp_common_block_scripts_and_styles');
}
//Prohibit character escaping
$qmr_work_tags = array('the_title','the_excerpt','single_post_title','comment_author','comment_text','link_description','bloginfo','term_description','category_description','widget_title','widget_text');
foreach($qmr_work_tags as $qmr_work_tag){remove_filter ($qmr_work_tag,'wptexturize');}
remove_filter('the_content','wptexturize');
//Add the page html
add_action('init','html_page_permalink',-1);
function html_page_permalink(){
    if(kratos_option('page_html')){
        global $wp_rewrite;
        if(!strpos($wp_rewrite->get_page_permastruct(),'.html')) $wp_rewrite->page_structure = $wp_rewrite->page_structure.'.html';
    }
}
//Auto add <p>
remove_filter('the_content','wpautop');
add_filter('the_content','wpautop',12);
//Link manager(Link page pre)
add_filter('pre_option_link_manager_enabled','__return_true');
//Remove the excess CSS selectors
add_filter('nav_menu_css_class','my_css_attributes_filter',100,1);
add_filter('nav_menu_item_id','my_css_attributes_filter',100,1);
add_filter('page_css_class','my_css_attributes_filter',100,1);
function my_css_attributes_filter($var){return is_array($var)?array_intersect($var,array('current-menu-item','current-post-ancestor','current-menu-ancestor','current-menu-parent')):'';}
//Add article type
add_theme_support('post-formats',array('status'));
//Keywords Description set
function kratos_keywords(){
    if(is_home()||is_front_page()){echo esc_attr(kratos_option('site_keywords'));}
    elseif(is_category()){single_cat_title();}
    elseif(is_single()){
        echo esc_attr(trim(get_the_title())).',';
        if(has_tag()){foreach((get_the_tags()) as $tag){echo esc_attr($tag->name).',';}}
        foreach((get_the_category()) as $category){echo esc_attr($category->cat_name).',';}
    }
    elseif(is_search()){echo esc_attr(get_search_query());}
    else{echo esc_attr(trim(get_the_title()));}
}
function kratos_description(){
    if(is_home()||is_front_page()){echo esc_attr(trim(kratos_option('site_description')));}
    elseif(is_category()){$description = strip_tags(category_description());echo esc_attr(trim($description));}
    elseif(is_single()){ 
        if(get_the_excerpt()){echo esc_attr(get_the_excerpt());}
        else{global $post;$description = trim(str_replace(array("\r\n","\r","\n","　"," ")," ",str_replace("\"","'",strip_tags(do_shortcode($post->post_content)))));echo esc_attr(mb_substr($description,0,220,'utf-8'));}
    }
    elseif(is_search()){echo '“';the_search_query();global $wp_query;echo '”'.sprintf(' found %s results for you',$wp_query->found_posts);}
    elseif(is_tag()){$description = strip_tags(tag_description());echo trim($description);}
    else{$description = strip_tags(term_description());echo trim($description);}
}
//Article outside chain optimization
function imgnofollow($content){
    $regexp = "<a\s[^>]*href=(\"??)([^\" >]*?)\\1[^>]*>";
    if(preg_match_all("/$regexp/siU",$content,$matches,PREG_SET_ORDER)){
        if(!empty($matches)){
            $srcUrl = get_option('siteurl');
            for ($i=0;$i<count($matches);$i++){
                $tag = $matches[$i][0];
                $tag2 = $matches[$i][0];
                $url = $matches[$i][0];
                $noFollow = '';
                $pattern = '/target\s*=\s*"\s*_blank\s*"/';
                preg_match($pattern,$tag2,$match,PREG_OFFSET_CAPTURE);
                if(count($match)<1) $noFollow .= ' target="_blank" ';
                $pattern = '/rel\s*=\s*"\s*[n|d]ofollow\s*"/';
                preg_match($pattern, $tag2, $match, PREG_OFFSET_CAPTURE);
                if(count($match)<1) $noFollow .= ' rel="nofollow" ';
                $pos = strpos($url,$srcUrl);
                if($pos===false){
                    $tag = rtrim ($tag,'>');
                    $tag .= $noFollow.'>';
                    $content = str_replace($tag2,$tag,$content);
                }
            }
        }
    }
    $content = str_replace(']]>',']]>',$content);
    return $content;
}
add_filter('the_content','imgnofollow');
//More...
function my_more_link($more_link,$more_link_text){return str_replace($more_link_text,'(More...)',$more_link);}
add_filter('the_content_more_link','my_more_link',10,2);
function remove_more_jump_link($link){
    $offset = strpos($link,'#more-');
    if($offset) $end = strpos($link,'"',$offset);
    if($end) $link = substr_replace($link,'',$offset,$end-$offset);
    return $link;
}
add_filter('the_content_more_link','remove_more_jump_link');
//More users' info
function get_client_ip(){
    return kratos_client_ip();
}
add_action('wp_login','insert_last_login');
function insert_last_login($login){
    $user = get_user_by('login', $login);
    if(!$user) return;
    update_user_meta($user->ID,'last_login',current_time('mysql'));
    $last_login_ip = get_client_ip();
    update_user_meta($user->ID,'last_login_ip',$last_login_ip);
}
add_filter('manage_users_columns','add_user_additional_column');
function add_user_additional_column($columns){
    $columns['user_nickname'] = 'Nickname';
    $columns['user_url'] ='Website';
    $columns['reg_time'] ='Registration Time';
    $columns['last_login'] ='Last Login';
    $columns['last_login_ip'] ='Login IP';
    unset($columns['name']);
    return $columns;
}
add_action('manage_users_custom_column','show_user_additional_column_content',10,3);
function show_user_additional_column_content($value,$column_name,$user_id){
    $user = get_userdata($user_id);
    if(!$user) return $value;
    if('user_nickname'==$column_name) return esc_html($user->nickname);
    if('user_url'==$column_name) return $user->user_url?'<a href="'.esc_url($user->user_url).'" target="_blank" rel="noopener noreferrer">'.esc_html($user->user_url).'</a>':'';
    if('reg_time'==$column_name) return esc_html(get_date_from_gmt($user->user_registered));
    if('last_login'==$column_name) return esc_html(get_user_meta($user->ID,'last_login',true));
    if('last_login_ip'==$column_name) return esc_html(get_user_meta($user->ID,'last_login_ip',true));
    return $value;
}
add_filter("manage_users_sortable_columns",'cmhello_users_sortable_columns');
function cmhello_users_sortable_columns($sortable_columns){
    $sortable_columns['reg_time'] = 'reg_time';
    return $sortable_columns;
}
add_action('pre_get_users','cmhello_users_search_order');
function cmhello_users_search_order($query){
    // Only for the "Registration Time" column on the Users screen; previously this
    // rewrote the ORDER BY clause of every user query on the site.
    if(!is_admin()||'reg_time'!==$query->get('orderby')) return;
    $query->set('orderby','registered');
}
//Enable comments <img>
function sig_allowed_html_tags_in_comments(){
   // Previously this defined CUSTOM_TAGS too late (PHP warning) and replaced the whole
   // allow-list, which stripped links and formatting from every comment.
   global $allowedtags;
   $allowedtags['img'] = array(
      'alt' => true,
      'class' => true,
      'height'=> true,
      'src' => true,
      'width' => true,
   );
}
add_action('init','sig_allowed_html_tags_in_comments',10);
//Comment ajax
function kratos_comment_err($a){
    header('HTTP/1.0 500 Internal Server Error');
    header('Content-Type: text/plain;charset=UTF-8');
    echo $a;
    exit;
}
function kratos_comment_callback(){
    $comment = wp_handle_comment_submission(wp_unslash($_POST));
    if(is_wp_error($comment)){
        $data = $comment->get_error_data();
        if(!empty($data)){
            kratos_comment_err($comment->get_error_message());
        }else{
            exit;
        }
    }
    $user = wp_get_current_user();

//    echo("<script>console.log('".json_encode($comment)."');</script>");

//    echo("<script>console.log('".json_encode($user)."');</script>");
    do_action('set_comment_cookies',$comment,$user);
    $GLOBALS['comment'] = $comment; ?>
    <li <?php comment_class(); ?>>
        <div id="div-comment-<?php comment_ID(); ?>" class="comment-body">
            <div class="comment-author vcard">
                <?php echo get_avatar($comment,$size='50')?>
                <cite class="fn">
                    <?php echo get_comment_author_link();?>
                </cite>
<!--                <a href="//www.bilibili.com/html/help.html#k" target="_blank" lvl="3" class="h-level m-level"></a>-->
            </div>
            <?php if('0'==$comment->comment_approved): ?>
            <em class="comment-awaiting-moderation">Your comment is awaiting moderation.</em>
            <br />
            <?php endif; ?>
            <div class="comment-meta commentmetadata">
                <?php echo get_comment_date();echo get_comment_date(' H:i'); ?>
            </div>
            <?php comment_text(); ?>
        </div>
    </li>
    <?php die();
}
add_action('wp_ajax_nopriv_ajax_comment','kratos_comment_callback');
add_action('wp_ajax_ajax_comment','kratos_comment_callback');
//Sitemap: WordPress has generated sitemaps natively since 5.5 (/wp-sitemap.xml).
//The old generator wrote sitemap.xml/sitemap.html into the site root on every
//post save, which needed a writable web root and slowed down saving.
function kratos_sitemap_url(){
    return home_url('/wp-sitemap.xml');
}
//Keep old /sitemap.xml links working.
add_action('template_redirect',function(){
    if(!kratos_option('sitemap')||!is_404()) return;
    $path = isset($_SERVER['REQUEST_URI'])?wp_parse_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])),PHP_URL_PATH):'';
    if(in_array(untrailingslashit((string)$path),array('/sitemap.xml','/sitemap.html'),true)){
        wp_safe_redirect(kratos_sitemap_url(),301);
        exit;
    }
});
//New window-comment author link
function comment_author_link_window(){
    global $comment;
    $url = get_comment_author_url();
    $author = get_comment_author();
    if(empty($url)||"http://"==$url||"https://"==$url)
        $return = esc_html($author);
    else
        $return = '<a href="'.esc_url($url).'" target="_blank" rel="nofollow ugc noopener">'.esc_html($author).'</a>';
    return $return;
}
add_filter('get_comment_author_link','comment_author_link_window');

/**
 * Add Page Options Meta Box
 */
function kratos_add_page_options_metabox() {
    add_meta_box(
        'kratos_page_options',
        'Kratos Page Options',
        'kratos_page_options_callback',
        array('post', 'page'),
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'kratos_add_page_options_metabox');

function kratos_page_options_callback($post) {
    wp_nonce_field('kratos_page_options_save', 'kratos_page_options_nonce');
    $layout = get_post_meta($post->ID, '_kratos_page_layout', true);
    $show_header = get_post_meta($post->ID, '_kratos_show_header', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="kratos_page_layout">Page Layout</label></th>
            <td>
                <select name="kratos_page_layout" id="kratos_page_layout">
                    <option value="default" <?php selected($layout, 'default'); ?>>Default (From Theme Options)</option>
                    <option value="left_side" <?php selected($layout, 'left_side'); ?>>Left Sidebar</option>
                    <option value="center" <?php selected($layout, 'center'); ?>>No Sidebar</option>
                    <option value="right_side" <?php selected($layout, 'right_side'); ?>>Right Sidebar</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="kratos_show_header">Show Header Hero</label></th>
            <td>
                <input type="checkbox" name="kratos_show_header" id="kratos_show_header" value="1" <?php checked($show_header, '1'); ?>>
                <span class="description">Check to show the hero header on this page/post.</span>
            </td>
        </tr>
    </table>
    <?php
}

function kratos_save_page_options($post_id) {
    if (!isset($_POST['kratos_page_options_nonce']) || !wp_verify_nonce($_POST['kratos_page_options_nonce'], 'kratos_page_options_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['kratos_page_layout'])) {
        $layout = sanitize_key(wp_unslash($_POST['kratos_page_layout']));
        if (in_array($layout, array('default','left_side','center','right_side'), true)) {
            update_post_meta($post_id, '_kratos_page_layout', $layout);
        }
    }

    $show_header = isset($_POST['kratos_show_header']) ? '1' : '0';
    update_post_meta($post_id, '_kratos_show_header', $show_header);
}
add_action('save_post', 'kratos_save_page_options');
