<br />
<br />
<br />

<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	 
 ?>	
	 
	
	
 


			
<?
	$i = 0;
	$check = '';
	$x = '';
	$num = $db->num_rows($this->result) - 1;
	
	
	while($row = $db->assoc($this->result)) {

		
		if ($i > 0) {
			
			// Middel part 
			if ($check == $row['q_'.$this->app->language()]) {
?>
----------------------
<div style="text-align: left;" ><a target="blank" href="<?=$this->lib->url->url('info', 'add_info_a', array('id'=>$row['id']), true);?>" ><?=$this->app->language('add_answer');?></a></div>
				<div>					
					
					<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;   word-wrap: break-word;" ><?=$row['a_'.$this->app->language()];?></p>
				
<?				
				if($row['file_url']) {
?>					
			<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style="width:100%; margin-bottom: 1%" >		
<?					


				}
?>
				</div>
<?				
				
				
			} else {
?>
				</div>
				<div class="tar"  >
			
			
				<div style="text-align: left;" >
					<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" >
						<h3 style="color: #4caf50">
							<?=$row['q_'.$this->app->language()];?>
						</h3>
					</p>
					<div style="text-align: left;" ><a target="blank" href="<?=$this->lib->url->url('info', 'add_info_a', array('id'=>$row['id']), true);?>" ><?=$this->app->language('add_answer');?></a></div>
				</div>	

					
				<div>
					<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$row['a_'.$this->app->language()];?></p>
<?				
				if($row['img']) {
?>					
					<img src="<?=$this->app->app_url().'images/'.$row['img'];?>" style="width: 100%; margin-bottom: 1%;" />		
<?			
				}	
				
?>

				</div>
				

<?				
				
				
			}
?>
			
	
		

	
<?			
		} else {
?>
			<!-- Top part-->

			<div class="tar"  >
		
		
			<div style="text-align: right;" >
				<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
					<h3 style="color: #4caf50">
						<?=$row['q_'.$this->app->language()];?>
					</h3>
				</p>
				<div style="text-align: left;" ><a target="blank" href="<?=$this->lib->url->url('info', 'add_info_a', array('id'=>$row['id']), true);?>" ><?=$this->app->language('add_answer');?></a></div>
			</div>	

			<div>
				<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$row['a_'.$this->app->language()];?></p>
			
			
		<?				
				if($row['file_url']) {
?>					
			<img src="<?=$this->app->app_url().'images/'.$row['img'];?>" style="width: 100%; margin-bottom: 1%;" />		
<?					
				}	
?>
			</div>
<?
		
		}
		
	
		if ($i == $num AND $i > 0) {
?>
			<div style="text-align: left;" ><a target="blank" href="<?=$this->lib->url->url('info', 'add_info_a', array('id'=>$row['id']), true);?>" ><?=$this->app->language('add_answer');?></a></div>
<?			
			
		}
	
	
	// $check = '';
	$check = $row['q_'.$this->app->language()];
	$i++;
	}
?>		
		