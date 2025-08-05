<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- Microdata markup added by Google Structured Data Markup Helper. -->
<html  xmlns="http://www.w3.org/1999/xhtml">
<head>

<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>

<?


	
	if($this->app->language() == 'en'){
		
		if($this->app->alias()) {
			$href_url = $this->lib->url->base_url().$this->app->alias();
			$hreflang = 'en';
		} else {
			$href_url = $this->lib->url->base_url();
			$hreflang = 'x-default';
		}
		
	} else {
		$hreflang = $this->app->language();
		if($this->app->alias()) {
			$href_url = $this->lib->url->base_url().$this->app->alias();
		} else {
			$href_url = $this->lib->url->url();
		}
			
	}
		

?>	
	
	
	<link rel="alternate" hreflang="<?=$hreflang;?>" href="<?=$href_url;?>" />

	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

	
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
		
<style>


.fb-page, .fb-page iframe[style], .fb-page span {
    width: 100% !important;
}

#venue, #tar, #contacts, #feedback, #offers, #book, .read_more,  .con{
	
	 border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 10px 10px 15px #888888;
    box-sizing: border-box;
    display: inline-block;
    margin: 8px 13%;
    padding: 12px 20px;
    width: 75%;
}

#footer {
   position: relative;
   left:0px;
   bottom:0px;
   height:30px;
   width:100%;
   // background:#999;
}

/* IE 6 */
* html #footer {
   position:absolute;
   top:expression((0-(footer.offsetHeight)+(document.documentElement.clientHeight ? document.documentElement.clientHeight : document.body.clientHeight)+(ignoreMe = document.documentElement.scrollTop ? document.documentElement.scrollTop : document.body.scrollTop))+'px');
}


.page-header h1{
	margin:0;
}

.h2{
	margin:0;
	word-wrap: break-word;
}

/* nav menu */
div.header{
	background-color: #f6f6f6;
	padding: 0 20px;
	padding-bottom: 20%;
}

.title{
	display: block;
    color: #527678;
	


}


div.nav-menu{
	// background-color: #e7ecf2;
	padding: 0 20px;
}

div.nav-menu ul li{
	list-style: none;
	// float: right;
	text-align: center;
}

div.nav-menu ul{
	margin: 0;
	padding: 0;
	
}	
	
// div.nav-menu ul li a:link,
// div.nav-menu ul li a:visited {
	// display: block;
	// font-size: 100%;
	// padding: 10px 20px 10px 0;
	// color: #305782;
	// test-decoration: none;
	// font-weight: bold;
// }

.clearfix span {
	display: block;
	font-size: 100%;
	padding: 10px 20px 10px 0;
	color: #305782;
	test-decoration: none;
	font-weight: bold;
}


.clearfix span:hover{
	color: red;
}

.menu-trigger{
	display: none;
}

@media screen and (min-width: 1024px) {
 // img.bg {
	// top: 50%;
  // left: 50%;
  // margin-top: -50px;
  // margin-left: -100px;
   
  }
	.menu-trigger{
		display: block;
		color: #305782;
		background-color: #d5dce4;
		padding: 15px;
		text-align: center;
		
		font-size: 100%;
		cursor: pointer;
		
	}
	
	div.nav-menu {
		display: none;
	}
	
	div.nav-expanded{
		display: block;
	}
	
	div.nav-menu ul li{
		float: none;
		border-bottom: 2px solid #d5dce4;
	}
	div.nav-menu ul li:last-child{
		border-bottom: none;
	}	

	
	
}


body {
    margin: 0;
    font-family: 'Lato', sans-serif;
}

.overlay {
    height: 0%;
    width: 100%;
    position: fixed;
    z-index: 1;
    top: 0;
    left: 0;
    background-color: rgb(0,0,0);
    // background-color: rgba(0,0,0, 0.9);
    overflow-y: hidden;
    transition: 0.5s;
}

.overlayL {
    height: 0%;
    width: 100%;
    position: fixed;
    z-index: 1;
    top: 0;
    left: 0;
    background-color: rgb(0,0,0);
    background-color: rgba(0,0,0, 0.9);
    overflow-y: hidden;
    transition: 0.5s;
}

.overlay-content {
    position: relative;
    top: 8%;
    width: 100%;
    text-align: center;
    margin-top: 30px;
	
}

.overlay span {
    padding: 8px;
    text-decoration: none;
    font-size: 36px;
    color: #818181;
    display: block;
    transition: 0.3s;
}

.overlay span:hover, .overlay span:focus {
    color: #f1f1f1;
}

.menu_anchor_mobile:hover, .menu_anchor_mobile:focus {
    color: #f1f1f1;
}

.overlay .closebtn {
    position: absolute;
    top: 20px;
    right: 45px;
    font-size: 60px;
}

.overlayL span {
    padding: 8px;
    text-decoration: none;
    font-size: 36px;
    color: #818181;
    display: block;
    transition: 0.3s;
}

.overlayL span:hover, .overlayL span:focus {
    color: #f1f1f1;
}

.overlayL .closebtnL {
    position: absolute;
    top: 20px;
    right: 45px;
    font-size: 60px;
}

@media screen and (max-height: 450px) {
  .overlay {overflow-y: auto;}
  .overlay a {font-size: 20px}
  .overlay .closebtn {
    font-size: 40px;
    top: 15px;
    right: 35px;
  }
}



.logoStyle{
	height: 0%;
    width: 100%;
    position: fixed;
    z-index: 1;
    top: 0;
    left: 0;
    background-color: rgb(0,0,0);
    background-color: rgba(0,0,0, 0.9);
    overflow-y: hidden;
    transition: 0.5s;
}

.logoContent{
	position: relative;
    top: 25%;
    width: 100%;
    margin-top: 30px;
}

.book:hover {
  text-shadow: 0 0 10px rgba(255,255,255,1) , 0 0 20px rgba(255,255,255,1) , 0 0 30px rgba(255,255,255,1) , 0 0 40px #00ffff , 0 0 70px #00ffff , 0 0 80px #00ffff , 0 0 100px #00ffff ;
  -webkit-transform: none;
  transform: none;
}


</style>



<!-- Include jQuery Mobile stylesheets -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery-1.12.4.js"></script>
	<!--Include the jQuery library -->
  <script src="http://code.jquery.com/jquery-1.12.4.min.js"></script>
<!--Include the jQuery Mobile library -->
  <script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
	
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.webticker.min.js"></script>
	<?
	// if($this->lib->url->action()=='read_more') {
?>		

	
	<!--Modal --------------------- -->
<style>

.blocker {
  position: fixed;
  top: 0; right: 0; bottom: 0; left: 0;
  width: 100%; height: 100%;
  overflow: auto;
  z-index: 1;
  padding: 20px;
  box-sizing: border-box;
  background-color: rgb(0,0,0);
  background-color: rgba(0,0,0,0.75);
  text-align: center;
}
.blocker:before{
  content: "";
  display: inline-block;
  height: 100%;
  vertical-align: middle;
  margin-right: -0.05em;
}
.blocker.behind {
  background-color: transparent;
}
.modal {
  display: inline-block;
  vertical-align: middle;
  position: relative;
  z-index: 2;
  max-width: 571px;
  box-sizing: border-box;
  
  
  -webkit-border-radius: 0px;
  -moz-border-radius: 0px;
  -o-border-radius: 0px;
  -ms-border-radius: 0px;
  border-radius: 0px;
  -webkit-box-shadow: 0 0 10px #000;
  -moz-box-shadow: 0 0 10px #000;
  -o-box-shadow: 0 0 10px #000;
  -ms-box-shadow: 0 0 10px #000;
  box-shadow: 0 0 10px #000;
  text-align: left;
  
  
}

.modal a.close-modal {
  position: absolute;
  top: -10.5px;
  right: -10.5px;
  display: block;
  width: 30px;
  height: 30px;
  text-indent: -9999px;
  background: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB4AAAAeCAYAAAA7MK6iAAAACXBIWXMAAAsTAAALEwEAmpwYAAAABGdBTUEAANjr9RwUqgAAACBjSFJNAABtmAAAc44AAPJxAACDbAAAg7sAANTIAAAx7AAAGbyeiMU/AAAG7ElEQVR42mJkwA8YoZjBwcGB6fPnz4w/fvxg/PnzJ2N6ejoLFxcX47Rp036B5Dk4OP7z8vL+P3DgwD+o3v9QjBUABBALHguZoJhZXV2dVUNDgxNIcwEtZnn27Nl/ZmZmQRYWFmag5c90dHQY5OXl/z98+PDn1atXv79+/foPUN9fIP4HxRgOAAggRhyWMoOwqKgoq6GhIZe3t7eYrq6uHBDb8/Pz27Gysloga/jz588FYGicPn/+/OapU6deOnXq1GdgqPwCOuA31AF/0S0HCCB0xAQNBU4FBQWB0NBQublz59oADV37Hw28ePHi74MHD/6ii3/8+HEFMGQUgQ6WEhQU5AeZBTWTCdkigABC9ylIAZeMjIxQTEyMysaNG/3+/v37AGTgr1+//s2cOfOXm5vbN6Caz8jY1NT0a29v76/v37//g6q9sHfv3khjY2M5YAgJgsyEmg0PYYAAQreUk4+PT8jd3V1l1apVgUAzfoIM2rlz5x9gHH5BtxAdA9PB1zNnzvyB+R6oLxoopgC1nBPZcoAAgiFQnLIDMb+enp5iV1eXBzDeHoI0z58//xcwIX0mZCkMg9S2trb+hFk+ffr0QCkpKVmQ2VA7QHYxAgQQzLesQMwjIiIilZWVZfPu3bstMJ+SYikyBmUzkBnA9HEMyNcCYgmQHVC7mAACCJagOEBBbGdnp7lgwYJEkIavX7/+BcY1SvAaGRl9tba2xohjMTGxL8nJyT+AWQsuxsbG9vnp06e/QWYdPHiwHmiWKlBcCGQXyNcAAQSzmBuoSQqYim3u37+/EKR48uTJv5ANB+bVr7Dga2xs/AkTV1JS+gq0AJyoQIkPWU9aWtoPkPibN2/2A/l6QCwJ9TULQADB4hcY//xKXl5eHt++fbsAUmxhYYHiM1DiAsr9R7ZcVVUVbikIdHd3/0TWIyws/AWYVsByAgICdkAxRSAWAGI2gACClV7C4uLiOv7+/lEgRZ8+ffqLLd6ABck3ZMuB6uCWrlu37je29HDx4kVwQisvL88FFqkaQDERUHADBBAomBl5eHiYgQmLE1hSgQQZgIUD1lJm69atf4HR8R1YKoH5QIPAWWP9+vV/gOI/gHkeQw+wGAXTwAJJ5t+/f/BUDRBA4NIEKMDMyMjICtQIiniG379/4yza7t69+//Lly8oDrty5co/bJaCAEwcZCkwwTJDLWYCCCCwxcDgY3z16hXDnTt3voP4EhISWA0BFgZMwNqHExh3jMiG1tbWsgHjnA2bHmAeBtdWwOL1MycnJ7wAAQggBmi+kgIW/OaKiorJwOLuFShO0LMSMPF9AUYBSpz6+vqixHlOTs4P9MIEWHaDsxSwYMoE2mEGFJcG5SKAAGJCqjv/AbPUn8ePH98ACQQHB6NUmZqamkzABIgSp5s3bwbHORCA1QDLAWZkPc7OzszA8oHl5cuXVy5duvQBGIXwWgoggGA+FgO6xkBNTS28r69vDrT2+Y1cIMDyJchX6KkXVEmAshd6KB06dAic94EO3AzkBwGxPhCLg8ptgACCZyeQp9jZ2b2AmsuAefM8tnxJCk5ISPgOLTKfAdNEOVDMA2QHLDsBBBC8AAFlbmCLwlZISCg5JSVlJizeQAaQaimoWAUFK0g/sGGwHiiWCMS2yAUIQAAxI7c4gEmeFZi4OJ48ecLMzc39CRiEmgEBASxA/QzA8vYvAxEgNjaWZc2aNezAsprp2LFjp4FpZRdQ+AkQvwLij0AMSoC/AQIIXklAC3AVUBoBxmE8sPXQAiyvN8J8fuPGjR/h4eHf0eMdhkENhOPHj8OT+NGjR88BxZuBOA5kJtRseCUBEECMSI0AdmgBDooDaaDl8sASTSkyMlKzpqZGU1paGlS7MABLrX83b978A6zwwakTmE0YgIkSnHpBfGCV+gxYh98qKSk5CeTeAxVeQPwUiN8AMSjxgdLNX4AAYkRqCLBAXcMHtVwSaLkMMMHJAvOq9IQJE9R8fHxElJWV1bEF8aNHj+7t27fvLTDlXwXGLyhoH0OD+DnU0k/QYAa1QP8BBBAjWsuSFWo5LzRYxKFYAljqiAHzqxCwIBEwMTERBdZeoOYMA7Bl+RFYEbwB5oS3IA9D4/IFEL+E4nfQ6IDFLTgvAwQQI5ZmLRtSsINSuyA0uwlBUyQPMPWD20/AKo8ByP4DTJTfgRgUjB+gFoEc8R6amGDB+wu5mQsQQIxYmrdMUJ+zQTM6NzQEeKGO4UJqOzFADQMZ/A1qCSzBfQXi71ALfyM17sEAIIAY8fQiWKAYFgIwzIbWTv4HjbdfUAf8RPLhH1icojfoAQKIEU8bG9kRyF0aRiz6YP0k5C4LsmUY9TtAADEyEA+IVfufGEUAAQYABejinPr4dLEAAAAASUVORK5CYII=") no-repeat 0 0;
}

.modal-spinner {
  display: none;
  width: 64px;
  height: 64px;
  position: fixed;
  top: 50%;
  left: 50%;
  margin-right: -32px;
  margin-top: -32px;
  background: url("data:image/gif;base64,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") #111 no-repeat center center;
  -webkit-border-radius: 8px;
  -moz-border-radius: 8px;
  -o-border-radius: 8px;
  -ms-border-radius: 8px;
  border-radius: 8px;
}

		
</style>


	<!--Jquery Modal -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.modal.js"></script>
<?		
	// }
	
	?>

<!-- Google Analytics -->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-90443925-1', 'auto');
  ga('send', 'pageview');

</script>
	


<?=$this->lib->addons->sys->AutoSlide('300'); ?>
	
	
	
	
	
	<script type="text/javascript">

$(document).ready(function(){
	
	
	
	
	

	

	
	$('body').on('click', '#check_spot',	function() {
	
	
			var p_data = $("#forma :input").serialize();
			var fix = '0';
			
		
			
			$('#check_spot').hide();
			$('#myloader').show();


			
			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sys', 'get_reg_form', false, true); ?>",
			  data: p_data,
			  
			  async: false,
			  cache: false,
			  dataType: "html",
			  
			  success: function(data){
					
				
			
				
				if (data==2) {
					

					$("#input_01").css('border-color','red');
					
					$.mobile.loading( "hide" );
					
					$('#check_spot').show();
					$('#myloader').hide();
					
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					return;
				} 

				if (data!=2) {
					
					
					$("#input_01").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#common_submit').show();
					$('#myloader').hide();
				}
				
 
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$.mobile.loading( "hide" );
			  	}
				
				
				$('#booking_form').html(data);			
					
				
			$('#check_spot').show();
			$('#myloader').hide();	

				
					
				
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});
		
		});

		
	
	
	
					
$('body').on('click', '.language',	function() {
		
		

		var old_lang = '<?=$this->language();?>';
		var new_lang = $(this).attr('value');
		var url = '<?=$this->app->alias();?>'; 
		
		if(new_lang == '<?=$this->language();?>'){
			return;
		}


		var $this = $( this ),
			theme = $this.jqmData( "theme" ) || $.mobile.loader.prototype.options.theme,
			msgText = $this.jqmData( "msgtext" ) || $.mobile.loader.prototype.options.text,
			textVisible = $this.jqmData( "textvisible" ) || $.mobile.loader.prototype.options.textVisible,
			textonly = !!$this.jqmData( "textonly" );
			html = $this.jqmData( "html" ) || "";
			$.mobile.loading( "show", {
					text: msgText,
					textVisible: textVisible,
					theme: theme,
					// textonly: textonly,
					html: html
			});	
		
		

		var	p_data = 'url='+url+'&new_lang='+new_lang+'&old_lang='+old_lang;

		
		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'language', false, true); ?>',
			  data: p_data,
			  success: function(data){
					
				if (data) {
	
	
					document.getElementById("myLang").style.height = "0%";
					$(location).attr('href',data);
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$.mobile.loading( "hide" );
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
				  $.mobile.loading( "hide" );
			  }
			});	
			
		

	});
	
	
	
	
	
	
	

  if('<?=$this->lib->url->action();?>'=='read_more') {
	  

	<?
	if (!$this->app->alias()) {
	
	?>


$(document).ready(function(e){


		var width = $( window ).width();

			var fb_width = '400';
			var fb_height = '214';
		
		if (width < '441') {
			fb_width = '250';
			fb_height = '130';
		}
		// e.preventDefault();
		var html = 	'<div class="modal" id="ex1" style="display:none;">' +
					'<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTbilisiFreeTours%2F&tabs&width=500&height=214&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId&locale=<?=$this->app->language('fb_lang');?>" width="'+fb_width+'" height="'+fb_height+'" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" data-tabs="messages"></iframe>' +
					'</div>';
			
			setTimeout(function(){ 
				$(html).appendTo('body').modal();
			}, 4000);

});

<?
	}
?>

	}
  });

  
$(document).ready(function(){
  

<?

	$message = '';
	if($this->app->language() == 'en') {
		$message = 'Dear Guest! Tours are temporarily suspended. We apologize for the inconvenience and promise to return very soon :)';
	}
	
	if($this->app->language() == 'ru') {
		
		$message = 'Дорогой гость! Туры временно приостановлены. Просим прощения за неудобства и обещаем вернутсв очень скоро :)';
		
	}
	
	if($this->app->language() == 'tr') {
		
		$message = 'Sayın Misafir! Turlar geçici olarak askıya alındı. Bu rahatsızlık için özür dileriz, çok yakında geri döneceğimize söz veriyoruz :)';
		
	}

?>


		// alert('<?=$message;?>');

  
  
  
  $('#webTicker').webTicker({
	  speed: 45,
	  startEmpty:false,
	  
  });
  
  
  // $('#TpAr').onscroll = function() {AutoPosition()};
  function AutoPosition() {
					if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {

						$('#TpAr').css('background-color', 'red');
						// $('.overlayN  span').css('color', 'black');

						
					} else {

						// $('.overlayN  span').css('background-color', '');
						// $('.overlayN  span').css('color', 'black');
					}
				}
  
  var read_more = "<?=$this->lib->url->params('id');?>";
  
  



var mark = $('input[name="mark"]').val();
var PC = $('input[id="PC"]').val();



	if (mark !== '') {
		

			if(mark == 'contacts'){
				mark = 'con';
			}
			
			if(mark == 'venue'){
				mark = 'new_venue';
			}		
				
			if(PC == '1') {
				if (mark == 'con') {
					$('#'+mark).css('margin-top', '5%');
				} 
				if (mark == 'about') {
					$('#big_about').css('margin-top', '7%');
				}
				
				if (mark == 'new_venue') {
					$('#big_about').css('margin-top', '7%');
				}
				
				if (mark == 'book') {
					$('#big_about').css('margin-top', '5%');
				}
					
					
			}
			
		$('.closeAll').hide();
		$('#'+mark).show();

	}


	/*		
		var $this = $( this ),
			theme = $this.jqmData( "theme" ) || $.mobile.loader.prototype.options.theme,
			msgText = $this.jqmData( "msgtext" ) || $.mobile.loader.prototype.options.text,
			textVisible = "<?=$this->app->language('Loading...')?>",
			textonly = !!$this.jqmData( "textonly" );
			html = $this.jqmData( "html" ) || "";
			$.mobile.loading( "show", {
					text: msgText,
					textVisible: textVisible,
					theme: theme,
					// textonly: textonly,
					html: html
			});		
												
				setTimeout(
					  function() 
					  {	
	
						$.mobile.loading( "hide" );										
						$("#"+mark).slideDown("slow");
						
						
						$('body, html').animate(
						{
						scrollTop:$('#'+mark).offset().top
						},
							'slow'	
						)
							
							
							

				
				 }, 3000);													
																
																
				*/												
																
				

		
 
     
/*

if (mark == 'contacts') {
		
		var $this = $( this ),
			theme = $this.jqmData( "theme" ) || $.mobile.loader.prototype.options.theme,
			msgText = $this.jqmData( "msgtext" ) || $.mobile.loader.prototype.options.text,
			textVisible = "<?=$this->app->language('Loading...')?>",
			textonly = !!$this.jqmData( "textonly" );
			html = $this.jqmData( "html" ) || "";
			$.mobile.loading( "show", {
					text: msgText,
					textVisible: textVisible,
					theme: theme,
					// textonly: textonly,
					html: html
			});	
	setTimeout(
  function() 
  {	
							$.mobile.loading( "hide" );										

					$("#contacts").slideDown("slow");
					
					
					$('body, html').animate(
					{
					scrollTop:$('#contacts').offset().top
					},
				'slow'	
					)
	 }, 3000);		
	}
	 
	 
	*/ 
	 
	 
	 
	
 $('body').on('click', '#language',	function() {



		// var new_lang = $(this).attr('value');
		var new_lang = $( "#language option:selected" ).val();


		var url = window.location.href;  
		
		if(new_lang !== '<?=$this->language();?>'){


		
		
		

		var	p_data = 'url='+url+'&new_lang='+new_lang;

		
		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'language', false, true); ?>',
			  data: p_data,
			  async: false,
			  success: function(data){
					
				if (data) {
					
					$(location).attr('href',data);
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	
			
		}
	
	});
	
	
	
	// $(".menu-trigger_jq").click(function(){
		
		// $(".nav-menu").slideToggle(400, function(){
			// $(this).toggleClass("nav-expanded").css('display', '');
		// });
		
	// });
	
	
	// $("#myNav").click(function(){
		// alert('aaa')
		// $("#myNav").attr('style', 'height:100%')
			
		
		
	// });
	
	
	
	$('body').on('click', '#mass',	function() {
			
			
			
			$('#mass').hide();
			$('#mymassloader').show();
			
			var p_data = $(".message :input").serialize();

			
					
			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('tours', 'contacts', false, true); ?>",
			  data: p_data,
			  async: false,
			  success: function(data){
				if (data==1) {
					
					
					$.mobile.loading( "hide" );
					
					var email = $('input[name="email"]').val();
					var name = $('input[name="Mname"]').val();
					var a1 = "<?=$this->app->language('thank_you');?> :) ";
					var a2 = "<?=$this->app->language('try_to_answer');?>!";
					var answer = a1+name+'! '+a2;

					alert(answer);
					
					// var r = confirm(answer);
					// if (r == true) {
						// var url = "<?=$this->lib->url->url('tours', 'offers', false, true); ?>";
					// } else {
						// var url = "<?=$this->lib->url->url('tours', 'home', false, true); ?>";
						// $(location).attr('href',url);
					// }
						var url = "<?=$this->lib->url->url(); ?>";
						$(location).attr('href',url);
					
				
				
				} 

				if (data==2) {
					$("#Mname").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
					
				} else {
					
					$("#Mname").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
				
				} 

				if (data==3) {
					$("#Memail").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
					
				} else {
					$("#Memail").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
				
				} 
				
				if (data==4) {
					$("#Memail").val("");
					$("#Memail").css('border-color','red');
					$("#Memail").attr("placeholder","<?=$this->app->language('invaild_email');?>");
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
					
				} else {
					$("#Memail").attr("placeholder","<?=$this->app->language('email');?>");
					
					$('#mass').show();
					$('#mymassloader').hide();
				}
					
				
				if (data==5) {
					$("#Mtext").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
				} 

				if (data!=5) {
					
					$("#Mtext").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
				}
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$.mobile.loading( "hide" );
					
					$('#mass').show();
					$('#mymassloader').hide();
					
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});
		
		});

	
	
	
	$('body').on('click', '#submit',	function() {
	

			$('#submit').hide();
			$('#myloader').show();


			var p_data = $("#forma :input").serialize();
			var fix = '0';
			
			var number = $('#number').val();
			
			
			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('tours', 'tour_register', false, true); ?>",
			  data: p_data,
			  
			  async: false,
			  cache: false,
			  dataType: "html",
			  
			  success: function(data){
					
				if (data==1) {
					$.mobile.loading( "hide" );
					var email = $('input[name="email"]').val();
					var name = $('input[name="name"]').val();
					
					var message = '<?=$this->app->language("thank_you_for_registering");?> '+name+'!\n<?=$this->app->language('see_you_on_the_tour')?>.\n<?=$this->app->language('Tbilisi_Free_Tours');?>!';
					alert(message);

					var url = "<?=$this->lib->url->url(); ?>";
					$(location).attr('href',url);
					
					
				} 

				if (data==2) {
					$("#name").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").show();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
				} 

				if (data!=2) {
					$("#name").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 

				if (data==3) {
					
					

					$("#email").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				} 

				if (data!=3) {
					
					fix = '0';
					$("#email").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
				
				} 
				
				if (data==4) {
					
					
					$("#email").css('border-color','red');
					$("#email").val("")
					$("#email").attr("placeholder", "<?=$this->app->language('invaild_email');?>")
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				}
				
				if (data==5) {
					
					
					
					$("#country").css('border-color','red');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
				
				} 

				if (data!=5) {
					
					$("#country").css('border-color','#ccc');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
				}
				
				if (data==7) {
					

					
					$("#input_01").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				} 

				if (data!=7) {
					
					
					$("#input_01").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				}
				
				if (data==6) {
					
					alert('<?=$this->app->language('you_have_already_registered_for_this_tour');?>');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
					
					
				}
				
				
				if (data==9) {
					
					alert('<?=$this->app->language('you_can_not_be_registered_with_a_past_date');?>');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
										
				}
				
				
				if (data==10) {
					
					$("#find").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)

				} 

				if (data!=10) {
					$("#find").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 
				
				if (data==11) {
					
					$("#tour").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					

				} 

				if (data!=11) {
					$("#tour").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				}



				if (data==12) {
					$("#number").css('border-color','red');
					$("#number").css('color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").show();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
				} 

				if (data!=12) {
					$("#number").css('border-color','#ccc');
					$("#number").css('color','black');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 				
				
				else {
					
					
					// alert('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$.mobile.loading( "hide" );
			  	}
				
					
				
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});
		
		});

	
	
	
	
	
	
	
	/*	
	$('body').on('click', '#submit',	function() {
	

			$('#submit').hide();
			$('#myloader').show();


			var p_data = $("#forma :input").serialize();
			var fix = '0';
			
			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('tours', 'tour_register', false, true); ?>",
			  data: p_data,
			  
			  async: false,
			  cache: false,
			  dataType: "html",
			  
			  success: function(data){
					
				if (data==1) {
					$.mobile.loading( "hide" );
					var email = $('input[name="email"]').val();
					var name = $('input[name="name"]').val();
					
					var message = '<?=$this->app->language("thank_you_for_registering");?> '+name+'!\n<?=$this->app->language('see_you_on_the_tour')?>.\n<?=$this->app->language('Tbilisi_Free_Tours');?>!';
					alert(message);

					var url = "<?=$this->lib->url->url(); ?>";
					$(location).attr('href',url);
					
					
				} 

				if (data==2) {
					$("#name").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").show();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
				} 

				if (data!=2) {
					$("#name").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 

				if (data==3) {
					
					

					$("#email").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				} 

				if (data!=3) {
					
					fix = '0';
					$("#email").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
				
				} 
				
				if (data==4) {
					
					
					$("#email").css('border-color','red');
					$("#email").val("")
					$("#email").attr("placeholder", "<?=$this->app->language('invaild_email');?>")
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				}
				
				if (data==5) {
					
					
					
					$("#country").css('border-color','red');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
				
				} 

				if (data!=5) {
					
					$("#country").css('border-color','#ccc');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
				}
				
				if (data==7) {
					

					
					$("#input_01").css('border-color','red');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					
				} 

				if (data!=7) {
					
					
					$("#input_01").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				}
				
				if (data==6) {
					
					alert('<?=$this->app->language('you_have_already_registered_for_this_tour');?>');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
					
					
					
				}
				
				
				if (data==9) {
					
					alert('<?=$this->app->language('you_can_not_be_registered_with_a_past_date');?>');
					$.mobile.loading( "hide" );
				
					$('#submit').show();
					$('#myloader').hide();
										
				}
				
				
				if (data==10) {
					
					$("#find").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)

				} 

				if (data!=10) {
					$("#find").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 
				
				if (data==11) {
					
					$("#tour").css('border-color','red');
					$('#submit').show();
					$('#myloader').hide();
					
					$("#fix-booking").slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$('#fix-booking').offset().top
						},
					'slow'	
						)
					

				} 

				if (data!=11) {
					$("#tour").css('border-color','#ccc');
					$.mobile.loading( "hide" );
					
					$('#submit').show();
					$('#myloader').hide();
					
				} 
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$.mobile.loading( "hide" );
			  	}
				
					
				
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});
		
		});

			*/



	$('body').on('click', '.feedback',	function() {

	
	$(".clearfix span").css("text-decoration", "none");
	// $(".feedback").css("text-decoration", "underline");

	 if ( $("div").parents("#feedback").length !== 1 ) { 

		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'feedback', false, true); ?>',
			  async: false, 	
			  success: function(data){
					
				if (data) {
						$('#feedback').append(data);
					
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	

		}

		
	if($("#feedback").css('display') == 'none'){
			$("#feedback").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#feedback').offset().top
			},
		'slow'	
			)
		} else {
			$("#feedback").slideUp("slow");
		}
		$("#venue").hide();	
		// $("#tar").hide();	
		// $("#offers").hide();	
		// $("#contacts").hide();	
		// $("#book").hide();	
		
    });
   

	$('body').on('click', '.events',	function() {
		var url = '<?=$this->lib->url->url().$this->app->language('events_alias');?>';
		$( location ).attr("href", url);
		
	});
	
	
	$('body').on('click', '.contacts_header',	function() {
		
		$(".clearfix span").css("text-decoration", "none");
		// $(".contacts").css("text-decoration", "underline");

		$('.w3-content').show();
		$('#mtable').children().show();
		
		
		
	
	if($(".con").css('display') == 'none'){
		$(".con").show();	
			$(".con").slideDown("slow");
		} 
			
			$('body, html').animate(
			{
			scrollTop:$('.con').offset().top
			},
		'slow'	
			)
		// $("#venue").hide();	
		// $("#tar").hide();	
		// $("#offers").hide();	
		// $("#book").hide();	
		// $("#feedback").hide();
		document.getElementById("myNav").style.height = "0%";		
    });
	
	
	$('body').on('click', '#logo',	function() {
		$('.social_widgets').attr('id', 'TpAr');
		
			
			var isMobile = false; //initiate as false
			// device detection
			if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
				|| /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) {
					isMobile = true;
				}
				
				if (isMobile == false) { 

					$('#TpAr').css('position', 'absolute'); 
					$('#TpAr').css('top', '');
					$('#TpAr').css('left', '10px');
		
				} else {
					$('#TpAr').css('position', ' '); 
   					$('#TpAr').css('top', '');
					$('#TpAr').css('left', ' ');
				}
		
		
			
		
		
		
		
		
		$('.closeAll').show();
		window.scrollTo(0, 0);
		
	});
	
		
	$('body').on('click', '#book_tour_1',	function() {
		
			$('#tour').val('1').attr("selected","selected");;
		
		
			$("#book").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#book').offset().top
			},
		'slow'	
			)
		
	});
	
	
	$('body').on('click', '#book_tour_2',	function() {
		
			$('#tour').val('5').attr("selected","selected");;
		
		
			$("#book").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#book').offset().top
			},
		'slow'	
			)
		
	});
	
	
	
	$('body').on('click', '.book',	function() {

		$('.w3-content').show();
		$('#mtable').children().show();
	
		document.getElementById("myNav").style.height = "0%";
		$(".clearfix span").css("text-decoration", "none");
		// $(".clearfix .book").css("text-decoration", "underline");		
 
			
 

			$("#book").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#book').offset().top
			},
		'slow'	
			)
		
		$.mobile.loading( "hide" );
		
    });
		      
   
   $('body').on('click', '.about, .everybody',	function() {

	$(".clearfix span").css("text-decoration", "none");
	// $(".about").css("text-decoration", "underline");	
	

	$('.w3-content').show();
	$('#mtable').children().show();
			
 if ( $("div").parents("#tar").length !== 1 ) { 

		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'about', false, true); ?>',
			  async: false,
			  success: function(data){
					
				if (data) {
						$('#tar').append(data);
						document.getElementById("myNav").style.height = "0%";
					
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	

}

	
	
 
	if($("#about").css('display') == 'none'){
			$("#about").show();	
		}
			$("#big_about").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#big_about').offset().top
			},
		'slow'	
			)
		// $("#venue").hide();	
		// $("#offers").hide();	
		// $("#contacts").hide();	
		// $("#book").hide();	
		// $("#feedback").hide();
		document.getElementById("myNav").style.height = "0%";
    });
   
   
   $('body').on('click', '#tour_1b, .tour_1b',	function() {
		
		
		
			$(".clearfix span").css("text-decoration", "none");
	// $(".about").css("text-decoration", "underline");	
	

	$('.w3-content').show();
	$('#mtable').children().show();
			
 if ( $("div").parents("#tar").length !== 1 ) { 

		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'about', false, true); ?>',
			  async: false,
			  success: function(data){
					
				if (data) {
						$('#tar').append(data);
						document.getElementById("myNav").style.height = "0%";
					
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	

}
		
		
		
		$("#about").show();	

		$("#tour_2").hide();	
	   
		if($("#tour_1").css('display') == 'none'){
			$("#tour_1").show();	
			$("#tour_1").slideDown("slow");
		} 
			
			
			$('body, html').animate(
			{
			scrollTop:$('#tour_1').offset().top
			},
		'slow'	
			)
		
	   
	   
   });
   
   $('body').on('click', '#tour_2b, .tour_2b',	function() {
		
		
		
	$(".clearfix span").css("text-decoration", "none");
	// $(".about").css("text-decoration", "underline");	
	

	$('.w3-content').show();
	$('#mtable').children().show();
			
 if ( $("div").parents("#tar").length !== 1 ) { 

		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'about', false, true); ?>',
			  async: false,
			  success: function(data){
					
				if (data) {
						$('#tar').append(data);
						document.getElementById("myNav").style.height = "0%";
					
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	

}
		
		
		
		$("#about").show();	
		$("#tour_1").hide();	
	   
		if($("#tour_2").css('display') == 'none'){
			$("#tour_2").show();	
			$("#tour_2").slideDown("slow");
		} 
			
			
			$('body, html').animate(
			{
			scrollTop:$('#tour_2').offset().top
			},
		'slow'	
			)
		
	   
	   
   });
	   
	   
	   
	   
   $('body').on('click', '.offers',	function() {

		$(".clearfix span").css("text-decoration", "none");
		// $(".clearfix .offers").css("text-decoration", "underline");	

		
		$('.w3-content').show();
		$('#mtable').children().show();
		
		
 if ( $("div").parents("#offers").length !== 1 ) { 

		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'offers', false, true); ?>',
			  async: false,
			  success: function(data){
					
				if (data) {
						$('#offers').append(data);
						document.getElementById("myNav").style.height = "0%";
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	

}
		
		
 
	if($("#offers").css('display') == 'none'){
			$("#offers").show();	
			$("#offers").slideDown("slow");
		} 
			
			
			$('body, html').animate(
			{
			scrollTop:$('#offers').offset().top
			},
		'slow'	
			)
		// $("#venue").hide();	
		// $("#tar").hide();	
		// $("#contacts").hide();	
		// $("#book").hide();	
		// $("#feedback").hide();	
		document.getElementById("myNav").style.height = "0%";
    });
   
			
    
$('body').on('click', '#menuS',	function() {
	
if($("#myNav").css('display') == 'none'){
			// $('.overlayN  span').css('background-color', 'rgba(51, 51, 51, 0.5)');
			$('.overlayN  span').css('color', 'white');
			$('.overlay-contentN  a').css('color', 'white');
			$('#myNav').slideDown(1000);
			$('#menuS').hide(1000);
			
		} 
else {
			
			$('#menuS').show(700);
			$("#myNav").slideUp(1000);

}		
		
	
});


$('body').on('click', '.venue',	function() {

	$(".clearfix span").css("text-decoration", "none");
	// $(".venue").css("text-decoration", "underline");	
	
	
	$('.w3-content').show();
	$('#mtable').children().show();
		
		
	 if ( $("div").parents("#venue").length !== 1 ) { 
	 /*
		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'venue', false, true); ?>',
			  async: false, 	
			  success: function(data){
					
				if (data) {
						$('#venue').append(data);
						document.getElementById("myNav").style.height = "0%";
						$("#venue").show();	
						$("#venue").slideDown("slow");
					 
						
						
						$('body, html').animate(
						{
						scrollTop:$('#venue').offset().top
						},
					'slow'	
						)
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->app->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});
			
			*/	

		}
 
 
	if($("#new_venue").css('display') == 'none'){
			$("#new_venue").show();	
			$("#new_venue").slideDown("slow");
		} 
			
			
			$('body, html').animate(
			{
			scrollTop:$('#new_venue').offset().top
			},
		'slow'	
			)
			
		
		document.getElementById("myNav").style.height = "0%";	
    });
   

	
});
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
</script>






</head>


<body >
<span  itemscope itemtype="http://schema.org/LocalBusiness" >
<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/<?=$this->app->language('fb_lang')?>/sdk.js#xfbml=1&version=v2.7";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

</span>



<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5a0488a0bb0c3f433d4c8394/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
  
<div style="background-color: #0000ff1c!important;">


  
<!-- widget addon="__THIS__" -->

</div>





</body>
</html>