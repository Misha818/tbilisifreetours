<?php

			$db = $this->lib->mysql;


?>



<table style="width: 75%; margin: 8px 13%;
	padding: 12px 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    box-shadow: 10px 10px 15px #888888;" >
	<tr>
		<td style="width: 100%">
<form id="forma" class="forma"  method="post"  >
			<div class="">

				
			<div style="text-align: center; font: italic bold 12px/30px Georgia, serif;	 padding: 8px; color: #4caf50;" >
				<h2><?=$this->app->language('book_a_free_tour');?></h2>
			</div>
					
			<label for="name"> </label>
			<input name="name" type="text" id="name" placeholder="<?=$this->app->language('name');?>" />


			<label for="email"> </label>
			<input name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" />

			<label for="number" > </label>
			<input name="number" id="number" type="text"  placeholder="<?=$this->app->language('number_of_people');?>" />

			
			

			
			<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.js"></script>
			<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/picker.date.js"></script>
			<script type="text/javascript" src="<?php echo $this->app->app_url(); ?>js/boot/legacy.js"></script>
			
	


			<script type="text/javascript">

			 $( document ).ready(function() {

				$('.datepicker').pickadate({
			  formatSubmit: 'dd/mm/yyyy',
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

	

			
			
			 <label for="country"></label>
			<select id="country" name="country" class="selectpicker" data-live-search="true" style="font-style:italic;"  >
			
			  <option  value="" style="font-style:italic;" ><?=$this->app->language('country');?></option>
<?
			while($row = $db->assoc($this->result)){
?>				
			  <option value="<?=$row['id']?>"><?=$row['country_name'];?></option>
<?				
			}

?>			
			</select>
					


<input type="hidden" name="tour" value="1" />
<input type="hidden" name="mark" value="<?=$this->func; ?>" />

		    <div  id="submit"><?=$this->app->language('submit');?></div>

			
			

			
			
		</div>
			</form>
			</td>
		<td >
			
<div  class="fb-page" data-href="https://www.facebook.com/TbilisiFreeTours/" data-tabs="messages, events, share" data-width="400" data-height="462" data-small-header="false" data-adapt-container-width="false" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/TbilisiFreeTours/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/TbilisiFreeTours/">Free walking tour in Tbilisi</a></blockquote></div>
			</td>
	</tr>	
</table>		