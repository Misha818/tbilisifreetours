<?
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
?>


		 
			
		<span style="
			padding: 2%;
			display: block;
			text-align: center;
			z-index: 1;
			transition: 0.3s;
			overflow: hidden;
			bottom: 0;
			position: fixed;
			width: 100%;
			background-color: white;
			;
		">

			<div class="fb-like" data-href="http://tbilisifreetours.com/Review-to-win-competition-by-Tbilisi-Free-Tours" data-layout="button" data-action="like" data-size="large" data-show-faces="true" data-share="true"></div>
			
		</span>

		 
 
 
 


<?
		} else {
?>


<div id="TpAr" 
 style="
	width: 15%;
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
	overflow: hidden;
	margin-bottom: -8%;
    margin-top: 1%;
   
 ">

	
<span style="
	text-decoration: none;
    z-index: 1;
    transition: 0.3s;
    overflow: hidden;
    margin-top: 1%;
    top: 300px;
    position: fixed;
    width: 15%;
	margin-left: 1%
	;
">

	<div class="fb-like" data-href="http://tbilisifreetours.com/Review-to-win-competition-by-Tbilisi-Free-Tours" data-layout="box_count" data-action="like" data-size="large" data-show-faces="true" data-share="true"></div>
	
</span>



<?
		}


?>




</div>	


<!--
<div id="tar" style="margin-top: 4%; box-shadow: none; border: none;" >
-->


<div style="" class="w3-display-container" >
		<img  alt="" src="<?=$this->app->theme_url();?>images/middle/review-to-win-web.png" style="width:100%; position: relative; margin-top: 9%;"  class="" >

		
		
		<div class="read_more" style="margin-top: 4%; box-shadow: none; border: none;" >
				<p style="	text-align: center;
				font-size: 400%;
				font-weight: 700;
				color: #ee3744; 
				margin-left: -1%;
				margin-top: -1%;
				"

				>
		100&nbsp;US Dollars

	</p>
	
	</div>	







<!--
<div style="text-align: center;">
	<img style="margin-top: -5%; opacity: 0.9; filter: Alpha(opacity=90);    margin-bottom: -5%;" src="" />
</div>
-->

<div style="text-align: center; " >

</div>	
	
	
	
	
		<div data-role="none" style="width: 75%; margin: auto" >
			<H2>
				<?=$this->app->language("attend_to_our");?>

				<a style="color: #ef4c57;" target="_blank" href="<?=$this->lib->url->url();?>">
				<?=$this->app->language("free_walking_city_tour");?>.
				</a>
			</H2>
			
			<H2>
				<?=$this->app->language("write_feelings_experience").' ';?>
				<a style="color: #ef4c57;" target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-e__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html">
					TripAdvisor
				</a>, &nbsp;
				<a style="color: #ef4c57;" target="_blank" href="https://www.facebook.com/pg/TbilisiFreeTours/reviews/?ref=page_internal" >
					Facebook
				</a>&nbsp;
				
				<?=$this->app->language("or");?>&nbsp;
				<a style="color: #ef4c57;" target="_blank" href="https://www.google.ge/maps/place/Tbilisi+free+tours/@41.6928836,44.799524,17z/data=!4m5!3m4!1s0x40440cefcae0e1df:0x364af6b776fb028!8m2!3d41.6928836!4d44.8017127?hl=en" >
					Google.
				</a>
				
			</H2>

			
			<H2 style="">
				<?=$this->app->language("fill_form_on").' ';?>
				<a style="color: #ef4c57;" rel="nofollow" target="_blank" href="<?='http://tbilisifreetours.com/fb-contest-visiting-the-unknown';?>" >
					<?='http://tbilisifreetours.com/fb-contest-visiting-the-unknown';?>
				</a>	
			</H2>

				
			<H2>
				<?=$this->app->language("get_more_votes");?>
			</H2>
		
		
		
		</div>
		
	
	
	<button data-role="none" style="margin: 0 12%;  text-align: center; width:75%; background-color: #ef4c57; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("contact_us");?></button>
		<div class="panel" style="width: 75%; margin: auto" >
			<? $this->lib->addons->sys->contacts()?>
	
		</div>
	
	<button data-role="none" style="margin: 0 12%;  text-align: center; width:75%; background-color: #ef4c57; color: white; margin-bottom: 0.5%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("how_it_works");?></button>
		<div class="panel works" style="width: 75%; margin: auto;" >
			
			<p  class="guide_p" >
				<?=$this->app->language("fill_and_submit");?>
				
				(
				<a style="color: #ef4c57;" target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-e__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html">
					TripAdvisor
				</a>, &nbsp;
				<a style="color: #ef4c57;" target="_blank" href="https://www.facebook.com/pg/TbilisiFreeTours/reviews/?ref=page_internal" >
					Facebook
				</a>&nbsp;
				
				<?=$this->app->language("or");?>&nbsp;
				<a style="color: #ef4c57;" target="_blank" href="https://www.google.ge/maps/place/Tbilisi+free+tours/@41.6928836,44.799524,17z/data=!4m5!3m4!1s0x40440cefcae0e1df:0x364af6b776fb028!8m2!3d41.6928836!4d44.8017127?hl=en" >
					Google
				</a>
				
				)
				
				<?=$this->app->language("as_go_link");?>
			</p>
			<p  class="guide_p" >
				<?=$this->app->language("after_30_will_closed");?>
			</p>
			
		</div>	
		
	<button data-role="none" style="margin: 0 12%;  text-align: center; width:75%; background-color: #ef4c57; color: white; margin-bottom: 0.5%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("the_purpose_contest");?></button>
		<div class="panel" style="width: 75%; margin: auto" >
			
			<p  class="guide_p" >
				<?=$this->app->language("new_field_know_about_us");?>
			</p>
			
			<p  class="guide_p" >
				<?=$this->app->language("spending_our_resources");?>
			</p>
			
			<p  class="guide_p" >
				<?=$this->app->language("paying_to_giants");?>
			</p>
		
		</div>
		
		
	
	
		<button data-role="none" style="margin: 0 12%;  text-align: center; width:75%; background-color: #ef4c57; color: white; margin-bottom: 0.5%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("deadline");?></button>
		<div class="panel" style="width: 75%; margin: auto" >
			
			<p  class="guide_p" >
				<?=$this->app->language("registration_deadline");?>
			</p>
			
			<p  class="guide_p" >
				<?=$this->app->language("participants_awarded");?>
			</p>
			
			<p  class="guide_p" >
				<?=$this->app->language("first_place");?>
				<span style="color: #ef4c57">
					100&nbsp;<?=$this->app->language("us_dollars");?>!
				</span>
					
			</p>
			
		
		</div>
		
		<button data-role="none" style="margin: 0 12%;  text-align: center; width:75%; background-color: #ef4c57; color: white; margin-bottom: 0.5%;  font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("q_a");?></button>
		<div class="panel" style="width: 75%; margin: auto" >
			
			<p  style="font-size: 120%; text-align: right; color: #ef4c57;" >
				<?=$this->app->language("by_end_will_not_be_Georgia");?>
			</p>
			
			<p  style="font-size: 100%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("reward_in_us_currency");?>
			</p>
			
			
		
		</div>
		
	
	
	
	
	
</div>
	<h4 data-role="none" style="text-align: center;">
		<? $this->lib->addons->sys->copyright();?>
	</h4>

	
	<div id="footer" style="text-align:center; background-color: rgba(0,0,0, 0.9); color: white; font: italic 12px/30px Georgia, serif;	font-size: 70%;">
		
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
</script>

