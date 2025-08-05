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
	
	<!--Modal --------------------- -->
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.modal.css">

	<!-- Data picker --------------------- -->
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/select.dataTables.min.css">
	
	<!-- Date --------------------- -->
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.time.css" rel="stylesheet" media="screen">
	

<style>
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

.add_edit_q:hover {
    cursor: pointer;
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
  
	
	
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.dataTables.min.js"></script>
	
	
	<!--Jquery Modal -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.modal.js"></script>

	



	
		
	<script type="text/javascript">
$(document).ready(function(){
	 
	var file_type='';
	$('#myTable').DataTable();

    
	
		$('body').on('click', '.add_edit_meta_tags',	function(e) {
		var	p_data = $('form#meta_data').serialize(); 
		
		$('.add_edit_meta_tags').html(' ');
		$('.add_edit_meta_tags').html('<?=$this->app->language('Loading...');?>');
		
		

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'add_edit_meta_tags', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					$('.add_edit_meta_tags').html(' ');
					$('.add_edit_meta_tags').html('<?=$this->app->language('submit');?>');
					
					if (data == 1) {
						location.reload(true);
					} 
					
						if (data == 2){
							$("#title").css('border-color','red');
						} else {
							$("#title").css('border-color', '');
						}
						
						if (data == 3){
							$("#description").css('border-color','red');
						} else {
							$("#description").css('border-color', '');
						}
						
						if (data == 4){
							$("#og_url").css('border-color','red');
						} else {
							$("#og_url").css('border-color', '');
						}
							
						if (data == 5){
							$("#og_site_name").css('border-color','red');
						} else {
							$("#og_site_name").css('border-color', '');
						}
							
						if (data == 6){
							$("#og_image").css('border-color','red');
						} else {
							$("#og_image").css('border-color', '');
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
		
	


	
	
	
	$('body').on('click', '.autocomplete',	function(e) {
		
		var val = $(this).val(),
		text = $(this).text();
		
		$('#file_url').val(text);
		$('#send_file_url').val(val);
		$('#file_url').css('border-color','');
		$('#file_url').css('color','');
		$('#image_list').hide();
		
	});
	
	$('body').on('click', '.autocomplete',	function(e) {
		
		var val = $(this).val(),
		text = $(this).text();
		
		$('#file_url').val(text);
		$('#send_file_url').val(val);
		$('#file_url').css('border-color','');
		$('#file_url').css('color','');
		$('#image_list').hide();
		
	});
	
	
	$('body').on('click', '.address_autocomplete',	function(e) {
		
		var val = $(this).val(),
		text = $(this).text()
		;
		
		
		$('#map_description').css('border-color','');
		$('#map_description').css('color','');
		$('#map').css('border-color','');
		$('#map').css('color','');
		
		// $('#button_name').val('');
		$('#map_description').val(text);
		$('#map_id').val('');
		$('#map_id').val(val);
		$('#address_list').hide();
		
		
	});
	
	
	
	
	$('body').on('change', '#file_type',	function(e) {
		

			var val = $(this).val();
			file_type = val;
			
			$("#file_options").empty();
			
			
			if(val=='1') {

				var question_number = 'aaa';
				var html = 
    
    '  <div class=""><?=$this->app->language('select_image_to_upload');?></div>' +
    '  <div class="">' +
    '    <input type="file" name="file" id="file" class="show" >' +
    '  </div>' +

    
    '  </div>';
	
				$("#file_options").append(html);


	
			}
			// End Upload an image from PC
			
			// Choose from existing images
			if(val=='2') {
				var html = '<input type="text" placeholder="<?=$this->app->language('write_image_name');?>" name="file_url" id="file_url" >'+
							'<div id="suggesstion-box"></div>'+
							'<input type="hidden" name="send_file_url" id="send_file_url" />'
							;	
				$("#file_options").append(html);
			}
			// End of choose from existing images
			
			// Post youtube link
			if(val=='3') {
				var html = '<textarea placeholder="<?=$this->app->language('post_an_url');?>" name="youtube_link" id="youtube_link" class="textarea" style="width: 98%; height: 60px" ></textarea>'+
				'<input type="text" title="<?=$this->app->language('youtube_link_description');?>" name="description" id="description" placeholder="<?=$this->app->language('video_title');?>" >';	
				$("#file_options").append(html);
			}
			
			if(val=='4') {
				var html = '<textarea placeholder="<?=$this->app->language('post_an_url');?>" name="facebook_post" id="facebook_post" class="textarea" style="width: 98%; height: 60px" ></textarea>';
				$("#file_options").append(html);
			}
			
			if(val=='5') {
				var html = '<input type="text"  name="button_name" id="button_name" placeholder="<?=$this->app->language('button_name');?>" >' +
						   '<textarea placeholder="<?=$this->app->language('post_an_url');?>" name="post_button" id="post_button" class="textarea" style="width: 98%; height: 60px" ></textarea>' +
							'<input type="hidden" name="send_button_url" id="send_button_url" />' +
							'<div id="suggesstion-box"></div>'
						   ;
				$("#file_options").append(html);
			}
			
			if(val=='6') {
				var html = '<input type="text" title="<?=$this->app->language('find_address');?>" name="find_address" id="find_address" placeholder="<?=$this->app->language('find_address');?>" >' +	
				'<input type="text" title="<?=$this->app->language('description');?>" name="map_description" id="map_description" placeholder="<?=$this->app->language('description');?>" >' +	
				'<textarea placeholder="<?=$this->app->language('post_an_url');?>" name="map" id="map" class="textarea" style="width: 98%; height: 60px" ></textarea>' +
				'<input type="hidden" name="map_id" id="map_id" />' +
				'<div id="suggesstion-box"></div>'
				;
				$("#file_options").append(html);
			}
			
			if(val=='7') {
			
				
				
				
				
				
					$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'get_price_form', false, true); ?>",
			  data: '',
			  success: function(data){
					
				if (data) {
					
					$("#file_options").append(data);
										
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
			
			
			// End of Post youtube link
			
		});
		
		
	
	
	$('body').on('click', '.add_edit_q',	function(e) {
		
		$('.modal').empty(); 
		$('.modal').remove(); 
		var check_modal = $('#check_modal').attr('value'); 
		$('#check_modal').attr('value', '1'); 
		

		 var id = $(this).attr('value');
		 var url = '<?=$this->lib->url->url('info', 'q_modal', false, true);?>'; 
		 url=url+'id/'+id+'/check_modal/'+check_modal;
		  e.preventDefault();
		  $.get(url, function(html) {
			
			                                                           
			
	 
			  
			$(html).appendTo('body').modal();
		  });


	});
	
	$('body').on('keyup', '#file_url',	function(e) {
		
		$('#send_file_url').val('');
		p_data=$('#file_url').val();
		$.ajax({
			type: "POST",
			url: "<?=$this->lib->url->url('sys', 'get_image_name', false, true);?>",
			data:'keyword='+$(this).val(),
			beforeSend: function(){
				$("#file_url").css("background","#FFF url(<?=$this->app->theme_url();?>css/boot/images/LoaderIcon.gif) no-repeat 165px");
			},
			success: function(data){
				$("#suggesstion-box").show();
				$("#suggesstion-box").html(data);
				$("#file_url").css("background", "");
				$("#file_url").css("background","#FFF");
			}
		});
		// alert(p_data)
		
	});
	
	$('body').on('keyup', '#find_address',	function(e) {
		
		$('#send_button_url').val('');
		p_data=$('#find_address').val();
		$.ajax({
			type: "POST",
			url: "<?=$this->lib->url->url('sys', 'get_address', false, true);?>",
			data:'keyword='+$(this).val(),
			beforeSend: function(){
				$("#find_address").css("background","#FFF url(<?=$this->app->theme_url();?>css/boot/images/LoaderIcon.gif) no-repeat 165px");
			},
			success: function(data){
				$("#suggesstion-box").show();
				$("#suggesstion-box").html(data);
				$("#find_address").css("background", "");
				$("#file_url").css("background","#FFF");
			}
		});
		// alert(p_data)
		
	});
	
	$('body').on('keyup', '#button_name',	function(e) {
		
		$('#send_button_url').val('');
		p_data=$('#button_name').val();
		$.ajax({
			type: "POST",
			url: "<?=$this->lib->url->url('sys', 'get_button', false, true);?>",
			data:'keyword='+$(this).val(),
			beforeSend: function(){
				$("#button_name").css("background","#FFF url(<?=$this->app->theme_url();?>css/boot/images/LoaderIcon.gif) no-repeat 165px");
			},
			success: function(data){
				$("#suggesstion-box").show();
				$("#suggesstion-box").html(data);
				$("#button_name").css("background", "");
				$("#file_url").css("background","#FFF");
			}
		});
		// alert(p_data)
		
	});
	
	$('body').on('click', '.add_a',	function(e) {
		
		$('.modal').empty(); 
		$('.modal').remove(); 

		 var id = $(this).attr('value');
		 var url = '<?=$this->lib->url->url('info', 'a_modal', false, true);?>'; 
		 url=url+'id/'+id;
		  e.preventDefault();
		  $.get(url, function(html) {
			$(html).appendTo('body').modal();
		  });


	});
	
	$('body').on('click', '.add_edit_meta',	function(e) {
		
		$('.modal').empty(); 
		$('.modal').remove(); 

		 var id = $(this).attr('value');
		 
		 var url = '<?=$this->lib->url->url('info', 'add_edit_meta', false, true);?>'; 
		 url=url+'id/'+id;
		  e.preventDefault();
		  $.get(url, function(html) {
			$(html).appendTo('body').modal();
		  });


	});
	
	$('body').on('click', '.edit_a',	function(e) {
		
		$('.modal').empty(); 
		$('.modal').remove(); 

		 var id = $(this).attr('value');
		 var url = '<?=$this->lib->url->url('info', 'edit_a_modal', false, true);?>'; 
		 url=url+'id/'+id;
		  e.preventDefault();
		  $.get(url, function(html) {
			$(html).appendTo('body').modal();
		  });


	});
		
	
	var text;
	var youtube_link;
	var facebook_post;
	
	
	
	
	
	$('body').on('click', '.remove_price',	function(){
		
		var val = $(this).attr('value');
		
		$('.remove_price_'+val).remove();
		$('.price_parent_'+val).remove();
		$('.text_parent_'+val).remove();
		// alert(val);
		
	});
	
	$('body').on('click', '.add_new_price',	function(){
			
			var p_count = parseInt($('#p_count').val()) + 1;	
			var last_price = parseInt($('#p_count').val());
			
			var text =  '<div class="remove_price remove_price_'+last_price+'" style="display: block; float: right; font-size: 250%; color: red; cursor: pointer;" value="'+last_price+'">-</div>'+
						'<div style="display: inline-block; float: left; width: 40%!important;" class="price_parent_'+p_count+'">' +
							'<input type="number" name="price_'+p_count+'" placeholder="<?=$this->app->language('price');?>" style="margin: unset; width: 88%!important;"/>' +
						'</div>' +
						'<div style="display: block; float: left;" class="text_parent_'+p_count+'">' +
							'<input type="text" name="p_text_'+p_count+'" placeholder="<?=$this->app->language('text')?>" style="margin: unset;"/>'+
						'</div>' +
						'<div class="add_new_price" style="display: block; float: right; font-size: 250%; color: #4caf50; cursor: pointer;">+</div>';
		
			$('.add_new_price').remove();
			
			$('#p_count').val(p_count);
			$('.price_option').append(text);
			
			

		
			
		});
		
		
		
		$('body').on('click', '.submit',	uploadFiles);
		$('body').on('click', '.edit',	EditUploadFiles);
	
		
		function EditUploadFiles(event) {
			

			$('.edit').hide();
			$('.loader').show();
			var description='';
			var Fname='';

			
			var file_type = $('#file_type').val();
			
			var text = $('#text').val();
			var new_text=text.replace(/\n/g, 'b_l');
			var q_id = $('#q_id').val();
			var a_id = $('#a_id').val();
			var edit_url_id = $('#edit_url_id').val();
			var new_order = $('#new_order').val();
			var order = $('#order').val();
			// alert(text);
			
			var formData = new FormData();
			
			if(file_type==''){			

				// var text = $('#text').val();
				if(text==false){
					$('#text').css('border-color','red');
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
			}
			
			
			if(file_type=='1'){	
				var Fname = $('input[type=file]').val().split('\\').pop();
				
				$('#text').css('border-color','');
				var fileName = $('#file').val();
				if(fileName==false){
					$('#file').css('border-color','red');
					// file_type='false';
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
				// Append files 
				formData.append('my-file', $('input[type=file]')[0].files[0]); 
			}
			
			if(file_type=='2'){			
				$('#text').css('border-color','');
				var send_file_url = $('#send_file_url').val();

				if(send_file_url===''){
					$('#file_url').css('border-color','red');
					$('#file_url').css('color','red');
					$('#file_url').val('');
					$('#file_url').attr('placeholder', '<?=$this->app->language('please_choose_image_from_list_below');?>');
					// file_type='false';
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
			formData.append('send_file_url', send_file_url);
			}
			
			if(file_type=='3'){			
				$('#text').css('border-color','');
				var youtube_link = $('#youtube_link').val();
				var description = $('#description').val();
				if(youtube_link===''){
					$('#youtube_link').css('border-color','red');
					$('#youtube_link').css('color','red');
					$('#youtube_link').val('');
					// $('#youtube_link').attr('placeholder', '<?=$this->app->language('please_choose_image_from_list_below');?>');
					// file_type='false';
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				if(description===''){
					$('#description').css('border-color','red');
					$('#description').css('color','red');
					$('#description').val('');
					
					// file_type='false';
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
			formData.append('send_file_url', send_file_url);
			}
			
			
			if(file_type=='4'){			
				$('#text').css('border-color','');
				var facebook_post = $('#facebook_post').val();
				if(facebook_post===''){
					$('#facebook_post').css('border-color','red');
					$('#facebook_post').css('color','red');
					$('#facebook_post').val('');
					
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
				
			formData.append('facebook_post', facebook_post);
			}
			
			if(file_type=='5'){	
					
				$('#text').css('border-color','');
				var button_name = $('#button_name').val();
				var post_button = $('#post_button').val();
				var send_button_url = $('#send_button_url').val();
				
				
				if(button_name==''){
					$('#button_name').css('border-color','red');
					$('#button_name').css('color','red');
					$('#button_name').val('');
					
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
				if(post_button==''){
					$('#post_button').css('border-color','red');
					$('#post_button').css('color','red');
					$('#post_button').val('');
					
					$('.edit').show();
					$('.loader').hide();
					return;
				}
				
			

			
			formData.append('button_name', button_name);
			formData.append('post_button', post_button);
			formData.append('send_button_url', send_button_url);
			}
			
				
			if(file_type=='6'){	
					
				$('#text').css('border-color','');
				var map_id = $('#map_id').val();
				
				if(map_id==''){
					
					var map_description = $('#map_description').val();
					var map = $('#map').val();
					
					if(map_description==''){
						$('#map_description').css('border-color','red');
						$('#map_description').css('color','red');
						$('#map_description').val('');
						$('.loader').hide();
						$('.edit').show();
						return;
					}
					
					if(map==''){
						$('#map').css('border-color','red');
						$('#map').css('color','red');
						$('#map').val('');
						$('.loader').hide();
						$('.edit').show();
						return;
					}
							
					formData.append('map_description', map_description);
					formData.append('map', map);
					
				} else {
					formData.append('map_id', map_id);
					$('.loader').hide();
					$('.edit').show();
						
				}
					
			}
			
			
			
			// Edit Price		
			if(file_type=='7'){	
					
					
				$('#text').css('border-color','');
				
				var p_count = parseInt($('#p_count').val());
				
				
			
				var i = 1;
				var until = p_count + 1;
				var err = 0;
				
				do {
					
					var price = $("input[name=price_"+i+"]").val();	
					var p_text = $("input[name=p_text_"+i+"]").val();	
					var price_id = $("input[name=price_id_"+i+"]").val();	
						
						if(price == '') {
							err = 1;
							$("input[name=price_"+i+"]").css('border-color','red');
						}
		
							formData.append('price_'+i, price);
							formData.append('p_text_'+i, p_text);
							formData.append('price_id_'+i, price_id);
						
					i++;
					
				}
				while (i < until);
				
				if (err == 1) {
					$('.edit').show();
					$('.loader').hide();
					return;
				} 
				
				
			formData.append('p_count', p_count);
			
			
			}	
			
			
				
			formData.append('description', description);
			formData.append('youtube_link', youtube_link);
			formData.append('file_type', file_type);
			formData.append('text', new_text);
			formData.append('new_order', new_order);
			formData.append('order', order);
			formData.append('id', q_id);
			formData.append('a_id', a_id);
			formData.append('edit_url_id', edit_url_id);

			$.ajax({
				url: '<?=$this->lib->url->url('info', 'edit_answer', false, true)?>',
				type: 'POST',
				data: formData,
				cache: false,
				dataType: 'json',
				processData: false, // Don't process the files
				contentType: false, // Set content type to false as jQuery will tell the server its a query string request
				success: function(data, textStatus, jqXHR)	{
					if (data==1){
						location.reload(true);
					}
					if(data==2){
						alert('"'+Fname+'" <?=$this->app->language('file_exists')?>!\n<?=$this->app->language('change_file_name').' '.$this->app->language('or').'\n'.$this->app->language('image_link')?>');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==3){
						$('#youtube_link').css('border-color','red');
						$('#youtube_link').css('color','red');
						$('#youtube_link').val('');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==4){
						$('#description').css('border-color','red');
						$('#description').css('color','red');
						$('#description').val('');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==5){
						alert('"'+youtube_link+'" <?=$this->app->language('file_exists')?>!\n<?=$this->app->language('change_file_name').' '.$this->app->language('or').'\n'.$this->app->language('image_link')?>');
						$('.edit').show();
						$('.loader').hide();
					}
					
					
					if(data==7){
						$('#facebook_post').css('border-color','red');
						$('#facebook_post').css('color','red');
						$('#facebook_post').val('');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==8){
						$('#button_name').css('border-color','red');
						$('#button_name').css('color','red');
						$('#button_name').val('');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==9){
						$('#post_button').css('border-color','red');
						$('#post_button').css('color','red');
						$('#post_button').val('');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==10){
						alert('"'+button_name+ '"'+ ' <?=$this->app->language('exists').'!';?>');
						$('.edit').show();
						$('.loader').hide();
					}
					
				},
				error: function(jqXHR, textStatus, errorThrown)
				{
					// Handle errors here
					console.log('ERRORS: ' + textStatus);
					// STOP LOADING SPINNER
				}
			});
		}

		
		
		
	
		function uploadFiles(event) {
			
			
			$('.submit').hide();
			$('.loader').show();
			var description='';
			var Fname='';
			
			var text = $('#text').val();
			var new_text=text.replace(/\n/g, 'b_l');
			var q_id = $('#q_id').val();
			var order = $('#order').val();
			
			var formData = new FormData();
			
			
			if(file_type==''){			

				// var text = $('#text').val();
				if(text==false){
					$('#text').css('border-color','red');
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
			}
			
			
			if(file_type=='1'){	
				var Fname = $('input[type=file]').val().split('\\').pop();
				
				$('#text').css('border-color','');
				var fileName = $('#file').val();
				if(fileName==false){
					$('#file').css('border-color','red');
					file_type='false';
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
				// Append files 
				formData.append('my-file', $('input[type=file]')[0].files[0]); 
			}
			
			if(file_type=='2'){			
				$('#text').css('border-color','');
				var send_file_url = $('#send_file_url').val();

				if(send_file_url===''){
					$('#file_url').css('border-color','red');
					$('#file_url').css('color','red');
					$('#file_url').val('');
					$('#file_url').attr('placeholder', '<?=$this->app->language('please_choose_image_from_list_below');?>');
					file_type='false';
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
			formData.append('send_file_url', send_file_url);
			}
			
			if(file_type=='3'){			
				$('#text').css('border-color','');
				var youtube_link = $('#youtube_link').val();
				var description = $('#description').val();
				if(youtube_link===''){
					$('#youtube_link').css('border-color','red');
					$('#youtube_link').css('color','red');
					$('#youtube_link').val('');
					// $('#youtube_link').attr('placeholder', '<?=$this->app->language('please_choose_image_from_list_below');?>');
					file_type='false';
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				if(description===''){
					$('#description').css('border-color','red');
					$('#description').css('color','red');
					$('#description').val('');
					
					file_type='false';
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
			formData.append('send_file_url', send_file_url);
			}
				
				
			
			
			if(file_type=='4'){	
					
				$('#text').css('border-color','');
				var facebook_post = $('#facebook_post').val();
				if(facebook_post==''){
					$('#facebook_post').css('border-color','red');
					$('#facebook_post').css('color','red');
					$('#facebook_post').val('');
					
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
				
			formData.append('facebook_post', facebook_post);
			}	
			
			if(file_type=='5'){	
					
				$('#text').css('border-color','');
				var button_name = $('#button_name').val();
				var post_button = $('#post_button').val();
				var send_button_url = $('#send_button_url').val();
				
				if(button_name==''){
					$('#button_name').css('border-color','red');
					$('#button_name').css('color','red');
					$('#button_name').val('');
					
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
				if(post_button==''){
					$('#post_button').css('border-color','red');
					$('#post_button').css('color','red');
					$('#post_button').val('');
					
					$('.submit').show();
					$('.loader').hide();
					return;
				}
				
				
				
			formData.append('button_name', button_name);
			formData.append('post_button', post_button);
			formData.append('send_button_url', send_button_url);
			}	
			
			
				
			if(file_type=='6'){	
					
				$('#text').css('border-color','');
				var map_id = $('#map_id').val();
				
				if(map_id==''){
					
					var map_description = $('#map_description').val();
					var map = $('#map').val();
					
					if(map_description==''){
						$('#map_description').css('border-color','red');
						$('#map_description').css('color','red');
						$('#map_description').val('');
						$('.loader').hide();
						$('.submit').show();
						return;
					}
					
					if(map==''){
						$('#map').css('border-color','red');
						$('#map').css('color','red');
						$('#map').val('');
						$('.loader').hide();
						$('.submit').show();
						return;
					}
							
					formData.append('map_description', map_description);
					formData.append('map', map);
					
				} else {
					formData.append('map_id', map_id);
					$('.loader').hide();
					$('.submit').show();
						
				}
					
			}	
					
					
			// Add Price		
			if(file_type=='7'){	
					
				$('#text').css('border-color','');
				
				var p_count = parseInt($('#p_count').val());
				
				var i = 1;
				var until = p_count + 1;
				var err = 0;
				
				do {
					
					var price = $("input[name=price_"+i+"]").val();	
					var p_text = $("input[name=p_text_"+i+"]").val();	
						
						if(price == '') {
							err = 1;
							$("input[name=price_"+i+"]").css('border-color','red');
						}
		
							formData.append('price_'+i, price);
							formData.append('p_text_'+i, p_text);
						
					i++;
					
				}
				while (i < until);
				
				if (err == 1) {
					$('.submit').show();
					$('.loader').hide();
					return;
				} 
				
				
			formData.append('p_count', p_count);
			
			
			}	
			
					
				
				
				
				
			formData.append('description', description);
			formData.append('youtube_link', youtube_link);
			formData.append('file_type', file_type);
			formData.append('text', new_text);
			formData.append('order', order);
			formData.append('id', q_id);

			$.ajax({
				url: '<?=$this->lib->url->url('info', 'add_answer', false, true)?>',
				type: 'POST',
				data: formData,
				cache: false,
				dataType: 'json',
				processData: false, // Don't process the files
				contentType: false, // Set content type to false as jQuery will tell the server its a query string request
				success: function(data, textStatus, jqXHR)	{

					if (data==1){
					
						location.reload(true);
					}
					if(data==2){
						alert('"'+Fname+'" <?=$this->app->language('file_exists')?>!\n<?=$this->app->language('change_file_name').' '.$this->app->language('or').'\n'.$this->app->language('image_link')?>');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==3){
						$('#youtube_link').css('border-color','red');
						$('#youtube_link').css('color','red');
						$('#youtube_link').val('');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==4){
						$('#description').css('border-color','red');
						$('#description').css('color','red');
						$('#description').val('');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==5){
						alert('"'+youtube_link+'"'+ '<?=$this->app->language('Y_link_exists').'! \n'.$this->app->language('please').'! '.$this->app->language('existing_youtube_link');?>');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==6){
						alert('<?=$this->app->language('invalid_youtube_link');?>\n' + '"'+youtube_link+'"')
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==7){
						$('#facebook_post').css('border-color','red');
						$('#facebook_post').css('color','red');
						$('#facebook_post').val('');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==8){
						$('#button_name').css('border-color','red');
						$('#button_name').css('color','red');
						$('#button_name').val('');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==9){
						$('#post_button').css('border-color','red');
						$('#post_button').css('color','red');
						$('#post_button').val('');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==10){
						alert('"'+button_name+ '"'+ ' <?=$this->app->language('exists').'!';?>');
						$('.submit').show();
						$('.loader').hide();
					}
					
					if(data==12){
						$('#transport').css('border-color','red');						
						
						$('.submit').show();
						$('.loader').hide();
					} else {
						$('#transport').css('border-color','');						
					}

					if(data==13){
						$('#t_price').css('border-color','red');
						$('#t_price').css('color','red');
						
						$('.submit').show();
						$('.loader').hide();
					} else {
						$('#t_price').css('border-color','');
						$('#t_price').css('color','');
					}	
					
					if(data==14){
						$('#p_price').css('border-color','red');
						$('#p_price').css('color','red');
						
						$('.submit').show();
						$('.loader').hide();
					} else {
						$('#p_price').css('border-color','');
						$('#p_price').css('color','');
					}
					
					
					
				},
				error: function(jqXHR, textStatus, errorThrown)
				{
					// Handle errors here
					console.log('ERRORS: ' + textStatus);
					// STOP LOADING SPINNER
				}
			});
		}

		
		
		$('body').on('click', '.delete',	function(e) {
		var	p_data = 'id='+$('#a_id').attr('value'); 
		
		$('#delete').html(' ');
		$('#delete').html('<?=$this->app->language('Loading...');?>');
		
		

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'delete_answer', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					if (data == 1) {
						location.reload(true);
						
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
		
		
		$('body').on('click', '#publish',	function(e) {
		var	p_data = 'id='+$(this).attr('value'); 
		
		$('#publish').html(' ');
		$('#publish').html('<h3><?=$this->app->language('Loading...');?></h3>');
		
		

		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'publish', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					if (data == 1) {
						
						$('#publish h3').attr('class', '');
						$('#publish h3').attr('class', 'unpublish');
						$('#publish').attr('id', 'unpublish');
						$('.unpublish').html('<?=$this->app->language('unpublish');?>');
						
						
						// $('#publish').html(' ');
						// $('#publish').html('<h3><?=$this->app->language('published');?></h3>');
						// $('#publish').attr('id', '');
						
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
			
			
			
			
				
			
		$('body').on('click', '#unpublish',	function(e) {
		var	p_data = 'id='+$(this).attr('value'); 
		
		// $('#unpublish').html(' ');

		$('.unpublish').text('<?=$this->app->language('Loading...');?>');
		var r = confirm("<?=$this->app->language('want_unpublish');?>");
			if (r == true) {
				

				
				
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'unpublish', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					if (data == 1) {

						$('.unpublish').html('<?=$this->app->language('publish');?>');
						$('.unpublish').attr('class', '');
						$('#unpublish h3').attr('class', 'publish');
						$('#unpublish ').attr('id', 'publish');
						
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
			} else {
				
				$('.unpublish').text('<?=$this->app->language('unpublish');?>');
				
			}

			
			
		
	
	});
			
			
			
			
	
		
	$('body').on('click', '.send_q',	function(e) {
		var a = $('#alias').val();

		var	p_data = $('form#myForm').serialize(); 
			var start_time = $('input[name="start_time"]').val();
			// alert(start_time)
			
			// $('.send_q').hide();
			// $('.loader').show();
			var start_date = $('#start_date').val();
			var start_time = $('#start_time').val();
			
			// alert(start_date+'--------------'+start_time)
		
		$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('info', 'edit_q', false, true); ?>",
			  data: p_data,
			  success: function(data){
					
				if (data) {
					if (data == 1) {
							
						location.reload(true);
					} 
					
					if (data == 2){
							$("#question").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
						} else {
							$("#question").css('border-color', '');
						}
							
							
							
						if (data == 3){
							$("#alias").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
							
							
						} else {
							$("#alias").css('border-color', '');
						}
					
						if (data == 4){
							alias = $("#alias").attr('value');
							alert('<?=$this->app->language('alias');?> "'+a+'" <?=$this->app->language('exist');?>');
							$('.send_q').show();
							$('.loader').hide();
							
							
						}
						
						if (data == 5){
							$("#start_date").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
							
							
						} else {
							$("#start_date").css('border-color', '');
						}
						
						if (data == 6){
							$("#start_time").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
							
							
						} else {
							$("#start_time").css('border-color', '');
						}
						
						if (data == 7){
							$("#end_date").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
							
							
						} else {
							$("#end_date").css('border-color', '');
						}
						
						if (data == 8){
							$("#end_time").css('border-color','red');
							$('.send_q').show();
							$('.loader').hide();
							
							
						} else {
							$("#end_time").css('border-color', '');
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


	
		








	
					
$('body').on('click', '.language',	function() {
		
			alert('aaa');
		
		var old_lang = '<?=$this->language();?>';
		var new_lang = $(this).attr('value');
		var url = '<?=$this->app->alias();?>'; 
		
		
		if(new_lang == '<?=$this->language();?>'){
			return;
		}


		// var $this = $( this ),
			// theme = $this.jqmData( "theme" ) || $.mobile.loader.prototype.options.theme,
			// msgText = $this.jqmData( "msgtext" ) || $.mobile.loader.prototype.options.text,
			// textVisible = $this.jqmData( "textvisible" ) || $.mobile.loader.prototype.options.textVisible,
			// textonly = !!$this.jqmData( "textonly" );
			// html = $this.jqmData( "html" ) || "";
			// $.mobile.loading( "show", {
					// text: msgText,
					// textVisible: textVisible,
					// theme: theme,
					// // textonly: textonly,
					// html: html
			// });	
		
		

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


<body>


    
<!-- widget addon="__THIS__" -->

</body>
</html>