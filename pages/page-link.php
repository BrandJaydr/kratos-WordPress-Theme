<?php
/**
template name: Friend Links Template
*/

get_header(); ?>
<?php
if(kratos_is_bibo()){
    include dirname(__FILE__)."/bilibililive/BilibiliLive.php";
    $bilibilUid=kratos_option('bilibili_uid');
    $bilibililive=new BilibiliLive($bilibilUid);?>
    <div id="wrapper"  class="theme" style="background:url(<?php echo kratos_option('bibo_background')?>) no-repeat top center; padding-top:50px;background-color: white;background-attachment:fixed;background-size:100%;">
    <header id="header" class="site-header">
        <!-- Navigation End -->
        <section class="banner bg" style="background-image: url(<?php echo $bilibililive->spacepicture?>)">
            <div class="big-title">
                <h1 class="big-title-h1" ><?php echo $bilibililive->usrname ?>
                    <span id="h-gender" class="icon gender male"></span>
                    <a href="//www.bilibili.com/html/help.html#k" target="_blank" lvl="<?php echo $bilibililive->level ?>" class="h-level m-level"></a>
                    <?php
                    if($bilibililive->isvip){
                        ?>
                        <a href="//account.bilibili.com/account/big" target="_blank" class="h-vipType">Annual VIP</a>
                    <?php }?>
                </h1>
                <h3 class="big-title-h3 tips-top" aria-label="<?php echo $bilibililive->sign ?>" id="yiyan"><?php echo $bilibililive->sign ?>
                    <br></h3>
            </div>
            <div class="contactme">
                <a target="_blank" href="https://space.bilibili.com/<?php echo $bilibilUid?>"><div class="weixin">Follow</div></a>
                <a target="_blank" class="qq" href="https://message.bilibili.com/#whisper/mid<?php echo $bilibilUid?>">Message</a>
            </div>
        </section>
        <div class="touxiang">
            <a href="https://space.bilibili.com/<?php echo $bilibilUid?>" target="_top">
                <img src="<?php echo $bilibililive->advanter ?>" alt="Avatar"></a>
            <span class="renzheng" style="background-image:url(<?php echo  bloginfo('template_url').'/pages/';?>bilibililive/images/icon2.png);"></span>
        </div>
        <div class="banner-item width">
            <a target="_blank" class="active" href="https://space.bilibili.com/<?php echo $bilibilUid?>">Homepage</a>
            <a target="_blank" href="https://space.bilibili.com/<?php echo $bilibilUid?>/album">Album</a></div>
    </header>
<?php }?>
    <div id="container" class="container">
        <div class="row">
            <?php if(kratos_option('page_side_bar')=='left_side' && !kratos_is_bibo()){ ?>
                <aside id="kratos-widget-area" class="col-md-4 hidden-xs hidden-sm scrollspy">
                    <div id="sidebar" class="affix-top">
                        <?php dynamic_sidebar('sidebar_tool'); ?>
                    </div>
                </aside>
            <?php } ?>
            <?php if(!kratos_is_bibo()){?>
            <section id="main" class='<?php echo (kratos_option('page_side_bar')=='center')?'col-md-12':'col-md-8'; ?>'>
                <?php }else{?>
                <section  class='width'>
            <?php }?> <?php if(have_posts()){the_post(); ?>
                <article>
                    <div class="kratos-hentry kratos-post-inner clearfix">
                        <div class="kratos-post-content-l">
                            <h2 class="title-h2" style="text-align:center;font-size:18pt">Friends</h2>
                            <p style="text-align:center"><span style="color:#999999">Friend links, randomly ordered on every refresh~</span></p>
                            <div class="linkpage">
                                <hr/>
                                <ul><?php
                                $bookmarks = get_bookmarks(array('orderby'=>'rand'));
                                if(!empty($bookmarks)){
                                    foreach($bookmarks as $bookmark){
                                        $friendimg = $bookmark->link_image;
                                        if(empty($friendimg)) $friendimg = get_template_directory_uri().'/static/images/avatar.png';
                                        echo '<li><a href="'.esc_url($bookmark->link_url).'" target="_blank" rel="noopener"><img src="'.esc_url($friendimg).'" alt="" loading="lazy"><h4>'.esc_html($bookmark->link_name).'</h4><p>'.esc_html($bookmark->link_description).'</p></a></li>';
                                    }
                                } ?>
                                </ul>
                                <hr/>
                                <!-- Application form (no JavaScript required) -->
                                <details class="link-apply" id="link-apply"<?php if(kratos_request_text('link_apply','get')) echo ' open'; ?>>
                                    <summary class="btn btn-success" style="border-radius: 4px;margin-bottom: 15px">Apply</summary>
                                    <?php echo kratos_link_application_notice(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function ?>
                                    <h4>Friend Link Application</h4>
                                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="bs-example bs-example-form" style="text-align: center;">
                                        <input type="hidden" name="action" value="kratos_link_apply">
                                        <?php wp_nonce_field('kratos_link_apply','kratos_link_nonce'); ?>
                                        <p style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave this empty <input type="text" name="kratos_website_hp" tabindex="-1" autocomplete="off"></label></p>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-user" aria-hidden="true"></i></span>
                                            <input type="text" name="webname" class="form-control" placeholder="Name" aria-label="Name" maxlength="60" required>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-link" aria-hidden="true"></i></span>
                                            <input type="url" name="web" class="form-control" placeholder="Website URL" aria-label="Website URL" required>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
                                            <input type="text" name="introduce" class="form-control" placeholder="Personal Intro" aria-label="Personal Intro" maxlength="200">
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-file-image-o" aria-hidden="true"></i></span>
                                            <input type="url" name="avater" class="form-control" placeholder="Avatar Link" aria-label="Avatar Link">
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                                            <input type="email" name="mail" class="form-control" placeholder="Your Email (will be notified after addition)" aria-label="Email" required>
                                        </div>
                                        <button type="submit" class="btn btn-info" style="border-radius: 10px;margin-top: 10px;">Submit Application</button>
                                    </form>
                                </details>
                            </div>
                            <?php the_content(); ?>
                        </div>
                    </div>
                    <?php if ( comments_open() ) comments_template(); ?>
                </article>
            <?php } ?>
            </section>
            <?php if(!kratos_is_bibo()){?>
                <?php if(kratos_option('page_side_bar')=='right_side'){ ?>
                <aside id="kratos-widget-area" class="col-md-4 hidden-xs hidden-sm scrollspy">
                    <div id="sidebar" class="affix-top">
                        <?php dynamic_sidebar('sidebar_tool'); ?>
                    </div>
                </aside>
                <?php } ?>
            <?php }?>
        </div><?php
        if(current_user_can('manage_options')&&is_single()||is_page()){ ?><div class="cd-tool text-center"><div class="<?php if(kratos_option('cd_weixin')) echo 'edit-box2 '; ?>edit-box"><?php echo edit_post_link('<span class="fa fa-pencil"></span>'); ?></div></div><?php } ?>
    </div>
</div>
<?php get_footer(); ?>