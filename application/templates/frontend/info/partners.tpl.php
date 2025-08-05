<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>



	
	<?=$this->lib->addons->sys->meta_tags($this->id(), $this->lib->url->action(), $this->lib->url->params('id')); ?>


	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	
<?
	if($this->id()=='sysadmin') {
?>
		
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/select.dataTables.min.css">
<?	
	}	
?>	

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








#tar {
	
	 border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 10px 10px 15px #888888;
    box-sizing: border-box;
    display: inline-block;
    margin: 8px 13%;
    padding: 12px 20px;
    width: 75%;
}

.tar {
	
	 border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 10px 10px 15px #888888;
    box-sizing: border-box;
    display: inline-block;
    margin: 8px 13%;
    padding: 12px 20px;
    width: 75%;
}

		.content{
			
			width: 80%;
			padding: 12px 20px;
			margin: 8px 10%;
			display: inline-block;
			border: 1px solid #ccc;
			border-radius: 4px;
			box-sizing: border-box;
			box-shadow: 10px 10px 15px #888888;
		}
		
		.loader{
		position:relative;
		}

		.spinningSquaresG{
		position:absolute;
		top:0;
		background-color:#84BFE0;
		width:17px;
		height:17px;
		-moz-animation-name:bounce_spinningSquaresG;
		-moz-animation-duration:1.8s;
		-moz-animation-iteration-count:infinite;
		-moz-animation-direction:linear;
		-moz-transform:scale(.3);
		-webkit-animation-name:bounce_spinningSquaresG;
		-webkit-animation-duration:1.8s;
		-webkit-animation-iteration-count:infinite;
		-webkit-animation-direction:linear;
		-webkit-transform:scale(.3);
		-ms-animation-name:bounce_spinningSquaresG;
		-ms-animation-duration:1.8s;
		-ms-animation-iteration-count:infinite;
		-ms-animation-direction:linear;
		-ms-transform:scale(.3);
		-o-animation-name:bounce_spinningSquaresG;
		-o-animation-duration:1.8s;
		-o-animation-iteration-count:infinite;
		-o-animation-direction:linear;
		-o-transform:scale(.3);
		animation-name:bounce_spinningSquaresG;
		animation-duration:1.8s;
		animation-iteration-count:infinite;
		animation-direction:linear;
		transform:scale(.3);
		}

		#spinningSquaresG_1{
		left:0;
		-moz-animation-delay:0.72s;
		-webkit-animation-delay:0.72s;
		-ms-animation-delay:0.72s;
		-o-animation-delay:0.72s;
		animation-delay:0.72s;
		}

		#spinningSquaresG_2{
		left:18px;
		-moz-animation-delay:0.9s;
		-webkit-animation-delay:0.9s;
		-ms-animation-delay:0.9s;
		-o-animation-delay:0.9s;
		animation-delay:0.9s;
		}

		#spinningSquaresG_3{
		left:35px;
		-moz-animation-delay:1.08s;
		-webkit-animation-delay:1.08s;
		-ms-animation-delay:1.08s;
		-o-animation-delay:1.08s;
		animation-delay:1.08s;
		}

		#spinningSquaresG_4{
		left:53px;
		-moz-animation-delay:1.26s;
		-webkit-animation-delay:1.26s;
		-ms-animation-delay:1.26s;
		-o-animation-delay:1.26s;
		animation-delay:1.26s;
		}

		#spinningSquaresG_5{
		left:70px;
		-moz-animation-delay:1.44s;
		-webkit-animation-delay:1.44s;
		-ms-animation-delay:1.44s;
		-o-animation-delay:1.44s;
		animation-delay:1.44s;
		}

		#spinningSquaresG_6{
		left:88px;
		-moz-animation-delay:1.62s;
		-webkit-animation-delay:1.62s;
		-ms-animation-delay:1.62s;
		-o-animation-delay:1.62s;
		animation-delay:1.62s;
		}

		#spinningSquaresG_7{
		left:105px;
		-moz-animation-delay:1.8s;
		-webkit-animation-delay:1.8s;
		-ms-animation-delay:1.8s;
		-o-animation-delay:1.8s;
		animation-delay:1.8s;
		}

		#spinningSquaresG_8{
		left:123px;
		-moz-animation-delay:1.98s;
		-webkit-animation-delay:1.98s;
		-ms-animation-delay:1.98s;
		-o-animation-delay:1.98s;
		animation-delay:1.98s;
		}

		@-moz-keyframes bounce_spinningSquaresG{
		0%{
		-moz-transform:scale(1);
		background-color:#84BFE0;
		}

		100%{
		-moz-transform:scale(.3) rotate(90deg);
		background-color:#FFFFFF;
		}

		}

		@-webkit-keyframes bounce_spinningSquaresG{
		0%{
		-webkit-transform:scale(1);
		background-color:#84BFE0;
		}

		100%{
		-webkit-transform:scale(.3) rotate(90deg);
		background-color:#FFFFFF;
		}

		}

		@-ms-keyframes bounce_spinningSquaresG{
		0%{
		-ms-transform:scale(1);
		background-color:#84BFE0;
		}

		100%{
		-ms-transform:scale(.3) rotate(90deg);
		background-color:#FFFFFF;
		}

		}

		@-o-keyframes bounce_spinningSquaresG{
		0%{
		-o-transform:scale(1);
		background-color:#84BFE0;
		}

		100%{
		-o-transform:scale(.3) rotate(90deg);
		background-color:#FFFFFF;
		}

		}

		@keyframes bounce_spinningSquaresG{
		0%{
		transform:scale(1);
		background-color:#84BFE0;
		}

		100%{
		transform:scale(.3) rotate(90deg);
		background-color:#FFFFFF;
		}

		}

		
::-webkit-input-placeholder {
   font-style: italic;
}
:-moz-placeholder {
   font-style: italic;  
}
::-moz-placeholder {
   font-style: italic;  
}
:-ms-input-placeholder {  
   font-style: italic; 
}
		
	</style>	
	
<style>
#submit:hover {background-color:#45a049; cursor:pointer }
#submit {
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    display: inline-block;
    margin: 8px 0;
    padding: 12px 20px;

	font-family: inherit;
    font-size: inherit;
    line-height: inherit;
	color: inherit;
	
	 background-color: #4caf50;
    border: medium none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    margin: 8px 0;
    padding: 14px 20px;
    width: 98%;
	text-align: center;
}




.mySlides {display:none}
.w3-left, .w3-right, .w3-badge {cursor:pointer}
.w3-badge {height:13px;width:13px;padding:0}
</style>

<style>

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


ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background-color: transparent;
	font-family: 'Times New Roman', Times, serif;
    font-size: 300%; 
}

li {
    float: right;
    <!-- border-right:1px solid #bbb; -->
}

li:last-child {
    border-right: none;
}

li a {
    text-decoration: none;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
	font: italic bold 12px/30px Georgia, serif;
	font-size: 65%;
}

.free {
    text-decoration: none;
    display: block;
    color: black;
    text-align: center;
    padding: 14px 16px;
	font: italic bold 12px/30px Georgia, serif;
	font-size: 65%;
}


.active {
    background-color: transparent;
}


#header {
    background-color: transparent;
    color: black;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 150px;
    padding: 0;
    margin: 0;
	z-index: 3;
	float:left;
}


#freeHheader {
    background-color: transparent;
    color: black;
    position: relative;
    top: 0;
    left: 0;
    width: 100%;
    height: 150px;
    padding: 0;
    margin: 0;
	z-index: 3;
	float:left;
}

#header #header-content #free-header-content #freeHheader{
    margin: 10px;
}

#panel, #flip {
    padding: 5px;
    text-align: center;
    background-color: white;
    border: solid 1px #c3c3c3;
}

#panel {
    padding: 50px;
    display: none;

	margin-bottom: -35px;

}


.descript{text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;}

.tooltip{
    display: inline;
    position: relative;
}

.tooltip:hover:after{
    background: #333;
    background: rgba(0,0,0,.8);
    border-radius: 5px;
    bottom: 62px;
    color: #fff;
    content: attr(title);
    right: 50%;
    padding: 10px 10px;
    position: absolute;
    z-index: 98;
    width: 100px;
	right: -30px;
}


.oval_hover:hover{
	cursor:pointer;
	opacity: 0.5;
	filter: Alpha(opacity=50); /* IE8 and earlier */
}

.voting{
	color:blue;
}
.read_more_show{
	color:blue;
}

.read_more_show:hover{
	cursor:pointer;
	text-decoration: underline;
}
.voting:hover{
	cursor:pointer;
	text-decoration: underline;
}
	
.name_text{
	font-size: 140%;
    // font-weight: 900;
    opacity: 0.9;
	filter: Alpha(opacity=50); /* IE8 and earlier */
    // color: #4f2827;
}

.title_text{
	font-size: 200%;
    font-weight: 900;
    opacity: 0.9;
	filter: Alpha(opacity=50); /* IE8 and earlier */
    color: #4CAF50;
}





/*
@media screen and (max-width: 325px) {
	
	
	.oval{
		width: 200px;
		height: 200px;
		line-height: 400%;
	}
	
	.show_name_title {
		display: none;
	}
	.vote_for {
		display: none;
	}
		
} 
	
@media screen and (min-width: 325px) {
	.hidden_name_title{
		display: none;
	}	
}	

	*/

	
	
	
	


@media screen and (min-width: 551px) {
	
	
	
	.show_name_title {
		display: true;
	}
	.vote_for {
		display: true;
	}
	
	.hidden_name_title{
		display: none;
	}
	
	
}


@media screen and (max-width: 550px) {
	
	.vote_alert_box{
		width: 100%;
	}
	
	.td_oval{
		display: block;
		margin: auto;
		padding: 10%;
	}
	
	.oval{
		width: 200px;
		height: 200px;
		line-height: 400%;
		margin: auto;
		display: block;
	}
	
	.show_name_title {
		display: none;
	}
	.vote_for {
		display: none;
	}
	
	.hidden_name_title{
		display: true;
	}		
} 
	
	
@media screen and (max-width: 382px) {

	.vote_alert_box{
		width: 100%;
	}
	

	.td_oval{
		display: block;
		margin: auto;
		padding: 2%;
	}
	
	.oval{
		width: 150px;
		height: 150px;
		line-height: 300%;
		margin: auto;
		display: block;
	}
	
	.show_name_title {
		display: none;
	}
	.vote_for {
		display: none;
	}
	
	// .hidden_name_title{
		// display: true;
	// }		
}

	
@media screen and (max-width: 261px) {
	
	.vote_alert_box{
		width: 100%;
	}
	
	.td_oval{
		display: block;
		margin: auto;
		padding: 2%;
	}
	
	.oval{
		width: 100px;
		height: 100px;
		line-height: 200%;
		margin: auto;
		display: block;
	}
	
	.show_name_title {
		display: none;
	}
	.vote_for {
		display: none;
	}
	
	.hidden_name_title{
		display: true;
	}		
}



</style>
	
	



	<!-- Include jQuery Mobile stylesheets -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.1.7.0.js"></script>
	<!--Include the jQuery library -->
	<script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
  
	<!--Include the jQuery Mobile library -->
  <script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>

  <script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.webticker.min.js"></script>
	
  
	
<?
	if($this->id()=='sysadmin') {
?>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.dataTables.min.js"></script>
<?
	}
?>
	





	
		
	<script type="text/javascript">
$(document).ready(function(){
	
 
  $('#webTicker').webTicker({
	  speed: 45,
	  startEmpty:false,
	  
  }); 
 	
 
    

<? if($this->id=='sysadmin') {?>
	
	
	$('#myTableSys').DataTable(
	
		{
			"order": [[ 0, "desc" ]]
		} 
	);
	
<?	
}
	?>
	$('body').on('click', '.read_more_show',	function() {
		
		 $(".review").hide(1000);
		 
		if($('.show_'+$(this).attr('value')).css('display') == 'none')
{
		 $('.show_'+$(this).attr('value')).show(1000);

} 
		 
		 
		
	});
	
	
	$('body').on('click', '#search_button',	function(e) {
	
		e.preventDefault();
	});
	
	
	$('body').on('click', '#mass',	function() {
		

		var type = $('#type').attr('value');
		
		if (type == '') {
			$("#type").css('border-color','red');
			return;
		}
		
		

		
		var	p_data = $('form').serialize(); 


		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'add_info_type', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data ) {
					if (data == 1) {
						alert('Done');
						$('#type').attr('value', '');
						location.reload();
					} else if (data == 2) {
						$("#type").css('border-color','red');
					} 
					
					else {
						alert('Something_wrong_please_try_again');
					}
						
					
					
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


	$('body').on('click', '#submit_q',	function() {
		
		
		var text = $('#text').attr('value');
		if (text == '') {
			$("#text").css('border-color','red');
			return;
		}

		var type = $('#type').attr('value');
		if (type == '') {
			$("#type").css('border-color','red');
			return;
		}
		
		

		var	p_data = $('form').serialize(); 


		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'add_info_q', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data ) {
					if (data == 1) {
						location.href = "<?=$this->lib->url->url('info', 'questions', false, true);?>";
					} 

					if (data == 2) {
						$("#text").css('border-color','red');
					} else {
						$("#text").css('border-color', '');
					}
						

					if (data == 3) {
						$("#type").css('border-color','red');
					} else {
						$("#type").css('border-color', '');
					}
					
					
					
						
					
					
				}
					
				
				else {
					alert('Something_wrong_please_try_again');
			  	}
			  }, 
			  error: function(jqXHR, text, error){
				$('.error').html(error);
			  }
			});	
			
		
	
	});


	$("form#data").submit(function(){
		
		
		// var text = $('#text').attr('text');
		// if (text == '') {
			// $("#text").css('border-color','red');
			// return;
		// }

		// var id_q = $('#id_q').attr('value');
		// if (id_q == '') {
			
			// return;
		// }
		
		
	  var formData = new FormData($(this)[0]);
		// var	p_data = $('form').serialize(); 
// alert(p_data);
		
		$.ajax({
			  url: "<?=$this->lib->url->url('info', 'add_info_a', false, true); ?>",
			  type: 'POST',
			  data: formData,
              async: false,                        
			  success: function(data){
				if (data ) {
					alert(data);
					if (data == 1) {
						alert('Done');
						$('#text').html(' ');
						location.reload();
					} else if (data == 2) {
						$("#text").css('border-color','red');
					} 
					
					else {
						alert('Something_wrong_please_try_again');
					}
						
					
					
				}
					
				
				else {
					$('.error').show();
					$('.error').html('<?=$this->language('Something_wrong_please_try_again.');?>');
					$('#add').show();
					$('#loader').hide();
			  	}
				
				// cache: false,
        // contentType: false,
        // processData: false
			  }, 
			  
			  cache: false,
        contentType: false,
        processData: false,
		
		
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
<!-- widget addon="info" action="restaurants"  -->
<!-- widget addon="info" action="cafes"  -->

<?
// Footer
	 $this->lib->addons->sys->footer('useful_tips');	
?>

</body>
</html>