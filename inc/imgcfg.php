<?php
//Banner
function kratos_banner(){
    if(!$output = get_option('kratos_banners')){
        $output = '';
        $kratos_banner_on = kratos_option("kratos_banner")&&kratos_option("kratos_banner1")?1:0;
        if($kratos_banner_on){
            $banners = $banners_url = array();
            for($i=1; $i<6; $i++){
                $k_banner = kratos_option("kratos_banner{$i}")?kratos_option("kratos_banner{$i}"):"";
                $k_banner_url = kratos_option("kratos_banner_url{$i}")?kratos_option("kratos_banner_url{$i}"):"";
                if($k_banner){
                    $banners[] = $k_banner;
                    $banners_url[] = $k_banner_url;
                }
            }
            $count = count($banners);
            $output .= '<div id="slide" class="carousel slide" data-ride="carousel">';
            $output .= '<ol class="carousel-indicators">';
            for($i=0;$i<$count;$i++){
                $output .= '<li data-target="#slide" data-slide-to="'.$i.'"';
                if($i==0) $output .= 'class="active"';
                $output .= '></li>';
            };
            $output .='</ol>';
            $output .= '<div class="carousel-inner" role="listbox">';
            for($i=0;$i<$count;$i++){
                $output .= '<div class="item';
                if($i==0) $output .= ' active';
                $output .= '">';
                if(!empty($banners_url[$i])){
                    $output .= '<a href="'.esc_url($banners_url[$i]).'"><img src="'.esc_url($banners[$i]).'" alt=""/></a>';
                }else{
                    $output .= '<img src="'.esc_url($banners[$i]).'" alt=""/>';
                }
                $output .= "</div>";
            };
            $output .= '</div>';
            $output .= '<span class="left carousel-control" href="#slide" role="button" data-slide="prev">';
            $output .= '<span class="fa fa-chevron-left glyphicon glyphicon-chevron-left"></span></span>';
            $output .= '<span class="right carousel-control" href="#slide" role="button" data-slide="next">';
            $output .= '<span class="fa fa-chevron-right glyphicon glyphicon-chevron-right"></span></span></div>';
            update_option('kratos_banners',$output);
        }
    }
    echo $output;
}
function clear_banner(){update_option('kratos_banners','');}
add_action('optionsframework_after_validate','clear_banner');
//Post Thumbnails
if(function_exists('add_image_size')) add_image_size('kratos-thumb',750);
function kratos_blog_thumbnail(){
    global $post;
    $img_id = get_post_thumbnail_id();
    $img_url = wp_get_attachment_image_src($img_id,'kratos-thumb');
    if(has_post_thumbnail()&&$img_url) echo '<a href="'.esc_url(get_permalink()).'"><img src="'.esc_url($img_url[0]).'" alt="'.esc_attr(get_the_title()).'"></a>';
}
add_theme_support("post-thumbnails");
//This is the article background image code
function kratos_blog_thumbnail_new(){
    global $post;
    $img_id = get_post_thumbnail_id();
    $img_url = wp_get_attachment_image_src($img_id,'kratos-thumb');
    if(has_post_thumbnail()&&$img_url){
       return esc_url($img_url[0]);
    }else if(kratos_option('random_image')) {
        //Display custom images
        $images=array_values(array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',kratos_option('random_image')))));
        if($images) return esc_url($images[mt_rand(0,count($images)-1)]);
    }
    //Fall back to the images bundled in static/images/thumb
    $imgs=getfilecouts(dirname(dirname(__FILE__)).'/static/images/thumb/*');
    if(empty($imgs)) return esc_url(kratos_option('default_image'));
    return esc_url(get_template_directory_uri()."/static/images/thumb/".basename($imgs[mt_rand(0,count($imgs)-1)]));
}
//Share the thumbnail fetching
function share_post_image(){
    global $post;
    if(has_post_thumbnail($post->ID)){
        $img = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'full');
        $img = $img?$img[0]:'';
    }else{
        $content = $post->post_content;
        preg_match_all('/<img.*?(?: |\\t|\\r|\\n)?src=[\'"]?(.+?)[\'"]?(?:(?: |\\t|\\r|\\n)+.*?)?>/sim',$content,$strResult,PREG_PATTERN_ORDER);
        if(!empty($strResult[1])){
            $img = $strResult[1][0];
        }else{
            $img = '';
        }
    }
    return $img;
}
//Add media from url
add_action('admin_menu','add_submenu');
add_action('post-plupload-upload-ui','post_upload_ui');
add_action('post-html-upload-ui','post_upload_ui');
add_action('wp_ajax_add_external_media_without_import','wp_ajax_add_external_media_without_import');
add_action('admin_post_add_external_media_without_import','admin_post_add_external_media_without_import');
function add_submenu(){
    add_submenu_page(
        'upload.php',
        'Add from URL',
        'Add from URL',
        'upload_files',
        'add-from-url',
        'print_submenu_page'
    );
}
function post_upload_ui(){
    if(!current_user_can('upload_files')) return;
    wp_enqueue_style('emwi',get_template_directory_uri().'/inc/theme-options/css/media.css');
    wp_enqueue_script('emwi',get_template_directory_uri().'/inc/theme-options/js/media.js');
    $media_library_mode = get_user_option('media_library_mode',get_current_user_id()); ?>
    <div id="emwi-in-upload-ui">
      <div class="row1">OR</div>
      <div class="row2">
        <?php if('grid' === $media_library_mode): ?>
          <button id="emwi-show" class="button button-large">Import from URL</button>
          <?php print_media_new_panel( true ); ?>
        <?php else : ?>
          <a class="button button-large" href="<?php echo esc_url(admin_url('/upload.php?page=add-from-url')); ?>">Import from URL</a>
        <?php endif; ?>
      </div>
    </div><?php
}
function print_submenu_page(){ ?>
    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
      <?php wp_nonce_field('add_external_media', 'external_media_nonce'); ?>
      <?php print_media_new_panel(false); ?>
    </form><?php
}
function print_media_new_panel($is_in_upload_ui){
    wp_enqueue_style('emwi',get_template_directory_uri().'/inc/theme-options/css/media.css');
    wp_enqueue_script('emwi',get_template_directory_uri().'/inc/theme-options/js/media.js'); ?>
    <div id="emwi-media-new-panel" <?php if($is_in_upload_ui): ?>style="display:none"<?php endif; ?>>
      <div class="url-row">
        <label>Add Media from URL</label>
        <span id="emwi-url-input-wrapper">
          <input id="emwi-url" name="url" type="url" required placeholder="Image URL" value="<?php echo esc_url(kratos_request_text('url','get')); ?>">
        </span>
      </div>
      <div id="emwi-hidden" <?php if($is_in_upload_ui||empty(kratos_request_text('error','get'))): ?>style="display: none"<?php endif; ?>>
        <div><span id="emwi-error"><?php echo esc_html(kratos_request_text('error','get')); ?></span>Please manually specify image size and format</div>
        <div id="emwi-properties">
          <label>Width</label>
          <input id="emwi-width" name="width" type="number" value="<?php echo esc_html(kratos_request_text('width','get')); ?>">
          <label>Height</label>
          <input id="emwi-height" name="height" type="number" value="<?php echo esc_html(kratos_request_text('height','get')); ?>">
          <label>MIME Type</label>
          <input id="emwi-mime-type" name="mime-type" type="text" value="<?php echo esc_html(kratos_request_text('mime-type','get')); ?>">
        </div>
      </div>
      <div id="emwi-buttons-row">
        <input type="hidden" name="action" value="add_external_media_without_import">
        <span class="spinner"></span>
        <input type="button" id="emwi-clear" class="button" value="Clear">
        <input type="submit" id="emwi-add" class="button button-primary" value="Add">
        <?php if($is_in_upload_ui): ?>
          <input type="button" id="emwi-cancel" class="button" value="Cancel">
        <?php endif; ?>
      </div>
    </div><?php
}
function wp_ajax_add_external_media_without_import(){
    check_ajax_referer('add_external_media', 'external_media_nonce');
    if(!current_user_can('upload_files')) wp_send_json_error(array('error'=>'You are not allowed to add media.'),403);
    $info = add_external_media_without_import();
    if(isset($info['id'])){
        if($attachment = wp_prepare_attachment_for_js($info['id'])){
            wp_send_json_success($attachment);
        }else{
            $info['error'] ='Related JS failed to load';
            wp_send_json_error($info);
        }
    }else{
        wp_send_json_error($info);
    }
}
function admin_post_add_external_media_without_import(){
    check_admin_referer('add_external_media', 'external_media_nonce');
    if(!current_user_can('upload_files')) wp_die('You are not allowed to add media.',403);
    $info = add_external_media_without_import();
    $redirect_url = 'upload.php';
    if(!isset($info['id'])){
        $redirect_url = $redirect_url.'?page=add-from-url&url='.urlencode($info['url']);
        $redirect_url = $redirect_url.'&error='.urlencode($info['error']);
        $redirect_url = $redirect_url.'&width='.urlencode($info['width']);
        $redirect_url = $redirect_url.'&height='.urlencode($info['height']);
        $redirect_url = $redirect_url.'&mime-type='.urlencode( $info['mime-type']);
    }
    wp_redirect(admin_url($redirect_url));
    exit;
}
function sanitize_and_validate_input(){
    $input = array(
        'url' => esc_url_raw(kratos_request_text('url','post'),array('http','https')),
        'width' => kratos_request_text('width','post'),
        'height' => kratos_request_text('height','post'),
        'mime-type' => sanitize_mime_type(kratos_request_text('mime-type','post'))
    );
    if(empty($input['url'])){
        $input['error'] ='Invalid image URL';
        return $input;
    }
    if(!empty($input['mime-type'])&&0!==strpos($input['mime-type'],'image/')){
        $input['error'] ='Only images can be added from a URL';
        return $input;
    }
    $width_str = $input['width'];
    $width_int = intval($width_str);
    if(!empty($width_str)&&$width_int<=0){
        $input['error'] ='Invalid image size';
        return $input;
    }
    $height_str = $input['height'];
    $height_int = intval($height_str);
    if(!empty($height_str)&&$height_int<=0){
        $input['error'] ='Invalid image size';
        return $input;
    }
    $input['width'] = $width_int;
    $input['height'] = $height_int;
    return $input;
}
function add_external_media_without_import(){
    $input = sanitize_and_validate_input();
    if(isset($input['error'])) return $input;
    $url = $input['url'];
    $width = $input['width'];
    $height = $input['height'];
    $mime_type = $input['mime-type'];
    if(empty($width)||empty($height)||empty($mime_type)){
        $image_size = false;
        $response = wp_safe_remote_get($url,array('timeout'=>10,'limit_response_size'=>10*MB_IN_BYTES));
        if(!is_wp_error($response)&&200===wp_remote_retrieve_response_code($response)){
            $image_size = @getimagesizefromstring(wp_remote_retrieve_body($response));
        }
        if(empty($image_size)){
            if(empty($mime_type)){
                $response = wp_safe_remote_head($url);
                if(is_array($response)&&isset($response['headers']['content-type'])){
                    $input['mime-type'] = $response['headers']['content-type'];
                }
            }
            $input['error'] ='Unable to get image size';
            return $input;
        }
        if(empty($width)) $width = $image_size[0];
        if(empty($height)) $height = $image_size[1];
        if(empty($mime_type)) $mime_type = $image_size['mime'];
    }
    if(0!==strpos($mime_type,'image/')){
        $input['error'] ='Only images can be added from a URL';
        return $input;
    }
    $filename = wp_basename($url);
    $attachment = array(
        'guid' => $url,
        'post_mime_type' => $mime_type,
        'post_title' => preg_replace('/\.[^.]+$/','',$filename),
    );
    $attachment_metadata = array('width'=>$width,'height'=>$height,'file'=>$filename);
    $attachment_metadata['sizes'] = array('full'=>$attachment_metadata);
    $attachment_id = wp_insert_attachment($attachment);
    wp_update_attachment_metadata($attachment_id,$attachment_metadata);
    $input['id'] = $attachment_id;
    return $input;
}
//a img
function content_a_img($content){
    $pattern = "/<a href=('|\")([^>]*).(bmp|gif|jpeg|jpg|png)('|\")(.*?)><img/i";
    $replacement = '<a href=$1$2.$3$4 rel="nofollow" target="_blank"><img';
    $content = preg_replace($pattern,$replacement,$content);
    return $content;
}
add_filter('the_content','content_a_img');