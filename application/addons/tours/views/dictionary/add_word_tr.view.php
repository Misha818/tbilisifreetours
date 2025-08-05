
<form>
			

	<div class="error alert alert-warning" style="display:none;"></div>
		
		<!-- Armanian word -->
		<input name="armanian" type="text" placeholder="<?=$this->language('armanian');?>" required>
		
		<!-- Turkish word -->
		<input  name="turkish" type="text" placeholder="<?=$this->language('turkish');?>" required><br/>
		
		<!-- Armanian description-->		
		<textarea  name="description_arm" type="text" placeholder="<?=$this->language('description_arm');?>" ></textarea>
		

		<!-- Turkish description-->		
		<textarea name="description_tr" type="text" placeholder="<?=$this->language('description_tr')?>" ></textarea><br/>
		
		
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
	

<!-- Add Turkish synonym -->		
		
<?	
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `word_tr`  FROM `language`"; 
		$result = $db->query($sql);	
		
		if ($db->num_rows($result) > 0) {
	
?>		
			<select name="synonym_tr[]" multiple="multiple" >
				<option><?=$this->language('chose');?></option>
<?
			while($row = $db->assoc($result)){
?>			
				<option value="<?=$row['id'];?>"><?=$row['word_tr'];?></option>
<?	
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
	
	




