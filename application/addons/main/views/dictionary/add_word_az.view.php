
<form>
			

	<div class="error alert alert-warning" style="display:none;"></div>
		
		<!-- Armanian word -->
		<input name="armanian" type="text" placeholder="<?=$this->language('armanian');?>" required>
		
		<!-- Azeri word -->
		<input  name="azeri" type="text" placeholder="<?=$this->language('azeri');?>" required><br/>
		
		<!-- Armanian description-->		
		<textarea  name="description_arm" type="text" placeholder="<?=$this->language('description_arm');?>" ></textarea>
		

		<!-- Azeri description-->		
		<textarea name="description_az" type="text" placeholder="<?=$this->language('description_az')?>" ></textarea><br/>
		
		
		<!-- Add Armanian synonym -->		
		
<?
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `word_hy`  FROM `language`"; 
		$result = $db->query($sql);	
		
		if ($db->num_rows($result) > 0) {
	
?>		
			<select name="synonym_arm[]" multiple="multiple" >
				<option><?=$this->language('chose');?></option>
<?
			while($row = $db->assoc($result)){
?>			
				<option value="<?=$row['id'];?>"><?=$row['word_hy'];?></option>
<?	
			}
?>			
			
			</select>
<?
		}
?>	
	

<!-- Add Azeri synonym -->		
		
<?	
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `word_az`  FROM `language`"; 
		$result = $db->query($sql);	
		
		if ($db->num_rows($result) > 0) {
	
?>		
			<select name="synonym_az[]" multiple="multiple" >
				<option><?=$this->language('chose');?></option>
<?
			while($row = $db->assoc($result)){
				if ($row['word_az'] != '') {
?>				
				<option value="<?=$row['id'];?>"><?=$row['word_az'];?></option>
<?	
				}
			}
?>			
			
			</select>
<?
		}
	
?>		
	
		
<div>			
	<div id="loader" disabled="disabled" style="display:none"><?=$this->language('Adding...');?></div><div class="btn btn-primary" class="buttom" id="add"><?=$this->language('add');?></div>
</div>
	
</form>
	
	




