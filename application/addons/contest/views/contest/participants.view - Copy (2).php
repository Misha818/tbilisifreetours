

<?


	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	

	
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

				<tr class="read_more" >

	

					<td>
							<div class="oval">
								<?=$row['vote_num'];?>
							</div>
							
						<span style="text-align: center;" class="hidden_name_title">
							<div>	
								<?=$row['name'];?>	
							</div>	
							<div>	
								<?=$row['title'];?>
							</div>	
						</span>
					
					</td>	
					
					<td style="width: 100%;">
						<span style="text-align: center;" class="show_name_title">
						
							<div class="text_box" style="margin-left: 40%;">
								<?=$row['name'];?>	
							</div>
							<div class="text_box" style="margin-left: 40%;">
								<?=$row['title'];?>
							</div>
					
						</span>
					</td>	
					
					
					<td>
							<div class="oval">
								<img src="<?=$this->app->theme_url()?>/images/small/candidate.png" style="width: 32%; margin-top: 36%; opacity: 0.9;" />
							</div>
							
					
					</td>
			
				
		
		
				</tr>
<?
		}
?>		
			</tbody>
		</table>
		
