<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>


<div class="boss" style="width: 100%;">
<?	
	while($row = $db->assoc($this->result)) {
		
		$text = str_replace("b_l", "", $row['q_'.$lang]);
?>		

	<a target="_blank" href="<?=$this->lib->url->url().$row['alias_'.$lang];?>" title="<?=$text;?>">	
		<div class="friend" style=" border: none;  ">
			<div class="td_oval" style="width: 100%;" >

						
							<img style="margin: auto;
										left: -100%;
										right: -100%;
										top: -100%;
										bottom: -100%;
										width: 350px;
										height: 240px;
										object-fit: cover;
							" alt="<?=$row['q_'.$lang];?>" class="friend-img" src="<?=$row['file_url'];?>">	
												
								
														
									<div style="
    margin-top: -240px;
    padding: 1px 5px 1px 6px;
    color: white;
    font: 24px/45px Helvetica, Sans-Serif;
    letter-spacing: -1px;
    background: #e28a4a;
    opacity: 0.8;
    filter: alpha(opacity=80);
    text-shadow: none;
    position: absolute;
	width: 100%;
									"> 
													
										<? 
												
										 // $strlen = strlen($text);
										// if ($strlen > 35) {
											// $text = substr($text, 0, 35);
											// $text = $text.'...';
										// }
										echo $text;
										
										?>			
									
									</div>	
								
										
								
			</div>
		</div>
					
					</a>

	
<?		
	}
?>	
	

</div>
