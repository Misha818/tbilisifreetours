
<?
	$owner = '0';
	if ($this->no_alias) {
?>
<div class="join_box">

<?=$this->no_alias;?>

<input type="hidden" value="<?=$owner;?>" id="owner"/>
</div>
<?		
	} else {
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$row = $db->assoc($this->result);

	// echo	$end_date = '2017-01-27';
	// echo ' ';
	// echo	$end_time = '11:54:53';
	
	 	$end_date = $row['end_date'];
		$end_time = $row['end_time'];  

		// echo $end_date.' '.$end_time; exit;

	$day_left = (int)$this->lib->date->diff(date('Y-m-d h:i:s'), $end_date.' '.$end_time, 'd');
	$hours_left = (int)$this->lib->date->diff(date('Y-m-d h:i:s'), $end_date.' '.$end_time, 'h');
	$minutes_left = (int)$this->lib->date->diff(date('Y-m-d h:i:s'), $end_date.' '.$end_time, 'm');
	
	if($day_left > 1) {
		
		if ($lang == 'ru') {
			$exp_date = 'Комментария'.' '.$row['name'].'а доступна в течении '.$day_left.' дней.';
		} 

		if($lang == 'en'){
			$exp_date = $this->app->language('review_of').' '.$row['name'].' '.$this->app->language('available_for').' '.$day_left.' '.$this->app->language('days');
		}
		
		if($lang == 'tr'){
			$exp_date = ' "'.$row['title'].'" '.'yoruma '.$day_left.' gün kaldı';
		}
		
		// $exp_date = $exp_date;
	} else if ($day_left == 1 AND $hours_left > 24){
		$h_left = $hours_left-24;
		if ($lang == 'ru') {
			$exp_date = 'Комментария'.' '.$row['name'].'а доступна в течении '.$day_left.' дня '.$h_left.' часа';
		} 

		if($lang == 'en'){
			$exp_date = $this->app->language('review_of').' '.$row['name'].' '.$this->app->language('available_for').' '.$day_left.' day '.$h_left.' hours';
		}
		
		if($lang == 'tr'){
			$exp_date = ' "'.$row['title'].'" '.'yoruma '.$day_left.'gün '.$h_left.' dakika kaldı';
		}
		
		// $exp_date = $exp_date;
	} else {
		
		
		
		if ($lang == 'ru') {
			$exp_date = 'Комментария'.' '.$row['name'].'а доступна в течении '.$minutes_left.' минут';
		} 

		if($lang == 'en'){
			
			$exp_date = $this->app->language('review_of').' '.$row['name'].' '.$this->app->language('available_for').' '.$minutes_left;
			if($day_left==1){
				$exp_date = $exp_date.' minute';	
			} else {
				$exp_date = $exp_date.' minutes';	
			}
				
		}
		
		if($lang == 'tr'){
			$exp_date = ' "'.$row['title'].'" '.'yoruma '.$minutes_left.' dakika kaldı';
		}
	
	
		// $exp_date = $day_left.'333333333333'.$exp_date;
	
	}
			
			
	

	
	
	
	
	
	
		
	
		
		
			
	
		if(is_string($this->owner)) {
			$owner = $row['name'];
		}
		
		if($row['image']){
			$img_link = $this->app->app_url().'/images/fb-contest-08-03-17/'.$row['image'];
		} else {
			$img_link = $this->app->theme_url().'images/middle/fb-contest-default-img.jpg';
		}	
		
		
?>

<input type="hidden" value="<?=$row['name'];?>" id="participant"/>
<input type="hidden" value="<?=$owner;?>" id="owner"/>
<input type="hidden" value="<?=$row['alias'];?>" id="alias"/>

<div style=" 
			  width: 100%;
			  height: 1000px;
			  overflow: hidden;
			  position: absolute;
">
<img src="<?=$img_link;?>"
	style="	position: relative;
		    top: -10px;
			width: 100%;
  "

 />	
 
</div>	
	
<? $this->lib->addons->sys->read_more_headers('contest');?>
	
	  
	<table data-role="none" id="myTable" class="display" cellspacing="0" width="100%" style="position: relative;  z-index: 1;  margin-top: 30%;" >
		
	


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

				<tr class="read_more" style="border: none; text-align: center; box-shadow: none; margin: 2px 13%;" >
					<td style="width: 100%; display: block; margin: auto;" id="user_space">
						<div class="vote_alert_box" style="color: #4CAF50" >
							<i class="fa fa-spinner fa-spin" style="font-size:50px; color: #4CAF50"></i>&nbsp;<?=$this->app->language('Loading...');?>	
						</div>	
					</td>
				</tr>
				
				
				
				
				
				
				
				
				<tr class="read_more" style="background-color: white; box-shadow: none; margin: 2px 13%;" >

	

					<td class="td_oval">
							<div class="oval" id="vote_num" title="<?=$row['name'].' '.$this->app->language('has').' '.$row['vote_num'].' '.$this->app->language('votes');?>">
								<?=$row['vote_num'];?>
							</div>
							
						<span style="text-align: center; " class="hidden_name_title">
							<div class="title_text">	
								"<?=$row['title'];?>"
							</div>
							<div class="name_text">	
								<?=$row['name'];?>	
							</div>	
							
							<div class="text_box read_more_show" value="<?=$row['q_id'];?>" style="">
								<?=$this->app->language('read_review');?>
							</div>
							<div class="text_box review show_<?=$row['q_id'];?>"  style="display:none">
								<?=$row['review'];?>
							</div>

							
							<div title="<?=$this->app->language('click_share');?>!" style="text-align: center;" >
								<a href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Ftbilisifreetours.com/<?=$this->app->alias();?>%2F%2F%2F&display=popup&ref=plugin&src=share_button" target="_blank">	
										<?=$this->app->language('help').' '.$row['name'].' '.$this->app->language('to_win_the_contest');?>!
								</a>	
							</div>
								
						</span>
					
					</td>	
					
					
					
					
					
					
					<td style="width: 100%;">
						<span style="text-align: center;" class="show_name_title">
						
							<div class="text_box title_text" style="">"<?=$row['title'];?>"</div>
							
							<div class="text_box name_text" style=""><?=$this->app->language('by').' '.$row['name'];?></div>
							
							
							<div class="text_box read_more_show" value="<?=$row['q_id'];?>" style="">
								<?=$this->app->language('read_review');?>
							</div>
							<div class="text_box review show_<?=$row['q_id'];?>"  style="display:none">
								<?=$row['review'];?>
							</div>
					
						</span>
					</td>	
					
					<td></td>
					
					<td class="vote_for">
					
					
						<a href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Ftbilisifreetours.com/<?=$this->app->alias();?>%2F%2F%2F&display=popup&ref=plugin&src=share_button" target="_blank">	
						<span  title="<?=$this->app->language('help').' '.$row['name'].' '.$this->app->language('to_win_the_contest');?>!" class="tooltip">
								<div class="oval oval_hover" title="" >
									<img src="<?=$this->app->theme_url()?>/images/small/candidate.png" style="width: 32%; margin-top: 36%; opacity: 0.9; filter: Alpha(opacity=50);" />
								</div>
						</span>		
						</a>
						<span style="display: block; text-align: center; ">
<?
						$arr_s = explode('_', $row['social']);
						foreach($arr_s AS $k=>$v) {
							if($k=='0' and $v=='1') {
?>
								<i style="color: #589442;" class="fa fa-tripadvisor"></i>
<?								
							}
							
							if($k=='1' and $v=='1') {
?>
								<i style="color: #c73112;" class="fa fa-google-plus"></i>

<?								
							}
							
							if($k=='2' and $v=='1') {
?>
								<i style="color: #23527c;" class="fa fa-facebook-official"></i>
<?								
							}
							
						}

?>						
						
						
						
						</span>
						
					</td>
					<td></td>
			
				
		
		
				</tr>
				
				
				
				
				<tr class="read_more" style="background-color: white; box-shadow: none; margin: 2px 13%; display: none" >
					<td style="height: 50px; "><?=$exp_date;?>.&nbsp;
					<?=$this->app->language('help').' '.$row['name'].' '.$this->app->language('to_win_the_contest');?>!</td>
				</tr>
			</tbody>
		</table>
		

	
	
	

	
<?
	}
?>
	
	
<div style="position: relative;" >	
 <? $this->lib->addons->sys->footer('contest');?>
</div>	