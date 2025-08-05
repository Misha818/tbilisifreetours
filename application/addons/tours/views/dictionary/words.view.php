
	<h1><?=$this->language('dictionary')?></h1>


		<div class="select ">
				<div class="box_frame"><a href="<?=$this->lib->url->url('sysadmin', 'add_word_en', false, true)?>" >
					<?=$this->language('add_english');?>
				</a>
				</div>


				<div class="box_frame" >
				<a  href="<?=$this->lib->url->url('sysadmin', 'add_word_tr', false, true)?>" >
					<?=$this->language('add_turkish');?>
				</a>
				</div>

		</div>	





<table id="words" class="center">
	<thead class="thead">
		<tr>			
			<td><?=$this->language('armanian');?></td>					
			<td><?=$this->language('description');?></td>					
			<td><?=$this->language('synonyms');?></td>					
			<td><?=$this->language('english');?></td>					
			<td><?=$this->language('description');?></td>					
			<td><?=$this->language('synonyms');?></td>					
			<td><?=$this->language('turkish');?></td>					
			<td><?=$this->language('description');?></td>					
			<td><?=$this->language('synonyms');?></td>					
			<td><?=$this->language('type');?></td>					
			<td><?=$this->language('edit');?></td>					

		</tr>
	</thead>
	<tbody>
<?
	if ($this->message == true) {
		//echo '<tr><td colspan="5">'.$this->message.'</td></tr>';
	} else {
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		while($row = $db->assoc($this->result)) {
?>			 
			<tr class="notfirst">

					<!-- Armanian word -->        
					<td><?=$row['word_hy'];?></td>

					<!-- Armanian description -->
<?
			$string = $row['description_hy']; 
			if (strlen($string) > 14) {
				$string = mb_substr($string, 0, 14,'UTF-8'); 
				$string = $string.'...';
			}

?>					
					<td title="<?=$row['description_hy'];?>"><?=$string;?></td>

					<!-- Armanian synonyms -->        
					<td><?=$row['hy_synonym'];?></td>

					<!-- English word -->        
					<td><?=$row['word_en'];?></td>

					<!-- English description -->  
<?
			$string_en = $row['description_en']; 
			if (strlen($string_en) > 14) {
				$string_en = mb_substr($string_en, 0, 14,'UTF-8'); 
				$string_en = $string_en.'...';
			}
?>					

					<td title="<?=$row['description_en'];?>"><?=$string_en;?></td>

					<!-- English synonym -->        
					<td><?=$row['en_synonym'];?></td>
				
					<!-- Turkish word -->        
					<td><?=$row['word_tr'];?></td>

					<!-- Turkish description -->    
<?
			$string_tr = $row['description_tr']; 
			if (strlen($string_tr) > 14) {
				$string_tr = mb_substr($string_tr, 0, 14,'UTF-8'); 
				$string_tr = $string_tr.'...';
			}

?>					
					<td title="<?=$row['description_tr'];?>"><?=$string_tr;?></td>

					<!-- Turkish synonym -->        
					<td><?=$row['tr_synonym'];?></td>
											
					<!--Type of word -->        
					<td><?=$row['type'];?></td>
				
				
					<!-- EDIT -->
					<td><a  href="<?=$this->lib->url->url('sysadmin', 'edit_word', array('id' => $row['id']), true);?>"  ><?=$this->language('edit');?> </a> </td>
				  
				  
			</tr>
			

<?			
		}
	}

?>
	</tbody>
</table>




