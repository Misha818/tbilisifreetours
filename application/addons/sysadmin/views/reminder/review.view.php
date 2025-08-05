<?
	if($this->none){
		echo $this->app->language('nothing_found');
	} else {
		$db = $this->lib->mysql;
		$lang = $this->app->language();
?>
	<!--	
		<span class="send" id="all" >
			<div value="Send" class="click"><?//=$this->app->language('remind_all');?></div>
		</span>
	-->	
		<table id="myTable" >
			<thead style="">
				<tr>
					<td><?=$this->app->language('date');?></td>	
					<td><?=$this->app->language('name');?></td>	
					<td><?=$this->app->language('country');?></td>	
					<td><?=$this->app->language('reminder');?></td>	
				</tr>
			</thead>
			<tbody >
<?
		$i = 1;
		while($row = $db->assoc($this->result)) {
?>			
				<tr  >
					<td><?=$row['date'];?></td>	
					<td><?=$row['name'];?></td>	
					<td><?=$row['country'];?></td>	
					<td>
				

						<div id="<?=$i.'_'.$row['id'];?>" class="cl send"><?=$this->app->language('review');?></div>
						<input type="hidden"  id="event_id_<?=$i.'_'.$row['id'];?>" value="<?=$row['event_id'];?>" />
						<input type="hidden"  id="id_<?=$i.'_'.$row['id'];?>" value="<?=$row['id'];?>" />
						<div id="hide_<?=$i.'_'.$row['id'];?>" value="<?=$i.'_'.$row['id'];?>" class="hide" ><?=$this->app->language('hide');?></div>
					</td>
				
				</tr>
<?
			$i++;
		}
?>		
			</tbody>
		</table>
<?				
	}
?>