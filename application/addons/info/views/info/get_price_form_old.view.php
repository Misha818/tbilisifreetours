<?
$db = $this->lib->mysql;
$lang = $this->app->language();
?>
<select id="transport" name="transport" >
					<option value=""><?=$this->app->language('transport');?></option>
<?
		while($row = $db->assoc($this->result)) {
?>
			<option value="<?=$row['id'];?>"><?=$row['driver'].' '.$row['name'].' '.$row['description'].' '.$row['people_num'].' sits';?></option>;
<?
		}
?>		
		</select>	

	
			<input type="text" placeholder="<?=$this->app->language('total_price').' - Numbers only';?>" name="t_price" id="t_price"/>
			<input type="text" placeholder="<?=$this->app->language('p_price').' - Numbers only';?>" name="p_price" id="p_price"/>
	
	