
<? 
	// headers
	$this->lib->addons->sys->read_more_headers('home_new');	

	 $link = $this->app->alias();
	 $lang = $this->app->language();	


		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$pc_m_style_read_more = 'border:none; box-shadow:none;';
			$header_style = 'text-align: center;';
			$icons = 'text-align: center;';
			$br = '<br />';
			$img_width = 'width:35%';
			$myli = 'myli_mobile';
			$ul_margin = 'margin-left: -9%;';
			
			// if($this->app->language() == 'ru') {$left = '166px;';} else{$left = '205px';}
			$fb_share = 'right: 10px; bottom: 6px; background-color: #4267b2; border-radius: 4px;
									padding: 4px 12px;';
			
			$fb_buttom_A_style = '  line-height: 160%;
									font-weight: 100;
									font-size: 0.9em;
									list-style: none;
									text-decoration: none;
									color: white;
									
	';
			
			$fb_buttom = '<div class="fb-share-button" data-href="http://tbilisifreetours.com/useful-tips" data-layout="button" data-size="large" data-mobile-iframe="true"><a style="'.$fb_buttom_A_style.'" class="fb-xfbml-parse-ignore" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Ftbilisifreetours.com%2F'.$link.'&amp;src=sdkpreparse">'.$this->app->language('share').'</a></div>';
		
		if($this->app->language() == 'en'){
			$TA_link = "https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-ehttps:__2F____2F__www__2E__tripadvisor__2E__com__2E__tr__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html";
		} 
		
		if($this->app->language() == 'ru'){
			$TA_link = "https://www.tripadvisor.ru/UserReviewEdit-g294195-d11717070-ehttps:__2F____2F__www__2E__tripadvisor__2E__com__2E__tr__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html";
		} 
		
		if($this->app->language() == 'tr'){
			$TA_link = "https://www.tripadvisor.com.tr/UserReviewEdit-g294195-d11717070-ehttps:__2F____2F__www__2E__tripadvisor__2E__com__2E__tr__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html";
		} 

?>		
<div id="TpAr"
 style="
	
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
	overflow: hidden;

	position: fixed;
	bottom: 0;
	left: 0;
   
 ">
	<a style="text-decoration: none;" target="_blank" href="<?=$TA_link;?>">	
<table >
	<tr style="background-color: white;">
		<td>

	<img src="<?=$this->app->theme_url()?>images/small/TripAdvisor_running_lines_mobile.png" alt="TripAdvisor" class="widEXCIMG" id="CDSWIDEXCLOGO"/>
		</td>
	
		<td style="" >
		
			<ul id="webTicker">
			<li style="font-size: 130%; list-style-type: none;" >
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;			
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			
			
			</li>	

				<li style="font-size: 130%; color:red;" >&#10084;</li>
				<li style="font-size: 130%;" >
					
					<span style="color: #4caf50">
<?
					if ($this->app->language() == 'en') {

						echo 'Review us on TripAdvisor!';
					} 
					
					if ($this->app->language() == 'ru') {

						echo $this->app->language('TA_review');
					} 
					
					if ($this->app->language() == 'tr') {

						echo "Lutfen TripAdvisor'da turumuz hakk?nda bir yorum yaz?n!";
					} 
?>					
					</span>
				</li>	
				
				<li style="font-size: 130%; color:red;" >
					&#10084;
					
				</li>
		
		
		
			
			</ul>
		</td>
	</tr>
</table>

</a>

</div>
			
			
			
			
			
			
			
			
			
<?			
			
		} else {
			
			$pc_m_style_read_more = 'border:none; box-shadow:none; margin: 0px 0%;';
			$header_style = 'margin: 0% 5% -3% 15%;';
			$icons = 'margin-left: 15%; margin-top: 10%;';
			$br = '';
			$img_width = 'width:15%';
			$myli = 'myli';
			$ul_margin = 'margin-left: 16%;';
			$fb_share = 'left: 24px; top: 130px;';
			
			$fb_buttom = '<iframe src="https://www.facebook.com/plugins/share_button.php?href=http://tbilisifreetours.com/'.$this->app->language().'/'.$link.'%2F&layout=button&size=large&mobile_iframe=true&width=72&height=28&appId=1299519143404472&locale='.$this->app->language('fb_lang').'" width="120" height="28" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>';
			
?>	



<div 
 style="
	position: fixed;
	// width: 12%;
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
	overflow: hidden;
	margin: 10% 0 0 70%;
   
 ">
 
 
 
<?
if($this->app->language() == 'en'){
?> 
	 
		<div id="TA_cdswritereviewlg337" class="TA_cdswritereviewlg">
			<ul id="qX16WpcxOa4v" class="TA_links FwBQY3Pa6ShV">
				<li id="q4T0BE3EH24" class="0q2yLywSGYy">
					<a target="_blank" href="https://www.tripadvisor.com/"><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/medium-logo-12097-2.png" alt="TripAdvisor"/></a>
				</li>
			</ul>
		</div>
		<script src="https://www.jscache.com/wejs?wtype=cdswritereviewlg&amp;uniq=337&amp;locationId=11717070&amp;lang=en_US&amp;lang=en_US&amp;display_version=2"></script>

	 
<?
}
?> 

<?
if($this->app->language() == 'ru'){
?> 
		<div id="TA_cdswritereviewlg120" class="TA_cdswritereviewlg">
		<ul id="sv4dX0Xub" class="TA_links mN2po0d">
			<li id="SwM5O3yN2mB" class="mAHkkIACr">
				<a target="_blank" href="https://www.tripadvisor.ru/"><img src="https://www.tripadvisor.ru/img/cdsi/img2/branding/medium-logo-12097-2.png" alt="TripAdvisor"/></a>
			</li>
		</ul>
		</div>
		<script src="https://www.jscache.com/wejs?wtype=cdswritereviewlg&amp;uniq=120&amp;locationId=11717070&amp;lang=ru&amp;lang=ru&amp;display_version=2"></script>


<?
}
?> 


<?
if($this->app->language() == 'tr'){
?> 
		
		<div id="TA_cdswritereviewlg512" class="TA_cdswritereviewlg">
			<ul id="FNowtMSFANFu" class="TA_links REWOPhydV8">
				<li id="NVoPVpaG" class="YQrvEEHkd">
					<a target="_blank" href="https://www.tripadvisor.com.tr/"><img src="https://www.tripadvisor.com.tr/img/cdsi/img2/branding/medium-logo-12097-2.png" alt="TripAdvisor"/></a>
				</li>
			</ul>
		</div>
		<script src="https://www.jscache.com/wejs?wtype=cdswritereviewlg&amp;uniq=512&amp;locationId=11717070&amp;lang=tr&amp;lang=tr&amp;display_version=2"></script>


<?
}
?> 

				<br />

				<div class="modal" id="ex1" style="">
					<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTbilisiFreeTours%2F&tabs&width=500&height=214&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId&locale=<?=$this->app->language('fb_lang');?>" width="240" height="200" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" data-tabs="messages"></iframe>
				</div>
 


</div>



<?

		}

?>





<div 
 style="
	
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
    overflow: hidden;
    margin-top: 0.6%;
    float: left;
    position: fixed;
    <?=$fb_share;?>
	
 "> 
 
		<?=$fb_buttom;?>

</div>

<?	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
 ?>	
	
 <br />
 <br />
 <br />
 <span>
 

 <div style="<?=$icons;?>" class="myicons">
	 <img title="<?=$this->app->language('food');?>" class="food" src="<?=$this->app->theme_url()?>images/small/food.png"  style="<?=$img_width;?>">
<?=$br?>	
	<img title="<?=$this->app->language('restaurants_cafes');?>" class="fork" src="<?=$this->app->theme_url()?>images/small/fork.png"  style="<?=$img_width;?>">
<?=$br?>	
	 <img title="<?=$this->app->language('drinks');?>" class="drink" src="<?=$this->app->theme_url()?>images/small/drink.png"  style="<?=$img_width;?>">
<?=$br?>	
	 <img title="<?=$this->app->language('nightlife');?>" class="clubs" src="<?=$this->app->theme_url()?>images/small/clubs.png"  style="<?=$img_width;?>">
 </div>
	 
 
 
<?
	// Food (type_id = 9)
	$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_".$lang."`,
				  `info_type`.`type`,
				  `info_q`.`type_id`,
				  `alias`.`".$lang."`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  	
				WHERE   `info_q`.`type_id` = '9' AND `info_q`.`status` = '1'					
				ORDER BY `info_q`.`id`  
				LIMIT 0, 100 ";
				

		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		} else {
			
			$checker = 0;
			while($row = $db->assoc($result)) {
				if ($checker == 0) {
?>
					<div class="food_child all_childs" style="display:none; margin: auto;">
					<div style="<?=$header_style;?>">
						<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
							<h3 style="color: #ec8238">

							<?=$this->app->language(strtolower($row['type']));?>
							
							</h3>
					
						</p>
					</div>	
					<br />

					<ul data-role="none" style="<?=$ul_margin;?>; ">
<?	
				} 
				
			
?>
					<a style="color: black; " target="_blank" href="<?=$this->lib->url->base_url().$row[$lang]?>">
						<li class="<?=$myli;?>"  >
							<?=$row['text_'.$lang];?>
						</li>
					</a>
						<br />
						
<?				
				
				$checker++;	
			}

?>			

<li class="<?=$myli;?>"  >
							
			<br />
			<br />
			<br />
</li>
<?
		}
		
?>

		
		
		
					</ul>
				<br />
				<br />
				<br />
				<br />
				</div>
				




<?
	// Restaurants (type_id = 10)
	$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_".$lang."`,
				  `info_type`.`type`,
				  `info_q`.`type_id`,
				  `alias`.`".$lang."`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  	
				WHERE   `info_q`.`type_id` = '10' AND `info_q`.`status` = '1'					
				ORDER BY `info_q`.`id`  
				LIMIT 0, 100 ";
				

		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		} else {
			
			$checker = 0;
			while($row = $db->assoc($result)) {
				if ($checker == 0) {
?>
					<div class="fork_child all_childs" style="display:none; margin: auto;">
					<div style="<?=$header_style;?>">
						<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
							<h3 style="color: #ec8238">

							<?=$this->app->language(strtolower($row['type']));?>
							
							
							</h3>
					
						</p>
					</div>	
					<br />

					<ul data-role="none" style="<?=$ul_margin;?>; ">
<?	
				} 
				
			
?>
					<a style="color: black; " target="_blank" href="<?=$this->lib->url->base_url().$row[$lang]?>">
						<li class="<?=$myli;?>"  >
							<?=$row['text_'.$lang];?>
						</li>
					</a>
						<br />
<?				
				
				$checker++;	
			}

		}
		

?>
					</ul>
					<br />
			
			<?
	// Cafes (type_id = 11)
	$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_".$lang."`,
				  `info_type`.`type`,
				  `info_q`.`type_id`,
				  `alias`.`".$lang."`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  	
				WHERE   `info_q`.`type_id` = '11' AND `info_q`.`status` = '1'					
				ORDER BY `info_q`.`id`  
				LIMIT 0, 100 ";
				

		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		} else {
			
			$checker = 0;
			while($row = $db->assoc($result)) {
				if ($checker == 0) {
?>
					
					<div style="<?=$header_style;?>">
						<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%; " >
							<h3 style="color: #ec8238">

							<?=$this->app->language(strtolower($row['type']));?>
														
							</h3>
					
						</p>
					</div>	
					<br />

					<ul data-role="none" style="<?=$ul_margin;?>; ">
<?	
				} 
				
			
?>
					<a style="color: black; " target="_blank" href="<?=$this->lib->url->base_url().$row[$lang]?>">
						<li class="<?=$myli;?>"  >
							<?=$row['text_'.$lang];?>
						</li>
					</a>
						<br />
<?				
				
				$checker++;	
			}
?>			
	<li class="<?=$myli;?>"  >
							
			<br />
			<br />
			<br />
</li>
<?
		}
		

?>
					</ul>
				</div>

			
			
</span>			
	
<?//=$this->lib->addons->sys->footer();?>					