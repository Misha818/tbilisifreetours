<? 
	
		$pay_style = "
						border: 1px solid #ccc;
						border-radius: 4px;
						box-shadow: 10px 10px 15px #888888;
						box-sizing: border-box;
						display: inline-block;"
						
						;
		$pay_info_a = "
						    text-align: center;
							font-size: 120%;
							word-wrap: break-word;
		";

	
	
	// headers
	$this->lib->addons->sys->read_more_headers('answers');	

	 $link = $this->app->alias();
	 $five = '0%';


		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$pc_m_style_read_more = 'border:none; box-shadow:none;  margin: -3% 0% 0% 0%; padding: 0; width:100%;';
			$header_style = 'text-align: center; margin: 15% 15% -1% 15%;';
			$img_style = "margin: 0; width:100%";
			$fb_share_right = ' right: -8%; ';
			
			
			
			
			
			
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
				<li style="font-size: 130%; color:red;" >&#10084;</li>
		
		
		
			
			</ul>
		</td>
	</tr>
</table>

</a>

</div>
			
			
			
			
			
			
			
			
			
<?			
			
		} else {
				
			$pc_m_style_read_more = 'border:none; box-shadow:none; margin: 7% 0% 0% 0%;';
			$header_style = 'margin: 3% 5% -3% 15%;';			
			$img_style = 'margin: 3% 5% '.$five.' 5%; width: 70%;';
			$fb_share_right = ' left: 1%; ';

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

<!-- Facebook share bottun  iframe -->
<div 
 style="
	
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
    overflow: hidden;
    margin-top: 0.6%;
    float: left;
    position: fixed;
    <?=$fb_share_right;?>
    bottom: 1%;
	
   
 "> 
<iframe src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Ftbilisifreetours.com%2F<?=$this->app->language()?>%2F<?=$link;?>%2F&layout=button&size=large&mobile_iframe=true&width=72&height=28&appId&locale=<?=$this->app->language('fb_lang');?>" width="120" height="28" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
</div>
<?	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
 ?>	
	
 <span>		
<div class="read_more" style="<?=$pc_m_style_read_more;?>" >

			
<?
	$i = 0;
	$check = '';
	$x = '';
	$num_rows = $db->num_rows($this->result);
	$num = $num_rows-1;
	
	
	while($row = $db->assoc($this->result)) {
		if($i == $num){
			$five = '5%';
		}
		
		if ($i > 0) {
			
			// Middel part 
?>
	<div style="margin: 0% 5% <?=$five;?> 15%; width: 75%; ">		 
		<p style="text-align: justify; width: 93%; font-size: 100%; word-wrap: break-word;" >
<?		
		if(($row['url_type']!=='5' AND $row['url_type']!=='7')) {
			echo htmlspecialchars_decode($this->lib->addons->sys->action_wrap($row['a_'.$lang], 'b_l'));
		}		
?>
		</p>
	</div>	
<?
			
				if($row['url_type']=='1') {

?>			
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style="height: auto; <?=$img_style;?>" >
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
					<div style="width: 70%; margin: auto;">
						<a style="margin: 5% 5% 5% 5%; text-decoration:none !important; text-shadow: none; font-size: 130%" target="_blanck" href="<?=$row['url_'.$lang];?>" class="ui-link">
							<span class="BookNow book">
							<?=htmlspecialchars_decode($row['url_name_'.$lang]);?>		
							</span>
						</a>

					</div>

<?					
				}
				
				
				if($row['url_type']=='6') {
					
					?>
	<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">		 
			
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
	</div>

<?					
				}
	
				if($row['url_type']=='7') {
					
?>
					<div style="margin: 0% 5% <?=$five;?> 15%; width: 75%; <?=$pay_style;?>">		 
						<p style="<?=$pay_info_a;?>" >
<?							
							echo htmlspecialchars_decode($this->lib->addons->sys->action_wrap($row['a_'.$lang], 'b_l'));
?>						
						</p>
<?
							$this->lib->addons->info->get_price($row['answer_id'], 'price_client');
?>						
					</div>

<?					
					
				}
		

	

		} else {
			
			$type_id = $row['type_id'];
?>
			<!-- Top part-->
			
			<div style="<?=$header_style;?>">
				<p style="text-align: center; font: italic bold 12px/30px Georgia, serif;  font-size: 100%; " >
					<h3 style="color: #4caf50"><?=htmlspecialchars_decode($row['q_'.$lang]);?></h3>
<?
					if($row['type_id']=='2') {
						$date_time = $this->lib->addons->sys->define_date_time($row['start_date'], $row['start_time']);
						
						if($row['status_date'] == '1' OR $row['status_date'] == '4'){

							echo $date_time['date'].' '.$date_time['time'].' <span title="'.$this->app->language('CST').'">CST</span>';
							
						}
						
						if($row['status_date'] == '2') {
							
							echo $this->app->language('daily').' '.$date_time['time'].' <span title="'.$this->app->language('CST').'">CST</span>';
						}
						
						if($row['status_date'] == '3') {
							
							echo $this->app->language('every').' '.$this->app->language(strtolower(date('l', strtotime($row['start_date'])))).' '.$date_time['time'].' <span title="'.$this->app->language('CST').'">CST</span>';
							
						}						
						
						
					}
?>				
				</p>
			</div>

			<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">		 
				<p style="text-align: justify; width: 93%; font-size: 100%; word-wrap: break-word;" >
<?
					if(($row['url_type']!=='5') AND $row['url_type']!=='7'){
						echo htmlspecialchars_decode($this->lib->addons->sys->action_wrap($row['a_'.$lang], 'b_l'));
					}
?>
				</p>
			</div>			
<?					
			
				if($row['url_type']=='1') {

?>			
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'images/'.TK_DS.$row['file_url'];?>" style="height: auto; <?=$img_style;?>" >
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
					<div style="width: 70%; margin: auto;">
						<a style="margin: 5% 5% 5% 5%; text-decoration:none !important; text-shadow: none; font-size: 130%" target="_blanck" href="<?=$row['url_'.$lang];?>" class="ui-link">
							<span class="BookNow book">
							<?=htmlspecialchars_decode($row['url_name_'.$lang]);?>		
							</span>
						</a>

					</div>

<?					
				}
				
				
							
				
				if($row['url_type']=='6') {
					
					?>
	<div style="margin: 0% 5% <?=$five;?> 15%; width: 70%">		 
			
<?				
 
				echo htmlspecialchars_decode($row['file_url']);
?>
	</div>

<?					
				}
				
				if($row['url_type']=='7') {
					
?>
					<div style="margin: 0% 5% <?=$five;?> 15%; width: 75%; <?=$pay_style;?>">		 
						<p style="<?=$pay_info_a;?>" >
<?							
							echo htmlspecialchars_decode($this->lib->addons->sys->action_wrap($row['a_'.$lang], 'b_l'));
?>						
						</p>
<?
							$this->lib->addons->info->get_price($row['answer_id'], 'price_client');
?>						
					</div>

<?					
					
				}
				
			}

	
	$i++;
	}
	
	
		
	
?>		
		
			</div>	
			
	
<?=$this->lib->addons->sys->footer($type_id, $this->lib->url->params('id'));?>					
</span>			