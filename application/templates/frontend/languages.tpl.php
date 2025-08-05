<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- Microdata markup added by Google Structured Data Markup Helper. -->
<html  xmlns="http://www.w3.org/1999/xhtml">
<head>

<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>

	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

	
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
	
	<!-- DataTable --------------------- -->
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/select.dataTables.min.css">
	
	<!--Sweetalert Modal Style --------------------- -->
	<link href="<?=$this->app->theme_url()?>css/boot/sweetalert.css" rel="stylesheet" media="screen">	
	
		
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
	
		<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.dataTables.min.js"></script>

	
	<!-- Sweetalert  Modal -->
		<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/sweetalert.min.js"></script>


	
	
	<script type="text/javascript">


  
$(document).ready(function(){
  
  
  $('#webTicker').webTicker({
	  speed: 45,
	  startEmpty:false,
	  
  });
  



			
	$('body').on('change', '#choose_lang',	function(e) {
			e.preventDefault();
			
			$('#text').val('');
			$('#content').html('');
			
			$('#mass').show(500);
			$('#mymassloader').hide(500);
			
			var action = $('#choose_lang option:selected').attr('value');
			
			
			$('.hidden').show();

		});

	$('body').on('click', '.confirm',	function(e) {
		
		// swal.disableButtons();
		
		$('.sa-error-container, .sa-input-error').hide();
		var type = $('.type').val();
		if (type == '1') {
			var value = $(this).attr('value');
			
			var id_lang = $('#id_lang_text').val();
			var text = $('#textarea').val();
			var target_lang = 'en';
			
			var url = "<?=$this->lib->url->url('sysadmin', 'add_language', false, true); ?>";
			var p_data = 'id_lang='+id_lang+'&text='+text;
		
		} else {
			// alert('0');
			var action_lang = $('#choose_lang option:selected').attr('value');
			var id_lang = $('#id_lang').val();
			var text = $('#textarea').val();
		
			var p_data = 'id_lang='+id_lang+'&action_lang='+action_lang+'&text='+text;
			var url = "<?=$this->lib->url->url('sysadmin', 'edit_language', false, true); ?>";
		}
		
		
				$.ajax({
				  type: "POST",
				  url: url,
				  data: p_data,
				  // async: false,
				  success: function(data){
					if (data == '1') {
						
						swal("Good job!", "", "success");
						setTimeout(function(){
							swal.close();
						}, 1500);
						
						if(type == '1') {
							var p_data = 'choose_lang=en&text='+text;
							
						} else {
							
							var p_data = $("form").serialize();
						
						}

						// alert(p_data);
								
						$.ajax({
						  type: "POST",
						  url: "<?=$this->lib->url->url('sysadmin', 'get_lang', false, true); ?>",
						  data: p_data,
						  async: false,
						  success: function(data){
							if (data) {
								// location.reload();

									
									
									$("#content").html(data);
									$('#myTable').DataTable();
								
								 
					
							} 
						
						  }, 
						  error: function(jqXHR, text, error){
							$('.error').html(error);
						  }
						});
						
						
						
					} 

					if (data==2) {
						swal.showInputError("Please fill ՙword/text՚ field!");
						swal.enableButtons();
						
						$('.sa-error-container, .sa-input-error').show(1200);
					} 
					
					if (data==3) {
						swal.showInputError("Please fill ՙword id՚ field!");
						swal.enableButtons();
						
						$('.sa-error-container, .sa-input-error').show(1200);
					} 
					
					if (data==4) {
						swal.showInputError("Word id ՙ"+ id_lang +"՚ exists! Please add another ՙword id՚ or edit the existing one!");
						swal.enableButtons();
						
						$('.sa-error-container, .sa-input-error').show(1200);
					} 
		
				
				  }, 
				  error: function(jqXHR, text, error){
					$('.error').html(error);
				  }
				});
				 
		
		
			
	});

	
			
	$('body').on('click', '.add',	function(e) {

			var value = $(this).attr('value');
			
			var id_lang = $('#id_lang').text();
			var text = $('#textarea').text();
			var target_lang = 'en';
			
			
			swal({
			  title: 'Add',
			  text: text+'<br /><br /><input type="hidden" name="type" class="type" value="1" /><textarea style="margin: 0px; width: 448px; height: 50px;" id="id_lang_text" name="id_lang_text" placeholder="word id" ></textarea><br /><br /><textarea style="margin: 0px; width: 448px; height: 159px;" name="text" id="textarea" placeholder="word/text" ></textarea>',
			  type: "info",
			  html: true,
			  showCancelButton: true,
			  closeOnConfirm: false,
			  // showLoaderOnConfirm: true,
			},
			function(){
			 
						
				 
			});
				
			
		});
		
		
		
	$('body').on('click', '.edit',	function(e) {

			var value = $(this).attr('value');
			
			var id_lang = $('#id_'+value).text();
			var text = $('#text_'+value).text();
			var target_lang = $('#target_'+value).text();
			var action_lang = $('#choose_lang option:selected').text();
			
			
			swal({
			  title: 'Translate to '+action_lang,
			  text: text+'<br /><br /><input type="hidden" name="type" class="type" value="0" /><textarea style="margin: 0px; width: 448px; height: 159px;" name="text" id="textarea" placeholder="word/text" ></textarea><input type="hidden" name="main_data" id="id_lang" value="'+id_lang+'" />',
			  type: "info",
			  html: true,
			  showCancelButton: true,
			  closeOnConfirm: false,
			  // showLoaderOnConfirm: true,
			},
			function(){
			 
						
				 
			});
				
			
		});

		
	
	
	
	$('body').on('click', '#mass',	function() {
			
			
			$('#mass').hide(500);
			$('#mymassloader').show(500);
			
			var p_data = $("form").serialize();

			// alert(p_data);
					
			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sysadmin', 'get_lang', false, true); ?>",
			  data: p_data,
			  async: false,
			  success: function(data){
				if (data) {
					// location.reload();

					if (data==2) {
						$("#text").css('border-color','red');
						$.mobile.loading( "hide" );
						
						$('#mass').show(500);
						$('#mymassloader').hide(500);
						$("#content").html('');
						
					} else {
						
						$('#mass').show(500);
						$('#mymassloader').hide(500);
						$("#text").css('border-color','');
						
						$("#content").html(data);
						$('#myTable').DataTable();
					
					} 
		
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



    
<!-- widget addon="__THIS__" -->
</span>
</body>
</html>