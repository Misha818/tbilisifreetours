	$(document).ready(function() {
		//Initialize sex for milk
		$("body").on("change", "[id^='sexs_']", function(){
			var id = $(this).attr('id');
			res = id.split("_");
			id = res[1];

			if($(this).val() == 1) {
				$("#milk_"+id).val('').attr('disabled', 'disabled');
			} else {
				$("#milk_"+id).removeAttr('disabled');
			}
		});
		
		// Initialize click on  animal_type 
		$("body").on("change", "[id^='animal_type_']", function() {
			var $next = $(this).parent().next();
			$next.html('<?=$this->language('loading...', 'animals');?>');
			var animal_cat_id = $(this).val();
			
			$.post('<?=$this->lib->url->url('sys', 'get_animal_type', false, true); ?>',
					{ animal_category: animal_cat_id}, function(data) {
				if(data==0) {
					$next.html('Empty');
				} else {
					$next.html(data);
				}
			});	
		});
		
		// Add new row in data table
		$("#send").bind('click', function() {
			validate();
		});
		// Add new row in data table
		$("#new_row").bind('click', function() {
			var i = 0;
			$("[id^='row_']").each(function(){ 
				i++;
			});
			
			$("#loading_data").html('<?=$this->language('loading...', 'animals');?>');
			
			var cnt = $("#ins_count").val();
			$.post('<?=$this->lib->url->url('animals', 'new_row'); ?>',
				{count: cnt, start: i}, 
				function(data) {
					$("#loading_data").html('');
					$(data).insertAfter("#title" );
				})			
		});

		$("body").on("keyup", "[id^='father_ear_tag_']", function() {
			$this = $(this);
			var id = $(this).attr('id');
			res = id.split("father_ear_tag_");
			id = res[1];

			if ($this.val().length > 4) {
				 
				var search = $this.val();
				
				$.ajax({
				  type: "POST",
				  url: "<?=$this->lib->url->url('animals', 'getparents', false, true); ?>",
				  data: '&search='+search,
				  success: function(data){
					if (data!='') {
						data = JSON.parse(data);
						var auto = '<ul id="complate_father_'+id+'" autocomplete="on" class="ui-autocomplete">';
							$.each(data, function() {
								auto =  auto + '<li class="li-autocomplete" autocomplete="on" data-value="' + this.value + '"><a href=""><?=$this->language('AIDs', 'animals');?> ' + this.value + ' <?=$this->language('Pass_number', 'animals');?> ' + this.name + '</a></li>';
							});
								
							auto = auto + '</ul>';
							
							$('#father_autocomplete_'+id).html(auto);
						
							$('#complate_father_'+id).on("click", "a", function(e) {
								e.preventDefault();
								var input = $('#father_ear_tag_'+id);
								input.addClass("select").siblings().removeClass("select");
								input.val($(this).parent().data("value"));
								$('#father_autocomplete_'+id).html('');
							});
					
					} else {
						$('#father_autocomplete').html('');
					}
				  }, 
				  error: function(jqXHR, text, error){
					$('.error').html(error);
				  }
				});
				 
			} else {
				 // Disable submit button
				 $('#father_autocomplete').html('');
			}
		});
		
		$("body").on("keyup", "[id^='mother_ear_tag_']", function() {
			$this = $(this);
			var id = $(this).attr('id');
			res = id.split("mother_ear_tag_");
			id = res[1];

			if ($this.val().length > 4) {
				 
				var search = $this.val();
				
				$.ajax({
				  type: "POST",
				  url: "<?=$this->lib->url->url('animals', 'getparents', false, true); ?>",
				  data: '&search='+search,
				  success: function(data){
					if (data!='') {
						data = JSON.parse(data);
						var auto = '<ul id="complate_mother_'+id+'" autocomplete="on" class="ui-autocomplete">';
							$.each(data, function() {
								auto =  auto + '<li class="li-autocomplete" autocomplete="on" data-value="' + this.value + '"><a href=""><?=$this->language('AIDs', 'animals');?> ' + this.value + ' <?=$this->language('Pass_number', 'animals');?> ' + this.name + '</a></li>';
							});
								
							auto = auto + '</ul>';
							
							$('#mother_autocomplete_'+id).html(auto);
						
							$('#complate_mother_'+id).on("click", "a", function(e) {
								e.preventDefault();
								var input = $('#mother_ear_tag_'+id);
								input.addClass("select").siblings().removeClass("select");
								input.val($(this).parent().data("value"));
								$('#mother_autocomplete_'+id).html('');
							});
					
					} else {
						$('#mother_autocomplete').html('');
					}
				  }, 
				  error: function(jqXHR, text, error){
					$('.error').html(error);
				  }
				});
				 
			} else {
				 // Disable submit button
				 $('#mother_autocomplete').html('');
			}
		});
	});	
	
	function validate() {
		var obj = new Array();
		post = true;
		ids = new Array();
		
		$("[id^='row_']").each(function() {
			var id = $(this).attr('id');
			$this = $(this);
			res = id.split("row_");
			id = res[1];
			var res = empty_row(id);
			
			if(res == false) {
				obj[id] = get_row(id);	
				$('#res').text(get_row(id));
				ids.push(id);
			} else if (res == true) {
				post = false;
			}
		});
		
		if(post == false || obj.length==0) {
			return false;
		}
		
		$("#loading_data").html('<?=$this->language('loading...', 'animals');?>');
		//$(":input").serializeArray();
		var params = $( "form" ).serializeArray();
		params.push({"name":"ids", "value":ids});
		
		$.ajax({
			type: "POST",
			url: "<?=$this->lib->url->url('animals', 'group_insert'); ?>",
			data: params,
			success: function(data){
				var url = "<?=$this->lib->url->url('animals', 'animal_all', false, true); ?>";
				$(location).attr('href',url);
			}, 
			
			error: function(jqXHR, text, error){
				$('.error').html(error);
			}
		});

	}
	
	function validate_row(id) {
		
	}
	
	function get_row(id) {
		var animal_type = $("#animal_type_"+id).val();
		var animal_sub_type = $("#animal_type_"+id).parent().next().find('select').val();
		var milk = $("#milk_"+id).val();
		var veterinary = $("#veterinary_"+id).val();
		var mother_ear_tag = $("#mother_ear_tag_"+id).val();
		var father_ear_tag = $("#father_ear_tag_"+id).val();
		var identified = $("#identified_"+id).val();
		var born_date = $("#born_date_"+id).val();
		var race = $("#race_"+id).val();
		var born_data = $("#born_data_"+id).val();
		var sexs = 	$("#sexs_"+id).val();
		var nickname = $("#nickname_"+id).val();
		var date_of_issus = $("#date_of_issus_"+id).val();
		var number = $("#number_"+id).val();
		var aids = $("#aids_"+id).val();

		return {
					animal_type:animal_type, 
					animal_sub_type:animal_sub_type, 
					milk:milk, 
					veterinary:veterinary, 
					mother_ear_tag:mother_ear_tag, 
					father_ear_tag:father_ear_tag, 
					identified:identified, 
					born_date:born_date, 
					race:race, 
					born_data:born_data, 
					sexs:sexs, 
					nickname:nickname, 
					date_of_issus:date_of_issus, 
					number:number, 
					aids:aids 
				};
	}

	function empty_row(id) {
		error = false;
		all = get_row(id);	
		
		if(	!all.animal_type && !all.mother_ear_tag && !all.father_ear_tag && 
			!all.veterinary &&  !all.identified && !all.born_date 
			&& !all.sexs && !all.nickname
			&& !all.number && !all.aids) {
			return -2;
		}
		
		if(!all.animal_type) {
			$("#animal_type_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#animal_type_"+id).parent().removeAttr("class");
		}
		
		if(!all.animal_sub_type) {
			$("#animal_type_"+id).parent().next().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#animal_type_"+id).parent().next().removeAttr("class");
		}
		
		if(!all.veterinary) {
			$("#veterinary_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#veterinary_"+id).parent().removeAttr("class");
		}
		
		if(!all.sexs) {
			$("#sexs_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#sexs_"+id).parent().removeAttr("class");
		}
		
		if(!all.born_date) {
			$("#born_date_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#born_date_"+id).parent().removeAttr("class");
		}
		
		if(!all.born_data) {
			$("#born_data_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#born_data_"+id).parent().removeAttr("class");
		}
		
		if(!all.date_of_issus) {
			$("#date_of_issus_"+id).parent().removeAttr("class").addClass("error_row");
			error = true;
		} else {
			$("#date_of_issus_"+id).parent().removeAttr("class");
		}
		
		if(error==true) {
			$("#error_msg").show();
		} else {
			$("#error_msg").hide();
		}
		
		return error;
	}
	