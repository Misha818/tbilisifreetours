<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	
		
<div class="boss">

			<div id="headline" style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 200% padding: 8px; margin-top: 20px;" >
				<h1 style="font-size:250%"><?=$this->app->language('filters');?></h1>
			</div>
			
					
								
			<div id="filters" class="forma booking" data-role="true"  >


					
				<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
				<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
				<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
				
				
				
				


			<script type="text/javascript">

			 $( document ).ready(function() {

				$('.datepicker').pickadate({
			  formatSubmit: 'yyyy-mm-dd',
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
								data-role="none"
							/>

							



						<!-- Name -->
						<input name="name" type="text" id="name" placeholder="<?=$this->app->language('name');?>" data-role="none" />


						<!-- Email -->
						<input name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" data-role="none" />
						
						<!-- How did you find us? -->
						<input name="find" id="find" type="text"  placeholder="<?=$this->app->language('how_did_you_find_us?');?>" data-role="none" />

						
				


							
			<?

					$sql = "SELECT * FROM
					  `country` 
					";
					
					$result = $db->query($sql);
					

			?>			

				
						
						<!-- Country -->
						<select id="country" name="country" class="selectpicker" data-live-search="true" style="font-style:italic;" data-role="none" >
						
						  <option  value="" style="font-style:italic;" ><?=$this->app->language('country');?></option>
			<?
						while($row = $db->assoc($result)){
			?>				
						  <option value="<?=$row['id']?>"><?=$row['country_name'];?></option>
			<?				
						}

			?>			
						</select>
								
				

						<!-- Choose tour -->
						<? $this->lib->addons->sys->get_tour();?>
								
								



						<input data-role="none" type="submit" value="<?=$this->app->language('submit');?>"  id="submit" data-textonly="false" data-textvisible="true" data-msgtext="Loading..."  />

						

						
						
				</div>
				
				
				<div id="data">
				</div>
				
				
				
				
</div>