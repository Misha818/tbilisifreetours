<?
$db = $this->lib->mysql;

	if($this->mark == '') {
		$TpAr = 'TpAr';
		$TpAr_style = '
			width: 12%;
			text-decoration: none;
			z-index: 1;
			transition: 0.3s;
			overflow: hidden;
			margin-bottom: -8%;
			margin-top: 1%;
		';
	} else {
		$TpAr = '';
		$TpAr_style = '
			width: 12%;
			text-decoration: none;
			z-index: 1;
			transition: 0.3s;
			overflow: hidden;
			bottom: 0%;
			position: fixed;
		';
	}

	$lang_id = '1';
	
	if ($this->app->language() == 'en') {
		$lang_id = '1';
	}			
	
	if ($this->app->language() == 'tr') {
		$lang_id = '2';
	}			
	if ($this->app->language() == 'ru') {
		$lang_id = '3';
	}			
			
		$sql = "SELECT
					  `id`,
					  `text`,
					  `date`,
					  `name`,
					  `language_id`,
					  `status`
					FROM `review`
					WHERE `language_id` = '".$lang_id."'
					ORDER BY `id` DESC
					LIMIT 0, 5;
					";	
		
		$result = $db->query($sql);	

		$TA_link = "https://www.tripadvisor.com/Attraction_Review-g294195-d11717070-Reviews-Tbilisi_Free_Tours-Tbilisi.html#REVIEWS";
		if($this->app->language() == 'en'){
			$TA_link = "https://www.tripadvisor.com/Attraction_Review-g294195-d11717070-Reviews-Tbilisi_Free_Tours-Tbilisi.html#REVIEWS";
		} 
		
		if($this->app->language() == 'ru'){
			$TA_link = "https://www.tripadvisor.ru/Attraction_Review-g294195-d11717070-Reviews-Tbilisi_Free_Tours-Tbilisi.html#REVIEWS";
		} 
		
		if($this->app->language() == 'tr'){
			$TA_link = "https://www.tripadvisor.com.tr/Attraction_Review-g294195-d11717070-Reviews-Tbilisi_Free_Tours-Tbilisi.html#REVIEWS";
		} 
		
?>


<div id="<?=$TpAr;?>" class="social_widgets"
 style="<?=$TpAr_style;?>">
 
 

<!-- meteo.gov.ge -->
<div style="margin-left:-6%" >
	<iframe src='http://meteo.gov.ge/imeteo.php?v=1;2;21;1;0;0;2' frameborder='0' scrolling='no' width='170' height='153' border='0' ></iframe>
</div>
<br />
 
<table >
	<tr>
		<td>
<a style="text-decoration: none;" target="_blank" href="<?=$TA_link;?>">
	<img src="<?=$this->app->theme_url()?>images/small/TripAdvisor_running_lines_<?=$this->app->language();?>.png" /></a>
		</td>
	</tr>	
	<tr>	
		<td style="" >
		
		<div style="width: 36%;" >
			<ul id="webTicker" class="">
				<li style="font-size: 130%; list-style-type: none;" >
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				</li>
				<?
			while($row = $db->assoc($result)) {
				$date = explode('-', $row['date']);

				 $month = $this->lib->addons->sys->get_month($date['1']);
				// exit;
?>						
				<li style="font-size: 130%;" >"<?=$row['text'];?>"
					<span style="color: #828282"><?=$month.'  '.$date['2'].', '.$date['0'].' - '.$this->app->language('a_tripAdvisor_traveller'); ?> </span>
					
<?
					if ($this->app->language() == 'tr') {
						echo '<span style="color: #4caf50;">Tbilisi Free Tours</span>'.$this->app->language('read_reviews_of').'.';
					} else{
						echo $this->app->language('read_reviews_of').' ';?><span style="color: #4caf50;">Tbilisi Free Tours </span>
						<?=$this->app->language('on_tripadvisor').'.';
					}
?>					
					
				</li>	
<?				
			}
?>			
	
	
			</ul>
		</div>
		</td>
	</tr>
</table>


</div>