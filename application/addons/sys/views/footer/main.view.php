<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();

?>


	<div class="footer-list" data-role="footer" style="background-color: #ec8238!important; opacity: 0.8; filter: alpha(opacity=80); text-align: center;" >
	
		<h2 style="    padding: 3%; font-size: 120%;">
			<span class="link-style" style="text-decoration: none; color: white; opacity: 1; filter: alpha(opacity=100); italic bold 12px/30px Georgia, serif; font-size: 160%; font-weight: 900;" >
				<?=$this->app->language('other_tours_activities');?>
			</span>	
		</h1>


	<div style="
    padding: 10px;
    background-color: white;
">


</div>



<?	
	while($row = $db->assoc($this->result)){
		
		if ($row['q_'.$lang] !== '') {
			$href = $this->lib->url->url($row['alias_'.$lang]);
			$name = $row['q_'.$lang];
		} else {
			$href = $this->lib->url->url($row['href']);		
			$name = $row['text'];
			
		}
		
		
?>
			

	<!-- Footer -->		
	
		<h2>
			<a target="_blank" class="link-style" style="text-decoration: none; color: white; opacity: 1; filter: alpha(opacity=100); italic bold 12px/30px Georgia, serif; font-size: 160%; font-weight: 900;" href="<?=$href;?>" >
				<?=$name;?>
			</a>	
		</h2>
	
<?

	}
?>	
	
	
	
	
	
  </div>
	
	  

<?

		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
?>

			
<?			
		}
?>
	  
<div id="footer" style="text-align:center; background-color: #e9e9e9; color: Black; font: italic 12px/30px Georgia, serif;	font-size: 120%;">
		
		
		<a style="text-decoration: none;/* margin-bottom: -10%; */" href="tel:+995-595-91-69-69" target="_blank" class="ui-link">Tel: +995 595 91-69-69 </a>
		&copy; 2017 <span itemprop="name"> <?=$this->app->language('tft_title').'. '.$this->app->language('all_rights');?></span>. 
</div>
		
	
	
