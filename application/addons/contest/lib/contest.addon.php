<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');
	
	// define('FACEBOOK_SDK_V4_SRC_DIR', __DIR__ . '/facebook-sdk-v5/');
	// require_once __DIR__ . '/facebook-sdk-v5/autoload.php';


class contest_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
	}

	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		return $this->lib->addons->user->authorisation($addon, $action, $type);
	}
	
	
	public function action_ax_vote_num(){
		
		if(!$this->lib->filter->post('q_id')) {
			return false;
		}
		
		$db = $this->lib->mysql;
		
		$sql = "SELECT   COUNT(`id`) AS `num` FROM `vote` WHERE `info_q_id` = '".$this->lib->filter->post('q_id')."' ";
		$result = $db->query($sql);
		$row = $db->assoc($result);
		$data = $row['num'];
		echo $data;
		return true;	
	
	}
	
	public function action_start(){
		
		if(!$this->lib->url->params('id')) {return;}
		
		$db = $this->lib->mysql;
		$sql_check = "SELECT 
						 `date`.`end_date`,
						 `info_q`.`status` AS `q_status`
						FROM
						  `date` 
						   LEFT JOIN `info_q` ON `info_q`.`id` = '".$this->lib->url->params('id')."' 
						WHERE `date`.`client_id` = '".$this->lib->url->params('id')."'
						";
		$result_check = $db->query($sql_check);
		if(!$db->num_rows($result_check)>0) {
			return false;
		}
		
		$row_check = $db->assoc($result_check);
		
		if($row_check['q_status']!=='5'){
			return false;
		}
			
			if(!$row_check['end_date']) {
				
				
				$sql = "UPDATE `date` SET
								`end_date` = '".date('Y-m-d')."'  + INTERVAL 30 DAY,
								`end_time` = '".date('h:i:s')."'
						WHERE `date`.`client_id` = 	'".$this->lib->url->params('id')."'	
				";
				
				$result = $db->query($sql);
				if(!$result){
					echo '0';
					return false;
				}
				
			}
			
			$sql = "UPDATE `info_q` SET
							`status` = '6'
					WHERE `id` = 	'".$this->lib->url->params('id')."'	
			";
			
			$result = $db->query($sql);
			if(!$result){
				echo '0';
				return false;
			}
		
		$this->action_vote($this->lib->url->params('id'));
		return true;
	}
	
	
	
	public function action_participants(){
		
		
		
		$tpl = $this->app->set_template('contest/participants');
		$view = $this->load_view('contest/participants');

		if($this->lib->filter->post('search')) {
			$search = $this->lib->filter->post('search');
			$view->search_box = $search;
			$where = " AND `info_q`.`text_en` LIKE '%".$search."%' ";
		} else if ($this->lib->filter->post('search')=='') {
			$search = FALSE;
			$where = " ";
		} else {
			$search = FALSE;
			$where = " ";
		}
		
		// var_dump($search); exit;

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
				  `date`.`start_time`,
				  `date`.`end_date`,
				  `date`.`end_time`,
				  (SELECT   COUNT(`id`) FROM `vote` WHERE `info_q_id`= `q_id`) AS `vote_num`,
				   `alias`.`en` AS `alias`		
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
					ON `date`.`client_id` = `info_q`.`id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  		
				WHERE  `info_q`.`status` = '6'
				".$where."
				GROUP BY `info_q`.`id` 
				ORDER BY `vote_num` DESC	
				  ";
				  
				$result = $db->query($sql);
				$view->result = $result;
						
		echo $view->run();
		return true;	
		
	}
	
	
	
	public function action_ax_get_content(){
		
		if(!$this->lib->filter->post('name')){return;}
		if(!$this->lib->filter->post('id'))  {return;}
		if(!$this->lib->filter->post('q_id')){return;}
		
		
		$view = $this->load_view('contest/get_content');
		$view->name = $this->lib->filter->post('name');
		$db = $this->lib->mysql;

		// Check if the customer exists in database
		$sql_customer_check = "SELECT * FROM `customer` 
								WHERE 	`fb_id` = '".$this->lib->filter->post("id")."'
		";
		
		
	    $r_customer_check = $db->query($sql_customer_check);
		
		if($db->num_rows($r_customer_check)>0) {
			$row_customer_check = $db->assoc($r_customer_check);
			$customer_id = $row_customer_check['id'];
		} else {
			
			if($this->lib->filter->post("email")!=='undefined'){
				
				$sql_customer_check = "SELECT * FROM `customer` 
										WHERE 	`email` = '".$this->lib->filter->post("email")."'
				";
				$r_customer_check = $db->query($sql_customer_check);
				
				if($db->num_rows($r_customer_check)>0) {
					$row_customer_check = $db->assoc($r_customer_check);
					$customer_id = $row_customer_check['id'];
					
					$sql_customer_update = "UPDATE `customer` SET
							 `name` = '".$this->lib->filter->post("name")."',
							 `fb_id` = '".$this->lib->filter->post("id")."'
							WHERE `id` = '".$customer_id."'	
			 
						 ";
						 
						 
						 
						$r_customer = $db->query($sql_customer_update);
					
				} else {
						$sql_customer = "INSERT INTO `customer` SET
							 `name` = '".$this->lib->filter->post("name")."',
							 `email` = '".$this->lib->filter->post("email")."',
							 `fb_id` = '".$this->lib->filter->post("id")."',
							 `reg_date` = NOW()
			 
						 ";
						$r_customer = $db->query($sql_customer);
						$customer_id = $db->insert_id($r_customer);	
				}
			
			} else {
				
			
				$sql_customer = "INSERT INTO `customer` SET
								 `name` = '".$this->lib->filter->post("name")."',
								 `email` = '".$this->lib->filter->post("email")."',
								 `fb_id` = '".$this->lib->filter->post("id")."',
								 `reg_date` = NOW()
				 
				 ";
				$r_customer = $db->query($sql_customer);
				$customer_id = $db->insert_id($r_customer);
			}	
				
		}
		
		$sql_vote = "SELECT
					  `id`,
					  `customer_id`,
					  `info_q_id`,
					  `status`
					FROM `vote`
					WHERE `customer_id`= '".$customer_id."'
					AND   `info_q_id` = '".$this->lib->filter->post('q_id')."' 	
					";
		
		$result_vote = $db->query($sql_vote);
		if($db->num_rows($result_vote)>0) {
			$view->voted = '1';
		} else {
			$sql_v = "INSERT INTO `vote` SET            
             `customer_id`= '".$customer_id."',
             `info_q_id` = '".$this->lib->filter->post('q_id')."',
			 `status` = '1'
			 ";
			$result_v =  $db->query($sql_v);
			 
		}
		
	 	$sql_vote_num = "SELECT
					  `id`,
					  `customer_id`,
					  `info_q_id`,
					  `status`
					FROM `vote`
					WHERE `info_q_id`= '".$this->lib->filter->post('q_id')."'					
					";
		$result_vote_num =  $db->query($sql_vote_num);
		$view->vote_num = $db->num_rows($result_vote_num);
		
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
				  `date`.`start_time`,
				  `alias`.`en` AS `alias` 	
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
					ON `date`.`client_id` = `info_q`.`id` 
				  LEFT JOIN `alias` 
					ON `alias`.`id` = `info_q`.`alias_id`	
				WHERE   `info_q`.`id` = '".$this->lib->filter->post('q_id')."'  
				AND `info_q`.`status` = '6'
				GROUP BY `info_q`.`id`   
				  ";
				  
				  $result = $db->query($sql);
				  $view->result = $result;
				  
				  $data = $view->run();
				  echo $data;
				  return true;
		
	}
		
	public function action_ax_join(){
		
		// $secret="6Le37hEUAAAAAB_XIx1yOx7UGKSTuTizvqI7exWF";
        
		if($this->lib->filter->post("name")=='') {
		 echo '2';
		 return false;
		}
		
		if($this->lib->filter->post("email")=='') {
		 echo '3';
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
		
       
	   
		$db = $this->lib->mysql;
		$lang = $this->app->language();	
		// Check if the customer exists in database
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
		
		
		
		
		
		
			$sql_customer_status = "INSERT INTO `customer_status` SET
											 `event_id` = '9',
											 `customer_id` = '".$customer_id."',
											 `status` = '4'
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
									 `type_id` = '9',
									 `add_user_id` = '".$customer_id."',
									 `answer_ids` = '".$answer_id."',
									 `status` = '4'
			 ";								 
	   
			$result_q = $db->query($sql_q);
			$q_id = $db->insert_id($result_q);
			if(!$result_q){
				echo '0';
				return false;
			}
			 
			
			$sql_date = "INSERT INTO `date` SET 
							`start_date` = '".date('Y-m-d')."',
							`start_time` = '".date('h:i:s')."',
							`client_id` = '".$q_id."',
							`status` = '1' 
						";
						
			$result_date = $db->query($sql_date);			
			if(!$result_date){
				echo '0';
				return false;
			}
		
		$view = $this->load_view('email/registration');
		$view->c_id = $customer_id.'_'.$q_id;	
			
		$html = $view->run();		
		$subject = 'Contest registration';
		$email = 'misha818m@gmail.com';
		
		$this->lib->addons->tours->sendmail($subject, $html, $email);	
			
		echo '1';
		return true;
	}
	

	
	public function action_competition(){
		$this->app->set_template('contest/competition');
		$view = $this->load_view('contest/competition');
		
		echo $view->run();
		return true;
	}
	
	public function action_ax_user(){
		
		if (!$this->lib->filter->post('name') OR !$this->lib->filter->post('id') OR !$this->lib->filter->post('comment')) {
			echo '0';
			return false;
		}
		echo 'done';
		
	}
	
	public function action_vote($owner=NULL){
		


		$this->app->set_template('contest/vote');
		$view = $this->load_view('contest/vote');

		if (!$this->app->alias() AND !$owner) {
			$view->no_alias = $this->app->language('wrong_link');
			$view->owner = '0';
			echo $view->run();
			return true;
		}
		
		if($owner) {
			$view->owner = $owner;
		} else {
			$view->owner = '0';
		}	
			
			
		  
		$db = $this->lib->mysql;
		$lang = $this->app->language();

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
				  `date`.`end_date`,
				  `date`.`start_time`,
				  `date`.`end_time`,
				  (SELECT   COUNT(`id`) FROM `vote` WHERE `info_q_id`= `q_id`) AS `vote_num`,
				   `alias`.`".$lang."` AS `alias`,
                   `social`.`social`  				   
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
					ON `date`.`client_id` = `info_q`.`id`	
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id` 
				  LEFT JOIN `social` 
					ON `social`.`customer_id` = `customer`.`id` 			
				WHERE  `info_q`.`status` = '6'
				AND `info_q`.`id` = '".$this->lib->url->params('id')."'		
				GROUP BY `info_q`.`id` 
				  ";
				  
		  
		$result = $db->query($sql);  
		  
		  
		$view->result = $result;
		
			echo $view->run();
			return true;
		
		// $this->app->redirect($this->lib->url->base_url().'fb-login/id/'.$this->app->alias());
		
		
	}
	
	public function action_join(){
		
		$this->app->set_template('contest/join');
		$view = $this->load_view('contest/join');
		
		echo $view->run();
		return true;
		
	}
	
	
	
	
	public function action_test(){
		
		
		
		
		
		// echo date('Y-m-d', $t);
		exit;
		
		$view = $this->load_view('email/registration');
		$view->c_id = '48_52';
		
		echo $view->run();
		return true;
		
		
		
	}	
	
	
	
}	