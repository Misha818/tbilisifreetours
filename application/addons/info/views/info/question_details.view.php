
<?=$this->lib->addons->tours->pc_lang();?>
<br />
<br />
<br />
<input type="hidden" name="check_modal" id="check_modal" value="0" />
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
 ?>	
	
 


			
<?
	$i = 0;
	$check = '';
	$x = '';
	$num_rows = $db->num_rows($this->result);
	$num = $num_rows-1;
	
	while($row = $db->assoc($this->result)) {

		
		if ($i > 0) {
			
			// Middle part 
			if ($check == $row['q_'.$this->app->language()]) {
?>

			<span class="add_a tar" value="<?=$row['id'].'_'.$row['order'];?>" ><?=$this->app->language('add_answer');?></span>
				<div class="tar">					
					<span class="edit_a" value="<?=$row['id'].'_'.$row['order'].'_'.$row['answer_id'];?>" ><div class="edit_button"><?=$this->app->language('edit');?></div></span>
				<?
				
			foreach($arr_langs AS $key=>$val){
				$array[$key]=$row['a_'.$key];
			}
			
			if(array_filter($array)) {
				
				foreach($arr_langs AS $key=>$val){
					$this->app->set_language($key);
						if ($lang == $key) {
								if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								} else {
									if(($row['url_type']!=='5' AND $row['url_type']!== '7')){
							
?>							
										<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									}	
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								}	
						} 
					
					$this->app->set_language($lang);
				}
			}
			$array = array();	
?>					
					
<?				
				if($row['url_type']=='1') {
?>					
			<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style="width:50%; margin-left: 25%; margin-bottom: 1%" >		
<?					


				}
				if($row['url_type']=='3') {
?>
					<iframe  style="margin-left: 25%; width:50%; height:360px; " src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
<?					
				}	
				
				
					if($row['url_type']=='4') {
?>
				<div style="margin-left:25%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>
<?					
					
				}


			if($row['url_type']=='5') {
?>
				<div class="post_button">
					<a target="_blank" href="<?=$row['url_'.$lang]?>"><?=htmlspecialchars_decode($row['url_name_'.$lang]);?></a>
				</div>
<?					
			}
			
			if($row['url_type']=='6') {
?>
				<div style="margin-left:25%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>
<?					
					
				}
				
			if($row['url_type']=='7') {
?>				

<?				
					echo $this->lib->addons->sys->action_wrap(htmlspecialchars_decode($row['a_'.$lang]), 'b_l');
					$this->lib->addons->info->get_price($row['answer_id'], 'price_admin');


?>				
				<div>
				</div>		
<?				
			}
				
?>



				</div>
<?				
				
				
			} else {
?>
				</div>
				<div class="tar"  >
					<span class="edit_a" value="<?=$row['id'].'_'.$row['order'].'_'.$row['answer_id'];?>" ><div class="edit_button"><?=$this->app->language('edit');?></div></span>
			
				<div style="text-align: left;" >
					<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" >
						<h3 style="color: #4caf50">
							<?=$row['q_'.$this->app->language()];?>
						</h3>
					</p>
				</div>	
				<span class="add_a tar" value="<?=$row['id'].'_'.$row['order'];?>" ><?=$this->app->language('add_answer');?></span>

					
				<div>
<?
				
			foreach($arr_langs AS $key=>$val){
				$array[$key]=$row['a_'.$key];
			}
			
			if(array_filter($array)) {
				
				foreach($arr_langs AS $key=>$val){
					$this->app->set_language($key);
						if ($lang == $key) {
								if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								} else {
									if(($row['url_type']!=='5' AND $row['url_type']!=='7')){
							
?>									
										<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									
									}	
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								}	
						} 
					
					$this->app->set_language($lang);
				}
			}
			$array = array();
?>				
				
<?				
				if($row['url_type']=='1') {
?>					
					<img src="<?=$this->app->app_url().'images/'.$row['file_url'];?>" style="width: 50%; margin-left: 25%; margin-bottom: 1%;" />		
<?			
				}

				if($row['url_type']=='3') {
?>
					<iframe style="margin-left: 25%; width:50%; height:360px; " src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
<?					
				}	
				
				
			    if($row['url_type']=='4') {
?>
				<div style="margin-left:25%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>
<?					
					
				}
				
			
			if($row['url_type']=='5') {
?>
				<div class="post_button">
					<a target="_blank" href="<?=$row['url_'.$lang]?>"><?=htmlspecialchars_decode($row['url_name_'.$lang]);?></a>
				</div>
<?					
			}
			
			
			if($row['url_type']=='6') {
?>
				<div style="margin-left:25%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>
<?					
					
				}
				
				
	
	
					
				
				
			if($row['url_type']=='7') {
				
				echo $this->lib->addons->sys->action_wrap(htmlspecialchars_decode($row['a_'.$lang]), 'b_l');
				$this->lib->addons->info->get_price($row['answer_id'], 'price_admin');
				

			}	
				
?>
			</div>

				


				</div>
				

<?				
				
				
			}
?>
			
	
		

	
<?			
		} else {
?>
			<!-- Top part-->
			<div class="tar" style="font-size:150%; font-weight: bold; text-align: center"><?=$row['type'];?></div>
			
			<span class="add_edit_meta tar" value="<?=$row['id'];?>" style="text-align: center; font-size:120%" ><?=$this->app->language('add_edit_meta_tags');?></span>
			
			<div class="tar"  >
		
			<div style="text-align: left;" >
<?
			foreach($arr_langs AS $key => $value){
				$this->app->set_language($key);
?>				
			<table style="width: 100%;">
				
				
<?

if($key=='en'){
?>				

<?
			}
?>
				
			<tr>
				<td style="width: 30%;">	
				
				
				<p style="text-align: left; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
<?
						if ($row['q_'.$key]==''){
?>
							<span style="color: red; border: 1px solid red"><?='Empty Language -->'.$key;?></span>
<?							
						} else {
							if ($lang == $key) {
?>
							<span style=""><?=$row['q_'.$key];?></span>
<?								
							}
?>							
							
<?						
						}
?>
				</p>
				</td>
				<td>
				<p style="text-align: left; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
<?						
						if ($row['alias_'.$key]==''){
?>
						<span style="color: red; border: 1px solid red"><?='empty alias of --> '.$key;?></span>
<?							
							
						} else {
							if ($lang == $key) {
?>
								<span style="color: black"><a target="_blank" href="<?=$this->lib->url->base_url().$row['alias_'.$key]?>" ><?=$this->lib->url->base_url().$row['alias_'.$key];?></a></span>

<?							
							}
						}
						?>
				</p>
				</td>
				
				
				
				
				<td>
				
<?					if($row['type_id']!=='3'){	
						
						if ($row['alias_'.$key]!==''){
							if ($lang == $key) {
								if($row['status']=='0'){
								
?>
								<span id="publish" value="<?=$row['id']?>">	
									<h3 class="publish"><?=$this->app->language('publish');?></h3>
								</span>
						
<?							
								} else {
?>
								<span id="unpublish" value="<?=$row['id']?>">	
									<h3 class="unpublish"><?=$this->app->language('unpublish');?></h3>
								</span>
<?									
								}
							}
							
						} 
						
					}	
?>
				</p>
				</td>
				
				
				
				
<?
						if ($lang == $key){
?>
							<td style="text-align: right;">
								
								<span style="color: black;" class="add_edit_q " value="<?=$row['id'].'_'.$key?>"><h3 class="publish"><?=$this->app->language('add_edit');?></h3></span>
									

								
							</td>	
				
<?
						} 
					$this->app->set_language($lang);
				}
?>				
				
				
					</tr>
				</table>
			</div>	
			
			</div>	
<?
			if(!$row['answer_ids']){
				$order = '1';
			}else{
				$order = $row['order'];
			}
				
?>			
			<span class="add_a tar" value="<?=$row['id'].'_'.$order;?>" ><?=$this->app->language('add_answer');?></span>
<?
			if($num_rows>0 AND $row['answer_ids']){
?>
			<!-- Answer field a_ 'text -->
			<div class="tar">
			<span class="edit_a" value="<?=$row['id'].'_'.$order.'_'.$row['answer_id'];?>" ><div class="edit_button"><?=$this->app->language('edit');?></div></span>
<?
			foreach($arr_langs AS $key=>$val){
				$array[$key]=$row['a_'.$key];
			}
			
			if(array_filter($array)) {
				
				foreach($arr_langs AS $key=>$val){
					$this->app->set_language($key);
					
				
						if ($lang == $key) {
								if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								} else {
									if(($row['url_type']!=='5')) {
?>							
										<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									}	
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?='empty question -->'.$key;?></span>
<?							
								}	
						} 
					//555555555555555555555
					
					$this->app->set_language($lang);
				}
				
			}
			$array = array();
?>				
			
		<?				
				if($row['url_type']=='1') {
?>					
			<img src="<?=$this->app->app_url().'images/'.$row['file_url'];?>" style="width: 50%; margin-left: 25%; margin-bottom: 1%;" />		
<?					
				}	
				if($row['url_type']=='3') {
?>
					<iframe style="margin-left: 25%; width:50%; height:360px; " src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
<?					
					
				}	
				
				if($row['url_type']=='4') {
?>
				<div style="margin-left:25%">
					
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
				</div>
<?					
					
				}	
				
				if($row['url_type']=='5') {
?>
				<div class="post_button">
					<a target="_blank" href="<?=$row['url_'.$lang]?>"><?=htmlspecialchars_decode($row['url_name_'.$lang]);?></a>
				</div>
<?					
					
				}	
				
				if($row['url_type']=='6') {
?>
					<div style="margin-left:25%">
<?				
						echo htmlspecialchars_decode($row['file_url']);
?>
					</div>
<?					
					
				}
				if($row['url_type']=='7') {
					
					echo $this->lib->addons->sys->action_wrap(htmlspecialchars_decode($row['a_'.$lang]), 'b_l');
					$this->lib->addons->info->get_price($row['answer_id'], 'price_admin');
				}
?>
			</div>
<?
			}
		
		}
		
	
		if ($i == $num AND $i > 0) {
			$order = $row['order']+1;
?>
			<span class="add_a tar" value="<?=$row['id'].'_'.$order;?>" ><?=$this->app->language('add_answer');?></span>

<?			
			
		}
	
		
	if($row['answer_ids']!==''){
		$a = explode(',',$row['answer_ids']);
		
		$num_a =  count($a);
		
		if($num_a == 1 and $a['0']>0 ){
	
			$order = '2';
?>
			<span class="add_a tar" value="<?=$this->lib->url->params('id').'_'.$order;?>" ><?=$this->app->language('add_answer');?></span>

			
			<?			
			
		}
	
	}
	
	
	// $check = '';
	$check = $row['q_'.$this->app->language()];
	$i++;
	}
	
	
		
	
?>		
		