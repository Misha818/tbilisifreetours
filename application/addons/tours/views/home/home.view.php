<?

	$this->lib->addons->sys->read_more_headers('home_new');
	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	 
	 	
		
		
<span class="sections closeAll">
		
<?	
	
	// Slides 
	// $this->lib->addons->sys->MainSlides();
	
	
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;	
 if ($detect->isMobile() OR $detect->isTablet()) {
	 $br = '<br />';
	 $new_box = '';
?>			

 
	<div class="w3-content" style="max-width:1476px; position:relative">
					
		<div style="display: true;" class="w3-display-container mySlides">
		
		
			<img  itemprop="image"  alt="<?=$this->app->language('sulfur_baths');?>" src="<?=$this->app->theme_url()?>images/slide/mobile/sulfur_baths.jpg" style="width:100%; position: relative; margin: 0;" class="bg" >
							<div  class="offers display-bottomright " style="background-color:#fac796 !important; cursor:pointer; 
				padding-top: 20px!important;
				padding-bottom: 20px!important; position: relative;
				right: 0;
				bottom: 0;
				text-align: center ">
				

				
				
				<span class="everybody" style="font-size:200%;  color: white"><?=$this->app->language('tft_title');?></span>
					</div>	
							
				
		
		</div>	
	</div>
	
	
	<div class="w3-center w3-display-bottomleft" style="width:100%">
		
		<span style="display:none;" class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(3)" id="3"></span>
		<span style="display:none;" class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(2)" id="2"></span>
		<span style="display:none;" class="hover-white w3-badge demo w3-border w3-transparent w3-white" onclick="currentDiv(1)" id="1"></span>
	
	</div>
<?
	} else {
		$br = '';
		$new_box = 'new_box';
		
?>	
	<input type="hidden" id="PC" value="1" />
	<div class="w3-content" style="max-width:1476px;position:relative">
			<div style="display: true;" class="w3-display-container mySlides">
						  
				<img  itemprop="image" alt="<?=$this->app->language('sulfur_baths')?>" src="<?=$this->app->theme_url()?>images/slide/sulfur_baths.jpg" style="width:100%" >
				
				
				<a target="_blank" class="link-style"  href="<?=$this->lib->url->url($this->app->language('offers_url'));?>" >
					<div class="w3-display-bottomleft  w3-container w3-padding-16 w3-transparent box" style="background-color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80); cursor:pointer">
						<span style="font-size: 250%;  color: white" >
							<?=$this->app->language('start_english').'<br /><h1>'.$this->app->language('start_russian');?></h1> 
						</span>	
					</div>
				</a>	
				
				<div class="everybody scroll w3-display-bottomright w3-large w3-container w3-padding-16 w3-transparent" style="background-color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80); cursor:pointer; ">
					<span style="font-size: 220%;  color: white; opacity: 1;" ><?=$this->app->language('tft_title');?></span> 
				</div>
			</div>
	</div>	
	
	
	

 
	<div class="w3-center w3-display-bottomleft" style="width:100%">
		
		<span class="hover-white w3-badge demo w3-border w3-transparent w3-white" onclick="currentDiv(1)" id="1"></span>
		<span class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(2)" id="2"></span>
		<span class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(3)" id="3"></span>
	
	</div>

	
	
	
	
	
	
<?
	}
?>

	</span>
<?	
	// Social Widgets
	// $this->lib->addons->sys->social_widgets(Null, $this->func);
?>	
	
	<input type="hidden" name="mark" value="<?=$this->func;?>" />
	
	
	
	
	



<!--
<div id="tar" style="margin-top: 4%; box-shadow: none; border: none;" >
-->


<div style="" class="w3-display-container" >
		





<!--
<div style="text-align: center;">
	<img style="margin-top: -5%; opacity: 0.9; filter: Alpha(opacity=90);    margin-bottom: -5%;" src="" />
</div>
-->

<div style="text-align: center; " >

</div>	
	
	
	
		<div id="big_about" class="<?=$new_box?>">
		

		
	
	
	<!-- About -->
	<button value="about" id="accordion_about" data-role="none" style="margin: 0 15%;  text-align: center; width:72%; background-color: <?=$this->lib->addons->sys->main_color();?>; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("about");?></button>
		<div class="panel" id="panel_about" style="width: 72%; margin: 0% 15%" >
			
				
			
					
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
			
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" ><?=$this->app->language("tour_p_1");?></p>
				<br />
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color: <?=$this->lib->addons->sys->main_color();?>;">&#128339; <?=$this->app->language("start_time");?></span>
					
					<br />
					
					<?=$this->app->language("tour_p_2");?>
				</p>
				
				
				
			</p>
		
	
		</div>
	
	<!-- Fees -->
	<button value="fees" id="accordion_fees" data-role="none" style="margin: 0 15%;  text-align: center; width:72%; background-color: <?=$this->lib->addons->sys->main_color();?>; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("fees");?></button>
		<div class="panel" id="panel_fees" style="width: 72%; margin: 0% 15%" >
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("tips_text");?></p>
			<p  style="color:red; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("tips_text_1");?></p>
			
			
	
		</div>
	
	
	<!-- Tour covers -->
	<button value="tour_covers" id="accordion_tour_covers" data-role="none" style="margin: 0 15%;  text-align: center; width:72%; background-color: <?=$this->lib->addons->sys->main_color();?>; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("tour_covers");?></button>
		<div class="panel" id="panel_tour_covers" style="width: 72%; margin: 0% 15%" >
		
			
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("old_town");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("freedom_square");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("old_city_wall");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("theatre_tower");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("peace_bridge");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("europe_park");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("narikala_fortress");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("kartlis_deda");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("waterfall_leghvtakhevi");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("and_a_lot_more");?>
				</p>
				
		</div>
	
	
	<!-- Book-a-free-tour Book -->
	<button  id="accordion_book_a_free_tour" data-role="none" style="margin: 0 15%;  text-align: center; width:72%; background-color: <?=$this->lib->addons->sys->main_color();?>; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600; padding: 18px; border: none" class="book"><?=$this->app->language("book_a_free_tour");?></button>
		
	
	
	<!-- Venue -->
	<button value="venue" id="accordion_venue" data-role="none" style="margin: 0 15%;  text-align: center; width:72%; background-color: <?=$this->lib->addons->sys->main_color();?>; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("venue");?></button>
		<div class="panel" id="panel_venue" style="width: 72%; margin: 0% 15%" >
			
				
			
					<span id="new_venue" class="closeAll">
								
							
								<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("we_start");?></p>
								
								
								<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" >(<?=$this->app->language("scroll_down_to_read_more");?>)</p>

								<img src="<?=$this->app->theme_url()?>images/middle/town-hall.jpg" style=" width: 100%; height: auto; margin-bottom: 10px;" />
								<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" ><?=$this->app->language("tour_p_6");?></p>
								<div style="width:100%; text-align: center;">
								<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2979.278754368424!2d44.79959111543538!3d41.69291767923735!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x364af6b776fb028!2sTbilisi+free+tours!5e0!3m2!1sen!2s!4v1475526095836" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
								</div>
													
								
								<br />
							
							
					
					
					</span>	
			
		
	
		</div>
	
		
			<div class="con closeAll" id="con" style="text-align: justify; text-align: center; display:none"  >		

				<p  style="text-align: justify; width: 83%; margin: 5% 10% 5% 10%; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
					<?=$this->app->language("feel_free_contact");?>
				</p>
			
		
				<?$this->lib->addons->sys->contacts();?>
			</div>	

			<div id="book"  style="text-align: justify; display:none" class="closeAll" >

				
				
			<!-- For PHP comment look /*=$this->app->language("book_now");    AND  =$this->app->language('submit');*/  -->
			
			
			

					<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
		
						<span style="color:<?=$this->lib->addons->sys->main_color();?> !important; opacity: 0.8; filter: alpha(opacity=80);">
							<?=$this->app->language("book_now");?>
						</span>
						
						
						<span style="font-size: 200%; color: <?=$this->lib->addons->sys->main_color();?> !important;">&#9997;</span>
					</p>
				<p  style="font: italic 12px/30px Georgia, serif;	font-size: 100%" ><?=$this->app->language("tour_reservations");?></p>
			
				<span style="color:<?=$this->lib->addons->sys->main_color();?> !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("booking_difficulties");?>
					<a href="" style="color:red" class="contacts ui-link"><?=$this->app->language("contact_us");?></a>
				</span>
				
				<span style="display:none; color:red !important" id="fix-booking">
					<br />
					<p style="font: italic 12px/30px Georgia, serif;	font-size: 100%"><?=$this->app->language("please_complete");?></p>
				</span>
					
					
			<div id="forma" class="forma booking"  method="post" data-role="true"  >


			
			<!-- Date -->
			
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
	
	


<script type="text/javascript">

 $( document ).ready(function() {
	
<?

if ($this->app->language() == 'en') {
	$datesToDisable = '[ 1, 2, ,4, 6, 7]';
}
	

if ($lang == 'ru') {
	$datesToDisable = '[ 1, 3, 5, 7 ]';
}

$min = Date('Y,n,j');
?>	
	
	var datesToDisable = <?=$datesToDisable;?>
	
	$('.datepicker').pickadate(
	
	{
	  formatSubmit: 'dd/mm/yyyy',
	  monthsFull: ['<?=$this->app->language('january');?>', '<?=$this->app->language('february');?>', '<?=$this->app->language('march');?>', '<?=$this->app->language('april');?>', '<?=$this->app->language('may');?>', '<?=$this->app->language('june');?>', '<?=$this->app->language('july');?>', '<?=$this->app->language('august');?>', '<?=$this->app->language('september');?>', '<?=$this->app->language('october');?>', '<?=$this->app->language('november');?>', '<?=$this->app->language('december');?>'],
	  weekdaysShort: ['<?=$this->app->language('sun');?>', '<?=$this->app->language('mon');?>', '<?=$this->app->language('tue');?>', '<?=$this->app->language('wed');?>', '<?=$this->app->language('thu');?>', '<?=$this->app->language('fri');?>', '<?=$this->app->language('sat');?>'],
	  today: '<?=$this->app->language('today');?>',
	  clear: '<?=$this->app->language('clear');?>',
	  close: '<?=$this->app->language('close');?>',
	  disable: datesToDisable,
	  min: '<?=$min;?>', 
	  hiddenName: true
	});
	
	// $('.datepicker').get(datesToDisable, disable);
	
	
	

	});
 	
	
	
	
	
	
		



// $input.pickadate(objectName)
	
	</script>
				
			
			
                <input
				data-role="none"
                    id="input_01"
                    class="datepicker"
                    name="visitdate"
                    type="text"
                    autofocuss
					placeholder="<?=$this->app->language('date');?>"
                />

			
			
			
			
			
			<!-- Tour -->
<?
		if($this->app->language() == 'en') {
			$tour_value = '5';
		}
		
		if($this->app->language() == 'ru') {
			$tour_value = '6';
		}			
?>			
		
			<input type="hidden" name="tour" id="tour" value="<?=$tour_value;?>"/>
			
					
					
	<!-- Check for spot -->

		<span id="booking_form"></span>
		
<div  class="common_submit"  id="check_spot" style="width: 98%; background-color:<?=$this->lib->addons->sys->main_color();?> !important; opacity: 0.8; filter: alpha(opacity=80);" ><?=$this->app->language('check_spot');?></div>
<div style="display:none"   id="myloader" class="myloader" ></div>


			

			
			
			</div>
		</div>
		
		
		<!-- END of Book-a-free-tour  -->
		
		


				
	
</div>

<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].onclick = function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight){
  	  panel.style.maxHeight = null;
    } else {
  	  panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  }
}




$('body').on('click', '.accordion',	function() {
	
	var target = $(this).attr('value');	
	
	
$("#accordion_"+target).slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$("#accordion_"+target).offset().top
						},
					'slow'	
						)
});

</script>

		
		
	
	
	
	
	
	
	
	
	
	
	
	
	
	

	
	<?
	$offer_alias = $this->lib->alias->get($this->app->alias());
	if ($offer_alias['params'] == 'id/offers') {
	
		
	
	
	
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$new_box = '';
				
		} else {
			$new_box = 'new_box';
			
		}
		
	
	
	?>
		
	
		<div id="offer" class="<?=$new_box;?>"  >
		
<br />
<br />
<br />
<br />
<br />
<br />
			<h3 style="text-align: center;"><?=$this->app->language('one_day_tours');?></h3>
				
				
			<? $this->lib->addons->sys->action_offers('16', '1'); ?>			
				

			<h3 style="text-align: center;"><?=$this->app->language('transfers');?></h3>
			<br />
			
			<div class="boss" style="">

				<a target="_blank" href="<?=$this->lib->url->url($this->app->language('transfers_in_georgia'));?>" title="<?=$this->app->language('transfers');?>" class="ui-link">	
					<div class="" style=" border: none;  ">
						<div class="td_oval" style="width: 100%;">

									
										<img style="margin: auto;
													left: -100%;
													right: -100%;
													top: -100%;
													bottom: -100%;
													// width: 350px;
													// height: 240px;
													object-fit: cover;
										" alt="<?=$this->app->language('transfers');?>" class="friend-img" src="<?=$this->app->app_url();?>/images//transfer.jpg">	
															
											
																	
				
											
													
											
						</div>
					</div>
					
					</a>
					</div>

					
<br />
				<h3 style="text-align: center;"><?=$this->app->language('tbilisi_tours');?></h3>	
				<? $this->lib->addons->sys->action_offers('19', '1'); ?>	
<br />
		</div>
		
		
<?

	}
/*

	if (!$this->app->alias()) {

		if($this->func !== 'offer') {
			
		?>		
				<div id="" class="new_box"  >
				
						<? 
						// Slide offers
						$this->lib->addons->sys->action_offer();
						?>			
		<br />
				</div>
		<?	
		}

	}		
	*/	
?>

<? /*$this->lib->addons->sys->read_more_headers('tours');*/?>		
	
								
		
			




			<!-- For PHP comment look /*=$this->app->language("book_now");    AND  =$this->app->language('submit');*/  -->
			<!--
			
			
				<div id="book"  style="text-align: justify; border: none; box-shadow: none;" class="closeAll" >

					<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
		
						<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
							<?/*=$this->app->language("book_now");?>
						</span>
						
						
						<span style="font-size: 200%; color: #ec8238 !important;">&#9997;</span>
					</p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%" ><?=$this->app->language("tour_reservations");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%" ><?=$this->app->language("come_in_advance");?></p>
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("booking_difficulties");?>
					<a href="" style="color:red" class="contacts ui-link"><?=$this->app->language("contact_us");?></a>
				</span>
				
				<span style="display:none; color:red !important" id="fix-booking">
					<br />
					<p style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%"><?=$this->app->language("please_complete");?></p>
				</span>
					
					
			<div id="forma" class="forma booking"  method="post" data-role="true"  >



			<!-- Name -->
			<input data-role="none" name="name" type="text" id="name" placeholder="<?=$this->app->language('name');?>" />


			<!-- Email -->
			<input data-role="none" name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" />

			<!-- Find -->
			<input data-role="none" name="find" type="text" id="find" placeholder="<?=$this->app->language('how_find');?>" />

			
			
			<!-- Tour -->
		

			<? $this->lib->addons->sys->get_tour();?>	
			
			<!-- Number of people -->

			
			<select data-role="none" iname="number" id="number" class="selectpicker"  style="font-style:italic;"  >
				
				<option  value="" style="font-style:italic;" ><?=$this->app->language('number_of_people');?></option>
<?
					$np = 1;
					do{
?>
				<option  value="<?=$np;?>" style="font-style:italic;" ><?=$np;?></option>

<?						
					$np++;	
					}while($np<13)	
?>	
				
			  
			</select>  
			
			
			
			<!-- Country -->
			<select data-role="none" id="country" name="country" class="selectpicker" data-live-search="true" style="font-style:italic;"  >
			
			  <option  value="" style="font-style:italic;" ><?=$this->app->language('country');?></option>
<?
			while($row = $db->assoc($this->result)){
?>				
			  <option value="<?=$row['id']?>"><?=$row['country_name'];?></option>
<?				
			}

?>			
			</select>
			
			
			
			<!-- Date -->
			
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
	
	


<script type="text/javascript">

 $( document ).ready(function() {

	$('.datepicker').pickadate({
  formatSubmit: 'dd/mm/yyyy',
  monthsFull: ['<?=$this->app->language('january');?>', '<?=$this->app->language('february');?>', '<?=$this->app->language('march');?>', '<?=$this->app->language('april');?>', '<?=$this->app->language('may');?>', '<?=$this->app->language('june');?>', '<?=$this->app->language('july');?>', '<?=$this->app->language('august');?>', '<?=$this->app->language('september');?>', '<?=$this->app->language('october');?>', '<?=$this->app->language('november');?>', '<?=$this->app->language('december');?>'],
  weekdaysShort: ['<?=$this->app->language('sun');?>', '<?=$this->app->language('mon');?>', '<?=$this->app->language('tue');?>', '<?=$this->app->language('wed');?>', '<?=$this->app->language('thu');?>', '<?=$this->app->language('fri');?>', '<?=$this->app->language('sat');?>'],
  today: '<?=$this->app->language('today');?>',
  clear: '<?=$this->app->language('clear');?>',
  close: '<?=$this->app->language('close');?>',
   hiddenName: true
	});
	});
 	
	
	</script>
				
			
			
                <input
				data-role="none"
                    id="input_01"
                    class="datepicker"
                    name="visitdate"
                    type="text"
                    autofocuss
					placeholder="<?=$this->app->language('date');?>"
                />

				
				


	
			
					
					
	<!-- Submit -->


<div   id="submit" style="width: 98%; background-color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" ><?=$this->app->language('submit');*/?></div>
<div style="display:none"   id="myloader" class="myloader" ></div>


			

			
			
			</div>
		</div>
		-->
		
		<!-- END of Book-a-free-tour Book -->
		
		
		<?=$this->lib->addons->sys->footer('main');?>
		

<script type="text/javascript">




/* Open the sidenav */
function openNav() {
    document.getElementById("mySidenav").style.width = "100%";
}

/* Close/hide the sidenav */
function closeAllNav() {
    document.getElementById("mySidenav").style.width = "0";
}

</script>

<script>
var slideIndex = 1;
showDivs(slideIndex);

function plusDivs(n) {
  showDivs(slideIndex += n);

}

function currentDiv(n) {
  showDivs(slideIndex = n);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("demo");
  if (n > x.length) {slideIndex = 1}
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
     x[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
     dots[i].className = dots[i].className.replace(" w3-white", "");
  }
  x[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " w3-white";
}



</script>

<script>
var myIndex = 0;
carousel();

function carousel() {
	
    var i;
    var x = document.getElementsByClassName("mySlides");
	var newid = 0;
	
    for (i = 0; i < x.length; i++) {

		x[i].style.display = "none";
				var id = document.getElementsByClassName("w3-white")[0].id;


				
				
			if (i == 1) {	
			
				if (id == 'f1') {
					
					$('#f1').attr('id','1');

				} 

				else if (Number(id) == 3) {
					
					newid = Number('1');


				} else {
					newid = Number(id)+1;
				}
				
				newid = newid.toString();
				

				$("#"+id).removeClass("w3-badge demo w3-border w3-transparent w3-hover-white w3-white");
				
				$("#"+id).addClass("w3-badge");
				$("#"+id).addClass("demo");
				$("#"+id).addClass("w3-border");
				$("#"+id).addClass("w3-transparent");
				$("#"+id).addClass("w3-hover-white");
				
				$("#"+newid).removeClass("w3-badge demo w3-border w3-transparent w3-hover-white");
				
				$("#"+newid).addClass("w3-badge");
				$("#"+newid).addClass("demo");
				$("#"+newid).addClass("w3-border");
				$("#"+newid).addClass("w3-transparent");
				$("#"+newid).addClass("w3-hover-white");
				$("#"+newid).addClass("w3-white");
				
			}	
			   
    }
    myIndex++;
    if (myIndex > x.length) {myIndex = 1}
    x[myIndex-1].style.display = "block";
    
	
	
	
	setTimeout(carousel, 12000);
	
	
	
	
	
}
</script>
	

  
  
  <!--
  <div data-role="footer" data-position="fixed">
  
  
  
    <div id="TA_socialButtonIcon690" class="TA_socialButtonIcon">
<ul id="odRR4y" class="TA_links Uq9ubH">
<li id="4dB3F3RzFKXc" class="wIveCTB">
<a target="_blank" href="https://www.tripadvisor.com/Attraction_Review-g294195-d11717070-Reviews-Tbilisi_Free_Tours-Tbilisi.html"><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/socialWidget/64x64_green-21690-2.png"/></a>
</li>
</ul>
</div>
<script src="https://www.jscache.com/wejs?wtype=socialButtonIcon&amp;uniq=690&amp;locationId=11717070&amp;color=green&amp;size=lg&amp;lang=en_US&amp;display_version=2"></script></h1>
  
  
  


  
  
  
  
  
  
  </div>-->
  </div>