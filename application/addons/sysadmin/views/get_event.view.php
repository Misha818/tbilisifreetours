<?
		$db = $this->lib->mysql;
		$lang = $this->app->language();


		// Get guides
		$sql = "SELECT 
			  `user`.`id`,
			  `user`.`firstname_".$lang."` 
			FROM
			  `user` 
			  LEFT JOIN `role` 
				ON `role`.`id` = `user`.`role_id` 
			  LEFT JOIN `permission` 
				ON FIND_IN_SET(
				  `permission`.`id`,
				  `role`.`permission_ids`
				) 
			WHERE `user`.`status` = '1' 
			  AND `permission`.`id` = '19' 
		";
		
		$result = $db->query($sql);
?>		

	
		<form id="main" class="" method="post" data-role="true" > 	
	
		<select data-role="none" id="guide" name="guide" class="selectpicker" style="font-style:italic; width:100%;" data-role="none" >
				
				
					<option value="" style="font-style:italic;">Choose guide</option>
<?			  
				while($row = $db->assoc($result)) {
					if($this->organisers == $row['id']) {
						$select = 'selected';
					} else {
						$select = '';
					}
?>					
					<option value="<?=$row['id'];?>" style="font-style:italic;" <?=$select;?>><?=$row['firstname_'.$lang];?></option>
<?	
				}

?>
	
		</select>
		
		
		
		
	
		<input name="event" id="event" type="hidden" value="" />
		
		
		
		
		<input data-role="none" name="description" type="text" id="description" placeholder="Description" data-role="none" style="width: 100%;" />
		<input data-role="none" name="youtube_link" type="text" id="youtube_link" placeholder="Youtube link" data-role="none" style="width: 100%;" />

		<input type="file" name="file" id="file" class="show" >
		
	<!-- Wrap the image or canvas element with a block element (container) -->

	


<div data-role="none" id="submit_1" style="width: 100%;" ><?=$this->app->language('submit');?></div>

</form>
		
		
