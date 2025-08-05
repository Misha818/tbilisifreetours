	function check_sn(){

		var check_user = ['01-1', '02-1', '02-2', '02-3', '03-1', '03-2', '03-3', '04-1', '04-2', '04-3', '05-1', '05-2', '05-3',
						 '05-4', '05-5', '06-1', '06-2', '06-3', '06-4', '06-5', '07-1', '07-2', '07-3', '08-1', '08-2', '08-3', 
						 '08-4', '08-5', '08-6', '09-1', '09-2', '09-3', '09-4', '10-1', '10-2', '11-1', '11-2', '11-3', '11-4'];
							
		var andznagri_seria = $('#andznagri_seria').val();
		andznagri_seria--;
		
		var user = '<?=$this->lib->session->get('username', 'user');?>';
		
		if (check_user['andznagri_seria']==user) {
			$('#sn_error').html('');
		} else {
			$('#sn_error').html('Ստուգեք օգտվողի և անձնագրի սերիայի համապատասխանությունը:');
		}
	}
	
	function accept() {
		$('#accept_data, #accept_data_new').click(function(){
			$('#accept_result').show();
			$('#step2_div').hide();
			
			$('#edit_data').click(function(){
				$('#reg_form').show();
				$('#accept_result').hide();
				$('#irav_result').html('');
				$('#fiz_result').html('');
			});

			$('#r_thh').html($('#thh').val());
			$('#r_andznagri_seria').html($('#andznagri_seria option:selected').text());
			$('#r_andznagri_hamar').html($('#andznagri_hamar').html());
			$('#r_cnndian_taretiv').html($('#cnndian_taretiv').val());
			
			$('#r_ser').html(function(){
				if ($('#ser:checked').val()==1) {
					return 'Արու';
				} else {
					return 'Էգ';					
				}
			});

			$('#r_cnndian_tvyalner').html(function(){
				if ($('#cnndian_tvyalner:checked').val()==1) {
					return 'Բնական';
				} else {
					return 'Արհեստական';					
				}
			});
			
			$('#r_animal_cat').html($('#animal_cat option:selected').text());
			$('#r_ax_animal_cat').html($('#ax_animal_cat option:selected').text());

			$('#r_cexy').html($('#cexy option:selected').text());
			$('#r_tarberich_nshanner').html($('#tarberich_nshanner').val());
//			$('#r_reg_trvac_e').html($('#reg_trvac_e').val());
			$('#r_marz').html($('#marz option:selected').text());
			$('#r_shrjan').html($('#shrjan option:selected').text());
			$('#r_hasce').html($('#hasce').val());
			$('#r_trman_amsativ').html($('#trman_amsativ').val());
			$('#r_thh_hayr').html($('#thh_hayr').val());
			$('#r_thh_mayr').html($('#thh_mayr').val());
			$('#r_anasnabuij').html($('#anasnabuij').val());


		});
	}




	$(document).ready(function(){


		$("#thh_hayr").keyup(function() {
			if ($("#thh_hayr").val().length > 4) {
				 
				var search = $("#thh_hayr").val();
				
				$('#father_autocomplete').html('Loading...');
				$.ajax({
				  type: "POST",
				  async: false,
				  url: "<?=$this->lib->url->url('animals', 'getparents', false, true); ?>",
				  data: '&search='+search,
				  success: function(data){
					if (data!='') {
						data = JSON.parse(data);
						var auto = '<ul id="complate_father" autocomplete="on" class="ui-autocomplete">';
							$.each(data, function() {
								auto =  auto + '<li class="li-autocomplete" autocomplete="on" data-value="' + this.value + '"><a href=""><?=$this->language('AIDs', 'animals');?> ' + this.value + ' <?=$this->language('Pass_number', 'animals');?> ' + this.name + '</a></li>';
							});
								
							auto = auto + '</ul>';
							$('#father_autocomplete').html(auto);
						
							$("#complate_father").on("click", "a", function(e) {
								e.preventDefault();
								var $this = $(this).parent();
								$this.addClass("select").siblings().removeClass("select");
								$("#thh_hayr").val($this.data("value"));
								$("#father_autocomplete").html('');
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
	
	
		$("#thh_mayr").keyup(function() {
			if ($("#thh_mayr").val().length > 4) {
				 
				var search = $("#thh_mayr").val();
				$('#mother_autocomplete').html('Loading...');				
				$.ajax({
				  type: "POST",
				  async: false,
				  url: "<?=$this->lib->url->url('animals', 'getparents', false, true); ?>",
				  data: '&search='+search,
				  success: function(data){
					if (data!='') {
						data = JSON.parse(data);
						var auto = '<ul id="complate_mother" autocomplete="on" class="ui-autocomplete">';
							$.each(data, function() {
								auto =  auto + '<li class="li-autocomplete" data-value="' + this.value + '"><a href=""><?=$this->language('AIDs', 'animals');?> ' + this.value + ' <?=$this->language('Pass_number', 'animals');?> ' + this.name + '</a></li>';
							});
								
							auto = auto + '</ul>';
							$('#mother_autocomplete').html(auto);
						
							$("#complate_mother").on("click", "a", function(e){
							e.preventDefault();
							var $this = $(this).parent();
							$this.addClass("select").siblings().removeClass("select");
							$("#thh_mayr").val($this.data("value"));
							$('#mother_autocomplete').html('');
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
	
	
	$('#add_to_base').click(function() {
		var thh = $('#thh').val(),
			andznagri_seria = $('#andznagri_seria').val(),

			animal_cat = $('#animal_cat').val(),
			animal = $('#ax_animal_cat').val(),

			andznagri_hamar = $('#andznagri_hamar').html(),
			cnndian_taretiv = $('#cnndian_taretiv').val(),
			ser = $('#ser:checked').val(),
			cnndian_tvyalner = $('#cnndian_tvyalner:checked').val(),
			cexy = $('#cexy').val(),
			tarberich_nshanner = $('#tarberich_nshanner').val(),
			marz = $('#marz').val(),
			shrjan = $('#ax_shrjan').val(),
			hasce = $('#hasce').val(),
			trman_amsativ = $('#trman_amsativ').val(),
			thh_hayr = $('#thh_hayr').val(),
			thh_mayr = $('#thh_mayr').val(),
 			priv_number = $('#tavarater_andzseria').val(),
			serial_number = $('#tavarater_andzhamar').val(),
			anasnabuij = $('#anasnabuij').val(),
			hvhh = $('#hvhh').val();

			if ($('#nerkrvac').is(':checked')) {
				nerkrvac = 1;
			} else {
				nerkrvac = 0;
			}

		var p_data = 'thh='+thh+'&andznagri_seria='+andznagri_seria+'&andznagri_hamar='+andznagri_hamar+'&cnndian_taretiv='+cnndian_taretiv+'&ser='+ser+'&cnndian_tvyalner='+cnndian_tvyalner+
			'&cexy='+cexy+'&tarberich_nshanner='+tarberich_nshanner+'&marz='+marz+'&shrjan='+shrjan+'&hasce='+hasce+'&trman_amsativ='+trman_amsativ+'&thh_hayr='+thh_hayr+'&thh_mayr='+thh_mayr+
			'&priv_number='+priv_number+'&serial_number='+serial_number+'&hvhh='+hvhh+'&animal='+animal+'&animal_cat='+animal_cat+'&anasnabuij='+anasnabuij+'&nerkrvac='+nerkrvac;

		$.ajax({
		  type: "POST",
		  url: "<?=$this->lib->url->url('animals', 'animal_add_to_base', false, true); ?>",
		  data: p_data,
		  success: function(data){
			if (data==1) {
				var url = "<?=$this->lib->url->url('animals', 'animal_all', false, true); ?>";
				$(location).attr('href',url);
			}
		  }
		});
	});

	validator = $("#registration").validate({
		rules: {
			thh: {
				required: true,
				minlength: 12,
				maxlength: 12
			},
			
			animal_cat: {
				required: true,
			},
			
			andznagri_seria: {
				required: true,
			},
				
			ser: {
				required: true,
			}, 
				
			cnndian_tvyalner : {
				required: true,
			},
				
			trman_amsativ: {
				required: true,
				minlength: 8,
				maxlength: 10
			},
			
			cnndian_taretiv: {
				required: true,
				minlength: 8,
				maxlength: 10
			},
			
			marz: {
				required: true,
			},
			
			ax_shrjan: {
				required: true,
			},
			
			anasnabuij: {
				required: true,
			},
			

		},
			
		messages: {
			thh: {
				required: "Խնդրում ենք մուտքագրել ՏՀՀ:",
				minlength: "Նվազագույն երկարությունը պիտի լինի {0} նիշ:",
				maxlength: "Առավելագույն երկարությունը պիտի լինի {0} նիշ:"
			},
			
			animal_cat: {
				required: "Խնդրում ենք մուտքագրել կենդանու տեսակը:",
			},				
			
			andznagri_seria: {
				required: "Մուտքագրեք անձնագրի սերիան:",
			},

			ser:{
				required: "Ընտրեք կենդանու սեռը:",
			},
				
			cnndian_tvyalner: {
				required: "Նշեք կենդանու ծննդյան տվյալները:",
			},
				
			trman_amsativ: {
				required: "Նշեք անձնագրի տրման ամսաթիվը:",
				minlength: "Նվազագույն երկարությունը պիտի լինի {0} նիշ:",
				maxlength: "Առավելագույն երկարությունը պիտի լինի {0} նիշ:"
			},	
			cnndian_taretiv: {
				required: "Նշեք անձնագրի տրման ամսաթիվը:",
				minlength: "Նվազագույն երկարությունը պիտի լինի {0} նիշ:",
				maxlength: "Առավելագույն երկարությունը պիտի լինի {0} նիշ:"
			},
			
			marz: {
				required: "Նշեք կենդանու գտնվելու մարզը:",
			},
			
			ax_shrjan: {
				required: "Նշեք կենդանու գտնվելու համայնքը:",
			},
			
			anasnabuij: {
				required: "Նշեք անասնաբույժի հերթական համարը:",
			},
		
		},

		errorPlacement: function(error, element) {
			error.appendTo(element.parent());
		},
//		errorElement: "div",

	});
		$('#marz').change(function(){
			$('#shrjan').html('Loading...');
			var marz_id = $('#marz').val();
			$.post('<?=$this->lib->url->url('sys', 'get_region', false, true); ?>',{ marz_id: marz_id}, function(data) {
			
				if (data!='0') {
					$('#shrjan').html(data);
				} else {
					$('#shrjan').html('');
				}
			})			
		});

		
		$('#andznagri_seria').change(function(){
			check_sn();
		});


		$('#animal_cat').change(function(){
			$('#animal_sort').html('Loading...');
			var animal_cat_id = $('#animal_cat').val();
			$.post('<?=$this->lib->url->url('sys', 'get_animal_type', false, true); ?>',{ animal_category: animal_cat_id}, function(data) {
				if (data!='0') {
					$('#animal_sort').html(data);
				} else {
					$('#animal_sort').html('');
				}
			})			
		});

		$('#next_step').click(function(){
			valid_res = validator.form();
			if (valid_res) {
				$('#reg_form').hide();
				$('#step_2').show();
				$('#step2_div').show();
			}
		});

		function irav_anc_button_init() {
			$('#irav_anc_button').click(function(){
				var a_hvhh = $('#a_hvhh').val();
				var ltd = $('#ltd').val();
				var herakhos = $('#i_herakhos').val();
				var company_type = $('#company_type').val();				

				// Post form datas
				$.post('<?=$this->lib->url->url('animals', 'irav_anc_add', false, true); ?>',
						{
						hvhh: a_hvhh, 
						ltd: ltd,
						herakhos: herakhos,
						company_type: company_type,						
				}, 
									
				function(data) {
					if (data=='1') {
						$('#irav_result').html('<p style="margin:8px 410px 8px 0; color: #D14836; text-shadow: 1px 1px 0 #FFFFFF;">Ավելացված է</p>');
					} else {
						$('#irav_result').html(data);
						irav_anc_button_init();
					}
				});
		  });			
		}

		function fiz_anc_button_init() {
			$('#fiz_anc_button').click(function() {
					var andzseria = $('#andzseria').val();
					var andzhamar = $('#andzhamar').val();
					var tavarater_anun = $('#tavarater_anun').val();
					var herakhos = $('#herakhos').val();
																															
					// Post form datas
					$.post('<?=$this->lib->url->url('animals', 'fiz_anc_add', false, true); ?>',
						{ 
							andzseria: andzseria, 
							andzhamar: andzhamar,
							tavarater_anun: tavarater_anun,
							herakhos: herakhos
						}, 
													
						function(data) {
							if (data=='1') {
								$('#fiz_result').html('<p style="margin:8px 220px 8px 0; color: #D14836; text-shadow: 1px 1px 0 #FFFFFF;">Ավելացված է</p>');

							} else {
								$('#fiz_result').html(data);
								fiz_anc_button_init();
							}
					});
			});	
		}
		
		$('#trvac_e').change(function(){

			var anc = $('#trvac_e').val();

			if(anc=='1') {
				$('#fiz_anc').show();
				$('#irav_anc').hide();
				
				$('#fiz_anc_check').click(function(){

 					var priv_number = $('#tavarater_andzseria').val();
					var serial_number = $('#tavarater_andzhamar').val();
					
					$.post('<?=$this->lib->url->url('animals', 'fiz_anc_check', false, true); ?>',
						{ 
							tavarater_andzseria: priv_number, 
							tavarater_andzhamar: serial_number,
							from: 'reg'
						}, 
						
						function(data) {
							if (data!='1') {
								$('#fiz_result').html(data);
								$('#irav_result').html('');
							<!-- widget addon="__THIS__" -->
								fiz_anc_button_init();
								
							} else {


								$('#fiz_result').html('<div id="accept_data">Հաստատել</div>');
								accept();
							}
					});	
				});
			} else if(anc=='2'){
				$('#irav_anc').show();
				$('#fiz_anc').hide();

				$('#irav_anc_check').click(function(){
					var hvhh = $('#hvhh').val();
					
					$.post('<?=$this->lib->url->url('animals', 'irav_anc_check', false, true); ?>',
						{ 
							hvhh: hvhh,
							from: 'reg'
						}, function(data) {
							if (data!='1') {
								  $('#irav_result').html(data);
								  $('#fiz_result').html('');
								  irav_anc_button_init();
							} else {
								$('#irav_result').html('<div id="accept_data_new">Հաստատել</div>');
								accept();
							}
					});	
					
				});
			}
		});

	});