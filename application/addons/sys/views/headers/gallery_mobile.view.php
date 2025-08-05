<style>

.social-click {
	display: block;
				margin-top: 10%!important;
				position: fixed;
				width: 15%;
				// top: 11%;
				left: 10px;
}
</style>


	<div style="position:fixed; z-index:1;" id="changeBackground">
	
		
		
		<div style="z-index:3" >

			<span id="logo" title="<?=$this->app->language('home');?>" style="font-size:30px;cursor:pointer;" onclick="openN()">
			<img alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png"  style="position: fixed;
				width: 15%;
				top: 10px;
				left: 10px;
				">
			</span>
						
		</div>
		
		<div style="text-align:right">
<div id="myNav" class="overlay">
  <span href="javascript:void(0)" class="closebtn" onclick="closeN()">&times;</span>
  <div class="overlay-content"  >

				
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('book1');?>"	style="text-shadow: none;" ><?=$this->app->language('book_a_free_tour');?></a>
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('about_url');?>"	style="text-shadow: none;" ><?=$this->app->language('about');?></a>
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('venue_url');?>"	style="text-shadow: none;" ><?=$this->app->language('venue');?></a>
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('contacts_url');?>"	style="text-shadow: none;" ><?=$this->app->language('contacts');?></a>
				
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('useful_tips_url');?>"	style="text-shadow: none;" ><?=$this->app->language('useful_tips');?></a>
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('our_friends_url');?>"	style="text-shadow: none;" ><?=$this->app->language('our_friends');?></a>
			<?=$this->lib->addons->tours->mobile_lang();?>	

  </div> 
</div>
<span style="font-size:30px;cursor:pointer;" onclick="openN()">
<img  src="<?=$this->app->theme_url();?>images/small/manu.png" style="position: fixed;
    width: 10%;
    top: 10px;
    right: 10px;
	">
</span>

		
	</div>	
</div>
	
	
	