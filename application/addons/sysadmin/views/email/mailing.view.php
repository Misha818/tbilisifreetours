<?

$date = $this->date;
$row = $this->row;


// $row['country_code'] = 'en';
// $row['id'] = 'Fstan';




			if($this->lib->url->action() !== 'mailing') {
				

				if ($row['country_code'] == 'RU' OR $row['country_code'] == 'BY' OR $row['country_code'] == 'UA' ) {
					$this->app->set_language('ru');
				} 
				
				// else if ($row['country_code'] == 'TR') {
					// $this->app->set_language('tr');
				// }

				else {
					$this->app->set_language('en');
				}
				
			}



				
				
				if ($this->lib->filter->post($row['id'])) {
					$name = $this->lib->filter->post($row['id']);			
				} else {
					$name = $row['name']; 			
				}
					
				$subject = $this->app->language('reminder_subject');;		
				
				

?>


<style>

.overlay span {
    

    font-size: 36px;
    color: #818181;
    display: block;
    transition: 0.3s;
 }
 
#vanue {
	border: 1px solid #4caf50;
	box-sizing: border-box;
    display: inline-block;
	// border: medium none;
    border-radius: 4px;
	font-size: 150%;
    background-color: white;
	color: #4caf50;
	margin: 8px 0;
    padding: 14px 20px;
    width: 100%;
    text-align: center;
	
}
// #vanue:hover {
    // background-color: #e9e9e9;
    // cursor: pointer;
// }

</style>


<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?=$this->app->language('tft_title');?></title>

</head>
<body>

<div style="width:100%;" align="center">

<table width="600" border="0" cellspacing="0" cellpadding="0">
  <tbody><tr>
    <td align="left" valign="top" style="background-color:#ff6c00;" bgcolor="#ff6c00;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tbody><tr>

        <td width="13" align="left" valign="top">&nbsp;</td>
        <td width="465" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tbody><tr>
            <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="10">
              <tbody><tr>
                
              </tr>
            </tbody></table></td>
          </tr>
          <tr>
            <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tbody><tr>
                
              </tr>
              <tr>
                    <tr width="100">&nbsp;</tr>
                <td align="left" valign="top" bgcolor="white"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tbody>
				  
				  
				  <tr>
                    <td width="50">&nbsp;</td>
                    <td width="540" align="left" valign="top" style="color:black; font-size:12px; font-family:Arial, Helvetica, sans-serif; border-bottom: 1px solid red;">
                    
                  
                      <br>
						<a target="_blank" href="<?=$this->lib->url->url();?>" >
							<img title="<?=$this->app->language('Tbilisi_Free_Tours');?>" src="<?=$this->app->theme_url();?>images/small/logo.png"  align="left" style="margin-right:10px; width:17%">
						</a>
						<div title="<?=$this->app->language('best_tours_with_us');?>" style="font-size:24px; color: #4caf50; text-align: center;">
							<b>
							<br /> 
							<?=$this->app->language('Tbilisi_Free_Tours');?>
						</div>
					
                    <td width="50">&nbsp;</td>
                  </tr>
				  
				  


<tr>
 <td width="50">&nbsp;</td>
                    <td width="540" align="left" valign="top" style="color:black; font-size:12px; font-family:Arial, Helvetica, sans-serif;">
                
				
				<div style="display: block;
							margin: auto;
							width: 69%;
							word-wrap: break-word;
							margin-top: 5%;">
					
					
					
					
					<!-- Body main part -->	
					
					
							<?=$this->message;?>										

					<!-- End of Body main part -->	
					<br />
					<br />
					
					<?
					if($this->footer) {
						echo $this->footer.'<br />';
					} else {
					?>	
					 <p><?=$this->app->language('sincerely_yours');?></p>
					 <p><?=$this->app->language('tft_team');?></p>
						
						
					<?	
					}
						
					?> 
					 
					<br />
					
					
					
					
					
				</div>
					
					
					
					</td>
					<td width="50">&nbsp;</td>
                  </tr>






			   </tbody>
				
				</table></td>
              </tr>
              <tr>
              </tr>
            </tbody></table>
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody><tr>

                  <td align="left" valign="top">&nbsp;</td>
                </tr>
                <tr>
                  <td align="left" valign="top"><div style="margin-bottom: 6px; font-size:11px; color:#000000; font-family:Arial, Helvetica, sans-serif;"> <b><?=$this->app->language('address');?> </b><br>
                    <?=$this->app->language('address_1');?> <br>
                    <?=$this->app->language('address_2');?> <br>
					
                     (995) 595 91-69-69 </div>
					
                    </td>
					<tr>
					<td>
					 <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
						<td width="13%"><b>
							<a title="Facebook" target="_blank" href="https://www.facebook.com/tbilisifreetours" style="text-decoration: none;" >
								<img src="<?=$this->app->theme_url();?>images/small/facebook.png" alt="" width="30" height="29">
							</a> 
							
							<a title="Telegramm" target="_blank" href="tel:+995-595-91-69-69" style="text-decoration: none;">
								<img src="<?=$this->app->theme_url();?>images/small/telegramm1.png" alt="" width="30" height="29">
							</a>
							
							<a title="Viber" target="_blank" href="tel:+995-595-91-69-69" style="text-decoration: none;">
								<img src="<?=$this->app->theme_url();?>images/small/viber1.png" alt="" width="30" height="29">
							</a> 
							
							<a title="Whatsapp" target="_blank" href="https://api.whatsapp.com/send?phone=995595916969" style="text-decoration: none;">
								<img src="<?=$this->app->theme_url();?>images/small/watsapp3.png" alt="" width="30" height="29">
							</a> 
								</b>
						</td>
               </tr>
                    </table></td>

			   </tr>
			   </tr>
                <tr>
				<tr>
                  <td align="left" valign="top"><div style="font-size:11px; color:#000000; font-family:Arial, Helvetica, sans-serif;"> 
				  <br />
                   <b> <? $this->lib->addons->sys->copyright();?> </b><br>
                    </td>
                </tr>
                <tr>
                  <td align="left" valign="top" >&nbsp;</td>
                </tr>
              </tbody></table>
              </td>
          </tr>
        </tbody></table></td>

        <td width="13" align="left" valign="top">&nbsp;</td>
      </tr>
    </tbody></table></td>
  </tr>
</tbody></table>

</div>


</body></html>