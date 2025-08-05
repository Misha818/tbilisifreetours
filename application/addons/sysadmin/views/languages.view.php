<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	
	$lang_arr = $this->app->allowed_languages();
	$html = '';
	
	
		if($this->lib->session->get('id', 'user') == '1') {
			
			foreach($lang_arr AS $key => $value) {
				$arr = explode(' ', $value);
				$val = 	substr($arr['1'], 1, -1);
					$html = $html.'<option value="'.$key.'" >'.$val.'</option>';
			}
?>			
					</select>	
<?	
		}
		
		if($this->lib->session->get('id', 'user') == '2') {
			
			$html = $html.'<option value="it" >Italiano</option>';
		
		}
		
		if($this->lib->session->get('id', 'user') == '3') {
			$html = $html.'<option value="de" >Deutsche</option>';
		}
		
		if($this->lib->session->get('id', 'user') == '4') {
			$html = $html.'<option value="ar" >العربية</option>';
		}
	
	
?>



		<span class="add" 
		style="box-sizing: border-box;
				display: inline-block;
				font-family: inherit;
				font-size: inherit;
				line-height: inherit;
				background-color: rgb(236, 130, 56);
				border: medium none;
				border-radius: 4px;
				color: white;
				cursor: pointer;
				margin: 8px 0px;
				padding: 14px 20px;
				text-align: center;
				opacity: 0.8;
				width: 15%;"
		value="13"><?/*=$this->app->language('add');*/?>Add</span>
		
		
		<form >
			<select name="choose_lang" id="choose_lang" data-role="none" style="width: 15%" >
				<option><?=$this->app->language('choose');?></option>
				<?=$html;?>
			</select>	

			<span style="display: none;" class="hidden">
				<input data-role="none" type="text" name="text" id="text" value="" style="width: 98%" />
				<br />
								
				<div   id="mass"  data-textonly="true" data-textvisible="true" data-msgtext="Loading..." style="
				box-sizing: border-box;
				display: inline-block;
				font-family: inherit;
				font-size: inherit;
				line-height: inherit;
				background-color: #ec8238;
				border: medium none;
				border-radius: 4px;
				color: white;
				cursor: pointer;
				margin: 8px 0;
				padding: 14px 20px;
				text-align: center;
				opacity: 0.8; filter: alpha(opacity=80);
				width: 15%;
			"><?=$this->app->language('send');?></div>

			<div style="display:none"   id="mymassloader" class="myloader" ></div>	
			</span>		
			
		</form>

<?

		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
					
			$style = '';		
			
		} else {
			$style = 'width: 80%; margin: 0% 10%;';		
		}
		

?>		
		
		
		<div id="content" style="<?=$style;?>">
		</div>	
					