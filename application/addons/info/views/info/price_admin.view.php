<?
$db = $this->lib->mysql;
$lang = $this->app->language();

$num_rows = $db->num_rows($this->result);
$i = 1;



	
	$html = '';

	while($row = $db->assoc($this->result)) {
		
		
		
		
		if($row['text'] == '') {
			$text = $row['text_en'];
		} else {
			$text = $row['text'];
		}
		
		$html = $html.' <div style="display: inline-block; float: left; width: 40%!important;" >
							'.$this->app->language('price').' = '.$row['price'].' '.$text.'
						</div>
						<br />';
	
		$i++;
	}
	
	
	echo $html;
	
?>