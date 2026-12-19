//functions
(function(){
    'use strict';
    var shareMenu = function(){
        $(document).on('click','.Share',function(e){
            e.preventDefault();
            $('.share-wrap').fadeToggle('slow');
        });
    }
    var sidebaraffix = function(){
        if($('#sidebar').height()&&xb.site_sh){
            if($('#main').height()>$('#sidebar').height()){
                var footerHeight = 0;
                if($('#page-footer').length>0){
                    footerHeight = $('#page-footer').outerHeight(true);
                }
                $('#sidebar').affix({
                    offset:{
                        top:$('#sidebar').offset().top-xb.site_sh,
                        bottom:$('#footer').outerHeight(true)+footerHeight+6
                    }
                });
            }
        }
    }
    var toSearch = function(){
        $('.search-box').on('click',function(e){
            $('#searchform').animate({width:'200px'},200),
                $('#searchform input').css('display','block');
            $(document).one('click', function(){
                $('#searchform').animate({width:'0'},100),
                    $('#searchform input').hide();
            });
            e.stopPropagation();
        });
        $('#searchform').on('click',function(e){e.stopPropagation();})
    }
    var showlove = function(){
        $.fn.postLike = function(){
            if($(this).hasClass('done')){
                layer.msg('You have already supported this',function(){});
                return false;
            }else{
                $(this).addClass('done');
                layer.msg('Thank you for your support');
                var id = $(this).data('id'),
                    action = $(this).data('action'),
                    rateHolder = $(this).children('.count');
                var ajax_data = {
                    action:'love',
                    um_id:id,
                    um_action:action,
                    love:xb.love
                };
                $.post(xb.ajax_url,ajax_data,function(data){
                    $(rateHolder).html(data);
                });
                return false;
            }
        };
        $(document).on('click','.Love',function(){$(this).postLike();});
    }
    var gotop = function(){
        $('.gotop-box').on('click',function(event){
            event.preventDefault();
            $('html, body').animate({
                scrollTop:$('html').offset().top
            },500);
            return false;
        });
        $(window).scroll(function(){
            var $win = $(window);
            if ($win.scrollTop()>200){
                $('.gotop-box').addClass('active');
            }else{
                $('.gotop-box').removeClass('active');
            }
        });
    }
    var wechatpic = function(){
        $('#wechat-img').mouseout(function(){
            $('#wechat-pic')[0].style.display = 'none';
        })
        $('#wechat-img').mouseover(function(){
            $('#wechat-pic')[0].style.display = 'block';
        })
    }
    var showPhotos = function(){
        layer.photos({
            photos:'.kratos-post-content p,.kratos-status-post p',
            anim: 0
        });
    }
    var offcanvas = function(){
        var body=document.getElementById('kratos-wrapper');
        var sider=document.getElementById('sider-bar');
        function clear() {
            body.style.left="0px";
            body.style.position="relative";
            sider.style.visibility=" hidden";
        }
        var $clone = $('#kratos-menu-wrap').clone();
        $clone.attr({
            'id':'offcanvas-menu',
            'class':' '
        });
        $clone.find('> ul').attr({
            'class':'ul-me',
            'id':''
        });
        $('#sider-bar').prepend($clone);
        $('.js-kratos-nav-toggle').on('click',function(){
            if($('.nav-toggle').hasClass('toon')){
                $('.nav-toggle').removeClass('toon');
                $('#offcanvas-menu').css('left','-240px');
                clear();
            }else{
                $('.nav-toggle').addClass('toon');
                $('#offcanvas-menu').css('left','0px');
                body.style.left="240px";
                // body.style.position="fixed";
                sider.style.visibility="visible";
            }
        });
        $('#offcanvas-menu a').on('click',function(){
            $('.nav-toggle').removeClass('toon');
            $('#offcanvas-menu').css('left','-240px');
            clear();
        });
        $('#offcanvas-menu').css('height',$(window).height());
        $('#offcanvas-menu').css('left','-240px');
        clear();
        $(window).resize(function(){
            var w = $(window);
            $('#offcanvas-menu').css('height',w.height());
            if(w.width()>769){
                if($('.nav-toggle').hasClass('toon')){
                    $('.nav-toggle').removeClass('toon');
                    $('#offcanvas-menu').css('left','-240px');
                    clear();
                }
            }
        });
    }
    var menu = function(){
        $(document).click(function(e){
            var container = $('#sider-bar,.js-kratos-nav-toggle');
            if(!container.is(e.target)&&container.has(e.target).length===0){
                if($('.nav-toggle').hasClass('toon')){
                    $('.nav-toggle').removeClass('toon');
                    $('#offcanvas-menu').css('left','-240px');
                    var body=document.getElementById('kratos-wrapper');
                    var sider=document.getElementById('sider-bar');
                    body.style.left="0px";
                    body.style.position="relative";
                    sider.style.visibility=" hidden";

                }
            }
        });
        $('#kratos-header-section:not(.color-banner) ul>li').hover(function(){
            $(this).children('ul').slideDown(150)
        },function(){$(this).children('ul').stop(true,false).slideUp(200)});
    }
    var xControl = function(){
        $(document).on('click','.xHeading',function(event){
            var $this = $(this);
            $this.closest('.xControl').find('.xContent').slideToggle(300);
            if ($this.closest('.xControl').hasClass('active')){
                $this.closest('.xControl').removeClass('active');
            }else{
                $this.closest('.xControl').addClass('active');
            }
            event.preventDefault();
        });
    }
    var donateConfig = function(){
        $(document).on('click','.Donate',function(e){
            e.preventDefault();
            layer.open({
                type:1,
                area:['300px', '370px'],
                title:'Donate to Author',
                resize:false,
                scrollbar:false,
                content:'<div class="donate-box"><div class="meta-pay text-center"><strong>Scan to Pay</strong></div><div class="qr-pay text-center"><img class="pay-img" id="alipay_qr" src="'+xb.alipay+'"><img class="pay-img d-none" id="wechat_qr" src="'+xb.wechat+'"></div><div class="choose-pay text-center mt-2"><input id="alipay" type="radio" name="pay-method" checked><label for="alipay" class="pay-button"><img src="'+xb.thome+'/static/images/alipay.png"></label><input id="wechatpay" type="radio" name="pay-method"><label for="wechatpay" class="pay-button"><img src="'+xb.thome+'/static/images/wechat.png"></label></div></div>'
            });
            $('.choose-pay input[type="radio"]').click(function(){
                var id= $(this).attr('id');
                if(id=='alipay'){$('.qr-pay #alipay_qr').removeClass('d-none');$('.qr-pay #wechat_qr').addClass('d-none')};
                if(id=='wechatpay'){$('.qr-pay #alipay_qr').addClass('d-none');$('.qr-pay #wechat_qr').removeClass('d-none')};
            });
        });
    }
    var OwOcfg = function(){
        if($('#commentform').height()){
            var OwO_demo = new OwO({
                logo:'OωO Emoji',
                container:document.getElementsByClassName('OwO')[0],
                target:document.getElementsByClassName('OwO')[0],
                api:xb.owoapi || (xb.thome+'/inc/OwO.json'),
                position:'down',
                width:'90%',
                maxHeight:'250px'
            });
        }
    }
    var APF = function(){
        var $this = $('#ap-footer');
        $.ajax({
            url:$this.attr('data-json'),
            success:function(e){
                var a = new APlayer({
                    element:document.getElementById('ap-footer'),
                    autoplay:$this.attr('data-autoplay'),
                    fixed:true,
                    loop:$this.attr('data-loop'),
                    order:$this.attr('data-order'),
                    listFolded:true,
                    showlrc:3,
                    theme:'#e6d0b2',
                    listmaxheight:'200px',
                    music:eval(e)
                });
                window.aplayers || (window.aplayers = []),
                    window.aplayers.push(a)
            }
        })
    }
    var SnowF = function(){
        var requestAnimationFrame=window.requestAnimationFrame||window.mozRequestAnimationFrame||window.webkitRequestAnimationFrame||window.msRequestAnimationFrame||function(callback){window.setTimeout(callback,1000/60);};
        window.requestAnimationFrame=requestAnimationFrame;
        var flakes=[],canvas=document.getElementById("Snow"),ctx=canvas.getContext("2d"),mX=-100,mY=-100;
        // Hoist data attribute lookups to avoid repetitive DOM/jQuery access in animation frames
        var $snow = $('#Snow'),
            flakeCount = parseInt($snow.attr('data-count')),
            minDist = parseInt($snow.attr('data-dist')),
            minDistSq = minDist * minDist,
            snowColorPrefix = "rgba(" + $snow.attr('data-color') + ",",
            dataSize = parseInt($snow.attr('data-size')),
            dataSpeed = parseInt($snow.attr('data-speed')),
            dataOpacity = parseFloat($snow.attr('data-opacity')),
            dataStep = parseInt($snow.attr('data-step'));
        canvas.width=window.innerWidth;
        canvas.height=window.innerHeight;
        function snow(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            for(var i=0;i<flakeCount;i++){
                var flake=flakes[i],x=mX,y=mY,x2=flake.x,y2=flake.y;
                var dx=x2-x,dy=y2-y,distSq=dx*dx+dy*dy;
                // Use squared distance comparison to skip expensive Math.sqrt when out of range
                if(distSq<minDistSq){
                    var dist=Math.sqrt(distSq),force=minDist/distSq,xcomp=-dx/dist,ycomp=-dy/dist,deltaV=force/2;
                    flake.velX-=deltaV*xcomp;
                    flake.velY-=deltaV*ycomp;
                }else{
                    flake.velX*=0.98;
                    if(flake.velY<=flake.speed){flake.velY = flake.speed;}
                    flake.velX+=Math.cos(flake.step+=.05)*flake.stepSize;
                }
                // Pre-calculate style string prefix to reduce concatenation overhead
                ctx.fillStyle=snowColorPrefix+flake.opacity+")";
                flake.y+=flake.velY;
                flake.x+=flake.velX;
                if(flake.y>=canvas.height||flake.y<=0){reset(flake);}
                if(flake.x>=canvas.width||flake.x<=0){reset(flake);}
                ctx.beginPath();
                ctx.arc(flake.x,flake.y,flake.size,0,Math.PI*2);
                ctx.fill();
            }
            requestAnimationFrame(snow);
        };
        function reset(flake){
            flake.x=Math.floor(Math.random()*canvas.width);
            flake.y=0;
            flake.size=(Math.random()*3)+dataSize;
            flake.speed=(Math.random()*1)+dataSpeed;
            flake.velY=flake.speed;
            flake.velX=0;
            flake.opacity=(Math.random()*0.5)+dataOpacity;
        }
        function init(){
            for(var i=0;i<flakeCount;i++){
                var x=Math.floor(Math.random()*canvas.width),y=Math.floor(Math.random()*canvas.height),size=(Math.random()*3)+dataSize,speed=(Math.random()*1)+dataSpeed,opacity=(Math.random()*0.5)+dataOpacity;
                flakes.push({speed:speed,velY:speed,velX:0,x:x,y:y,size:size,stepSize:(Math.random())/30*dataStep,step:0,angle:180,opacity:opacity});
            }
            snow();
        };
        document.addEventListener('mousemove',function(e){mX=e.clientX,mY=e.clientY});
        window.addEventListener('resize',function(){canvas.width=window.innerWidth;canvas.height=window.innerHeight;});
        init();
    }
    //pjax reload
    $.fn.kratos_pjax_reload = function(){
        sidebaraffix();
        showPhotos();
        OwOcfg();
    }
    $(function(){
        gotop();
        sidebaraffix();
        offcanvas();
        menu();
        toSearch();
        xControl();
        showPhotos();
        donateConfig();
        showlove();
        shareMenu();
        OwOcfg();
        wechatpic();
        if($('div').hasClass('aplayer-footer')) APF();
        if($('div').hasClass('xb-snow')) SnowF();
    });
}());
//comment ajax
$('body').on('click','.comment-reply-link',function(){
    if($(this).attr('onclick')) return;
    addComment.moveForm($(this).attr('data-belowelement'),$(this).attr('data-commentid'),$(this).attr('data-respondelement'),$(this).attr('data-postid'));
    return false;
});
jQuery(document).ready(function(jQuery) {
    var __cancel = jQuery('#cancel-comment-reply-link'),
        __cancel_text = __cancel.text(),
        __list = 'comment-list';
    jQuery(document).on('submit','#commentform',function(){
        var that=this;
        var uid,nickname,photo,hang,level;
        // Get UID first
        uid=$('#uid').val();
        if(uid)
        {
            /* Send AJAX request to get Bilibili information */
            myajax=$.ajax({
                url:"//api.xiaoyou66.com/theme/bilibili/?uid="+uid,
                type:'get',
                success:function(res){
                    if(!res)
                    {
                        window.alert("Incorrect UID, please fill it again!");
                        return false;
                    }
                    var list=res.split(",");
                    nickname=list[1];
                    photo=list[2];
                    level=list[3];
                    hang=list[4];
                    $("#author").val(nickname);
                }
            });
            /* Wait for AJAX request to complete */
            $.when(myajax).done(function () {
                if(nickname)
                {
                    SetCookie('Buid',uid,365);
                    jQuery.ajax({
                        url:xb.ajax_url,
                        data:jQuery(that).serialize()+'&photo='+photo+'&hang='+hang+'&level='+level+'&action=ajax_comment',
                        type:jQuery(that).attr('method'),
                        beforeSend:addComment.createButterbar('Submitting...'),
                        error:function(request){
                            var t = addComment;
                            t.createButterbar(request.responseText)
                        },
                        success:function(data){
                            jQuery('textarea').each(function(){that.value = ''});
                            var t = addComment,cancel = t.I('cancel-comment-reply-link'),temp = t.I('wp-temp-form-div'),respond = t.I(t.respondId),post = t.I('comment_post_ID').value,parent = t.I('comment_parent').value;
                            if(parent!='0'){
                                jQuery('#respond').before('<ol class="children">'+data+'</ol>')
                            }else if(!jQuery('.'+__list).length){
                                jQuery('#comments-nav').before('<ol class="'+__list+'">'+data+'</ol>')
                            }else{
                                if(xb.order=='asc'){
                                    jQuery('.'+__list).append(data)
                                }else{
                                    jQuery('.'+__list).prepend(data)
                                }
                            }
                            t.createButterbar('Submitted successfully');
                            cancel.style.display = 'none';
                            cancel.onclick = null;
                            t.I('comment_parent').value = '0';
                            if(temp&&respond){
                                temp.parentNode.insertBefore(respond,temp);
                                temp.parentNode.removeChild(temp)
                            }
                        }
                    });
                }
            });
        }else
        {
            jQuery.ajax({
                url:xb.ajax_url,
                data:jQuery(this).serialize()+'&action=ajax_comment',
                type:jQuery(this).attr('method'),
                beforeSend:addComment.createButterbar('Submitting...'),
                error:function(request){
                    var t = addComment;
                    t.createButterbar(request.responseText)
                },
                success:function(data){
                    jQuery('textarea').each(function(){this.value = ''});
                    var t = addComment,cancel = t.I('cancel-comment-reply-link'),temp = t.I('wp-temp-form-div'),respond = t.I(t.respondId),post = t.I('comment_post_ID').value,parent = t.I('comment_parent').value;
                    if(parent!='0'){
                        jQuery('#respond').before('<ol class="children">'+data+'</ol>')
                    }else if(!jQuery('.'+__list).length){
                        jQuery('#comments-nav').before('<ol class="'+__list+'">'+data+'</ol>')
                    }else{
                        if(xb.order=='asc'){
                            jQuery('.'+__list).append(data)
                        }else{
                            jQuery('.'+__list).prepend(data)
                        }
                    }
                    t.createButterbar('Submitted successfully');
                    cancel.style.display = 'none';
                    cancel.onclick = null;
                    t.I('comment_parent').value = '0';
                    if(temp&&respond){
                        temp.parentNode.insertBefore(respond,temp);
                        temp.parentNode.removeChild(temp)
                    }
                }
            });
        }
        return false
    });
    addComment = {
        moveForm:function(commId,parentId,respondId){
            var t = this,div,comm = t.I(commId),respond = t.I(respondId),cancel = t.I('cancel-comment-reply-link'),parent = t.I('comment_parent'),post = t.I('comment_post_ID');
            __cancel.text(__cancel_text);
            t.respondId = respondId;
            if(!t.I('wp-temp-form-div')){
                div = document.createElement('div');
                div.id = 'wp-temp-form-div';
                div.style.display = 'none';
                respond.parentNode.insertBefore(div,respond)
            }!comm?(temp = t.I('wp-temp-form-div'),t.I('comment_parent').value = '0',temp.parentNode.insertBefore(respond,temp),temp.parentNode.removeChild(temp)):comm.parentNode.insertBefore(respond,comm.nextSibling);
            jQuery('body').animate({
                scrollTop:jQuery('#respond').offset().top-180
            },400);
            parent.value = parentId;
            cancel.style.display = '';
            cancel.onclick = function(){
                var t = addComment,temp = t.I('wp-temp-form-div'),respond = t.I(t.respondId);
                t.I('comment_parent').value = '0';
                if(temp&&respond){
                    temp.parentNode.insertBefore(respond,temp);
                    temp.parentNode.removeChild(temp)
                }
                this.style.display = 'none';
                this.onclick = null;
                return false
            };
            try{t.I('comment').focus()}catch(e){}
            return false
        },
        I:function(e){
            return document.getElementById(e)
        },
        createButterbar:function(message){
            var t = this;
            layer.msg(message)
        }
    }
});


//time
var now = new Date();
var timerElement = document.getElementById('span_dt_dt');
function createtime(){
    var grt = new Date(xb.ctime);
    now.setTime(now.getTime()+250);
    days = (now-grt)/1000/60/60/24;dnum = Math.floor(days);
    hours = (now-grt)/1000/60/60-(24*dnum);hnum = Math.floor(hours);
    if(String(hnum).length==1){hnum = '0'+hnum;}
    minutes = (now-grt)/1000/60-(24*60*dnum)-(60*hnum);mnum = Math.floor(minutes);
    if(String(mnum).length==1){mnum = '0'+mnum;}
    seconds = (now-grt)/1000-(24*60*60*dnum)-(60*60*hnum)-(60*mnum);snum = Math.round(seconds);
    if(String(snum).length==1){snum = '0'+snum;}
    timerElement.innerHTML = dnum+'d '+hnum+'h '+mnum+'m '+snum+'s';
}

if(timerElement && xb.ctime) setInterval(createtime, 250);
//copy
if(xb.copy) document.body.oncopy=function(){alert('Content copied. Please abide by the terms of this site!');}


//*********************************************************
//*********************************************************
// Purpose: Set Cookie
// Input: sName, sValue, iExpireDays
// Return: None
//*********************************************************
function SetCookie(sName, sValue,iExpireDays) {
    if (iExpireDays){
        var dExpire = new Date();
        dExpire.setTime(dExpire.getTime()+parseInt(iExpireDays*24*60*60*1000));
        document.cookie = sName + "=" + escape(sValue) + "; expires=" + dExpire.toGMTString()+ "; path=/;domain=xiaoyou66.com";
    }
    else{
        document.cookie = sName + "=" + escape(sValue)+ "; path=/;domain=xiaoyou66.com";
    }
}

//*********************************************************
//*********************************************************
// Purpose: Return Cookie
// Input: Name
// Return: Cookie value
//*********************************************************
function GetCookie(sName) {
    var arr = document.cookie.match(new RegExp("(^| )"+sName+"=([^;]*)(;|$)"));
    if(arr !=null){return unescape(arr[2])};
    return null;

}








































