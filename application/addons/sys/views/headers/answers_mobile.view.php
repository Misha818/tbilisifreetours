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

  
		
  		<span class=" " >
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('about_url');?>"	style="text-shadow: none;" ><?=$this->app->language('about');?></a>
		</span>


        <!--    <span class="offers"  ><?/*=$this->app->language('our_offers');*/?></span> -->    
		<span class=" " >
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('venue_url');?>"	style="text-shadow: none;" ><?=$this->app->language('venue');?></a>
		</span>
		<span class=" " >
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('contacts_url');?>"	style="text-shadow: none;" ><?=$this->app->language('contacts');?></a>
		</span>
   
			
			<span class=" " >
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('gallery');?>"	style="text-shadow: none;" ><?=$this->app->language('gallery');?></a>
			</span>
			<?=$this->lib->addons->tours->mobile_lang();?>	

  </div> 
</div>
<span style="font-size:30px;cursor:pointer;" onclick="openN()">
<img  src="<?=$this->app->theme_url()?>images/small/manu-green.png" style="position: fixed;
    width: 10%;
    top: 10px;
    right: 10px;
	">
</span>
		</div>	
</div>
	
	
	