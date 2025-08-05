<?
	$db = $this->lib->mysql;

if ($this->message) {
	echo '0';
	return false;
} else {

?>
<form>
			
	<div class="error alert alert-warning" style="display:none;"></div>
<?
	while($row = $db->assoc($this->result)) {

		$arr[] = array('0'=>$row['word_hy'], '1'=>$row['word_az']);	
		
	}
	
	shuffle($arr);
	//print_r($arr);return
	$i = 1;
	foreach ($arr AS $val) {
?>	
		<input type="hidden" name="az_<?=$i;?>" value="<?=$val['1'];?>" />
		<?=$val['0'];?>
		<input type="taxt" name="arm_<?=$i;?>"  />
		
<?='<br/>'; 
		$i++;
	}
?>
		
		
	
		
<div>			
	<div id="loader" disabled="disabled" style="display:none"><?=$this->language('Adding...');?></div><div class="btn btn-primary" class="buttom" id="add"><?=$this->language('add');?></div>
</div>
	
</form>

<?	
}
?>	
	




