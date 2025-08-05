<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	
	$sql = "SELECT `id`, `text_".$this->app->language()."` FROM `info_q` WHERE `id` = '".$this->id_q."' ";
	$result = $db->query($sql);
	$row = $db->assoc($result);
?>
	
	
	
	<div id="tar">		

		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 150%;   color: #4caf50;" >
		<?=$this->app->language('answer');?>
		</p>
		
		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 100%;   " >
		<?=$row['text_'.$this->app->language()];?>
		</p>
		
		
		
		
		
		
		
		
		
		<form id="data" method="post" enctype="multipart/form-data">

			<textarea name="text" id="text" style="width: 98%; height: 110px" ></textarea>
			<input type="hidden" name="id_q" id="id_q" value="<?=$row['id']?>">

			Select image to upload:
			<input type="file" name="my-file" id="my-file">
			<!--
			<input type="submit" value="Upload Image" name="submit">
			-->


<button>Submit</button>
		   
		</form>

		
		
		
		</div>
		
	</div>
	
