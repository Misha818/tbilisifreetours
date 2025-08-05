<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- Microdata markup added by Google Structured Data Markup Helper. -->
<html  xmlns="http://www.w3.org/1999/xhtml">
<head>

<title>Tbilisi Free Tours</title>

	
	
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/style.css">
    <link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.mobile-1.4.5.min.css">
	

	
	<link href="<?=$this->app->theme_url()?>css/boot/default.css" rel="stylesheet" media="screen">
	<link href="<?=$this->app->theme_url()?>css/boot/default.date.css" rel="stylesheet" media="screen">
		
	<!--Modal --------------------- -->
	<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/boot/jquery.modal.css">

	
	

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<!--Jquery Modal -->
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/jquery.modal.js"></script>

	
	
<script>
$(document).ready(function(){
	
	$('body').on('keyup', '#width, #left, #top',	function(e) {
		
		var id = $(this).attr('id');
		var val = $('#'+id).val()+'%';
		
	
		$('.edit_img').css(id, val);
		
	});
	
	$('#img_select').change(function(){3
	$('#upload_form').submit();
	});
	
	
	$('body').on('click', '#width, #left, #top',	function(e) {
		
		var id = $(this).attr('id');
		var val = $('#'+id).val()+'%';
		
	
		$('.edit_img').css(id, val);
		
	});
	
	$('#img_select').change(function(){3
	$('#upload_form').submit();
	});
	
	
	
	$('body').on('click', '.edit_file',	function(e) {
		
		$('.modal').empty(); 
		$('.modal').remove(); 

		var id = $( this ).parent().attr('value');
		// alert(id);
		
		 // var id = $(this).attr('value');
		
		 var url = '<?=$this->lib->url->url('sysadmin', 'edit_gallery_file', false, true);?>'; 
		 url=url+'id/'+id;
		  e.preventDefault();
		  $.get(url, function(html) {
			$(html).appendTo('body').modal();
		  });


	});
	
	
	
	$('#upload_form').on('submit', function(e){ 

		e.preventDefault();
	    $.ajax({
			url : "<?=$this->lib->url->url('sysadmin', 'upload_event_file', true, false);?>",
			method : "POST",
			data: new FormData(this),
			contentType:false,
			processData:false,
			success: function(data){
				
				
				
				$('#img_select').val('');  
                $('#src_img_upload').modal('hide');  
                $('#gallery').html(data); 
			}
		})
	});
	
	
	$('body').on('click', 'input[name=event]',	function() {
		
		$('#gallery').html(''); 
		$('#gallery').html('Loading...'); 
		
		var event = $('input[name=event]:checked').val();
		// event = event.substring(1, event.length);
		
		// alert(event)
		
		p_data = 'event_id='+event;
		$.ajax({
			url : "<?=$this->lib->url->url('sysadmin', 'show_event_files', true, false);?>",
			method : "POST",
			data:  p_data,
			success: function(data){
					
                $('#gallery').html(data); 
			}
		})
		
		
	});
		
		
		
	$('body').on('click', '#submit_1',	function() {
		// e.preventDefault();

		
		// var p_data = $("#main :input").serialize();
		var formData = new FormData();
		
		var event = $('input[name=event]:checked').val();
		var guide = $('#guide').val();
		var description = $('#description').val();
		var youtube_link = $('#youtube_link').val();
		
		formData.append('event', event);
		formData.append('guide', guide);
		formData.append('description', description);
		formData.append('youtube_link', youtube_link);
		
			var Fname = $('input[type=file]').val().split('\\').pop();
				
			
				
				// $('#text').css('border-color','');
				// var fileName = $('#file').val();
				// if(fileName==false){
					// $('#file').css('border-color','red');
					// // file_type='false';
					// $('.edit').show();
					// $('.loader').hide();
					// return;
				// }
				
				// Append files 
				formData.append('my-file', $('input[type=file]')[0].files[0]); 
		
			$.ajax({
				url: '<?=$this->lib->url->url('sysadmin', 'upload_event_file', false, true)?>',
				type: 'POST',
				data: formData,
				cache: false,
				dataType: 'json',
				processData: false, // Don't process the files
				contentType: false, // Set content type to false as jQuery will tell the server its a query string request
				success: function(data, textStatus, jqXHR)	{
					if (data==1){
						// location.reload(true);
							$('#gallery').html('Loading...');
							$('#events').html('Loading...');
							
							
							var p_data = $("#forma :input").serialize();
							// var event = $('input[name=event]:checked').val();
							
							// alert(event);
								$.ajax({
								  type: "POST",
								  url: "<?=$this->lib->url->url('sysadmin', 'get_event', false, true); ?>",
								  data: p_data+'&event_id='+event,
								  
								  async: false,
								  cache: false,
								  dataType: "html",
								  
								  success: function(data){
									
									if(data==0){
										alert('Nothing found');
									} else if(data==2){
										$("#input_01").css('border-color','red');
															
										$('#submit').show(500);
										$('#myloader').hide(500);
									} else {
										$('#events').html(data);
										$('#forma').hide();
										$('#main').show();
										
										
										$("#input_01").css('border-color', '');
										
									}
									
									
								}
							})
							
							
							
							
							p_data = 'event_id='+event;
							$.ajax({
								url : "<?=$this->lib->url->url('sysadmin', 'show_event_files', true, false);?>",
								method : "POST",
								data:  p_data,
								success: function(data){
										
									// $('input[name=event]:checked').val('');
									// $('#guide').val('');
									$('#description').val('');
									$('#youtube_link').val('');
										
									$('#gallery').html(data); 
								}
							})
						
							
						
						
										
										
						
					}
					if(data==2){
						
						$('#events').css('border','1px solid red');
						$('#submit_1').show();
						$('.loader').hide();
					} else {
						$('#events').css('border','none');
					}
					
					if(data==3){
						$('#guide').css('color','red');
						$('#guide').css('border-color','red');
						$('.edit').show();
						$('.loader').hide();
					} else {
						$('#guide').css('color','');
						$('#guide').css('border-color','');
					}
					
					if(data==4){
						$('#description').css('border-color','red');
						$('#description').css('color','red');
						$('.edit').show();
						$('.loader').hide();
					} else {
						$('#description').css('color','');
						$('#description').css('border-color','');
					}
					
					if(data==5){
						alert('Please upload a PHOTO OR add a YOUTUBE url');
						$('.edit').show();
						$('.loader').hide();
					}
					
					if(data==6){
						alert('Invalid youtube link');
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
	
	
	
	
	
	});
	
	$('body').on('click', '.submit_modal',	function() {
		// e.preventDefault();


		var p_data = $("#data :input").serialize();

		var event = $('input[name=event]:checked').val();
	    	$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sysadmin', 'edit_gallery', false, true); ?>",
			  data: p_data,
			  
			  async: false,
			  cache: false,
			  dataType: "html",
			  
			  success: function(data){
				
				if(data==1){
					$('#gallery').html(''); 
					$('#gallery').html('Loading...'); 
					
					var event = $('input[name=event]:checked').val();
					// event = event.substring(1, event.length);
					
					// alert(event)
					
					p_data = 'event_id='+event;
					$.ajax({
						url : "<?=$this->lib->url->url('sysadmin', 'show_event_files', true, false);?>",
						method : "POST",
						data:  p_data,
						success: function(data){
								
							$('#gallery').html(data); 
						}
					})
					$('.modal').empty(); 
					$('.modal').remove();
					$(".jquery-modal").removeClass("blocker");	
						
				} 
				

				if(data==2){
					$("#order").css('border-color', 'red');
										
					$('#submit_modal').show(500);
					$('#myloader').hide(500);
				} else {
					$("#order").css('border-color','');
					
				} 
				
				if(data==3){
					$("#description_modal").css('border-color','red');
										
					$('#submit_modal').show(500);
					$('#myloader').hide(500);
				} else {
					$("#description_modal").css('border-color','');
				}
				
				
				if(data==4){
					alert('This description is used for another file!\nPlease write a unique description!');
				} 	
				
				if(data==0){
					alert('Something wrong!');
				} 	
				
			}
		})
	});
	
	
	
	
	$('body').on('click', '#submit',	function() {
		// e.preventDefault();


		var p_data = $("#forma :input").serialize();
	    	$.ajax({
			  type: "POST",
			  url: "<?=$this->lib->url->url('sysadmin', 'get_event', false, true); ?>",
			  data: p_data,
			  
			  async: false,
			  cache: false,
			  dataType: "html",
			  
			  success: function(data){
				
				if(data==0){
					alert('Nothing found');
				} else if(data==2){
					$("#input_01").css('border-color','red');
										
					$('#submit').show(500);
					$('#myloader').hide(500);
				} else {
					$('#events').html(data);
					$('#forma').hide();
					$('#main').show();
					
					
					$("#input_01").css('border-color', '');
				}
				
				
			}
		})
	});
});
</script>
  

	
	
<script>
$(document).ready(function(){
 $(document).on('change', '#file', function(){
  var name = document.getElementById("file").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['gif','png','jpg','jpeg']) == -1) 
  {
   alert("Invalid Image File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file").files[0]);
  var f = document.getElementById("file").files[0];
  var fsize = f.size||f.fileSize;
   if(fsize > 2000000)
  {
	alert("Image File Size is very big");
	document.getElementById("file").value = "";  
  } else{
  
   form_data.append("file", document.getElementById('file').files[0]);
   $.ajax({
    url:"<?=$this->lib->url->url('sysadmin', 'upload_event_file', true, false);?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_image').html("<label class='text-success'>Image Uploading...</label>");
    },   
    success:function(data)
    {
		if(data==0){
			alert('Something wrong');
		}
		
		if(data==2){
			$("#events").css('border-color','red');
										
			$('#submit').show(500);
			$('#myloader').hide(500);
		}
		
		
     $('#uploaded_image').html(data);
    }
   });
 }
  
 });
});
</script>



</head>


<body >


    
<!-- widget addon="__THIS__" -->
</body>
</html>