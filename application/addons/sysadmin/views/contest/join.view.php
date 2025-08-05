

<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	 
?>
	
	
<? $this->lib->addons->sys->read_more_headers('contest');	
	
	   $link = $this->app->alias();
?>	

	<img src="<?=$this->app->theme_url()?>images/middle/winer.png" style="width: 100%; opacity: 0.9; filter: alpha(opacity=50)" />



	
	
	

<div class="join_box" style="margin-top: -20%; background-color: #f9f9f9;  position: relative;">
	
	
		<i  style="color: #4CAF50; font-size: 400%; position: relative; float: left;" class="fa">&#xf044;</i>
			<h5 style="color: #4CAF50; margin-right: 12%; text-align: center; margin-top: 3%;"><?=$this->app->language("r_w_competition");?></h5> 
	<div style="text-align: center;">
		<form id="#contactForm" data-role="none" >	
			<input type="text" name="name"  id="name"   class="join_input" data-role="none" placeholder="<?=$this->app->language("your_name");?>"/>
			
			
			<input type="text" name="email" id="email"  class="join_input" data-role="none" placeholder="<?=$this->app->language("your_email");?>"/>
			<div class="prompt_box" id="box_email" style="display:none"  >
				<?=$this->app->language('specify_email');?>
			</div>

			<input type="text" name="title" id="title"  class="join_input" data-role="none" placeholder="<?=$this->app->language("title_of_review");?>"/>
			<div class="prompt_box" id="box_title" style="display:none"  >
				<?=$this->app->language('title_should_match');?>
			</div>
			
			<input type="text" name="alias" id="alias"  class="join_input" data-role="none" placeholder="alias" />
		
			
			<textarea name="review" id="review" placeholder="<?=$this->app->language("copy_and_paste_your_review");?>*" data-role="none" class="join_textarea" ></textarea>
			<div class="prompt_box" id="box_review" style="display:none"  >
				<?=$this->app->language('review_should_match');?>
			</div>
			
			<div id="social_box" style="width: 85%; margin: auto;">
				
			
				<div class="" id="box_social_box" style="display:none; margin: auto; margin-top: 1%;"  >
					<?=$this->app->language('specify_review_platform');?>
				</div>
				
				<button title="TripAdvisor" data-role="none" class="Cmedia" id="TA" style="font-size:24px"><i style="color: #589442;" class="fa fa-tripadvisor"></i>&nbsp;&nbsp;<input style="display: none" value="0" type="checkbox" id="TA_1" name="TA_1" data-role="none" class="social_checkbox" /> </button>
				&nbsp;
				<button title="Google" data-role="none" class="Cmedia" id="GP" style="font-size:24px; opacity: 0.8; filter: Alpha(opacity=50); /* IE8 and earlier */"><i style="color: #c73112;" class="fa fa-google-plus"></i>&nbsp;&nbsp;<input style="display: none" value="0" type="checkbox" id="GP_1" name="fb" data-role="none" class="social_checkbox" /> </button>
				&nbsp;
				<button title="Facebook" data-role="none" class="Cmedia" id="FB" style="font-size:24px"><i style="color: #23527c;" class="fa fa-facebook-official"></i>&nbsp;&nbsp;&nbsp;&nbsp;<input style="display: none"value="0" type="checkbox" id="FB_1" name="fb" data-role="none" class="social_checkbox" /> </button>
				
			</div>
			
			
			<span id="file_options" data-role="none">
				<div id="allowed_img_formats" style=" margin-left: 7%;
							text-align: left;
							border-radius: 6px;
							 padding: 0.5% 1%;
							 border-color: rgba(0,0,0,0.2);
							 border: 1px solid transparent;
							 font-size:24px
				">
				<?=$this->app->language('allowed_img_formats');?> jpg, png
				
				
				
				</div>
				<div style="
				">  			
					<input data-role="none" name="file" id="file" class="show join_input" type="file"
					style="			
				 border-radius: 6px;
				 padding: 0.5% 1%;
				 border-color: rgba(0,0,0,0.2);
				 border: 1px solid transparent;
				 font-size:24px;
				 text-align: left !important;
				  " 
					/> 
				</div>
			</span>
			<br />
			
			
			
				<div style="margin-left: 7.5%; float: left" class="g-recaptcha" data-sitekey="6Le37hEUAAAAAFRtd71pHp5vfjcjqBE7zomIstMj"></div>
				<span id="captcha" style="	display:none;
											color:red;
											float: right;
											// margin-right: 25%;
											margin-top: 3%;" >
					 <?=$this->app->language("human_verification");?>
				</span>

				
			<div style="padding-top: 15%; margin: auto; padding-bottom: 5%; width: 85%">	
				<span style="position: relative; float: right; margin-right: 5%;" class="tft_policy" ><?=$this->app->language("tft_policy");?></span>
				<input  type="checkbox" name="rules" id="rules" value="0" class="join_inpu11t" style="position: relative; float: left;" />	
			</div>	
			
			
			<div id="submit_1" style="	display:none;
										background-color: #4caf50;
										color: white;	
			"  ><?=$this->app->language("submit");?></div>
			
			<div id="loader" style="display:none; color: #4CAF50" > <i class="fa fa-spinner fa-spin" style="font-size:50px; color: #4CAF50"></i>&nbsp;<?=$this->app->language("Loading...");?></div>
			
			<div id="deny" style="	background-color: #4caf50;
									color: white;
									opacity: 0.1; filter: Alpha(opacity=50);
									" 
									
									><?=$this->app->language("submit");?> </div>
		</form>
	</div>			

	
	

	
	

</div>			







<? $this->lib->addons->sys->footer('contest');	 ?>
		






