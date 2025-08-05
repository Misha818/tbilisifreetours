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

			

  </div> 
</div>
			</div>
			
		<span style="	/* margin-top: -40%; */
						position: fixed;
						margin-left: 92%;
						z-index: 1;">
			<?/*=$this->lib->addons->tours->pc_lang();*/?>
		</span>	