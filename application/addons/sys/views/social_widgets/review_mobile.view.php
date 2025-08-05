<script type="text/javascript" >
	window.onscroll = function() {myFunction()};

				function myFunction() {
					if (document.body.scrollTop > 420 || document.documentElement.scrollTop > 420) {
						$('#TpAr').css('position', 'fixed'); 
   						$('#TpAr').css('bottom', '0');
						$('#TpAr').css('left', ' ');
					} else {
						$('#TpAr').css('position', ''); 
   						$('#TpAr').css('top', '');
						$('#TpAr').css('left', ' ');
				
						
					}
				}
</script>			
<div id="TpAr" 
 style="
	
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
	overflow: hidden;
    margin-top: 1%;
	
	
   
 ">
<table >
	<tr style="background-color: white;">
		<td>
			<a style="text-decoration: none;" target="_blank" href="<?=$this->lib->url->base_url();?>Review-to-win-competition-by-Tbilisi-Free-Tours" >
				<img style="width: 90px" src="<?=$this->app->theme_url();?>images/middle/review-to-win-social.png" alt="review to win" class="widEXCIMG" id="CDSWIDEXCLOGO"/>
			</a>
		</td>
	
		<td style="" >
		
		
		<ul id="webTicker">
			<li style="font-size: 130%; list-style-type: none;" >
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			
			</li>	


				<li style="font-size: 130%;" >
					
					<?=$this->app->language('attend_write_win_100');?>			

				</li>	
	
			
			</ul>
		
		

			
		</td>
	</tr>
</table>

</div>	