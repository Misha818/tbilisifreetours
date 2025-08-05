
<?=$this->lib->addons->tours->pc_lang();?>
<br />
<br />
<br />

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
	echo $num_rows.'UL';
	
	while($row = $db->assoc($this->result)) {

		
		if ($i > 0) {
			
			// Middel part 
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
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
<?							
								} else {
							
?>							
								<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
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
			<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style="width:100%; margin-bottom: 1%" >		
<?					


				}
				if($row['url_type']=='3') {
?>
					<iframe width="970" height="500" src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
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
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
<?							
								} else {
							
?>							
								<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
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
					<img src="<?=$this->app->app_url().'images/'.$row['file_url'];?>" style="width: 100%; margin-bottom: 1%;" />		
<?			
				}

				if($row['url_type']=='3') {
?>
					<iframe width="970" height="500" src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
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
		
			<div style="text-align: left;" >
<?
			foreach($arr_langs AS $key => $value){
				$this->app->set_language($key);
?>				
			<table style="width: 100%;">
				<tr>
				<td style="width: 30%;">
				<p style="text-align: left; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
<?
						if ($row['q_'.$key]==''){
?>
							<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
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
						<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_alias_'.$key);?></span>
<?							
							
						} else {
							if ($lang == $key) {
?>
								<span style="color: black"><?=$this->lib->url->base_url().$row['alias_'.$key]?></span>

<?							
							}
						}
						?>
				</p>
				</td>
<?
						if ($lang == $key){
?>
							<td style="text-align: right;">
								<p style="text-align: right; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >	
										<span style="color: blue;" class="add_edit_q" value="<?=$row['id'].'_'.$key?>"><?=$this->app->language('add_edit');?></span>
									

								</p>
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
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
<?							
								} else {
?>							
								<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;" ><?=$this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');?></p>
<?								
									
								}	
						} else {
							if ($row['a_'.$key]==''){
?>
									<span style="color: red; border: 1px solid red"><?=$this->app->language('empty_q_'.$key);?></span>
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
			<img src="<?=$this->app->app_url().'images/'.$row['file_url'];?>" style="width: 100%; margin-bottom: 1%;" />		
<?					
				}	
				if($row['url_type']=='3') {
?>
					<iframe width="970" height="500" src="https://www.youtube.com/embed/<?=$row['file_url']?>"></iframe>
<?					
					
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
		