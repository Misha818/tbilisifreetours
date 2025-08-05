<br />
<br />
<br />


<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	




	
	<table id="myTableSys" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr>
					<td><?=$this->app->language('id');?></td>	
					<td><?=$this->app->language('name');?></td>	
					<td><?=$this->app->language('title');?></td>	
					<td><?=$this->app->language('status');?></td>	
					<td><?=$this->app->language('details');?></td>	
				</tr>
			</thead>
			<tbody >
<?
		while($row = $db->assoc($this->result)) {
?>			
				<tr  >
					<td><?=$row['id'];?></td>	
					<td><?=$row['name'];?></td>	
					<td><?=$row['title'];?></td>	
					<td><?=$row['status'];?></td>	
					<td>
<?
	$status_style = '';

?>						
			<a target="_blank" style="text-decoration: none; <?=$status_style;?>" href="<?=$this->lib->url->url('sysadmin', 'confirm', array('id'=>$row['id'].'_'.$row['q_id']), true);?>" ><?=$this->app->language('details');?></a>			
					</td>
				
				</tr>
<?
		}
?>		
			</tbody>
		</table>
