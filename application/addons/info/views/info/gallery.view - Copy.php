<? 

		$db = $this->lib->mysql;
		$lang = $this->app->language();

				

	
	
	// headers
	$this->lib->addons->sys->read_more_headers('home_new');	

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
			$gallery_ul_style = 'padding: 8% 4% 0% 4%;';		
			
			
			
			
			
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
				
			$pc_m_style_read_more = 'border:none; box-shadow:none; margin: 7% 0% 0% 12%; width: 61%;';
			$header_style = '';			
			$img_style = 'margin: 3% 5% '.$five.' 5%; width: 70%;';
			$fb_share_right = ' left: 1%; ';
			$friend_style = ' position: relative; float: left; padding: 2px 10px 2px 0px; ';
			$td_oval_style = 'width: 330px; margin: 0;';
			$friend = ' ';
			$gallery_ul_style = 'padding: 10% 0% 0% 0%; ';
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
	margin: 13% 0 0 74%;
   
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
	
	$arr_langs = $this->app->allowed_languages(); 
	$array=array();
 ?>	
	
 <span>		
<div class="read_more" style="<?=$pc_m_style_read_more;?>" >

					


	
				
		

	

	
	
	
	
	
	
	
	
	
	
	
	
	
<?

	$html = "";
	$img = "";
	$yutube = "";
while($row = $db->assoc($this->result)) {


	if ($row['type_id'] == '1') {
		
	
		$img = $img.'
		
				<div class="'.$friend.'" style=" '.$friend_style.' " >
						
							<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
								<div style="margin-top: 3%;"><h3 style="color: #ec8238 !important">'.$row['description'].'</h3></div>	
							</span>

							<div class="my-crop-parent" style=" ">
							
								<img style="
								// width: 123%;
								// position: relative;
								// left: 50%;
								// transform: translate(-50%,0);
								
							" alt="" class="my-cropp" src="'.$this->app->app_url().'gallery/'.$row['name'].'">	
													
									
											
							</div>			
				</div>
		
		';
		
	
	}
	
}
	
	
?>	
	
	
	
	
	
	
	
				<ul class="gallery_ul" style="<?=$gallery_ul_style;?>">
				  <li class="gallery_li" style="border-top-left-radius: 2em;" ><span  >Photo Gallery</span></li>
				  <li class="gallery_li"  style="float:left; border-top-right-radius: 2em;"><span >Video Gallery</span></li>
				  
				  
				  
				  <li class="gallery_li_right"   ><span style="color: black " >Something</span></li>
				</ul>
	
	
	
	
			<div style="<?=$header_style;?>">
			<!-- Top part-->
			
				
	
	
	
	
	
	
		 
			
<?
				
?>				
			</div>

			
				<div class="boss" style="width: 100%">

					<?=$img;?>
				
					<div class="<?=$friend;?>" style=" <?=$friend_style;?> " >
						<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
							<div style="margin-top: 3%;"><h3 style="color: #ec8238 !important"><?/*=$this->app->language('tour_2');*/?></h3></div>	
						</span>
					
					
						<div class="td_oval" style="<?=$td_oval_style;?>" >
						
							<img style="opacity: 1;" alt="" class="friend-img" src="<?=$this->app->app_url().'gallery/ac9ac61b.png';?>" >	
												
						
										
						</div>			
					</div>


					<div class="<?=$friend;?>" style="<?=$friend_style;?>" >
						<span style="text-align: center; margin-bottom: -5%; margin-top: 10%;" class="">
							<div style="margin-top: 3%;"><h3 style="color: #ec8238 !important"><?/*=$this->app->language('tour_2');*/?></h3></div>	
						</span>
					
					
						<div class="td_oval" style="<?=$td_oval_style;?>" >
						
							<img style="opacity: 1;" alt="" class="friend-img" src="<?=$this->app->app_url().'gallery/ac9ac61b.png';?>" >	
												
						
										
						</div>			
					</div>
					
				</div>	
			
				
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'gallery/ac9ac61b.png';?>" style="height: auto; <?=$img_style;?>" >
					</div>		

					
					
			<!-- Middel part -->
						<div style="margin: 0% 5% <?=$five;?> 15%; width: 75%; ">		 
		<p style="/* font:italic bold 12px/30px Georgia, serif; */ font-size: 100%; word-wrap: break-word;" >

		</p>
	</div>
					<div style="text-align: center;">		
						<img src="<?=$this->app->app_url().'gallery/ac9ac61b.png';?>" style="height: auto; <?=$img_style;?>" >
					</div>		

<?					


				
				
				
				
				
				
							
				
				
			

	
	
	
		
	
?>		
		
			</div>	
			
	
<?/*=$this->lib->addons->sys->footer($type_id, $this->lib->url->params('id'));*/?>					
</span>			