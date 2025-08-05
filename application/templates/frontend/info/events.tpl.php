<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>

	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

	
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
		
<style>

.fb-page, .fb-page iframe[style], .fb-page span {
    width: 100% !important;
}

#venue, #tar, #contacts, #feedback, #offers, #book, .read_more {
	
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

@media screen and (max-width: 1324px) {
	
	
	.img_box{
		width: 38%!important;
		
	}
	
}	

@media screen and (max-width: 924px) {
	
	
	.img_box{
		width: 100%!important;
		
	}
	
	.text_div{
		margin-left: 0%!important;
		text-align: center!important;
	}
	
	.text_box{
		display: none!important;
	}
	
	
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
</style>



<!-- Include jQuery Mobile stylesheets -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.1.7.0.js"></script>
	<!--Include the jQuery library -->
  <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
<!--Include the jQuery Mobile library -->
  <script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
	
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.webticker.min.js"></script>
	


<?=$this->lib->addons->sys->AutoSlide('12');
    
 ?>
	
	
	<script type="text/javascript">
	


$(document).ready(function(){


	    
$('body').on('click', '#menuS',	function() {
	
if($("#myNav").css('display') == 'none'){
			$('.overlayN  span').css('background-color', 'rgba(51, 51, 51, 0.5)');
			$('.overlayN  a').css('color', 'white');
			$('#myNav').slideDown(1000);
		} 
else {
			
				$('.overlayN  a').css('color', '#38c');
				$("#myNav").slideUp(1000);

}		
		
	
});


	
	$('body').on('click', '.language',	function() {
		
	
		var search = $('#search').val();
// alert(search)
		var new_lang = $(this).attr('value');
		var url = window.location.href;  
		
		if(new_lang == '<?=$this->language();?>'){
			return;
		}
		
		
		

		var	p_data = 'url='+url+'&new_lang='+new_lang;

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sys', 'language', false, true); ?>",
			  data: p_data+'&search='+search+'&events=true',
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
			
		
	
	});



	
	function ChangeUrl(page, url) {
        if (typeof (history.pushState) != "undefined") {
            var obj = { Page: page, Url: url };
            history.pushState(obj, obj.Page, obj.Url);
        } else {
            alert("Browser does not support HTML5.");
        }
    }
	
	
	


  $('body').on('keyup', '#search',	function(e) {
	  var search = $('#search').val(),
	  url = window.location.href;
	  var n = url.search('<?=$this->app->language('vents');?>');
	  if(n === -1){
		 
		var slash = '/';
	  } else {
		var slash = '';
	  }
		

		var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname+ slash + '?search/'+search;
          window.history.pushState({path:newurl},'',newurl);
// alert(par)

		
	  
		// ChangeUrl(search, srh);
  });
	
	
	
	$('body').on('click', '#search_button',	function() {
  
		var search = $('#search').val();


		var num = $('#num').val();
		
		var	p_data = 'search='+search+'&num='+num;

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'events', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {

	// var separator = (window.location.href.indexOf("?")===-1)?"?":"&";
// window.location.href = window.location.href + separator + "ts=true";
					

				
					

					
					$('.event_content').html(data);
					
		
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
			
		
	
	});
	
	$('body').on('click', '.pagination_val',	function() {
		

		var pagination_val = $(this).attr('value'),
		old_pagination_val = $('#old_pagination_val').attr('value');
		// alert(old_pagination_val)
		if(pagination_val=='next') {

			var active = $('.active').attr('value')*1;
			pagination_val = active + 1;
						
		}
			
		
		if(pagination_val=='previous') {
			
			var active = $('.active').attr('value')*1;
			pagination_val = active - 1;
			
		}
		
		var search = $('#search').val();
		var num = $('#num').val();
		
		var	p_data = 'search='+search+'&num='+num+'&pagination_val='+pagination_val+'&old_pagination_val='+old_pagination_val;

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'events', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					$('.event_content').html(data);
					window.scrollTo(0, 0);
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
			
		
	
	});
	

  
	
});
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
</script>






</head>


<body>
<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v2.7";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>



    
<!-- widget addon="__THIS__" -->

</body>
</html>