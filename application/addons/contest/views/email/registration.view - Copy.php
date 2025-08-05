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

<?

$date = 'Here should be date';
$name = 'Here should be name';
?>
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Untitled Document</title>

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
                    <tr width="50">&nbsp;</tr>
				  <tr>
                    <td width="50">&nbsp;</td>
                    <td width="540" align="left" valign="top" style="color:black; font-size:12px; font-family:Arial, Helvetica, sans-serif;">
                    
                  
                      <br>
                      <img src="<?=$this->app->theme_url();?>images/small/logo.png" width="40%" align="left" style="margin-right:10px;"> <div style="font-size:24px; color: #4caf50"><b><br /> <?=$this->app->language('tbilisi_free_tours');?>
</b></div><?=$this->app->language('tbilisi').' '.$this->app->language('georgia').'<br />'.$date.'<br /><br />'.$this->app->language('dear').' '.$name.'!  <br /><br /><br />'.$this->app->language('reminderTour1').'<br /><br />'.$this->app->language('reminderTour2').' '.$this->app->language('see_the_details').'<br /><br />';?>
<a  target="_blank" href="<?=$this->lib->url->base_url().$this->app->language().'/'.$this->app->language('venue_url');?>">
	<?=$this->lib->url->base_url().$this->app->language().'/'.$this->app->language('venue_url');?>
</a>
<br />
<br />

						<?=$this->app->language('reminderTour3')


						.$this->app->language('reminderTour4');?>
					   <br /> 
					   <br /> 
					   <br />
					   <?=$this->app->language('looking_forward');?>
					   <br>
					   <br>
					   <?=$this->app->language('best_regards');?>
					   <br>  
					   <br>
					   <?=$this->app->language('Tbilisi_Free_Tours').' '.$this->app->language('team');?>!<br>  
					   <br>

											  
                    
                     <br />
                     <br />
                    
                    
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
                   <b> &copy; 2016 <?=$this->app->language('Tbilisi_Free_Tours').'. '.$this->app->language('all_rights');?> </b><br>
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