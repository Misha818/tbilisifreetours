<?
$db = $this->lib->mysql;
	
	if($this->mark == '') {
		
		$TpAr_style = '
			text-decoration: none;
			z-index: 1;
			transition: 0.3s;
			overflow: hidden;
			margin-top: 1%;
		';
	} else {
		
		$TpAr_style = '
			text-decoration: none;
			z-index: 1;
			transition: 0.3s;
			overflow: hidden;
			margin-top: 1%;
			bottom: 0px;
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
<script type="text/javascript" >
	window.onscroll = function() {myFunction()};

				function myFunction() {
					if (document.body.scrollTop > 420 || document.documentElement.scrollTop > 420) {
						$('#TpAr').css('position', 'fixed'); 
   						$('#TpAr').css('bottom', '0');
						$('#TpAr').css('left', ' ');
					} else {
<?
	if($this->mark == '') {

		echo    " 
						$('#TpAr').css('position', 'fixed'); 
   						$('#TpAr').css('bottom', '0');
						$('#TpAr').css('left', ' ');
				";
	} else {
		
		//Do Nothing! :)
	
	}
				
?>						
						
					}
				}
</script>			
 <!-- meteo.gov.ge -->
<a href="http://meteo.gov.ge" target="_blank"  style="outline:0"><img alt='meteo.gov.ge' src='http://meteo.gov.ge/meteo.php?v=1;2;21;1;2;0;2'  width='100%' height='33' border='0' /></a>
<div id="TpAr" 
 style="<?=$TpAr_style;?>">
 
 

<table >
	<tr style="background-color: white;">
		<td>
<a style="text-decoration: none;" target="_blank" href="<?=$TA_link;?>">
	<img src="<?=$this->app->theme_url()?>images/small/TripAdvisor_running_lines_mobile.png" alt="TripAdvisor" class="widEXCIMG" id="CDSWIDEXCLOGO"/></a>
		</td>
	
		<td style="" >
		
			<ul id="webTicker">
			<li style="font-size: 130%; list-style-type: none;" >
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
		</td>
	</tr>
</table>


</div>
