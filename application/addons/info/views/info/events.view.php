
<input type="hidden" name="num" id="num" value="<?=$this->num;?>"/>
<? 

	$this->lib->Mobile_Detect;
	$detect = new Mobile_Detect;
		
	if ($detect->isMobile() OR $detect->isTablet()) {
			$search = '';
			$search_box = '';
		} else {
			$search = 'width: 10%; float: right';
			$search_box = 'width: 88%; float: left';
		}
				
		


if(!$this->search) {
	
	// headers
	 $this->lib->addons->sys->read_more_headers('answers');	

}
	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$arr_langs = $this->app->allowed_languages();
	 
if(!$this->search) {
?>	
	
 <br />
 <br />
 <br />
 <br />
 <br />
 
 
<div class="read_more"  >
	
	<div class="tar">
		<div style="<?=$search_box;?>" >
			<input value="<?=$this->search_box;?>" placeholder="<?=$this->app->language('search_event');?>" type="search" name="search" id="search" style="line-height: 32px;" />
		</div>
		<div style="<?=$search;?>" >
		
			<button id="search_button" style="line-height: 21px;"><?=$this->app->language('search');?></button>
		</div>
	</div>

</div>
<?
}
?>
	
 <span class="event_content">
			
<?
	if(!$db->num_rows($this->result)>0){
?>		
<div class="read_more"  >
	
	<div class="tar">
		<div style="width: 100%; float: left" >
		  <?=$this->app->language('nothing_found');?>
		</div>
	</div>

</div>
<?		
	}
	
	
	while($row = $db->assoc($this->result)) {
			$date_time = $this->lib->addons->sys->define_date_time($row['start_date'], $row['start_time']);
?>
<div class="read_more"  >
	
	<div style="margin-top: -2%;">
<?

$st = $this->lib->addons->sys->action_wrap($row['q_'.$this->app->language()], 'b_l');
	$num = 115;

	$string_length = strlen($this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l'));
	
	$string = $this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l');
	
	
		if($string_length > $num) {
			$text = htmlspecialchars_decode(substr($this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l'), 0, $num).' <a target="_blank" href="'.$this->lib->url->base_url().$row['alias_'.$lang].'" >'.$this->app->language('read_more').'</a>');
		} else {
			$text = htmlspecialchars_decode($this->lib->addons->sys->action_wrap($row['a_'.$this->app->language()], 'b_l'));
		}

  
	if(!getimagesize($this->app->app_url().'images/'.$row['file_url'])) {
		$img = $this->app->app_url().'themes/frontend/default/images/small/logo.png';
	} else {
		$img = $this->app->app_url().'images/'.$row['file_url'];
	}
	
?>		

				<img class="img_box" src="<?=$img?>" style="width: 25%;     height: auto; margin-top: 1%; margin-bottom: 1%; float: left" >		



				<div class="text_div" style="margin-left: 40%;">
						<p style="font: italic bold 12px/30px Georgia, serif;	font-size: 150%;  word-wrap: break-word; color: #4caf50;     margin-bottom: 1%;" >
					<a style="color:#4caf50;" target="_blank" href="<?=$this->lib->url->base_url().$row['alias_'.$lang];?>">		
							<?=$this->lib->addons->sys->action_wrap($row['q_'.$this->app->language()], 'b_l');?>
					</a>
						</p>
					<span style="font-size: 95%;">
						<?=$this->app->language('tbilisi').' '.$this->app->language('georgia');?>
					</span>
					
					<p style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;">
<?
						if($row['status_date'] == '1' OR $row['status_date'] == '4' OR $row['status_date'] == '2'){

							echo $date_time['date'].' '.$date_time['time'].' <span title="'.$this->app->language('CST').'">CST</span>';
							
						}
						
						// Daily Events // Every day
						// if($row['status_date'] == '2') {
							// echo $this->app->language('daily').' ';
							
							// echo $date_time['time'].' CST';
						// }
						
						if($row['status_date'] == '3') {
							
							
							
							echo $this->app->language('every').' '.$this->app->language(strtolower(date('l', strtotime($row['start_date'])))).' '.$date_time['time'].' <span title="'.$this->app->language('CST').'">CST</span>';
							
							// echo $date_time['time'].' CST';
							
						}
							
?>
					</p>
					
			
					<!--
					
					<p class="text_box" style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%;  word-wrap: break-word;">
						<?/*=$text;*/?>
					</p>
					-->
				</div>
		
				
			
							
	</div>
</div>
	<br />
	
<?	
		$type_id = $row['type_id'];
	
	
	}

$numbers = (int)$this->numbers;

if ($this->num>0) {
	$check_numbers = true;	
} else {
	$check_numbers = false;	
}
	
	
  $paginate = (int)$this->num/$numbers;
  $paginate = (int)round($paginate);


 if($this->pagination_val) {
	 $pagination_val = (int)$this->pagination_val;
 } else {
	 $pagination_val = 0;
 }
 
 
	 $i = (int)$pagination_val+$numbers;
	 $stop =  (int)$pagination_val;
	 
	$prev_next =  (int)$pagination_val+9;
	 
?>

<div class="pagination_box">	

<input type="hidden" value="<?=$this->pagination_start;?>" name="pagination_start" id="pagination_start">  
<input type="hidden" value="<?=(int)$this->pagination_start+$numbers;?>" name="pagination_end" id="pagination_end">  


<?	
$change_button = (int)$this->pagination_val - (int)$pagination_val;
if($change_button > $numbers OR $change_button < -$numbers){
	
}

	while($i !== $stop) {
		
		if($i == $pagination_val+$numbers){
			
			if((int)$pagination_val !== (int)$prev_next) {
				$class="pagination_val";
			} else {
				$class="prev_next";
			}	
	?>
	<ul class="pagination">
	  <li><span  class="<?=$class;?>" value="next" >»</span></li>
	<?		
		}
		
		
		if($i == (int)$pagination_val+1) {
			$class = "active";
		} else {
			$class = "pagination_val";
		}
		
		$value = $i-1;
	if($check_numbers) {
		
	?>
	  <li><span class="<?=$class;?>" value="<?=$value;?>"><?=$i;?></span></li>
	  
	<?
	}
	  if($i == $stop+1){
			if((int)$pagination_val == '') {
				$class="prev_next";
			} else {
				$class="pagination_val";
			}
	?>    
		<li><span class="<?=$class;?>" value="previous" >«</span></li>
	</ul>
	  
		
	<?	
		}
	  $i--;
	 }	
?>


  
	
</div>	
  

</span>

<?



if(!$this->search) {
	
// Footer
 echo $this->lib->addons->sys->footer();

}	
 
 
 ?>					