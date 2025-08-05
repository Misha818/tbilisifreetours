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

			
			<?/*=$this->lib->addons->tours->mobile_lang();*/?>	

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
	
	
	