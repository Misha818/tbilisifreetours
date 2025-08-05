<?
		
		$fb_width = '380';

		$embed = '
					<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Folga.shutova.370%2Fposts%2F1220825048045361%3A0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
					<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fmelanie.friedrichsigoe%2Fposts%2F1358293060873393%3A0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
					<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fanuk.evoyan%2Fposts%2F10156023345789689%3A0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
					<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fpermalink.php%3Fstory_fbid%3D675541402627731%26id%3D100005156315337%26substory_index%3D1&width='.$fb_width.'" width="500" height="287" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
					<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fsjaak.brand%2Fposts%2F1222370857883915%3A8&width='.$fb_width.'" width="500" height="287" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
		';

		
		
			$FB_feedbacks = '';	
		
		
		if(strtolower($this->app->alias()) == 'feedback') {
			$dot = 'com';
			
			$FB_feedbacks = '	
								<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.katharina%2Fposts%2F10159047095890109%3A0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
								<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fnano.web.94%2Fposts%2F1875526766034462%3A1&width=370&show_text=true&appId=1299519143404472&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
								<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fpermalink.php%3Fstory_fbid%3D406075723080892%26id%3D100010354031444%26substory_index%3D0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
		
		';
		
			
		}
		
		if(mb_strtolower($this->app->alias(), 'UTF-8') == mb_strtolower('отзывы', 'UTF-8')) {
			$dot = 'ru';
		}
		
		if(mb_strtolower($this->app->alias(), 'UTF-8') == mb_strtolower('отзыв', 'UTF-8')) {
			$dot = 'ru';
		}
		
		if($dot == 'ru') {
			$FB_feedbacks = '
			
				<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Flusine.khachikyan.33%2Fposts%2F1487135564681697%3A0&width='.$fb_width.'" width="440" height="270" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
			
			';
		}
		
		
		$TA_link = 'https://www.tripadvisor.'.$dot.'/UserReviewEdit-g294195-d11717070-e__2F__Attraction__5F__Review__2D__g294195__2D__d11717070__2D__Reviews__2D__Tbilisi__5F__Free__5F__Tours__2D__Tbilisi__2E__html-Tbilisi_Free_Tours-Tbilisi.html';

		$G_link = 'https://search.google.com/local/writereview?placeid=ChIJ3-Hgyu8MREARKLBvd2uvZAM';
		
		$FB_link = 'https://www.facebook.com/TbilisiFreeTours/reviews/';
		
		$fb_lang = $this->app->language('fb_lang');

		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$TA_feedbacks = '<div id="TA_selfserveprop510" class="TA_selfserveprop">
<ul id="hfLzVlX" class="TA_links JLmAj2">
<li id="QI3jdqylQ" class="x3zTFNC0Mk">
<a target="_blank" href="https://www.tripadvisor.com/"><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png" alt="TripAdvisor"/></a>
</li>
</ul>
</div>
<script src="https://www.jscache.com/wejs?wtype=selfserveprop&amp;uniq=510&amp;locationId=11717070&amp;lang='.$fb_lang.'&amp;rating=true&amp;nreviews=5&amp;writereviewlink=true&amp;popIdx=true&amp;iswide=false&amp;border=false&amp;display_version=2"></script>';
			
		} else {
			
		
		
			$TA_feedbacks = '<div id="TA_selfserveprop272" class="TA_selfserveprop">
<ul id="ruNFoiYR3R" class="TA_links FEOIzdgM">
<li id="Z4fWFI1wu" class="ihP9fr1">
<a target="_blank" href="https://www.tripadvisor.com/"><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png" alt="TripAdvisor"/></a>
</li>
</ul>
</div>
<script src="https://www.jscache.com/wejs?wtype=selfserveprop&amp;uniq=272&amp;locationId=11717070&amp;lang='.$fb_lang.'&amp;rating=true&amp;nreviews=4&amp;writereviewlink=true&amp;popIdx=true&amp;iswide=true&amp;border=false&amp;display_version=2"></script>
';
		
		
		
		
		
		
		
		
		}
		
	$buttoms = '
			<!-- Add font awesome icons -->
<div style="text-align: center; position: absolute; width: 100%;  top: 82%;">
	<a title="TripAdvisor" href="'.$TA_link.'" target="_blank"   class="fa fa-tripadvisor"  style="width:30%; padding: 30px 0px;"></span></a>
	<a title="Facebook" href="'.$FB_link.'" target="_blank" class="fa fa-facebook" style="width:30%; padding: 30px 0px;"></a>
	<a title="Google" href="'.$G_link.'" target="_blank" class="fa fa-google" style="width:30%; padding: 30px 0px;"></a>
</div>
	';	
		
		
		
		
		
		
		
		
		
		
		
?>	
<div style="margin: auto;
    /*width: 50%*/;   
    padding: 10px;">
	
	
<h2 style="text-align: center;"><?=$this->app->language('leave_your_feedback');?></h2>
	
<?			
		if($this->lib->url->params('order') == '1') {

echo $buttoms;


		} else {
?>

<div style="margin-left: 3%; float: left; width: 34%">
<?=$TA_feedbacks;?>	
</div>

<div style=" /*float: left;*/ margin-top: 1%;   overflow:auto; width: 29%; height: 450px;     overflow-x: hidden;">
	<div style="height: 300px;">	
		<?=$FB_feedbacks.$embed;?>	
	</div>
</div>
<br />
<?	
echo $buttoms;
			
			
		}
		
?>
		
	



	
		
</div>

