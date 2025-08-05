<? 

		$db = $this->lib->mysql;
		$lang = $this->app->language();
$html_img = '';
$img_name = '';
$img_exist = '0';				

	
	
	// headers
	$this->lib->addons->sys->read_more_headers('gallery');	

	 $link = $this->app->alias();
	 $five = '0%';


		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$pc_m_style_read_more = 'border:none; box-shadow:none;  margin: -3% 0% 0% 0%; padding: 15% 0% 0% 0%; width:100%;';
			$header_style = 'text-align: center;';
			$img_style = "margin: 0; width:100%";
			$fb_share_right = ' right: -8%; ';
			
			$friend_style = 'border: none;';
			$td_oval_style = 'width: 100%; margin: 0;';
			$friend = 'friend';
			$gallery_ul_style = 'position: fixed; top: 0';		
			
			
			
			
			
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
	
		<td style="width: 100%" >
		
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
				
			$pc_m_style_read_more = 'border:none; box-shadow:none; margin: 11% 0% 0% 3%; width: 70%;';
			$header_style = '';			
			$img_style = 'margin: 3% 5% '.$five.' 5%; width: 70%;';
			$fb_share_right = ' left: 1%; ';
			$friend_style = ' position: relative; float: left; padding: 2px 10px 2px 0px; ';
			$td_oval_style = 'width: 330px; margin: 0;';
			$friend = ' ';
			$gallery_ul_style = 'padding: 10% 0% 1% 0%; ';
?>	
<style>



</style>


<div 
 style="
	position: fixed;
	// width: 12%;
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
	overflow: hidden;
	margin: 11.8% 0 0 74%;
   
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


<?	
	
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
 ?>	
	
 <span>		

					


	
				
		

	

	
	
	
	
	
	
	
	
	
	
	
	
	
<?

	$html = "";
	$img = "";
	$yutube = "";
if ($detect->isMobile() OR $detect->isTablet()) {
	
	$more = '3';
	$device = '3';
	
	
while($row = $db->assoc($this->result)) {

	
	
	
	

	if ($row['type_id'] == '1') {
			
		$arr_id = explode('.', $row['name']);
		$img_id = $arr_id['0'];	

		if($this->img_name) {
			$img_name = $this->img_name;
			if($img_id == $img_name) {
				$img_exist = '1';
			} 
		}
	
	
		$img = $img.'
		
			
							<div tyle="text-align: center;" id="'.$img_id.'" >
							


								<a target="_blank" href="'.$this->app->app_url().'gallery/'.$row['name'].'" download>			
										<div class="download" style="display:block; bottom: inherit;" >
														
											'.$this->app->language('download').'...			
										
										</div>
									</a>
								<img style="width: 100%; margin-bottom: 2%;" alt="'.$row['description'].'" class="" src="'.$this->app->app_url().'gallery/'.$row['name'].'">	
							</div>			
			
		
		';
		
	
	}
	
}





	

	
	
	
} else {
	$more = '9';
	$device = '9';
	
while($row = $db->assoc($this->result)) {
	
	
	

	if ($row['type_id'] == '1') {
			
		$arr_id = explode('.', $row['name']);
		$img_id = $arr_id['0'];	

		if($this->img_name) {
			$img_name = $this->img_name;
			if($img_id == $img_name) {
				$img_exist = '1';
			} 
		}
	
	
	
		$link = $link.'/img/'.$img_id;
		$img = $img.'
		
			
							<div class="middle zoom-middle" value="'.$row['width'].'"  id="'.$img_id.'" >
							
								
								
							
								<img style="
									width: '.$row['width'].'%;
									left: '.$row['left'].'%;
									top: '.$row['top'].'%;
								" alt="'.$row['description'].'" class="" src="'.$this->app->app_url().'gallery/'.$row['name'].'"
								
								title="'.$row['description'].'"
								
								/>	
									
									<span>
									

										<!-- Facebook share bottun  iframe -->
										<div 
											 style="
												
												width: 0%;
												z-index: 1;
												float: left;
												display: block;
												position: relative;
												bottom: 31px;
												right: -10px;
												
											   
											 "> 
											<iframe src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Ftbilisifreetours.com/'.$link.'%2F&layout=button&size=large&mobile_iframe=true&width=72&height=28&appId&locale='.$this->app->language('fb_lang').'" width="120" height="28" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>

											</div>
									
											<div class="download" >
												<a data-role="none" class="download_href" style="text-decoration: none; color: white; " target="_blank" href="'.$this->app->app_url().'gallery/'.$row['name'].'" download>			
																	
														'.$this->app->language('download').'...			
													
												</a>
											</div>
										<div class="img_close" value="'.$row['width'].'"  >
											'.$this->app->language('close').'
										</div>			
									</span>
							</div>			
		
		';
		
	
	}
	
}


}
	



	if($img_exist !== '1' and $img_name !== '') {
			$sql_img = "SELECT
				  `file_url`.`id`,  
				  `file_url`.`name`,
				  `file_url`.`description`,
				`image_possitioning`.`width`,
				`image_possitioning`.`left`,
				`image_possitioning`.`top`
				FROM `file_url`
				LEFT JOIN `image_possitioning` ON `image_possitioning`.`file_url_id` = `file_url`.`id`
				WHERE `file_url`.`status` = '1'
				AND LEFT(`file_url`.`name`, INSTR(`file_url`.`name`, '.') - 1)  = '".$img_name."'
				
				";
				
	
			$result_img = $db->query($sql_img);
			$row_img = $db->assoc($result_img);
			$link = $link.'/img/'.$img_name;
			if ($detect->isMobile() OR $detect->isTablet()) {
				
						
			$html_img = '
						
						<div tyle="text-align: center;" id="'.$img_name.'" >
							
								<a target="_blank" href="'.$this->app->app_url().'gallery/'.$row_img['name'].'" download>			
										<div class="download" style="display:block; bottom: inherit; width:100%!important;" >
														
											'.$this->app->language('download').'...			
										
										</div>
									</a>
								<img title="'.$row['description'].'" style="width: 100%; margin-bottom: 2%;" alt="'.$row_img['description'].'" class="" src="'.$this->app->app_url().'gallery/'.$row_img['name'].'">	
							</div>	
			
			';
				
				
			} else {
	
			$link = $link.'/img/'.$img_name;
			$html_img = '
			
						<div class="middle zoom-middle" value="'.$row_img['width'].'"  id="'.$img_name.'" >
							
								<img style="
									width: '.$row_img['width'].'%;
									left: '.$row_img['left'].'%;
									top: '.$row_img['top'].'%;
								" alt="'.$row_img['description'].'" class="" src="'.$this->app->app_url().'gallery/'.$row_img['name'].'"
								
								title="'.$row_img['description'].'"
								
								/>	
									<!-- Facebook share bottun  iframe -->
										<div 
											 style="
												
												width: 0%;
												z-index: 1;
												float: left;
												display: block;
												position: relative;
												bottom: 31px;
												right: -10px;
												
											   
											 "> 
											<iframe src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Ftbilisifreetours.com/'.$link.'%2F&layout=button&size=large&mobile_iframe=true&width=72&height=28&appId&locale='.$this->app->language('fb_lang').'" width="120" height="28" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>

											</div>
									
									<span>
											<div class="download" >
												<a data-role="none" class="download_href" style=" text-decoration: none; color: white; " target="_blank" href="'.$this->app->app_url().'gallery/img/'.$row_img['name'].'" download>			
																	
														'.$this->app->language('download').'...			
													
												</a>
											</div>
										<div class="img_close" value="'.$row_img['width'].'"  >
											'.$this->app->language('close').'
										</div>			
									</span>
							</div>			
		
			
			';
			
			}
	}











	
?>	
	
	
	
	
	
	
	
	
	
<div class="read_more" style="<?=$pc_m_style_read_more;?>" >
	
			<div style="<?=$header_style;?>">
			<!-- Top part-->
			
				
	
	
	
	
	
	
		 
			
<?
				
?>				
			</div>

			
				<div class="boss" style="width: 100%">

					<?=$html_img.$img;?>
				
					
				</div>	
				
<?
if($device == '3') {
	$style = 'width: 100%';
	$br = '<br /><br /><br /><br /><br />';
} else {
	$style = '';
	$br = '';
}

?>				
				
				<div class="more" style="<?=$style;?>" value="<?=$more;?>" id="<?=$device;?>"><?=$this->app->language('load_more');?></div>
<?					
				// echo $br;

				
				
				
				
				
				
							
				
				
			

	
	
	
		
	
?>		
		
			</div>	
			
	
<? $this->lib->addons->sys->footer('new_footer');?>					
</span>	






