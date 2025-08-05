<?
// overlay-contentN Style
	if ($this->app->language() == 'ru'){
		$style = 'width:100%; margin-left: -2%; ';
	} else {
		$style = 'margin-right: 3%;';
	}
?>

	
				
	<div style="float: left; position: fixed; z-index: 2; margin-left: 1%;">
		<span  id="logo" title="<?=$this->app->language('home');?>">
			<img   alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" 
					style="
						width: 100px;
						background-color: white;
						margin-top: 10px;
						margin-bottom: 0px;
					" >
		</span>
	</div>
		
	
	<div style="width:100%; float: right; position: fixed;  z-index: 1;">
<div  id="myNav" class="overlayN AutoScroll" style=" 
	// opacity: 0.8; filter: alpha(opacity=80);
    padding-top: 2.5%;
    padding-bottom: 2.5%;
    background-color: #4caf50!important;
    display: block;">

  <div class="overlay-contentN" style="z-index:3;<?=$style;?>" >

  
			
  
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('about_url');?>"	style="text-shadow: none;" ><?=$this->app->language('about');?></a>      
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('venue_url');?>"	style="text-shadow: none;" ><?=$this->app->language('venue');?></a>      
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('contacts_url');?>"	style="text-shadow: none;" ><?=$this->app->language('contacts');?></a>      
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('gallery');?>"	style="text-shadow: none;" ><?=$this->app->language('gallery');?></a>      

   
  
  
  

  
  
  
<?			
if ($this->app->language() == "en") {
?>			
			
				<span style="padding: 0px;" class="lang-new" >	
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="" >
				</span>	

				<span style="padding: 0px;" class="lang-new" >	
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="" >
				</span>	
					
<?	
}

if ($this->app->language() == "ru") {
?>
				<span style="padding: 0px;" class="lang-new" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="" >
				</span>
				<span style="padding: 0px;" class="lang-new" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="" >
				</span>
<?	
}if ($this->app->language() == "tr") {
?>
				<span style="padding: 0px;" class="lang-new" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="" >
				</span>
				<span style="padding: 0px;" class="lang-new" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="" >
				</span>
<?	
} 
?>			
			</div>
  
</div>
			</div>
			


				
			<div id="myLang" class="overlayPL" style="margin-left: 93%; ">
				


				<span style="margin-top: 0%;">
					<img id="menuS" title="<?=$this->app->language('menu');?>"  src="<?=$this->app->theme_url()?>images/small/manu-green.png" style="width: 80%; padding-bottom: 30%; display: none;" >
				</span>

			</div>
