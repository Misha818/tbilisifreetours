<?
	$db = $this->lib->mysql;
?>	
	

	
	<table id="myTable" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr>
					<td><?=$this->app->language('id');?></td>	
					<td>en</td>	
					<td><?=$this->target_language;?></td>	
					<td><?=$this->app->language('edit');?></td>	
				</tr>
			</thead>
			<tbody >
<?
		$i = 0;
		while($row = $db->assoc($this->result)) {
?>			
				<tr  >
					<td id="id_<?=$i;?>"><?=$row['id'];?></td>	
					<td id="text_<?=$i;?>"><?=$row['en'];?></td>	
					<td id="target_<?=$i;?>"><?=$row[$this->target_language];?></td>	
					<td>
						<span class="edit" value="<?=$i;?>"><?=$this->app->language('edit');?></span>
					</td>
				
				</tr>
<?
		$i++;
		}
?>		
			</tbody>
		</table>
	