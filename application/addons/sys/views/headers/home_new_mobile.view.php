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

        <!-- 
			<span class="book"  ><?/*=$this->app->language('book_a_free_tour');?></span> 
		<span class="offers"  ><?=$this->app->language('our_offers');*/?></span> 
		-->   

			<span class="about" ><?=$this->app->language('free_tour');?></span> 
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url($this->app->language('offers_url'));?>"	style="text-shadow: none;" ><?=$this->app->language('paid_tours');?></a>
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url($this->app->language('transfers_in_georgia'));?>"	style="text-shadow: none;" ><?=$this->app->language('transfers');?></a>
		
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('review');?>"	style="text-shadow: none;" ><?=$this->app->language('read_feedbacks');?></a>
			<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url($this->app->language('review'), false, array('order' => '1'),  true);?>"	style="text-shadow: none;" ><?=$this->app->language('leave_feedback');?></a>
           

			<span class="contacts_header" ><?=$this->app->language('contacts');?></span>      
				
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('gallery');?>"	style="text-shadow: none;" ><?=$this->app->language('gallery');?></a>
			<?=$this->lib->addons->sys->avaliable_languages();?>	
			<?/*=$this->lib->addons->tours->mobile_lang();*/?>	

  </div> 
</div>
<span style="font-size:30px;cursor:pointer;" onclick="openN()">
<img  src="<?=$this->app->theme_url();?>images/small/manu.png" style="position: fixed;
    width: 10%;
    top: 10px;
    right: 10px;
	">
</span>

		<div class="">	
			<a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	
				<img title="Viber" class="social-click" style="bottom: 11%;" src="<?=$this->app->theme_url();?>images/small/viber.svg">
			</a>
		</div>
		<div class="">	
			<a style="text-decoration: none;/* margin-bottom: -10%; */" href="tel:+995-595-91-69-69" target="_blank">	
				<img title="Telegramm" class="social-click" style="bottom: 24%;" src="<?=$this->app->theme_url();?>images/small/telegramm.png">
			</a>
		</div>

		<div class="">	
			<a style="text-decoration: none;" href="https://api.whatsapp.com/send?phone=995595916969" target="_blank">
				<img title="Watsapp" class="social-click" style="bottom: 36%;" src="<?=$this->app->theme_url();?>images/small/watsapp.svg">
			</a>
		</div>

	</div>	
</div>
	
	
	