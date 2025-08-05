
<form>
			

	<div class="error alert alert-warning" style="display:none;"></div>
		
		<!-- Armanian word -->
		<input name="armanian" type="text" placeholder="<?=$this->language('armanian');?>" required>
		
		<select name="type">
			<option value=""><?=$this->language('word_type')?></option>			
			<option value="1"><?=$this->language('noun');?></option>
			<option value="2"><?=$this->language('verb');?></option>
			<option value="3"><?=$this->language('adjective');?></option>
			<option value="4"><?=$this->language('pronoun');?></option>
			<option value="5"><?=$this->language('preposition');?></option>
			<option value="6"><?=$this->language('adverb');?></option>
			<option value="7"><?=$this->language('interjection');?></option>
		</select>
		
		<!-- English word -->
		<input name="english"  placeholder="<?=$this->language('english');?>" required>

		<!-- transcription -->
		<input name="transcription"  placeholder="<?=$this->language('transcription');?>" required><br/>
		
		<!-- Armanian description-->		
		<textarea  name="description_arm" type="text" placeholder="<?=$this->language('description_arm');?>" ></textarea>
		
		
		<!-- English description-->		
		<textarea  name="description_en" type="text" placeholder="<?=$this->language('description_en')?>" ></textarea><br/>
		
		
		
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
	

<!-- Add english synonym -->		
		
<?
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `word_en`  FROM `language`"; 
		$result = $db->query($sql);	
		
		if ($db->num_rows($result) > 0) {
	
?>		
			<select name="synonym_en[]" multiple="multiple" >
				<option><?=$this->language('chose');?></option>
<?
			while($row = $db->assoc($result)){
?>			
				<option value="<?=$row['id'];?>"><?=$row['word_en'];?></option>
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
	
	




