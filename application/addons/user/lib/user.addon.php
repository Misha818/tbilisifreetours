<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class user_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
		
	}

	/*
	// Check authorisation
	// Passive mode $type = '1'
	// Active mode $type = '2'
	*/
	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		
		if (!$this->auth()) {
			$this->app->redirect($this->lib->url->url('user', 'login'));
			return true;
		}
		
		$array = $this->lib->session->get('sec',  'user');
		
		if ($addon === NULL) {
			$addon = $this->app->id_addon();
		}
		
		if ($action === NULL) {
			$action = $this->lib->url->action();
		}
		
		if (isset($array[md5($addon)])) {
		
			if (!in_array(md5($action),$array[md5($addon)])) {
				if ($type == '1') {
					$this->app->redirect($this->lib->url->url('user', 'login'));
					return true;
				} else {
					return false;
				}
			}
		
		} else {
			$this->app->redirect($this->lib->url->url('user', 'logout'));
			return true;
		}
		return true;
		
	}
	
	
	public function action_index() {

		// $this->authorisation();
		
		$this->action_dashboard();
		return true;
	}
	
	private function permissions($user_id) {
	
		$lang = $this->app->language();
		if (!$this->lib->valid->digits($user_id)) {
			return false;
		}
		$db = $this->lib->mysql;
		$sql = "SELECT 	permission.name_".$lang." AS name ,
						permission.description_".$lang." AS description ,
						permission.addon,
						permission.action,
						permission.icon,
						permission.type
					FROM `permission`, `role`
						
						LEFT JOIN `user` 
					ON user.role_id = role.id
						WHERE 
					user.id = ".$user_id." 
					AND `permission`.`status` = 1
					AND `role`.`status` = 1
					AND user.status = 1
					AND  FIND_IN_SET(permission.id, role.permission_ids)
					ORDER BY permission.order, permission.name_".$lang."
				";
				
		$result = $db->query($sql);

		if (!$result) {
			return false;
		}		
		
		if ($db->num_rows($result)>0) {
			return $result;
		}
	}
	
	public function action_dashboard() {
		
		
		$this->app->set_template('dashboard');
		$view = $this->load_view('dashboard');
		
		$username = $this->lib->session->get('id', 'user');
		$result = $this->permissions($username);
		if ($result) {
			$view->result = $result;
		}
		echo $view->run();
		return;
	}
	
	public function print_menu() {
		
	/*	if(!$this->auth()) {
			$this->app->redirect($this->lib->url->url($this->id, 'login'));
			return true;
		}	*/
		
//		$user = 1;
		
		$username = $this->lib->session->get('id', 'user');
		$view = $this->load_view('menu');
		$result = $this->permissions($username);
		if ($result) {
			$view->result = $result;
		}
		echo $view->run();
		return;
	}
	
	public function access_denied() {
		
		$this->authorisation();
		
	//	$this->app->set_template('admins.index');
	
		$view = $this->load_view('access_denied');
		echo $view->run();
		return;
	}
/*	
	public function check_role($id_addon = NULL) {
	
		if(is_null($id_addon)) {
			$id_addon = $this->app->id_addon();
		}
	
		$id_role = $this->lib->session->get('id_role', 'user');
	
		// 1. Manager
		if($id_role == 1) {
			return true;
		}
		
		// 2. Editor
		if($id_role == 2) {
		   if($id_addon != 'admins') {
		   		return true;
		   } else {
		   		return false;
		   }
		}
		
		// 3. Technician
		if($id_role == 3) {
		   if($id_addon == 'customers' or $id_addon == 'customer_notes') {
		   		return true;
		   } else {
		   		return false;
		   }
		}
		
		return false;
	} // end func check role
*/	
	private function auth($key = NULL) {
		if($this->lib->session->get('username', 'user') == '') {
			return false;
		}
		
		if($this->lib->session->get('id', 'user') == '') {
			return false;
		}
		
		if($this->lib->session->get('auth', 'user') != $this->hash($this->lib->url->base_url())) {
			return false;
		}
		
		if(!is_null($key)) {
			return $this->lib->session->get($key, 'user');
		}

		
		return true;
	}
	
	public function action_login() {
		
		if($this->auth()) {
			$this->app->redirect($this->lib->url->url($this->id, 'index'));
			return true;
		}
		
		$message = false;
		
		$this->lib->html->set_title('Login');
	//	$this->app->set_template('admins.login');
		
		$view = $this->load_view('login');
		
		if($this->app->request_method() != 'POST') {
			echo $view->run();
			return true;
		}
		
		$username = $this->lib->filter->post('username');
		$username = $this->lib->filter->strip_chars($username, array('.','_'));
		$password = $this->lib->filter->post('password');
			 
		if($username == '' or $password == '') {
			$view->message = 'You were not logged in because you entered an invalid username/password combination. ';
			echo $view->run();
			return false;
		}
		
		$db = $this->lib->mysql;
		$password = $this->hash($password);
		
		 $sql = "select * from `user` 
					where `username` = '".$db->escape($username)."' 
					and `password` = '".$db->escape($password)."' 
					and `status` = '1'
					limit 1
					";
		$account = $db->fetch_assoc($sql);
		
		if(!isset($account['username']) or !isset($account['password']) or $account['username'] != $username or $account['password'] != $password) {
			echo $view->run();
			return false;
		}
		
		if($account['status'] == -1) {
			$view->message = 'Your account suspended';
			echo $view->run();
			return false;
		}
		
		if($account['status'] == 0) {
			$view->message = 'Your account is not active';
			echo $view->run();
			return false;
		}
		
		$result = $this->permissions($account['id']);
		
		if (!$result) {
			$view->message = 'You were not logged in because you entered an invalid username/password combination. aaaaaaaa';
			echo $view->run();
			return false;
		}
		
		$per = array();
		
		while ($row = $db->assoc($result)) {
		 	$per[$this->hash($row['addon'])][] = $this->hash($row['action']);
		}
		$lang = $this->app->language();
		$firstname = 'firstname_'.$lang; 
		$lastname = 'lastname_'.$lang; 
		
		
		$this->lib->session->set('username', $username, 'user');
		$this->lib->session->set('id', $account['id'], 'user');
		$this->lib->session->set('name',$account[$firstname].' '.$account[$lastname] , 'user');
		$this->lib->session->set('auth', $this->hash($this->lib->url->base_url()), 'user');
		$this->lib->session->set('sec', $per, 'user');
		
		$this->app->redirect($this->lib->url->url($this->id, 'index'));
		return true;
	}
	
	public function action_logout() {
		
		if($this->auth()) {
			$this->lib->session->remove_section('user');
		}	

		$this->action_login();
		return true;
	}

	public function write_log($message) {
		if(!is_object($this->_log)) {
			$username = $this->lib->session->get('username', 'user');
			
			if($username == '') {
				$username = '_unknown_';
			}
			
			$this->_log = $this->lib->log->instance('admin.'.$username.'.log');
		}
		
		$this->_log->write($message);
	}
	
	public function hash($data) {
		return md5($data);
	}
	
	public function action_reset_password() {
		
		if($this->auth()) {
			$this->app->redirect($this->lib->url->url($this->id, 'index'));
			return true;
		}
		
		// $this->app->set_template('admins.login');
		$view = $this->load_view('reset_password');
		
		if($this->app->request_method() != 'POST') {
			echo $view->run();
			return true;
		}
		
		$email = $this->lib->filter->post('email');
		
		if($this->lib->valid->email($email) == false) {
			$view->message = 'Please insert valid e-mail address!';
			echo $view->run();
			return true; 
		}
		
		$db = $this->lib->mysql;
		
		$account = $db->fetch_assoc("select * from user 
									where email = '".$db->escape($email)."' and status = 1
									limit 1
									");
		
		$view->email = $email;
		
		if(!isset($account['username']) or $account['username'] == '') {
			$view->message = 'We cannot process your request because your entered e-mail address is not recognized.';
			echo $view->run();
			return false; 
		}
		
		$new_password = $this->lib->data->create_password();
		
		$e = $this->lib->email;
		$e->configure(array('mailtype' => 'html'));
		
		$e->from($this->app->config('support_email'));
		$e->from($account['email'], 'LANGUAGE system');
		$e->to($email);
		$e->subject('Password reset');
		
		$ebody = $this->load_view('email_templates/reset_password', 
									array(
										'username' => $account['username'],
										'password' => $new_password,
										'support_email' => $this->app->config('support_email'),
										'website_url' => $this->lib->url->url('user', 'login'), //$this->app->config('url'),
									));
		$e->html($ebody->run());
		$e->send();
		
		$view->message = 'Success! Your password has been changed and e-mailed to: '.$email.'.';
		
		$db->query("update user set password='".$db->escape($this->hash($new_password))."' 
							where email = '".$db->escape($email)."' 
							limit 1
						 ");
		
		echo $view->run();
		return true;
	}
	
	public function action_manage_account() {
		
		if(!$this->auth()) {
			$this->action_login();
			return false;
		}
	
		// $this->app->set_template('admins.index');
		$view = $this->load_view('manage_account');
		
		$db = $this->lib->mysql;
		
		$id = $this->auth('id');
		$view->username = $this->auth('username');
		
		$view->title = 'Manage account';
		$view->button_label = 'Update';
		$view->assign_role = false;
		$view->assign_login = false;
		$view->show_username = true;
			
		$lang = $this->app->language();
		$first_name = 'firstname_'.$lang;
		$last_name = 'lastname_'.$lang;
			
			
		if($this->app->request_method() != 'POST') {
			
			$account = $db->fetch_assoc("select * from admins 
									where id = '".$db->escape($id)."'  
									limit 1
									");
			
			
			$view->first_name = $account[$first_name];
			$view->last_name = $account[$last_name];
			$view->email = $account['email'];
			echo $view->run();
			return true;
		}

		$Pfirst_name = $this->lib->filter->post('first_name');
		$Plast_name = $this->lib->filter->post('last_name');
		$email = $this->lib->filter->post('email');
		$password = $this->lib->filter->post('password');
		$repeat_password = $this->lib->filter->post('repeat_password');
		
		$view->first_name = $this->lib->filter->encode_html_entities($Pfirst_name);
		$view->last_name = $this->lib->filter->encode_html_entities($Plast_name);
		$view->email = $this->lib->filter->encode_html_entities($email);
		
		$update = true;
		
		$messages = array();
		
		if($this->lib->valid->email($email) == false) {
			$messages[] = 'Invalid email address';
			$update = false;
		}
		
		if($this->lib->valid->password_strength($password) == -1 and $password != '') {
			$messages[] = 'Invalid password';
			$update = false;
		}
		
		if($password != '' and $password != $repeat_password) {
			$messages[] = 'Password confirmation not much';
			$update = false;
		}
		
		if($password != '') {
			$password_sql = "password='".$this->hash($password)."', ";
		} else {
			$password_sql = '';
		}
		
		$view->error_messages = $messages;
		
		if($update == true) {
			
			$db->query("UPDATE user set 
						".$first_name." = '".$db->escape($Pfirst_name)."',
						".$last_name." = '".$db->escape($Plast_name)."',
						". $password_sql . "
						email='".$db->escape($email)."' 
						where id = '".$db->escape($id)."'   
						");
			
			$view->success_message = 'Account updated';
			
		}
		echo $view->run();
		
	} // end func action_manage_account
	
	public function footer() {
		
		$view = $this->load_view('footer');
		echo $view->run();
	}
	
	public function head_menu() {
		
		$view = $this->load_view('head_menu');
		$view->name = $this->lib->session->get('name', 'user');
		echo $view->run();
	}

	public function logo() {
		
		$view = $this->load_view('logo');
		echo $view->run();
	}

} // end class!
?>