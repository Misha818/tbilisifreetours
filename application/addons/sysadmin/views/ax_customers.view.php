<br />
<br />
<br />


<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	

<div id="tft" style="display: none; text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 200% padding: 8px; margin-top: 20px;" >
	<h1 style="font-size:250%">Tbilisi Free Tours</h1>
	<div style="text-decoration: underline">
<?
	if($this->date) {
		$date = explode('-', $this->date);
		echo $date = $date['2'].'-'.$date['1'].'-'.$date['0'];
	}
	
?>
	
	</div>
</div>
						

<div id="print">Print</div>

	
	<table id="myTable" class="display cell-border" width="100%" >
			<thead  style="">
				<tr >
					<td class="dt-head-left" >Name/Имя</td>	
					<td class="dt-head-left" >Email/Эл. почта</td>	
					<td class="dt-head-left" >Country/Страна</td>	
					<td class="dt-head-left" >How did you find us?/Как нас нашли?</td>	
					<td class="dt-head-left" >Action</td>	
				</tr>
			</thead>
			<tbody >
<?		
		$i = 0;
		$fill = 15;
		$num = $db->num_rows($this->result);
		if($num < $fill) {
			$final_count = $fill-$num;
		} else {
			
			$spare = explode('.', $num/$fill); 
			$final_count = $fill-($num - $spare[0]*$fill);

		}
		$tour_type = '';

		while($row = $db->assoc($this->result)) {
			$tour_type = $this->app->language($row['event_name']);
			
			if($i == 0) {
				echo $tour_type;
			}

?>			
				<tr style="height: 50px" >
					
					<td class="dt-body-left" style="border: 1px solid black; width: 300px;" ><?=$row['name'];?></td>	
					<td class="dt-body-left" style="border: 1px solid black; width: 300px;" ><?=$row['email'];?></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ><?=$row['country'];?></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ><?=$row['find'];?></td>	
					<td class="dt-body-left" style="border: 1px solid black;" >
<?
	$status_style = '';
	// $arr_lang = $this->app->allowed_languages();
	if($row['customer_status'] == '0' OR $row['customer_status'] == '1') {
		$style = 'color:red;';
	} else {
		$style = 'color:black;';
	}

?>

			<div style="<?=$style;?>" class="review" id="review_<?=$i;?>" value="<?=$i;?>">Review</div>
			<input type="hidden" id="id_<?=$i;?>" value="<?=$row['id'];?>" />
			<input type="hidden" id="event_id_<?=$i;?>" value="<?=$row['event_id'];?>" />
			
			<a target="blank" style="text-decoration: none; <?=$status_style;?>" href="<?=$this->lib->url->url('sysadmin', 'mailing', array('id'=>$row['email']), true);?>" ><?=$this->app->language('email');?></a>			
					</td>
				
				</tr>
<?
		$i++;
		}
		
		
			
		$x = 1;
		while($x <= $final_count) {
			?>			
				<tr style="height: 50px" >
					
					<td class="dt-body-left" style="border: 1px solid black;" ></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ></td>	
					<td class="dt-body-left" style="border: 1px solid black;" ></td>
				
				</tr>
<?
			$x++;
		} 
		
?>		
			</tbody>
		</table>

	