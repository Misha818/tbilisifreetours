<?
		$db = $this->lib->mysql;
		$lang = $this->app->language();

?>

<!-- Modal HTML embedded directly into document -->
  <div class="modal" id="ex1" style="display:none;">
    
	
	<form id="myForm" >
		<textarea placeholder="<?=$this->app->language('traveler_review');?>" id="text" name="text" class="textarea" ></textarea>
		
		
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
	
	


<script type="text/javascript">

 $( document ).ready(function() {

	$('.datepicker').pickadate({
  formatSubmit: 'yyyy/mm/dd',
  monthsFull: ['<?=$this->app->language('january');?>', '<?=$this->app->language('february');?>', '<?=$this->app->language('march');?>', '<?=$this->app->language('april');?>', '<?=$this->app->language('may');?>', '<?=$this->app->language('june');?>', '<?=$this->app->language('july');?>', '<?=$this->app->language('august');?>', '<?=$this->app->language('september');?>', '<?=$this->app->language('october');?>', '<?=$this->app->language('november');?>', '<?=$this->app->language('december');?>'],
  weekdaysShort: ['<?=$this->app->language('sun');?>', '<?=$this->app->language('mon');?>', '<?=$this->app->language('tue');?>', '<?=$this->app->language('wed');?>', '<?=$this->app->language('thu');?>', '<?=$this->app->language('fri');?>', '<?=$this->app->language('sat');?>'],
  today: '<?=$this->app->language('today');?>',
  clear: '<?=$this->app->language('clear');?>',
  close: '<?=$this->app->language('close');?>',
   hiddenName: true
	});
	});
 	
	
	</script>
				
			
			
			<!-- Date -->
                <input
                    id="input_01"
                    class="datepicker"
                    name="visitdate"
                    type="text"
                    autofocuss
					placeholder="<?=$this->app->language('date');?>"
                />

				
				



<?

		
			
		$sql = "SELECT
				  `id`,
				  `language`,
				  `status`
				FROM `language`
				WHERE `status` = '1'";
		$result = $db->query($sql);
		


?>

		
		
		<input type="text" id="name" name="name" placeholder="<?=$this->app->language('traveler_name');?>">
		<select name="language" id="language" >
				<option value="" >Chose language</option>
<?
			while($row = $db->assoc($result)) {
?>	
				<option value="<?=$row['id'];?>" ><?=$row['language'];?></option>
		
<?
			}
?>		
		
		</select>
	
	
	
	</form>
	
		
<div class="send show"><?=$this->app->language('submit');?></div>
<div class="loader show" style="display:none"><?=$this->app->language('Loading...');?></div>


  </div>
  
  
  
  <!-- Link to open the modal -->
  <p><a href="#ex1" rel="modal:open"><?=$this->app->language('add_review');?></a></p>


<br />









<?
	if($this->none){
		echo $this->app->language('nothing_found');
	} else {
		
?>



	

	<span id="comment_list">	
	<table id="myTable" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr>
					<td><?=$this->app->language('id');?></td>	
					<td><?=$this->app->language('date');?></td>	
					<td><?=$this->app->language('review');?></td>	
					<td><?=$this->app->language('name');?></td>	
					<td><?=$this->app->language('language');?></td>	
					<td><?=$this->app->language('status');?></td>	
					<td><?=$this->app->language('edit');?></td>	
				</tr>
			</thead>
			<tbody >
<?

		while($row = $db->assoc($this->result)) {
?>			
				<tr  >
					<td><?=$row['id'];?></td>	
					<td><?=$row['date'];?></td>	
					<td><?=$row['text'];?></td>	
					<td><?=$row['name'];?></td>	
					<td><? 
						if($row['language_id'] == '1'){
							echo $this->app->language('english');
						}
						
						if($row['language_id'] == '2'){
							echo $this->app->language('turkish');
						}
						
						if($row['language_id'] == '3'){
							echo $this->app->language('russian');
						}
						
						?>
					</td>	
					
					
					<td><?=$row['status'];?></td>	
					<td>
					<a target="_blank" href="<?=$this->lib->url->url('sysadmin', 'edit_review', array('id'=>$row['id']), true);?>" >Edit</a></td>	
					
				</tr>
<?

		}
?>		
			</tbody>
		</table>
		</span>
<?				
	}
?>