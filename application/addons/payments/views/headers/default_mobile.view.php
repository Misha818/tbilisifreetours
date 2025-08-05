	<div style="position:fixed; z-index:1;" id="changeBackground">
	
		
		<div style="" >
			<a target="blanck" href="<?=$this->url;?>">
			<span id="logo" title="<?=$this->app->language('home');?>" style="font-size:30px;cursor:pointer;" onclick="openN()">
			<img alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png"  style="position: fixed;
				width: 15%;
				top: 10px;
				left: 10px;
				">
			</span>
						
			</a>
		</div>	
		
		<div style="text-align:right">
<div id="myNav" class="overlay">
  <span href="javascript:void(0)" class="closebtn" onclick="closeN()">&times;</span>
  <div class="overlay-content"  >

			<span class="book"  ><a     style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url().$this->app->language('book1');?>" 			data-transition="pop"><?=$this->app->language('book_a_free_tour');?></a></span> 
            <span class="offers"  ><a   style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url($this->app->language('offers_url'));?>" 		data-transition="pop"><?=$this->app->language('our_offers');?></a></span>     
			<span class="about" ><a     style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url($this->app->language('about_url'));?>" 		data-transition="pop"><?=$this->app->language('about');?></a></span> 
            <span class="venue" ><a     style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url($this->app->language('venue_url'));?>" 		data-transition="pop"><?=$this->app->language('venue');?></a></span>            
			<span class="contacts" ><a  style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url($this->app->language('contacts_url'));?>" 	data-transition="pop"><?=$this->app->language('contacts');?></a></span>      
			<span class="events" ><a  style="color:white; text-decoration:none" target="_blanck" href="<?=$this->lib->url->url($this->app->language('events'));?>" 	data-transition="pop"><?=$this->app->language('events');?></a></span>      

			
			<?=$this->lib->addons->tours->mobile_lang();?>	

  </div> 
</div>
<span style="font-size:30px;cursor:pointer;" onclick="openN()">
<img  src="<?=$this->app->theme_url()?>images/small/manu.png" style="position: fixed;
    width: 10%;
    top: 10px;
    right: 10px;
	">
</span>
		</div>	
</div>
	
	
	