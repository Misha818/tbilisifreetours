
<? 

	if($this->lib->url->action()!=='event_date_generator'){
		
		// headers
		 $this->lib->addons->sys->read_more_headers('events');	

	}
	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
	
	
 ?>	
	
 <br />
 <br />
 <br />
 <br />
 <br />
<div class="read_more"  >

			
<?
	$i = 0;
	$check = '';
	$x = '';
	$num_rows = $db->num_rows($this->result);
	$num = $num_rows-1;
	$five = '0%';
	
	while($row = $db->assoc($this->result)) {
		if($i == $num){
			$five = '5%';
		}
		
		if ($i > 0) {
			
			// Middel part 
?>
	<hr style="border: 0; height: 1px; background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0));">
	<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">		 
		
<?
					if(($row['url_type']!=='5')){
						$start_time = $this->lib->addons->sys->define_date_time(NULL, $row['start_time']);
?>						
	
	
					
	
	<h4 style="padding-bottom: 1%;">
		<a style="float: left" href="<?=$this->lib->url->base_url().$row['alias'];?>"  target="_blanck" >
			<?=$row['q_'.$lang];?>
		</a>
		<span style="/* margin-left: 80%; font-size: 65%;*/ float: right" ><?=$start_time['time'];?></span>
	</h4>
<?
					}
?>
				
	</div>	
<?
			
				if($row['url_type']=='1') {

?>			
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style=" width: 70%; height: auto; margin: 0% 5% <?=$five;?> 5%;" >
					</div>		
<?					


				}
				if($row['url_type']=='3') {
?>				<div style="width: 78%;">

					<iframe  style="width:90%; height:500px; margin: 0% 5% <?=$five;?> 19%; " src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
				</div>
<?					
				}	
				
				
				if($row['url_type']=='4') {
?>				
					<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>

<?					
				}
				
				if($row['url_type']=='5') {
?>				
					<div style="width: 93%">
						<a style="margin: 5% 5% 5% 5%; text-decoration:none !important; text-shadow: none; font-size: 130%" target="_blanck" href="<?=$row['url_'.$lang];?>" class="ui-link">
							<span class="BookNow book">
							<?=htmlspecialchars_decode($row['url_name_'.$lang]);?>		
							</span>
						</a>

					</div>

<?					
				}
				
			
	
		

	

		} else {
			
			$type_id = $row['type_id'];
			
			if($this->lib->url->action() == 'event_date_generator'){
				$arr_langs = $this->app->allowed_languages(); 
				foreach($arr_langs AS $key=>$val) {
?>
					<span class="tar" value="" style="text-align: center; font-size:120%" >
						<a target="_blanck" href="<?=$this->lib->url->base_url().$row[$key];?>"><?=$row[$key];?></a>
					</span>
			
<?					
				}
?>				
				
<?				
			}
			
			$date_time = $this->lib->addons->sys->define_date_time($this->Edate);
?>
			<!-- Top part-->
			
			
			
			<div style="text-align: center;">
				<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
					<h2 style="color: #4caf50"><?=$this->app->language('events_in_tbilisi');?></h2>
					<h3 style="color: black"><?=$date_time['date'];?></h3>
				</p>
			</div>	

			<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">		 
				<h4 style="padding-bottom: 1%;">
<?
					if(($row['url_type']!=='5')){
						$start_time = $this->lib->addons->sys->define_date_time(NULL, $row['start_time']);
?>						
	
	<a style="float: left"  href="<?=$this->lib->url->base_url().$row['alias'];?>"   target="_blanck" ><?=$row['q_'.$lang];?></a>
	<span style="/* margin-left: 80%; font-size: 65%;*/ float: right;" ><?=$start_time['time'];?></span>
<?
					}
?>
				</h4>
				<br />
			</div>			
<?					
			
				if($row['url_type']=='1') {

?>			
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style=" width: 70%; height: auto; margin: 0% 5% <?=$five;?> 5%;" >
					</div>		
<?					


				}
				if($row['url_type']=='3') {
?>				
					<div style="width: 78%;">

					<iframe  style="width:90%; height:500px; margin: 0% 5% <?=$five;?> 19%; " src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
				</div>
<?					
				}	
				
				
				if($row['url_type']=='4') {
?>				
					<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>

<?					
				}	
				
				
				if($row['url_type']=='5') {
?>				
					<div style="width: 93%">
						<a style="margin: 5% 5% 5% 5%; text-decoration:none !important; text-shadow: none; font-size: 130%" target="_blanck" href="<?=$row['url_'.$lang];?>" class="ui-link">
							<span class="BookNow book">
							<?=htmlspecialchars_decode($row['url_name_'.$lang]);?>		
							</span>
						</a>

					</div>

<?					
				}
				


			}

	
	$i++;
	}
	
	
		
	
?>		
		
			</div>	
			
			
<?=$this->lib->addons->sys->footer();?>					