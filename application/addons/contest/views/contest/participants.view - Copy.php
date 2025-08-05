<br />
<br />
<br />


<?


	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	



<div class="main_box">
	
	<table data-role="none" id="myTable" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr style="display:none">
					<td><?=$this->app->language('id');?></td>	
					<td>
						<?=$this->app->language('name');?>
						<?=$this->app->language('title');?>
					</td>	
				</tr>
			</thead>
			<tbody >
<?
		while($row = $db->assoc($this->result)) {
?>			
				<tr class="myTrStyle" >
					<td>
						<div class="">Score</div>
							<div class="oval">
								<?=$row['vote_num'];?>
							</div>
					<br />
					<img src="<?=$this->app->app_url();?>/images/fb-contest-08-03-17/<?=$row['image'];?>" style="width:20%"/>
					</td>	
					
					<td>
					
					<?=$row['name'];?>	
					<?=$row['title'];?>
					
					
					</td>	
			
				
				</tr>
<?
		}
?>		
			</tbody>
		</table>
</div>