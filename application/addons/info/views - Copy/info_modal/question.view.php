<?
		$db = $this->lib->mysql;
		$lang = $this->app->language();

?>

<!-- Modal HTML embedded directly into document -->
  <div class="modal" id="ex1" style="display:none;">
    
	
	<form id="myForm" >
		<textarea placeholder="<?=$this->app->language('traveler_review');?>" id="text" name="text" class="textarea" ></textarea>
		
	
				
				



	
	</form>
	
		
<div class="send show"><?=$this->app->language('submit');?></div>
<div class="loader show" style="display:none"><?=$this->app->language('Loading...');?></div>


  </div>	 
	

  
  
  