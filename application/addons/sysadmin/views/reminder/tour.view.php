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
		<table id="myTable">
			<thead style="">
				<tr>
					<td><?=$this->app->language('customer_status');?></td>	
					<td><?=$this->app->language('date');?></td>	
					<td><?=$this->app->language('name');?></td>	
					<td><?=$this->app->language('country');?></td>	
					<td><?=$this->app->language('number_of_people');?></td>	
					<td><?=$this->app->language('reminder');?></td>	
				</tr>
			</thead>
			<tbody>
<?
		while($row = $db->assoc($this->result)) {
?>			
				<tr>
					<td><?=$row['customer_status'];?></td>	
					<td><?=$row['date'];?></td>	
					<td><input type="text" value="<?=$row['name'];?>" name="<?=$row['id'];?>" ></td>	
					<td><?=$row['country'];?></td>	
					<td><?=$row['number'];?></td>	
					<td>
<?
				if ($row['customer_status'] == '1') {
?>
						<div class="sent"><?=$this->app->language('sent');?></div>
<?					
				} else {
?>
						<div id="<?=$row['id'];?>" class="click send"><?=$this->app->language('remind');?></div>
						<input type="hidden"  id="event_id_<?=$row['id'];?>" value="<?=$row['event_id'];?>" />
<?						
				}
?>
					
				</tr>
<?
		}
?>		
			</tbody>
		</table>
<?				
	}
?>