<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0"/>
	<meta http-equiv="cache-control" content="no-cache">
	<meta http-equiv="pragma" content="no-cache">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">

<title></title>

	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/select.dataTables.min.css">
	
	

<style>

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



</style>
	
	



	<!-- Include jQuery Mobile stylesheets -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.1.7.0.js"></script>
	<!--Include the jQuery library -->
	<script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
  
	<!--Include the jQuery Mobile library -->

	
	
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.dataTables.min.js"></script>
	
	





	
		
	<script type="text/javascript">
$(document).ready(function(){
	 
 
    


	
	$('#myTable').DataTable();
	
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

</body>
</html>