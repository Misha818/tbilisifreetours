<?
$from = "info@tbilisifreetours.com";


$greating = '';
if ($this->lib->url->params('id')) {
	$greating = $this->app->language('hello_dear').'&#10;'.$this->app->language('thank_you_for_contacting').'&#10;&#10;';	
}



?>

<div class="join_box" style="background-color: #f9f9f9;  position: relative;">
		<div style="text-align: center;">

		<input data-role="none" type="text" name="from" id="from" placeholder="From" value="<?=$from;?>" />
		<input data-role="none" type="text" name="to" id="to" placeholder="to" value="<?=$this->email;?>" />
		<input data-role="none" type="text" name="subject" id="subject" placeholder="subject"/>

		<textarea data-role="none" name="message" id="message" style="width: 98%; height: 110px; padding: 12px 20px;" placeholder="message" ><?=$greating;?></textarea>
		<textarea data-role="none" name="footer" id="footer" style="width: 98%; height: 110px; padding: 12px 20px;" placeholder="footer" ><?=$this->app->language('sincerely_yours').'&#10;'.$this->app->language('tft_team');?></textarea>

		<div id="submit_1" style="	width: 100%;
												background-color: #4caf50;
												color: white;	
					"  ><?=$this->app->language("send");?></div>
					
					<div id="loader" style="display:none; color: #4CAF50" > <i class="fa fa-spinner fa-spin" style="font-size:50px; color: #4CAF50"></i>&nbsp;<?=$this->app->language("Loading...");?></div>
			
</div>
</div>