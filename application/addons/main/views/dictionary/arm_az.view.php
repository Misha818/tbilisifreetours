
	<h1><?=$this->language('dictionary')?></h1>
<a href="<?=$this->lib->url->url('sysadmin', 'add_word_az', false, true);?>" ><?=$this->language('add');?></a>




<table id="words" class="center">
	<thead class="thead">
		<tr>			
			<td><?=$this->language('armanian');?></td>					
			<td><?=$this->language('azeri');?></td>					
			<td><?=$this->language('description');?></td>					
			<td><?=$this->language('description');?></td>					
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
					
					<!-- Azeri word -->        
					<td><?=$row['word_az'];?></td>

					<!-- Armanian description -->
<?
			$string = $row['description_hy']; 
			if (strlen($string) > 14) {
				$string = mb_substr($string, 0, 14,'UTF-8'); 
				$string = $string.'...';
			}

?>					
					<td title="<?=$row['description_hy'];?>"><?=$string;?></td>

				
					
					<!-- Azeri description -->    
<?
			$string_tr = $row['description_az']; 
			if (strlen($string_tr) > 14) {
				$string_tr = mb_substr($string_tr, 0, 14,'UTF-8'); 
				$string_tr = $string_tr.'...';
			}

?>					
					<td title="<?=$row['description_az'];?>"><?=$string_tr;?></td>

				
					<!-- EDIT -->
					<td><a  href="<?=$this->lib->url->url('sysadmin', 'edit_word', array('id' => $row['id']), true);?>"  ><?=$this->language('edit');?> </a> </td>
				  
				  
			</tr>
			

<?			
		}
	}

?>
	</tbody>
</table>




