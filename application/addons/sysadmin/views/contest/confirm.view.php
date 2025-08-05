<?

	if($this->empty_result) {
		echo $this->empty_result;
	} else {
		
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$row = $db->assoc($this->result);	
?>
	
	
	
	

<div class="join_box">
	<input type="hidden" name="customer" id="customer" value="<?=$row['id'];?>" />
	<input type="hidden" name="q_id" id="q_id" value="<?=$row['q_id'];?>" />
	
	<div style="text-align: center;">
			<h3 style="color: #4caf50; margin-bottom: -3%;"><?=$row['title'];?></h3> 
			<h5 style="text-align: center;"><?=$this->lib->addons->sys->action_wrap($row['review'], 'b_l');?></h5> 
			<img src="<?=$this->app->app_url();?>images/fb-contest-08-03-17/<?=$row['image'];?>" style="width:100%" />
		<form id="#contactForm" data-role="none" >	
			<input type="text" name="alias" id="alias" class="join_input" data-role="none"/>
			
			
			
			<div id="submit_1"  ><?=$this->app->language("confirm");?></div>
			<div id="deny"  ><?=$this->app->language("deny");?></div>
			<div id="loader" style="display:none" ><?=$this->app->language("Loading...");?></div>
		</form>
	</div>			

	
	

	
	

</div>			




<script type="text/javascript">




/* Open the sidenav */
function openNav() {
    document.getElementById("mySidenav").style.width = "100%";
}

/* Close/hide the sidenav */
function closeAllNav() {
    document.getElementById("mySidenav").style.width = "0";
}

</script>

<?
}
?>	
	
	
