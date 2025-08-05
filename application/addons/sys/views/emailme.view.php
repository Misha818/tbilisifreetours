  <table border="0" cellpadding="0" cellspacing="0" class="body">
      <tr>
        <td>&nbsp;</td>
        <td class="container">
          <div class="content">

            <!-- START CENTERED WHITE CONTAINER -->
            
            <table class="main">

              <!-- START MAIN CONTENT AREA -->
              <tr>
                <td class="wrapper">
                  <table border="0" cellpadding="0" cellspacing="0">
                    <tr>
                      <td>
                        <p style="text-align: center">Hi <?=$this->name;?></p>
                        <p style="text-align: center" ><?=$this->app->language('new_message');?></p>
                        <p style="text-align: center"> 

							<?=$this->from;?>
							<br />
							<?=$this->country;?>
							<br />
							<?=$this->subject;?>
							
						</p>
                        <p style="text-align: center" ><?=$this->message;?></p>
                        <br />
						
						
                        <table border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
                          <tbody>
                            <tr>
                              <td align="left">
                                <table border="0" cellpadding="0" cellspacing="0">
                                  <tbody>
                                    <tr>
                                      <td style="text-align: center"> <a href="<?=$this->lib->url->url('tours', 'offers', true, false);?>" target="_blank">Special offer for <?=$this->name;?>'</a> </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>

              <!-- END MAIN CONTENT AREA -->
              </table>

            <!-- START FOOTER -->
            <div class="footer">
              <table border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td class="content-block">
                    <span style="text-align: center" class="apple-link"><?=$this->app->language('tbilisi_free_tours');?></span>
                 
                  </td>
                </tr>
                <tr>
                  <td style="text-align: center" class="content-block powered-by">
                  </td>
                </tr>
              </table>
            </div>

            <!-- END FOOTER -->
            
<!-- END CENTERED WHITE CONTAINER --></div>
        </td>
        <td>&nbsp;</td>
      </tr>
    </table>