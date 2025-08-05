	<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
				<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
				<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
				
				
				
				

		<form id="forma" class="forma booking" method="post" data-role="true" >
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

				<!-- Choose tour -->
				
				<? $this->lib->addons->sys->get_tour();?>
				
				
				<div data-role="none"   id="submit" ><?=$this->app->language('submit');?></div>
				</form>
				



		
		
		<span id="events" style=""></span>
			


	<br />
	<span id="gallery"></span>
