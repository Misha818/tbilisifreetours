<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- Microdata markup added by Google Structured Data Markup Helper. -->
<html  xmlns="http://www.w3.org/1999/xhtml">
<head>

<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>



<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	
		
<style>



.fa {
 padding: 30px 20px;
    font-size: 30px;
    width: 50px;
    text-align: center;
    text-decoration: none;
    margin: auto;
    width: 100%;
    border: 3px solid white;
}

.fa:hover {
    opacity: 0.7;
}

.fa-facebook {
  background: #3B5998;
  color: white;
}

.fa-tripadvisor {
  background: #00af86;
  color: white;
}

.fa-google {
  background: #dd4b39;
  color: white;
}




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
	
	
	


	
	
	
	
	
	<script type="text/javascript">

$(document).ready(function(){
	
	
	
	
					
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
	
	
	
	
	
	
	

	
  });

  
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
</script>






</head>


<body style="overflow-x: hidden!important;" >
<span  itemscope itemtype="http://schema.org/LocalBusiness" >
<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/<?=$this->app->language('fb_lang')?>/sdk.js#xfbml=1&version=v2.7";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>



    
<!-- widget addon="__THIS__" -->
</span>
</body>
</html>