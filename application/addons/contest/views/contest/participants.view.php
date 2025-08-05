

<?
	$this->lib->Mobile_Detect;
	$detect = new Mobile_Detect;

	if ($detect->isMobile() OR $detect->isTablet()) {
		$search = '';
		$search_box = '';
		$input_style = 'width: 100%; float: left;';
		$button_style = 'line-height: 30px; width: 100%;';
	} else {
		$search = 'width: 10%; float: right; ';
		$search_box = 'width: 88%; float: left';
		$input_style = 'float: left;';
		$button_style = 'line-height: 36px; width:100%; margin: 10% 0% 1% -17%;';
	}
			

	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	



<div style=" 
			  width: 100%;
			  // height: 1000px;
			  overflow: hidden;
			 position: relative;
			 margin-bottom: -14%;
">
<img src="<?=$this->app->theme_url().'images/middle/participants.jpg';;?>"
	style="	position: relative;
		    top: -10px;
			width: 100%;
  "

 />	
 
</div>	
<!--
	 
<div class="read_more" style="position: relative;" >
	<form action="<?/*=$this->lib->url->url('contest', 'participants', true, true); */?>" method="POST">
		<div style="<?/*=$search_box;*/?>" >
			<input data-role="none" style="<?/*=$input_style;*/?>" value="<?/*=$this->search_box;*/?>" placeholder="<?/*=$this->app->language('search_title');*/?>" type="text" name="search" id="search" style="line-height: 32px;" />
		</div>
		<div style="<?/*=$search;*/?>" >
		
			<button data-role="none" id="search_button" style="<?/*=$button_style;*/?>"><?/*=$this->app->language('search');*/?></button>
		</div>
	</form>

</div>

-->
	
	<table data-role="none" id="myTable" class="display" cellspacing="0" width="100%" style="position: relative; background-color: white;" >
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

	

					<td class="td_oval" >
							<div class="oval" title="<?=$row['name'].' '.$this->app->language('has').' '.$row['vote_num'].' '.$this->app->language('votes');?>">
								<?=$row['vote_num'];?>
							</div>
							
						<span style="text-align: center;" class="hidden_name_title">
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
								<?=$this->lib->addons->sys->action_wrap($row['review'], 'b_l');?>
							</div>

								<div>
									<a style="color: red" href="<?=$this->lib->url->base_url().$row['alias'];?>" target="_blank">		
											&rarr;<?=$this->app->language('vote_for').' '.$row['name'];?>&larr;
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
								<?=$this->lib->addons->sys->action_wrap($row['review'], 'b_l');?>
							</div>
					
						</span>
					</td>	
					
					
					<td class="vote_for">
						<a href="<?=$this->lib->url->base_url().$row['alias'];?>" target="_blank">	
						<span  title="<?=$this->app->language('vote_for').' '.$row['name'];?>" class="tooltip">
								<div class="oval oval_hover" title="" >
									<img src="<?=$this->app->theme_url()?>/images/small/candidate.png" style="width: 32%; margin-top: 36%; opacity: 0.9;" />
								</div>
						</span>		
						</a>
					</td>
			
				
		
		
				</tr>
<?
		}
?>		
			</tbody>
		</table>
		<br />
<? $this->lib->addons->sys->footer('contest');	 ?>