<?php
	
/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');


class sys_addon extends addon {
	
	protected $_log = NULL;
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
		$this->app->set_mode(TK_BACKEND);
		//$this->lib->addons->backend->init();
	}

	public function authorisation($addon = NULL, $action = NULL, $type = '2' ) {
		return $this->lib->addons->user->authorisation($addon, $action, $type);
	}

	
	
	
	
	
	
		public function action_ax_get_reg_form() {
			
			
			
			if($this->app->request_method() != 'POST') {
				echo '0';
				return false;
			}

				
			if	(!$this->lib->filter->post('visitdate')){
				echo '2';
				return false;			
			}
			
			if	(!$this->lib->filter->post('tour')){
				echo '0';
				return false;			
			}
			
			$view = $this->load_view('book_form');
			
			$array = explode('/',$this->lib->filter->post('visitdate'));
			$visitdate	= $array[2].'-'.$array[1].'-'.$array[0];
		
		
			$db = $this->lib->mysql;
			
			$sql = "
					SELECT 
					  SUM(`participant_number`.`number`) AS `participant_number` 
					FROM
					  `event` 
					  LEFT JOIN `participant_number` 
						ON `participant_number`.`event_id` = `event`.`id` 
					WHERE `event`.`date` = '".$visitdate."' 
					  AND `event`.`type_id` = '".$this->lib->filter->post('tour')."' 
					";
					
			$result = $db->query($sql);
				
			$view->result = $result;
		
			echo $view->run();
			return true;
		
		}
		
		
			
		
		public function action_get_reg_form() {
			
			
		}
	
	
	function main_color() {
		// echo '#f0008d';
		echo '#ec8238';
	}
	
	
	
	
	public function avaliable_languages() {
	
			$this->lib->Mobile_Detect;
			$detect = new Mobile_Detect;	
			
			if ($detect->isMobile() OR $detect->isTablet()) {
			
			
				if ($this->app->language() == 'en') {
					$language = 'ru';
				} else {
					$language = 'en';
				}
					
 
			
			
				$html = '	
				<div id="myLang" class="overlayL"></div>
			
				<span>
					<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="'.$language.'" class="language"  src="'.$this->app->theme_url().'images/small/flag_'.$language.'.png" style="width:15%" >
				</span>	';
			
			
			} else {
				

				
	$db = $this->lib->mysql;

	$sql = "SELECT * FROM `edit_lang` 
	ORDER BY `order` DESC 
	LIMIT 0, 1 ";

	$result = $db->query($sql);
	
	$active_lang = '';
	$lang_html = '';
	$row = $db->assoc($result);
	$arr_langs = $this->app->allowed_languages();
	$i = '';
	
	foreach($arr_langs AS $key => $value) {
		
		
		$arr = explode(' ', $value);
		$val = 	substr($arr['1'], 1, -1);
				
				if($this->app->language() == $key) {
				
				$active_lang = $active_lang.'
					<span class="dropbtn" style="font-size:120%; text-shadow: none; " >
						<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="'.$key.'" class="language" title="'.$val.'" src="'.$this->app->theme_url().'images/small/flag_'.$key.'.png" style="" >
				  </span>
				  ';
			}
			
			
			
			
			
			if($row[$key] !== '' AND $key !== $this->app->language()) {
				
				if ($i == '') {
					$i = 0;	
				}
				
				if($i == 0) {
					$lang_html = $lang_html.'<span class="" style="font-size:120%; text-shadow: none; line-height: 0.1em;">';
				}
				
				$lang_html = $lang_html.'<img data-textonly="true" data-textvisible="true" data-msgtext="Loading..." value="'.$key.'" class="language" title="'.$val.'" src="'.$this->app->theme_url().'images/small/flag_'.$key.'.png" style="" > ';
				
				if($i == 1) {
					$lang_html = $lang_html.'</span>';
					$i = -1;	
				}
				
				$i++;	
					
			}
		
		}	
		
			$html = '
				
				<div class="dropdown" >
				  
				  '.$active_lang.'
				  
					<div class="dropdown-content" style="min-width: 151px; margin-left: -100%; " >
						
						'.$lang_html;
						
						
						
							if ($i % 2 !== 0) {
							  $html = $html.'</span>';
							}
						
					
						
					$html = $html.'</div></div>';
					  
				  
  
				
			}
	
	
		echo $html;


	}
	
	public function get_the_meta_tags($action_id=NULL) {
		if($action_id==NULL) {
			return;
		}
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
	  	$sql = "SELECT
				  `id`,
				  `clients_id`,
				  `title_".$lang."`,
				  `description_".$lang."`,
				  `og_url_".$lang."`,
				  `og_site_name_".$lang."`,
				  `og_image`,
				  `og_video`,
				  `status`
				FROM `meta_tags`
				WHERE `clients_id` = '".$action_id."'
				";
		
		$result = $db->query($sql);
		if(!$db->num_rows($result)>0){
			echo '0';
			return false;
		}
		
		$row = $db->assoc($result);
		
		


		
		return array(
				'title'=>$row['title_'.$lang],
				'description'=>$row['description_'.$lang],
				'fb_title'=>$row['title_'.$lang],
				'fb_description'=>$row['description_'.$lang],
				'fb_url'=>$row['og_url_'.$lang],
				'fb_site_name'=>$row['og_site_name_'.$lang],
				'fb_video'=>$row['og_video'],
				'fb_image'=>$row['og_image']			
			);
	
	
	}
	
	
	
	
	public function action_ax_crop(){
		$view = $this->load_view('modal/crop');
		echo $view->run();
		return true;
	}
	
	
	public function action_ax_modal(){
		$view = $this->load_view('modal/modal');
		echo $view->run();
		return true;
	}
	
	
	function get_tour(){
		
		$db = $this->lib->mysql;
		$sql = "SELECT* FROM `event_type` WHERE `status` = '1'; ";
		$result = $db->query($sql);
		
		
		$html = '<select id="tour" name="tour" class="selectpicker" data-live-search="true" style="font-style:italic;" data-role="none" >
				 <option  value="" style="font-style:italic;" >'.$this->app->language('choose_language_time').'</option>';
				
		

				while($row = $db->assoc($result)) {
					
					$html = $html.'<option value="'.$row['id'].'"  >'.$this->app->language($row['name']).'</option>';
				}
				
				
				
				
				
				
				$html = $html.'</select>';
		echo $html;		
		
		
		
	}
	
	
	public function define_date_time($date=NULL, $time=NULL){
		
		$arr_langs = $this->app->allowed_languages();
		
			$arr_t = NULL;
			if($time){
				$arr_t = explode(':', $time);
			}
				
			
		
			
		foreach($arr_langs AS $key=>$val){
			
				if($key == $this->app->language()){
						
						// Date
						if($date){
							$year_month = date_create($date);
							
							
							if($key == 'en'){
								// $date = date('d', $year_month).', '.$this->app->language(strtolower(date('F', $year_month))).' '.date('Y', $year_month);
								// $date = date('d', $year_month).', '.$this->app->language(strtolower(date('F', $year_month))).' '.date('Y', $year_month);
								$date =  $this->app->language(date_format($year_month, 'D')).', '.$this->app->language(strtolower(date_format($year_month, 'F'))).' '.date_format($year_month, 'j');

							
							}

							if($key == 'ru'){
								$date =  $this->app->language(date_format($year_month, 'D')).', '.date_format($year_month, 'j').' '.$this->app->language(strtolower(date_format($year_month, 'F')));
							}
															
							if($key == 'tr'){
								$date =  $this->app->language(date_format($year_month, 'D')).', '.$this->app->language(strtolower(date_format($year_month, 'F'))).' '.date_format($year_month, 'd');
								// $date = date('d', $year_month).', '.$this->app->language(strtolower(date('F', $year_month))).' '.date('Y', $year_month);
							}
								
								
	
							// $date['month'] = date('M', $year_month);
							// $date['year'] = date('Y', $year_month);
							// $date['date'] = $date['day'].' '.$this->app->language(strtolower($date['month'])).' '.$this->app->language(strtolower($date['year']));
						}
						
						
						// Time
						if($arr_t){
							
								if((int)$arr_t['0']>12){
									$t = (int)$arr_t['0']-12;
									if($t<10) {
										$t = '0'.$t;
									}
									$am_pm = $this->app->language('pm');
								}
								
								if((int)$arr_t['0']==12){
									$t = 12;
									$am_pm = $this->app->language('am');
								}
								
								if((int)$arr_t['0']<12){
									if((int)$arr_t['0']==00){
										$t = 12;
										$am_pm = $this->app->language('pm');
									} else {
										$t = $arr_t['0'];
										$am_pm = $this->app->language('am');
									}
										
								}
								
								
							if($key == 'en' OR $key == 'ru'){
								$time = $this->app->language('at').' '.$t.':'.$arr_t['1'].' '.$am_pm;
							}
							
							if($key == 'tr'){
								$time = $am_pm.' '.$this->app->language('at').' '.$t.':'.$arr_t['1']."'de";
							}
								
							
							
							
						}		
			}
		}	
	
		return array('time'=>$time, 'date'=>$date);
	
	}

	// Get image name
	public function action_wrap($text=NULL, $divisor=NULL, $type=NULL){
		if($text==NULL) {
			return false;
		}
		
		if($type ==NULL) {
			$type='<br />';
		} 
		$arr = explode($divisor, $text);
		$text = '';
		foreach($arr AS $val) {
			$text = $text.$val.$type;
		}
			
		
			
		$text = rtrim($text, $type);

				
		$text = htmlspecialchars_decode($text);
		return $text;
	}
	
	// public function action_instol(){
		
		// $db = $this->lib->mysql;
		// $i = 1;
		// // while($i<13) {
		// // }
			// $sql = "INSERT INTO `numbers` (`event_type_id`, `number`)
					// VALUES ('2','0');";
			// $db->query($sql);		
			// $i++;		
	// }	
		
		
		
	

	
	function pay_complete($array){
		
		
		// print_r($array); exit;
		
		
		if(!$array) {
			return;
		}

		
		
		
		$script = '';	
		foreach($array AS $key => $val){
			
			if($key !== 'payment_status' AND $key !== 'custom') {
				$script = $script.'`'.$key.'` = "'.$val.'", ';	
			}
			
				
				
			if($key == 'custom') {
				$script = $script.'`event_id` = "'.$val.'", ';	
			}
			
			
			
				
			
			if($key == 'payment_status') {
				if($val == 'Completed') {
					$status = '1';
				} else {
					$status = '0';
				}	
			}
					
			
			
			
		}
		
		// print_r($script);
		// exit;
			
			
		$db = $this->lib->mysql;
		
		echo $sql = "UPDATE `sell_history`  SET           
										 ".$script."

										`status` = '".$status."'
									WHERE `event_id` = '".$array['custom']."'
								";	
		$db->query($sql);
		// return true;
		
	}
	
	
	
	public function action_ax_check_out(){
		
		

	
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		if	(!$this->lib->filter->post('name')){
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
		
		
		if	(!$this->lib->filter->post('phone')){
			echo '9';
			return false;			
		}
		
		if	(!$this->lib->filter->post('visitdate')){
			echo '5';
			return false;			
		}
		
		if	(!$this->lib->filter->post('language')){
			echo '6';
			return false;			
		}
		
		if	(!$this->lib->filter->post('price')){
			echo '7';
			return false;			
		}
		
		if	(!$this->lib->filter->post('pay_m')){
			echo '8';
			return false;			
		}
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		
		
		$sql_price = "SELECT `price` FROM `price` WHERE `id` = '".$this->lib->filter->post('price')."'";
		$result_price = $db->query($sql_price);
		if(!$result_price) {
			echo '0';
			return false;
		}
		
		$price_row = $db->assoc($result_price);
		$price = $price_row['price'];
		
		
		$sql = "SELECT* FROM `customer` WHERE `email` = '".$this->lib->filter->post('email')."'";
					
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			
			$row = $db->assoc($result);
			$part_id = $row['id'];
			

				$sql_phone_update = "UPDATE `customer` SET 
										`name` = '".$this->lib->filter->post('name')."', 
										`email` = '".$this->lib->filter->post('email')."', 
										`phone` = '".$this->lib->filter->post('phone')."' 
									WHERE `id` = '".$part_id."'";
			
				$phone_update = $db->query($sql_phone_update);
			
			
		} else {
			
		
		
			$sql = "INSERT INTO `customer`( `name`, `email`, `phone`, `reg_date`) 
					VALUES ('".$this->lib->filter->post('name')."', '".$this->lib->filter->post('email')."', '".$this->lib->filter->post('phone')."',  CONVERT_TZ(NOW(),'+00:00','+10:00') )"	
			;
			
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}
			
			$part_id = $db->insert_id($result);
				
		}
		
			$sql_event_check = "SELECT* FROM `event`
								WHERE 	`type_id` = '".$this->lib->filter->post('product')."' 
										and `date` = '".$this->lib->filter->post('visitdate')."'
										and `participant_ids` = '".$part_id."'
										";
			$result_event_check	= $db->query($sql_event_check);					
									
		if($db->num_rows($result_event_check) > 0) {
			$row_event_check = $db->assoc($result_event_check);
			$event_id = $row_event_check['id'];			
			
			$sql_event_update = "UPDATE `event` SET 
											`type_id` 	=		'".$this->lib->filter->post('product')."',
											`language` 	= 		'".$this->lib->filter->post('language')."',
											`participant_ids` =	'".$part_id."',
											`date` = 			'".$this->lib->filter->post('visitdate')."',
											`status` = 			'1'
									WHERE `id` = '".$event_id."'	
											";
		
			$r_event_update = $db->query($sql_event_update);
			if (!$r_event_update) {
				echo '0';
				return false;
			}



			$sql_sell_history_update = "UPDATE `sell_history`  SET           
										 
										 `payment_method` = '".$this->lib->filter->post('pay_m')."',
										 `price` = '".$price."',										 
										 `status` = '0'
										WHERE `event_id` = '".$event_id."'
								";	
			$r_sell_history_update = $db->query($sql_sell_history_update);
			if (!$r_sell_history_update) {
				echo '0';
				return false;
			}
			
			echo json_encode(array('event_id'=>$event_id));
				
		} else {
			
		
			$sql_event = "INSERT INTO `event` ( `type_id`,`language`, `participant_ids`,`date`,`status`)
													VALUES ('".$this->lib->filter->post('product')."',
															'".$this->lib->filter->post('language')."',
															'".$part_id."',
															'".$this->lib->filter->post('visitdate')."',
															'1');";

			$result_event = $db->query($sql_event);
			if (!$result_event) {
				echo '0';
				return false;
			}
			
			$event_id = $db->insert_id($result_event);
		
		
			$sql_sell_history = "INSERT INTO `sell_history`  SET           
										 `event_id` = '".$event_id."',
										 `payment_method` = '".$this->lib->filter->post('pay_m')."',
										 `price` = '".$price."',										
										 `status` = '0';
								";	
			$r_sell_history = $db->query($sql_sell_history);
			if (!$r_sell_history) {
				echo '0';
				return false;
			}
			
			echo json_encode(array('event_id'=>$event_id));
		}
	
	}
		
	public function action_ax_check_before_buy(){
		
		
		
		if($this->app->request_method() != 'POST') {
			echo '0';
			return false;
		}
		
		
		if	(!$this->lib->filter->post('event_id')){
			echo '0';
			return false;			
		}
		
		if	(!$this->lib->filter->post('price_text')){
			echo '0';
			return false;			
		}
		
		$event_id = $this->lib->filter->post('event_id');
		$price_text = $this->lib->filter->post('price_text');
		$alias = $this->lib->filter->post('alias');
		
		$view = $this->load_view('modal/check_before_buy');
		
		$lang = $this->app->language();
		$db = $this->lib->mysql;
		
		$sql = "SELECT 
					`customer`.`name`,
					`customer`.`email`,
					`customer`.`phone`,
					`info_q`.`text_".$lang."` AS `product_name`, 	
					`sell_history`.`payment_method`,
					`sell_history`.`price`,
					`sell_history`.`event_id`,
					`event`.`date` AS `start_date`,
					`event`.`language`

				FROM `sell_history`
					LEFT JOIN `event` ON `event`.`id` = `sell_history`.`event_id`
					LEFT JOIN `customer` ON `customer`.`id` = `event`.`participant_ids`
					LEFT JOIN `info_q` ON `info_q`.`id` = `event`.`type_id`
				WHERE `sell_history`.`event_id` = '".$event_id."'
				";
	
		$result = $db->query($sql);
		if(!$result) {
			echo '0';
			return false;
		}
		
		$view->price_text = $price_text;
		$view->alias = $alias;
		$view->result = $result;
	
		echo $view->run();
		return true;	
	
	}
	
	
	
	
	
	public function action_ax_get_button(){
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
	  	$sql = "SELECT 
				  `file_url`.`id`,	
				  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
				  `url_details`.`url_".$lang."`
				  
				FROM
				  `url_details` 
				LEFT JOIN `file_url` 
					ON `url_details`.`file_url_id` = `file_url`.`id`
				WHERE `file_url`.`type_id` = '5' 
				    AND `url_details`.`name_".$lang."` LIKE '%".$this->lib->filter->post('keyword')."%'
				-- GROUP BY `file_url`.`id` 
				LIMIT 0, 100;
				  ";
				 
		
		
		$result = $db->query($sql);
?>
<ul id="button_list">
<?
		while($row = $db->assoc($result)){
?>
<li title="<?=$row['url_'.$lang];?>" class="button_autocomplete" value="<?=$row['id'];?>" >
	<?=$row['url_name_'.$lang];?>

</li>
<?			
		}
?>
</ul>
<?	
		
	}	
		
	
	public function action_ax_get_address(){
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		$db = $this->lib->mysql;
		$sql = "SELECT  `id`,  `name`, `description`, `status`
				FROM `file_url`
				WHERE `file_url`.`type_id` = '6' 
				AND `status` = '1'
				AND `file_url`.`description` LIKE '%".$this->lib->filter->post('keyword')."%'
				LIMIT 0, 1000;";
		$result = $db->query($sql);
?>
<ul id="address_list">
<?
		while($row = $db->assoc($result)){
?>
<li class="address_autocomplete" value="<?=$row['id'];?>" >
	<?=$row['description'].'<br />';?>

</li>
<?			
		}
?>
</ul>
<?	
	
	}
	
	
	
	public function action_ax_get_image_name(){
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		$db = $this->lib->mysql;
		$sql = "SELECT  `id`,  `name`, `status`
				FROM `file_url`
				WHERE `file_url`.`type_id` = '1' 
				AND `status` = '1'
				AND `file_url`.`name` LIKE '%".$this->lib->filter->post('keyword')."%'
				LIMIT 0, 1000;";
		$result = $db->query($sql);
?>
<ul id="image_list">
<?
		while($row = $db->assoc($result)){
?>
<li class="autocomplete" value="<?=$row['id'];?>" >
	<?=$row['name'].'<br />';?>
	<img src="<?=$this->app->app_url().'images/'.$row['name'];?>" style="width: 50%; margin-bottom: 1%; ">

</li>
<?			
		}
?>
</ul>
<?	
	
	}
	
	// Get file type
	function get_file_type($select=NULL){
		
		
		
		$db = $this->lib->mysql;
		$sql = "SELECT `id`, `name` FROM `file_url_type` WHERE `status` = '1'  ";
		$result = $db->query($sql);
		$class = '';
		$style = '';
		if($select == '1') {
			$select = '2';
		}
		$html = 
		
		'<select name="file_type" id="file_type">
			<option class="choose_file_type" value="">'.$this->app->language('choose_file_type').'</option>';
	
		while($row = $db->assoc($result)){
			if($select==$row['id']){$style='selected="selected"';}else{$style='';}
			$html = $html.'<option '.$style.'  class="choose_file_type" value="'.$row['id'].'">'.$this->app->language($row['name']).'</option>';

		}

		$html = $html.'</select>';
		return $html;
	}
	
	
	function get_language_id($lang=NULL){
		if ($lang == 'en'){
			return '1';
		}
		
		if ($lang == 'tr'){
			return '2';
		}
		
		if ($lang == 'ru'){
			return '3';
		}
		
	}
	
	
	public function action_test(){
		
		echo date('Y-m-d');
		
		return true;
		
	}
	
	
	function social_widgets($type=NULL, $mark=NULL){
		
		if($type==NULL) {
			$type = 'TA';
		}
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			$view = $this->load_view('social_widgets/'.$type.'_mobile');
		} else {
			$view = $this->load_view('social_widgets/'.$type);
		}

		
		if($mark !== NULL) {
			$view->mark = $mark;
		}
		
		
		echo $view->run();
		return true;


	}
	
	
	
	
	function copyright(){
		echo '&copy; 2017. '.$this->app->language('tft_title').'. '.$this->app->language('all_rights');
		return true;
	}
	
	
	
	function footer($type_id=NULL, $id=NULL){
		
			$db = $this->lib->mysql;
			$lang = $this->app->language();
			
			
			
			
		if($type_id=='contest'){
			$view = $this->load_view('footer/contest');
			echo $view->run();
			return true;
		}		
		
		if($type_id=='useful_tips'){
			$view = $this->load_view('footer/useful_tips');
			echo $view->run();
			return true;
		}
		
		if($type_id=='main'){
			
			$view = $this->load_view('footer/main');
			
 			$sql = "SELECT 
						  `info_q`.`id`,
						  `info_q`.`text_".$lang."` AS `q_".$lang."`,
						  `alias`.`".$lang."` AS `alias_".$lang."`,
						  
						  `info_q`.`text_en` AS `text`,
						  `alias`.`en` AS `href`,
						  `info_q`.`status` 
						FROM
						  `info_q` 
						  LEFT JOIN `alias` 
							ON `alias`.`id` = `info_q`.`alias_id` 
						WHERE FIND_IN_SET(`info_q`.`type_id`, '16,19') 
						  AND `info_q`.`status` = '1'    
						ORDER BY `info_q`.`type_id` DESC 
						LIMIT 0, 100	
							";
		
			$result = $db->query($sql);
		
			$view->result = $result;
			
			echo $view->run();
			return;
			
			
		}		
			
			
			
		if($type_id){
			
			$type = $type_id;
			
			if($type_id=='2') {
				$where = " AND DATE(`date`.`end_date`) >= DATE('".date('Y-m-d')."') ";
			} else {
				$where = '';
			}
			
			
			$sql = "SELECT 
					  `info_q`.`id`,
					  `info_q`.`text_".$lang."` AS `q_".$lang."`,
					  `alias`.`".$lang."` AS `alias_".$lang."`,
					  `info_type`.`id` AS `type_id`,
					  `info_type`.`type`,
					  `info_q`.`status` 
					FROM
					  `info_q`  
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`id` = `info_q`.`alias_id`
				      LEFT JOIN `date` 
						ON `info_q`.`id` = `date`.`client_id`			
					WHERE `info_type`.`id` = '".$type_id."' AND `info_q`.`id` <> '".$id."'
						".$where."
					AND `info_q`.`status` = '1'
					ORDER BY `info_q`.`id` DESC 
					LIMIT 0, 100 ";
					
			$result = $db->query($sql);
			$class = '';
			if($result){
				if($db->num_rows($result)>10) {
					$class='q_footer';
				}


?>
<div data-role="footer" class="<?=$class?>" >
<?				
				while($row = $db->assoc($result)){
?>
	
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="<?=$this->lib->url->url().$row['alias_'.$lang];?>" >
			<?=$row['q_'.$lang];?>
		</a>	
    </h1>			
<?					
				}
?>

	

</div>

<div>
	<h3 style="text-align:center">
		&copy; 2017 <span itemprop="name"> Tbilisi Free Tours </span>. All Rights Reserved
	</h3>
</div>
<div id="footer" style="text-align:center; background-color: rgba(0,0,0, 0.9); color: white; font: italic 12px/30px Georgia, serif;	font-size: 70%;">
		
</div>
		
<?				
				
				
			}		
								
		} else{
			
		
?>

		<div data-role="footer" >
	
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="<?=$this->lib->url->url().$this->app->language('narikala_fortress_url');?>" >
			<?=$this->app->language('narikala_fortress');?>
		</a>	
    </h1>
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="<?=$this->lib->url->url().$this->app->language('sulfur_baths_url');?>" >
			<?=$this->app->language('sulfur_baths');?>
		</a>	
    </h1>
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('freedom_square');?>                                          
		</a>	                                                                                  
    </h1>                                                                                         
	<h1>                                                                                          
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('old_town');?>                                                
		</a>	                                                                                  
    </h1>                                                                                         
	<h1>                                                                                          
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('city_wall');?>                                               
		</a>	                                                                                  
    </h1>                                                                                         
	<h1>                                                                                          
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('clock_tower');?>                                             
		</a>	                                                                                  
    </h1>                                                                                         
	                                                                                              
	<h1>                                                                                          
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('peace_bridge');?>                                            
		</a>	                                                                                  
    </h1>                                                                                         
	
	
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('waterfall_leghvtakhevi');?>
		</a>	
    </h1>
	<h1>
		<a target="_blank" class="link-style" style="text-decoration: none; color: #4caf50" href="#" >
			<?=$this->app->language('mother_georgia');?>
		</a>	
    </h1>
	
	
	<h1 style="text-decoration: none; color: #4caf50" >
		
					<?=$this->app->language('and_a_lot_more')?> :) ...
	
    </h1>
    <h1>
		&copy; 2017 <span itemprop="name"> Tbilisi Free Tours</span>. All Rights Reserved
	</h1>
  </div>






	
	  
<div id="footer" style="text-align:center; background-color: rgba(0,0,0, 0.9); color: white; font: italic 12px/30px Georgia, serif;	font-size: 70%;">
		
</div>
		
<?		
		}
	
	
	}
	
	
	
	
	
	
	public function AutoSlide($pos = false){
		
		if($pos == NULL){
			$position = 500;
		} else {
			$position = $pos;
		}
		// echo $position; exit;
		// echo $position;
		// exit;
		
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if (!$detect->isMobile() OR !$detect->isTablet()) {
?>

				
	<script type="text/javascript">
	

$(document).ready(function(){
			
			// if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
 // // some code..
			// alert('aaaa')
// }




var isMobile = false; //initiate as false
// device detection
if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
    || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) {
		isMobile = true;
	}
	
	if (isMobile == false) {

			window.onscroll = function() {myFunction()};

				function myFunction() {
					if (document.body.scrollTop > '<?=$position;?>' || document.documentElement.scrollTop > '<?=$position;?>') {
						
						
						
						$('#myNav').slideUp(1200);
						$('#menuS').show();
						$('.overlayN  span').css('background-color', '');
						// $('#myLang  span').css('margin-top', '3%');
						$('.overlayN  span').css('color', 'white');

						
					} else {
						$('#myNav').slideDown(1200);
						// $('#myLang  span').css('margin-top', '3%');
						$('#menuS').hide();
						$('.overlayN  span').css('background-color', '');
						$('.overlayN  span').css('color', 'white');
						$('.overlayN  a').css('color', 'white');
						$('.overlayN  a').css('color', '#38c');
					}
					
					if (document.body.scrollTop > 420 || document.documentElement.scrollTop > 420) {
						$('#TpAr').css('position', 'fixed'); 
   						$('#TpAr').css('top', '190px');
						$('#TpAr').css('left', '10px');
					} else {
						$('#TpAr').css('position', 'absolute'); 
   						$('#TpAr').css('top', '');
						$('#TpAr').css('left', '10px');
				
						
					}
					
				}
				
				
		}

	
	
	
});

</script>
<?			
		} 
		
		
	}



	
	function report($type = NULL, $name = NULL, $country = NULL, $message = NULL, $subject = NULL, $date = NULL, $email = NULL) {
	
	
		if($email) {
			$array_email = array('id'=>$email);
		} else {
			$array_email = '';
		}
			

		if ($type == '1') {
			
			$name1 = 'Boss';
			$email = 'misha818m@gmail.com';
			$subj = $this->app->language('new_message_tft');
		
			$main_part = '
		
		<p style="text-align: center" >'.$this->app->language('new_message').'</p>
        <p style="text-align: center"> 
							From '.$name.'
							<br />
							'.$subject.'
						</p>
                        <p style="text-align: center" >'.$message.'</p>
                        <br />
						
		<a target="_blank" href="'.$this->lib->url->url('sysadmin', 'mailing', $array_email, false ).'" >Reply</a>				

							
						
		
		';	
		
		
		
		}
		
		if ($type =='2') {
			$name1 = 'Boss';
			$subj = $this->app->language('tour_registration_tft');
			$email = 'misha818m@gmail.com';
			
			
			$main_part = '
		
		<p style="text-align: center" >'.$this->app->language('tour_registration').'</p>
        <p style="text-align: center"> 

							'.$name.'
							<br />
							'.$country.'
							<br />
							'.$date.'
						</p>
						
		';	
		}
		
			
			

			$emailme1 = file_get_contents($this->app->theme_url().'email/emailme1.php');
			
			
			
			$emailme2 = '
			
  <table border="0" cellpadding="0" cellspacing="0" class="body">
      <tr>
        <td>&nbsp;</td>
        <td class="container">
          <div class="content">

            <!-- START CENTERED WHITE CONTAINER -->
            
            <table class="main">

              <!-- START MAIN CONTENT AREA -->
              <tr>
                <td class="wrapper">
                  <table border="0" cellpadding="0" cellspacing="0">
                    <tr>
                      <td>
                        <p style="text-align: center">Hi '.$name1.'</p>
                        '.$main_part.'
						
					</td>
                        
              </tr>

              <!-- END MAIN CONTENT AREA -->
              </table>

            <!-- START FOOTER -->
            <div class="footer">
              <table border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td class="content-block">
                    <span style="text-align: center" class="apple-link">'.$this->app->language('tbilisi_free_tours').'</span>
                 
                  </td>
                </tr>
                <tr>
                  <td style="text-align: center" class="content-block powered-by">
                  </td>
                </tr>
              </table>
            </div>
			';
			$emailme3 = file_get_contents($this->app->theme_url().'email/emailme3.php');
			
			$html = $emailme1.$emailme2.$emailme3;
			

		
			
		
		// $this->lib->addons->sys->email('2', 'Boss', $this->lib->filter->post('name'), $this->lib->filter->post('country'), ' ',  '');
		// $this->lib->addons->sys->email('2', 'Boss', 'Hopar', 'zimbabve', ' ',  '');
		
		
		
		
		
		
		
		// dzel
		$this->sendmail($subj, $html, $email);
		
	}
		
		
  
  
  
  
  // public function action_sendmail() {
		
	 

		// $this->sendmail($subj, $html, $email);
		// echo '1';
		// return true;
		
  // }
  function sendmail($subject, $html, $email) {

	
		
		$surname = 'sname';
		
		
		$config =  array('mailtype'=>'html');                         
		
		if ($subject != '' and $email != '' and $html != '' and $surname != '') { 
			
			$ini = $this->lib->ini->instance(TK_CUSTOM_PATH . 'config'.TK_DS.'application.ini');
			$admin_email = $ini->item_get('support_email');
			
			
			// $admin_email = 'info@tbilisifreetours.com';
					
			$ml = $this->lib->email;
			
			
			$from = 'info@tbilisifreetours.com';
	
			$ml->configure();
			$ml->configure($config);
			
			$ml->from($admin_email, 'info@tbilisifreetours.com');
			$ml->to($email);
			$ml->subject($subject);      
			$ml->html($html);
			$ml->send();
		   
		      
		    $m = $this->lib->email;
			$m->configure($config);
			$m->from($email, 'Tbilisifreetours.com');
			$m->to($admin_email);
			$m->subject($subject);     
			$m->html($html);
			$m->send();
			
			
		   
		
		}
	
	}
  		
		
		
		
		
		
		
		
	
	
	
	
	
	
	
	 function meta_tags($addon_id = NULL, $action = NULL, $action_id = NULL) {
		 
		 $db = $this->lib->mysql;
		 
		// echo $this->app_url();
		// echo '<br />';
		// // echo $this->lib->url->query_string();
		// echo $this->id();
		// echo '<br />';
		// echo $this->lib->url->action();
		
		
		// var_dump($addon_id);
		// echo $addon_id.'-------------'.$action.'--------------'.$action_id;
		// exit;
			$image = 'images/slide/';
			$title = $this->app->language('tft_title').' | '.$this->app->language('city_tour_tbilisi');	
			$description = $this->app->language('tbilisi_free_tours_description');		
			$fb_title = $title;
			$fb_description = $description;
			
			if($this->app->language()=='en') {
				$fb_url = $this->lib->url->base_url();
			} else {
				$fb_url = $this->lib->url->url();
			}
				
				
			

			
			$fb_site_name = $this->app->language('free_tour_in_tbilisi');
			$fb_image = $this->app->theme_url().$image.'sulfur_baths.jpg';
			
			$meta_image = '<meta property="og:image"       content="'.$fb_image.'" />';
			$new_meta='';
			
			if ($this->app->alias()=='') {
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
			}

			
			// Venue
			if($addon_id == 'tours' and $action == 'home' and $action_id == 'venue'){
				$title = $this->app->language('tbilisi_free_tours').' - '.$this->app->language('venue');
				$description = $this->app->language('start_point');	

				$fb_title = $title;	
				$fb_description = $description;
			
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/middle/town-hall.jpg';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			} 
			
			
			
			// Gallery
			if($addon_id == 'info' and $action == 'gallery'){
				$title = $this->app->language('tbilisi_free_tours').' - '.$this->app->language('gallery');
				$description = $this->app->language('awesome_photos');	
				$url_img = 'images/gallery-main.jpg';
				$img_id = '';
				// echo 'action_id----';
				// var_dump($action_id);
				// exit;
				if($action_id !== false) {
					
					$sql = "SELECT
								`file_url`.`name`,
								`file_url`.`description`
								FROM `file_url`
								WHERE `file_url`.`status` = '1'
								AND LEFT(`file_url`.`name`, INSTR(`file_url`.`name`, '.') - 1)  = '".$action_id."' 
								
								";
					$result = $db->query($sql);
					$row = $db->assoc($result);

					$description = $row['description'];
					$img_id = '/img/'.$action_id;
					$url_img = 'gallery/'.$row['name'];
				}

					
				
				
				$fb_title = $title;	
				$fb_description = $description;
			
				$fb_url = $this->lib->url->base_url().$this->app->alias().$img_id;
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->app_url().$url_img;
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			} 
			
			
			if ($action == 'read_more') {

				$image = 'images/middle/';
				$title = $this->app->language($action_id);
				$fb_title = $title;
				$description = $this->app->language($action_id.'_desc');
				$fb_description = $description;
				$fb_url= $this->lib->url->base_url().$this->app->alias();
				$fb_image = 'http://tbilisifreetours.com/application/themes/frontend/default/images/middle/narikala_fortress_1.jpg';
				
			} 

			if($action == 'events'){
				$title = $this->app->language('tbilisi_free_tours').' - '.$this->app->language('events_in_tbilisi');
				$description = $this->app->language('free_walking_tour_in_tbilisi');		
				
			} 
			
			
			
			if($addon_id == 'info' and $action == 'partners'){
				$title = $this->app->language('tbilisi_free_tours').' - '.$this->app->language('useful_tips');
				$description = $this->app->language('useful_tips_description');	

				$fb_title = $title;	
				$fb_description = $description;
			
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/small/useful_tips.png';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			} 
			
			if($addon_id == 'info' and $action == 'friends'){
				$title = $this->app->language('tbilisi_free_tours').' - '.$this->app->language('our_friends');
				$description = $this->app->language('our_friends_description');	

				$fb_title = $title;	
				$fb_description = $description;
			
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/small/our-friends.png';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
								
				
			} 
			
			if($action == 'answers'){
				$arr = $this->get_the_meta_tags($action_id);
				
				$title = $arr['title'];
				$description = $arr['description'];
				
				$fb_title = $arr['fb_title'];
				$fb_description = $arr['fb_description'];
				
				
				$fb_url = $arr['fb_url'];
				$fb_site_name = $arr['fb_site_name'];

				if($arr['fb_image']) {
					$fb_image = $arr['fb_image'];
					$meta_image = '<meta property="og:image"       content="'.$fb_image.'" />';
					$new_meta = $new_meta.'
					'.$meta_image;
				}
				
				if($arr['fb_video']) {
					$new_meta = $new_meta.'
					<meta property="og:video"      					ontent="'.$arr['fb_video'].'" />
					<meta property="og:video:secure_url"      		content="'.$arr['fb_video'].'" />
					
					<meta property="og:video:width" 				ontent="400"> 
					<meta property="og:video:height" 				ontent="300">
					';
				}
			
				
			} 
			
			if($action == 'daily_events') {
				
				$date = $this->lib->addons->sys->define_date_time($action_id);
				$title = $this->app->language('events_in_tbilisi').' '.$date['date'];
				$description = $this->app->language('events_in_tbilisi');
				$fb_title = $title;	
				$fb_description = $this->app->language('be_aware');
				
				$fb_url = $this->lib->url->base_url().$this->app->language('events').'-'.$action_id;
				$fb_site_name = $this->lib->url->base_url();
				$fb_image = $this->lib->url->base_url().'application/images/upcoming-events-tbilisi.jpg';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
			}
			
			
			if($addon_id == 'contest' AND $action == 'join') {
				
				$title = $this->app->language('review_writing_competition_by');
				$description = $this->app->language('attend_write_win');
				$fb_title = $title;	
				$fb_description = $description;
			
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/middle/write-a-review.png';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			}
			
			
			if($addon_id == 'contest' AND $action == 'competition') {

				$title = $this->app->language('review_writing_competition_by');
				$description = $this->app->language('attend_write_win');
				$fb_title = $title;	
				$fb_description = $description;
				
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/middle/write-a-review.png';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			}
			
			if($addon_id == 'contest' AND $action == 'participants') {

				$title = $this->app->language('review_writing_competition_by');
				$description = $this->app->language('attend_write_win');
				$fb_title = $title;	
				$fb_description = $description;
				
				$fb_url = $this->lib->url->base_url().$this->app->alias();
				$fb_site_name = $this->lib->url->base_url();
				
				$fb_image = $this->app->theme_url().'images/middle/participants.jpg';
				$new_meta = '';
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
				
			}
			
			
			
			if($addon_id == 'contest' AND $action == 'vote') {

				
				
				$sql = "SELECT 
				  `customer`.`id`,
				  `customer`.`name`,
				  `info_q`.`id` AS `q_id`,
				  `info_q`.`alias_id`,
				  `info_q`.`text_en` AS `title`,
				  `info_a`.`text_en` AS `review`,
				  `file_url`.`name` AS `image`,
				  `date`.`end_time`,
				  (SELECT   COUNT(`id`) FROM `vote` WHERE `info_q_id`= `q_id`) AS `vote_num`,
				   `alias`.`en` AS `alias`		
				FROM
				  `customer` 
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
				AND `info_q`.`id`  = '".$action_id."'
				GROUP BY `info_q`.`id` 
				ORDER BY `vote_num` DESC";
				
				$result = $db->query($sql);
				$row = $db->assoc($result);
				
				$title = $row['title'];
				$description = $this->app->language('events_in_tbilisi');
				$fb_title = $title;	
				$fb_description = $this->app->language('click_vote_for').' '.$row['name'].'!';
				
				$fb_url = $this->lib->url->base_url().$row['alias'];
				$fb_site_name = $this->lib->url->base_url();
				
				if($row['image']){
					$fb_image = $this->app->app_url().'/images/fb-contest-08-03-17/'.$row['image'];
				} else {
					$fb_image = $this->app->theme_url().'images/middle/facebook-post-image.jpg';
				}	
				
				$new_meta = $new_meta.'<meta property="og:image"       content="'.$fb_image.'" />';
			}
				
?>

				

			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0"/>
			<meta http-equiv="cache-control" content="no-cache">
			<meta http-equiv="pragma" content="no-cache">
			<meta http-equiv="X-UA-Compatible" content="IE=Edge">

			<title><?=$title;?></title>

			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<meta name="description" content="<?=$description;?>">
			<meta name="robots" content="noodp"/>


			
			<meta property="og:type" content="website" />
			<meta property="og:title"              content="<?=$fb_title;?>" />
			<meta property="og:description"        content="<?=$fb_description;?>" />
			<meta property="og:url"                content="<?=$fb_url;?>" />

			<meta property="og:type"               content="article" />
			<meta property="og:site_name"   content="<?=$fb_site_name;?>" />
			
<?		


			if(!$new_meta=='') {
				echo $new_meta;
			}

			
	}
	
	
	function read_more_headers($header=NULL) {
		
		
		if($header == NULL) {
			$header = 'default';
		}	
		
		
		$url = $this->lib->url->url();
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
			
?>
			

<?		
		if ($detect->isMobile() OR $detect->isTablet()) {
			$view = $this->load_view('headers/'.$header.'_mobile');
		} else {			
			$view = $this->load_view('headers/'.$header);
		}
		
			
		if ($this->language() == 'en') {
			$view->url = $this->lib->url->base_url();
		} else {
			$view->url = $this->lib->url->url();
		}
			
			echo $view->run();
?>	
	
	
	
	
	
	
	
	
	
		
	
<script>
function openN() {
    document.getElementById("myNav").style.height = "100%";
}

function closeN() {
    document.getElementById("myNav").style.height = "0%";
}

function openLang() {
    document.getElementById("myLang").style.height = "100%";
}

function closeLang() {
    document.getElementById("myLang").style.height = "0%";
}
</script>

	

<?			

		}
		
	// End of Header
	
	
	
	function headers() {
		
		$url = $this->lib->url->url();
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
?>
			

<?		
		if ($detect->isMobile() OR $detect->isTablet()) {
?>
			
		<table style="position:fixed; z-index:1;" id="changeBackground">
	<tr>
		
		<td>
			<span id="logo" title="<?=$this->app->language('home');?>">
				<img alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:65%" >
			</span>
		</td>	
		<td style="text-align:right">
<div id="myNav" class="overlay">
  <span href="javascript:void(0)" class="closebtn" onclick="closeN()">&times;</span>
  <div class="overlay-content"  >

			<span class="book"  ><?=$this->app->language('book_a_free_tour');?></span> 
            <span class="offers"  ><?=$this->app->language('our_offers');?></span>     
			<span class="about" ><?=$this->app->language('about');?></span> 
            <span class="venue" ><?=$this->app->language('venue');?></span>            
			<span class="contacts" ><?=$this->app->language('contacts');?></span>      
			<span class=" " >
				<a class="menu_anchor_mobile" target="_blank" data-transition="pop" href="<?=$this->lib->url->url().$this->app->language('events');?>"	style="text-shadow: none;" ><?=$this->app->language('events');?></a>
			</span>
			<?=$this->lib->addons->tours->mobile_lang();?>	

  </div> 
</div>
<span style="font-size:30px;cursor:pointer;" onclick="openN()">
<img  src="<?=$this->app->theme_url()?>images/small/manu.png" style="position: fixed;
    width: 10%;
    top: 10px;
    right: 10px;
	">
</span>
		</td>	
	</tr>
	</table>
	
	
	
	
<?	
		} else {
	// overlay-contentN Style
	if ($this->app->language() == 'ru'){
		$style = 'width:100%; margin-left: -10%; ';
	} else {
		$style = 'margin-right: 13%;';
	}

			
			
?>

			
		<table style="position:fixed; z-index:1" id="changeBackground">
	<tr>
		<td>
			<span  id="logo" title="<?=$this->app->language('home');?>">
				<img   alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:200px" >
			</span>
		</td>
		<td style="width: 100%">
		
	

<div  id="myNav" class="overlayN AutoScroll" style="margin-top: -7%; /* margin-right: 275px;*/ ">

  <div class="overlay-contentN" style="<?=$style;?>">

			<span class="book" 		style="text-shadow: none;" ><?=$this->app->language('book_a_free_tour');?></span> 
           <!-- <span class="offers"  	style="text-shadow: none;" ><?/*=$this->app->language('our_offers');*/?></span>     -->
			<span class="about" 	style="text-shadow: none;" ><?=$this->app->language('about');?></span> 
            <span class="venue" 	style="text-shadow: none;" ><?=$this->app->language('venue');?></span>            
			<span class="contacts"	style="text-shadow: none;" ><?=$this->app->language('contacts');?></span>      
			<a class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('events');?>"	style="text-shadow: none;" ><?=$this->app->language('events');?></a>      

  </div> 
</div>
			</td>
			</tr>
			
			
			</table>
			
			
			
			
			
			
			
<?			
			echo $this->lib->addons->tours->pc_lang();
			
		}
?>	
	
	
	
	
	
	
	
	
	
		
	
<script>
function openN() {
    document.getElementById("myNav").style.height = "100%";
}

function closeN() {
    document.getElementById("myNav").style.height = "0%";
}

function openLang() {
    document.getElementById("myLang").style.height = "100%";
}

function closeLang() {
    document.getElementById("myLang").style.height = "0%";
}
</script>

	

<?			

		}
		
	// End of Header
	
	
	
	function MainSlides() {
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
?>			
				<!-- Slides -->
<div class="w3-content" style="max-width:1476px;position:relative">




	<!-- First slide -->
	<div style="display: none;" class="w3-display-container mySlides" >
		<img itemprop="image" alt="<?=$this->app->language('old_tbilisi_narikala_fortress')?>" src="<?=$this->app->theme_url()?>images/slide/mobile/old_tbilisi_narikala_fortress.jpg" style="width:100%; position: relative; margin: 0;" class="w3-animate-fading bg" >
		<div  class="book display-bottomright " style="background-color:#ff8729 !important; cursor:pointer; 
    padding-top: 20px!important;
    padding-bottom: 20px!important; position: relative;
    right: 0;
    bottom: 0;
	text-align: center ">
	

	
	
	<span style="font-size:200%;  color: white"><?=$this->app->language('book_a_free_tour');?></span>
		</div>	
	
	
	</div>	
	
	
	
	<!-- Second slide -->
		
	<div style="display: none;" class="w3-display-container mySlides">
	
	
		<img  alt="<?=$this->app->language('sulfur_baths');?>" src="<?=$this->app->theme_url()?>images/slide/mobile/sulfur_baths.jpg" style="width:100%; position: relative; margin: 0;" class="w3-animate-fading bg" >
				<div  class="offers display-bottomright " style="background-color:#fac796 !important; cursor:pointer; 
    padding-top: 20px!important;
    padding-bottom: 20px!important; position: relative;
    right: 0;
    bottom: 0;
	text-align: center ">
	

	
	
	<span style="font-size:200%;  color: white"><?=$this->app->language('our_offers');?></span>
		</div>	
				
	
	
	</div>	
	


	
	<!-- Thirth slide -->
	<div style="display: none;" class="w3-display-container mySlides">
	
	
		<img alt="<?=$this->app->language('juma_mosk')?>" src="<?=$this->app->theme_url()?>images/slide/mobile/juma_mosk.jpg" style="width:100%; position: relative; margin: 0;" class="w3-animate-fading bg" >
				<div  class="book display-bottomright " style="background-color:#2d4159 !important; cursor:pointer; 
    padding-top: 20px!important;
    padding-bottom: 20px!important; position: relative;
    right: 0;
    bottom: 0;
	text-align: center ">
	

	
	
	<span style="font-size:200%;  color: white"><?=$this->app->language('book_a_free_tour');?></span>
		</div>	
	</div>
	
	<div class="w3-center w3-display-bottomleft" style="width:100%">
		
		<span style="display:none;" class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(3)" id="3"></span>
		<span style="display:none;" class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(2)" id="2"></span>
		<span style="display:none;" class="hover-white w3-badge demo w3-border w3-transparent w3-white" onclick="currentDiv(1)" id="1"></span>
	
	</div>

		
		 
</div>	
	
	<!-- End of slides -->
	
<?
			
		} else {
?>

<!-- Slides -->
<div class="w3-content" style="max-width:1476px;position:relative">


						<!-- First slide -->

						<div style="display: none;" class="w3-display-container mySlides">
						  
						  <img itemprop="image" alt="<?=$this->app->language('old_tbilisi_narikala_fortress')?>" src="<?=$this->app->theme_url()?>images/slide/old_tbilisi_narikala_fortress.jpg" style="width:100%" class="w3-animate-fading">
						  
						  
						  
						  <div class="w3-display-bottomleft w3-large w3-container w3-padding-16 w3-transparent box" style="background-color:#ff8729 !important; opacity: 0.5; cursor:pointer">
							<span style="font-size: 220%; font-weight: 900; color: white" >
								<a target="_blanck" class="link-style" rel="nofollow" style="text-decoration: none; color:white; opacity: 1;" href="<?=$this->lib->url->url($this->app->language('narikala_fortress_url')); ?>"><?=$this->app->language('narikala_fortress').'<br />'.$this->app->language('read_more');?> </a>
							</span>	
						  </div>
						  
						  <div class="book scroll w3-display-bottomright w3-large w3-container w3-padding-16 w3-transparent" style="background-color:#ff8729 !important; opacity: 0.5; cursor:pointer; ">
							<span style="font-size: 220%; font-weight: 900; color: white; opacity: 1;" ><?=$this->app->language('book_a_free_tour');?></span> 
						  </div>
						</div>

						
						
						
						<!-- Second slide -->
						
						<div style="display: none;" class="w3-display-container mySlides">
						  
						  <img alt="<?=$this->app->language('sulfur_baths')?>" src="<?=$this->app->theme_url()?>images/slide/sulfur_baths.jpg" style="width:100%" class=" w3-animate-fading">
						  
						  
						  
						  <div class="w3-display-bottomleft w3-large w3-container w3-padding-16 w3-transparent box" style="background-color:#ec8238 !important; opacity: 0.5; cursor:pointer">
							<span style="font-size: 220%; font-weight: 900; color: white" >
								<a target="_blanck" class="link-style" rel="nofollow" style="text-decoration: none; color: white; opacity: 1;" href="<?=$this->lib->url->url($this->app->language('sulfur_baths_url'));?>"><?=$this->app->language('sulfur_baths').'<br />'.$this->app->language('read_more');?> </a>
							</span>	
						  </div>
						  
						  
						  <div class="offers scroll w3-display-bottomright w3-large w3-container w3-padding-16 w3-transparent" style="background-color:#ec8238 !important; opacity: 0.5; cursor:pointer; ">
							<span style="font-size: 220%; font-weight: 900; color: white; opacity: 1;" ><?=$this->app->language('our_offers');?></span> 
						  </div>
						</div>


						
						<!-- Thirth slide -->
						<div style="display: none;" class="w3-display-container mySlides">
						  
						  <img alt="<?=$this->app->language('juma_mosk')?>" src="<?=$this->app->theme_url()?>images/slide/juma_mosk.jpg" style="width:100%" class=" w3-animate-fading">
						  
						  
						  <div class="w3-display-bottomleft w3-large w3-container w3-padding-16 w3-transparent box" style="background-color:#4f2827 !important; opacity: 0.5; filter: Alpha(opacity=50) cursor:pointer">
							<span style="font-size: 220%; font-weight: 900; color: white" >
								<a target="_blanck" class="link-style" rel="nofollow" style="text-decoration: none; color:white; opacity: 1;" href="<?=$this->lib->url->url($this->app->language('juma_mosque_url')); ?>"><?=$this->app->language('juma_mosque').'<br />'.$this->app->language('read_more');?> </a>
							</span>	
						  </div>
						  
						  <div class="book scroll w3-display-bottomright w3-large w3-container w3-padding-16 w3-transparent" style="background-color:#4f2827  !important; opacity: 0.5; cursor:pointer; ">
							<span style="font-size: 220%; font-weight: 900; color: white; opacity: 1;" ><?=$this->app->language('book_a_free_tour');?></span> 
						  </div>
						</div>

						
						
						
						
						
					




 
	<div class="w3-center w3-display-bottomleft" style="width:100%">
		
		<span class="hover-white w3-badge demo w3-border w3-transparent w3-white" onclick="currentDiv(1)" id="1"></span>
		<span class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(2)" id="2"></span>
		<span class="w3-badge demo w3-border w3-transparent w3-hover-white " onclick="currentDiv(3)" id="3"></span>
	
	</div>

		<a class="w3-btn-floating w3-hover-dark-grey" style="position:absolute;top:45%;left:0; opacity: 0.5;   filter: alpha(opacity=50); text-decoration: none;" onclick="plusDivs(-1)">&#10094;</a>
		<a class="w3-btn-floating w3-hover-dark-grey" style="position:absolute;top:45%;right:0; opacity: 0.5;   filter: alpha(opacity=50); text-decoration: none;" onclick="plusDivs(1)">&#10095;</a>

		
		
</div>
	<!-- End of slides -->
<?			
			
		}
	}
	
	
	
	
	
	
	
	
	
	
	
	public function action_language(){
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if(!$this->lib->filter->post('new_lang') OR !$this->lib->filter->post('old_lang')) {
			echo '0';
			return false;
		}
		
			$alias = $this->lib->filter->post('url');
			$new_lang = $this->lib->filter->post('new_lang');
			$old_lang = $this->lib->filter->post('old_lang');
		
		
			
			
			if ($alias){
				
				$db = $this->lib->mysql;
				$sql = "SELECT `".$new_lang."` FROM `alias` WHERE `".$old_lang."` = '".$alias."' ";
				$result = $db->query($sql);
				
				if ($db->num_rows($result) > 0) {
					$row = $db->assoc($result);
					$alias =  $row[$new_lang];
				}
				$alias; 
				$new_lang = '';
			}
												
			 
			$finish = $this->lib->url->base_url().$new_lang.'/'.$alias;
			 echo $finish;
			 return true;

	}
		
		
	
	// End of Language function
	
	
	public function action_ax_language(){
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if(!$this->lib->filter->post('new_lang') OR !$this->lib->filter->post('old_lang')) {
			echo '0';
			return false;
		}
		
			$alias = $this->lib->filter->post('url');
			$new_lang = $this->lib->filter->post('new_lang');
			$old_lang = $this->lib->filter->post('old_lang');
		
		
			
			
			if ($alias){
				
				$db = $this->lib->mysql;
				$sql = "SELECT `".$new_lang."` FROM `alias` WHERE `".$old_lang."` = '".$alias."' ";
				$result = $db->query($sql);
				
				if ($db->num_rows($result) > 0) {
					$row = $db->assoc($result);
					$alias =  $row[$new_lang];
				}
				$alias; 
				$new_lang = '';
			}
												
			 
			$finish = $this->lib->url->base_url().$new_lang.'/'.$alias;
			 echo $finish;
			 return true;

		
		
		 // if($this->lib->filter->post('url') AND $this->lib->filter->post('new_lang')) {
			// $url = $this->lib->filter->post('url');
			// $new_lang = $this->lib->filter->post('new_lang');
			// $alias_url = '';
			
			
			
		 // if($this->lib->filter->post('url') AND $this->lib->filter->post('new_lang')) {
			// $url = $this->lib->filter->post('url');
			// $new_lang = $this->lib->filter->post('new_lang');
			// $main_url = substr($this->lib->url->url(), 0, -3);
			
				// if(!strpos($url, '/en') AND !strpos($url, '/tr') AND !strpos($url, '/ru')){
					// $base_url = substr($this->lib->url->url(), 0, -3);
				// } else {
					// $base_url = $this->lib->url->url();
				// }
					
				
				 // $alias = false;	
				 // if (strlen($base_url) < strlen($url)) {
					 
					
					// $alias = str_replace($base_url, '',$url);
					// $X = substr($alias, -1);
					// if ($X == '/') {
						// $alias = substr($alias, 0, -1);
					// }
						
				 // } 
					
					
					// // Action for Event (addon="info")
					// if($this->lib->filter->post('events')=='true') {

						// $alias = str_replace('/', '',$alias);
						// $arr = explode('?', $alias);
						// $alias = $arr['0'];
						
					// }
						// //
				
					// if ($alias){
				
						
						// $arr = $this->lib->alias->get($alias);
						// if ($arr) {
							
							// $db = $this->lib->mysql;
							// $sql = "SELECT `".$new_lang."` FROM `alias` WHERE `".$arr['language_prefix']."` = '".$alias."' ";
							// $result = $db->query($sql);
							
							// if ($db->num_rows($result) > 0) {
								// $row = $db->assoc($result);
								// $alias =  $row[$new_lang];
							// }
							
						// } 
												
					// }
				// if($this->lib->filter->post('search')) {
					// $post = '?search/'.$this->lib->filter->post('search');
				// } else {
					// $post = '';
				// }
					
				// $data = $main_url.$new_lang.'/'.$alias.'/'.$post;
				// echo $data;
				// return true;
			
		 // }	
			
			
				
			// }
			 
		
		
		
		
		
	}
	
	// End of Language function
	
	
	
	
		
		
		
	
	
	
	
	
	// Slides for main page
	public function action_offer() {
		
		
		$view = $this->load_view('offers');
				
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT 
					  `info_q`.`id`,
					  `info_q`.`text_".$lang."` AS `q_".$lang."`,
					  `info_q`.`answer_ids`,
					  `alias`.`".$lang."` AS `alias_".$lang."`,
					  `info_type`.`id` AS `type_id`,
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_".$lang."` AS `a_".$lang."`,
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description` AS `description`,
					  `file_url_type`.`name`,
					  `file_url_type`.`id` AS `url_type`,
					  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
					  `url_details`.`url_".$lang."`,
					  `date`.`start_date`,
					  `date`.`start_time`,
					  `date`.`status` AS `status_date`,
					  `info_q`.`status` 
					FROM
					  `info_q` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
						AND `info_a`.`status` = '1'
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`id` = `info_q`.`alias_id` 
					  LEFT JOIN `url_details` 
						ON `file_url`.`id` = `url_details`.`file_url_id`
                      LEFT JOIN `date`
						ON `date`.`client_id` = `info_q`.`id`
					  WHERE `info_q`.`type_id` = '14' 
					  AND `info_q`.`status` = '1' 
					  AND `info_a`.`order` = '2'
					ORDER BY `info_a`.`order` ASC 
					LIMIT 0, 100 	
						";
		
		$result = $db->query($sql);
		
		$view->result = $result;
		
		echo $view->run();
		return true;
	
	}
	

	
		
		
		
		
	
	
	
	
	public function action_offers($info_type_id=NULL, $home_addon=NULL) {
		

		if($info_type_id==NULL) {
			exit;
		}
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		
		if($home_addon==NULL) {
			$this->app->set_template('home/home');
		} 
		
		
		
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$view = $this->load_view('offers_1_mobile');

		} else {
				
			$view = $this->load_view('offers_1');
			
		}
		
			
				
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_".$lang."` AS `q_".$lang."`,
				  `info_q`.`answer_ids`,
				  `alias`.`".$lang."` AS `alias_".$lang."`,
				  `info_type`.`id` AS `type_id`,
				  `info_type`.`type`,
				  `info_a`.`id` AS `answer_id`,
				  `info_a`.`text_".$lang."` AS `a_".$lang."`,
				  `info_a`.`order`,
				  `meta_tags`.`og_image` AS `file_url`,
				  `file_url`.`description` AS `description`,
				  `file_url_type`.`name`,
				  `file_url_type`.`id` AS `url_type`,
				  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
				  `url_details`.`url_".$lang."`,
				  `date`.`start_date`,
				  `date`.`start_time`,
				  `date`.`status` AS `status_date`,
				  `info_q`.`status` 
				FROM
				  `info_q` 
				  LEFT JOIN `info_a` 
					ON FIND_IN_SET(
					  `info_a`.`id`,
					  `info_q`.`answer_ids`
					) 
					AND `info_a`.`status` = '1' 
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`  
				  LEFT JOIN `file_url` 
					ON `file_url`.`id` = `info_a`.`file_url` 
				  LEFT JOIN `file_url_type` 
					ON `file_url_type`.`id` = `file_url`.`type_id` 
				  LEFT JOIN `alias` 
					ON `alias`.`id` = `info_q`.`alias_id` 
				  LEFT JOIN `url_details` 
					ON `file_url`.`id` = `url_details`.`file_url_id` 
				  LEFT JOIN `date` 
					ON `date`.`client_id` = `info_q`.`id` 
				  LEFT JOIN `meta_tags` 
					ON `meta_tags`.`clients_id` = `info_q`.`id`
					  WHERE `info_q`.`type_id` = '".$info_type_id."'  
					  AND `info_q`.`status` = '1' 
					  AND `info_a`.`order` = '2'
					ORDER BY `info_a`.`order` ASC 
					LIMIT 0, 100 	
						";
		
		$result = $db->query($sql);
		
		$view->result = $result;
		
		echo $view->run();
		return true;
	
	}
	
	
	public function action_ax_offers() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		$view = $this->load_view('offers');
		
		echo $view->run();
		return true;
	
	}
	
	public function action_ax_contacts() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		$view = $this->load_view('contacts');
		
		echo $view->run();
		return true;
	
	}
	
	
	public function action_ax_about() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		$view = $this->load_view('about');
		
		echo $view->run();
		return true;
	
	}
	
	public function about() {
		
		
		
		
		
		$view = $this->load_view('about');
		
		echo $view->run();
		return true;
	
	}
	
	public function action_ax_venue() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		$view = $this->load_view('venue');
		
		echo $view->run();
		return true;
	
	}
	
		
	public function venue() {
		
		
		
		$view = $this->load_view('venue');
		
		echo $view->run();
		return true;
	
	}
	public function contacts() {
		
		
		
		$view = $this->load_view('contacts');
		
		echo $view->run();
		return true;
	
	}
	
	public function feedback() {
		
		
		
		$view = $this->load_view('feedback');
		
		echo $view->run();
		return true;
	
	}
	
	public function offers() {
		
		
		
		$view = $this->load_view('offers');
		
		echo $view->run();
		return true;
	
	}
	
	public function book() {
		
		
		
		$view = $this->load_view('book');
		
		echo $view->run();
		return true;
	
	}
	
	public function action_ax_feedback() {
		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		
		$view = $this->load_view('feedback');
		
		echo $view->run();
		return true;
	
	}
	
	function fb_like() {

		
		$fb_like = $this->lib->url->url;
		
		$url_lang = $this->lib->url->url();
		$url_lang_1 = rtrim($url_lang, '/');
		$url_full = $this->lib->url->url().'tours/home';
			
			

		if ($this->lib->url->url == $url_lang) {
			
			$change = $this->language().'/';
			
			if ($this->language() == 'en') {
				$fb_like = str_replace($change,' ', $this->lib->url->url);
			} else {
				$fb_like = str_replace($change, $this->language(), $this->lib->url->url);
			}
				
				
		}
		
		if ($this->lib->url->url == $url_lang_1) {
			
			$change = $this->language();
			
			if ($this->language() == 'en') {
				$fb_like = str_replace($change,' ', $this->lib->url->url);
			} else {
				$fb_like = str_replace($change, $this->language(), $this->lib->url->url);
			}
				
				
		}
		
		if ($this->lib->url->url == $url_full) {
			
			$change = $this->language().'/tours/home';
			
			if ($this->language() == 'en') {
				$fb_like = str_replace($change,' ', $this->lib->url->url);
			} else {
				$fb_like = str_replace($change, $this->language(), $this->lib->url->url);
			}
				

		}
		
		if ($this->lib->url->url == $url_full.'/') {
			$change = $this->language().'/tours/home/';
			
			if ($this->language() == 'en') {
				$fb_like = str_replace($change,' ', $this->lib->url->url);
			} else {
				$fb_like = str_replace($change, $this->language(), $this->lib->url->url);
			}
			

		}
			
		$fb_like = trim($fb_like, '/');	
		return $fb_like;
		
	
	}
	
	
	function email_tamplate() {
?>		
	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Simple Transactional Email</title>
	
	<style>
      /* -------------------------------------
          GLOBAL RESETS
      ------------------------------------- */
      img {
        border: none;
        -ms-interpolation-mode: bicubic;
        max-width: 100%; }

      body {
        background-color: #f6f6f6;
        font-family: sans-serif;
        -webkit-font-smoothing: antialiased;
        font-size: 14px;
        line-height: 1.4;
        margin: 0;
        padding: 0; 
        -ms-text-size-adjust: 100%;
        -webkit-text-size-adjust: 100%; }

      table {
        border-collapse: separate;
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
        width: 100%; }
        table td {
          font-family: sans-serif;
          font-size: 14px;
          vertical-align: top; }

      /* -------------------------------------
          BODY & CONTAINER
      ------------------------------------- */

      .body {
        background-color: #f6f6f6;
        width: 100%; }

      /* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
      .container {
        display: block;
        Margin: 0 auto !important;
        /* makes it centered */
        max-width: 580px;
        padding: 10px;
        width: auto !important;
        width: 580px; }

      /* This should also be a block element, so that it will fill 100% of the .container */
      .content {
        box-sizing: border-box;
        display: block;
        Margin: 0 auto;
        max-width: 580px;
        padding: 10px; }

      /* -------------------------------------
          HEADER, FOOTER, MAIN
      ------------------------------------- */
      .main {
        background: #fff;
        border-radius: 3px;
        width: 100%; }

      .wrapper {
        box-sizing: border-box;
        padding: 20px; }

      .footer {
        clear: both;
        padding-top: 10px;
        text-align: center;
        width: 100%; }
        .footer td,
        .footer p,
        .footer span,
        .footer a {
          color: #999999;
          font-size: 12px;
          text-align: center; }

      /* -------------------------------------
          TYPOGRAPHY
      ------------------------------------- */
      h1,
      h2,
      h3,
      h4 {
        color: #000000;
        font-family: sans-serif;
        font-weight: 400;
        line-height: 1.4;
        margin: 0;
        Margin-bottom: 30px; }

      h1 {
        font-size: 35px;
        font-weight: 300;
        text-align: center;
        text-transform: capitalize; }

      p,
      ul,
      ol {
        font-family: sans-serif;
        font-size: 14px;
        font-weight: normal;
        margin: 0;
        Margin-bottom: 15px; }
        p li,
        ul li,
        ol li {
          list-style-position: inside;
          margin-left: 5px; }

      a {
        color: #3498db;
        text-decoration: underline; }

      /* -------------------------------------
          BUTTONS
      ------------------------------------- */
      .btn {
        box-sizing: border-box;
        width: 100%; }
        .btn > tbody > tr > td {
          padding-bottom: 15px; }
        .btn table {
          width: auto; }
        .btn table td {
          background-color: #ffffff;
          border-radius: 5px;
          text-align: center; }
        .btn a {
          background-color: #ffffff;
          border: solid 1px #3498db;
          border-radius: 5px;
          box-sizing: border-box;
          color: #3498db;
          cursor: pointer;
          display: inline-block;
          font-size: 14px;
          font-weight: bold;
          margin: 0;
          padding: 12px 25px;
          text-decoration: none;
          text-transform: capitalize; }

      .btn-primary table td {
        background-color: #3498db; }

      .btn-primary a {
        background-color: #3498db;
        border-color: #3498db;
        color: #ffffff; }

      /* -------------------------------------
          OTHER STYLES THAT MIGHT BE USEFUL
      ------------------------------------- */
      .last {
        margin-bottom: 0; }

      .first {
        margin-top: 0; }

      .align-center {
        text-align: center; }

      .align-right {
        text-align: right; }

      .align-left {
        text-align: left; }

      .clear {
        clear: both; }

      .mt0 {
        margin-top: 0; }

      .mb0 {
        margin-bottom: 0; }

      .preheader {
        color: transparent;
        display: none;
        height: 0;
        max-height: 0;
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        mso-hide: all;
        visibility: hidden;
        width: 0; }

      .powered-by a {
        text-decoration: none; }

      hr {
        border: 0;
        border-bottom: 1px solid #f6f6f6;
        Margin: 20px 0; }

      /* -------------------------------------
          RESPONSIVE AND MOBILE FRIENDLY STYLES
      ------------------------------------- */
      @media only screen and (max-width: 620px) {
        table[class=body] h1 {
          font-size: 28px !important;
          margin-bottom: 10px !important; }
        table[class=body] p,
        table[class=body] ul,
        table[class=body] ol,
        table[class=body] td,
        table[class=body] span,
        table[class=body] a {
          font-size: 16px !important; }
        table[class=body] .wrapper,
        table[class=body] .article {
          padding: 10px !important; }
        table[class=body] .content {
          padding: 0 !important; }
        table[class=body] .container {
          padding: 0 !important;
          width: 100% !important; }
        table[class=body] .main {
          border-left-width: 0 !important;
          border-radius: 0 !important;
          border-right-width: 0 !important; }
        table[class=body] .btn table {
          width: 100% !important; }
        table[class=body] .btn a {
          width: 100% !important; }
        table[class=body] .img-responsive {
          height: auto !important;
          max-width: 100% !important;
          width: auto !important; }}

      /* -------------------------------------
          PRESERVE THESE STYLES IN THE HEAD
      ------------------------------------- */
      @media all {
        .ExternalClass {
          width: 100%; }
        .ExternalClass,
        .ExternalClass p,
        .ExternalClass span,
        .ExternalClass font,
        .ExternalClass td,
        .ExternalClass div {
          line-height: 100%; }
        .apple-link a {
          color: inherit !important;
          font-family: inherit !important;
          font-size: inherit !important;
          font-weight: inherit !important;
          line-height: inherit !important;
          text-decoration: none !important; } 
        .btn-primary table td:hover {
          background-color: #34495e !important; }
        .btn-primary a:hover {
          background-color: #34495e !important;
          border-color: #34495e !important; } }

    </style>
    </head>
	<body class="">

  <table border="0" cellpadding="0" cellspacing="0" class="body">
      <tr>
        <td>&nbsp;</td>
        <td class="container">
          <div class="content">

            <!-- START CENTERED WHITE CONTAINER -->
            
            <table class="main">

              <!-- START MAIN CONTENT AREA -->
              <tr>
                <td class="wrapper">
                  <table border="0" cellpadding="0" cellspacing="0">
                    <tr>
                      <td>
                        <p style="text-align: center">Hi <? echo ' '.$this->name;?></p>
                        <p style="text-align: center" ><?=$this->app->language('new_message');?></p>
                        <p style="text-align: center"> 

							<?=$this->from;?>
							<br />
							<?=$this->country;?>
							<br />
							<?=$this->subject;?>
							
						</p>
                        <p style="text-align: center" ><?=$this->message;?></p>
                        <br />
						
						
                        <table border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
                          <tbody>
                            <tr>
                              <td align="left">
                                <table border="0" cellpadding="0" cellspacing="0">
                                  <tbody>
                                    <tr>
                                      <td style="text-align: center"> <a href="<?=$this->lib->url->url('tours', 'offers', true, false);?>" target="_blank">Special offer for <?=$this->name;?>'</a> </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>

              <!-- END MAIN CONTENT AREA -->
              </table>

            <!-- START FOOTER -->
            <div class="footer">
              <table border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td class="content-block">
                    <span style="text-align: center" class="apple-link"><?=$this->app->language('Tbilisi_Free_Tours');?></span>
                 
                  </td>
                </tr>
                <tr>
                  <td style="text-align: center" class="content-block powered-by">
                  </td>
                </tr>
              </table>
            </div>

            <!-- END FOOTER -->
            
<!-- END CENTERED WHITE CONTAINER --></div>
        </td>
        <td>&nbsp;</td>
      </tr>
    </table>
		
	</body>
	
</html>		
		
<?		
	}
	
	
	
	
	function get_month($month){
		if($month == '01') {
			$month = $this->app->language('january');
		}
		
		if($month == '02') {
			$month = $this->app->language('february');
		}
		if($month == '03') {
			$month = $this->app->language('march');
		}
		if($month == '04') {
			$month = $this->app->language('april');
		}
		if($month == '05') {
			$month = $this->app->language('may');
		}
		if($month == '06') {
			$month = $this->app->language('june');
		}
		if($month == '07') {
			$month = $this->app->language('july');
		}
		if($month == '08') {
			$month = $this->app->language('august');
		}
		if($month == '09') {
			$month = $this->app->language('september');
		}
		if($month == '10') {
			$month = $this->app->language('october');
		}
		
		if($month == '11') {
			$month = $this->app->language('november');
		}
		
		if($month == '12') {
			$month = $this->app->language('december');
		}
		
		return $month;
		return true;
	}
	
	public function action_look(){
		// $this->lib->addons->sys->action_get_alias();
		
	}
		
	// $this->addon->get_alias('aaa');
	
	public function action_get_alias($url=false){
		if(!$url) {
			$url = $_SERVER['REQUEST_URI'];
		}
					
		
			$main_url = substr($this->lib->url->url(), 0, -3);
			
				if(!strpos($url, '/en') AND !strpos($url, '/tr') AND !strpos($url, '/ru')){
					$base_url = substr($this->lib->url->url(), 0, -3);
					
				} else {
					$base_url = $this->lib->url->url();
					
				}
					
					
					// $check_url = substr($base_url, -1);
					// if ($check_url == '/') {
						// $base_url = substr($base_url, 0, -1);
					// }
				 $alias = false;	
				 if (strlen($base_url) < strlen($url)) {
					
					$alias = str_replace($base_url, '',$url);
					
					$X = substr($alias, -1);
					if ($X == '/') {
						$alias = substr($alias, 0, -1);
					}
						
				 } 
					
					
				echo $alias; exit;					
					
				
					if ($alias){
				
						
						$arr = $this->lib->alias->get($alias);
						if ($arr) {
							
							$db = $this->lib->mysql;
							$sql = "SELECT `".$new_lang."` FROM `alias` WHERE `".$arr['language_prefix']."` = '".$alias."' ";
							$result = $db->query($sql);
							
							if ($db->num_rows($result) > 0) {
								$row = $db->assoc($result);
								$alias =  $row[$new_lang];
							}
							
						} 
												
					}

				$data = $main_url.$new_lang.'/'.$alias;
				echo $data;
				return true;
			
		
		
	}
	
}

?>	