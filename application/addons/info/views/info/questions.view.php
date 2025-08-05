<br />
<br />
<br />


<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	




	
	<table id="myTable" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr>
					<td><?=$this->app->language('id');?></td>	
					<td><?=$this->app->language('question');?></td>	
					<td><?=$this->app->language('type');?></td>	
					<td><?=$this->app->language('status');?></td>	
				</tr>
			</thead>
			<tbody >
<?
		while($row = $db->assoc($this->result)) {
?>			
				<tr  >
					<td><?=$row['id'];?></td>	
					<td><?=$row['text_'.$this->app->language()];?></td>	
					<td><?=$row['type'];?></td>	
					<td>
<?
	$status_style = '';
	$arr_lang = $this->app->allowed_languages();
	foreach($arr_lang AS $key => $value) {
		if ($row['text_'.$key] == '' ) {
			$status_style = 'color: red';
		}
	}
?>						
			<a target="blank" style="text-decoration: none; <?=$status_style;?>" href="<?=$this->lib->url->url('info', 'question_details', array('id'=>$row['id']), true);?>" ><?=$this->app->language('details');?></a>			
					</td>
				
				</tr>
<?
		}
?>		
			</tbody>
		</table>
