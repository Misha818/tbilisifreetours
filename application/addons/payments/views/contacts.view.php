
<?
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		
		if ($detect->isMobile() OR $detect->isTablet()) {
?>
			

			
			<table style="	
						width: inherit;
						margin: auto;			
						">
				<tr style="text-align: center">
				<span style="margin: auto; text-align: center; display: block;">
					<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTbilisiFreeTours%2F&tabs=messages&width=250&height=350&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId=1299519143404472" width="250" height="350" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
	
				</span>
				</tr>
			
				<tr>
					<td style="text-align: center; padding-top: 5%;">
					<a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	
						<img title="Viber" 	 style="width: 30%" src="<?=$this->app->theme_url()?>images/small/viber.svg"  >
					</a>	
					<a style="text-decoration: none;" href="https://api.whatsapp.com/send?phone=995595916969" target="_blank">
						<img title="Watsapp" style="width: 30%" src="<?=$this->app->theme_url()?>images/small/watsapp.svg"  >
					</a>	
					<a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	
						<img title="Telegramm" 	 style="width: 30%" src="<?=$this->app->theme_url()?>images/small/telegramm.png"  />
					</a>
					</td>
				</tr>
				
				<tr style="width: 50%">
					<td style="text-align: center; width: 50%";>
						<h3 itemprop="telephone" style=" italic bold 12px/30px Georgia, serif; color: black;"><a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	(+995) 595 91-69-69 </a></h3>
					
					</td>
				</tr>	
			</table>
						
						
				

			<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 250%;   color: black;" ><?=$this->app->language('message_us');?></p>
		
		<span id="" class="forma message"  method="post"  >





			<div >
				<input data-role="none" name="Mname" type="text" id="Mname" placeholder="<?=$this->app->language('your_name');?>" />
			</div>
			<div >
				<input data-role="none" name="Memail" id="Memail" type="text" placeholder="<?=$this->app->language('your_email');?>" />
			</div>
			<div >
				<input data-role="none" name="Msubject"  type="text"  placeholder="<?=$this->app->language('subject');?>" />
			</div>
			
				<textarea data-role="none" style="width: 98%;
    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;" id="Mtext" name="Mtext"   placeholder="<?=$this->app->language('your_message');?>" ></textarea>

				


<div   id="mass"  data-textonly="true" data-textvisible="true" data-msgtext="Loading..." style="
	box-sizing: border-box;
    display: inline-block;
	font-family: inherit;
    font-size: inherit;
    line-height: inherit;
	background-color: #ec8238;
    border: medium none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    margin: 8px 0;
    padding: 14px 20px;
	text-align: center;
	opacity: 0.8; filter: alpha(opacity=80);
	width: 98%;
"><?=$this->app->language('send');?></div>

<div style="display:none"   id="mymassloader" class="myloader" ></div>

				
				


		</span>
			

	
<?			
			
		} else {
			
			
		

?>

		

			
						
						<table style="
	
	
	">
						<tr>
							<td style="width: 57%;">
	<div class="">		

		<a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	
			<img title="Viber" 	 style="width: 10%" src="<?=$this->app->theme_url()?>images/small/viber.svg"  >
		</a>	
		<a style="text-decoration: none;" href="https://api.whatsapp.com/send?phone=995595916969" target="_blank">	
			<img title="Watsapp" style="width: 10%" src="<?=$this->app->theme_url()?>images/small/watsapp.svg"  >
		</a>	
		<a style="text-decoration: none;" href="tel:+995-595-91-69-69" target="_blank">	
			<img title="Telegramm" 	 style="width: 10%" src="<?=$this->app->theme_url()?>images/small/telegramm.png"  />
		</a>	
			<h2 itemprop="telephone" style=" float: right !important; color: black !important; opacity: 0.8; filter: alpha(opacity=80); padding-right: 6%; margin-top: 1%;"><a href="tel:+995-595-91-69-69">(+995) 595 91-69-69</a> </h2>
			<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 150%; color:black !important; opacity: 0.8; filter: alpha(opacity=80);" ><?=$this->app->language('message_us');?></p>
		
		
		
		
		
		
		
		
		<form id="" class="forma message"  method="post"  >


			<input data-role="none" name="Mname" type="text" id="Mname" placeholder="<?=$this->app->language('your_name');?>" />
			<input data-role="none" name="Memail" id="Memail" type="text" placeholder="<?=$this->app->language('your_email');?>" />
			<input data-role="none" name="Msubject"  id="Msubject" type="text"  placeholder="<?=$this->app->language('subject');?>" />
			<textarea data-role="none" id="Mtext" name="Mtext" style="width: 98%; height: 93px;

    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;"  placeholder="<?=$this->app->language('your_message');?>" ></textarea>



		    <div value="Send" type="submit" id="mass" style="background-color:#ec8238 !important; opacity: 0.8; filter: alpha(opacity=80);"><?=$this->app->language('send');?></div>
			<div style="display:none"   id="mymassloader" class="myloader" ></div>

	</form>
		
		
		</div>
		
	

	</td>
	<td style="width:500px">
	
		<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FTbilisiFreeTours%2F&tabs=messages&width=340&height=510&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId=1299519143404472" width="340" height="510" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
	

	
	</td>
	</tr>
</table>

	
	
						

<?
		}
?>

			