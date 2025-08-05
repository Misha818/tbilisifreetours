<?php

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class info_addon extends addon {
	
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
	// Add Question
	*/

	public function action_add_info_q() {
		
		$this->authorisation();

		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/add_info_q');
	
		echo $view->run();
		return true;
	}
	
	public function action_ax_add_info_q() {
		$this->authorisation();

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('type')) {
			echo '3';
			return false;			
		}

		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "INSERT INTO `info_q` SET 
							 `type_id` = '".$this->lib->filter->post('type')."',
							 `text_".$this->app->language()."` = '".$this->lib->filter->post('text')."',
							 `status` = '0' ";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
							 
		
		echo '1';
		return true;
	}
	
	
	
	public function action_add_info_type() {
		
		$this->authorisation();

		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/add_info_type');
	
		echo $view->run();
		return true;
	}
	
	public function action_ax_add_info_type() {
		$this->authorisation();

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('type')) {
			echo '2';
			return false;			
		}
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "INSERT INTO `info_type` SET 
							 `type` = '".$this->lib->filter->post('type')."',
							 `status` = '1' ";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
							 
		
		echo '1';
		return true;
	}
	
	
	// Add answer
	public function action_ax_add_info_a() {
		$this->authorisation();
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('id_q')) {
			echo '0';
			return false;			
		}
		
		
		$path = TK_CUSTOM_PATH.'images';	
		$name = $this->lib->file->uname();

		$upload = $this->lib->file->upload($path, 'my-file');
		
		if (!$upload) {
			$upload = '';
		}
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "INSERT INTO `info_a` SET 
							 `img` = '".$upload."',
							 `text_".$this->app->language()."` = '".$this->lib->filter->post('text')."',
							 `add_user_id` = '".$user_id = $this->lib->session->get('id', 'user')."',
							 `status` = '1' ";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
		
		$insert_id = $db->insert_id($result);
		$sql_a = "SELECT `answer_ids` FROM `info_q` WHERE `id` = '".$this->lib->filter->post('id_q')."' ";	
		$result_a = $db->query($sql_a);
		if (!$result_a) {
			echo '0';
			return false;
		}	
		
		$row = $db->assoc($result_a);
		if ($row['answer_ids'] == '') {
			$answer_ids = $insert_id;
		} else {
			$answer_ids = $row['answer_ids'].','.$insert_id;
		}

		$sql_q = "UPDATE `info_q`
					SET 
					  `answer_ids` = '".$answer_ids."',
					  `status` = '1'
					WHERE `id` = '".$this->lib->filter->post('id_q')."';";
		$result_q = $db->query($sql_q);
		if (!$result_q) {
			echo '0';
			return false;
		}	
					
		echo '1';
		return true;
	}
	
	public function action_add_info_a() {
		$this->authorisation();
		if (!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		
		
		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/add_info_a');
			
		$view->id_q = $this->lib->url->params('id');
		echo $view->run();
		return true;	
		
	}
	
	public function action_ax_add_answer() {
		// $this->authorisation();
		
		
		// if ($this->lib->filter->post('test')) {
			
			// $path = TK_CUSTOM_PATH.'images';	
			// $name = $this->lib->file->uname();

			// $upload = $this->lib->file->upload($path, 'my-file');
				
			// echo $this->lib->filter->post('test');
			// return false;
		// }
		
		if (!$this->lib->filter->post('id')) {
			echo '0';
			return false;
		}
		
	
		
		if (!$this->lib->filter->post('order')) {
			$order = '1';
		} else {
			$order = $this->lib->filter->post('order');
		}
		
		
		$q_id = $this->lib->filter->post('id');
		$lang = $this->app->language();
		
		if (!$this->lib->filter->post('text') AND !$this->lib->filter->post('file_type')) {
			echo '0';
			return false;
		}
		
		$file_url = '';
		
		
		$db = $this->lib->mysql;
		
		
		$sql_q = '';
		if ($this->lib->filter->post('file_type')) {
			if ($this->lib->filter->post('file_type')=='1') {
				
				$path = TK_CUSTOM_PATH.'images';	

				// $name = $this->lib->file->uname();
				// echo $filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);

				$detectedType = $_FILES['my-file']['type'];
				$fArr = explode('/', $detectedType);
				$type = $fArr['1'];
				$filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);
				$filename = $filename.'.'.$fArr['1'];
				
				$sql_filename = "SELECT
								  `id`,
								  `name`,
								  `type_id`,
								  `status`
								FROM `file_url`
								WHERE `name` = '".$filename."'
								AND `type_id` = '1'
								LIMIT 0, 1000;";
								
				$result_filename = $db->query($sql_filename);
				if($db->num_rows($result_filename)>0){
					echo '2';	
					return false;		
				}
				
				
				$upload = $this->lib->file->upload($path, 'my-file');
				
				$file_name = $upload;
				$sql_f = "INSERT INTO `file_url` SET
									 `name` = '".$file_name."',
									 `type_id` = '1',
									 `status` = '1'
				";
				
				$result_f = $db->query($sql_f);	
				$file_url = $db->insert_id($result_f);
		
			}
			
			if ($this->lib->filter->post('file_type')=='2') {
				if (!$this->lib->filter->post('send_file_url')){
					echo '2';
					return false;
				}
				$file_url = $this->lib->filter->post('send_file_url');
			}
			
			if ($this->lib->filter->post('file_type')=='3') {
				if (!$this->lib->filter->post('youtube_link')){
					echo '3';
					return false;
				}
				
				if (!$this->lib->filter->post('description')){
					echo '4';
					return false;
				}
				
				$y_link = trim($this->lib->filter->post('youtube_link'));
				$arr_y = explode('?v=', $y_link);
				$arr_y['1'];
				$sql_Y_S = "SELECT* FROM `file_url` WHERE `type_id` = '3' AND `name` = '".$arr_y['1']."'";
				$result_Y_S = $db->query($sql_Y_S);	
				if($db->num_rows($result_Y_S)>0) {
					echo '5';
					return false;
				}
				
				$sql_Y = "INSERT INTO `file_url` SET
									 `name` = '".$arr_y['1']."',
									 `type_id` = '3',
									 `description` = '".$this->lib->filter->post('description')."',
									 `status` = '1'
				";
				
				$result_Y = $db->query($sql_Y);	
				$file_url = $db->insert_id($result_Y);
		
			}
				
		}
		 $file_url;
		
		
	 	 $sql = "INSERT INTO `info_a` SET
				 `text_".$lang."` = '".$this->lib->filter->post('text')."',
				 `file_url` = '".$file_url."',
				 `add_user_id` = '".$this->lib->session->get('id', 'user')."',
				 `order` = '".$order."',
				 `status` = '1'";
		$result = $db->query($sql);	
		if(!$result) {
			echo '0';
			return false;
		}
		$id_a = $db->insert_id($result);

			$sql_order = "SELECT `info_q`.`answer_ids`, `info_a`.`order`, `info_a`.`id` FROM `info_q` LEFT JOIN `info_a` ON FIND_IN_SET(`info_a`.`id`, `info_q`.`answer_ids`) 
						  WHERE `info_q`.`id` = '".$this->lib->filter->post('id')."'
						  ORDER BY `info_a`.`order` ASC
						  ";
			$result_order = $db->query($sql_order);
			if(!$result_order) {
				echo '0';
				return false;
			}
			$num = $db->num_rows($result_order);
			
			$new_order = $order;
			while($row_order = $db->assoc($result_order)){
				
				if($row_order['order'] == $new_order) {
					$new_order = $row_order['order']+1;
					$sql_update = " UPDATE `info_a`
									SET `order` = '".$new_order."'  
									WHERE `id` = '".$row_order['id']."';
									";
					$result_update = $db->query($sql_update);
				}
				// $row_order
			}
		
		$sql_select = "SELECT `info_q`.`answer_ids` FROM `info_q` WHERE `id` = '".$this->lib->filter->post('id')."' ";
		$result_select = $db->query($sql_select);
		$row_select = $db->assoc($result_select);
		
		if ($row_select['answer_ids']==''){
			$ord = $id_a;
		} else {
			$ord = $row_select['answer_ids'].','.$id_a;
		}
			
		// echo $ord; exit;
		// // echo  "UPDATE `info_q` SET `answer_ids` = '".."' WHERE `id` = '".$this->lib->filter->post('id')."'";
		$Qsql = "UPDATE `info_q` SET `answer_ids` = '".$ord."' WHERE `id` = '".$this->lib->filter->post('id')."'; ";
		$Qresult = $db->query($Qsql);
		if(!$Qresult) {
			echo '0';
			return false;
		}
		
		echo '1';
		return true;	
		
	}
	
	
	public function action_ax_a_modal() {
		
		// $this->authorisation();
		if (!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		
		$arr = explode('_', $this->lib->url->params('id'));
		if (!$arr['1']) {
			$order = '1';
		} else {
			$order = $arr['1'];
		}
			
		
		$q_id = $arr['0'];
		$lang = $this->app->language();
		
		
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `text_".$this->app->language()."` FROM `info_q` WHERE `id` = '".$q_id."' ";
		$result = $db->query($sql);
		$row = $db->assoc($result);
		

		$html = '

			  <div class="modal"  style="display:none;">
				
				<div style="">
					<h3 style="text-alighn: center; color:#4caf50">'.$row['text_'.$this->app->language()].'</h3>
				</div>
				<form id="data" method="post" enctype="multipart/form-data">
					<input type="hidden" name="order" id="order" value="'.$order.'" />
					<input type="hidden" name="q_id" id="q_id" value="'.$q_id.'"   />
					
					<textarea name="text" id="text" class="textarea"  ></textarea>
					
					'.$this->lib->addons->sys->get_file_type().'	
					<span id="file_type" ></span>
					<span id="file_options"></span>	
					
				</form>

			<button class="submit">submit</button>		
			<div class="loader show" style="display:none">'.$this->app->language('Loading...').'</div>


			  </div>	 
				
';
		
		echo $html;
		return true;
		
		
	}
	
	
	public function action_ax_edit_a_modal() {
		
		// $this->authorisation();
		if (!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		
		$arr = explode('_', $this->lib->url->params('id'));
		if (!$arr['1']) {
			$order = '1';
		} else {
			$order = $arr['1'];
		}
			
		
		$q_id = $arr['0'];
		$lang = $this->app->language();
		
		
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `text_".$this->app->language()."` FROM `info_q` WHERE `id` = '".$q_id."' ";
		$result = $db->query($sql);
		$row = $db->assoc($result);
		
		$sql_order = "SELECT 
						  GROUP_CONCAT(`info_a`.`order`) AS `order`  
						FROM
						  `info_q` 
						  LEFT JOIN `info_a` 
							ON FIND_IN_SET(
							  `info_a`.`id`,
							  `info_q`.`answer_ids`
							)  
						WHERE `info_q`.`id` = '".$arr['0']."' 
					 ";
		$R_order = $db->query($sql_order);
		$row_order = $db->assoc($R_order);
		$arr_order = explode(',', $row_order['order']);
		$file='';
		$selected='';
		$main_part = '';
		
		$dropdown=$this->app->language('order');
		
		sort($arr_order);
		$dropdown = $dropdown.'
			
			<select name="new_order" id="new_order">';
			foreach($arr_order AS $key=>$val){
				
				if($val == $arr['1']){$selected = 'selected="selected"';} else{$selected='';}
				$dropdown = $dropdown.'<option value="'.$val.'" '.$selected.'>'.$val.'</option>';
				
			}
		$dropdown = $dropdown.'
			</select>
		';
		
		$main_sql = "SELECT 
					  `info_q`.`id`,  
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_".$lang."` AS `a_".$lang."`,
					  `file_url`.`id` AS `file_url_id`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description`,
					  `file_url_type`.`name`,
					  `file_url_type`.`id` AS `url_type`,
					  `info_q`.`status` 
					FROM
					  `info_q` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`id` = `info_q`.`alias_id` 
					WHERE `info_q`.`id` = '".$arr['0']."' AND  `info_a`.`id` = '".$arr['2']."'
";
		
		$main_result = $db->query($main_sql);
		$row_main = $db->assoc($main_result);
		$main_part = $main_part.'<textarea name="text" id="text" class="textarea"  >'.$this->lib->addons->sys->action_wrap($row_main['a_'.$lang], 'b_l').'</textarea>';
		
		if($row_main['url_type']=='1'){
			$file = '<img src="'.$this->app->app_url().'images/'.$row_main['file_url'].'" style="width: 50%; margin-bottom: 1%; margin-left: 25%;" />
			<input type="text" placeholder="'.$this->app->language('write_image_name').'" name="file_url" id="file_url" value="'.$row_main['file_url'].'" />
			<div id="suggesstion-box"></div>
			<input type="hidden" name="send_file_url" id="send_file_url" value="'.$row_main['file_url_id'].'" />';
		}
		if($row_main['url_type']=='3'){
			$file = '<iframe width="420" height="250" src="https://www.youtube.com/embed/'.$row_main['file_url'].'"></iframe>
			<textarea placeholder="'.$this->app->language('post_an_url').'" name="youtube_link" id="youtube_link" class="textarea" style="width: 98%; height: 60px" >'.$row_main['file_url'].'</textarea>
			<input value="'.$row_main['description'].'" type="text" name="description" id="description" placeholder="'.$this->app->language('video_title').'" >';
		}
		
		$html = '

			  <div class="modal"  style="display:none;">
				
				<div style="">
					<h3 style="text-alighn: center; color:#4caf50">'.$row['text_'.$this->app->language()].'</h3>
				</div>
				<form id="data" method="post" enctype="multipart/form-data">
					<input type="hidden" name="q_id" id="q_id" value="'.$q_id.'"   />
					<input type="hidden" name="order" id="order" value="'.$arr['1'].'"   />
					<input type="hidden" name="a_id" id="a_id" value="'.$arr['2'].'"   />
					
					'.$main_part.'
					
					'.$this->lib->addons->sys->get_file_type($row_main['url_type']).'	
					
					<span id="file_type" ></span>
					<span id="file_options">'.$file.'</span>	
					<br />
					'.$dropdown.'
				</form>

			<button class="edit">submit</button>		
			<div class="loader show" style="display:none">'.$this->app->language('Loading...').'</div>


			  </div>	 
				
';
		
		echo $html;
		return true;
		
		
	}
	
	public function action_upload() {
		$path = TK_CUSTOM_PATH.'images';	
		$this->lib->file->upload($path, 'my-file');
		
	
	}
	public function action_file_test() {
		// // $this->authorisation();
		// if (!$this->lib->url->params('id')) {
			// echo '0';
			// return false;
		// }
		
		
		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/file_test');
			
		$view->id_q = $this->lib->url->params('id');
		echo $view->run();
		return true;	
		
	}
	
	
	public function action_questions() {
		$this->authorisation();
		$db = $this->lib->mysql;

		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/questions');
	
		$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_en`,
				  `info_q`.`text_ru`,
				  `info_q`.`text_tr`,
				  `info_type`.`type`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id` 
				ORDER BY `info_q`.`id` DESC 
				LIMIT 0, 100 ";
				

		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}
				
		$view->result = $result;
		echo $view->run();
		return true;	
		
	}
	
	public function action_question_details() {
		$this->authorisation();
		if(!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		
		$this->app->set_template('info/question_details');
		$view = $this->load_view('info/question_details');
		
		$db = $this->lib->mysql;
		
		echo	 	$sql = "SELECT 
					  `info_q`.`id`,
					  `info_q`.`text_en` AS `q_en`,
					  `info_q`.`text_tr` AS `q_tr`,
					  `info_q`.`text_ru` AS `q_ru`,
					  `info_q`.`answer_ids`,
					  `alias`.`en` AS `alias_en`,
					  `alias`.`tr` AS `alias_tr`,
					  `alias`.`ru` AS `alias_ru`,
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_en` AS `a_en`,
					  `info_a`.`text_tr` AS `a_tr`,
					  `info_a`.`text_ru` AS `a_ru`,
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url_type`.`name`,
					  `file_url_type`.`id` AS `url_type`,
					  `info_q`.`status` 
					FROM
					  `info_q` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`id` = `info_q`.`alias_id` 	
				WHERE `info_q`.`id` = '".$this->lib->url->params('id')."'			
				ORDER BY `info_a`.`order` ASC 
				LIMIT 0, 100 ";
				
			$result = $db->query($sql);
			echo '<br />';
			echo $db->num_rows($result); 
			if (!$result) {
				echo '0';
				return false;
			}
					
			$view->result = $result;
			echo $view->run();
			return true;		
	
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	public function action_info_q() {
		// $this->authorisation();
		$db = $this->lib->mysql;
		$where = '';
		if ($this->app->alias()) {
			
			// $sql_alias = "SELECT `".$this->app->language()."` FROM `alias` WHERE `".$this->app->language()."` = '".$this->app->alias()."' ";
			// $result = 
			$where = "WHERE  `info_q`.`id` = '".$this->lib->url->params('id')."' ";
		}
			$where = "WHERE  `info_q`.`id` = '".$this->lib->url->params('id')."' ";
		
		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/info_q');
	
	 	$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_".$this->app->language()."` AS `text_q`,
				  `info_type`.`type`,
				  `info_a`.`text_".$this->app->language()."` AS `text_a`,
				  `info_a`.`file_url`,
				  `info_q`.`order`,
				  `info_q`.`status` 
				FROM
				  `info_q` 
				  LEFT JOIN `info_a` 
					ON FIND_IN_SET(
					  `info_a`.`id`,
					  `info_q`.`answer_ids`
					) 
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id` 
				".$where."	
				ORDER BY `info_q`.`id` DESC 
				LIMIT 0, 100 ";
				

		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}
				
		$view->result = $result;
		echo $view->run();
		return true;	
		
	}
	
	// Edit Question
	public function action_ax_edit_q() {
		// $this->authorisation();
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('question')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('alias')) {
			echo '3';
			return false;			
		}
		$alias = $this->lib->filter->post('alias');
		
		$db = $this->lib->mysql;
		$lang = $this->lib->filter->post('lang');
		
		
		$file = TK_CUSTOM_PATH.'config/aliases.ini';
		$homepage = $this->lib->file->read($file);
		if (strpos($homepage, '['.$alias.']')) {
			echo '4';
			return false;
		}
		
		$content = PHP_EOL .'['.$alias.']'. PHP_EOL .'language_prefix='.$lang.''. PHP_EOL . 'id_addon='.$this->id().''. PHP_EOL .'action=answers'. PHP_EOL .'params=id/'.$this->lib->filter->post('q_id').''. PHP_EOL .';---------------';
		$this->lib->file->append($file, $content);
		
		$sql = "SELECT   `info_q`.`alias_id` FROM  `info_q`  WHERE `id` = '".$this->lib->filter->post('q_id')."' ";
		$result = $db->query($sql);
		if(!$result) {
			echo '0';
			return false;
		}
		$row = $db->assoc($result);
		
		if ($row['alias_id']=='0' OR !$row['alias_id']) {
			 $sql_a = "INSERT INTO `alias` SET  `".$lang."` = '".$this->lib->filter->post('alias')."' ";
			 $result_a = $db->query($sql_a);
			 $alias_id = $db->insert_id($result_a);
		} else {
			 $sql_a = "UPDATE `alias` SET `".$lang."` = '".$this->lib->filter->post('alias')."' WHERE `id` = '".$row['alias_id']."'";
			 $result_a = $db->query($sql_a);
			 $alias_id = $this->lib->filter->post('alias_id');
		}

		if(!$result_a) {
			echo '0';
			return false;
		}
		
		
	 	$sql_q =   "UPDATE `info_q`
					SET 
					  `text_".$lang."` = '".$this->lib->filter->post('question')."', 
					  `alias_id` = '".$alias_id."'
					  
					WHERE `id` = '".$this->lib->filter->post('q_id')."';";
					
		$result_q = $db->query($sql_q);
		if(!$result_q) {
			echo '0';
			return false;
		}	
		
	
		echo '1';
		return true;
			
	}
	
	
	public function action_test(){
		$str = '<a href="http://www.w3schools.com">Go to w3schools.com</a>';
echo  htmlspecialchars_decode($str);
exit;
		
		$file = TK_CUSTOM_PATH.'config/aliases.ini';
		$content = PHP_EOL .'[Kutaisi-Tbilisi-train-bus]'. PHP_EOL .'language_prefix=en'. PHP_EOL . 'id_addon=info'. PHP_EOL .'action=info_q'. PHP_EOL .'params=id/3'. PHP_EOL .';---------------';
		$homepage = $this->lib->file->read($file);

		echo $homepage;
	}
	
	// Question modal
	public function action_ax_q_modal() {
		// $this->authorisation();
		$get = $this->lib->url->params('id');	
		if(!$get) {
			echo '0';
			return false;
		}
		
		$arr = explode('_', $get);
		$arr_lang = $this->app->allowed_languages();
		$title='';
		$str = '';
		
		foreach($arr_lang AS $key=>$val){
			$str = $str.'`info_q`.`text_'.$key.'`,';	
					
		}
		
		$db = $this->lib->mysql;
		$sql = "SELECT 
				  ".$str."
				  `alias`.`id` AS `alias_id`,
				  `alias`.`".$arr['1']."` 
				FROM
				  `info_q` 
				 LEFT JOIN `alias`
				 ON `alias`.`id` = `info_q`.`alias_id`
				 WHERE `info_q`.`id` = '".$arr['0']."' 
				";
		$result = $db->query($sql);
		$row = $db->assoc($result);
		$this->app->set_language($arr['1']);
		if($row['text_'.$arr['1']]) {
			$title=$row['text_'.$arr['1']];
		} else {
			foreach($arr_lang AS $key=>$val){
				if($key!==$arr['1']) {
					
				$title = $title.$row['text_'.$key].'-';	
				}
					
			}
		}
		
		$html = '

  <div class="modal"  style="display:none;">
    
	<div style="">
		<h3 style="text-alighn: center; color:#4caf50">'.$title.'</h3>
	</div>
	<form id="myForm" >
		<input type="hidden" name="alias_id" value="'.$row['alias_id'].'"  >
		<input type="hidden" name="q_id" value="'.$arr['0'].'"  >
		<input type="hidden" name="lang" value="'.$arr['1'].'"  >
		<input type="text" value="'.$row['text_'.$arr['1']].'" placeholder="'.$this->app->language('question').'" name="question" id="question" >
		<input type="text" value="'.$row[$arr['1']].'" placeholder="'.$this->app->language('alias').'" name="alias" id="alias" >
	</form>
		
	
		
<div class="send_q show">'.$this->app->language('submit').'</div>
<div class="loader show" style="display:none">'.$this->app->language('Loading...').'</div>


  </div>	 
	
';
		echo $html;
		return true;
		
		
		
	}
	
	
	
	
	// public function action_home() {
		
		// // $this->authorisation();
		// // $user_id = $this->lib->session->get('id', 'user');
		// $user_id = '1';
		
		// $this->app->set_template('info/home');
		// $view = $this->load_view('info/home');
		
		// $db = $this->lib->mysql;
		
		// $sql = "SELECT 
		  // `id`,
		  // `username`,
		  // `firstname_hy`,
		  // `lastname_hy`,
		  // `lang_ids`,
		  // `status` 
		// FROM
		  // `user` 
		// WHERE `id` = '".$db->escape($user_id)."';
		// ";
		// $result = $db->query($sql);
		
		// if ($db->num_rows($result) > 0) {
			// $row = $db->assoc($result);
			// $view->main = $row['id'];
			// $view->firstname = $row['firstname_hy'];
			// $view->lastname = $row['lastname_hy'];
			// $view->lang_ids = $row['lang_ids'];
		// }
		// echo $view->run();
		// return true;
		
	// } // End of Add word
	

	
	
}