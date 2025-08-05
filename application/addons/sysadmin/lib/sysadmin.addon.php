<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class sysadmin_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
	}

	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		return $this->lib->addons->user->authorisation($addon, $action, $type);
	}
	
	
	public function action_join(){
		$this->authorisation();
		
		$this->app->set_template('contest/join_sysadmin');
		$view = $this->load_view('contest/join');
		
		echo $view->run();
		return true;
		
	}
	
	public function action_customer_registration(){
		$this->authorisation();
		
		$this->app->set_template('customer_registration');
		$view = $this->load_view('customer_registration');
		
		echo $view->run();
		return true;
		
	}
	
	public function action_ax_customer_registration(){
		
		
		
		if	(!$this->lib->filter->post('visitdate')){
			echo '7';
			return false;			
		}
		
		
		if (!$this->lib->filter->post('name')) {
			echo '2';
			return false;			
			
		}
				
		// Variable to check
		if	(!$this->lib->filter->post('email')){
			echo '3';
			return false;			
		}
		
		if (filter_var($this->lib->filter->post('email'), FILTER_VALIDATE_EMAIL) === false) {
			echo '4';
			return true;
		}
		
		if	(!$this->lib->filter->post('find')){
			echo '10';
			return false;			
		}
		
		if	(!$this->lib->filter->post('country')){
			echo '5';
			return false;			
		}
		
		
		
		if	(!$this->lib->filter->post('tour')){
			echo '11';
			return false;			
		}
		
						
			
		
		$array = explode('/',$this->lib->filter->post('visitdate'));
		$visitdate	= $array[0].'-'.$array[1].'-'.$array[2];
		
		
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
	/*			
				// Send mail
				$sql_country = "SELECT `country_name` FROM `country` WHERE `id` = '".$this->lib->filter->post('country')."' ";
				$Rcountry = $db->query($sql_country);
				$Crow = $db->assoc($Rcountry);
				
		
				
				$subject = $this->app->language('free_walking_tour_in_tbilisi');
				$email = $this->lib->filter->post('email');
			
			
				$this->lib->addons->sys->report('2',  $this->lib->filter->post('name'), $Crow['country_name'], '',  '', $this->lib->filter->post('visitdate'));

*/

				echo '1';
				return true;

		
	}
	
		public function action_ax_join(){
		
		// $secret="6Le37hEUAAAAAB_XIx1yOx7UGKSTuTizvqI7exWF";
        
		if($this->lib->filter->post("name")=='') {
		 echo '2';
		 return false;
		}
		
		if($this->lib->filter->post("email")) {
		 if(!$this->lib->valid->email($this->lib->filter->post("email"))){
			 echo '31';
			 return false;
		 }
		}
		
		
		
		if($this->lib->filter->post("title")=='') {
		 echo '4';
		 return false;
		}
		
		if($this->lib->filter->post("review")=='') {
		 echo '5';
		 return false;
		}
		
		
		
		if($this->lib->filter->post("captcha")=='') {
		 echo '7';
		 return false;
		}
		
		if($this->lib->filter->post("alias")=='') {
		 echo '9';
		 return false;
		}
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();	
		
		
		$part_en = 'fb-contest-';
		$part_tr = 'fb-yarisma-';
		$part_ru = 'fb-конкурс-';
		
		
		
		$alias = $this->lib->filter->post('alias');
		$alias_en = mb_strtolower($part_en.$alias, 'UTF-8');
		$alias_tr = mb_strtolower($part_tr.$alias, 'UTF-8');
		$alias_ru = mb_strtolower($part_ru.$alias, 'UTF-8');
		
		$file = TK_CUSTOM_PATH.'config/aliases.ini';
		$this->lib->ini->instance($file);
		
		if($this->lib->ini->section_exists($alias_en))	{
			echo '10';
			return false;
		}
		
		if($this->lib->ini->section_exists($alias_tr))	{
			echo '10';
			return false;
		}
		
		if($this->lib->ini->section_exists($alias_ru))	{
			echo '10';
			return false;
		}
		
		$sql = "INSERT INTO `alias` SET
					`en` = '".$alias_en."',
					`tr` = '".$alias_tr."',
					`ru` = '".$alias_ru."'
					";
			
			$result = $db->query($sql);
			$alias_id = $db->insert_id($result);		
		
			
		
		
		if($this->lib->filter->files("my-file")) {
			

			// $arr = $this->lib->filter->files("my-file");
			
			$detectedType = $_FILES['my-file']['type'];

				$fArr = explode('/', $detectedType);
				if($fArr['1']=='jpeg') {
					$fArr['1'] = 'jpg';
				}
				
				$type = $fArr['1'];
				
				if($type!=='jpg' AND $type!=='png') {
					echo '6';
					return false;
				}
			
			$path = TK_CUSTOM_PATH.'images/fb-contest-08-03-17';	
			$img_name = $this->lib->file->uname().'.'.$type;

			$upload = $this->lib->file->upload($path, 'my-file', $img_name);
			
			if (!$upload) {
				$upload = '';
			}	
		
		}
		
       
	   
		
		// Check if the customer exists in database
		if($this->lib->filter->post("email")) {
		
			$sql_customer_check = "SELECT * FROM `customer` 
									WHERE 	`email` = '".$this->lib->filter->post("email")."'
			";
			$r_customer_check = $db->query($sql_customer_check);
		
			if($db->num_rows($r_customer_check)>0) {
				$row_customer_check = $db->assoc($r_customer_check);
				$customer_id = $row_customer_check['id'];
				
				$sql_P_check = "SELECT 
								  `info_q`.`id`,
								  `info_q`.`status`,
								  `alias`.`".$lang."` 
								FROM
								  `info_q`
								LEFT JOIN `alias`
								ON `alias`.`id` = `info_q`.`alias_id`   
								WHERE `info_q`.`add_user_id` = '".$customer_id."' 
								  AND FIND_IN_SET(`status`, '4,5,6')
								";
				
				$r_P_check = $db->query($sql_P_check);
				if($db->num_rows($r_P_check)>0) {
					echo '8';
					return false;
				}		
				
				
			} else {
				
				$sql_customer = "INSERT INTO `customer` SET
								 `name` = '".$this->lib->filter->post("name")."',
								 `email` = '".$this->lib->filter->post("email")."',
								 `reg_date` = NOW()
				 
				 ";
				$r_customer = $db->query($sql_customer);
				$customer_id = $db->insert_id($r_customer);
					
				
			
			}
		} else {
			
			$sql_customer = "INSERT INTO `customer` SET
							 `name` = '".$this->lib->filter->post("name")."',
							 `email` = '".$this->lib->filter->post("email")."',
							 `reg_date` = NOW()
			 
			 ";
			$r_customer = $db->query($sql_customer);
			$customer_id = $db->insert_id($r_customer);
				
			
		
		}
		
		
		
		
		
		
			$sql_customer_status = "INSERT INTO `customer_status` SET
											 `event_id` = '9',
											 `customer_id` = '".$customer_id."',
											 `status` = '6'
											 ";

			$r_customer_status = $db->query($sql_customer_status);
			
			$sql_social = "INSERT INTO `social` SET
											 `customer_id` = '".$customer_id."',
											 `social` = '".$this->lib->filter->post("social")."',
											 `status` = '1'
											 ";

			$r_social = $db->query($sql_social);


		if($this->lib->filter->files("my-file")) {									 
			$sql_file = "INSERT INTO `file_url` SET
												 `name` = '".$img_name."',
												 `type_id` = '9',
												 `status` = '1'
									 ";			

			$r_file = $db->query($sql_file);
			$file_url_id = $db->insert_id($r_file);							
											
		} else {
			$file_url_id = '';
		}			

		
			$sql_a = "INSERT INTO `info_a` SET
										    `text_en` = '".$this->lib->filter->post("review")."',
										    `text_tr` = '".$this->lib->filter->post("review")."',
										    `text_ru` = '".$this->lib->filter->post("review")."',
										    `file_url` = '".$file_url_id."',
										    `status` = '1'
			 ";

			$result_a = $db->query($sql_a);
			$answer_id = $db->insert_id($result_a);
											 
			$sql_q = "INSERT INTO `info_q` SET
									 `text_en` = '".$this->lib->filter->post("title")."',
									 `text_tr` = '".$this->lib->filter->post("title")."',
									 `text_ru` = '".$this->lib->filter->post("title")."',
									 `alias_id` = '".$alias_id."',
									 `type_id` = '9',
									 `add_user_id` = '".$customer_id."',
									 `answer_ids` = '".$answer_id."',
									 `status` = '6'
			 ";								 
	   
			$result_q = $db->query($sql_q);
			$q_id = $db->insert_id($result_q);
			
			if(!$result_q){
				echo '0';
				return false;
			}
			 
			
			$items_en = array('language_prefix'=>'en', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$q_id);
			$items_tr = array('language_prefix'=>'tr', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$q_id);
			$items_ru = array('language_prefix'=>'ru', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$q_id);
			
			$alias_action_en =	$this->lib->ini->section_set($alias_en, $items_en);
			$alias_action_tr =	$this->lib->ini->section_set($alias_tr, $items_tr);
			$alias_action_ru =	$this->lib->ini->section_set($alias_ru, $items_ru);
			
			$this->lib->ini->file_save($file, $alias_action_en);
			$this->lib->ini->file_save($file, $alias_action_tr);
			$this->lib->ini->file_save($file, $alias_action_ru);
			
			
			
			
			
			$sql_date = "INSERT INTO `date` SET 
							`start_date` = '".date('Y-m-d')."',
							`start_time` = '".date('h:i:s')."',
							`end_date` = '".date('Y-m-d')."'  + INTERVAL 30 DAY,
							`end_time` = '".date('h:i:s')."',
							`client_id` = '".$q_id."',
							`status` = '1' 
						";
						
			$result_date = $db->query($sql_date);			
			if(!$result_date){
				echo '0';
				return false;
			}
		
		
		echo '1';
		return true;
	}
	
	
	
	public function action_participants(){
		
		$this->authorisation();
		
		$this->app->set_template('contest/participants');
		$view = $this->load_view('contest/participants');

		$db = $this->lib->mysql;
		$sql = "SELECT 
				  `customer`.`id`,
				  `customer`.`name`,
				  `customer`.`email`,
				  `info_q`.`id` AS `q_id`,
				  `info_q`.`alias_id`,
				  `info_q`.`text_en` AS `title`,
				  `info_q`.`status`,
				  `info_a`.`text_en` AS `review`,
				  `file_url`.`name` AS `image`,
				  `date`.`start_date`,
				  `date`.`start_time` 
				FROM
				  `customer` 
				  LEFT JOIN `customer_status` 
					ON `customer_status`.`customer_id` = `customer`.`id` 
				  LEFT JOIN `info_q` 
					ON `info_q`.`add_user_id` = `customer`.`id` 
				  LEFT JOIN `info_a` 
					ON FIND_IN_SET(
					  `info_a`.`id`,
					  `info_q`.`answer_ids`
					) 
				  LEFT JOIN `file_url` 
					ON `file_url`.`id` = `info_a`.`file_url` 
				  LEFT JOIN `date` 
					ON `date`.`client_id` = `customer`.`id` 
				WHERE   `info_q`.`status` = '3'
				  OR `info_q`.`status` = '4'
				  OR `info_q`.`status` = '5'
				  OR `info_q`.`status` = '6'
				GROUP BY `info_q`.`id`   
				  ";
				  
				  $result = $db->query($sql);
				  $view->result = $result;
						
		echo $view->run();
		return true;	
		
	}
	
	
	
	public function action_ax_confirm(){
		if(!$this->lib->filter->post('q_id')) {return false;}
		
		if(!$this->lib->filter->post('customer')) {return false;}
		
		if(!$this->lib->filter->post('alias')) {return false;}
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$part_en = 'fb-contest-';
		$part_tr = 'fb-yarisma-';
		$part_ru = 'fb-конкурс-';
		
		
		
		$alias = $this->lib->filter->post('alias');
		$alias_en = mb_strtolower($part_en.$alias, 'UTF-8');
		$alias_tr = mb_strtolower($part_tr.$alias, 'UTF-8');
		$alias_ru = mb_strtolower($part_ru.$alias, 'UTF-8');
		
		$file = TK_CUSTOM_PATH.'config/aliases.ini';
		$this->lib->ini->instance($file);
		
		if($this->lib->ini->section_exists($alias_en))	{
			echo '2';
			return false;
		}
		
		if($this->lib->ini->section_exists($alias_tr))	{
			echo '2';
			return false;
		}
		
		if($this->lib->ini->section_exists($alias_ru))	{
			echo '2';
			return false;
		}
		
		$items_en = array('language_prefix'=>'en', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$this->lib->filter->post('q_id'));
		$items_tr = array('language_prefix'=>'tr', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$this->lib->filter->post('q_id'));
		$items_ru = array('language_prefix'=>'ru', 'id_addon'=>'contest', 'action'=>'vote', 'params'=>'id/'.$this->lib->filter->post('q_id'));
		
		$alias_action_en =	$this->lib->ini->section_set($alias_en, $items_en);
		$alias_action_tr =	$this->lib->ini->section_set($alias_tr, $items_tr);
		$alias_action_ru =	$this->lib->ini->section_set($alias_ru, $items_ru);
		
		$this->lib->ini->file_save($file, $alias_action_en);
		$this->lib->ini->file_save($file, $alias_action_tr);
		$this->lib->ini->file_save($file, $alias_action_ru);
		
		$sql = "INSERT INTO `alias` SET
				`en` = '".$alias_en."',
				`tr` = '".$alias_tr."',
				`ru` = '".$alias_ru."'
				";
		
		$result = $db->query($sql);
		$alias_id = $db->insert_id($result);		
		
		$sql_q = "UPDATE 
				  `info_q` 
				SET
				  `alias_id` = '".$alias_id."',
				  `status` = '5' 
				WHERE `id` = '".$this->lib->filter->post('q_id')."'

";
		
		$result_q = $db->query($sql_q);
		
		
		$sql_c = "SELECT 
				  `customer`.`id`,
				  `customer`.`name`,
				  `customer`.`email`,
				  `info_q`.`id` AS `q_id`,
				  `info_q`.`alias_id`,
				  `info_q`.`text_en` AS `title`,
				  `info_q`.`status`,
				  `info_a`.`text_en` AS `review`,
				  `file_url`.`name` AS `image`,
				  `date`.`start_date`,
				  `date`.`start_time`,
				  (SELECT   COUNT(`id`) FROM `vote` WHERE `info_q_id`= `q_id`) AS `vote_num`,
				   `alias`.`".$lang."` AS `alias`		
				FROM
				  `customer` 
				  LEFT JOIN `customer_status` 
					ON `customer_status`.`customer_id` = `customer`.`id` 
				  LEFT JOIN `info_q` 
					ON `info_q`.`add_user_id` = `customer`.`id` 
				  LEFT JOIN `info_a` 
					ON FIND_IN_SET(
					  `info_a`.`id`,
					  `info_q`.`answer_ids`
					) 
				  LEFT JOIN `file_url` 
					ON `file_url`.`id` = `info_a`.`file_url` 
				  LEFT JOIN `date` 
					ON `date`.`client_id` = `customer`.`id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  		
				WHERE  `info_q`.`status` = '5'
				AND `info_q`.`id` = '".$this->lib->filter->post('q_id')."'		
				GROUP BY `info_q`.`id` ";
				
				
		$c_result = $db->query($sql_c);
		$row = $db->assoc($c_result);
		
		
		$view = $this->load_view('email/confirm');
		$view->row = $row;
		
			
		$html = $view->run();		
		$subject = $this->app->language('confirmation_contest_registration');
		$email = strtolower(trim($row['email']));
		
		$this->lib->addons->tours->sendmail($subject, $html, $email);	
		$this->lib->addons->tours->sendmail('Copy of '.$subject.' to '.$email, $html, 'misha818m@gmail.com');	
		
		echo '1';
		return true;
		
	}
	
	
	
		
	public function action_ax_edit_lang() {
		
		
		if(!$this->lib->filter->post('lang_id') OR !$this->lib->filter->post('edit_id')) {
			echo '0';
			return false;
		}
		
		if(!$this->lib->filter->post('translation')) {
			echo '2';
			return false;
		}
		
		$db = $this->lib->mysql;
		$sql = "Update `edit_lang` SET `".$this->lib->filter->post('lang_id')."` = '".$this->lib->filter->post('translation')."' WHERE `id` = '".$this->lib->filter->post('edit_id')."' ";
		$result = $db->query($sql);
		
		if(!$result) {
			echo '0';
			return false;
		}
		
		
		$text =  iconv(mb_detect_encoding($this->lib->filter->post('translation'), mb_detect_order(), true), "UTF-8", $this->lib->filter->post('translation'));
		

		$file = TK_CUSTOM_PATH.'languages/'.$this->lib->filter->post('lang_id').'.ini';
		$this->lib->ini->instance($file);
		
			
		$add_text =	$this->lib->ini->item_set($this->lib->filter->post('edit_id'), $text);
			
			$this->lib->ini->file_save($file, $add_text);
			
		
		
		
		
		
		
		echo '1';
		return true;
	
	}
	
	
	
	public function action_edit_lang() {
		
		
		if(!$this->lib->session->get('id', 'user')) {
			echo '0';
			return;
		}
		$this->app->set_template('edit_lang');
		$view = $this->load_view('edit_lang');
		
			
		
		if($this->lib->session->get('id', 'user') == '1') {
			$lang_id = 'ka';
			$view->lang_id = 'ka';
		}
		
		if($this->lib->session->get('id', 'user') == '2') {
			$lang_id = 'it';
			$view->lang_id = 'it';
		}
		
		if($this->lib->session->get('id', 'user') == '3') {
			$lang_id = 'de';
			$view->lang_id = 'de';
		}
		
		if($this->lib->session->get('id', 'user') == '4') {
			$lang_id = 'ar';
			$view->lang_id = 'ar';
		}
		
			$db = $this->lib->mysql;
			$sql = "SELECT* FROM `edit_lang` WHERE `".$lang_id."` = '' LIMIT 0,1";
			$result = $db->query($sql);	
			
			$view->result = $result;
			
		
		
		echo $view->run();
		return true;
	
	
	}
	
	
	public function action_testik() {
		

		
		$view = $this->load_view('email/mailing');
		// echo $view->run();
		// $db = $this->lib->mysql;
		
		// $sql = "SELECT `email` FROM `customer` WHERE `id` = '49' ";
		// $result = $db->query($sql);
		// $row = $db->assoc($result);
		$view->row = array('name'=> 'Izolda', 'q_id'=>'undefined', 'country_code'=>'211', 'id'=>''); 
		
		$subject = $this->app->language('confirmation_contest_registration');
		$email = 'gabyfred@mail.com';
		
		echo $html = $view->run();
		exit;
		
		
		
// prints "india","usa","uk"
// print $s;
		
		exit;
		// $file = TK_CUSTOM_PATH.'languages/edit_lang.ini';
		$file = TK_CUSTOM_PATH.'languages/tr.ini';
		$arr = parse_ini_file($file, true, INI_SCANNER_RAW);
		// $arr = (array)$arr;
		
		$i = 1;
		$val = '';
		
		$db = $this->lib->mysql;
		
		foreach($arr AS $key => $value) {
			
			$sql = "Update `edit_lang` SET `tr` = '".iconv(mb_detect_encoding($value, mb_detect_order(), true), "UTF-8", $value)."' where `id` = '".(string)$key."' ";
			$result = $db->query($sql);
			if(!$result) {
				echo '0';
				exit;
			}
					
			echo '("'.$key.'", "'.iconv(mb_detect_encoding($value, mb_detect_order(), true), "UTF-8", $value).'"),<br />';
			$i++;
		
			$val = $val."('".$key."', '".(string)$value."'),"; 
		
		}
		
		exit;
		$val = rtrim($val,',');
// echo $val;
		
		$sql = "insert into `edit_lang` (`id`,`en`) ".$val;
		
		$result = $db->query($sql);
		
		if($result) {
			echo '1';
		} else {
			echo '0';
		}
		

		
		// echo $val;
		// print_r($arr);
		exit;
		
		// $this->lib->addons->tours->sendmail($subject, $html, $email);	
		$this->lib->addons->tours->sendmail('Copy of '.$subject.' to '.$email, $html, 'misha818m@gmail.com');	
		
		echo '1';
	}	
	
	
	public function action_confirm(){
		$this->authorisation();
		if(!$this->lib->url->params('id')) {
			return false;
		}
		
		$arr = explode('_', $this->lib->url->params('id'));
		$customer_id = $arr['0'];
		$q_id = $arr['1'];
		
		
		$this->app->set_template('contest/confirm');
		$view = $this->load_view('contest/confirm');
		
		$db = $this->lib->mysql;
		
		$sql = "SELECT 
				  `customer`.`id`,
				  `customer`.`name`,
				  `customer`.`email`,
				  `customer_status`.`status`,
				  `info_q`.`id` AS `q_id`,
				  `info_q`.`alias_id`,
				  `info_q`.`text_en` AS `title`,
				  `info_a`.`text_en` AS `review`,
				  `file_url`.`name` AS `image`,
				  `date`.`start_date`,
				  `date`.`start_time` 
				FROM
				  `customer` 
				  LEFT JOIN `customer_status` 
					ON `customer_status`.`customer_id` = `customer`.`id` 
				  LEFT JOIN `info_q` 
					ON `info_q`.`add_user_id` = `customer`.`id` 
				  LEFT JOIN `info_a` 
					ON FIND_IN_SET(
					  `info_a`.`id`,
					  `info_q`.`answer_ids`
					) 
				  LEFT JOIN `file_url` 
					ON `file_url`.`id` = `info_a`.`file_url` 
				  LEFT JOIN `date` 
					ON `date`.`client_id` = `customer`.`id` 
					 WHERE `customer`.`id` = '".$customer_id."' 
							AND `info_q`.`id` = '".$q_id."'
							AND `info_q`.`status` = '4'
				-- where `customer_status`.`status` = '4'
				";
		$result = $db->query($sql);
		if(!$db->num_rows($result)>0) {
			$view->empty_result = 'Empty result';
		}
		
		$view->result = $result;
		
		echo $view->run();
		return true;
		
	}
	
	
	
	
	
	// Date And Time
	public function action_dateandtime(){
		echo $this->lib->session->get('username', 'user');
		echo	date("Y-m-d").'-'.date("h:i:sa");
		echo '<br />';
		echo date("d", strtotime('tomorrow'));
	}
	

	public function action_testmail(){
				if(date('m') == '01') {
			$month = $this->app->language('january');
		}
		
		if(date('m') == '02') {
			$month = $this->app->language('february');
		}
		if(date('m') == '03') {
			$month = $this->app->language('march');
		}
		if(date('m') == '04') {
			$month = $this->app->language('april');
		}
		if(date('m') == '05') {
			$month = $this->app->language('may');
		}
		if(date('m') == '06') {
			$month = $this->app->language('june');
		}
		if(date('m') == '07') {
			$month = $this->app->language('july');
		}
		if(date('m') == '08') {
			$month = $this->app->language('august');
		}
		if(date('m') == '09') {
			$month = $this->app->language('september');
		}
		if(date('m') == '10') {
			$month = $this->app->language('october');
		}
		
		if(date('m') == '11') {
			$month = $this->app->language('november');
		}
		
		if(date('m') == '12') {
			$month = $this->app->language('december');
		}
		
			
			
			$date = '<span  style="color: black; font-size: 100%; text-align: left">
				'.$month.' '.date('d', strtotime('tomorrow')).', '.date('Y').' 11:11 AM <span style="color: black; font-size: 105%; display: inline;" title="'.$this->app->language('GST').'">GST</span>
				
			</span>';
				
		
		
		$html = '<html xmlns="http://www.w3.org/1999/xhtml"><head>
							<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
							<title>Untitled Document</title>

							</head>
							<body>

							<div style="width:100%; z-index:5" align="center">

							<table width="600" border="0" cellspacing="0" cellpadding="0">
							  <tbody><tr>
								<td align="left" valign="top" style="background-color:#ff6c00;" bgcolor="#ff6c00;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
								  <tbody><tr>

									<td width="13" align="left" valign="top">&nbsp;</td>
									<td width="465" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
									  <tbody><tr>
										<td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="10">
										  <tbody><tr>
											
										  </tr>
										</tbody></table></td>
									  </tr>
									  <tr>
										<td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										  <tbody><tr>
											
										  </tr>
										  <tr>
												<tr width="100">&nbsp;</tr>
											<td align="left" valign="top" bgcolor="white"><table width="100%" border="0" cellspacing="0" cellpadding="0">
											  <tbody>
												<tr width="50">&nbsp;</tr>
											  <tr>
												<td width="50">&nbsp;</td>
												<td width="540" align="left" valign="top" style="color:black; font-size:12px; font-family:Arial, Helvetica, sans-serif;">
												
											  
												  <br>
												  <img src="'.$this->app->theme_url().'images/small/logo.png" width="40%" align="left" style="margin-right:10px;"> <div style="font-size:24px; color: #4caf50"><b><br /> '.$this->app->language('tbilisi_free_tours').'</b></div><br />'.$this->app->language('dear').'  !<br /><br /><br />'.$this->app->language('thanks_for_attending').' '.$this->app->language('free_tour_in_tbilisi').'<br />'.$this->app->language('we_hope_you_enjoyed_time_with_us').' 
												   <br /> 
												   <br>' 
													.$this->app->language('share_experience').'
												   <br>' 
													.$this->app->language('important_opinion').'
												   <br /> 
												   <br /> 
												   <br /> 
												   <br />'. 
													$this->app->language('do_not_hesitate').
												   '<br>'.$this->app->language('know_about_us').
												   '<br>  
												   <br>'.$this->app->language('tripadvisor_rating').'<br>  
												   <br>


							<a style="text-decoration: none;" target="_blank" href="https://www.tripadvisor.com/UserReviewEdit-g294195-d11717070-Tbilisi_Free_Tours-Tbilisi.html">
								<img  src="'.$this->app->theme_url().'images/small/tripadvisor.png"/>
							</a>
																		  
												
												 <br />
												 <br />
												
												
												<td width="50">&nbsp;</td>
											  </tr>
											</tbody>
											
											</table></td>
										  </tr>
										  <tr>
										  </tr>
										</tbody></table>
										  <table width="100%" border="0" cellspacing="0" cellpadding="0">
											<tbody><tr>

											  <td align="left" valign="top">&nbsp;</td>
											</tr>
											<tr>
											  <td align="left" valign="top"><div style="margin-bottom: 6px; font-size:11px; color:#000000; font-family:Arial, Helvetica, sans-serif;"> <b>'.$this->app->language('address').' </b><br>
												'.$this->app->language('address_1').' <br>
												'.$this->app->language('address_2').' <br>
												
												 (995) 595 91-69-69 </div>
												
												</td>
												<tr>
												<td>
												 <table width="100%" border="0" cellspacing="0" cellpadding="0">
												  <tr>
												 <td width="13%"><b>
												 <a  target="_blank" href="https://www.facebook.com/tbilisifreetours">
													<img src="'.$this->app->theme_url().'images/small/facebook.png" alt="" width="30" height="29"></a> <img src="'.$this->app->theme_url().'images/small/viber1.png" alt="" width="30" height="29"> <img src="'.$this->app->theme_url().'images/small/watsapp3.png" alt="" width="30" height="29"></b></td>
										   </tr>
												</table></td>

										   </tr>
										   </tr>
											<tr>
											<tr>
											  <td align="left" valign="top"><div style="font-size:11px; color:#000000; font-family:Arial, Helvetica, sans-serif;"> 
											   <b>'.$this->lib->addons->sys->copyright().'</b><br>
												</td>
											</tr>
											<tr>
											  <td align="left" valign="top" >&nbsp;</td>
											</tr>
										  </tbody></table>
										  </td>
									  </tr>
									</tbody></table></td>

									<td width="13" align="left" valign="top">&nbsp;</td>
								  </tr>
								</tbody></table></td>
							  </tr>
							</tbody></table>

							</div>


						</body></html>';
				


		
	echo $html;
	}

	
	
	
	
	
	public function action_ax_add_review(){
		$this->authorisation();
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
			
		
			if (!$this->lib->filter->post('text')) {
				echo '2';
				return false;			
			}
			
			if (!$this->lib->filter->post('visitdate')) {
				echo '3';
				return false;			
			}
			if (!$this->lib->filter->post('name')) {
				echo '4';
				return false;			
			}
			if (!$this->lib->filter->post('language')) {
				echo '5';
				return false;			
			}
		
			
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
		  	$sql = "INSERT INTO `review`
					SET
						 `text` = '".$this->lib->filter->post('text')."',
						 `date` = '".$this->lib->filter->post('visitdate')."',
						 `name` = '".$this->lib->filter->post('name')."',
						 `language_id` = '".$this->lib->filter->post('language')."',
						 `status` = 1

					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
			echo '1';
			return true;
		
	}
		
	public function action_review(){
		$this->authorisation();
		
			
			$this->app->set_template('add_review');
			$view = $this->load_view('review/review');
		
			
			
			
			$WHERE = '';
			if ($this->lib->filter->post('language')) {
				$WHERE = 	" `language_id` = '".$this->lib->filter->post('language')." ";
			}
			
		
			
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
			
			
			
		  	$sql = "SELECT
					  `id`,
					  `text`,
					  `date`,
					  `name`,
					  `language_id`,
					  `status`
					FROM `review`
					".$WHERE."
					ORDER BY `date` ASC
					LIMIT 0, 10;
					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
			if($db->num_rows($result) > 0) {
				$view->result = $result; 		
			} else {
				$view->none = 'none'; 		
			}
				
			
		echo $view->run();
		return true;
		
	}
	
	
	public function action_ax_review(){
		$this->authorisation();
		
		
			$WHERE = '';
			if ($this->lib->filter->post('language')) {
				$WHERE = 	" `language_id` = '".$this->lib->filter->post('language')." ";
			}
			
		
		
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
		   	$sql = "SELECT
					  `id`,
					  `text`,
					  `date`,
					  `name`,
					  `language_id`,
					  `status`
					FROM `review`
					".$WHERE."
					ORDER BY `date` DESC
					LIMIT 0, 10;
					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
$data = '			
			<table id="myTable" class="display" cellspacing="0" width="100%" >
			<thead style="">
				<tr>
					<td>'.$this->app->language('id').'</td>	
					<td>'.$this->app->language('date').'</td>	
					<td>'.$this->app->language('review').'</td>	
					<td>'.$this->app->language('name').'</td>	
					<td>'.$this->app->language('language').'</td>	
					<td>'.$this->app->language('status').'</td>	
					<td>'.$this->app->language('edit').'</td>	
				</tr>
			</thead>
			<tbody >';


		while($row = $db->assoc($result)) {
			
		$data = $data.'		<tr  >
					<td>'.$row['id'].'</td>	
					<td>'.$row['date'].'</td>	
					<td>'.$row['text'].'</td>	
					<td>'.$row['name'].'</td>	
					<td>'.$row['language_id'].'</td>	
					<td>'.$row['status'].'</td>	
					<td>
					<a target="_blank" href="'.$this->lib->url->url('sysadmin', 'edit_review', array('id'=>$row['id']), true).'" >Edit</a></td>	
					
				</tr>';


		}


		$data = $data.'	
			</tbody>
		</table>';

	

			
			
		echo $data;			
		return true;
		
	}
	
	
	
	
	public function action_ax_add_language(){
		
		
		if(!$this->lib->session->get('id', 'user')) {
			echo '0';
			return;
		}
		
		
		if($this->app->request_method() != 'POST') {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('id_lang')) {
			echo '3';
			return false;			
		}
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		$action_lang = 'en';
		$target_lang = 'en';
			
		
		$text = iconv(mb_detect_encoding($this->lib->filter->post('text'), mb_detect_order(), true), "UTF-8", $this->lib->filter->post('text'));


		$file = TK_CUSTOM_PATH.'languages/'.$action_lang.'.ini';
		$this->lib->ini->instance($file);
		
			
		$item_exists =	$this->lib->ini->item_exists($this->lib->filter->post('id_lang'));
		// var_dump($item_exists); exit;
		
		if($item_exists) {
			
			echo '4';
			return false;
		
		} else {

			$add_text =	$this->lib->ini->item_set($this->lib->filter->post('id_lang'), $text);
			
		}
		
		
		
			
		$this->lib->ini->file_save($file, $add_text);
			
		
		
		$db = $this->lib->mysql;
		$sql = "INSERT INTO `edit_lang` SET `id` = '".$this->lib->filter->post('id_lang')."', `en` = '".$this->lib->filter->post('text')."'   ";
		$result = $db->query($sql);
		
		if (!$result) {
			echo '10';
			return false;
		}
		
		echo '1';
		return true;
		
	}
	
	
	public function action_ax_edit_language(){
		
		
		if(!$this->lib->session->get('id', 'user')) {
			echo '0';
			return;
		}
		
		
		if($this->app->request_method() != 'POST') {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('id_lang') OR !$this->lib->filter->post('action_lang')) {
			echo '0';
			return false;			
		}
			
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		$text = iconv(mb_detect_encoding($this->lib->filter->post('text'), mb_detect_order(), true), "UTF-8", $this->lib->filter->post('text'));


		$file = TK_CUSTOM_PATH.'languages/'.$this->lib->filter->post('action_lang').'.ini';
		$this->lib->ini->instance($file);
		
			
		$item_exists =	$this->lib->ini->item_exists($this->lib->filter->post('id_lang'));
		// var_dump($item_exists); exit;
		
		if($item_exists) {
			
			$add_text =	$this->lib->ini->item_delete($this->lib->filter->post('id_lang'));
			$add_text =	$this->lib->ini->item_set($this->lib->filter->post('id_lang'), $text);
		
		
		} else {

			$add_text =	$this->lib->ini->item_set($this->lib->filter->post('id_lang'), $text);
			
		}
		
		
		
			
		$this->lib->ini->file_save($file, $add_text);
			
		
		
		$db = $this->lib->mysql;
		$sql = "UPDATE `edit_lang` SET `".$this->lib->filter->post('action_lang')."` = '".$this->lib->filter->post('text')."' where `id` = '".$this->lib->filter->post('id_lang')."' ";
		$result = $db->query($sql);
		
		if (!$result) {
			echo '0';
			return false;
		}
		
		echo '1';
		return true;
		
	}
	
	
	
	public function action_ax_get_lang(){

		// $this->authorisation();
		
		if(!$this->lib->session->get('id', 'user')) {
			echo '0';
			return;
		}
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
			
		if (!$this->lib->filter->post('choose_lang')) {
			echo '0';
			return false;			
		}
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		$view = $this->load_view('ax_languages');
		
		$db = $this->lib->mysql;
		
		$language = $this->lib->filter->post('choose_lang');
		$text = $this->lib->filter->post('text');
		
		$sql = "SELECT `id`, `en`,`".$language."` FROM `edit_lang` WHERE `id` LIKE '%".$text."%' OR `en` LIKE '%".$text."%' OR`".$language."` LIKE '%".$text."%' ";
		$result = $db->query($sql);
		
		$view->result = $result;
		$view->target_language = $language;
		$html = $view->run();	
		
		
		echo $html;
		return true;
			

	}
	
	
	// Languages 
	public function action_languages(){
		
		$this->authorisation();
		
		if(!$this->lib->session->get('id', 'user')) {
			echo '0';
			return;
		}
		
		$this->app->set_template('languages');
		$view = $this->load_view('languages');
					
		echo $view->run();
		return true;
		
	}
	
	
	// Upload files for a certain event 
	public function action_upload_event_file(){
		
		$this->authorisation();
		
		$this->app->set_template('upload_event_file');
		$view = $this->load_view('upload_event_file');
					
		echo $view->run();
		return true;
		
	}
	
	
	function action_ax_get_event(){
		
		if (!$this->lib->filter->post('visitdate')){
			echo '2';
			return false;
		}
		
		
		
		$and = '';
		if ($this->lib->filter->post('tour')){
			$and = ' and `event`.`type_id` = "'.$this->lib->filter->post('tour').'"';
		}
		
		
		

	
		$db = $this->lib->mysql;
		
		$sql = "SELECT 
				  `event`.`id`,
				  `event`.`organisers` AS `guide`,
				  `event_type`.`name` AS `event_type`,
				  `user`.`firstname_en` AS `organisers`,
				  `event`.`date`,
				  `event`.`status`
				FROM `event`
				LEFT JOIN `event_type` ON `event_type`.`id` = `event`.`type_id`
				LEFT JOIN `user` ON FIND_IN_SET(`user`.`id`, `event`.`organisers`)
				WHERE `date` = '".$this->lib->filter->post('visitdate')."'
				".$and."
				";
				
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}		
		
		
		
		if ($db->num_rows($result)==0) {
			echo '0';
			return false;
		}		
			
		
		$html = '';
		while($row = $db->assoc($result)) {
		$guide = $row['guide'];
	
			if($row['id'] == $this->lib->filter->post('event_id')) {
				$checked = 'checked="checked"';
			} else {
				$checked = '';
			}
	
			$html = $html.'<input data-role="none" type="radio"  name="event"  value="'.$row['id'].'"  '.$checked.'>'.$this->app->language($row['event_type']).' By <b>'.$row['organisers'].'</b><br />';

		}
	
	
		echo $html;	
		
	}
	
	// Insert/Update action
	public function action_ax_edit_gallery(){
		
		
		if (!$this->lib->filter->post('event_cross_id')) {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('file_url_id')) {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('old_order')) {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('order')) {
			echo '2';
			return false;
		}
		
		if (!$this->lib->filter->post('description_modal')) {
			echo '3';
			return false;
		}
		
		$db = $this->lib->mysql;
		
		$sql_des = "
					SELECT 	`description` FROM `file_url` 
					WHERE 	`description` = '".$this->lib->filter->post('description_modal')."' 
					AND    	`id` <> '".$this->lib->filter->post('file_url_id')."'
					AND 	`status` = '1'	
					";
					
		$reslut_des = $db->query($sql_des);
		if($db->num_rows($reslut_des)>0) {
			echo '4';
			return false;
		}
		
		
		$width = $this->lib->filter->post('width');
		$left = $this->lib->filter->post('left');
		$top = $this->lib->filter->post('top');
		
		
		
		
		// Edit Image part
		
		$sql_check = "SELECT* FROM `image_possitioning` WHERE `image_possitioning`.`file_url_id` = '".$this->lib->filter->post('file_url_id')."'";
		$result_check = $db->query($sql_check);
		if($db->num_rows($result_check)>0) {
			$sql_add_edit = "Update `image_possitioning` SET
										`width`= '".$width."',
										`left` = '".$left."',
										`top`  = '".$top."'
							WHERE `image_possitioning`.`file_url_id` = '".$this->lib->filter->post('file_url_id')."'
			";
			
				
		} else {
			$sql_add_edit = "INSERT INTO `image_possitioning` SET
										`width`= '".$width."',
										`left` = '".$left."',
										`top`  = '".$top."',
										`file_url_id` = '".$this->lib->filter->post('file_url_id')."'
			";
		}	

			$result_add_edit = $db->query($sql_add_edit);
			if(!$result_add_edit) {
				echo '0';
				return false;
			}	
		
		
		
		// Description and Ordering part	
		
		$sql_file_url = "UPDATE `file_url` SET  `description` = '".$this->lib->filter->post('description_modal')."' WHERE `id` = '".$this->lib->filter->post('file_url_id')."';";
		$result_file_url = $db->query($sql_file_url);
		if(!$result_file_url) {
			echo '0';
			return false;
		}
		
		if($this->lib->filter->post('old_order') !== $this->lib->filter->post('order')) {
			
			$sql_event_cross = 	"SELECT * FROM `event_cross` WHERE `id` = '".$this->lib->filter->post('event_cross_id')."' ";
			$result_event_cross = $db->query($sql_event_cross);
			$row_event_cross = $db->assoc($result_event_cross);
			$file_url_ids = rtrim($row_event_cross['file_url_ids'],',');
			
			
			
			$file_url_ids = str_replace($this->lib->filter->post('file_url_id').','," ",$file_url_ids);
			$arr = explode(',',$file_url_ids);
			
			
			
			
			// echo $row_event_cross['file_url_ids'];
			// echo '<br />';
			// echo '<br />';
			
			
			
			
			
			// print_r($file_url_ids);
			// echo '<br />';
			// echo '<br />';
				
			// var_dump($i);
			// var_dump((int)$this->lib->filter->post('order'));
			// exit;
			
			$i = 1;
			$o = (int)$this->lib->filter->post('order');
			$final_order = '';
			foreach	($arr as $val) {

				if($val !== '') {
					
					if($i == $o) {
						
						$final_order = $final_order.$this->lib->filter->post('file_url_id').','.trim($val).',';
						
					} else {
						
						if($val !== $this->lib->filter->post('file_url_id')) {

							$final_order = $final_order.trim($val).',';
						
						}
					}
				
				} 
				
				$i++;	
						
			}	
			
			// echo '<br />';
			// echo '<br />';
			// echo $final_order.'-----finale';
			// echo '<br />';
			// exit;
			
			
			// echo $new_order;
			// return;
			 // // $new_order = $new_order.$row_event_cross['file_url_ids'];
			
			
			$sql_update_order = "	UPDATE `event_cross` SET `file_url_ids` = '".$final_order."'
									WHERE `id` = '".$this->lib->filter->post('event_cross_id')."';
								";
			$result_update_order = $db->query($sql_update_order);
			if(!$result_update_order) {
				echo '0';
				return false;
			}	
				
			// echo $final_order;
			echo '1';
			return true;	
				
			
		}
		
		
		if($this->lib->filter->post('status') !== $this->lib->filter->post('old_status')) {
			
			$status = $this->lib->filter->post('status');
			
			$sql_active_deactive = "	UPDATE `file_url` SET `status` = '".$status."'
									WHERE `id` = '".$this->lib->filter->post('file_url_id')."';
								";
			$result_active_deactive = $db->query($sql_active_deactive);
			if(!$result_active_deactive) {
				echo '0';
				return false;
			}	
				
			// echo $final_order;
			
		}
		
		
		echo '1';
		return true;
	
	}
	
	public function action_ax_edit_gallery_file(){
		
		if (!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		
		
		// Arr['0'] ----> event_cross.ID
		// Arr['1'] ----> file_url.ID
		// Arr['2'] ----> ORDER
		// Arr['3'] ----> file_url.TYPE_ID
		
		$arr = explode('_', $this->lib->url->params('id'));
		
		$db = $this->lib->mysql;
		
		$sql = "
			SELECT 
			  `event_cross`.`file_url_ids`,
			  `file_url`.`name`,
			  `file_url`.`description`,
			  `file_url`.`type_id`,
			  `file_url`.`status`,
			  `image_possitioning`.`width`,
			  `image_possitioning`.`left`,
			  `image_possitioning`.`top` 
			FROM
			  `event_cross` 
			  LEFT JOIN `file_url` 
				ON FIND_IN_SET(
				  `file_url`.`id`,
				  `event_cross`.`file_url_ids`
				)
			LEFT JOIN `image_possitioning` 
				ON `image_possitioning`.`file_url_id` = '".$arr['1']."' 	
			WHERE `file_url`.`id` = '".$arr['1']."'
			AND `event_cross`.`id` = '".$arr['0']."'
			AND `file_url`.`type_id` = '".$arr['3']."'

		";
		
		$result = $db->query($sql);
		$row = $db->assoc($result);
		
		// $this->authorisation();
		// $type = NULL;

		// echo $row['width'].'asa'; exit;
		
		$file_html = '';
		if($row['type_id'] == '1'){
			$file_html = '
							<div class="middle" style="border: 1px solid black;
								
							">
								<img class="edit_img" src="'.$this->app->app_url().'gallery/'.$row['name'].'" 
								style="					
															width: '.$row['width'].'%;
															left: '.$row['left'].'%;
															top: '.$row['top'].'%;
															"
								/>
							</div>
						';
		} 
				
				
				
				
				
	 	$sql_find_imgs = "
						SELECT 
						  GROUP_CONCAT(`file_url`.`id` SEPARATOR ', ') AS `unique_type` 
						FROM
						`event_cross` 
						LEFT JOIN `file_url` 
							ON FIND_IN_SET(
							  `file_url`.`id`,
							  `event_cross`.`file_url_ids`
							) 
						
						WHERE `event_cross`.`id` = '".$arr['0']."' 
						  AND `file_url`.`type_id` = '1' 
						  -- AND `file_url`.`status` = '1' 
						  ";		
		$result_find_imgs = $db->query($sql_find_imgs);
		
		$img_type = '';
		$mix_type = '';
		$row_find_imgs = $db->assoc($result_find_imgs);
		
		
		
		$arr1 = explode(',', $row_find_imgs['unique_type']);	
			
		
		// print_r($arr1);
		// echo '<br />';	
				
		
				
				
		// $file_url_ids = rtrim($row['file_url_ids'],',');		
		// $arr_order = explode(',', $arr1);
		
		$order_html = '<select name="order" id="order">
										<option value="" >Ordering</option>';
		foreach($arr1 AS $key =>$value ) {
			
			$ord = $key+1;
			
			if($arr['2'] == $ord) {
				$selected = ' selected ';
			} else {
				$selected = ' ';
			}
			
			$order_html = $order_html.'<option value="'.$ord.'" '.$selected.' >'.$ord.'</option>';
		
		}
		
		$val_0 = '';
		$val_1 = '';
		
		if($row['status'] == '1') {
			$val_1 = 'checked';
		} else {
			$val_0 = 'checked';
		}
		
		
		$order_html = $order_html.'</select>';
			
			
		$html = '

			  <div class="modal"  style="display:none; max-width: 80%; height: 750px;">
				
				<div style="">
					<h3 style="text-alighn: center; color:#4caf50">'.$this->app->language('edit').'</h3>
				</div>
				<form id="data" method="post" enctype="multipart/form-data">
					
					<input type="hidden" name="event_cross_id" id="event_cross_id" value="'.$arr['0'].'"   />
					<input type="hidden" name="file_url_id" id="file_url_id" value="'.$arr['1'].'"   />
					<input type="hidden" name="old_order" id="old_order" value="'.$arr['2'].'" />
					<input type="hidden" name="old_status" id="old_order" value="'.$row['status'].'" />
					
					Active<input type="radio" name="status" '.$val_1.' value="1" />
					Passive<input type="radio" name="status" '.$val_0.' value="" />

					'.$order_html.'		
					
					
					<input type="text" name="description_modal" id="description_modal"  value="'.$row['description'].'" placeholder="'.$this->app->language('description').'" />
					
					
					Width <input  type="number" step="1" name="width" value="'.$row['width'].'" id="width" placeholder="width" />
					Left <input  type="number"  step="1" name="left" value="'.$row['left'].'" id="left" placeholder="left" />
					Top <input  type="number" 	step="1" name="top" value="'.$row['top'].'" id="top" placeholder="top" />
					
				</form>
					'.$file_html.'

					<input type="submit" class="submit_modal" />


			  </div>';	 
		
		echo $html;
		return true;
		
		
		
	}
	
	public function action_ax_show_event_files(){
		
		if (!$this->lib->filter->post('event_id')){
			echo '0';
			// return false;
		}
		
		$view = $this->load_view('get_event');
		
		$db = $this->lib->mysql;
		
		
	 	$sql = "
			SELECT 
			  `event`.`organisers`,
			  `file_url`.`id`,
			  `file_url`.`name`,
			  `file_url`.`description`,
			  `file_url`.`type_id`, 
			  `event_cross`.`id` AS `ec_id`,
			  `event_cross`.`file_url_ids`,
			  `file_url`.`status`,
			  `image_possitioning`.`width`,
			  `image_possitioning`.`left`,
			  `image_possitioning`.`top` 		
			FROM
			  `event_cross` 
			  LEFT JOIN `file_url` 
				ON FIND_IN_SET(
				  `file_url`.`id`,
				  `event_cross`.`file_url_ids`
				)
			  LEFT JOIN `event` ON `event`.`id` = `event_cross`.`event_id`
			  LEFT JOIN `image_possitioning` ON `image_possitioning`.`file_url_id` = `file_url`.`id` 
			WHERE `event_cross`.`event_id` = '".$this->lib->filter->post('event_id')."'
			ORDER BY `file_url`.`id` ASC 
		";

		$result = $db->query($sql);
		
		$organisers = '';
		$files = '';
		$check = '';
		$i = 1;
		while($row = $db->assoc($result)) {
			
			if($i == 1){
				$organisers = $row['organisers'];
			}
			
			if($row['type_id'] == '1') {
				
				if($row['status'] == '0'){
					$grayscale = '-webkit-filter: grayscale(100%); filter: grayscale(100%);';
				} else {
					$grayscale = '';
				}
				// $files = $files.'<div class="col-md-2" style="" value="'.$row['ec_id'].'_'.$row['id'].'_'.$i.'_'.$row['type_id'].'">
									// <img class="edit_file" src="'.$this->app->app_url().'gallery/'.$row['name'].'" width="250px" height="250px" style="display: block; padding: 10px; '.$grayscale.'"/>
								// </div>';
								
				$files = $files.'<div class="middle" style="'.$grayscale.'" value="'.$row['ec_id'].'_'.$row['id'].'_'.$i.'_'.$row['type_id'].'">
									<img class="edit_file" style="
											width: '.$row['width'].'%;
											left: '.$row['left'].'%;
											top: '.$row['top'].'%;
									
									" src="'.$this->app->app_url().'gallery/'.$row['name'].'" />
								</div>';				
								
			}
			
			if($files !== '' and $row['type_id'] == '3' and $check == ''){
				$files = $files.'</div><div tyle="position: relative;" >';
				$check = '1';
			}
			
			if($row['type_id'] == '3') {
				$files = $files.'<iframe width="320" height="245" src="https://www.youtube.com/embed/'.$row['name'].'"></iframe>';
				
			}
			
			$i++;
			
		}
			
			
		$view->organisers = $organisers;	
		$html = $view->run();	
		echo $html.'<div >'.$files.'</div>';
		return true;
		
	}
	
	
	public function action_ax_upload_event_file(){
		

	  	$file_type = NULL;
	  	$y_link = NULL;
		$img_id = '';
		$link_id = '';
		
		// $file_type --> 1 == image
		// $file_type --> 3 == youtube link
		
		

		if ($this->lib->filter->post('event')=='undefined'){
			echo '2';
			return false;
		}
		
		$db = $this->lib->mysql;
		
		// Check is there a row with event id and guide id in event_cross table 	
		$sql_check = "
			SELECT `organisers` 
			FROM `event` 
			WHERE `id` = '".$this->lib->filter->post('event')."'
		";
		
		$result_check = $db->query($sql_check);
		// $row_check = $db->assoc($result_check);
		
		
		
		$row_check = $db->assoc($result_check);
		
		// echo $row_check['organisers'].'---'; 
		
		if($row_check['organisers']) {
			$have_gude = '1';
		}else {
			$have_gude = '0';
		}
			
		// echo 	$have_gude;
		
		// exit;
			
		if (!$this->lib->filter->post('guide')){
			echo '3';
			return false;
		}
		
		
		if (!$this->lib->filter->post('description')){
			echo '4';
			return false;			
		}
		
		
		
		if(!$_FILES AND !$this->lib->filter->post('youtube_link')) {
			echo '5';
			return false;
		}

		
		// Add organiser/organisers into db `event` 
		if($row_check['organisers'] !== $this->lib->filter->post('event')){
			$sql_organiser = "
								Update `event` SET 
										`organisers` = 	'".$this->lib->filter->post('guide')."'
								WHERE 	`id` = '".$this->lib->filter->post('event')."'	
			";
			$result = $db->query($sql_organiser);
		}
		
		
		if ($this->lib->filter->post('youtube_link')){
			
			$y_link = trim($this->lib->filter->post('youtube_link'));
			$arr_y = explode('?v=', $y_link);
			if(count($arr_y)<2){
				echo '6';
				return false;
			}
		
		
			// insert
			$sql_file = "
						INSERT INTO `file_url` SET
							`name` = '".$y_link."',
							`description` = '".$this->lib->filter->post('description')."',
							`type_id` = '3',
							`status` = '1'
						";
			$result_file = $db->query($sql_file);
			$link_id = $db->insert_id($result_file);	
			
		
		
		}
		
		
		if($_FILES) {
				
			$path = TK_CUSTOM_PATH.'gallery';	
			$name = $this->lib->file->uname();

			

			
			
			
			$detectedType = $_FILES['my-file']['name'];
			$fArr = explode('.', $detectedType);
			$type = $fArr['1'];
			$filename = $name.'.'.$fArr['1'];
					
					
			$upload = $this->lib->file->upload($path, 'my-file', $filename);
					
					
			$sql_img = "
						INSERT INTO `file_url` SET
							`name` = '".$filename."',
							`description` = '".$this->lib->filter->post('description')."',
							`type_id` = '1',
							`status` = '1'
						";
			$result_img = $db->query($sql_img);
			$img_id = $db->insert_id($result_img);	

		}
		
			
		if($img_id == '' AND $link_id == '') {
			$file_url_ids = '';
		} 

		if($img_id AND $link_id) {
			$file_url_ids = $img_id.','.$link_id.',';
		} 

		if($img_id AND $link_id == '') {
			$file_url_ids = $img_id.',';
		} 

		if($img_id == '' AND $link_id) {
			$file_url_ids = $link_id.',';
		} 

		
			
			
		
		$sql_event_cross = "SELECT* FROM `event_cross` WHERE `event_id` = '".$this->lib->filter->post('event')."'";
		$result_event_cross = $db->query($sql_event_cross);
		$row_event_cross = $db->assoc($result_event_cross);
		
		
		
		// Insert OR Update event_cross tabel
		if(!$row_event_cross['file_url_ids']) {
			//insert into event_cross
			$sql_ec = "
						INSERT INTO `event_cross` SET
							`event_id` = '".$this->lib->filter->post('event')."',
							`file_url_ids`	= '".$file_url_ids."'
			";
		} else {
			// update
			
			$file_url_ids = $row_event_cross['file_url_ids'].$file_url_ids;
			$sql_ec = "
						UPDATE `event_cross` SET
							`file_url_ids`	= '".$file_url_ids."'
						WHERE `event_id` = 	'".$this->lib->filter->post('event')."'
			";
		}
		
		$result_ec = $db->query($sql_ec);
		if(!$result_ec) {
			echo '0';
			return false;
		}
		
		echo '1';
		return true;
		
	


	}
	
	// Tour Reminder
	public function action_ax_tour_reminder(){
		$this->authorisation();
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
			if (!$this->lib->filter->post('remind')) {
				echo '0';
				return false;			
			}
			
			if (!$this->lib->filter->post('event_id')) {
				echo '0';
				return false;			
			}
			
			
			if ($this->lib->filter->post('remind') == 'all') {
				$where = "WHERE `event`.`date` = SUBSTRING(CONVERT_TZ(now(),'+00:00','+10:00'), 1, 10) + INTERVAL 1 DAY";
			} else {
				$where = "WHERE `event`.`date` = SUBSTRING(CONVERT_TZ(now(),'+00:00','+10:00'), 1, 10) + INTERVAL 1 DAY AND `customer`.`id` = '".$this->lib->filter->post('remind')."' ";
			}
				
			$view = $this->load_view('email/reminder');;
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
			$sql = "SELECT
					  `customer`.`id` ,
					  `customer`.`name`,
					  `customer`.`email`,
					  `customer_status`.`status` AS `customer_status`,
					  `participant_number`.`number`,   
					  `country`.`id` AS `country_id`,					  
					  `country`.`country_code`,					  
					  `country`.`country_name` AS `country`,
					  `event_type`.`id` AS `event_type_id`,
					  `event_type`.`name` AS `event_name`,
					  `event`.`id` AS `event_id`,	
					  `event`.`date`,
					  `event`.`status`
					FROM `event`
					LEFT JOIN `event_type` 
					ON `event`.`type_id` = `event_type`.`id`
					LEFT JOIN `customer`
					ON FIND_IN_SET(`customer`.`id`, `event`.`participant_ids`)
					LEFT JOIN `country` ON `country`.`id` = `customer`.`country_id`
					LEFT JOIN `participant_number`
										ON `participant_number`.`customer_id` = `customer`.`id` 
										AND `participant_number`.`event_id` = `event`.`id`
					LEFT JOIN `customer_status` ON `customer_status`.`customer_id` = `customer`.`id` 
												AND `customer_status`.`event_id` = `event`.`id`

					".$where."
					";

			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}

		if(date('m') == '01') {
			$month = $this->app->language('january');
		}
		
		if(date('m') == '02') {
			$month = $this->app->language('february');
		}
		if(date('m') == '03') {
			$month = $this->app->language('march');
		}
		if(date('m') == '04') {
			$month = $this->app->language('april');
		}
		if(date('m') == '05') {
			$month = $this->app->language('may');
		}
		if(date('m') == '06') {
			$month = $this->app->language('june');
		}
		if(date('m') == '07') {
			$month = $this->app->language('july');
		}
		if(date('m') == '08') {
			$month = $this->app->language('august');
		}
		if(date('m') == '09') {
			$month = $this->app->language('september');
		}
		if(date('m') == '10') {
			$month = $this->app->language('october');
		}
		
		if(date('m') == '11') {
			$month = $this->app->language('november');
		}
		
		if(date('m') == '12') {
			$month = $this->app->language('december');
		}
		
			$row = $db->assoc($result);
			
			
			if ($row['country_id'] == NULL) {
				$this->app->set_language($this->app->language());
			} else {
				
				$this->lib->addons->sysadmin->set_client_language($row['country_id']);	
			}
		
				
			
			
			
			
			
			$tour_time = $date = $this->lib->addons->sys->define_date_time(NULL, $this->define_tour_time($row['event_type_id'])); 

			
			
			$date = '<span  style="color: black; font-size: 100%; text-align: left">
				'.$month.' '.date('d', strtotime('tomorrow')).', '.date('Y').' '.$tour_time['time'].' <span style="color: black; font-size: 105%; display: inline;" title="'.$this->app->language('GST').'">GST</span>
				
			</span>';
				
			$view->date = $date;	
			$view->tour_time = $tour_time['time'];	
			$view->row = $row;	
				
					
					
					
				
				if ($this->lib->filter->post($row['id'])) {
					$name = $this->lib->filter->post($row['id']);			
				} else {
					$name = $row['name']; 			
				}
					
				$subject = $this->app->language('reminder_subject');;		
				
				
				
				
				$html = $view->run();

				// echo $html; exit;
				
				$this->lib->addons->tours->sendmail($subject, $html, $row['email']);
				
				// Copy of email for sender
				$subject = "Copy of email for ".$row['email'];
				$this->lib->addons->tours->sendmail($subject, $html, 'misha818m@gmail.com');
				
				
				$html = ' ';
				
			 	$sql_CS = "SELECT 
						  `id`,
						  `event_id`,
						  `customer_id`,
						  `status`
						FROM `customer_status`
						WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('remind')."'";
						
				if ($db->num_rows($db->query($sql_CS)) > 0 ) {
					$sql = "UPDATE `customer_status` SET  `status` = '1' WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('remind')."'";
				} else {
					$sql = "INSERT INTO `customer_status` (`event_id`, `customer_id`, `status`) VALUES ('".$this->lib->filter->post('event_id')."', '".$this->lib->filter->post('remind')."', '1')";
				}	

				$result = $db->query($sql);

				if (!$result) {
					echo '0';
					return false;
				}				
			
			
	
			
			
			
			echo	'1';
			return true;
	}
	
	
	public function action_mailing(){
		
		$this->authorisation();
		
		$this->app->set_template('mail_form');
		$view = $this->load_view('email/mail_form');
		
		
		if ($this->lib->url->params('id')) {
			$view->email = $this->lib->url->params('id');
		}
		
		
		
		echo $view->run();
		return true;
		
	}
	
	
	public function action_ax_mailing(){
		
		
		// $this->authorisation();
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('from')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('email')) {
			echo '3';
			return false;			
		}
		
		if (!$this->lib->filter->post('subject')) {
			echo '4';
			return false;			
		}
		
		
		if (!$this->lib->filter->post('message')) {
			echo '5';
			return false;			
		}
		
		$from = $this->lib->filter->post('from');
		$email = $this->lib->filter->post('email');
		$subject = $this->lib->filter->post('subject');
	
		$message = $this->lib->addons->sys->action_wrap($this->lib->filter->post('message'), 'b_l');
		$footer = $this->lib->addons->sys->action_wrap($this->lib->filter->post('footer'), 'b_l');

		
		$view = $this->load_view('email/mailing');
		
		
		$view->message = $message;
		$view->footer = $footer;
		
		
		$html = $view->run();
		
		$this->lib->addons->tours->sendmail($subject, $html, $email);
		
		$this->lib->addons->tours->sendmail('Copy of '.$subject.' to '.$email, $html, 'misha818m@gmail.com');
				
		
		echo '1';
		return true;
		
	}
	
	
	
	
	// Sends confirmation message to client about registration of an activity
	
	function confirm($email=NULL, $name=NULL, $visitdate=NULL, $tour=NULL, $client_language=NULL) {
		/*
		if($email == NULL OR $name == NULL OR $visitdate == NULL OR $tour == NULL) {
			exit;
		}
		*/

		
		$view = $this->load_view('email/free_tour_confirmation');
	
		$time = $this->define_tour_time($tour);
	
		$view->name = $name;	
		$view->visitdate = $visitdate;	
		$view->tour = $tour;	
		$view->client_language = $client_language;	
		$view->time = $time;	
		 
		$html = $view->run();
		
		
		$subject = $this->app->language('confirmation_registration');
		$this->lib->addons->tours->sendmail($subject, $html, $email);
		return true;
		
		
	}	
	
	
	
	public function action_mail_test($name=NULL, $visitdate=NULL, $tour=NULL, $country_id=NULL){
		
		
		
		
		$name = 'Hopar';
		$visitdate = '15-05-2018';
		$tour = '5';
		$country_id = '266';
		$time = $this->define_tour_time($tour);
		
		if($tour == '1') {
			$time = '11:00';
		}
		
		if($tour == '5') {
			$time = '18:00';
		}
		
		

		
		
		$view = $this->load_view('email/free_tour_confirmation');
	
		$view->name = $name;	
		$view->visitdate = $visitdate;	
		$view->tour = $tour;	
		$view->country_id = $country_id;	
		$view->time = $time;	
		
		
		
		
		echo $view->run();
		return true;
		
		
	}
	
	// Set client language
	
	function define_tour_time($tour=NULL){
		
			
		if($tour == '1') {
			$time = '16:00';
		}
		
		if($tour == '5') {
			$time = '16:00';
		}
		
		if($tour == '6') {
			$time = '16:00';
		}
		
		return $time;	
	}
		
	
	
	// Set client language
	
	function set_client_language($language_id=NULL){
		
		if($language_id == NULL) {
			return;
		}
		
		
		
		if($language_id == '428' OR $language_id == '266' OR $language_id == '473' OR $language_id == '358' OR $language_id == '257') {
			$this->app->set_language('ru');
		} else {
			$this->app->set_language('en');
		}
			
		
	}
	
	
	
	
	public function action_customers(){
		
		$this->authorisation();
		
		$this->app->set_template('customers');
		$view = $this->load_view('customers');
					
		echo $view->run();
		return true;
							
	}
	
	
	public function action_ax_customers(){
		
		$this->authorisation();
			
		$view = $this->load_view('ax_customers');
		
		$where = '';
		
		if ($this->lib->filter->post('visitdate')) {
			
			$visitdate	= $this->lib->filter->post('visitdate');
			$where = $where." AND `event`.`date` = '".$visitdate."' ";	
			$view->date = $visitdate;
		}
		
		if ($this->lib->filter->post('name')) {
			
			$name	= $this->lib->filter->post('name');
			$where = $where." AND `customer`.`name` LIKE '%".$name."%' ";	
		
		}
		
		
		if ($this->lib->filter->post('email')) {
			
			$email	= $this->lib->filter->post('email');
			$where = $where." AND `customer`.`email` LIKE '%".$email."%' ";	
		
		}
		
		if ($this->lib->filter->post('find')) {
			
			$find	= $this->lib->filter->post('find');
			$where = $where." AND `customer`.`find` LIKE '%".$find."%' ";	
		
		}
		
		if ($this->lib->filter->post('country')) {
			
			$country = $this->lib->filter->post('country');
			$where = $where." AND `country`.`id` = '".$country."' ";	
		
		}
		
		if ($this->lib->filter->post('tour')) {
			
			$tour = $this->lib->filter->post('tour');
			$where = $where." AND `event_type`.`id` = '".$tour."' ";	
		
		}
		
		if ($where !== '') {
			$where = 'WHERE '.substr($where,4);
		}
		
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
		 	$sql = "SELECT 
					  `customer`.`id`,
					  `customer`.`name`,
					  `customer`.`email`,
					  `customer`.`find`,
					  `country`.`id` AS `country_id`,
					  `country`.`country_name` AS `country`,
					  -- -- ---
					  `event_type`.`id` AS `event_type_id`,
					  `event_type`.`name` AS `event_name`,
					  -- -- ---
					  `customer_status`.`id` AS `status_id`,
					  `customer_status`.`event_id` AS `event_id`,
					  `customer_status`.`status` AS `customer_status`,
					  -- -- --- 
					  `event`.`id` AS `event_id`,
					  `event`.`date`,
					  `event`.`status` 
					FROM
					  `customer` 
					  LEFT JOIN `customer_status` 
						ON `customer_status`.`customer_id` = `customer`.`id` 
					  LEFT JOIN `event` 
						ON `event`.`id` = `customer_status`.`event_id` 
					  LEFT JOIN `event_type` 
						ON `event_type`.`id` = `event`.`type_id` 
					  LEFT JOIN `country` 
						ON `country`.`id` = `customer`.`country_id`
					".$where."	
					GROUP BY `customer`.`id`	
					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
			if($db->num_rows($result) > 0) {
				$view->result = $result; 		
			} else {
				$view->none = 'none'; 		
			}
				
		$data = $view->run();
		echo $data;
		return true;
							
	}
							
	
	public function action_tour_reminder(){

		$this->authorisation();
		
		$this->app->set_template('tour');
		$view = $this->load_view('reminder/tour');
		
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
		  	$sql = "SELECT 


							  `customer_status`.`id`,
							  `customer_status`.`event_id` AS `event_id`,
							  `customer_status`.`customer_id`,
							  `customer_status`.`status` AS `customer_status`,
							  -- -- --- 
							  `event`.`date`,
							  `event`.`status`,
							  -- -- ---  
							  `event_type`.`name` AS `event_name`,
							  -- -- ---
							  `customer`.`id`,
							  `customer`.`name`,
							  `customer`.`email`,
							  -- -- ---
							  `participant_number`.`number`,
							  `country`.`country_name` AS `country` 
							FROM
							  `customer_status` 
							  LEFT JOIN `event` 
								ON `event`.`id` = `customer_status`.`event_id` 
							  LEFT JOIN `customer` 
								ON `customer`.`id` = `customer_status`.`customer_id` 
							  LEFT JOIN `event_type` 
								ON `event_type`.`id` = `event`.`type_id` 
							  LEFT JOIN `country` 
								ON `country`.`id` = `customer`.`country_id` 
							  LEFT JOIN `participant_number` 
								ON `participant_number`.`customer_id` = `customer_status`.`customer_id` 
								AND `participant_number`.`event_id` = `customer_status`.`event_id` 
							WHERE `customer_status`.`status` = '0' 
							   
							  AND `event`.`date` = STR_TO_DATE(
								SUBSTRING(
								  CONVERT_TZ(NOW(), '+00:00', '+10:00'),
								  1,
								  10
								) + INTERVAL 1 DAY,
								'%Y-%m-%d'
							  )
					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
			if($db->num_rows($result) > 0) {
				$view->result = $result; 		
			} else {
				$view->none = 'none'; 		
			}
				
			
		echo $view->run();
		return true;
	
				
								
							
	}
	

		
		
	public function action_ax_review_request(){
		$this->authorisation();	
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('review')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('event_id')) {
			echo '2';
			return false;			
		}
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
			
		if ($this->lib->filter->post('hide') == '1') {
			

			$sql_CS = "SELECT 
						  `id`,
						  `event_id`,
						  `customer_id`,
						  `status`
						FROM `customer_status`
						WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('review')."'";
						
				if ($db->num_rows($db->query($sql_CS)) > 0 ) {
					$result = $db->query("UPDATE `customer_status` SET  `status` = '3' WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('review')."'");
				} else {
					$result = $db->query("INSERT INTO `customer_status` (`event_id`, `customer_id`, `status`) VALUES ('".$this->lib->filter->post('event_id')."', '".$this->lib->filter->post('review')."', '3')");
				}		
				
				if (!$result) {
					echo '0';
					return false;
				}
				
				if ($result) {
					echo '1';
					return true;
				}
			
			exit;
			
		}	
			
		if ($this->lib->filter->post('review') == 'all') {
			// $where = "WHERE `event`.`date` = SUBSTRING(CONVERT_TZ(now(),'+00:00','+10:00'), 1, 10) + INTERVAL 1 DAY";
		} else {
			// $where = "WHERE `customer`.`id` = '".$this->lib->filter->post('review')."' AND `event`.`id` = '".$this->lib->filter->post('event_id')."' ";
		}
		
	 	$sql = "SELECT 
					  `customer`.`id`,
					  `customer`.`name`,
					  `customer`.`email`,
					  `customer_status`.`status` AS `customer_status`,
					  `participant_number`.`number`,
					  `country`.`country_code`,
					  `country`.`country_name` AS `country`,
					  `event_type`.`id` AS `type_id`,
					  `event_type`.`name` AS `event_name`,
					  `event`.`id` AS `event_id`,
					  `event`.`date`,
					  `event`.`status`,
					  `file_url`.`name` AS `file_name`,
					  `file_url`.`description`,
                      `user`.`firstname_en`,
                      `user`.`firstname_tr`,
                      `user`.`firstname_ru`
					FROM
					`customer`
					LEFT JOIN `event`
					ON `event`.`id` = '".$this->lib->filter->post('event_id')."' 
					  LEFT JOIN `event_type` 
						ON `event`.`type_id` = `event_type`.`id` 
					 
					  LEFT JOIN `country` 
						ON `country`.`id` = `customer`.`country_id` 
					  LEFT JOIN `participant_number` 
						ON `participant_number`.`customer_id` = `customer`.`id` 
						AND `participant_number`.`event_id` = `event`.`id` 
					  LEFT JOIN `customer_status` 
						ON `customer_status`.`customer_id` = `customer`.`id` 
						AND `customer_status`.`event_id` = `event`.`id`
					  LEFT JOIN `event_cross` ON `event_cross`.`event_id` = `event`.`id`
					  LEFT JOIN `file_url` ON FIND_IN_SET(`file_url`.`id`,`event_cross`.`file_url_ids`)
				      LEFT JOIN `user` ON `user`.`id` = `event`.`organisers`
					WHERE `customer`.`id` = '".$this->lib->filter->post('review')."' 
					GROUP BY `customer`.`id`

					";


			
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}
		
			$view = $this->load_view('email/review_request');
			$row = $db->assoc($result);
			
			
			$email = $row['email'];
			
			$view->row = $row;
				
				$username = "SELECT `firstname_".$this->language()."` FROM `user` WHERE `user`.`username` = '".$this->lib->session->get('username', 'user')."' ";	
				$usernameR = $db->query($username);
				$Urow = $db->assoc($usernameR);
				
				$subject = $this->app->language('a_message').' '.$Urow['firstname_'.$this->language()].' '.$this->app->language('Tbilisi_Free_Tours');
			
				$html = $view->run();
			
				$this->lib->addons->tours->sendmail($subject, $html, $email);
				
				
				// Copy of email for sender
				$subject = "Copy of email for ".$email;
				$this->lib->addons->tours->sendmail($subject, $html, 'misha818m@gmail.com');
				
			 	$sql_CS = "SELECT 
						  `id`,
						  `event_id`,
						  `customer_id`,
						  `status`
						FROM `customer_status`
						WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('review')."'";
						
				if ($db->num_rows($db->query($sql_CS)) > 0 ) {
					$sql = "UPDATE `customer_status` SET  `status` = '2' WHERE `event_id` = '".$this->lib->filter->post('event_id')."' AND `customer_id` = '".$this->lib->filter->post('review')."'";
				} else {
					$sql = "INSERT INTO `customer_status` (`event_id`, `customer_id`, `status`) VALUES ('".$this->lib->filter->post('event_id')."', '".$this->lib->filter->post('review')."', '2')";
				}	
				
				
				
				$result = $db->query($sql);
				if (!$result) {
					echo '0';
					return false;
				}				
			
			echo	'1';
			return true;
			
			
			
			
			
	}
	
	
	public function action_review_request(){
		
		$this->authorisation();
		
		$this->app->set_template('review');
		$view = $this->load_view('reminder/review');
		
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
				$sql = "SELECT 
							  `customer_status`.`id`,
							  `customer_status`.`event_id` AS `event_id`,
							  `customer_status`.`customer_id`,
							  `customer_status`.`status` AS `customer_status`,
							  -- -- --- 
							  `event`.`date`,
							  `event`.`status`,
							  -- -- ---  
							  `event_type`.`name` AS `event_name`,
							  -- -- ---
							  `customer`.`id`,
							  `customer`.`name`,
							  `customer`.`email`,
							  -- -- ---
							  `participant_number`.`number`,
							  `country`.`country_name` AS `country` 
							FROM
							  `customer_status` 
							  INNER JOIN `event` 
								ON `event`.`id` = `customer_status`.`event_id` 
							  LEFT JOIN `customer` 
								ON `customer`.`id` = `customer_status`.`customer_id` 
							  LEFT JOIN `event_type` 
								ON `event_type`.`id` = `event`.`type_id` 
							  LEFT JOIN `country` 
								ON `country`.`id` = `customer`.`country_id` 
							  LEFT JOIN `participant_number` 
								ON `participant_number`.`customer_id` = `customer_status`.`customer_id` 
								AND `participant_number`.`event_id` = `customer_status`.`event_id` 
							WHERE `customer_status`.`status` = '1' 
							  OR `customer_status`.`status` = '0' 
							  AND `event`.`date` <= STR_TO_DATE(
								SUBSTRING(
								  CONVERT_TZ(NOW(), '+00:00', '+10:00'),
								  1,
								  10
								),
								'%Y-%m-%d'
							  )

					";
					
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}	
		
			if($db->num_rows($result) > 0) {
				$view->result = $result; 		
			} else {
				$view->none = 'none'; 		
			}
				
			
		echo $view->run();
		return true;
	
				
								
							
	}
	
	
	
	// Define month
	function defineMonth(){
		if(date('m') == '01') {
			$month = $this->app->language('january');
		}
		
		if(date('m') == '02') {
			$month = $this->app->language('february');
		}
		if(date('m') == '03') {
			$month = $this->app->language('march');
		}
		if(date('m') == '04') {
			$month = $this->app->language('april');
		}
		if(date('m') == '05') {
			$month = $this->app->language('may');
		}
		if(date('m') == '06') {
			$month = $this->app->language('june');
		}
		if(date('m') == '07') {
			$month = $this->app->language('july');
		}
		if(date('m') == '08') {
			$month = $this->app->language('august');
		}
		if(date('m') == '09') {
			$month = $this->app->language('september');
		}
		if(date('m') == '10') {
			$month = $this->app->language('october');
		}
		
		if(date('m') == '11') {
			$month = $this->app->language('november');
		}
		
		if(date('m') == '12') {
			$month = $this->app->language('december');
		}
		
		return true;
	}
	
	
	
	
	
	
	// Tour Reminder
	public function action_test(){
		// $this->authorisation();
		
		
		$a = 'adsfsdfxcvxcvcxv<a  target="_blank" href="https://www.facebook.com/tbilisifreetours">Test</a><br>sdvcddsvc';
		// $arr = explode('<a', $a);
		$arr = htmlspecialchars_decode($a);
		echo $arr;
		
		
		
		
		$view = $this->load_view('test');
		$html =  $view->run();
		
		
		
		
		return true;
		
	}
	
	
	
}	