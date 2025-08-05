		
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	if($this->email and $this->name) {
?>

			<input type="hidden" name="name" value="<?=$this->name;?>" />
			<input type="hidden" name="email" value="<?=$this->email;?>" />
<?		
	}
		
?>
<div style="text-align: left; margin-left: 5%" >
	<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " ><h3 style="color: #4caf50"><?=$this->app->language("review_to_win");?>&nbsp;100$</h3> </p>
</div>	
	
<div >
	
	<p  style="font-size: 120%; text-align: left; margin-left: 5%;" ><?=$this->app->language("traveling_tbilisi");?>
	<br />
	<?=$this->app->language("great_deal");?></p>
	<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
		<?=$this->app->language("participate_win");?>
		<span style="color:red"><?=$this->app->language("take_dollars");?></span>
		<?=$this->app->language("as_prize");?>!
	</p>
	
	
	
	<button data-role="none" style="width: 90%; font-size: 120%; font-weight: 600; margin-bottom: 0.5%;" class="accordion"><?=$this->app->language("how_participate");?></button>
		<div class="panel" style="width: 90%; margin: auto" >
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("Attend_city_tour");?>
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("write_feelings_experience").' ';?>
				<a target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-e__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html">
					TripAdvisor
				</a>, &nbsp;
				<a target="_blank" href="https://www.facebook.com/pg/TbilisiFreeTours/reviews/?ref=page_internal" >
					Facebook
				</a>&nbsp;
				
				<?=$this->app->language("or");?>&nbsp;
				<a target="_blank" href="https://www.google.ge/maps/place/Tbilisi+free+tours/@41.6928836,44.799524,17z/data=!4m5!3m4!1s0x40440cefcae0e1df:0x364af6b776fb028!8m2!3d41.6928836!4d44.8017127?hl=en" >
					Google.
				</a>
				
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("fill_form_on").' ';?>
				<a rel="nofollow" target="_blank" href="http://tbilisifreetours.com/fb-contest-visiting-the-unknown" >
					<?='http://tbilisifreetours.com/fb-contest-visiting-the-unknown';?>
				</a>	
			</p>
				
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("get_more_votes");?>
			</p>
		
		
		
		</div>
		
	
		<button data-role="none" style="margin-bottom: 0.5%; width: 90%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("how_it_works");?></button>
		<div class="panel" style="width: 90%; margin: auto" >
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("fill_and_submit");?>
				(
				<a target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-e__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html">
					TripAdvisor
				</a>, &nbsp;
				<a target="_blank" href="https://www.facebook.com/pg/TbilisiFreeTours/reviews/?ref=page_internal" >
					Facebook
				</a>&nbsp;
				
				<?=$this->app->language("or");?>&nbsp;
				<a target="_blank" href="https://www.google.ge/maps/place/Tbilisi+free+tours/@41.6928836,44.799524,17z/data=!4m5!3m4!1s0x40440cefcae0e1df:0x364af6b776fb028!8m2!3d41.6928836!4d44.8017127?hl=en" >
					Google
				</a>
				)
				
				<?=$this->app->language("as_go_link");?>
				
			</p>
			
			
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("after_30_will_closed");?>
				
			</p>
		
		</div>	
		
	<button data-role="none" style="margin-bottom: 0.5%; width: 90%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("the_purpose_contest");?></button>
		<div class="panel" style="width: 90%; margin: auto" >
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("new_field_know_about_us");?>
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("spending_our_resources");?>
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("paying_to_giants");?>
			</p>
		
		</div>
		
		
	
	
		<button data-role="none" style="margin-bottom: 0.5%; width: 90%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("deadline");?></button>
		<div class="panel" style="width: 90%; margin: auto" >
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("registration_deadline");?>
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("participants_awarded");?>
			</p>
			
			<p  style="font-size: 120%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("first_place");?>
				<span style="color:red">
					100&nbsp;<?=$this->app->language("us_dollars");?>!
				</span>
					
				
			</p>
			
		
		</div>
		
		<button data-role="none" style="margin-bottom: 0.5%; width: 90%; font-size: 120%; font-weight: 600;" class="accordion"><?=$this->app->language("q_a");?></button>
		<div class="panel" style="width: 90%; margin: auto" >
			
			<p  style="font-size: 120%; text-align: right; color: #4caf50;" >
				<?=$this->app->language("by_end_will_not_be_Georgia");?>
			</p>
			
			<p  style="font-size: 100%; text-align: left; margin-left: 5%;" >
				<?=$this->app->language("reward_in_us_currency");?>
			</p>
			
			
		
		</div>
	
	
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

