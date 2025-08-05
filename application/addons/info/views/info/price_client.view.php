<?
$db = $this->lib->mysql;
$lang = $this->app->language();

$num_rows = $db->num_rows($this->result);
$i = 1;


// $this->lib->addons->info->buy();
?>

<form id="pay_form" >

	<div class="frame" style="width: 80%; margin-left: 10%;padding: 15px;">				

		<span style="display:none; color:red !important" id="fix-booking">
			<p style="font: italic 12px/30px Georgia, serif;	font-size: 100%"><?=$this->app->language("please_complete");?></p>
		</span>
					
							
		<!-- Product price  -->

				
		<select data-role="none" name="price" id="price" class="selectpicker" style="font-style:italic; width: 100%!important;" >
					
			<option value="" style="font-style:italic;"><?=$this->app->language('choose_price_option');?></option>
<?	
	
	while($row = $db->assoc($this->result)) {
		
		if($i == 1) {

			$product = $row['product_id'];

		}
		
		
		
		if($row['text'] == '') {
			$text = $row['text_en'];
		} else {
			$text = $row['text'];
		}
		
?>
					
			<option value="<?=$row['price_id'];?>" style="font-style:italic;"><?=$row['price'].' &#36; '.$text;?></option>
	
<?	
	
	
		$i++;
	}
?>	
		</select>  
				
	
			
		
			<div style="display:none" class="show_pay_form">		

				<!-- Name -->
				<input data-role="none" name="name" type="text" id="name" placeholder="<?=$this->app->language('firstname').' '.$this->app->language('lastname');?>" style="width: 100%!important;">


				<!-- Email -->
				<input data-role="none" name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" style="width: 100%!important;">
				
				<!-- Phone -->
				<input data-role="none" name="phone" id="phone" type="text" placeholder="<?=$this->app->language('phone');?>" style="width: 100%!important;">

				

			
			<!-- Date -->
			
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
	
	


<script type="text/javascript">

 $( document ).ready(function() {
	
<?


$min = Date('Y,n,j');
?>	
	
	
	$('.datepicker').pickadate(
	
	{
	  formatSubmit: 'yyyy-mm-dd',
	  monthsFull: ['<?=$this->app->language('january');?>', '<?=$this->app->language('february');?>', '<?=$this->app->language('march');?>', '<?=$this->app->language('april');?>', '<?=$this->app->language('may');?>', '<?=$this->app->language('june');?>', '<?=$this->app->language('july');?>', '<?=$this->app->language('august');?>', '<?=$this->app->language('september');?>', '<?=$this->app->language('october');?>', '<?=$this->app->language('november');?>', '<?=$this->app->language('december');?>'],
	  weekdaysShort: ['<?=$this->app->language('sun');?>', '<?=$this->app->language('mon');?>', '<?=$this->app->language('tue');?>', '<?=$this->app->language('wed');?>', '<?=$this->app->language('thu');?>', '<?=$this->app->language('fri');?>', '<?=$this->app->language('sat');?>'],
	  today: '<?=$this->app->language('today');?>',
	  clear: '<?=$this->app->language('clear');?>',
	  close: '<?=$this->app->language('close');?>',
	  // disable: datesToDisable,
	  min: '<?=$min;?>', 
	  hiddenName: true
	});
	
	// $('.datepicker').get(datesToDisable, disable);
	
	
	

	});
 	
	
	
	
	
	
		



// $input.pickadate(objectName)
	
	</script>
				
			
			
                <input
				data-role="none"
                    id="input_01"
                    class="datepicker"
                    name="visitdate"
                    type="text"
                    autofocuss
					placeholder="<?=$this->app->language('date');?>"
                />

				
				<!-- Tour language  -->

				
				<select data-role="none" name="language" id="language" class="selectpicker" style="font-style:italic; width: 100%!important;" >
					
						<option value="" style="font-style:italic;"><?=$this->app->language('language');?></option>
						<option value="en" style="font-style:italic;"><?=$this->app->language('english');?></option>
						<option value="ru" style="font-style:italic;"><?=$this->app->language('russian');?></option>
				</select>  



	
	
				<!-- Select payment method -->

				
				<select data-role="none" name="pay_m" id="pay_m" class="selectpicker" style="font-style:italic; width: 100%!important;">
					
						<option value="" style="font-style:italic;"><?=$this->app->language('select_payment_method');?></option>
						
						<option value="3" style="font-style:italic;">Pay pal</option>
				</select>  

				
				<input type="hidden" name="product" value="<?=$product;?>"/>
</form>			
				<!-- Submit -->


				<div id="submit" style="width: 100%; background-color:#f5023d !important; opacity: 0.8; filter: alpha(opacity=80);"><?=$this->app->language('submit');?></div>
				<div style="display:none" id="myloader" class="myloader"></div>
			</div>	
	
	
	</div>
