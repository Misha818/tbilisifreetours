
<?
	if ($this->no_alias) {
?>
<div class="join_box">

<?=$this->no_alias;?>

</div>
<?		
	} else {
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	
		$row = $db->assoc($this->result);
?>
<div style=" 
			  width: 100%;
			  height: 500px;
			  overflow: hidden;
			  position: absolute;
">
<img src="<?=$this->app->app_url();?>/images/fb-contest-08-03-17/<?=$row['image'];?>"
	style="	position: relative;
		    top: -10px;
			width: 100%;
  "

 />	
 
</div>	
	
<? $this->lib->addons->sys->read_more_headers('contest');	
	
	   $link = $this->app->alias();
?>	
<div id="" 
 style="
	
    text-decoration: none;
    z-index: 1;
    transition: 0.3s;
    overflow: hidden;
    margin-top: 11%;
    float: left;
    position: fixed;
    left: 24px;
    top: 130px;
	
   
 "> 
<iframe src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Ftbilisifreetours.com%2F<?=$this->app->language()?>%2F<?=$link;?>%2F&layout=button&size=large&mobile_iframe=true&width=72&height=28&appId&locale=<?=$this->app->language('fb_lang');?>" width="120" height="28" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
</div>
		
	


<br />

	
	
	

<div class="join_box" style="position: relative; background-color: white; margin-top: 29%;" >
	
		
	<span id="main_body" >
		
		
	<div style="text-align: center;">
	

	<div id="status"></div>

	

	<button onclick="login()" id="kkkk" style="background-color: #23527c;;
				
				 border-radius: 6px;
				 color: white;
				 padding: 0.5% 1%;
				 border-color: rgba(0,0,0,0.2);
				 border: 1px solid transparent;
				 font-size:24px
				  " 
  
  
  
  data-role="none" >
	<i class="fa fa-facebook-official" style="font-size:24px;"></i>
	<span style="font-size:24px;
				    padding-left: 10px;
					font-weight: normal;
	">Login with Facebook</span>
  
  </button>
	<!--	
<div class="fb-login-button" data-max-rows="10" data-size="xlarge" data-show-faces="true" data-auto-logout-link="true"></div>
-->
</div>		

	
	
	</span>
	
	
	

	
	

</div>			

	
<?
	}
?>