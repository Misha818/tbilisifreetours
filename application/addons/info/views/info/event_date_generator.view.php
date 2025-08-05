
	<div class="tar">		

		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 150%;   color: #4caf50;" ><?=$this->app->language('date');?></p>
		
		
		
		
		
		
		
		
		<form id="" class="forma message"  method="post"  >
				<script type="text/javascript" src="<?=$this->app->app_url();?>js/boot/picker.js"></script>
				<script type="text/javascript" src="<?=$this->app->app_url();?>js/boot/picker.date.js"></script>
				<script type="text/javascript" src="<?=$this->app->app_url();?>js/boot/legacy.js"></script>
						
				<script type="text/javascript">
					$(document).ready(function(){
				 
					 
						$("#date").pickadate({
							  formatSubmit: "yyyy-mm-dd",
							  monthsFull: ["<?=$this->app->language('january').'", "'.$this->app->language('february').'", "'.$this->app->language('march').'", "'.$this->app->language('april').'", "'.$this->app->language('may').'", "'.$this->app->language('june').'", "'.$this->app->language('july').'", "'.$this->app->language('august').'", "'.$this->app->language('september').'", "'.$this->app->language('october').'", "'.$this->app->language('november').'", "'.$this->app->language('december');?>"],
							  weekdaysShort: ["<?=$this->app->language('sun').'", "'.$this->app->language('mon').'", "'.$this->app->language('tue').'", "'.$this->app->language('wed').'", "'.$this->app->language('thu').'", "'.$this->app->language('fri').'", "'.$this->app->language('sat');?>"],
							  today: "<?=$this->app->language('today');?>",
							  clear: "<?=$this->app->language('clear');?>",
							  // min: ['.$limit_date.'],
							  close: "<?=$this->app->language('close');?>"
							 
						});
						
					});
				</script>
				
				<input
                    id="date"
                    class="datepicker"
                    name="date"
                    type="text"
                    autofocuss
					placeholder="<?=$this->app->language('date');?>"
					
                />





		    <div value="Send" type="submit" id="mass"><?=$this->app->language('send');?></div>

	</form>
		
		
		</div>
		
		
		
		<div id="event_data">
		</div>
		
		