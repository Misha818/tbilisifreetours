<?
$db = $this->lib->mysql;
$lang = $this->app->language();

$num_rows = $db->num_rows($this->result);
$i = 1;



	
	$html = '<input type="hidden" name="p_count" value="'.$num_rows.'" id="p_count"/>';
	$html = $html.'<span class="price_option">';	

	while($row = $db->assoc($this->result)) {
		
		
		if($i > 1) {
			$num = $i-1;
			$remove = '<div class="remove_price remove_price_'.$num.'" style="display: block; float: right; font-size: 250%; color: red; cursor: pointer;" value="'.$num.'">-</div>';
		} else {
			$remove = '';
		}
		
		
		if($row['text'] == '') {
			$text = $row['text_en'];
		} else {
			$text = $row['text'];
		}

		$html = $html.$remove;		
		
		$html = $html.' <div style="display: inline-block; float: left; width: 40%!important;" class="price_parent_'.$i.'">
							<input value="'.$row['price'].'" type="number" name="price_'.$i.'" placeholder="'.$this->app->language('price').'" style="margin: unset; width: 88%!important;"/>
							<input type="hidden" value="'.$row['price_id'].'" name="price_id_'.$i.'"/>
						</div>
						<div style="display: block; float: left;" class="text_parent_'.$i.'">
							<input value="'.$text.'" type="text" name="p_text_'.$i.'" placeholder="'.$this->app->language('text').'" style="margin: unset;"/>
						</div>';
	
		$i++;
	}
	
	$html = $html.'<div class="add_new_price" style="display: block; float: right; font-size: 250%; color: #4caf50; cursor: pointer;">+</div>';
	$html = $html.'</span>';
	$html = $html.'<div style="padding: 45% 0% 0% 0%;"></div>';
	
	echo $html;
	
?>