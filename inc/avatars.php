<?php
//Replace Gravatar server
function kratos_get_avatar($avatar){
    // An empty mirror setting used to strip the host from every Gravatar URL.
    $mirror = trim((string)kratos_option('gravatar_url'));
    if(''===$mirror||false!==strpos($mirror,'gravatar.com')) return $avatar;
    $mirror = preg_replace('#^https?://#i','',untrailingslashit($mirror));
    $avatar = str_replace(array('www.gravatar.com/avatar','0.gravatar.com/avatar','1.gravatar.com/avatar','2.gravatar.com/avatar','3.gravatar.com/avatar','secure.gravatar.com/avatar'),esc_attr($mirror),$avatar);
    return $avatar;
}
add_filter('get_avatar','kratos_get_avatar');
//Local avatar
class kratos_local_avatars{
    private $user_id_being_edited;
    public function __construct(){
        add_filter('get_avatar',array($this,'get_avatar'),10,5);
        add_action('show_user_profile',array($this,'edit_user_profile'));
        add_action('edit_user_profile',array($this,'edit_user_profile'));
        add_action('personal_options_update',array($this,'edit_user_profile_update'));
        add_action('edit_user_profile_update',array($this,'edit_user_profile_update'));
        add_filter('avatar_defaults',array($this,'avatar_defaults'));
        add_action('user_edit_form_tag', array($this, 'user_edit_form_tag'));
    }
    public function user_edit_form_tag(){
        echo ' enctype="multipart/form-data"';
    }
    public function get_avatar($avatar,$id_or_email,$size=96,$default='',$alt=false){
        if(is_numeric($id_or_email)) $user_id = (int)$id_or_email;
        elseif(is_string($id_or_email)&&($user=get_user_by('email',$id_or_email))) $user_id = $user->ID;
        elseif(is_object($id_or_email)&&!empty($id_or_email->user_id)) $user_id = (int)$id_or_email->user_id;
        elseif($id_or_email instanceof WP_User) $user_id = $id_or_email->ID;
        elseif($id_or_email instanceof WP_Post) $user_id = (int)$id_or_email->post_author;
        if(empty($user_id)) return $avatar;
        $local_avatars = get_user_meta($user_id,'kratos_local_avatar',true);
        if(empty($local_avatars)||empty($local_avatars['full'])) return $avatar;
        $size = (int)$size;
        if(empty($alt)) $alt = get_the_author_meta('display_name',$user_id);
        if(empty($local_avatars[$size])){
            $upload_path = wp_upload_dir();
            $avatar_full_path = str_replace($upload_path['baseurl'],$upload_path['basedir'],$local_avatars['full']);
            $editor = wp_get_image_editor($avatar_full_path);
            if(!is_wp_error($editor)){
                $editor->resize($size,$size,true);
                $resized_file = $editor->save();
                $image_sized = is_wp_error($resized_file)?$avatar_full_path:$resized_file['path'];
            }else{
                $image_sized = $avatar_full_path;
            }
            $local_avatars[$size] = str_replace($upload_path['basedir'],$upload_path['baseurl'],$image_sized);
            update_user_meta($user_id,'kratos_local_avatar',$local_avatars);
        }elseif(substr($local_avatars[$size],0,4)!='http') $local_avatars[$size] = home_url($local_avatars[$size]);
        $author_class = is_author($user_id)?' current-author':'';
        $src = esc_url($local_avatars[$size]);
        if(1===$user_id)
            $avatar = "<img alt='".esc_attr($alt)."' src='".$src."' class='avatar avatar-{$size}{$author_class} photo' height='{$size}' width='{$size}'/>";
        else
            $avatar = "<img alt='".esc_attr($alt)."' src='".$src."' class='avatar avatar-{$size}{$author_class} photo' height='{$size}' width='{$size}'/><div class='level' style='position: absolute;'><a href='//www.bilibili.com/blackboard/help.html#Member level related' target='_blank' lvl='6' class='n-level m-level'></a></div>";
        return apply_filters('kratos_local_avatar',$avatar);
    }
    public function edit_user_profile($profileuser){ ?>
    <table class="form-table">
        <tr>
            <th><label for="kratos-local-avatar">Upload Avatar</label></th>
            <td style="width: 50px;" valign="top">
                <?php echo get_avatar($profileuser->ID); ?>
            </td>
            <td><?php
                if(kratos_option('lo_ava')||current_user_can('upload_files')){ ?>
                    <input type="file" name="kratos-local-avatar" id="kratos-local-avatar" /><br /><?php
                    if(empty($profileuser->kratos_local_avatar)) echo '<span class="description">No local avatar set, please click "Browse" to upload a local avatar</span>';
                    else echo '
                            <input type="checkbox" name="kratos-local-avatar-erase" value="1" /> Remove local avatar<br />
                            <span class="description">If you need to modify the local avatar, Please re-upload a new avatar. If you need to remove the local avatar, Please select the above“Remove local avatar”checkbox and update your profile. <br/>Remove local avatar, will be restored to using Gravatar Avatar.</span>';
                }else{
                    if(empty($profileuser->kratos_local_avatar)) echo '<span class="description">No local avatar set, please set one at Gravatar.com.</span>';
                    else echo '<span class="description">You do not have permission to upload local avatars. Contact the administrator to change it.</span>';
                } ?>
            </td>
        </tr>
    </table>
    <script type="text/javascript">
        (function() {
            var form = document.getElementById('your-profile');
            if (form) {
                form.setAttribute('enctype', 'multipart/form-data');
                form.setAttribute('encoding', 'multipart/form-data');
            }
        })();
    </script><?php
    }
    public function edit_user_profile_update($user_id){
        if(!empty($_FILES['kratos-local-avatar']['name'])){
            $mimes = array(
                'jpg|jpeg|jpe' => 'image/jpeg',
                'gif' => 'image/gif',
                'png' => 'image/png',
                'webp' => 'image/webp',
            );
            if(!function_exists('wp_handle_upload')) require_once(ABSPATH.'wp-admin/includes/file.php');
            if(!current_user_can('upload_files')&&!kratos_option('lo_ava')) return;
            $this->avatar_delete($user_id);
            if(preg_match('/\.(php\d?|phtml|phar)(\.|$)/i',$_FILES['kratos-local-avatar']['name'])) wp_die('.php cannot appear in the filename!');
            $this->user_id_being_edited = $user_id;
            $avatar = wp_handle_upload($_FILES['kratos-local-avatar'],array('mimes'=>$mimes,'test_form'=>false,'unique_filename_callback'=>array($this,'unique_filename_callback')));
            if(empty($avatar['file'])){
                switch($avatar['error']){
                    case 'Sorry, this file type is not permitted for security reasons.':
                        wp_die('Please upload files in jpg, gif, png or webp format!');break;
                    default: wp_die('<strong>The following error occurred while uploading the avatar: </strong> '.esc_html($avatar['error']));
                }
                return;
            }
            update_user_meta($user_id,'kratos_local_avatar',array('full'=>$avatar['url']));
        }else{
            if(!empty($_POST['kratos-local-avatar-erase'])) $this->avatar_delete( $user_id );
        }
    }
    public function avatar_defaults($avatar_defaults){
        remove_action('get_avatar',array($this,'get_avatar'));
        return $avatar_defaults;
    }
    public function avatar_delete($user_id){
        $old_avatars = get_user_meta($user_id,'kratos_local_avatar',true);
        $upload_path = wp_upload_dir();
        if(is_array($old_avatars)){
            foreach($old_avatars as $old_avatar){
                $old_avatar_path = str_replace($upload_path['baseurl'],$upload_path['basedir'],$old_avatar);
                @unlink($old_avatar_path);    
            }
        }
        delete_user_meta($user_id,'kratos_local_avatar');
    }
    public function unique_filename_callback($dir,$name,$ext){
        $user = get_user_by('id',(int)$this->user_id_being_edited); 
        $name = $base_name = sanitize_file_name($user->user_login.'_avatar');
        $number = 1;
        while(file_exists($dir."/$name$ext")){
            $name = $base_name.'_'.$number;
            $number++;
        }
        return $name.$ext;
    }
}
$kratos_local_avatars = new kratos_local_avatars;
function get_kratos_local_avatar($id_or_email,$size='96',$default='',$alt=false){
    global $kratos_local_avatars;
    $avatar = $kratos_local_avatars->get_avatar('',$id_or_email,$size,$default,$alt);
    if(empty($avatar)) $avatar = get_avatar($id_or_email,$size,$default,$alt);
    return $avatar;
}