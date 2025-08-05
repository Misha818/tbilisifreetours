<?
$db = $this->lib->mysql;
$lang = $this->app->language();
?>


<form id="price_form">

	<input type="hidden" name="p_count" value="1" id="p_count"/>
	<span class="price_option">
		<div style="display: inline-block; float: left; width: 40%!important;" class="price_parent_1">
			<input type="number" name="price_1" placeholder="<?=$this->app->language('price')?>" style="margin: unset; width: 88%!important;"/>
		</div>
		<div style="display: block; float: left;" class="text_parent_1">
			<input type="text" name="p_text_1" placeholder="<?=$this->app->language('text')?>" style="margin: unset;"/>
		</div>
		
		
		<div class="add_new_price" style="display: block; float: right; font-size: 250%; color: #4caf50; cursor: pointer;">
			+
		</div>
		
		
		
	</span>	
	
	
</form>