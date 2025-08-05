

<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	 
?>
	
	
<? $this->lib->addons->sys->read_more_headers('contest');	
	
	   $link = $this->app->alias();
?>	

	<img src="<?=$this->app->theme_url()?>images/middle/winer.png" style="width: 100%; opacity: 0.9; filter: alpha(opacity=50)" />



	
	
	

<div class="join_box" style="margin-top: -3%; background-color: #f9f9f9;  position: relative;">
	
	
	<div style="text-align: center;">
		<form id="#contactForm" data-role="none" >	
			<h5 style="text-align: center;"><?=$this->app->language("r_w_competition");?></h5> 
			<input type="text" name="name"  id="name"   class="join_input" data-role="none" placeholder="<?=$this->app->language("your_name");?>"/>
			<div class="prompt_box" id="box_name" style="display:none"  >aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</div>
			
			
			<input type="text" name="email" id="email"  class="join_input" data-role="none" placeholder="<?=$this->app->language("your_email");?>"/>
			<div class="prompt_box" id="box_email" style="display:none"  >aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</div>
			<br />
			<br />
			<input type="text" name="title" id="title"  class="join_input" data-role="none" placeholder="<?=$this->app->language("title_of_review");?>"/>
			<div class="prompt_box" id="box_title" style="display:none"  >aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</div>
			
			
			
			<button onclick="login()" id="kkkk" class="fb_button" data-role="none" >
						<i class="fa fa-facebook-official" style="font-size:24px;"></i>
						<span style="font-size:24px; padding-left: 10px; font-weight: normal;">
						<?=$this->app->language('log_in');?>
						</span>
						</button>
			
			
			<textarea name="review" id="review" placeholder="<?=$this->app->language("copy_and_paste_your_review");?>*" data-role="none" class="join_textarea" ></textarea>
			<div class="prompt_box" id="box_review" style="display:none"  >aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</div>
			
			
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
											margin-right: 25%;
											margin-top: 3%;" >
					&lArr; &nbsp;<?=$this->app->language("human_verification");?>
				</span>
			<div id="submit_1"  ><?=$this->app->language("submit");?></div>
			<div id="loader" style="display:none" ><?=$this->app->language("Loading...");?></div>
		</form>
	</div>			

	
	

	
	

</div>			


<?=$this->lib->addons->sys->footer();?>	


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

	
	
	
