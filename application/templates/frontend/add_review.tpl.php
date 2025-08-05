<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0"/>
	<meta http-equiv="cache-control" content="no-cache">
	<meta http-equiv="pragma" content="no-cache">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">


	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	
	<!--Modal --------------------- -->
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.modal.css">

	<!-- dataTables --------------------- -->
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.dataTables.min.css">
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/select.dataTables.min.css">
	
	
	<!-- Date picker --------------------- -->
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/default.css" media="screen">
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/default.date.css"  media="screen">
	
	
		
<style>


.cl {
	border: 1px solid #4caf50;
	box-sizing: border-box;
    display: inline-block;
	// border: medium none;
    border-radius: 4px;
	font-size: 150%;
    background-color: white;
	color: #4caf50;
	margin: 8px 0;
    padding: 14px 20px;
    width: 100%;
    text-align: center;
	
}

.cl:hover {
    cursor: pointer;
}




.odd:hover {
    background-color: #c1c1c1;
}

.even:hover {
    background-color: #c1c1c1;
}

.show {
	border: 1px solid #4caf50;
	box-sizing: border-box;
    display: inline-block;
	// border: medium none;
    border-radius: 4px;
	font-size: 150%;
    background-color: white;
	color: #4caf50;
	margin: 8px 0;
    padding: 14px 20px;
    width: 100%;
    text-align: center;
	
}

.show:hover {
    cursor: pointer;
}


.hide {
	border: 1px solid #4caf50;
	box-sizing: border-box;
    display: inline-block;
	// border: medium none;
    border-radius: 4px;
	font-size: 150%;
    background-color: white;
	color: red;
	margin: 8px 0;
    padding: 14px 20px;
    width: 10%;
    text-align: center;
	
}

.hide:hover {
    cursor: pointer;
}

.sent {
	border: 1px solid black;
	box-sizing: border-box;
    display: inline-block;
	// border: medium none;
    border-radius: 4px;
	font-size: 150%;
    background-color: white;
	color: black;
	margin: 8px 0;
    padding: 14px 20px;
    width: 100%;
    text-align: center;
	
}


 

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
  
  
   <!--Jquery DataTable -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.dataTables.min.js"></script>
	
	
    <!--Jquery Modal -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.modal.js"></script>
	
   


	
	
	
		
	<script type="text/javascript">
$(document).ready(function(){
	 
 
    


	
	$('#myTable').DataTable();
			
		$('body').on('click', '.show',	function() {
			
			$('#add_review').show();
			$('.add').hide();
			
		});	
				
		$('body').on('click', '.hide',	function() {
			$('#add_review').hide();
			$('.add').show();
			
		});	
		
		
		$('body').on('click', '.send',	function() {
			
			
			$('.send').hide();
			$('.loader').show();
			
			var p_data = $("form").serialize();
							
			
  
			$.ajax({
			    type: "POST",
			    url: '<?=$this->lib->url->url('sysadmin', 'add_review', false, true); ?>',
			    data: p_data,
			    success: function(data){
			  		
			  	if (data) {
					
						
						if (data == 1) {
							$.ajax({
								type: "POST",
								url: '<?=$this->lib->url->url('sysadmin', 'review', false, true); ?>',
								data: '',
								success: function(data){
										
									$('#comment_list').html(' ');
									$('#comment_list').html('<?=$this->app->language('Loading...');?>');
									$('#comment_list').html(' ');
									$('#comment_list').append(data);
									$('#myTable').DataTable();
									$('.send').show();
									$('.loader').hide();	
									document.getElementById("myForm").reset();
									$.modal.close();
										
											
								}, 
								error: function(jqXHR, text, error){
								$('.error').html(error);
								}
							});
							$('#hide_'+get).hide();
						} 
			
						if (data == 2){
							$("#text").css('border-color','red');
							$('.send').show();
							$('.loader').hide();
						} 
						
						else {
							$("#text").css('border-color', '');
						}
							
							
							
						if (data == 3){
							$("#input_01").css('border-color','red');
							$('#send').html(' ');
							$('.send').show();
							$('.loader').hide();
							
							
						}else {
							$("#input_01").css('border-color', '');
						}
						
						if (data == 4){
							$("#name").css('border-color','red');
							$('#send').html(' ');
							$('.send').show();
							$('.loader').hide();
							
							
						} else {
							$("#name").css('border-color', '');
						}
						
						if (data == 5){
							$("#language").css('border-color','red');
							$('#send').html(' ');
							$('.send').show();
							$('.loader').hide();
							
							
						} else {
							$("#language").css('border-color', '');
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


<body>




    
<!-- widget addon="__THIS__" -->

</body>
</html>