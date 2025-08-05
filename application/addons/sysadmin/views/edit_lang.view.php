<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	
	$lang_arr = $this->app->allowed_languages();
	
	foreach($lang_arr AS $key => $value) {
		if($key == $this->lang_id) {
			echo '<h4 style="text-align: center; color: #ec8238; ">Translate from English to '.$value.'</h4><br />';
		}
	}
	// echo $this->app->language($lang);
?>	
	<form>
<?	
	while($row = $db->assoc($this->result)) {
		echo '<p  style="font: italic bold 12px/30px Georgia, serif;	font-size: 100%" >'.$row['en'].'</p><br />';
		echo '<input type="hidden" name="edit_id" value="'.$row['id'].'" />';	
		echo '<input type="hidden" name="lang_id" value="'.$this->lang_id.'" />';	
	}
?>	
	
	<textarea data-role="none" style="width: 98%;
		padding: 12px 20px;
		margin: 8px 0;
		display: inline-block;
		border: 1px solid #ccc;
		border-radius: 4px;
		box-sizing: border-box;" 
		
		id="translation" 
		name="translation"
		placeholder="Translation" >
						
	</textarea>
	
	</form>
	
	<div   id="mass"  data-textonly="true" data-textvisible="true" data-msgtext="Loading..." style="
	box-sizing: border-box;
    display: inline-block;
	font-family: inherit;
    font-size: inherit;
    line-height: inherit;
	background-color: #ec8238;
    border: medium none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    margin: 8px 0;
    padding: 14px 20px;
	text-align: center;
	opacity: 0.8; filter: alpha(opacity=80);
	width: 98%;
"><?=$this->app->language('send');?></div>

<div style="display:none"   id="mymassloader" class="myloader" ></div>
	
	