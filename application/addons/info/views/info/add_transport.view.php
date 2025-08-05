	<div id="tar">		

		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 150%;   color: #4caf50;" ><?=$this->app->language('add_transport');?></p>
		
		
		
		
		
		
		
		
		<form id="data" method="post" enctype="multipart/form-data">


			
			<select id="type" name="type" >
				<option value="" ><?=$this->app->language('choose_type');?></option>
<?
			
				$db = $this->lib->mysql;
				$lang = $this->app->language();
				
				$sql = "SELECT* FROM `transport_type` WHERE `status` = '1' ";
				$result = $db->query($sql);
				while($row = $db->assoc($result)) {
?>
				<option value="<?=$row['id'];?>"><?=$row['name'];?></option>
				
<?			
		}

?>				
			</select>
			
			<select id="people" name="people" >
				<option value="" ><?=$this->app->language('choose_number_people');?></option>
<?


				$i = 1;
				while($i < 121) {
?>
			<option value="<?=$i;?>"><?=$i;?></option>
<?			
					$i++;
				
				}

?>				
			</select>
			
			<input name="driver" type="text" id="driver" placeholder="<?=$this->app->language('driver');?>" />
			<input name="car_numbers" type="text" id="car_numbers" placeholder="<?=$this->app->language('car_numbers');?>" />
			<input name="driver_phone" type="text" id="driver_phone" placeholder="<?=$this->app->language('driver_phone');?>" />

			
			<div id="image_select">
				Select image to upload:
			</div>
			<input class="show" type="file" name="my-file" id="my-file">
			
			
			  <div value="Send" id="submit_q" class="submit" ><?=$this->app->language('send');?></div>
			


	</form>
		
		
		</div>
		
	</div>
