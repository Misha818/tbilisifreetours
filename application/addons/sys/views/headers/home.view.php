<?
// overlay-contentN Style
	if ($this->app->language() == 'ru'){
		$style = 'width:100%; margin-left: -10%; ';
	} else {
		$style = 'margin-right: 13%;';
	}
?>

	
				
	<div style="float: left; position: fixed; z-index: 1;">
		<span  id="logo" title="<?=$this->app->language('home');?>">
			<img   alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:200px" >
		</span>
	</div>
		
	
	<div style="width:100%; float: right; position: fixed; margin-top: 1%; margin-left: 1%; z-index: 1;">
<div  id="myNav" class="overlayN AutoScroll" style="/*margin-top: -7%;  margin-right: 275px;*/ ">

  <div class="overlay-contentN" style="z-index:3;<?=$style;?>">

			<span class="book" 		style="text-shadow: none;" ><?=$this->app->language('book_a_free_tour');?></span> 
            <span class="offers"  	style="text-shadow: none;" ><?=$this->app->language('our_offers');?></span>
			<span class="about" 	style="text-shadow: none;" ><?=$this->app->language('about');?></span> 
            <span class="venue" 	style="text-shadow: none;" ><?=$this->app->language('venue');?></span>            
			<span class="contacts"	style="text-shadow: none;" ><?=$this->app->language('contacts');?></span>      
			<a class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('events');?>"	style="text-shadow: none;" ><?=$this->app->language('events');?></a>      

  </div> 
</div>
			</div>
			
<?
			echo $this->lib->addons->tours->pc_lang();