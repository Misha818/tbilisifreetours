<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0"/>
<meta http-equiv="cache-control" content="no-cache">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	
	
<?
if ($this->lib->url->params('id') == 'narikala_fortress') {
	$title = $this->app->language('narikala_fortress');
?>

<?	
	} 

if ($this->lib->url->params('id') == 'sulfur_baths') {
	$title = $this->app->language('sulfur_baths');
?>

<?	
	} 
if ($this->lib->url->params('id') == 'clock_tower') {
	$title = $this->app->language('clock_tower');
?>

<?	
	} 

	
?>	
	<title><?=$title?></title>

<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	
<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
		
	
	

<style>


		.formaDiv{
			width: 75%;
			padding: 12px 20px;
			margin: 8px 13%;
			display: inline-block;
			border: 1px solid #ccc;
			border-radius: 4px;
			box-sizing: border-box;
			box-shadow: 10px 10px 15px #888888;
			
		}
		
		.content{
			
			width: 75%;
			padding: 12px 20px;
			margin: 8px 13%;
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
    width: 100%;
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
ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background-color: transparent;
	font-family: 'Times New Roman', Times, serif;
    font-size: 220%; 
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



.descript{	text-align: center; 
			font: italic bold 12px/30px Georgia, serif;	
			font-size: 100%; 
			margin-left: -75%;
			margin-right: -75%;
		}

.read_more{

			font: italic bold 12px/30px Georgia, serif;	
			font-size: 100%; 
			margin-left: -75%;
			margin-right: -75%;
		}


</style>
	
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />






	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery-3.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery-1.js"></script>
	
		
	<script type="text/javascript">
$(document).ready(function(){
	
	
	$('body').on('click', '.language',	function() {
		

		var new_lang = $(this).attr('value');
		var url = window.location.href;  
		
		if(new_lang == '<?=$this->language();?>'){
			return;
		}
		
		
		

		var	p_data = 'url='+url+'&new_lang='+new_lang;

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sys', 'language', false, true); ?>",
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
			
		
	
	});
	

	$('body').on('click', '#submit',	function() {
			var p_data = $("form").serialize();

			$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('tours', 'contacts', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data==1) {
					
						var email = $('input[name="email"]').val();
					var name = $('input[name="name"]').val();
					
					
					var r = confirm("<?=$this->app->language('your_request_accepted').'\n'.$this->app->language('our_offers');?>");
					if (r == true) {
						var url = "<?=$this->lib->url->url('tours', 'offers', false, true); ?>";
						$(location).attr('href',url+'?id='+email+'&n='+name);
					} else {
						var url = "<?=$this->lib->url->url('tours', 'home', false, true); ?>";
						$(location).attr('href',url);
					}
					
				
				
				} 

				if (data==2) {
					$("#name").css('border-color','red');
					$('#loader').hide();
					$('#add').show();
				} 

				if (data!=2) {
					
					$("#name").css('border-color','#ccc');
					$('#loader').hide();
					$('#add').show();
				
				} 

				if (data==3) {
					$("#email").css('border-color','red');
					$('#loader').hide();
					$('#add').show();
				} 

				if (data!=3) {
					
					$("#email").css('border-color','#ccc');
					$('#loader').hide();
					$('#add').show();
				} 
				
				if (data==4) {
					$("#email").css('border-color','red');
					$("#email").val("<?=$this->app->language('invaild_email');?>");
					$('#loader').hide();
					$('#add').show();
				}
				
				if (data==5) {
					$("#text").css('border-color','red');
					$('#loader').hide();
					$('#add').show();
				} 

				if (data!=5) {
					
					$("#text").css('border-color','#ccc');
					$('#loader').hide();
					$('#add').show();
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

		
	
	$("#hover-more").click(function(){

		if($("#panel").css('display') == 'none'){
			$("#panel").slideDown("slow");
			
			
			$('body, html').animate(
			{
			scrollTop:$('#target').offset().top
			},
		'slow'	
			)
		} else {
			$("#panel").slideUp("slow");
		}
			
		
		
    });
	
	
	$("#close").click(function(){
	
			$("#panel").slideUp("slow");
				
		
    });
	
	
	
	
	
	});
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
</script>






</head>


<body>
    
<!-- widget addon="__THIS__" -->

</body>
</html>