<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class main_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
	}

	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		return $this->lib->addons->user->authorisation($addon, $action, $type);
	}
	/*
	// Add word
	*/

	public function action_home() {

		// $user_id = $this->lib->session->get('id', 'user');
		$user_id = '1';
		
		$this->app->set_template('word/add_word');
		$view = $this->load_view('word/add_word');
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT 
		  `id`,
		  `username`,
		  `firstname_hy`,
		  `lastname_hy`,
		  `lang_ids`,
		  `status` 
		FROM
		  `user` 
		WHERE `id` = '".$db->escape($user_id)."';
		";
		$result = $db->query($sql);
		
		if ($db->num_rows($result) > 0) {
			$row = $db->assoc($result);
			$view->main = $row['id'];
			$view->firstname = $row['firstname_hy'];
			$view->lastname = $row['lastname_hy'];
			$view->lang_ids = $row['lang_ids'];
		}
		echo $view->run();
		return true;
		
	} // End of Add word
	
	
	
	/*
	// addlanguage
	*/
	public function action_ax_addlanguage() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		// $user_id = $this->lib->session->get('id', 'user');
		$user_id = '1';
		if (!$user_id) {
			echo '10';
			return false;
		}
		
		if (!$this->lib->filter->post('add_lang')) {
			echo '20';
			return false;
		}
		$add_lang = $this->lib->filter->post('add_lang');

		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = " SELECT `id`, `lang_ids`, `status` FROM `user` WHERE `id` = '".$db->escape($user_id)."'; ";
		$result = $db->query($sql);
		if(!$result) {
			echo '30';
			return false;
		} 
		
		$row = $db->assoc($result);
		if ($row['lang_ids'] != '') {
			$data = $row['lang_ids'].','.$add_lang;
		} else {
			$data = $add_lang;
		}
			
		$sql = " UPDATE `user` SET `lang_ids` = '".$db->escape($data)."'  WHERE `id` = '".$db->escape($user_id)."'; ";
		if($db->query($sql)) {
			echo '1';
			return true;
		} else {
			echo '0';
			return false;
		}
		
		
	} // End of Add language
	
	/*
	// mytasks
	*/
	public function action_ax_mytasks() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		// $user_id = $this->lib->session->get('id', 'user');
		$user = '1';
		if(!$this->lib->filter->post('task')) {
			echo '0';
			return false;
		}
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = " SELECT `id`, `name`, `lang_ids`, `status` FROM  `word_task` WHERE `id` = '".$db->escape($this->lib->filter->post('task'))."'; ";
		$result = $db->query($sql);
		if(!$db->num_rows($result) > 0) {
			echo '0';
			return false;			
		}

		$row = $db->assoc($result); 
		$arr = explode(',', $row['lang_ids']);
		$buf = '<form>';
		foreach ($arr AS $value) {
			$sql = "SELECT `language` FROM `languages` WHERE `id` = '".$db->escape($value)."' ";
			$result = $db->query($sql);
			if(!$db->num_rows($result) > 0) {
				echo '30';
				return false;			
			}
			$row = $db->assoc($result);
			$buf .= $row['language'].'<input type="text" name="'.$row['language'].'" class="langVal" /><br />';
				
		}
		$buf .= '<input type="hidden" value="'.$db->escape($this->lib->filter->post('task')).'" name="task" />';
		$buf .= '</form>';
		$buf .= '<div class="btn btn-primary" id="add">Add</div>';

		echo $buf;
		return true;
		
	} // mytasks
	
	
	/*
	// Add task
	*/
	public function action_ax_addtask() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('langs') OR !$this->lib->filter->post('task')) {
			echo '0';
			return false;
		}
		// $user_id = $this->lib->session->get('id', 'user');
		$user = '1';
		
		$task  = $this->lib->filter->post('task');
		$langs = $this->lib->filter->post('langs');
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = " INSERT INTO `word_task` (`name`, `user`, `lang_ids`, `status`) VALUES  ('".$db->escape($task)."', '".$db->escape($user)."', '".$db->escape($langs)."', '1'); ";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}
		
		echo '1';
		return true;
		
	} // End of add task
	
	
	/*
	// Learn task
	*/
	public function action_ax_learnTask() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('task')) {
			echo '0';
			return false;
		}
		// $user_id = $this->lib->session->get('id', 'user');
		$user = '1';
		
		$task  = $this->lib->filter->post('task');
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = " SELECT 
				  `words`.`id`,
				  `words`.`word`,
				  `words`.`lang_id`,
				  `sub_word_task`.`distinguish`,
				  `sub_word_task`.`word_task_id`,
                  `word_task`.`lang_ids`			  
			    FROM
				  `words` 
				  LEFT JOIN `sub_word_task` 
					ON `sub_word_task`.`word_id` = `words`.`id` 
				  LEFT JOIN `word_task` 
				    ON `word_task`.`id` = '".$db->escape($this->lib->filter->post('task'))."'
				  
				WHERE `sub_word_task`.`word_task_id` = '".$db->escape($this->lib->filter->post('task'))."' 
				ORDER BY `sub_word_task`.`distinguish` 
			--	LIMIT 0, 10
			";

		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}
		if (!$db->num_rows($result) > 0) {
			echo '2';
			return true;
		}
		
		$i = 1;
		$check = '';
		$Ldata = '';
		$buf = '';
		while ($row = $db->assoc($result)) {
			
			if ($i == 1) {
				
				$Larr = array();
					
				$buf .= '
						<div class="Pselect" id="Pselect">Choose language to be shown</div>
							<select id="langSelect">
								<option value="" >Choose</option>';
				$sql1 = " SELECT `id`, `language` FROM `languages` WHERE FIND_IN_SET(`id`, '".$db->escape($row['lang_ids'])."') ";
				$res = $db->query($sql1);
				if ($db->num_rows($res) > 0) {
					
					while ($R = $db->assoc($res)) {
						$Larr[$R['id']] = $R['language'];
						$Ldata .= $R['language'].',';
						$buf .=	'<option value="'.$R['id'].'">'.$R['language'].'</option>';
					}				
				
				}
				// $Ldata = substr($Ldata, 0, -1);
				
				$buf .=		'</select><div id="continue">Continue</div>
							<input type="hidden" id="langData" value="'.$Ldata.'" />
							<input type="hidden" id="storeData"  />
							';
				foreach ($Larr AS $key => $val) {
					$buf .= ' <input type="hidden" name="'.$val.'" value="'.$key.'" /> ';	
				}
					
			}

				
			
			if ($check == $row['distinguish']) {
				$prev = $i - 1;	
				$array[$prev] = array($array[$prev]['id']=>
										array(
											'id'=>$array[$prev]['id'],
											'word'=>$array[$prev]['word'],
											'word_task_id'=>$array[$prev]['word_task_id'],
											'lang_ids'=>$array[$prev]['lang_ids']
											),
									  $row['lang_id']=>	
										array(
											'id' => $row['lang_id'],
											'word'=>$row['word'],
											'word_task_id'=>$row['word_task_id'],
											'lang_ids'=>$row['lang_ids']
										)	
								   ); 
				
				
			} else {
				$array[$i] = array( 'id' => $row['lang_id'],
									'word'=>$row['word'],
									'word_task_id'=>$row['word_task_id'],
									'lang_ids'=>$row['lang_ids']
								   ); 
								   
								   
			}
			
			
			
			
			
			
			$check = $row['distinguish'];
			$i++;
		}
		
		$buf .= '<div style="display:none">';
		$i =1;
		$n ='';
		foreach ($array AS $value) {
			foreach ($value AS $val) {
			
				$buf .= '<div class="'.$val['id'].'"  ><span class="show_hide" id="line_'.$i.'_lang_'.$val['id'].'" style="display:none">'.$val['word'].'</div>';
			
			}
			$i++;
		}

		$buf .=	'</div>';
			
				
			
		
			
		
		
		
			// echo '<pre>';
			// print_r($array);
			// echo '</pre>';
			// exit;
				
		
		
		
		echo $buf;
		return true;
		
	} // End of add task
	
	
		
	
	/*
	// Add word
	*/
	public function action_ax_addword() {
		
		if($this->app->request_method() != 'POST') {
			echo '10';
			return false;
		}
		if(!$this->lib->filter->post('task')) {
			echo '20';
			return false;
		}
		
		// $user_id = $this->lib->session->get('id', 'user');
		$user = '1';
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		
		
		
		$Sql = " SELECT `languages`.`id`,
						`languages`.`language`,
						(SELECT `sub_word_task`.`distinguish` FROM `sub_word_task` WHERE `sub_word_task`.`word_task_id` = '".$db->escape($this->lib->filter->post('task'))."' ORDER BY `sub_word_task`.`distinguish` DESC LIMIT 0,1  ) AS `distinguish`
     			 FROM `languages`
					LEFT JOIN `word_task`
					  ON `word_task`.`id` = '".$db->escape($this->lib->filter->post('task'))."'
				 WHERE FIND_IN_SET(`languages`.`id`, `word_task`.`lang_ids`); ";
		
		$RESULT = $db->query($Sql);
		if (!$RESULT) {
			echo '0';
			return false;
		}
		
		$check_sql = '';
		$subs = '';
		$check_sql_where = '';
		$check_sql_and = '';
		$add_sql = '';
		$i = 1;
		
		while($row = $db->assoc($RESULT)) {
			$sql = " SELECT  `id`, `word`, `lang_id` FROM `words` WHERE `word` = '".$db->escape(trim($this->lib->filter->post($row['language'])))."' AND `lang_id` = '".$db->escape($row['id'])."'; ";
			$result = $db->query($sql);
			
			if ($db->num_rows($result) > 0) {
				$R = $db->assoc($result);
				$word = $R['id'];
			} else {
				$sql = " INSERT INTO `words` SET
							`word` =  '".$db->escape(trim($this->lib->filter->post($row['language'])))."', 
							`lang_id` = '".$db->escape($row['id'])."';	
						";
				$result = $db->query($sql);
				if (!$result) {
					echo '40';
					return false;
				}
				
				$word = $db->insert_id($result);
			}
			
			$distinguish = $row['distinguish'] + 1;
			if ($i == 1) {
				$check_sql_where .= " WHERE `sub_word_task`.`word_id` = '".$db->escape($word)."' AND `sub_word_task`.`word_task_id` = '".$db->escape($this->lib->filter->post('task'))."' ";
			}
			if ($i > 1) {
				$subs = " `sub_".$i."`.`distinguish` AS `sub_".$i."`, ";
				$check_sql .= " LEFT JOIN `sub_word_task` AS `sub_".$i."` ON `sub_".$i."`.`distinguish` = `sub_word_task`.`distinguish` ";
				$check_sql_and .= " AND `sub_".$i."`.`word_id` = '".$db->escape($word)."' AND `sub_".$i."`.`word_task_id` = '".$db->escape($this->lib->filter->post('task'))."' ";
			}
				
			$add_sql .= " ('".$db->escape($word)."', '".$db->escape($this->lib->filter->post('task'))."', '".$db->escape($distinguish)."', '1'), ";
			$i++;
		}
		
		$check = " SELECT
						".$subs."
					  `sub_word_task`.`id`,
					  `sub_word_task`.`word_id`,
					  `sub_word_task`.`word_task_id`,
					  `sub_word_task`.`distinguish`
					FROM
					  `sub_word_task`  ";
					  
		$SQLcheck = $check.$check_sql.$check_sql_where.$check_sql_and;
		$result = $db->query($SQLcheck);
		if ($db->num_rows($result) > 0) {
			echo '2';
			return false;
		}
		
		$SQL = " INSERT INTO `sub_word_task` (`word_id`, `word_task_id`, `distinguish`, `status`) VALUES ";
		$SQL = substr(trim($SQL.$add_sql), 0, -1);
		 
		if ($db->query($SQL)) {
			echo '1';
			return true;
		} else {
			echo '0';
			return false;
		}


		
	} // End of add word 
	
	
	
	/*
	// Words list 	
	*/
	public function action_words() {
	
		
		$this->app->set_template('dictionary/words');
		$view = $this->load_view('dictionary/words');

		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$lang = $this->app->language();

		$sql = "SELECT 
				  `language`.`id`,
				  `language`.`word_hy`,
				  `language`.`description_hy`,
				  `hy_synonym`.`word_hy` AS `hy_synonym`,
				  `language`.`word_en`,
				  `language`.`description_en`,
				  `en_synonym`.`word_en` AS `en_synonym`,
				  `language`.`word_tr`,
				  `language`.`description_tr`,
				  `tr_synonym`.`word_tr` AS `tr_synonym`,
				CASE `language`.`type` 
					WHEN 1
				  THEN '".$this->language('noun')."'
    				WHEN 2
				  THEN '".$this->language('verb')."'
					WHEN 3
				  THEN '".$this->language('adjective')."'
					WHEN 4
				  THEN '".$this->language('pronoun')."'
					WHEN 5
				  THEN '".$this->language('preposition')."'
					WHEN 6
				  THEN '".$this->language('adverb')."'    
				END AS `type`
				  
				FROM
				  `language` 
				  LEFT JOIN `language` AS `hy_synonym` 
					ON `hy_synonym`.`id` IN(`language`.`hy_synonym_ids`) 
				  LEFT JOIN `language` AS `en_synonym` 
					ON `en_synonym`.`id` IN(`language`.`en_synonym_ids`) 
				  LEFT JOIN `language` AS `tr_synonym` 
					ON `tr_synonym`.`id` IN(`language`.`tr_synonym_ids`) 
				WHERE `language`.`status` = '1'
				ORDER BY `language`.`word_hy`
					";
					
		$result = $db->query($sql);
		
		if ($db->num_rows($result) > 0) {
			$view->result = $result;
		} else {
			$view->message = $this->language('information_is_empty');
		}
		
		echo $view->run();
		
		return true;
	
	} // end of Words list



	/*
	// Arm-az list 	
	*/
	public function action_arm_az() {
	
		
		$this->app->set_template('dictionary/arm_az');
		$view = $this->load_view('dictionary/arm_az');

		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$lang = $this->app->language();

		$sql = "SELECT 
				  `language`.`id`,
				  `language`.`word_hy`,
				  `language`.`description_hy`,
				  `language`.`word_az`,
				  `language`.`description_az`
				  
				FROM
				  `language` 
				WHERE `language`.`status` = '1'
				ORDER BY `language`.`id` DESC
				";
					
		$result = $db->query($sql);
		
		if ($db->num_rows($result) > 0) {
			$view->result = $result;
		} else {
			$view->message = $this->language('information_is_empty');
		}
		
		echo $view->run();
		
		return true;
	
	} // end of arm-az list
	
	
	/*
	// Task az
	*/
	public function action_task_az() {
	
		
		$this->app->set_template('dictionary/task_az');
		$view = $this->load_view('dictionary/task_az');

		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$lang = $this->app->language();

		$sql = "SELECT 
				  `language`.`id`,
				  `language`.`word_hy`,
				  `language`.`word_az`
				FROM
				  `language` 
				WHERE `language`.`status` = '1' and `word_az` <> ''
				ORDER BY `language`.`id` DESC
				limit 0,15
				";
					
		$result = $db->query($sql);
		
		if ($db->num_rows($result) > 0) {
			$view->result = $result;
		} else {
			$view->message = $this->language('information_is_empty');
		}
		
		echo $view->run();
		
		return true;
	
	} // end of arm-az list
	
	/*
	// Add English word form	
	*/
	public function action_add_word_en() {
		
		//$this->authorisation();
		$this->app->set_template('dictionary/add_word_en');
		$view = $this->load_view('dictionary/add_word_en');
		
		echo $view->run();
		return true;
		
	
	} // end of add English word form
	
	
	/*
	// Add English word action	
	*/
	public function action_ax_addword_en() {

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
			$armanian = $this->lib->filter->post('armanian');
			$description_arm = $this->lib->filter->post('description_arm');
			$synonym_arm = $this->lib->filter->post('synonym_arm');
			$english = $this->lib->filter->post('english');
			$transcription = $this->lib->filter->post('transcription');
			$description_en = $this->lib->filter->post('description_en');
			$synonym_en = $this->lib->filter->post('synonym_en');
			$type = $this->lib->filter->post('type');
			$user_id = $this->lib->session->get('id', 'user');
			
			if (!$this->lib->filter->post('armanian')) {
				echo json_encode(array('status'=>'2'));
				return false;
			}

			$armanian = trim($armanian);		
			
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		$lang = $this->app->language();
			
			$sql = "SELECT `id`, `word_hy` FROM `language` WHERE `word_hy` = '".$db->escape($armanian)."'";
			$result = $db->query($sql);
			
			if ($db->num_rows($result) > 0) {
				$row = $db->assoc($result);
				echo json_encode(array('status'=>'4', 'id'=>$row['id'], 'word_hy'=>$row['word_hy']));
				return false;
			}
			
			if (!$this->lib->filter->post('english')) {
				echo json_encode(array('status'=>'3'));
				return false;
			}
			
			if (!$this->lib->filter->post('transcription')) {
				echo json_encode(array('status'=>'5'));
				return false;
			}
			
			if (!$this->lib->filter->post('type')) {
				echo json_encode(array('status'=>'6'));
				return false;
			}
			
			$english = trim($english);		


			if ($this->lib->filter->post('synonym_arm')) {
				$synonym_arm = implode(',', $synonym_arm);
			}
			
			if ($this->lib->filter->post('synonym_en')) {
				$synonym_en = implode(',', $synonym_en);
			}
			
			
		
		$sql = "INSERT INTO `language` SET 
						`word_hy` = '".$db->escape($armanian)."',
						`description_hy` = '".$db->escape($description_arm)."',
						`hy_synonym_ids` = '".$db->escape($synonym_arm)."',
						`word_en` = '".$db->escape($english)."',
						`description_en` = '".$db->escape($description_en)."',
						`en_synonym_ids` = '".$db->escape($synonym_en)."',
						`type` = '".$db->escape($type)."',
						`user_id` = '".$db->escape($user_id)."',
						`status` = '1'
			
						";

		$result = $db->query($sql);
		
		if($result) {
			echo json_encode(array('status'=>'1'));
			return true;
		} else {
			echo json_encode(array('status'=>'0'));
			return false;
		}
		
	} // end of add English word action
	
	
	/*
	// Add Turkish word form	
	*/
	public function action_add_word_tr() {
		
		//$this->authorisation();
		$this->app->set_template('dictionary/add_word_tr');
		$view = $this->load_view('dictionary/add_word_tr');
		
		echo $view->run();
		return true;
		
	
	} // end of add Turkish word form
	
	
	/*
	// Add Turkish word action	
	*/
	public function action_ax_addword_tr() {

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
			$armanian = $this->lib->filter->post('armanian');
			$description_arm = $this->lib->filter->post('description_arm');
			$synonym_arm = $this->lib->filter->post('synonym_arm');
			$turkish = $this->lib->filter->post('turkish');
			$description_tr = $this->lib->filter->post('description_tr');
			$synonym_tr = $this->lib->filter->post('synonym_tr');
			$user_id = $this->lib->session->get('id', 'user');
			
			if (!$this->lib->filter->post('armanian')) {
				echo json_encode(array('status'=>'2'));
				return false;
			}

			$armanian = trim($armanian);		
			
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		$lang = $this->app->language();
			
			$sql = "SELECT `id`, `word_hy` FROM `language` WHERE `word_hy` = '".$db->escape($armanian)."'";
			$result = $db->query($sql);
			
			if ($db->num_rows($result) > 0) {
				$row = $db->assoc($result);
				echo json_encode(array('status'=>'4', 'id'=>$row['id'], 'word_hy'=>$row['word_hy']));
				return false;
			}
			
			if (!$this->lib->filter->post('turkish') and !$this->lib->filter->post('english')) {
				echo json_encode(array('status'=>'3'));
				return false;
			}
			
			$english = trim($english);		
			$turkish = trim($turkish);


			if ($this->lib->filter->post('synonym_arm')) {
				$synonym_arm = implode(',', $synonym_arm);
			}
			
			if ($this->lib->filter->post('synonym_en')) {
				$synonym_en = implode(',', $synonym_en);
			}
			
			if ($this->lib->filter->post('synonym_tr')) {
				$synonym_tr = implode(',', $synonym_tr);
			}
		
		
		$sql = "INSERT INTO `language` SET 
						`word_hy` = '".$db->escape($armanian)."',
						`description_hy` = '".$db->escape($description_arm)."',
						`hy_synonym_ids` = '".$db->escape($synonym_arm)."',
						`word_en` = '".$db->escape($english)."',
						`description_en` = '".$db->escape($description_en)."',
						`en_synonym_ids` = '".$db->escape($synonym_en)."',
						`word_tr` = '".$db->escape($turkish)."',
						`description_tr` = '".$db->escape($description_tr)."',
						`user_id` = '".$db->escape($user_id)."',
						`status` = '1',
						`tr_synonym_ids` = '".$db->escape($synonym_tr)."'
						";

		$result = $db->query($sql);
		
		if($result) {
			echo json_encode(array('status'=>'1'));
			return true;
		} else {
			echo json_encode(array('status'=>'0'));
			return false;
		}
		
	} // end of add Turkish word action
	
	/*
	// Add Azeri word form	
	*/
	public function action_add_word_az() {
		
		//$this->authorisation();
		$this->app->set_template('dictionary/add_word_az');
		$view = $this->load_view('dictionary/add_word_az');
		
		echo $view->run();
		return true;
		
	
	} // end of add Azeri word form
	
	
	/*
	// Add Azeri word action	
	*/
	public function action_ax_addword_az() {

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
			$armanian = $this->lib->filter->post('armanian');
			$description_arm = $this->lib->filter->post('description_arm');
			$synonym_arm = $this->lib->filter->post('synonym_arm');
			$azeri = $this->lib->filter->post('azeri');
			$description_az = $this->lib->filter->post('description_az');
			$synonym_az = $this->lib->filter->post('synonym_az');
			$user_id = $this->lib->session->get('id', 'user');
			
			if (!$this->lib->filter->post('armanian')) {
				echo json_encode(array('status'=>'2'));
				return false;
			}

			$armanian = trim($armanian);		
			
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		$lang = $this->app->language();
			
			$sql = "SELECT `id`, `word_hy` FROM `language` WHERE `word_hy` = '".$db->escape($armanian)."'";
			$result = $db->query($sql);
			
			if ($db->num_rows($result) > 0) {
				$row = $db->assoc($result);
				echo json_encode(array('status'=>'4', 'id'=>$row['id'], 'word_hy'=>$row['word_hy']));
				return false;
			}
			
			if (!$this->lib->filter->post('azeri')) {
				echo json_encode(array('status'=>'3'));
				return false;
			}
			
			$azeri = trim($azeri);


			if ($this->lib->filter->post('synonym_arm')) {
				$synonym_arm = implode(',', $synonym_arm);
			}
			
			if ($this->lib->filter->post('synonym_en')) {
				$synonym_en = implode(',', $synonym_en);
			}
			
			if ($this->lib->filter->post('synonym_tr')) {
				$synonym_tr = implode(',', $synonym_tr);
			}
		
		
		$sql = "INSERT INTO `language` SET 
						`word_hy` = '".$db->escape($armanian)."',
						`description_hy` = '".$db->escape($description_arm)."',
						`hy_synonym_ids` = '".$db->escape($synonym_arm)."',
						`word_az` = '".$db->escape($azeri)."',
						`description_az` = '".$db->escape($description_az)."',
						`user_id` = '".$db->escape($user_id)."',
						`status` = '1',
						`az_synonym_ids` = '".$db->escape($synonym_az)."'
						";

		$result = $db->query($sql);
		
		if($result) {
			echo json_encode(array('status'=>'1'));
			return true;
		} else {
			echo json_encode(array('status'=>'0'));
			return false;
		}
		
	} // end of add azeri word action
	
	
	
	
	/*
	// Edit vaccine form	
	*/
	public function action_ax_edit_vaccine() {

		if($this->lib->url->params('id') == true) {
			$id = $this->lib->url->params('id');
		} else {
			$this->app->error_404($this->language('undefined_id'));
		}

		$this->app->set_template('vaccine/edit_vaccine');
		$view = $this->load_view('vaccine/edit_vaccine');
		
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$lang = $this->app->language();

		$sql = "SELECT `id`, `name_".$lang."`, `description_".$lang."`, `status` FROM `vaccine` WHERE `id`=".$id." ";
		$result = $db->query($sql);
		
		if($db->num_rows($result) > 0) {
			$view->result = $result;
		} else {
			$this->app->error_404($this->language('page_not_faund'));			
		}

		echo $view->run();
		
		return true;
	
	} // end of edit vaccine form

	
	/*
	// Edit vaccine action	
	*/
	public function action_ax_editvaccine() {

		if($this->app->request_method() == 'POST') {
			$name = $this->lib->filter->post('name');
			$description = $this->lib->filter->post('description');
			$status = $this->lib->filter->post('status');
			$id = $this->lib->filter->post('id');
			if ($this->lib->filter->post('name') == false or $this->lib->filter->post('id') == false) {
				echo 2;
				return false;
			}
		} else {
			echo 0;
			return false;
		}
				
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		$lang = $this->app->language();

		$sql = "UPDATE `vaccine` SET 
						`name_".$lang."` = '".$db->escape($name)."',
						`description_".$lang."` = '".$db->escape($description)."',
						`status` = '".$db->escape($status)."'
					WHERE `id`='".$db->escape($id)."'
						";
		
		$result = $db->query($sql);
		
		if($result) {
			echo 1;
			return true;
		} else {
			echo 0;
			return false;
		}
		
	} // end of edit vaccine action

	

	

}// end class!//
?>