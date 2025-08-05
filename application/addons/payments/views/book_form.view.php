<?

$db = $this->lib->mysql;

$row = $db->assoc($this->result);


if($row['participant_number'] == 'NULL' or (int)$row['participant_number'] < 10) {
	
	if($row['participant_number'] == 'NULL') {
		$num = 11;
	} else {
		$num = 11 - (int)$row['participant_number'];
	}
		
	$places_left = $num - 1;
// echo '1'; exit;
?>

<div class="frame" style="width: 80%; margin-left: 10%; border: 1px solid #ccc; padding: 15px;">
	<p style="text-align: center; font: italic 12px/30px Georgia, serif;	font-size: 100%; " ><?=$this->app->language('places_left').' - '.$places_left;?></p>

	<!-- Number of people -->

				
				<select data-role="none" name="number" id="number" class="selectpicker"  style="font-style:italic; width: 100%!important;" title="<?=$this->app->language('contact_if_n_e');?>"  >
					
					<option  value="" style="font-style:italic;" ><?=$this->app->language('number_of_people');?></option>
	<?
						$np = 1;
						do{
	?>
					<option  value="<?=$np;?>" style="font-style:italic;" ><?=$np;?></option>

	<?						
						$np++;	
						}while($np<$num)	
	?>	
					
				  
				</select>  
				
				
					
					

				<!-- Name -->
				<input data-role="none" name="name" type="text" id="name" placeholder="<?=$this->app->language('name');?>" style="width: 100%!important;" />


				<!-- Email -->
				<input data-role="none" name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" style="width: 100%!important;" />

					
			
		<!-- Submit -->


	<div   id="submit" style="width: 100%; background-color:<?=$this->lib->addons->sys->main_color();?> !important; opacity: 0.8; filter: alpha(opacity=80);" ><?=$this->app->language('submit');?></div>
	<div style="display:none"   id="myloader" class="myloader" ></div>
	<?
	} else {
		
?>		
			<p style="text-align: center; font: italic 12px/30px Georgia, serif;	font-size: 130%; " ><?=$this->app->language('no_places_left').' ';?><a href="" style="color:red" class="contacts ui-link"><?=$this->app->language('contact_us').'</a> '.$this->app->language('for_private_tour');?></a></p>
<?		
		// echo "No space left!!! AAAAAAAAAAAAAAAAAAAAAAAAAA";
	}

?>
</div>	