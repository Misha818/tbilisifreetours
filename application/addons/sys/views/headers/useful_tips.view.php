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
			<img   alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:100px" >
		</span>
	</div>
		
	
	<div style="width:100%; float: right; position: fixed;  z-index: 1;">
<div  id="myNav" class="overlayN AutoScroll" style=" 
	// opacity: 0.8; filter: alpha(opacity=80);
    padding-top: 2.5%;
    padding-bottom: 2.5%;
    background-color: #f8675f!important;
    display: block;">

  <div class="overlay-contentN" style="z-index:3;<?=$style;?>">

			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('book1');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('book_a_free_tour');?></a> 
           <!-- <span class="offers"  	style="text-shadow: none; color: #0d4179;" ><?/*=$this->app->language('our_offers');*/?></span> -->
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('about_url');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('about');?></a> 
            <a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('venue_url');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('venue');?></a>            
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('contacts_url');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('contacts');?></a>      
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('useful_tips_url');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('useful_tips');?></a>      
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('our_friends_url');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('our_friends');?></a>      
			
			
			

   
  
  
  

  
  
		
			</div>
  
</div>
			</div>
			


			