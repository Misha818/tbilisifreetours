	<div id="tar">		

		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 150%;   color: #4caf50;" ><?=$this->app->language('add_question');?></p>
		
		
		
		
		
		
		
		
		<form id="" class="forma message"  method="post"  >




			<input name="text" type="text" id="text" placeholder="<?=$this->app->language('add_question');?>" />
			<select id="type" name="type" >
				<option value="" ><?=$this->app->language('choose_type');?></option>
<?
			
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT* FROM `info_type` WHERE `status` = '1' ";
		$result = $db->query($sql);
		while($row = $db->assoc($result)) {
?>
				<option value="<?=$row['id']?>"><? if ($this->app->language() == 'en') {echo $row['type'];} else {echo $this->app->language($row['type']); }?></option>
				
<?			
		}

?>				
			</select>



		    <div value="Send" id="submit_q" class="submit" ><?=$this->app->language('send');?></div>

	</form>
		
		
		</div>
		
	</div>
