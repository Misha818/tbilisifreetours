<?
// overlay-contentN Style
	if ($this->app->language() == 'ru'){
		$style = 'width:100%; text-align: left; ';
	} else {
		$style = 'margin-right: 13%;';
	}

?>

	
		<div style="float: left; position: fixed; z-index: 1;">
			<span  id="logo" title="<?=$this->app->language('home');?>">
			<a target="_blanck" href="<?=$this->url;?>" data-transition="pop">
				<img   alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:200px" >
			</a>
			</span>
		</div>
		<div style="width:100%; float: right; position: fixed; margin-top: 1%; margin-left: 1%;">
			<div  id="myNav" class="overlayN" style="">

					<div class="overlay-contentN" style="margin-right: 13%;">
					
							<span class="book"     style="text-shadow: none;" ><a    style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url().$this->app->language('book1');?>" 			data-transition="pop"><?=$this->app->language('book_a_free_tour');?></a></span> 
							<span class="offers"   style="text-shadow: none;" ><a  style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url($this->app->language('offers_url'));?>" 		data-transition="pop"><?=$this->app->language('our_offers');?></a></span>    
							<span class="about"    style="text-shadow: none;" ><a    style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url($this->app->language('about_url'));?>" 		data-transition="pop"><?=$this->app->language('about');?></a></span> 
							<span class="venue"    style="text-shadow: none;" ><a    style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url($this->app->language('venue_url'));?>" 		data-transition="pop"><?=$this->app->language('venue');?></a></span>            
							<span class="contacts" style="text-shadow: none;" ><a style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url($this->app->language('contacts_url'));?>"	data-transition="pop"><?=$this->app->language('contacts');?></a></span>      
							<span class="events" style="text-shadow: none;" ><a style="text-decoration:none"  	target="_blanck" href="<?=$this->lib->url->url($this->app->language('events_alias'));?>"	data-transition="pop"><?=$this->app->language('events');?></a></span>      

					</div> 
			</div>
		</div>
	
			
			
			
			
<?
			echo $this->lib->addons->tours->pc_lang();