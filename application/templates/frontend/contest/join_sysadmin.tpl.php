<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- Microdata markup added by Google Structured Data Markup Helper. -->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>

	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

	
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">	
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
  background: url("data:image/png;base64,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") no-repeat 0 0;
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


<!-- Include jQuery Mobile stylesheets -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.1.7.0.js"></script>
	<!--Include the jQuery library -->
  <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
<!--Include the jQuery Mobile library -->
  <script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
	
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.webticker.min.js"></script>
	

	
	<!--Jquery Modal -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.modal.js"></script>


	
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
	




  
	  



// $(document).ready(function(e){

		// var width = $( window ).width();

			// var fb_width = '400';
			// var fb_height = '214';
		
		// if (width < '441') {
			// fb_width = '250';
			// fb_height = '130';
		// }
		// // e.preventDefault();
		// var html = 	'<div class="modal" id="ex1" style="display:none;">' +
					// '<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTbilisiFreeTours%2F&tabs&width=500&height=214&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId&locale=<?=$this->app->language('fb_lang');?>" width="'+fb_width+'" height="'+fb_height+'" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" data-tabs="messages"></iframe>' +
					// '</div>';
			
			// setTimeout(function(){ 
				// $(html).appendTo('body').modal();
			// }, 4000);

// });




  
$(document).ready(function(){
  
  
  $('#webTicker').webTicker({
	  speed: 45,
	  startEmpty:false,
	  
  });
  
  
		
		
		$('body').on('click', '.Cmedia',	function(e) {
			e.preventDefault();
			e.stopPropagation();

			var b_id = $(this).attr('id');
			var inp_id = $(this).attr('id')+'_1';
			
			if($('#'+inp_id).val()=='1') {
				$('#'+inp_id).attr('value', '0');
				$('#'+b_id).css('background-color', '');
			} else {
				$('#'+inp_id).attr('value', '1');
				$('#'+b_id).css('background-color', '#ccc');
			}

			$('.prompt_box').hide(1000);
			$('#box_social_box').show(1000);
	
			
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
  
  
  					

$('body').on('click', '.language',	function() {
		
		

		var new_lang = $(this).attr('value');
		var url = window.location.href;  
		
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
		
		

		var	p_data = 'url='+url+'&new_lang='+new_lang;

		
		$.ajax({
			  type: "POST",
			  url: '<?=$this->lib->url->url('sys', 'language', false, true); ?>',
			  data: p_data,
			  success: function(data){
					
				if (data) {
					// alert(data);
					// return;
					document.getElementById("myLang").style.height = "0%";
					$(location).attr('href',data);
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->language('Something_wrong_please_try_again.');?>');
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
			  success: function(data){
					
				if (data) {
					
					$(location).attr('href',data);
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->language('Something_wrong_please_try_again.');?>');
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
	
	
	
	// Function that validates email address through a regular expression.
		function validateEmail(sEmail) {
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			if (filter.test(sEmail)) {
			return true;
			}
			else {
			return false;
			}
		}
	
	
	
function openFile(file) {
    var extension = file.substr( (file.lastIndexOf('.') +1) );
    switch(extension) {
        case 'jpg':
        case 'png':
        case 'gif':
            alert('was jpg png gif');  // There's was a typo in the example where
        break;                         // the alert ended with pdf instead of gif.
        case 'zip':
        case 'rar':
            alert('was zip rar');
        break;
        case 'pdf':
            alert('was pdf');
        break;
        default:
            alert('who knows');
    }
};


$('body').on('click', '#rules',	function(e) {
	var val = $('#rules').val();
	
	if (val=='0') {
		$('#deny').hide();
		$('#submit_1').show();
		 $('.tft_policy').css('color', '');
		 $('#rules').attr('value', '1');
	} else {
		$('#submit_1').hide();
		$('#deny').show();
		 $('#rules').attr('value', '0');
	}	
	
	
});

$('body').on('click', '#deny',	function(e) {
	
	$('.tft_policy').css('color', 'red');
	
	var name = $("#name").val();
    var email = $("#email").val();
    var title = $("#title").val();
    var review = $("#review").val();
    var TA = $("#TA_1").val();
    var GP = $("#GP_1").val();
    var FB = $("#FB_1").val();
    var captcha = grecaptcha.getResponse();
	var social = TA+'_'+GP+'_'+FB;
	
	
	if (name=='') {
			$('#name').css('border-color', 'red');
			$('#name').css('color', 'red');
			return;
		} else {
			$('#name').css('border-color', '');
			$('#name').css('color', '');
		}
		
		if (email=='') {
			$('#email').css('border-color', 'red');
			$('#email').css('color', 'red');
			return;
		} else {
			
			if (!validateEmail(email)) {

				$('#email').val('');
				document.getElementById("email").placeholder = "<?=$this->app->language('invaild_email');?>";
				
				$('#email').css('color', 'red');
				$('#email').css('border-color', 'red');
			
			return;	
				
			} else {
				
				$('#email').css('border-color', '');
				$('#email').css('color', '');
				
			} 
			
		}
		
		if (title=='') {
			$('#title').css('border-color', 'red');
			$('#title').css('color', 'red');
			
			
			return;
		} else {
			$('#title').css('border-color', '');
			$('#title').css('color', '');
		}
		
		
		
		
		
		
		
		
		
		if (review=='') {
			$('#review').attr('style', 'border-color:red!important');
			$('#review').css('color', 'red');
			
			
			return;
		} else {
			$('#review').css('border-color', '');
			$('#review').css('color', '');
		}
		
		
		
		if(social == '0_0_0') {
				// alert('empty');
			$('#social_box').css('color', 'red');
			$('#box_social_box').show(1000);
			return;
		} else {
			$('#social_box').css('color', '');
			$('#box_social_box').hide(1000);
		}
		
		
		
		
		
	var file = $('input[type=file]')[0].files[0];
		if (file) {
			// Check filr format		
			var extension = file['name'].substr( (file['name'].lastIndexOf('.') +1) );
			if (extension=='jpg') {
				$('#allowed_img_formats').css('color', '');
			} else if(extension=='png') {
				$('#allowed_img_formats').css('color', '');
			} else {
				$('#allowed_img_formats').css('color', 'red');
				
				return;
			}
			
			
			// Check filr size		
			var img_size = file.size / 1024;
			if(img_size>1000) {
				alert('<?=$this->app->language("max_img_siz");?> 1000 KB');
				
				return;
			}
			
		}
		
		
		if (captcha=='') {
			$('#captcha').show();
			
			
			return;
		} else {
			$('#captcha').hide();
		}
			
	
	
	
	
	
});

$('body').on('click', '#submit_1',	function(e) {
	
    e.preventDefault();
	$('#submit_1').hide();
	$('#loader').show();
	
	var formData = new FormData();
	
    var name = $("#name").val();
    var email = $("#email").val();
    var title = $("#title").val();
    var alias = $("#alias").val();
    var review = $("#review").val();
    var TA = $("#TA_1").val();
    var GP = $("#GP_1").val();
    var FB = $("#FB_1").val();
    var captcha = grecaptcha.getResponse();
	var social = TA+'_'+GP+'_'+FB;
	
	
	if (name=='') {
			$('#name').css('border-color', 'red');
			$('#name').css('color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#name").offset().top
			}, 500);
			
			return;
		} else {
			$('#name').css('border-color', '');
			$('#name').css('color', '');
		}
		
		if (email!=='') {
			
			if (!validateEmail(email)) {

				$('#email').val('');
				document.getElementById("email").placeholder = "<?=$this->app->language('invaild_email');?>";
				
				$('#email').css('color', 'red');
				$('#email').css('border-color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#email").offset().top
			}, 500);

			
			return;	
				
			} else {
				
				$('#email').css('border-color', '');
				$('#email').css('color', '');
				
			} 
			
		}
		
		if (title=='') {
			$('#title').css('border-color', 'red');
			$('#title').css('color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#title").offset().top
			}, 500);

			
			return;
		} else {
			$('#title').css('border-color', '');
			$('#title').css('color', '');
		}
		
		
		if (alias=='') {
			$('#alias').css('border-color', 'red');
			$('#alias').css('color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#title").offset().top
			}, 500);

			
			return;
		} else {
			$('#alias').css('border-color', '');
			$('#alias').css('color', '');
		}
		
		
		
		
		
		
		
		
		
		if (review=='') {
			$('#review').attr('style', 'border-color:red!important');
			$('#review').css('color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#review").offset().top
			}, 500);

			
			
			return;
		} else {
			$('#review').css('border-color', '');
			$('#review').css('color', '');
		}
		
		
		
		if(social == '0_0_0') {
				// alert('empty');
			$('#social_box').css('color', 'red');
			$('#box_social_box').show(1000);
			
			$('#loader').hide();
			$('#submit_1').show();
			
			$('html, body').animate({
				scrollTop: $("#social_box").offset().top
			}, 500);

			
			return;
		} else {
			$('#social_box').css('color', '');
			$('#box_social_box').hide(1000);
		}
		
		
		
		
		
	var file = $('input[type=file]')[0].files[0];
		if (file) {
			// Check filr format		
			var extension = file['name'].substr( (file['name'].lastIndexOf('.') +1) );
			if (extension=='jpg') {
				$('#allowed_img_formats').css('color', '');
			} else if(extension=='png') {
				$('#allowed_img_formats').css('color', '');
			} else {
				$('#allowed_img_formats').css('color', 'red');
				
				$('#loader').hide();
				$('#submit_1').show();
				return;
			}
			
			
			// Check filr size		
			var img_size = file.size / 1024;
			if(img_size>1000) {
				alert('<?=$this->app->language("max_img_siz");?> 1000 KB');
				
				$('#loader').hide();
				$('#submit_1').show();
				return;
			}
			
		}
		
		
		if (captcha=='') {
			$('#captcha').show();
			
			$('#loader').hide();
			$('#submit_1').show();
			
			return;
		} else {
			$('#captcha').hide();
		}
			
        
	
	review = review.replace(/\n/g, 'b_l');
	
	
	formData.append('name', name);
	formData.append('email', email);
	formData.append('title', title);
	formData.append('review', review);
	formData.append('social', social);
	formData.append('captcha', captcha);
	formData.append('alias', alias);
	formData.append('my-file', $('input[type=file]')[0].files[0]); 

    $.ajax({

	  url: '<?=$this->lib->url->url('sysadmin', 'join', false, true); ?>',
      type: "POST",
	  data: formData,
	  cache: false,
	  dataType: 'json',
	  processData: false, // Don't process the files
	  contentType: false, // Set content type to false as jQuery will tell the server its a query string request
/*
      data: {
        name: name,
        email: email,
        message: message,
        review: review,

        //THIS WILL TELL THE FORM IF THE USER IS CAPTCHA VERIFIED.
        captcha: grecaptcha.getResponse()

      },
*/
      success: function(data) {
			$('#loader').hide();
				$('#submit_1').show();

		if(data==1) {
			alert('Done')
			location.reload();

		} 

		
		
		if (data==2) {
			$('#name').css('border-color', 'red');
			$('#name').css('color', 'red');
		} else {
			$('#name').css('border-color', '');
			$('#name').css('color', '');
		}
		
		if (data==3) {
			$('#email').css('border-color', 'red');
			$('#email').css('color', 'red');
		} else {
			$('#email').css('border-color', '');
			$('#email').css('color', '');
		}
		
		if (data==31) {
			$('#email').val('');
				document.getElementById("email").placeholder = "<?=$this->app->language('invaild_email');?>";
				
				$('#email').css('color', 'red');
				$('#email').css('border-color', 'red');
			
			$('#loader').hide();
			$('#submit_1').show();
		} else {
			$('#email').css('border-color', '');
			$('#email').css('color', '');
		}	
		
		if (data==4) {
			$('#title').css('border-color', 'red');
			$('#title').css('color', 'red');
		} else {
			$('#title').css('border-color', '');
			$('#title').css('color', '');
		}
		
		if (data==5) {
			$('#review').attr('style', 'border-color:red!important');
			$('#review').css('color', 'red');
		} else {
			$('#review').css('border-color', '');
			$('#review').css('color', '');
		}
		
		
		if (data==6) {
			$('#allowed_img_formats').css('color', 'red');
				
				$('#loader').hide();
				$('#submit_1').show();
		} else {
			$('#allowed_img_formats').css('color', '');
		}
		
		if (data==7) {
			$('#captcha').show();
		} else {
			$('#captcha').hide();
		}
		
		if (data==8) {
			alert('<?=$this->app->language('you_have_already_registered_with_email');?> '+email+'\n');
		}


		if (data==9) {
			$('#alias').attr('style', 'border-color:red!important');
			$('#alias').css('color', 'red');
		} else {
			$('#alias').css('border-color', '');
			$('#alias').css('color', '');
		}		
		
		
		if (data==10) {
			alert('Alias "'+alias+'" Exists ');
			
			$('#loader').hide();
			$('#submit_1').show();
			
		} 
        
			$('#loader').hide();
			$('#submit_1').show();

      }

    })

  });	


	
$('body').on('click', '.join_input,#review',	function() {
	
	
	
	var select = $(this).attr('id');
	$('#box_social_box').hide(1000);
	$('.prompt_box').hide(1000);
	$('#box_'+select).show(1000);
	
	// alert(select)
	
});
	
	
    
$('body').on('click', '#menuS',	function() {
	
if($("#myNav").css('display') == 'none'){
			$('.overlayN  span').css('background-color', 'rgba(51, 51, 51, 0.5)');
			$('.overlayN  span').css('color', 'white');
			$('#myNav').slideDown(1000);
		} 
else {
			
				$("#myNav").slideUp(1000);

}		
		
	
});



			

});



						
			
	
	
	
	
	
	
	
	
	
	
	
	
	
	
</script>



	<script src='https://www.google.com/recaptcha/api.js'></script>


</head>


<body>

<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/<?=$this->app->language('fb_lang');?>/sdk.js#xfbml=1&version=v2.7";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>



<span  itemscope itemtype="http://schema.org/LocalBusiness" >




    
<!-- widget addon="__THIS__" -->
</span>
</body>
</html>