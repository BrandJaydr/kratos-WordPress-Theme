(function($){
	// Settings
	var isShowNotification = false,
		isInitMarquee = true,
		shuffleArray = [],
		shuffleIndex,
		autoClearTimer,
		autoShowTimer,
		isFirstPlay = localStorage.qplayer == undefined? true: false,
		isShuffle = localStorage.qplayer == undefined? $('#randomstatus').attr('class') : localStorage.qplayer === 'true'? true: false;
	//(Check if shuffle started)
		if (isShuffle) {
                $("#player .cover").attr("title","ClickCloseShuffle");
                var temp = [];
                for (var i = 0; i < playlist.length; i++) {
                    temp[i] = i;
                }
                shuffleArray = shuffle(temp);
                for (var j = 0; j < shuffleArray.length; j++) {
                    if (shuffleArray[j] === currentTrack) {
                        shuffleIndex = j;
                        break;
                    }
                }
                localStorage.qplayer_shuffle_array = JSON.stringify(shuffleArray);
            	if(localStorage.qplayer==undefined) localStorage.qplayer='true';
		}
	var volume=1;

	// Load playlist
	for (var i = 0; i < playlist.length; i++){
		var item = playlist[i];
		$('#playlist').append('<li class="lib" style="overflow:hidden;"><strong style="margin-left: 5px;">'+item.title+'</strong><span style="float: right;" class="artist">'+item.artist+'</span></li>');
		if (item.mp3 == "") {
			$('#playlist li').eq(i).css('color', '#ddd');
		}
	}

	var currentTrack = 0, audio, timeout;
	var shuffle_array = localStorage.qplayer_shuffle_array;

	if (isShuffle && shuffle_array != undefined && playlist.length === (shuffleArray=JSON.parse(shuffle_array)).length) {
		currentTrack = shuffleArray[0];
		shuffleIndex = 0;
	    $('#QPlayer .cover').attr('title', 'ClickCloseShuffle');
	} else {
		isShuffle = false;
	    $('#QPlayer .cover').attr('title', 'Click to enable shuffle');
	}

	//Determine whether to display scroll bar
	var totalHeight = 0;
	for (var i = 0; i < playlist.length; i++){
		totalHeight += ($('#playlist li').eq(i).height() + 6);
	}
	if (totalHeight > 360) {
		$('#playlist').css("overflow", "auto");
		if (isShuffle) {
			var temp = 0;
			for (var j = 0; j < currentTrack; j++) {
				temp += ($('#playlist li').eq(j).height() + 6);
			}
			$('#playlist').scrollTop(temp);
		}
	} 

	var play = function(){
		audio.play();
		audio.volume=volume;
		if (isRotate) {
			$("#player .cover img").css("animation","9.8s linear 0s normal none infinite rotate");
		    $("#player .cover img").css("animation-play-state","running");
	    }
		$('.playback').addClass('playing');
		timeout = setInterval(updateProgress, 500);
		//Run marquee if exceeds display bar
		if(isExceedTag()) {
			if (isInitMarquee) {
				initMarquee();
				isInitMarquee = false;
			} else {
				$('.marquee').marquee('resume');
		    }
	    }
	}

	var pause = function(){
		audio.pause();
		$("#player .cover img").css("animation-play-state","paused");
		$('.playback').removeClass('playing');
		clearInterval(timeout);
		if(isExceedTag()) {
			$('.marquee').marquee('pause');
		}
	}

	// Update progress
	var setProgress = function(value){
		var currentSec = parseInt(value%60) < 10 ? '0' + parseInt(value%60) : parseInt(value%60),
			ratio = value / audio.duration * 100;

		$('.timer').html(parseInt(value/60)+':'+currentSec);
	}

	var updateProgress = function(){
		setProgress(audio.currentTime);
	}

	// Switch track
	var switchTrack = function(i){
		if (i < 0){
			track = currentTrack = playlist.length - 1;
		} else if (i >= playlist.length){
			track = currentTrack = 0;
		} else {
			track = i;
		}
		isInitMarquee = true;
		audio.pause();
		$('audio').remove();
		loadMusic(track,1);
	}

	// Shuffle
	var shufflePlay = function(i){
		if (i === 1) {
		//Next
		    if (++shuffleIndex === shuffleArray.length) {
		    	shuffleIndex = 0;
		    }
		    currentTrack = shuffleArray[shuffleIndex];

		} else if (i === 0) {
		//Previous
		    if (--shuffleIndex < 0) {
		    	shuffleIndex = shuffleArray.length - 1;
		    }
		    currentTrack = shuffleArray[shuffleIndex];
		}
		switchTrack(currentTrack);
	}

	// Fire when track ended
	var ended = function(){
		pause();
		audio.currentTime = 0;
		if (isShuffle){
			shufflePlay(1);
		} else { 
			if (currentTrack < playlist.length) switchTrack(++currentTrack);
		}
		
	}

	var beforeLoad = function(){
		var endVal = this.seekable && this.seekable.length ? this.seekable.end(0) : 0;
	}

	// Fire when track loaded completely
	// var afterLoad = function(){
	// 	if (autoplay == true) play();
	// }

	// Load track
	var loadMusic = function(i,isplay){
		var item = playlist[i];
		var music_addr="";
		while (item.mp3 == "") {
	        showNotification('Song address is empty, Automatically skipped');
			if (isShuffle) {
				if (++shuffleIndex === shuffleArray.length) {
			    	shuffleIndex = 0;
			    }
			    i = currentTrack = shuffleArray[shuffleIndex];
			} else {
				currentTrack = ++i;
			}
			item = playlist[i];
		}
		/*SendajaxRequest music address*/
        myajax=$.ajax({
            url:"//api.xiaoyou66.com/theme/music/?src="+item.mp3,
            type:'get',
			async: false,
			refer:'//api.xiaoyou66.com',
            success:function(res){
                music_addr=res;
            }
        });
        /*WaitingajaxRequest complete*/
        // $.when(myajax).done(function () {
		var newaudio = $('<audio>').html('<source src="'+music_addr+'"><source src="'+item.ogg+'">').appendTo('#player');
		$('.cover').html('<img src="'+item.cover+'" alt="'+item.album+'">');
		$('.musicTag').html('<strong>'+item.title+'</strong><span> - </span><span class="artist">'+item.artist+'</span>');
		$('#playlist li').removeClass('playing').eq(i).addClass('playing');
		audio = newaudio[0];
		audio.addEventListener('progress', beforeLoad, false);
		audio.addEventListener('durationchange', beforeLoad, false);
		audio.addEventListener('ended', ended, false);
		if(isplay)
		{
			play();
		}
        // });

	}

	//Determine if auto play
    if (autoplay == true)
		loadMusic(currentTrack,1);
	else
        loadMusic(currentTrack,0);

	$('.playback').on('click', function(){
		if ($(this).hasClass('playing')){
			pause();
		} else {
			play();
		}
	});

	$('.rewind').on('click', function(){
		if (isShuffle){
			shufflePlay(0);
		} else {
			switchTrack(--currentTrack);
		}
	});

	$('.fastforward').on('click', function(){
		if (isShuffle){
			shufflePlay(1);
		} else {
			switchTrack(++currentTrack);
		}
	});

	//Tag list click event
	$('#playlist li').each(function(i){
		$(this).on('click', function(){
			if (isShuffle) {
				for (var j = 0; j < shuffleArray.length; j++) {
					if (shuffleArray[j] === i) {
						shuffleIndex = j;
						break;
					}
				}
			} else {
			    currentTrack = i;
			}
			audio.pause();
			switchTrack(i);
		});
	});

	//Add volume
    $('.upvolume').on('click', function(){
        volume=audio.volume;
        if(volume<1)
		{
            audio.volume+=0.2;
		}
	});
    $('.downvolume').on('click', function(){
        volume=audio.volume;
        if(volume>0.2)
        {
            audio.volume-=0.2;
        }
	});

	$('#QPlayer .liebiao,#QPlayer .liebiao').on('click', function(){
		var pl = $('#playlist');
		if (pl.hasClass('go') === false) {
			pl.css({"max-height":"360px","transition":"max-height .5s ease"});		
			pl.css("border", "1px solid #dedede");
			pl.addClass('go');
		} else {
			pl.css({"max-height":"0px","transition":"max-height .5s ease"});
			pl.css("border", "0");
			pl.removeClass('go');
		}
	});		

	$("#QPlayer .ssBtn").on('click', function(){
		var mA = $("#QPlayer");
		if ($('.ssBtn .adf').hasClass('on') === false) {
			 if (isFirstPlay) {
			     setTimeout("showTips('#player .cover','Click cover to enable(Close)Shuffle', " + function(){setTimeout("showTips('#player .ctrl .musicTag','Click and drag title bar to fast forward(Rewind)')", 1000)} + ");", 500);
			     isFirstPlay = !isFirstPlay;
                 if(localStorage.qplayer==undefined) localStorage.qplayer = 'false';
			 }
			mA.css("transform", "translateX(250px)");
		    $('.ssBtn .adf').addClass('on');
		} else {	
			mA.css("transform", "translateX(0px)");
            $('.ssBtn .adf').removeClass('on') 	
		}
	}); 

	$("#player .cover").on('click',function(){
		isShuffle = !isShuffle;
		if (isShuffle) {
	        $("#player .cover").attr("title","ClickCloseShuffle");
	        showNotification('Shuffle on');

			var temp = [];
			for (var i = 0; i < playlist.length; i++) {
				temp[i] = i;
			}
			shuffleArray = shuffle(temp);
			for (var j = 0; j < shuffleArray.length; j++) {
				if (shuffleArray[j] === currentTrack) {
					shuffleIndex = j;
					break;
				}
			}
			localStorage.qplayer_shuffle_array = JSON.stringify(shuffleArray);
		} else {
	        $("#player .cover").attr("title","Click to enable shuffle");
	        showNotification('Already CloseShuffle');
	        localStorage.removeItem('qplayer_shuffle_array');
		}
		localStorage.qplayer = isShuffle;
	});


    var startX, endX;
    $('#player .ctrl .musicTag').mousedown(function(event){
    	startX = event.screenX;
    }).mousemove(function(event){
	//Left mouse button
    	if (event.which === 1) {
	    	endX = event.screenX;
	    	var seekRange = Math.round((endX - startX) / 678 * 100);
	    	audio.currentTime += seekRange;
	    	setProgress(audio.currentTime);
	    }
    });

    $('#player .ctrl .musicTag').bind('touchstart', function(event){
    	startX = event.originalEvent.targetTouches[0].screenX;
    }).bind('touchmove',function(event){
    	endX = event.originalEvent.targetTouches[0].screenX;
    	var seekRange = Math.round((endX - startX) / 678 * 100);
    	audio.currentTime += seekRange;
    	setProgress(audio.currentTime);
    });

})(jQuery);


function initMarquee(){
	jQuery('.marquee').marquee({
	    //speed in milliseconds of the marquee
	    duration: 15000,
	    //gap in pixels between the tickers
	    gap: 50,
	    //time in milliseconds before the marquee will start animating
	    delayBeforeStart: 0,
	    //'left' or 'right'
	    direction: 'left',
	    //true or false - should the marquee be duplicated to show an effect of continues flow
	    duplicated: true
	});
}

//Detect if total width of title and author info exceeds player, Return if exceededtrueEnable marquee
function isExceedTag() {
	var isExceedTag = false;
	if (jQuery('.musicTag strong').width() + jQuery('.musicTag span').width() + jQuery('.musicTag .artist').width() > jQuery('.musicTag').width()) {
	    isExceedTag = true;
	}
	return isExceedTag;
}


function shuffle(array) {
    var m = array.length,
        t, i;
    // If elements remain…
    while (m) {
        // Randomly select an element…
        i = Math.floor(Math.random() * m--);
        // Swap with current element
        t = array[m];
        array[m] = array[i];
        array[i] = t;
    }
    return array;
}

function showNotification(info) {
	isShowNotification = true;
	//Check if notification exists, Remove if exists
    if (jQuery('.qplayer-notification').length>0) {
    	jQuery('.qplayer-notification').remove();
    	clearTimeout(autoClearTimer);
    	clearTimeout(autoShowTimer);
    }
	jQuery('body').append('<div class="qplayer-notification animation-target"><span class="qplayer-notification-icon">i</span><span class="body" style="box-shadow: rgba(0, 0, 0, 0.0980392) 0px 0px 5px;"><span class="message"></span></span><a class="close" href="#" onclick="closeNotification();return false;">×</a><div style="clear: both"></div>');
	jQuery('.qplayer-notification .message').text(info);
	//Usewidth:autoTo automatically get notification bar width
	var width = jQuery('.qplayer-notification').css({"opacity":"0", "width":"auto"}).width() + 20;
	jQuery('.qplayer-notification').css({"width":"50px","opacity":"1"});

	autoShowTimer = setTimeout(function(){
		jQuery('.qplayer-notification').css({"width":width,"transition":"all .7s ease"});
		jQuery('.qplayer-notification .close').delay(500).show(0);
	},1500);
	autoClearTimer = setTimeout("if (jQuery('.qplayer-notification').length>0) {closeNotification()}",8000);
}


function closeNotification() {
	isShowNotification = false;
	jQuery('.qplayer-notification').css({"width":"50px","transition":"all .7s ease"});
	jQuery('.qplayer-notification .close').delay(500).hide(0);
	setTimeout(function(){
		if (!isShowNotification) {
			jQuery('.qplayer-notification').css("opacity","0");
			jQuery('.qplayer-notification-icon').css({"transform":"scale(0)","transition":"transform .5s ease"});
	    }
	},1000);
	setTimeout(function(){
		if (!isShowNotification) {
			jQuery('.qplayer-notification').remove();
		}
	},1500);
    clearTimeout(autoClearTimer);
    clearTimeout(autoShowTimer);
}

/*
*div: To be displayed above ittipdiv
*info: tipContent
*func: No more prompt for buttonclickBind function
*/
function showTips(div, info, func) {
	var box_height = 100;
	jQuery('body').append('<div class="qplayer_tips"><span class="tips_arrow"></span><span class="info" style="display:none">' + info + '</span><button class="tips_button" onclick="removeTips()">Do not prompt again</button></div>');
	jQuery('.qplayer_tips').css({"top":jQuery(div).offset().top-box_height-30-15, "left": jQuery(div).offset().left-28});
	jQuery('.qplayer_tips').css({"height":box_height,"transition":"all .5s ease-in-out"});
	jQuery('.qplayer_tips .info').delay(500).fadeIn();
	jQuery('.tips_arrow').css({"border-width":"15px","transition":"all .5s ease-in-out"});
	jQuery('.tips_button').css({"height":"30px","transition":"all .5s ease-in-out"});
	if (func != undefined) {
		jQuery('.tips_button').click(func);
	}
}

function removeTips() {
	jQuery('.qplayer_tips .info').fadeOut();
	jQuery('.qplayer_tips').css({"height":"0","transition":"all .5s ease-in-out"});
	jQuery('.tips_arrow').css({"border-width":"0","transition":"all .5s ease-in-out"});
	jQuery('.tips_button').css({"opacity":"0","transition":"all .2s ease-in-out"});
	setTimeout(function(){jQuery('.qplayer_tips').remove()}, 500);
}