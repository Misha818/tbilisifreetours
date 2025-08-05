

<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	 
?>
	
	
<? $this->lib->addons->sys->read_more_headers('events');	
	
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
<br />
<br />
<br />
<br />

	
	
	<input type="hidden" name="mark" value="<?=$this->func;?>" />

<div class="read_more">
<?

		if ($this->lib->url->params('id') == 'narikala_fortress') {
			 $this->lib->addons->tours->narikala_fortress(); 
		}
		
		if ($this->lib->url->params('id') == 'juma_mosque') {
			 $this->lib->addons->tours->juma_mosque(); 
		}
		
		if ($this->lib->url->params('id') == 'sulfur_baths') {
			 $this->lib->addons->tours->sulfur_baths(); 
		}

?>

<div style="width: 93%">
	<a    style="margin: 5% 5% 5% 5%; text-decoration:none !important; text-shadow: none; font-size: 130%"  target="_blanck" href="<?=$this->lib->url->url($this->app->language('book1'));?>" >
		<span class="BookNow book">
		<?=$this->app->language("book_a_free_tour");?>
		</span>

	</a>
</div>

</div>			


<?=$this->lib->addons->sys->footer();?>	


<script type="text/javascript">




/* Open the sidenav */
function openNav() {
    document.getElementById("mySidenav").style.width = "100%";
}

/* Close/hide the sidenav */
function closeAllNav() {
    document.getElementById("mySidenav").style.width = "0";
}

</script>
