<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class tours_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
	}

	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		return $this->lib->addons->user->authorisation($addon, $action, $type);
	}



	
	
	
	
	
	public function action_read_more() {
		
		
		
		
		// if (!$this->lib->url->params('id')) {
			// $this->app->redirect($this->lib->url->url('tours', 'home'));
			// return false;
		// }
		$this->app->set_template('home/home');
		$view = $this->load_view('read_more');
		
		
				
		
		
		echo $view->run();
		return true;
	
		
	}	
	
	
	
	public function narikala_fortress() {
		
		
		$view = $this->load_view('places/narikala_fortress');
		
		echo $view->run();
		return true;
		
	}	
				
		
	
	public function sulfur_baths() {
		
		
		$view = $this->load_view('places/sulfur_baths');
		
		echo $view->run();
		return true;
		
	}	
	
	public function juma_mosque() {
		
		
		$view = $this->load_view('places/juma_mosque');
		
		echo $view->run();
		return true;
		
	}	
				
		
		
	
		
	
	
	

	
	
	
	function change_lang() {
		
		
			$EN = '';
			$RU = '';
			$TR = '';
			
			if($this->language() == 'en'){
				$EN = ' selected="selected" disabled hidden ';
			}
			
			if($this->language() == 'ru'){
				$RU = '  selected="selected" disabled hidden ';
			}
			
			if($this->language() == 'tr'){
				$TR = ' selected="selected" disabled hidden ';
			}
			
		

			$this->lib->Mobile_Detect;
			$detect = new Mobile_Detect;
			if ($detect->isMobile() OR $detect->isTablet()) {
?>				
				
				
				<div id="myLang" class="overlayL">
  <span href="javascript:void(0)" class="closebtnL" onclick="closeLang()">&times;</span>
  <div class="overlay-content">
<?  
if ($this->language() != "en") {
?>
				<span value="en"><?=$this->app->language('english');?></span>
<?	
}

if ($this->language() != "ru") {
?>
				<span value="ru"><?=$this->app->language('russian');?></span>
<?	
}if ($this->language() != "tr") {
?>
				<span value="tr"><?=$this->app->language('turkish');?></span>
<?	
} 
?>   
  </div>
</div>

<span style="font-size:30px;cursor:pointer" onclick="openLang()"> 
	<img  src="<?=$this->app->theme_url()?>images/small/flag_<?=$this->language();?>.png" style="width:100%" >
</span>
	
<?				
			} else {
				
				$style = 'width:13%;  margin-left: 86%; font-size: 80%; ';
			
				$lang = '
				<select style="'.$style.'" class="language" id="language"  >
				 <option  value="en" '.$EN.'>'.$this->app->language('english').'</option>
				 <option  value="ru" '.$RU.'>'.$this->app->language('russian').'</option>
				 <option  value="tr" '.$TR.'>'.$this->app->language('turkish').'</option>
				</select>

				';
			

		
			}
			return $lang;
		
	}
	
	
	function mobile_lang() {
?>		
				<div id="myLang" class="overlayL"></div>
				
<?			
if ($this->language() == "en") {
?>			
			
				<span >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="width:15%" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="width:15%" >
				</span>
					
<?	
}

if ($this->language() == "ru") {
?>
				<span>
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="width:15%" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="width:15%" >
				</span>
<?	
}if ($this->language() == "tr") {
?>
				<span>
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="width:15%" >
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="width:15%" >
				</span>
<?	
} 
			
		
	}
	
	
	
	function pc_lang() {
?>		
				<div id="myLang" class="overlayPL" style="margin-left: 93%; ">
				

<?			
if ($this->language() == "en") {
?>			
			
			
				<span >
					<img id="menuS" title="<?=$this->app->language('menu');?>"  src="<?=$this->app->theme_url()?>images/small/manu.png" style="padding-bottom: 30%; display: none;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="padding-bottom: 15%;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="padding-bottom: 15%;" >
					<br />
				</span>
					
<?	
}

if ($this->language() == "ru") {
?>
				<span>
					<img id="menuS" title="<?=$this->app->language('menu');?>"  src="<?=$this->app->theme_url()?>images/small/manu.png" style="padding-bottom: 30%; display: none;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="tr" class="language" title="<?=$this->app->language('turkish');?>" src="<?=$this->app->theme_url()?>images/small/flag_tr.png" style="padding-bottom: 15%;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="padding-bottom: 15%;" >
				</span>
<?	
}if ($this->language() == "tr") {
?>
				<span>
					<img id="menuS" title="<?=$this->app->language('menu');?>"  src="<?=$this->app->theme_url()?>images/small/manu.png" style="padding-bottom: 30%; display: none;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="en" class="language" title="<?=$this->app->language('english');?>" src="<?=$this->app->theme_url()?>images/small/flag_en.png" style="padding-bottom: 15%;" >
					<br />
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="ru" class="language" title="<?=$this->app->language('russian');?>" src="<?=$this->app->theme_url()?>images/small/flag_ru.png" style="padding-bottom: 15%;" >
				</span>
<?	
} 
?>			
			</div>
<?	
	}
	
	
	function header_2() {
		
		
		$lang = $this->change_lang();
		$url = $this->lib->url->url();
		if ($this->language() == 'en') {
			$url = str_replace('en/', ' ', $this->lib->url->url());
		}
		
		$header = '
		
	
<div id="freeHheader">
    
    		<div style="position: fixed">
			<a href="'.$url.'" title="'.$this->app->language('home').'">
				<img alt="'.$this->app->language('tbilisi_free_tours').'" src="'.$this->app->theme_url().'images/small/logo.png" style=" width: 68%; height: auto; margin-bottom: 10px;" >
			</a>	
		</div>
    
     <ul>
	 
	  <li ><a class="free" href="'.$this->lib->url->url('tours', 'contacts', false, true).'" style="text-decoration: none;">'.$this->app->language('contacts').'</a></li>
	  <li ><a class="free" href="" style="text-decoration: none;" >'.$this->app->language('about').'</a></li>
	  <li ><a class="free" href=""  style="text-decoration: none;" >'.$this->app->language('our_offers').'</a></li>
	  <li ><a class="free" href="'.$this->lib->url->url().'"  style="text-decoration: none;" >'.$this->app->language('home').'</a></li>
'.$lang.'
	</ul>


	</div>
</div>';

	
	
	
	echo $header;
	return true;
	
	}
	
	function header_slide() {
			
			
			$lang = $this->change_lang();
			$url = $this->lib->url->url();
			if ($this->language() == 'en') {
				$url = str_replace('en/', ' ', $this->lib->url->url());
			}
			
			
		
		$header = '
		
	
<div id="header">

    		<div style="position: fixed">
			<a href="'.$url.'" title="'.$this->app->language('home').'">
				<img src="'.$this->app->theme_url().'images/small/logo.png" alt="'.$this->app->language('tbilisi_free_tours').'" style=" width: 68%; height: auto; margin-bottom: 10px;" >
			</a>	
		</div>
     <ul>
	 <li ><a class="free" href="'.$this->lib->url->url('tours', 'contacts', false, true).'" style="text-decoration: none;">'.$this->app->language('contacts').'</a></li>
	  <li ><a class="free" href="" style="text-decoration: none;" >'.$this->app->language('feedback').'</a></li>
	  <li ><a class="free" href=""  style="text-decoration: none;" >'.$this->app->language('our_offers').'</a></li>
	  <li ><span class="free scroll"  style="cursor: pointer; text-decoration: none;" >'.$this->app->language('book_a_free_tour').'</span></li>
'.$lang.'	 
	</ul>


	</div>
</div>';

	
	
	
	echo $header;
	return true;
	
	}
	
	
	
	
	function sendmail($subject, $html, $email) {

	
		
		$surname = 'sname';
		                 
		
		if ($subject != '' and $email != '' and $html != '' and $surname != '') { 
		
			$ini = $this->lib->ini->instance(TK_CUSTOM_PATH . 'config'.TK_DS.'application.ini');
			// $admin_email = $ini->item_get('support_email');
			
			$admin_email = 'info@tbilisifreetours.com';
					
			$ml = $this->lib->email;
			
			
			$from = $this->app->language('tft_title').' <info@tbilisifreetours.com>';
			$config =  array('mailtype'=>'html', 'protocol'=>'smtp', 'smtp_user'=>'info@tbilisifreetours.com', 'smtp_pass'=>'900113ms');                         
	
	
	
	
	
			$ml->configure($config);
			
			$ml->from($admin_email, $this->app->language('tft_title'));
			$ml->to($email);
			$ml->subject($subject);      
			$ml->html($html);
			$ml->send();
		   
		   
		   
		
		}
	
	}
	
	









	
	
	// Tour register 
	public function action_tour_register() {
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}

	
		if	(!$this->lib->filter->post('visitdate')){
			echo '7';
			return false;			
		}
	

		if	(!$this->lib->filter->post('number')){
			echo '12';
			return false;			
		}
	

		if (!$this->lib->filter->post('name')) {
			echo '2';
			return false;			
			
		}
				
		
		if	(!$this->lib->filter->post('email')){
			echo '3';
			return false;			
		}
		
		
		if (filter_var($this->lib->filter->post('email'), FILTER_VALIDATE_EMAIL) === false) {
			echo '4';
			return true;
		}
		
		
		if	(!$this->lib->filter->post('visitdate')){
			echo '5';
			return false;			
		}
		
		
		// if	(!$this->lib->filter->post('find')){
			// echo '10';
			// return false;			
		// }
		
		// if	(!$this->lib->filter->post('tour')){
			// echo '11';
			// return false;			
		// }
		
		
		// if	(!$this->lib->filter->post('country')){
			// echo '5';
			// return false;			
		// }
		
		
			
		
		
			
		
		$array = explode('/',$this->lib->filter->post('visitdate'));
		$visitdate	= $array[0].'-'.$array[1].'-'.$array[2];
		
		
		
		
		if (strtotime($visitdate) < strtotime(date("d-m-Y")) ) {
				echo '9';
				return false;
		}
		
		
		$visitdate	= $array[2].'-'.$array[1].'-'.$array[0];
		
		
		
		

		$db = $this->lib->mysql;
		
		
		$sql = "SELECT* FROM `customer` WHERE `email` = '".$this->lib->filter->post('email')."'";
					
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			
			$row = $db->assoc($result);
			$part_id = $row['id'];
			
		} else {
			
		
		
			$sql = "INSERT INTO `customer`( `name`, `email`, `find`, `country_id`, `reg_date`) 
					VALUES ('".$this->lib->filter->post('name')."', '".$this->lib->filter->post('email')."', '".$this->lib->filter->post('find')."', '".$this->lib->filter->post('country')."', CONVERT_TZ(NOW(),'+00:00','+10:00') )"	
			;
			
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}
			
			$part_id = $db->insert_id($result);
				
		}	
			
			
			// check event
				$sql_event = "SELECT* FROM `event` WHERE `type_id` = '".$this->lib->filter->post('tour')."' and `date` = '".$visitdate."'";
				$Revent = $db->query($sql_event);
				if ($db->num_rows($Revent) > 0) {
					$Erow = $db->assoc($Revent);
					
					$arr = explode(",", $Erow['participant_ids']);
					
					foreach ($arr as $value) {
						if ($value == $part_id){
							$sql_checker = "SELECT *
												FROM `event`
											WHERE FIND_IN_SET('".$part_id."', participant_ids) 
											AND `date` = STR_TO_DATE('".$visitdate."', '%Y-%m-%d')
											
										   ";
							if ($db->num_rows($db->query($sql_checker)) > 0) {
								echo '6';
								return false;
							}
								
						}
					}
					
					
					$participants = $Erow['participant_ids'].','.$part_id;
					
		
					
					$Psql = "UPDATE `event` Set `participant_ids` = '".$participants."' WHERE `id` = '".$Erow['id']."' ";
					$Presult = $db->query($Psql);
					if (!$Presult) {
						echo '0';
						return false;
					}
					
				
					$event_id = $Erow['id'];
				
				} else {
					
					$Psql = "INSERT INTO `event` Set `type_id` = '".$this->lib->filter->post('tour')."',
													  `participant_ids` = '".$part_id."',
													   `date` = '".$visitdate."',
													   `status` = '1'
													   ";
					$Presult = $db->query($Psql);
					if (!$Presult) {
						echo '0';
						return false;
					}
					$event_id = $db->insert_id($Presult);
				
				}
		

		
		
				$sql_CS = "SELECT 
						  `id`,
						  `event_id`,
						  `customer_id`,
						  `status`
						FROM `customer_status`
						WHERE `event_id` = '".$event_id."' AND `customer_id` = '".$part_id."'";
						
				if ($db->num_rows($db->query($sql_CS)) > 0 ) {
					$customer_status_RESULT = $db->query("UPDATE `customer_status` SET  `status` = '0' WHERE `event_id` = '".$event_id."' AND `customer_id` = '".$part_id."'");
				} else {
					$customer_status_RESULT = $db->query("INSERT INTO `customer_status` (`event_id`, `customer_id`, `status`) VALUES ('".$event_id."', '".$part_id."', '0')");
				}		
				
				if (!$customer_status_RESULT) {
					echo '0';
					return false;
				}				
			
				
				
				$sqlPN = "SELECT  `id`, `customer_id`, `event_id`, `number`, `status`
							FROM `participant_number`
							WHERE  `customer_id` = '".$part_id."'
							AND    `event_id` = '".$event_id."'
							";
				
				$result_PN = $db->query($sqlPN);
					if (!$result_PN) {
						echo '0';
						return false;
					}
				if ($db->num_rows($result_PN) > 0) {
					$update_PN = "UPDATE `participant_number`
									SET   `number` = '".$this->lib->filter->post('number')."' 
									WHERE `customer_id` = '".$part_id."' AND `event_id` = '".$event_id."'
									";
					$result_PN_1 = $db->query($update_PN);
					
					
				} else {
					 
					$insert_PN = "INSERT INTO `participant_number`
												(
												 `customer_id`,
												 `event_id`,
												 `number`,
												 `status`)
									VALUES (
											'".$part_id."',
											'".$event_id."',
											'".$this->lib->filter->post('number')."',
											'1');";
					$result_PN_1 = $db->query($insert_PN);
				}

				
				if (!$result_PN_1) {
					echo '0';
					return false;
				}

				
				
				
					
				

				 echo '1';
				
				
				
				// Send mail
				$sql_country = "SELECT `country_name` FROM `country` WHERE `id` = '".$this->lib->filter->post('country')."' ";
				$Rcountry = $db->query($sql_country);
				$Crow = $db->assoc($Rcountry);
				
		
				
				$subject = $this->app->language('free_walking_tour_in_tbilisi');
				$email = $this->lib->filter->post('email');
			
			
				$this->lib->addons->sys->report('2',  $this->lib->filter->post('name'), $Crow['country_name'], '',  '', $this->lib->filter->post('visitdate'));
				$this->lib->addons->sysadmin->confirm($this->lib->filter->post('email'), $this->lib->filter->post('name'), $visitdate, $this->lib->filter->post('tour'));

				
				return true;
		
		
	}
	
	// End of Tour register

		
	
	
	// Tour register 
	public function action_ax_tour_register() {
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}

	
		if	(!$this->lib->filter->post('visitdate')){
			echo '7';
			return false;			
		}
	

		if	(!$this->lib->filter->post('number')){
			echo '12';
			return false;			
		}
	

		if (!$this->lib->filter->post('name')) {
			echo '2';
			return false;			
			
		}
				
		
		if	(!$this->lib->filter->post('email')){
			echo '3';
			return false;			
		}
		
		
		if (filter_var($this->lib->filter->post('email'), FILTER_VALIDATE_EMAIL) === false) {
			echo '4';
			return true;
		}
		
		
		if	(!$this->lib->filter->post('visitdate')){
			echo '5';
			return false;			
		}
		
		
		// if	(!$this->lib->filter->post('find')){
			// echo '10';
			// return false;			
		// }
		
		// if	(!$this->lib->filter->post('tour')){
			// echo '11';
			// return false;			
		// }
		
		
		// if	(!$this->lib->filter->post('country')){
			// echo '5';
			// return false;			
		// }
		
		
			
		
		
			
		
		$array = explode('/',$this->lib->filter->post('visitdate'));
		$visitdate	= $array[0].'-'.$array[1].'-'.$array[2];
		
		
		
		
		if (strtotime($visitdate) < strtotime(date("d-m-Y")) ) {
				echo '9';
				return false;
		}
		
		
		$visitdate	= $array[2].'-'.$array[1].'-'.$array[0];
		
		
		
		

		$db = $this->lib->mysql;
		
		
		$sql = "SELECT* FROM `customer` WHERE `email` = '".$this->lib->filter->post('email')."'";
					
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			
			$row = $db->assoc($result);
			$part_id = $row['id'];
			
		} else {
			
		
		
			$sql = "INSERT INTO `customer`( `name`, `email`, `find`, `country_id`, `reg_date`) 
					VALUES ('".$this->lib->filter->post('name')."', '".$this->lib->filter->post('email')."', '".$this->lib->filter->post('find')."', '".$this->lib->filter->post('country')."', CONVERT_TZ(NOW(),'+00:00','+10:00') )"	
			;
			
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}
			
			$part_id = $db->insert_id($result);
				
		}	
			
			
			// check event
				$sql_event = "SELECT* FROM `event` WHERE `type_id` = '".$this->lib->filter->post('tour')."' and `date` = '".$visitdate."'";
				$Revent = $db->query($sql_event);
				if ($db->num_rows($Revent) > 0) {
					$Erow = $db->assoc($Revent);
					
					$arr = explode(",", $Erow['participant_ids']);
					
					foreach ($arr as $value) {
						if ($value == $part_id){
							$sql_checker = "SELECT *
												FROM `event`
											WHERE FIND_IN_SET('".$part_id."', participant_ids) 
											AND `date` = STR_TO_DATE('".$visitdate."', '%Y-%m-%d')
											
										   ";
							if ($db->num_rows($db->query($sql_checker)) > 0) {
								echo '6';
								return false;
							}
								
						}
					}
					
					
					$participants = $Erow['participant_ids'].','.$part_id;
					
		
					
					$Psql = "UPDATE `event` Set `participant_ids` = '".$participants."' WHERE `id` = '".$Erow['id']."' ";
					$Presult = $db->query($Psql);
					if (!$Presult) {
						echo '0';
						return false;
					}
					
				
					$event_id = $Erow['id'];
				
				} else {
					
					$Psql = "INSERT INTO `event` Set `type_id` = '".$this->lib->filter->post('tour')."',
													  `participant_ids` = '".$part_id."',
													   `date` = '".$visitdate."',
													   `status` = '1'
													   ";
					$Presult = $db->query($Psql);
					if (!$Presult) {
						echo '0';
						return false;
					}
					$event_id = $db->insert_id($Presult);
				
				}
		

		
		
				$sql_CS = "SELECT 
						  `id`,
						  `event_id`,
						  `customer_id`,
						  `status`
						FROM `customer_status`
						WHERE `event_id` = '".$event_id."' AND `customer_id` = '".$part_id."'";
						
				if ($db->num_rows($db->query($sql_CS)) > 0 ) {
					$customer_status_RESULT = $db->query("UPDATE `customer_status` SET  `status` = '0' WHERE `event_id` = '".$event_id."' AND `customer_id` = '".$part_id."'");
				} else {
					$customer_status_RESULT = $db->query("INSERT INTO `customer_status` (`event_id`, `customer_id`, `status`) VALUES ('".$event_id."', '".$part_id."', '0')");
				}		
				
				if (!$customer_status_RESULT) {
					echo '0';
					return false;
				}				
			
				
				
				$sqlPN = "SELECT  `id`, `customer_id`, `event_id`, `number`, `status`
							FROM `participant_number`
							WHERE  `customer_id` = '".$part_id."'
							AND    `event_id` = '".$event_id."'
							";
				
				$result_PN = $db->query($sqlPN);
					if (!$result_PN) {
						echo '0';
						return false;
					}
				if ($db->num_rows($result_PN) > 0) {
					$update_PN = "UPDATE `participant_number`
									SET   `number` = '".$this->lib->filter->post('number')."' 
									WHERE `customer_id` = '".$part_id."' AND `event_id` = '".$event_id."'
									";
					$result_PN_1 = $db->query($update_PN);
					
					
				} else {
					 
					$insert_PN = "INSERT INTO `participant_number`
												(
												 `customer_id`,
												 `event_id`,
												 `number`,
												 `status`)
									VALUES (
											'".$part_id."',
											'".$event_id."',
											'".$this->lib->filter->post('number')."',
											'1');";
					$result_PN_1 = $db->query($insert_PN);
				}

				
				if (!$result_PN_1) {
					echo '0';
					return false;
				}

				
				
				
					
				

				 echo '1';
				
				
				
				// Send mail
				$sql_country = "SELECT `country_name` FROM `country` WHERE `id` = '".$this->lib->filter->post('country')."' ";
				$Rcountry = $db->query($sql_country);
				$Crow = $db->assoc($Rcountry);
				
		
				
				$subject = $this->app->language('free_walking_tour_in_tbilisi');
				$email = $this->lib->filter->post('email');
			
			
				$this->lib->addons->sys->report('2',  $this->lib->filter->post('name'), $Crow['country_name'], '',  '', $this->lib->filter->post('visitdate'));
				$this->lib->addons->sysadmin->confirm($this->lib->filter->post('email'), $this->lib->filter->post('name'), $visitdate, $this->lib->filter->post('tour'));

				
				return true;
		
		
	}
	
	// End of Tour register

		
	
	
	
	
	public function action_test() {
		
		$this->lib->addons->sys->read_more_headers('tours');
		
	}
	
	
	
	
	// offers
	public function action_offers() {
		
		
		$this->app->set_template('home/home');
		$view = $this->load_view('home/offers');
		
		
		echo $view->run();
		return true;
	
	}
	
	// End of offers
	
	
	
	
	// // contacts
	// public function action_contacts() {
		
		
		// $this->app->set_template('contacts');
		// $view = $this->load_view('contacts');
		
		
		// echo $view->run();
		// return true;
	
	// }
	
	// End of offers
	
	
	
	/*
	// Contacts
	*/
	public function action_contacts() {
	
	
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
	
		
		if (!$this->lib->filter->post('Mname')) {
			echo '2';
			return false;			
			
		}
				
		
		if	(!$this->lib->filter->post('Memail')){
			echo '3';
			return false;			
		}
		
		if (filter_var($this->lib->filter->post('Memail'), FILTER_VALIDATE_EMAIL) === false) {
			echo '4';
			return false;
		}
		
		if	(!$this->lib->filter->post('Mtext')){
			echo '5';
			return false;			
		}
		
		
		$db = $this->lib->mysql->configure('tbilisifreetours');
		$db = $this->lib->mysql;
		
		$sql_checker = "SELECT * FROM `customer` WHERE `email` = '".$this->lib->filter->post('Memail')."' ";
		$r_sql_checker = $db->query($sql_checker);
		if (!$r_sql_checker) {
				echo '0';
				return false;
			}
		
		if($db->num_rows($r_sql_checker)>0) {
			$row_sql_checker = $db->assoc($r_sql_checker);
			$customer_id = $row_sql_checker['id'];
		} else {
			$sql_customer = "INSERT INTO `customer` SET
											 `name` = '".$this->lib->filter->post('Mname')."',
											 `email` = '".$this->lib->filter->post('Memail')."',
											 `reg_date` = SUBSTRING(CONVERT_TZ(NOW(),'+00:00','+10:00'), 1, 10)
											 ";
			$r_customer = $db->query($sql_customer);
			if (!$r_customer) {
				echo '0';
				return false;
			}		
			
			$customer_id = $db->insert_id($r_customer);
		
		}
		

		 $sql = "INSERT INTO `message`SET  	  `customer_id` = '".$customer_id."',
											  `subject` = '".$this->lib->filter->post('Msubject')."',
											  `text` = '".$this->lib->filter->post('Mtext')."',
											  `date` = SUBSTRING(CONVERT_TZ(NOW(),'+00:00','+10:00'), 1, 10),
											  `status` = '1'
										  ";
										  
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
		

		$this->lib->addons->sys->report('1',  $this->lib->filter->post('Mname'), '', $this->lib->filter->post('Mtext'),  $this->lib->filter->post('Msubject'), '', $this->lib->filter->post('Memail'));
	
		echo '1';
		return true;
		

	}	
	/*
	// Contacts
	*/
	public function action_ax_contacts() {
		
		
		if (!$this->lib->filter->post('Mname')) {
			echo '2';
			return false;			
			
		}
				
		
		if	(!$this->lib->filter->post('Memail')){
			echo '3';
			return false;			
		}
		
		if (filter_var($this->lib->filter->post('Memail'), FILTER_VALIDATE_EMAIL) === false) {
			echo '4';
			return false;
		}
		
		if	(!$this->lib->filter->post('Mtext')){
			echo '5';
			return false;			
		}
		
		
		$db = $this->lib->mysql->configure('tbilisifreetours');
		$db = $this->lib->mysql;
		
		$sql_checker = "SELECT * FROM `customer` WHERE `email` = '".$this->lib->filter->post('Memail')."' ";
		$r_sql_checker = $db->query($sql_checker);
		if (!$r_sql_checker) {
				echo '0';
				return false;
			}
		
		if($db->num_rows($r_sql_checker)>0) {
			$row_sql_checker = $db->assoc($r_sql_checker);
			$customer_id = $row_sql_checker['id'];
		} else {
			$sql_customer = "INSERT INTO `customer` SET
											 `name` = '".$this->lib->filter->post('Mname')."',
											 `email` = '".$this->lib->filter->post('Memail')."',
											 `reg_date` = SUBSTRING(CONVERT_TZ(NOW(),'+00:00','+10:00'), 1, 10)
											 ";
			$r_customer = $db->query($sql_customer);
			if (!$r_customer) {
				echo '0';
				return false;
			}		
			
			$customer_id = $db->insert_id($r_customer);
		
		}
		

		 $sql = "INSERT INTO `message`SET  	  `customer_id` = '".$customer_id."',
											  `subject` = '".$this->lib->filter->post('Msubject')."',
											  `text` = '".$this->lib->filter->post('Mtext')."',
											  `date` = SUBSTRING(CONVERT_TZ(NOW(),'+00:00','+10:00'), 1, 10),
											  `status` = '1'
										  ";
										  
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
		

		$this->lib->addons->sys->report('1',  $this->lib->filter->post('Mname'), '', $this->lib->filter->post('Mtext'),  $this->lib->filter->post('Msubject'), '', $this->lib->filter->post('Memail'));
	
		echo '1';
		return true;
		
	}
	
	
	
	
	
	 function book() {
		
		
		
		$view = $this->load_view('book');
		
		
		
		$db = $this->lib->mysql;

		$sql = "SELECT * FROM
		  `country` 
		";
		
		$result = $db->query($sql);
		$view->result = $result;
		
		
		echo $view->run();
		return true;
		
	}








 

				
		
	function footer() {
		$footer = '
		<footer>
			
			<p class="descript" > 
					<span   style="position: absolute  "   class="fb-like" data-href="'.$this->lib->addons->sys->fb_like().'" data-layout="standard" data-action="like" data-show-faces="true" data-share="true"></span>
			</p>		
			<br/>
			<br/>
		
			<p class="descript">'.$this->lib->addons->sys->copyright().'</p>
		</footer>

		
		';
		echo $footer;
		return true;
 }	




 
	
		
	function mark($func) {
		

		
		if (!$func) {
			return false;
		}
		
			// $this->app->set_template('home/mobile_home');
			// $view = $this->load_view('home/mobile_home');
			

		$this->app->redirect($this->lib->url->url('tours', 'home', array('id'=>$func), true));

	}
		
	
	
	public function action_reviews() {
		
		
		$this->app->set_template('review_new');
		$view = $this->load_view('review');
		
		echo $view->run();
		return true;
		
		
		
		$this->app->redirect('');	
		return true;	
	}
	
	public function action_home() {
		
		
		// header('location: http://tbilisifreetours.com/');

		// $this->lib->Mobile_Detect;
		// $detect = new Mobile_Detect;
		// if ($detect->isMobile() OR $detect->isTablet()) {
			// $this->app->set_template('home/mobile_home');
			// $view = $this->load_view('home/mobile_home');
			
			
		// } else {
			
			// $this->app->set_template('home/home');
			// $view = $this->load_view('home/home');
		// }
		
		 // $this->app->set_language('tr');
		

		
		
		// $message = 'Dear Guest! Tours are temporarily suspended. We apologize for inconvenience and promise to return very soon :)';
		
		// if($this->app->language() == 'ru') {
			
			// $message = 'Дорогой гость! Туры временно приостановлены. Просим прощения за неудобства и обещаем вернутсв очень скоро :)';
			
		// }
		
		// if($this->app->language() == 'tr') {
			
			// $message = 'Sayın Misafir! Turlar geçici olarak askıya alındı. Bu rahatsızlık için özür dileriz, çok yakında geri döneceğimize söz veriyoruz :)';
			
		// }

		// echo  $message;
		// exit;	
		
		$this->app->set_template('home/home');
		$view = $this->load_view('home/home');
		
		
		
		
		if ($this->lib->url->params('id')) {
			$view->func = $this->lib->url->params('id');

		}
			$view->alias = $this->app->alias();
		

		
		// $user_id = $this->lib->session->get('id', 'user');
		// $user_id = '1';
		
		$db = $this->lib->mysql;

		$sql = "SELECT * FROM
		  `country` 
		";
		
		$result = $db->query($sql);
		$view->result = $result;
		
		echo $view->run();
		return true;
		
	} // End of home
}