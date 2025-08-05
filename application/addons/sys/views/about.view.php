<style>

* {
  -moz-box-sizing: border-box;
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
.td_oval {
  position: relative;
  
  margin: 2%;
  overflow: hidden;
  width: 490px;
}
.td_oval img {
  max-width: 100%;
  
  -moz-transition: all 0.6s;
  -webkit-transition: all 0.6s;
  transition: all 0.6s;
}

.td_oval:hover img {
  -moz-transform: scale(1.1);
  -webkit-transform: scale(1.1);
  transform: scale(1.1);
}
	
</style>	
	
	
	<div style="text-align: justify;">
		<span class="closeAll" id="about">
			<!-- What‘s included -->
			<!--
			<br />
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
			
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?/*=$this->app->language("included");*/?> 
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#9728;</span>
				
			</p>
			
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%; " ><?/*=$this->app->language("free_wine");*/?></p>
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%; " ><?/*=$this->app->language("free_wifi_1");*/?></p>
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%; " ><?/*=$this->app->language("free_drone");*/?></p>
			<br />
			-->
			<!-- End of What‘s included -->
			<!-- Everybody is invited -->
			
			
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
			
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("everybody_invited");?> 
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#10084;</span>
				
			</p>
			
			

			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" ><?=$this->app->language("tour_p_1");?></p>
			<br />
			<!--
			<p 	style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;"><?/*=$this->app->language("tour_p_2");*/?></p>
			-->	
			
			<!-- End of everybody is invited -->
			
			<!-- Start time -->
			<!--
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
				
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?/*=$this->app->language("start_time");?>
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#9749;</span>
			</p>
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("every_day_at");?></p>
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red" ><?=$this->app->language("start_english");?></span></p>
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red" ><?=$this->app->language("start_russian");?></span></p>
			
			<p  style="color:#ec8238 !important; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("italian_tour");?> <a href="" style="color:red" class="contacts"><?=$this->app->language("contact_us");*/?></a></p>
			<br />
			-->
			<!-- End of start time -->
			
			
			
			<!-- MEET YOUR GUIDE -->
			<!--
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
				
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?/*=$this->app->language("meed_your_guide");?>
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#10004;</span>
			</p>
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("guide_wears");*/?></p>
			<br />
			-->
			<!-- End of MEET YOUR GUIDE -->
			
			<!-- Fees -->
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
				
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("fees");?>
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#36;</span>
			</p>
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("tips_text");?></p>
			<p  style="color:red; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("tips_text_1");?></p>
			
			<div class="BookNow" id="book_tour_1" style="background-color: #ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" >	<?=$this->app->language("book_a_free_tour");?> </div>
			
			<a target="_blank" class="link-style"  href="<?=$this->lib->url->url($this->app->language('offers_url'));?>" >
				<div class="BookNow" id="" style="background-color: #ec8238 !important;" >	<?=$this->app->language("our_offers");?> </div>
			</a>
			
			<br />
			<!-- End of TIPS -->
			
			
			
			<!-- Classic tour covers -->
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("tour_covers");?>
				</span>
				
				<span style="font-size: 200%; color: #ec8238 !important;">&#9788;</span>
				
			</p>
			
			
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
					<span style="font-size: 200%; color: #ec8238 !important;">&#9786;</span>
				</p>
				<br />
			<!-- End of Classic tour covers -->
				
			
			<!-- Some useful tips for guests  -->
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("useful_tips");?>
				</span>
				
				<span style="font-size: 200%; color: #ec8238 !important;">&#9812;</span>
				
			</p>
			
			
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">&#10112;</span> 
					<?=$this->app->language("make_sure");?>
				</p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">&#10113;</span> 
					<?=$this->app->language("we_help_you");?>
				</p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">&#10114;</span>
					<?=$this->app->language("free_wifi");?>
				</p>
				
				<!--
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">&#10115;</span>
					<?/*=$this->app->language("our_free_wifi");*/?>
				</p>
			
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">&#10116;</span>
					<?/*=$this->app->language("private_free_tour");*/?>
				</p>
				-->
			
			
			
<!--
			
			<div class="boss" style="width: 100%">

					<div class="friend" style=" border: none" id="tour_1b">
					
						<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
							<div style="margin-top: 3%;"><h3 style="color: #ec8238 !important"><?/*=$this->app->language('tour_1');*/?></h3></div>	
						</span>

						<div class="td_oval" style="width: inherit;">
						
							<img style="opacity: 1;" alt="" class="friend-img" src="<?/*=$this->app->theme_url();*/?>images/middle/tour_1.jpg">	
												
								
										
						</div>			
					</div>
				
					<div class="friend" style=" border: none" id="tour_2b">
						<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
							<div style="margin-top: 3%;"><h3 style="color: #ec8238 !important"><?/*=$this->app->language('tour_2');*/?></h3></div>	
						</span>
					
					
						<div class="td_oval" style="width: inherit;" >
						
							<img style="opacity: 1;" alt="" class="friend-img" src="<?/*=$this->app->theme_url();*/?>images/middle/tour_2.jpg" >	
												
						
										
						</div>			
					</div>
					
				</div>
			
					-->
			
			
			
			
			
			
		<span style="display: true" id="tour_1">	
			
			
			
			<div class="contacts BookNow " id="" style="background-color: #ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" >	<?=$this->app->language("contact_us");?> </div>
			
			
			
			
			
			
			
			<!--
			
				Classic tour book
				
				<div class="BookNow" id="book_tour_1" style="background-color: #ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" >	<?/*=$this->app->language("book_now");*/?> </div>
			-->
			
		</span>
			
			
			
			
			
			
			
			
			
		<span style="display: none" id="tour_2">	
			
			<!-- Hidden treasures tour covers -->
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("hidden_treasures_covers");?>
				</span>
				
				<span style="font-size: 200%; color: #ec8238 !important;">&#9788;</span>
				
			</p>
			
			
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("catholic_church");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("rd_theatre");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("jewish_museum");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("gudiashvili_square");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("church_bethlehem");?></p>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("pagan_temple");?></p>

				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; margin-left: 5%;" >&bull; <?=$this->app->language("and_a_lot_more");?>
					<span style="font-size: 200%; color: #ec8238 !important;">&#9786;</span>
				</p>
			
			
			
			
			
			<!-- Start time -->
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
				
				<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
					<?=$this->app->language("start_time");?>
				</span>
				<span style="font-size: 200%; color: #ec8238 !important;">&#9749;</span>
			</p>
			
			<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  margin-left: 5%;" ><?=$this->app->language("start_every_day_18");?></p>
			
			<div class="BookNow" id="book_tour_2" style="background-color: #ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);" >	<?=$this->app->language("book_now");?> </div>
		
			
		</span>
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
	</span>
	
	
	
	<!-- Venue -->
	<span id="new_venue" class="closeAll">
				
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
					<span style="color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);">
						<?=$this->app->language("venue");?>
					</span>
					
					<span style="font-size: 200%; color: #ec8238 !important;">&#9730;</span>
					
				</p>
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


