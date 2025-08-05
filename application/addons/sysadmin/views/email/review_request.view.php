<?
$date = $this->date;
$row = $this->row;

				if ($row['type_id'] == '1' ) {
					$this->app->set_language('en');
				} 

				if ($row['type_id'] == '5' ) {
					$this->app->set_language('ru');
				} 
				
$lang = $this->app->language();


$file_name = $row['file_name'];

// var_dump($file_name); exit;

if($file_name !== NULL) {
	$guide = $row['firstname_'.$lang];
} else {
	$guide = $this->app->language('tft_team');
}
	
	



$description = $row['description'];


// Use for tests

// $guide = 'hopar';
// $file_name = 'c2dc1460.jpg';
// $description = 'description';
// $file_name = '';

// $row['country_code'] = 'RU';
// $row['id'] = 'Fstan';

				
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
<title>Tbilisi Free Tours</title>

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
                      <img title="<?=$this->app->language('Tbilisi_Free_Tours');?>" src="<?=$this->app->theme_url();?>images/small/logo.png"  align="left" style="margin-right:10px; width:17%">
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
					
					<?=$this->app->language('dear').' <b>'.$name.'!</b>';?>
					<br />
					<br />
					<?=$this->app->language('thanks_for_attending');?>
					<br />
					<br />
					<?=$this->app->language('we_hope_you_enjoyed_time_with_us');?> 
												   <br /> 
												   <br>
													<?=$this->app->language('important_opinion');?>
												   <br />
												   <br />

							<a style="text-decoration: none;" target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-Tbilisi_Free_Tours-Tbilisi.html">
								<img  src="<?=$this->app->theme_url();?>images/small/tripadvisor.png"/>
							</a>
							
																	

					<!-- End of Body main part -->	

					
					
					 <p><?=$this->app->language('sincerely_yours');?></p>
					 <p><?=$guide;?></p>
					<br />
							
					



<?
				// Attech photo or video from tour

			
				
				
				if($file_name !== NULL) {
					
					$arr = explode('.', $file_name);
					$img_id = $arr['0'];
?>

			<h2 style="color: #4caf50;"><?=$this->app->language('photo_day');?></h2>
			<h3><?=$this->app->language('click_to_download');?></h3>
			<a target="_blank" href="<?=$this->lib->url->url().$this->app->language('gallery').'/img/'.$img_id.'/fr/'.$name;?>">
				<img style="width: 100%; display: inline;" title="<?=$description;?>" class="" src="<?=$this->app->app_url();?>/gallery/<?=$file_name;?>" >
			</a>
			<br />
			<br />
			<br />
			<br />
<?					
				}




?>					
					 
					 
					 
					 
					 
					 
					
							
							
							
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
					
                     +995 595 91-69-69 </div>
					
                    </td>
					<tr>
					<td>
					 <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
					 <td width="13%"><b>
					 <a  target="_blank" href="https://www.facebook.com/tbilisifreetours">
						<img src="<?=$this->app->theme_url();?>images/small/facebook.png" alt="" width="30" height="29"></a> <img src="<?=$this->app->theme_url();?>images/small/viber1.png" alt="" width="30" height="29"> <img src="<?=$this->app->theme_url();?>images/small/watsapp3.png" alt="" width="30" height="29"></b></td>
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