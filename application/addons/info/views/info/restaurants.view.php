
<div class="boss">
	<img alt="Our friends" style="width: 18%;"	class="friend-img" src="<?=$this->app->theme_url()?>images/small/restaurants.png"  >	
	<div class="friends-title">
		Restaurants
	</div>	
</div>

<div class="boss">
<?
			
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
			while($row = $db->assoc($this->result)) {
?>			
				<a href="<?=$this->lib->url->base_url().$row[$lang]?>" target="_blank" style="text-decoration: none;" class="ui-link">		
					<div class="friend">

						<div class="td_oval">
						
							<img alt="<?=$row['text_en'];?>" 	 class="friend-img" src="<?=$this->app->theme_url()?>images/friends/<?=$row['text_en'];?>.png"  >	
												
								<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
														
									<div class="anchor-tag">
										<?=$row['text_'.$lang];?>
									</div>	
								</span>
										
						</div>			
					</div>
				</a>
				
<?				
			}
?>
					

	

</div>