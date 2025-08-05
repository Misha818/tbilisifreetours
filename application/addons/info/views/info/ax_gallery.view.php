<?	

$db = $this->lib->mysql;

$this->lib->Mobile_Detect;
$detect = new Mobile_Detect;

$img = '';
if ($detect->isMobile() OR $detect->isTablet()) {


	
while($row = $db->assoc($this->result)) {


	if ($row['type_id'] == '1') {
		
	
		$img = $img.'
		
			
							<div tyle="text-align: center;"  >
							
								<a target="_blank" href="'.$this->app->app_url().'gallery/'.$row['name'].'" download>			
										<div class="download" style="display:block; bottom: inherit;" >
														
											'.$this->app->language('download').'...			
										
										</div>
									</a>
								<img title="'.$row['description'].'" style="width: 100%; margin-bottom: 2%;" alt="'.$row['description'].'" class="" src="'.$this->app->app_url().'gallery/'.$row['name'].'">	
							</div>			
			
		
		';
		
	
	}
	
}	
	
	
} else {
$device = '9';	
	
while($row = $db->assoc($this->result)) {


	if ($row['type_id'] == '1') {
		
	$arr_id = explode('.', $row['name']);
		$img_id = $arr_id['0'];	
		$link =  $this->app->language('gallery').'/img/'.$img_id;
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

echo $img;
?>