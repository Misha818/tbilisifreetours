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
	
	
	public function action_testik() {
		echo htmlspecialchars_decode('https://www.facebook.com/Restauranttabla/');
	}
	
	
	
	public function action_ax_event_date_generator() {
		
		if(!$this->lib->filter->post('date_submit')) {
			echo '0';
			return false;
		}
		
		$view = $this->load_view('info/events_generator');
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT* FROM `alias` WHERE `alias`.`en` = Events-".$this->lib->filter->post('date_submit')." ";
		if($db->num_rows($db->query($sql))>0){
			$date  = 'Events-'.$this->lib->filter->post('date_submit');
		} else {
			
			$this->app->set_language('ru');
			$sql_insert = "INSERT INTO `alias` SET 
										`en` = 'Events-".$this->lib->filter->post('date_submit')."',
										`tr` = 'Etkinlikler-".$this->lib->filter->post('date_submit')."',
										`ru` = '".$this->app->language('events')."-".$this->lib->filter->post('date_submit')."'
			";

			if(!$db->query($sql_insert)){
				echo '0';
				return false;
			}
			$date  = 'Events-'.$this->lib->filter->post('date_submit');
			$date_tr  = 'Etkinlikler'.'-'.$this->lib->filter->post('date_submit');
			$date_ru  = $this->app->language('events').'-'.$this->lib->filter->post('date_submit');
			
			$this->app->set_language($lang);
			
			$alias = mb_strtolower($date, 'UTF-8');
		

			$file = TK_CUSTOM_PATH.'config/aliases.ini';
			$this->lib->ini->instance($file);
		
		
		
			if(!$this->lib->ini->section_exists($alias))	{
				
				$alias_tr = mb_strtolower($date_tr, 'UTF-8');
				$alias_ru = mb_strtolower($date_ru, 'UTF-8');
	
				// echo $alias_ru; exit;
				
				// English
				
				$items = array('language_prefix'=>'en', 'id_addon'=>'info', 'action'=>'daily_events', 'params'=>'id/'.$this->lib->filter->post('date_submit'));
				$alias_action =	$this->lib->ini->section_set($alias, $items);
				$this->lib->ini->file_save($file, $alias_action);
						
				// Turkish
				$items = array('language_prefix'=>'tr', 'id_addon'=>'info', 'action'=>'daily_events', 'params'=>'id/'.$this->lib->filter->post('date_submit'));
				$alias_action =	$this->lib->ini->section_set($alias_tr, $items);
				$this->lib->ini->file_save($file, $alias_action);
						
				// Russian
				$items = array('language_prefix'=>'ru', 'id_addon'=>'info', 'action'=>'daily_events', 'params'=>'id/'.$this->lib->filter->post('date_submit'));
				$alias_action =	$this->lib->ini->section_set($alias_ru, $items);
				$this->lib->ini->file_save($file, $alias_action);
						
			}
			
				
				
		}
	 	$sql_m = "SELECT 
					CASE
						WHEN `date`.`status` = 1 
						THEN `date`.`start_date`
						WHEN `date`.`status` = 2 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL 1 * `numbers`.`number` DAY
						) 
						WHEN `date`.`status` = 3 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL `numbers`.`number` WEEK
						) 
						WHEN `date`.`status` = 4 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL `numbers`.`number` MONTH
						) 
						ELSE '' 
					  END AS `start_date`,
					  
					  `date`.`start_time`,
					  `date`.`status` AS `status_date`,
					  `info_q`.`id`,
					  `info_q`.`text_".$lang."` AS `q_".$lang."`,
					  `info_q`.`answer_ids`,
					  `info_q`.`type_id`,
					  `info_q`.`status`,
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_".$lang."` AS `a_".$lang."`,
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description` AS `description`,
					  `file_url_type`.`name`,
					  `alias`.`en`,
					  `alias`.`ru`,
					  `alias`.`tr`,
					  `al`.`".$lang."` AS `alias`,
					  `file_url_type`.`id` AS `url_type` 
					FROM
					  `numbers` 
					  LEFT JOIN `date` 
						ON `date`.`status` = `numbers`.`event_type_id` 
					  LEFT JOIN `info_q` 
						ON `info_q`.`id` = `date`.`client_id` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
						AND `info_a`.`status` = '1' 
						AND `info_a`.`order` = '1' 
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`".$lang."` = '".$this->app->language('events')."-".$this->lib->filter->post('date_submit')."'
					  LEFT JOIN `alias` AS al
					    ON al.id  = `info_q`.`alias_id`			
					WHERE `info_q`.`type_id` = '2' 
					  AND `info_q`.`status` = '1' 
					  AND DATE(`date`.`end_date`) >= DATE('".$this->lib->filter->post('date_submit')."') 
					  AND DATE(`date`.`start_date`) <= DATE('".$this->lib->filter->post('date_submit')."')
					  GROUP BY `info_q`.`id`
					ORDER BY `date`.`start_time` ASC 
					";
		$result_m = $db->query($sql_m);
		if(!$db->num_rows($result_m)>0){
			echo '0';
			return;
		}
		
		$view->result = $result_m;
		$data = $view->run();
		echo $data;
		return true;
	
	}
	
	
	public function action_event_date_generator() {
		
		$this->app->set_template('info/event_date_generator');
		$view = $this->load_view('info/event_date_generator');
		
		echo $view->run();
		return true;
	
	}
	
	
	// Event Generator
	public function action_daily_events() {
		// $this->authorisation();
		
		if($this->lib->url->params('id')) {
			$date = $this->lib->url->params('id');
		} else if($this->lib->filter->post('id')){
			$date = $this->lib->filter->post('id');
		} else {
			echo '0';
			return false;
		}
			
		
		$this->app->set_template('info/answers');
		$view = $this->load_view('info/events_generator');
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		 
		
	 	$sql = "SELECT 
					CASE
						WHEN `date`.`status` = 1 
						THEN `date`.`start_date`
						WHEN `date`.`status` = 2 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL 1 * `numbers`.`number` DAY
						) 
						WHEN `date`.`status` = 3 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL `numbers`.`number` WEEK
						) 
						WHEN `date`.`status` = 4 
						THEN DATE_ADD(
						  `date`.`start_date`,
						  INTERVAL `numbers`.`number` MONTH
						) 
						ELSE '' 
					  END AS `start_date`,
					  `date`.`start_time`,
					  `date`.`status` AS `status_date`,
					  `info_q`.`id`,
					  `info_q`.`text_".$lang."` AS `q_".$lang."`,
					  `info_q`.`answer_ids`,
					  `info_q`.`type_id`,
					  `info_q`.`status`,
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_".$lang."` AS `a_".$lang."`,
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description` AS `description`,
					  `file_url_type`.`name`,
					  `alias`.`en`,
					  `alias`.`ru`,
					  `alias`.`tr`,
					  `al`.`".$lang."` AS `alias`,
					  `file_url_type`.`id` AS `url_type` 
					FROM
					  `numbers` 
					  LEFT JOIN `date` 
						ON `date`.`status` = `numbers`.`event_type_id` 
					  LEFT JOIN `info_q` 
						ON `info_q`.`id` = `date`.`client_id` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
						AND `info_a`.`status` = '1' 
						AND `info_a`.`order` = '1' 
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`".$lang."` = '".$this->app->language('events')."-".$date."' 
					  LEFT JOIN `alias` AS al
					    ON al.id  = `info_q`.`alias_id`
					WHERE `info_q`.`type_id` = '2' 
					  AND `info_q`.`status` = '1' 
					  AND DATE(`date`.`end_date`) >= DATE('".$date."') 
					  AND DATE(`date`.`start_date`) <= DATE('".$date."')
					  GROUP BY `info_q`.`id`
					ORDER BY `date`.`start_time` ASC 
					";
		$result = $db->query($sql);
		if(!$db->num_rows($result)>0){
			echo '0';
			return;
		}
		
		$view->result = $result;
		$view->Edate = $date;
		echo $view->run();
		return true;	
		
		
	}
	
	
	
	/*
	// Add add edit meta tags
	*/
	
	public function action_ax_add_edit_meta_tags() {
		
		if (!$this->lib->filter->post('q_id')) {
			echo '0';
			return false;			
		}
		
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT `clients_id` FROM  `meta_tags`
				WHERE `clients_id` = '".$this->lib->filter->post('q_id')."';
				";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}

		if (!$this->lib->filter->post('title')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('description')) {
			echo '3';
			return false;			
		}
		
		if (!$this->lib->filter->post('og_url')) {
			echo '4';
			return false;			
		}
		
		if (!$this->lib->filter->post('og_site_name')) {
			echo '5';
			return false;			
		}
		
		// if (!$this->lib->filter->post('og_image')) {
			// echo '6';
			// return false;			
		// }
		
		
		
		
		if ($db->num_rows($result)>0) {
		 	$sql_q = "UPDATE `meta_tags` SET
						`title_".$lang."` = '".$this->lib->filter->post('title')."',
						`description_".$lang."` = '".$this->lib->filter->post('description')."',
						`og_url_".$lang."` = '".$this->lib->filter->post('og_url')."',
						`og_site_name_".$lang."` = '".$this->lib->filter->post('og_site_name')."',
						`og_image` = '".$this->lib->filter->post('og_image')."',
						`og_video` = '".$this->lib->filter->post('og_video')."'
					  WHERE `clients_id` = '".$this->lib->filter->post('q_id')."';
			"; 
		} else {
			$sql_q = "INSERT INTO `meta_tags` SET
					    `clients_id` = '".$this->lib->filter->post('q_id')."',
						`title_".$lang."` = '".$this->lib->filter->post('title')."',
						`description_".$lang."` = '".$this->lib->filter->post('description')."',
						`og_url_".$lang."` = '".$this->lib->filter->post('og_url')."',
						`og_site_name_".$lang."` = '".$this->lib->filter->post('og_site_name')."',
						`og_image` = '".$this->lib->filter->post('og_image')."',
						`og_video` = '".$this->lib->filter->post('og_video')."',
						`status` = '1'	
							
			";
		}
		
		$result_q = $db->query($sql_q);
		if (!$result_q) {
			echo '0';
			return false;
		}
		
		
		echo '1';
		return true;
		
	}	
	
	
		
	public function action_ax_add_edit_meta() {
		
		if (!$this->lib->url->params('id')) {
			echo '0';
			return false;			
		}
		
		$view = $this->load_view('info_modal/meta_tags');
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "SELECT
				  `id`,
				  `clients_id`,
				  `title_".$lang."`,
				  `description_".$lang."`,
				  `og_url_".$lang."`,
				  `og_site_name_".$lang."`,
				  `og_video`,
				  `og_image`,
				  `status`
				FROM `meta_tags`
				WHERE `clients_id` = '".$this->lib->url->params('id')."';
				";
		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}
				
		$view->result = $result;
		$view->q_id = $this->lib->url->params('id');
		
		$data = '<div class="modal"  style="display:none;">'.$view->run().'</div>';
		echo $data;
		return true;
		
	}
	
	
	public function action_ax_events() {
		
		$view = $this->load_view('info/events');
		$where = '';
		$from = 0;
		$numbers = 5;
		$to = $numbers;
		
		$view->numbers = $numbers;
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$view->search = true;
		
		
		
		
		if ($this->lib->filter->post('pagination_val')){
			$view->pagination_val = $this->lib->filter->post('pagination_val');
			$from = (int)$this->lib->filter->post('pagination_val')*$to;
		}
		
		if ($this->lib->filter->post('search')) {
			$where = "AND `info_q`.`text_".$lang."` LIKE '%".$this->lib->filter->post('search')."%' ";			
		}
		
		
		
		     $sql = "SELECT 
 CASE
    WHEN `date`.`status` = 1 
    AND DATE(`date`.`start_date`) >= DATE('".date('Y-m-d')."') 
    THEN `date`.`start_date` 
    WHEN `date`.`status` = 2 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL 1 * `numbers`.`number` DAY
    ) >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL 1 * `numbers`.`number` DAY
    ) 
    WHEN `date`.`status` = 3 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` WEEK
    )  >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` WEEK
    ) 
    WHEN `date`.`status` = 4 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` MONTH
    )  >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` MONTH
    ) 
    ELSE '2028-01-01' 
  END AS `start_date`,
  
  
  `date`.`start_time`,
  `date`.`status` AS `status_date`,
  `info_q`.`id`,
  `info_q`.`text_".$lang."` AS `q_".$lang."`,
  `info_q`.`answer_ids`,
  `info_q`.`type_id`,
  `info_q`.`status`,
  `alias`.`".$lang."` AS `alias_".$lang."`,
  `info_type`.`type`,
  `info_a`.`id` AS `answer_id`,
  `info_a`.`text_".$lang."` AS `a_".$lang."`,
  `info_a`.`order`,
  `file_url`.`name` AS `file_url`,
  `file_url`.`description` AS `description`,
  `file_url_type`.`name`,
  `file_url_type`.`id` AS `url_type` 
FROM
  `numbers` 
  LEFT JOIN `date` 
    ON `date`.`status` = `numbers`.`event_type_id` 
  LEFT JOIN `info_q` 
    ON `info_q`.`id` = `date`.`client_id` 
  LEFT JOIN `info_a` 
    ON FIND_IN_SET(
      `info_a`.`id`,
      `info_q`.`answer_ids`
    ) 
    AND `info_a`.`status` = '1' 
    AND `info_a`.`order` = '1' 
  LEFT JOIN `info_type` 
    ON `info_type`.`id` = `info_q`.`type_id` 
  LEFT JOIN `file_url` 
    ON `file_url`.`id` = `info_a`.`file_url` 
  LEFT JOIN `file_url_type` 
    ON `file_url_type`.`id` = `file_url`.`type_id` 
  LEFT JOIN `alias` 
    ON `alias`.`id` = `info_q`.`alias_id` 
WHERE `info_q`.`type_id` = '2' 
  AND `info_q`.`status` = '1' 
  AND `info_q`.`id` <> '40'
  AND `date`.`end_date` >= CURDATE()
					".$where."
ORDER BY start_date ASC 
				LIMIT ".$from.", ".$to." ";
				 
				
				
				
			$result = $db->query($sql);
			if (!$result) {
				echo '0';
				return false;
			}
					
			$view->result = $result;
			$num = $db->num_rows($result); 
			$view->num = $num;
			

				
			if($this->lib->filter->post('old_pagination_val')){
				$view->old_pagination_val = $this->lib->filter->post('old_pagination_val');
			} else {
				$view->old_pagination_val = $this->lib->url->params('old_pagination_val');
			}	
				
				
			// $view->num = $this->lib->filter->post('num');
			$view->search_box = $this->lib->url->params('search');
			
			$data =  $view->run();
			echo $data;
			return true;		
	
	
	}
	
	
	public function action_events() {
		// echo $this->lib->url->params('search'); exit;
		// $this->authorisation();
		
		
		$this->app->set_template('info/events');
		$view = $this->load_view('info/events');
		
		$numbers = 5;
		$view->numbers = $numbers;
		$view->search_box = $this->lib->url->params('search');
		$limit = "LIMIT 0, ".$numbers." ";
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$where = '';
		if ($this->lib->url->params('search')) {
			$where = "AND `info_q`.`text_".$lang."` LIKE '%".$this->lib->url->params('search')."%' ";			
		}
		
		
	 	$sql_num = "SELECT 
  `date`.`start_date`,
  `date`.`start_time`,
  `date`.`status` AS `status_date`,
  `info_q`.`id`,
  `info_q`.`text_en` AS `q_en`,
  `info_q`.`answer_ids`,
  `info_q`.`type_id`,
  `info_q`.`status`,
  `alias`.`en` AS `alias_en`,
  `info_type`.`type`,
  `info_a`.`id` AS `answer_id`,
  `info_a`.`text_en` AS `a_en`,
  `info_a`.`order`,
  `file_url`.`name` AS `file_url`,
  `file_url`.`description` AS `description`,
  `file_url_type`.`name`,
  `file_url_type`.`id` AS `url_type` 
FROM
  `date` 
  LEFT JOIN `info_q` 
    ON `info_q`.`id` = `date`.`client_id` 
  LEFT JOIN `info_a` 
    ON FIND_IN_SET(
      `info_a`.`id`,
      `info_q`.`answer_ids`
    ) 
    AND `info_a`.`status` = '1' 
    AND `info_a`.`order` = '1' 
  LEFT JOIN `info_type` 
    ON `info_type`.`id` = `info_q`.`type_id` 
  LEFT JOIN `file_url` 
    ON `file_url`.`id` = `info_a`.`file_url` 
  LEFT JOIN `file_url_type` 
    ON `file_url_type`.`id` = `file_url`.`type_id` 
  LEFT JOIN `alias` 
    ON `alias`.`id` = `info_q`.`alias_id` 
WHERE  `info_q`.`status` = '1'
AND `info_q`.`id` <> '40' 
  AND `date`.`end_date` >= DATE('".date('Y-m-d')."') 
  AND `date`.`status` <> '0'
ORDER BY start_date ASC -- LIMIT 0, 100"; 
	
	/* 	$sql_num = "SELECT 
  CASE
    WHEN `date`.`status` = 1 
    AND DATE(`date`.`start_date`) >= DATE('".date('Y-m-d')."') 
    THEN `date`.`start_date` 
    WHEN `date`.`status` = 2 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL 1 * `numbers`.`number` DAY
    ) >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL 1 * `numbers`.`number` DAY
    ) 
    WHEN `date`.`status` = 3 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` WEEK
    )  >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` WEEK
    ) 
    WHEN `date`.`status` = 4 
    AND DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` MONTH
    )  >= DATE('".date('Y-m-d')."') 
    THEN DATE_ADD(
      `date`.`start_date`,
      INTERVAL `numbers`.`number` MONTH
    ) 
    ELSE '2028-01-01' 
  END AS `start_date`,

  `date`.`start_time`,
  `date`.`status` AS `status_date`,
  `info_q`.`id`,
  `info_q`.`text_".$lang."` AS `q_".$lang."`,
  `info_q`.`answer_ids`,
  `info_q`.`type_id`,
  `info_q`.`status`,
  `alias`.`".$lang."` AS `alias_".$lang."`,
  `info_type`.`type`,
  `info_a`.`id` AS `answer_id`,
  `info_a`.`text_".$lang."` AS `a_".$lang."`,
  `info_a`.`order`,
  `file_url`.`name` AS `file_url`,
  `file_url`.`description` AS `description`,
  `file_url_type`.`name`,
  `file_url_type`.`id` AS `url_type` 
FROM
  `numbers` 
  LEFT JOIN `date` 
    ON `date`.`status` = `numbers`.`event_type_id` 
  LEFT JOIN `info_q` 
    ON `info_q`.`id` = `date`.`client_id` 
  LEFT JOIN `info_a` 
    ON FIND_IN_SET(
      `info_a`.`id`,
      `info_q`.`answer_ids`
    ) 
    AND `info_a`.`status` = '1' 
    AND `info_a`.`order` = '1' 
  LEFT JOIN `info_type` 
    ON `info_type`.`id` = `info_q`.`type_id` 
  LEFT JOIN `file_url` 
    ON `file_url`.`id` = `info_a`.`file_url` 
  LEFT JOIN `file_url_type` 
    ON `file_url_type`.`id` = `file_url`.`type_id` 
  LEFT JOIN `alias` 
    ON `alias`.`id` = `info_q`.`alias_id` 
WHERE `info_q`.`type_id` = '2' 
  AND `info_q`.`status` = '1' 
  AND `info_q`.`id` <> '40' 
  AND `date`.`end_date` >= DATE('".date('Y-m-d')."')
  ".$where."
ORDER BY start_date ASC 
-- LIMIT 0, 100
";
		
		
		
			$sql_num = "SELECT 
					  `date`.`start_date`,
					  `date`.`start_time`, 	
					  `date`.`status` AS `status_date`,
					  `info_q`.`id`,
					  `info_q`.`text_".$lang."` AS `q_".$lang."`,
					  `info_q`.`answer_ids`,
					  `info_q`.`type_id`,
					  `info_q`.`status`, 
					  `alias`.`".$lang."` AS `alias_".$lang."`,
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  `info_a`.`text_".$lang."` AS `a_".$lang."`,
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description` AS `description`,
					  `file_url_type`.`name`,
					  `file_url_type`.`id` AS `url_type`
					FROM
					  `info_q` 
					  LEFT JOIN `info_a` 
						ON FIND_IN_SET(
						  `info_a`.`id`,
						  `info_q`.`answer_ids`
						) 
						AND `info_a`.`status` = '1'
						AND `info_a`.`order` = '1'
					  LEFT JOIN `info_type` 
						ON `info_type`.`id` = `info_q`.`type_id` 
					  LEFT JOIN `file_url` 
						ON `file_url`.`id` = `info_a`.`file_url` 
					  LEFT JOIN `file_url_type` 
						ON `file_url_type`.`id` = `file_url`.`type_id` 
					  LEFT JOIN `alias` 
						ON `alias`.`id` = `info_q`.`alias_id`
					  LEFT JOIN `date`
						ON `date`.`client_id` = `info_q`.`id`  			
				WHERE  `info_q`.`type_id` = '2'	
					AND `info_q`.`status` = '1'
					AND `date`.`end_date` >= CURDATE()
				GROUP BY `info_q`.`id`				
				ORDER BY `date`.`start_date` ASC 
				";
				
			*/	
			$result_num = $db->query($sql_num);
			
				
			$sql = $sql_num.$limit;
			$result = $db->query($sql);
			
			if ($this->lib->url->params('search')) {
				$num = $db->num_rows($result); 
			} else {
				$num = $db->num_rows($result_num); 
			}
				
			
			if($this->lib->filter->post('old_pagination_val')){
				$view->old_pagination_val = $this->lib->filter->post('old_pagination_val');
			} else {
				$view->old_pagination_val = $this->lib->url->params('old_pagination_val');
			}	
			
			$view->num = $num;
			if (!$result) {
				echo '0';
				return false;
			}
					
			$view->result = $result;
			echo $view->run();
			return true;		
			
		
	}
	
	
	
	public function action_add_info_q() {
		
		$this->authorisation();

		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/add_info_q');
	
		echo $view->run();
		return true;
	}
	
	public function action_ax_delete_answer() {
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('id')) {
			echo '0';
			return false;			
		}
		
		$db = $this->lib->mysql;
		
		$sql = "UPDATE `info_a` SET 
							 `status` = '0'
				WHERE `id` = '".$this->lib->filter->post('id')."'		
				";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
							 
		
		echo '1';
		return true;
	}
	
	public function action_ax_add_info_q() {
		// $this->authorisation();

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
		
		if($this->lib->filter->post('type') == '2') {
			
			$insert_id = $db->insert_id($result);
			$sql_date = "INSERT INTO `date` SET `client_id` = '".$insert_id."' ";
			$result_date = $db->query($sql_date);
			if (!$result) {
				echo '0';
				return false;
			}	
	
		}					 
		
		
		echo '1';
		return true;
	}
	
	
	

	
	public function action_ax_get_price_form() {
		
		// $this->authorisation();
		$view = $this->load_view('info/get_price_form');
		
		$db = $this->lib->mysql;
		$sql = 'SELECT 
				  `transport_type`.`name`,
				  `transport_type`.`description`,
				  `transport`.`id`,
				  `transport`.`people_num`,
				  `transport`.`driver`,
				  `transport`.`car_numbers`,
				  `transport`.`driver_phone`,
				  `transport`.`photo`,
				  `transport`.`status` 
				FROM
				  `transport` 
				  LEFT JOIN `transport_type` 
					ON `transport`.`type_id` = `transport_type`.`id` ';
		$result = $db->query($sql);
		
		$view->result = $result; 
		
		echo $view->run();
		return true;
	
	}
	
	public function action_add_transport() {
		
		$this->authorisation();

		$this->app->set_template('info/add_transport');
		$view = $this->load_view('info/add_transport');
	
		echo $view->run();
		return true;
	}
	
	
	
	public function action_ax_add_transport() {
		// $this->authorisation();

		
		
		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('type')) {
			echo '2';
			return false;			
		}
		
		if (!$this->lib->filter->post('people')) {
			echo '3';
			return false;			
		}
		
		if (!$this->lib->filter->post('driver')) {
			echo '4';
			return false;			
		}
		
		if (!$this->lib->filter->post('car_numbers')) {
			echo '5';
			return false;			
		}
		
		if (!$this->lib->filter->post('driver_phone')) {
			echo '6';
			return false;			
		}
		
		
		
		$file_url = '';
		
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		
		$sql_q = '';
		
		// $path = TK_CUSTOM_PATH.'images';	

				// echo $filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);

				
			/*	
				$name = $this->lib->file->uname();
				
				$filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);
		*/
		
		
		$path = TK_CUSTOM_PATH.'images'.TK_DS.'transport';
		$name = $this->lib->file->uname();

		
		
				$detectedType = $_FILES['my-file']['type'];
				$fArr = explode('/', $detectedType);
				$type = $fArr['1'];
				$filename = $name.'.'.$fArr['1'];
				
				
		$upload = $this->lib->file->upload($path, 'my-file', $filename);
		
		$sql = "INSERT INTO `transport` SET 
							 `type_id` = '".$this->lib->filter->post('type')."',
							 `people_num` = '".$this->lib->filter->post('people')."',
							 `driver` = '".$this->lib->filter->post('driver')."',
							 `car_numbers` = '".$this->lib->filter->post('car_numbers')."',
							 `driver_phone` = '".$this->lib->filter->post('driver_phone')."',
							 `photo` = '".$filename."',
							 `status` = '1' ";
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		}	
							 
		
		echo '1';
		return true;
	}
	
	
	
	
	public function action_add_transport_type() {
		
		$this->authorisation();

		$this->app->set_template('info/add_transport_type');
		$view = $this->load_view('info/add_transport_type');
	
		echo $view->run();
		return true;
	}
	
		
	public function action_ax_add_transport_type() {
		// $this->authorisation();

		if($this->app->request_method() != 'POST') {
			echo 0;
			return false;
		}
		
		if (!$this->lib->filter->post('text')) {
			echo '2';
			return false;			
		}
		
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		$sql = "INSERT INTO `transport_type` SET 
							 `name` = '".$this->lib->filter->post('text')."',
							 `description` = '".$this->lib->filter->post('textarea')."',
							 `status` = '1' ";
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
		// $this->authorisation();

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
	// Not in use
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
					  `answer_ids` = '".$answer_ids."'
					  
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
	
	public function action_ax_edit_answer() {
		// $this->authorisation();
		
		
		if (!$this->lib->filter->post('id')) {
			echo '0';
			return false;
		}
		
		if (!$this->lib->filter->post('a_id')) {
			echo '0';
			return false;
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
				
				$text_a = $this->lib->filter->post('text');
				
				$path = TK_CUSTOM_PATH.'images';	

				// $name = $this->lib->file->uname();
				// echo $filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);

				$detectedType = $_FILES['my-file']['type'];
				$fArr = explode('/', $detectedType);
				$type = $fArr['1'];
				$filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);
				$filename = $filename.'.'.$fArr['1'];
				
				// Check if uploading file exists in server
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
				$text_a = $this->lib->filter->post('text');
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
				
				$text_a = $this->lib->filter->post('text');
				
				$y_link = trim($this->lib->filter->post('youtube_link'));
				$arr_y = explode('?v=', $y_link);
				$arr_y['1'];
				$sql_Y_S = "SELECT* FROM `file_url` WHERE `type_id` = '3' AND `name` = '".$arr_y['1']."'";
				$result_Y_S = $db->query($sql_Y_S);	
				
				if(!$db->num_rows($result_Y_S)>0) {
					$sql_Y = "INSERT INTO `file_url` SET
									 `name` = '".$arr_y['1']."',
									 `type_id` = '3',
									 `description` = '".$this->lib->filter->post('description')."',
									 `status` = '1'
						 
				              ";
					$result_Y = $db->query($sql_Y);	
					
					$file_url = $db->insert_id($result_Y);
				} else {
					$Row_result_Y_S = $db->assoc($result_Y_S);
					$file_url = $Row_result_Y_S['id'];
				}
					
				
				
				
		
			}
			
			if ($this->lib->filter->post('file_type')=='4') {
				if (!$this->lib->filter->post('facebook_post')){
					echo '7';
					return false;
				}
				
				$text_a = $this->lib->filter->post('text');
				
				$sql_FB = "SELECT* FROM `file_url` WHERE `type_id` = '4' AND `name` = '".$this->lib->filter->post('facebook_post')."'";
				$result_FB = $db->query($sql_FB);	
				
				if(!$db->num_rows($result_FB)>0) {
					$sql_f_b = "INSERT INTO `file_url` SET
									 `name` = '".$this->lib->filter->post('facebook_post')."',
									 `type_id` = '4',
									 `status` = '1'
				              ";
						 
					$result_f_b = $db->query($sql_f_b);	
					
					$file_url = $db->insert_id($result_f_b);
				} else {
					$Row_result_FB = $db->assoc($result_FB);
					$file_url = $Row_result_FB['id'];
				}
				
				
			}

			if ($this->lib->filter->post('file_type')=='5') {
					
				
				if (!$this->lib->filter->post('send_button_url')){
					
					if (!$this->lib->filter->post('button_name')){
						echo '8';
						return false;
					}
					
					if (!$this->lib->filter->post('post_button')){
						echo '9';
						return false;
					}
					
					
					
				 	$sql_BT = "SELECT 
									  `file_url`.`id`,
									  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
									  `url_details`.`url_".$lang."`
									FROM
									  `url_details` 
									  LEFT JOIN `file_url` 
										ON `file_url`.`id` = `url_details`.`file_url_id`
									WHERE `file_url`.`type_id` = '5' 
									  AND `url_details`.`name_".$lang."` = '".$this->lib->filter->post('button_name')."'";
					$result_BT = $db->query($sql_BT);	
					
					if($db->num_rows($result_BT)>0) {
						echo '10';
						return false;
					}
					
				 	$sql_lang = "SELECT 
									  `file_url`.`id`,
									  `url_details`.`file_url_id`,
									  `url_details`.`name_en`
									FROM
									  `info_a` 
									  LEFT JOIN `file_url` 
										ON `file_url`.`id` = `info_a`.`file_url` 
									  LEFT JOIN `url_details`
									  ON `url_details`.`file_url_id` = `file_url`.`id`  
									WHERE `info_a`.`id` = '".$this->lib->filter->post('a_id')."' 
									";
					$result_lang = $db->query($sql_lang);
					$row_lang = $db->assoc($result_lang);
					
					if($row_lang['file_url_id']) {
						$file_url = $row_lang['file_url_id'];
						
					 	$sql_url_details = "UPDATE `url_details` SET
									 `name_".$lang."` = '".$this->lib->filter->post('button_name')."',
									 `url_".$lang."` = '".$this->lib->filter->post('post_button')."',
									 `status` = '1'	
									 WHERE `url_details`.`file_url_id` = '".$row_lang['file_url_id']."'
									 ";
						$result_url_details = $db->query($sql_url_details);	
									 
						if(!$result_url_details) {
							echo '0';
							return false;
						}
					} else {
						
					
					
					 	$sql_BT = "INSERT INTO `file_url` SET
										 `type_id` = '5',
										 `status` = '1'
								  ";
							 
						$result_BT = $db->query($sql_BT);	
						$file_url = $db->insert_id($result_BT);
						
					 	$sql_url_details = "INSERT INTO `url_details` SET
									 `name_".$lang."` = '".$this->lib->filter->post('button_name')."',
									 `url_".$lang."` = '".$this->lib->filter->post('post_button')."',
									 `file_url_id` = '".$file_url."',
									 `status` = '1'	";
						$result_url_details = $db->query($sql_url_details);	
									 
						if(!$result_url_details) {
							echo '0';
							return false;
						}
					
					}
						
				} else {
						$file_url = $this->lib->filter->post('send_button_url');
				}
					
				$text_a = $this->lib->filter->post('text');	
				
			}
			
			if ($this->lib->filter->post('file_type')=='6') {
				
				if ($this->lib->filter->post('map_id')){
				
				 	$sql_a_id = "SELECT `id` FROM `info_a` WHERE `info_a`.`file_url` = '".$this->lib->filter->post('map_id')."' ";
					$r_a_id = $db->query($sql_a_id);
					
					$row_a_id = $db->assoc($r_a_id);
				 	$id_a = $row_a_id['id'];
				
				} else{
					
					if (!$this->lib->filter->post('map_description')){
						echo '10';
						return false;
					}
					
					if (!$this->lib->filter->post('map')){
						echo '11';
						return false;
					}
					
					
					$sql_map = "INSERT INTO `file_url` SET
									 `name` = '".$this->lib->filter->post('map')."',
									 `description` = '".$this->lib->filter->post('map_description')."',
									 `type_id` = '6',
									 `status` = '1'					 
								 ";
					$result_map = $db->query($sql_map);	
					
					$file_url = $db->insert_id($result_map);
					
					
				
				}
			
			
				$text_a = $this->lib->filter->post('text');	
			
			}
			
			
			// Edit price
			if ($this->lib->filter->post('file_type')=='7') {
				
				// echo $lang; exit;
					
				if (!$this->lib->filter->post('p_count')){
					return false;
				}
				$price_url = '';
				$p_count = $this->lib->filter->post('p_count');
				
				$i = 1;
				$u = 0;
				while($u < $p_count) {
					

					if($this->lib->filter->post('price_'.$i) !== 'undefined') {	
						
						$new_p_url = '';
						if ($this->lib->filter->post('price_id_'.$i) == 'undefined') {
							$sql_price = "INSERT INTO `price` (`price`, `product_id`, `text_".$lang."`, `order`, `status`)
										VALUES ('".$this->lib->filter->post('price_'.$i)."', '".$this->lib->filter->post('id')."', '".$this->lib->filter->post('p_text_'.$i)."', '".$i."', '1');";
							$result_price = $db->query($sql_price);	
							
							$new_p_url = $new_p_url.','.$db->insert_id($result_price);
						} 	else{
								$sql_edit_price = "UPDATE `price`
										SET 
										  `price` = '".$this->lib->filter->post('price_'.$i)."',  
										  `order` = '".$i."',
										  `text_".$lang."` = '".$this->lib->filter->post('p_text_'.$i)."',
										  `status` = '1'
										WHERE `id` = '".$this->lib->filter->post('price_id_'.$i)."';";
								$db->query($sql_edit_price);
						
						
							$price_url = $price_url.','.$this->lib->filter->post('price_id_'.$i);
						}
						
					} 
					$i++;
					$u++;
				}	
				

				$price_url = $price_url.$new_p_url; 
				$price_url = substr( $price_url, 1 );
					
				$sql_f_u_price = "INSERT INTO `file_url` SET
									 `name` = '".$price_url."',
									 `type_id` = '7',
									 `status` = '1'					 
								 ";
					$result_f_u_price = $db->query($sql_f_u_price);	
					
					$file_url = $db->insert_id($result_f_u_price);
						
				
				
			
			
				$text_a = $this->lib->filter->post('text');	
			
			}
			
			
			
			
		} else {
			$text_a = $this->lib->filter->post('text');
		}

		
		
		if (!$this->lib->filter->post('map_id')){
		
		 	 $sql = "UPDATE  `info_a` SET
					 `text_".$lang."` = '".$text_a."',
					 `file_url` = '".$file_url."',
					 `add_user_id` = '".$this->lib->session->get('id', 'user')."',
					 `order` = '".$this->lib->filter->post('new_order')."',
					 `status` = '1'
					 WHERE `id` = '".$this->lib->filter->post('a_id')."'
					 ";
			$result = $db->query($sql);	
			if(!$result) {
				echo '0';
				return false;
			}
			$id_a = $this->lib->filter->post('a_id');
			
		}
		
		
		
		if ($this->lib->filter->post('order') !== $this->lib->filter->post('new_order')){	
			$new_order = $this->lib->filter->post('new_order');
			if($this->lib->filter->post('order') < $new_order){$order_by = 'DESC';} else {$order_by = 'ASC';}
			
			$sql_order = "SELECT `info_q`.`answer_ids`, `info_a`.`order`, `info_a`.`id` FROM `info_q` LEFT JOIN `info_a` ON FIND_IN_SET(`info_a`.`id`, `info_q`.`answer_ids`) 
						  WHERE `info_q`.`id` = '".$this->lib->filter->post('id')."'
						  ORDER BY `info_a`.`order` ".$order_by."
						  ";
			$result_order = $db->query($sql_order);
			if(!$result_order) {
				echo '0';
				return false;
			}
			$num = $db->num_rows($result_order);
			
			
			
			
			
			
			if($this->lib->filter->post('order') < $new_order){
				while($row_order = $db->assoc($result_order)){
					
					if($row_order['order'] == $new_order AND $row_order['id'] !== $this->lib->filter->post('a_id')) {
						
						
						$new_order = $new_order-1;
						
							$sql_update = " UPDATE `info_a`
											SET `order` = '".$new_order."'  
											WHERE `id` = '".$row_order['id']."';
													";
						$result_update = $db->query($sql_update);
					}
						
					if($row_order['order'] == $new_order AND $row_order['id'] == $this->lib->filter->post('a_id')){
					
						$sql_update = " UPDATE `info_a`
										SET `order` = '".$this->lib->filter->post('new_order')."'  
										WHERE `id` = '".$row_order['id']."';
									   ";
						$result_update = $db->query($sql_update);
					}
					
				
					// $row_order
				}
			} 
			
			
			
			
			
			
			
			if($this->lib->filter->post('order') > $new_order){
				while($row_order = $db->assoc($result_order)){
					
					if($row_order['order'] == $new_order AND $row_order['id'] !== $this->lib->filter->post('a_id')) {
						
						
						$new_order = $new_order+1;
						
							$sql_update = " UPDATE `info_a`
											SET `order` = '".$new_order."'  
											WHERE `id` = '".$row_order['id']."';
													";
						$result_update = $db->query($sql_update);
					}
						
					if($row_order['order'] == $new_order AND $row_order['id'] == $this->lib->filter->post('a_id')){
					
						$sql_update = " UPDATE `info_a`
										SET `order` = '".$this->lib->filter->post('new_order')."'  
										WHERE `id` = '".$row_order['id']."';
									   ";
						$result_update = $db->query($sql_update);
					}
					
				
					
					
					
					// if($row_order['order'] == $new_order) {
						// $new_order = $row_order['order']-1;
						// $sql_update = " UPDATE `info_a`
										// SET `order` = '".$a_order."'  
										// WHERE `id` = '".$row_order['id']."';
										// ";
						// $result_update = $db->query($sql_update);
					// }
					// $row_order
				}
			}
		
		
		
		
		}
		echo '1';
		return true;	
		
	}
	
	public function action_ax_add_answer() {
		// $this->authorisation();
		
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
				$text_a = $this->lib->filter->post('text');
				$path = TK_CUSTOM_PATH.'images';	

				// $name = $this->lib->file->uname();
				// echo $filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);

				$detectedType = $_FILES['my-file']['type'];

				$fArr = explode('/', $detectedType);
				$type = $fArr['1'];
				
				$filename = pathinfo($_FILES['my-file']['name'], PATHINFO_FILENAME);
				if($fArr['1']=='jpeg') {
					$fArr['1'] = 'jpg';
				}
				$filename = $filename.'.'.$fArr['1'];
				
				// print_r($_FILES['my-file']);
				// exit;
				
				$my_images = $this->lib->file->ls($path);
				// $aaaa = $this->lib->file->perms($path.'/1sulfur_baths.jpg');
					// echo $filename.'kkk';
				
				foreach($my_images AS $val) {
					if($filename == $val) {
						echo '2';
						return false;
					}
				}
				
				
				// echo '<br/>';

				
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
				if(!$upload) {
					echo '0';
					return false;
				}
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
				$text_a = $this->lib->filter->post('text');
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
				
				$text_a = $this->lib->filter->post('text');
				
				$y_link = trim($this->lib->filter->post('youtube_link'));
				$arr_y = explode('?v=', $y_link);
				if(count($arr_y)<2){
					echo '6';
					return false;
				}
				
				
				
				
				
				$sql_Y_S = "SELECT* FROM `file_url` WHERE `type_id` = '3' AND `name` = '".$arr_y['1']."'";
				$result_Y_S = $db->query($sql_Y_S);	
				
				if(!$db->num_rows($result_Y_S)>0) {
					$sql_Y = "INSERT INTO `file_url` SET
									 `name` = '".$arr_y['1']."',
									 `type_id` = '3',
									 `description` = '".$this->lib->filter->post('description')."',
									 `status` = '1'
						 
				              ";
					$result_Y = $db->query($sql_Y);	
					
					$file_url = $db->insert_id($result_Y);
				} else {
					$Row_result_Y_S = $db->assoc($result_Y_S);
					$file_url = $Row_result_Y_S['id'];
				}
				
		
			}
				
			if ($this->lib->filter->post('file_type')=='4') {
				if (!$this->lib->filter->post('facebook_post')){
					echo '7';
					return false;
				}
				
				$text_a = $this->lib->filter->post('text');
				
				$sql_fb = "INSERT INTO `file_url` SET
								 `name` = '".$this->lib->filter->post('facebook_post')."',
								 `type_id` = '4',
								 `status` = '1'					 
				             ";
				$result_fb = $db->query($sql_fb);	
				
				$file_url = $db->insert_id($result_fb);
				
				
			}
		
			if ($this->lib->filter->post('file_type')=='5') {
				
				if (!$this->lib->filter->post('send_button_url')){
					if (!$this->lib->filter->post('button_name')){
						echo '8';
						return false;
					}
					
					if (!$this->lib->filter->post('post_button')){
						echo '9';
						return false;
					}
					
					
					$sql_BT = "SELECT 
							  `file_url`.`id`,
							  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
							  `url_details`.`url_".$lang."`
							FROM
							  `url_details` 
							  LEFT JOIN `file_url` 
								ON `file_url`.`id` = `url_details`.`file_url_id`
							WHERE `file_url`.`type_id` = '5' 
							  AND `url_details`.`name_".$lang."` = '".$this->lib->filter->post('button_name')."'";
					$result_BT = $db->query($sql_BT);	
					
					if($db->num_rows($result_BT)>0) {
						echo '10';
						return false;	
					}
						$sql_bt = "INSERT INTO `file_url` SET
										 `type_id` = '5',
										 `status` = '1'					 
								   ";
						
						$result_bt = $db->query($sql_bt);	
						$file_url = $db->insert_id($result_bt);	
						
						$sql_url_details = "INSERT INTO `url_details` SET
											 `name_".$lang."` = '".$this->lib->filter->post('button_name')."',
											 `url_".$lang."` = '".$this->lib->filter->post('post_button')."',
											 `file_url_id` = '".$file_url."',
											 `status` = '1'	
											 ";
						$result_url_details = $db->query($sql_url_details);	
						if(!$result_url_details) {
							echo '0';
							return false;
						}
						
					
				} else {
					$file_url = $this->lib->filter->post('send_button_url');
				}	
				$text_a = $this->lib->filter->post('text');	
			}
			
			if ($this->lib->filter->post('file_type')=='6') {
				
				if ($this->lib->filter->post('map_id')){
				
					$sql_a_id = "SELECT `id` FROM `info_a` WHERE `info_a`.`file_url` = '".$this->lib->filter->post('map_id')."' ";
					$r_a_id = $db->query($sql_a_id);
					
					$row_a_id = $db->assoc($r_a_id);
					$id_a = $row_a_id['id'];
				
				} else{
					
					if (!$this->lib->filter->post('map_description')){
						echo '10';
						return false;
					}
					
					if (!$this->lib->filter->post('map')){
						echo '11';
						return false;
					}
					
					
					$sql_map = "INSERT INTO `file_url` SET
									 `name` = '".$this->lib->filter->post('map')."',
									 `description` = '".$this->lib->filter->post('map_description')."',
									 `type_id` = '6',
									 `status` = '1'					 
								 ";
					$result_map = $db->query($sql_map);	
					
					$file_url = $db->insert_id($result_map);
					
					
				
				}
			
			
				$text_a = $this->lib->filter->post('text');	
			
			}

			// Add price
			if ($this->lib->filter->post('file_type')=='7') {
				
				
					
				if (!$this->lib->filter->post('p_count')){
					// echo '12';
					return false;
				}
				$price_url = '';
				$p_count = $this->lib->filter->post('p_count');
				
				$i = 1;
				$u = 0;
				while($u < $p_count) {
					

					if($this->lib->filter->post('price_'.$i) !== 'undefined') {	
						
						$sql_price = "INSERT INTO `price` (`price`, `product_id`, `text_".$lang."`, `order`, `status`)
									VALUES ('".$this->lib->filter->post('price_'.$i)."', '".$this->lib->filter->post('id')."', '".$this->lib->filter->post('p_text_'.$i)."', '".$i."', '1');";
						$result_price = $db->query($sql_price);	
						
						$price_url = $price_url.','.$db->insert_id($result_price);
					
					}
					$i++;
					$u++;
				}	
				

				$price_url = substr( $price_url, 1 );
					
				$sql_f_u_price = "INSERT INTO `file_url` SET
									 `name` = '".$price_url."',
									 `type_id` = '7',
									 `status` = '1'					 
								 ";
					$result_f_u_price = $db->query($sql_f_u_price);	
					
					$file_url = $db->insert_id($result_f_u_price);
						
				
				
			
			
				$text_a = $this->lib->filter->post('text');	
			
			}
				
			
		
		
		
		
		
		} else {
			$text_a = $this->lib->filter->post('text');
		}
		 $file_url;
		
		if (!$this->lib->filter->post('map_id')){
				 $sql = "INSERT INTO `info_a` SET
						 `text_".$lang."` = '".$text_a."',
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
		} 
		
		
		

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
		
		$sql = "SELECT `id`,  `text_".$this->app->language()."` FROM `info_q` WHERE `id` = '".$q_id."' ";
	
		$result = $db->query($sql);
		$row = $db->assoc($result);
		$type = NULL;

		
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
					  `url_details`.`name_".$lang."` AS `url_name_".$lang."`,
					  `url_details`.`url_".$lang."`,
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
					  LEFT JOIN `url_details` 
						ON `url_details`.`file_url_id` = `file_url`.`id` 			
					WHERE `info_q`.`id` = '".$arr['0']."' AND  `info_a`.`id` = '".$arr['2']."'
";
		
		$main_result = $db->query($main_sql);
		$row_main = $db->assoc($main_result);
		$type=htmlspecialchars_decode("\n");
		$main_part = $main_part.'<textarea name="text" id="text" class="textarea"  >'.$this->lib->addons->sys->action_wrap($row_main['a_'.$lang], 'b_l', $type).'</textarea>';
		
		if($row_main['url_type']=='1'){
			$file = '<img src="'.$this->app->app_url().'images/'.$row_main['file_url'].'" style="width: 50%; margin-bottom: 1%; margin-left: 25%;" />
			
			<div id="suggesstion-box"></div>
			<input type="hidden" name="send_file_url" id="send_file_url" value="'.$row_main['file_url_id'].'" />';
		}
		if($row_main['url_type']=='3'){
			$file = '<iframe width="420" height="250" src="https://www.youtube.com/embed/'.$row_main['file_url'].'"></iframe>
			<textarea placeholder="'.$this->app->language('post_an_url').'" name="youtube_link" id="youtube_link" class="textarea" style="width: 98%; height: 60px" >https://www.youtube.com/watch?v='.$row_main['file_url'].'</textarea>
			<input title="'.$this->app->language('youtube_link_description').'" value="'.$row_main['description'].'" type="text" name="description" id="description" placeholder="'.$this->app->language('video_title').'" >';
		}
		
		if($row_main['url_type']=='4'){
			$file = htmlspecialchars_decode($row_main['file_url']).
			'<textarea placeholder="'.$this->app->language('post_an_url').'" name="facebook_post" id="facebook_post" class="textarea" style="width: 98%; height: 60px" >'.$row_main['file_url'].'</textarea>';
			
		}
		
		if($row_main['url_type']=='5'){
			$file = 
			
			'<input value="'.$row_main['url_name_'.$lang].'" type="text"  name="button_name" id="button_name" placeholder="'.$this->app->language('button_name').'" >
			<textarea placeholder="'.$this->app->language('post_an_url').'" name="post_button" id="post_button" class="textarea" style="width: 98%; height: 60px" >'.$row_main['url_'.$lang].'</textarea>
			<input name="send_button_url" id="send_button_url" type="hidden" value="'.$row_main['file_url_id'].'">
			<div id="suggesstion-box"></div>'
		

						  ;
			
		}
		
		if($row_main['url_type']=='6'){
			$file = htmlspecialchars_decode($row_main['file_url']).			
			'<input type="text" title="'.$this->app->language('find_address').'" name="find_address" id="find_address" placeholder="'.$this->app->language('find_address').'" >	
			<input type="text" title="'.$this->app->language('description').'" name="map_description" id="map_description" placeholder="'.$this->app->language('description').'" value="'.$row_main['description'].'" >
			<textarea placeholder="'.$this->app->language('post_an_url').'" name="map" id="map" class="textarea" style="width: 98%; height: 60px" >'.$row_main['file_url'].'</textarea>
			<input type="hidden" name="map_id" id="map_id" value="'.$row_main['file_url_id'].'" />
			<input name="send_button_url" id="send_button_url" type="hidden" value="'.$row_main['file_url_id'].'">
			<div id="suggesstion-box"></div>'
			;
			
			
			
		}

		if($row_main['url_type']=='7'){
			
			$file = $this->lib->addons->info->get_price($arr['2'], 'edit_price');
			
		}
		
		
		$html = '

			  <div class="modal"  style="display:none;">
				<div class="delete">'.$this->app->language('delete').'</div>
				<div style="">
					<h3 style="text-alighn: center; color:#4caf50">'.$row['text_'.$this->app->language()].'</h3>
				</div>
				<form id="data" method="post" enctype="multipart/form-data">
					<input type="hidden" name="edit_url_id" id="edit_url_id" value="'.$row_main['file_url_id'].'"   />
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
	
	
	
	public function action_ax_gallery() {
		
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			$n = 3;
		} else {
			$n = 9;
		}
		
		if($this->lib->filter->post('more')) {
			$load_more = $this->lib->filter->post('more');
			// $load_more = $load_more+$n;
		} else {
			$load_more = 0;
		}
		
		
		$from = $load_more;
		$to = $n;
		
		$db = $this->lib->mysql;

		$view = $this->load_view('info/ax_gallery');
		
	 	$sql = "
				SELECT 
				  `event`.`id` AS `event_id`,
				  `file_url`.`id` AS `file_url_id`,
				  `file_url`.`name`,
				  `file_url`.`description`,
				  `file_url`.`type_id`,
				  `event_cross`.`id` AS `event_cross_id`,
				  `file_url`.`status`,
				  `image_possitioning`.`width`,
				  `image_possitioning`.`left`,
				  `image_possitioning`.`top` 		
				FROM
				  `file_url` 
				  LEFT JOIN `event_cross` 
					ON FIND_IN_SET(
					  `file_url`.`id`,
					  `event_cross`.`file_url_ids`
					) 
				  LEFT JOIN `event` 
					ON `event`.`id` = `event_cross`.`event_id` 
				  LEFT JOIN `image_possitioning` ON `image_possitioning`.`file_url_id` = `file_url`.`id`	
				WHERE `file_url`.`status` = '1' 
				  AND `event`.`id` <> '' 
				ORDER BY DATE(`event`.`date`) DESC
				LIMIT ".$from.",".$to."
		";
		$result = $db->query($sql);
		$view->result = $result;	
		
			
	
		$html = $view->run();
		echo $html;
		return true;

	}

	
	
	
	public function action_gallery() {
		
		
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			$n = 3;
		} else {
			$n = 9;
		}
		
				
		$load_more = 0;
		$from = $load_more;
		$to = $from+$n;

		$db = $this->lib->mysql;

		$this->app->set_template('info/gallery');
		$view = $this->load_view('info/gallery');
		
		$sql = "
				SELECT 
				  `event`.`id` AS `event_id`,
				  `file_url`.`id` AS `file_url_id`,
				  `file_url`.`name`,
				  `file_url`.`description`,
				  `file_url`.`type_id`,
				  `event_cross`.`id` AS `event_cross_id`,
				  `file_url`.`status`,
				  `image_possitioning`.`width`,
				  `image_possitioning`.`left`,
				  `image_possitioning`.`top` 		
				FROM
				  `file_url` 
				  LEFT JOIN `event_cross` 
					ON FIND_IN_SET(
					  `file_url`.`id`,
					  `event_cross`.`file_url_ids`
					) 
				  LEFT JOIN `event` 
					ON `event`.`id` = `event_cross`.`event_id` 
				  LEFT JOIN `image_possitioning` ON `image_possitioning`.`file_url_id` = `file_url`.`id`	
				WHERE `file_url`.`status` = '1' 
				  AND `event`.`id` <> '' 
				ORDER BY DATE(`event`.`date`) DESC
				LIMIT ".$from.",".$to."
		";
		$result = $db->query($sql);
		$view->result = $result;	
		
		if($this->lib->url->params('id')){
			$view->event_id = $this->lib->url->params('id');	
		}
		
		
		if($this->lib->url->params('img')){

			$view->img_name = $this->lib->url->params('img');	
		}
			
	
		echo $view->run();
		return true;
	
	}
	
	
	
	public function action_questions() {
		$this->authorisation();
		$db = $this->lib->mysql;

		$this->app->set_template('info/add_info_type');
		$view = $this->load_view('info/questions');

		$arr_lang = $this->app->allowed_languages();
		
		$text = '';
		foreach($arr_lang AS $key => $value) {
			$text = $text.'`info_q`.`text_'.$key.'`,';
		}
		
		$sql = "SELECT 
				  `info_q`.`id`,
				  ".$text."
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
	
	public function action_useful_tips() {
		// $this->authorisation();
		$db = $this->lib->mysql;

		$this->app->set_template('info/useful_tips');
		$view = $this->load_view('info/useful_tips');
	
				
		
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
		
		
		$arr_lang = $this->app->allowed_languages();
		
		$text = '';
		$alias = '';
		$info_a = '';
		foreach($arr_lang AS $key => $value) {
			$text = $text.'`info_q`.`text_'.$key.'` as `q_'.$key.'`,';
			$alias = $alias.'`alias`.`'.$key.'` as `alias_'.$key.'`,';
			$info_a = $info_a.'`info_a`.`text_'.$key.'` as `a_'.$key.'`,';
		}
	
		
			   	$sql = "SELECT 
					  `info_q`.`id`,
					  ".$text."
					  `info_q`.`answer_ids`,
					  `info_q`.`type_id`,
					  ".$alias."
					  `info_type`.`type`,
					  `info_a`.`id` AS `answer_id`,
					  ".$info_a."
					  `info_a`.`order`,
					  `file_url`.`name` AS `file_url`,
					  `file_url`.`description` AS `description`,
					  `file_url_type`.`name`,
					  `file_url_type`.`id` AS `url_type`,
					  `url_details`.`name_en` AS `url_name_en`,
					  `url_details`.`name_tr` AS `url_name_tr`,
					  `url_details`.`name_ru` AS `url_name_ru`,
					  `url_details`.`url_en`,
					  `url_details`.`url_tr`,
					  `url_details`.`url_ru`,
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
						ON `url_details`.`file_url_id` = `file_url`.`id` 		
				WHERE `info_q`.`id` = '".$this->lib->url->params('id')."'			
				ORDER BY `info_a`.`order` ASC 
				LIMIT 0, 100 ";
				
			$result = $db->query($sql);
			
			$db->num_rows($result); 
			if (!$result) {
				echo '0';
				return false;
			}
					
			$view->result = $result;
			echo $view->run();
			return true;		
	
	}
	
	public function action_ax_publish() {
		
		if(!$this->lib->filter->post('id')) {
			echo '0';
			return false;
		}
			
		$db = $this->lib->mysql;
		
		$sql = "UPDATE `info_q` SET `status` = '1' WHERE `id` = '".$this->lib->filter->post('id')."' ";
		$result = $db->query($sql);
		if(!$result){
			echo '0';
			return false;
		}
		
		echo '1';
		return true;
	}
	
	public function action_ax_unpublish() {
		
		if(!$this->lib->filter->post('id')) {
			echo '0';
			return false;
		}
			
		$db = $this->lib->mysql;
		
		$sql = "UPDATE `info_q` SET `status` = '0' WHERE `id` = '".$this->lib->filter->post('id')."' ";
		$result = $db->query($sql);
		if(!$result){
			echo '0';
			return false;
		}
		
		echo '1';
		return true;
	}
	
	
	
  function get_price($a_id=NULL, $type=NULL) {
	  // echo 'answer_idanswer_idanswer_idanswer_idanswer_idanswer_idanswer_id';
	  if($a_id == NULL) {
		  return false;
	  }
	  
	  if($type == NULL) {
		  return false;
	  }
	  
	  $db = $this->lib->mysql;
	  $lang = $this->app->language();
	  
	  $view = $this->load_view('info/'.$type);
	  
	  $sql = "SELECT 
			  `price`.`id` AS `price_id`,
			  `price`.`price`,
			  `price`.`product_id`,
			  `price`.`order`,
			  `price`.`text_".$lang."` as `text`,
			  `price`.`text_en` as `text_en`,
			  `price`.`status`,
			  `info_a`.`id` AS `a_id`,
			  `file_url`.`id` AS `file_url_id`,
			  `info_q`.`id` AS `product_id` 

			FROM
			  `file_url` 
			  LEFT JOIN `price` ON FIND_IN_SET(`price`.`id`, `file_url`.`name`)
			  LEFT JOIN `info_a` ON `file_url`.`id` = `info_a`.`file_url`
			  LEFT JOIN `info_q` ON FIND_IN_SET(`info_a`.`id`, `info_q`.`answer_ids`) 	
			 WHERE `info_a`.`status` = '1' AND `file_url`.`type_id` = '7' 
			 AND `info_a`.`id` = '".$a_id."'
  ";
	  
	  $result = $db->query($sql);
	  $view->result = $result;
	  
	  if($type == 'edit_price') {
		return $view->run();
	  } else {
		echo $view->run();  
	  }
		  
	  return true;
	  
	  
  }
  
	
	
	
	public function action_answers() {

		if(!$this->lib->url->params('id')) {
			echo '0';
			return false;
		}
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		
		
		
		$status = "AND `info_q`.`status` = '1'";
		$group_by = '';
		
		$sql_get_type = "SELECT `type_id` FROM `info_q` WHERE `id` = '".$this->lib->url->params('id')."'; ";
		$result_get_type = $db->query($sql_get_type);
		if(!$db->num_rows($result_get_type)>0){
			echo '0';
			return false;
		}
		
		$row_type = $db->assoc($result_get_type);
		if($row_type['type_id']=='3') {
			if($this->lib->session->get('id', 'user')){
				$status = "";
			}	
		}
		
		if($row_type['type_id']=='2') {
			$group_by = ' GROUP BY `info_a`.`id` ';	
		}
		
				
		$this->app->set_template('info/answers');
		$view = $this->load_view('info/answers');
		
		
		
			
		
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
				WHERE `info_q`.`id` = '".$this->lib->url->params('id')."' ".$status."			
				".$group_by." 
				ORDER BY `info_a`.`order` ASC 
				LIMIT 0, 100 ";
				
			
			$result = $db->query($sql);
						 
			if (!$db->num_rows($result)>0) {
				echo '0';
				return false;
			}
			
			
			$sql_price = "
					SELECT 
					  `info_q`.`id` AS `service_id`,
					  `info_q`.`text_".$lang."` AS `title` ,
					  `info_a`.`text_en` AS `transport_id`,
					  `transport`.`people_num`,
					  `transport`.`photo`,
					  `transport_type`.`name`,
					  `file_url`.`name` AS `t_price`,
					  `file_url`.`description` AS `p_price`,
					  `file_url`.`type_id` AS `url_type` 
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
					  LEFT JOIN `transport` 
						ON `transport`.`id` = `info_a`.`text_en` 
					  LEFT JOIN `transport_type` 
						ON `transport_type`.`id` = `transport`.`type_id` 
					WHERE `info_q`.`id` = '".$this->lib->url->params('id')."'
					  AND `info_q`.`status` = '1' 
					  AND `file_url`.`type_id` = '7'
			";
			
			$result_price = $db->query($sql_price);
			if ($db->num_rows($result_price) > 0) {
				// echo $db->num_rows($result_price); exit;
				$view->result_price = $result_price;
			}
								
			
			$view->result = $result;
			echo $view->run();
			return true;		
	
	}
	
	
	
	
	
	public function action_friends() {
		
		$this->app->set_template('info/friends');
		$view = $this->load_view('info/friends');
			
		echo $view->run();
		return true;
		
			
	}
	
	public function action_partners() {

		$this->app->set_template('info/partners');
		$view = $this->load_view('info/partners');
			
		echo $view->run();
		return true;
					
	}
	
	public function restaurants() {
		

		$view = $this->load_view('info/restaurants');
			
		$db = $this->lib->mysql;
		$lang = $this->app->language();

		$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_en`,
				  `info_q`.`text_ru`,
				  `info_q`.`text_tr`,
				  `info_type`.`type`,
				  `info_q`.`type_id`,
				  `alias`.`".$lang."`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  	
				WHERE   `info_q`.`type_id` = '10' AND `info_q`.`status` = '1'					
				ORDER BY `info_q`.`id`  
				LIMIT 0, 20 
				";
				
		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		} else {
			$view->result = $result;
		}
		
			
		echo $view->run();
		return true;
		
			
	}
	
	
	public function cafes() {
		

		$view = $this->load_view('info/cafes');
			
		$db = $this->lib->mysql;
		$lang = $this->app->language();

		$sql = "SELECT 
				  `info_q`.`id`,
				  `info_q`.`text_en`,
				  `info_q`.`text_ru`,
				  `info_q`.`text_tr`,
				  `info_type`.`type`,
				  `info_q`.`type_id`,
				  `alias`.`".$lang."`,
				  `info_q`.`status` 
				FROM `info_q`
				  LEFT JOIN `info_type` 
					ON `info_type`.`id` = `info_q`.`type_id`
				  LEFT JOIN `alias`
					ON `info_q`.`alias_id` = `alias`.`id`  	
				WHERE   `info_q`.`type_id` = '11' AND `info_q`.`status` = '1'					
				ORDER BY `info_q`.`id`  
				LIMIT 0, 20 
				";
				
		
		$result = $db->query($sql);
		if (!$result) {
			echo '0';
			return false;
		} else {
			$view->result = $result;
		}
		
			
		echo $view->run();
		return true;
		
			
	}
		
		
		
		
		
	public function action_info_q() {
		$this->authorisation();
		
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
		
		if (!$this->lib->filter->post('q_id')) {
			echo '0';
			return false;			
		}
		
		$db = $this->lib->mysql;
		$lang = $this->lib->filter->post('lang');
		
		
		$sql_date = "SELECT* FROM `date` WHERE `client_id` = '".$this->lib->filter->post('q_id')."' ";
		$result_date = $db->query($sql_date);
		if($db->num_rows($result_date)>0){
			
				
					if (!$this->lib->filter->post('start_date_submit') OR !$this->lib->filter->post('start_date')) {
						echo '5';
						return false;			
					}
					
					if (!$this->lib->filter->post('start_time')) {
						echo '6';
						return false;			
					}
					
					if (!$this->lib->filter->post('end_date_submit') OR !$this->lib->filter->post('end_date')) {
						echo '7';
						return false;			
					}
					
					if (!$this->lib->filter->post('end_time')) {
						echo '8';
						return false;			
					}
					
					
					
					if(strpos($this->lib->filter->post('start_date'), '-')){
						$start_date = $this->lib->filter->post('start_date');
					} else {
						$start_date = $this->lib->filter->post('start_date_submit');
					}
						

					if(strpos($this->lib->filter->post('end_date'), '-')){
						$end_date = $this->lib->filter->post('end_date');
					} else {
						$end_date = $this->lib->filter->post('end_date_submit');
					}
						
					
					
					
					$start_time_arr = explode(' ', trim($this->lib->filter->post('start_time')));
					if($start_time_arr['1']=='PM'){
						
						$start_time_array = explode(':',$start_time_arr['0']);
						$start_time = $start_time_array['0']+12;
						$start_time = $start_time.':'.$start_time_array['1'];
					} else {
						$start_time = $start_time_arr['0'];
					}
					
					$end_time_arr = explode(' ', trim($this->lib->filter->post('end_time')));
					if($end_time_arr['1']=='PM'){
						
						$end_time_array = explode(':',$end_time_arr['0']);
						$end_time = $end_time_array['0']+12;
						$end_time = $end_time.':'.$end_time_array['1'];
					} else {
						$end_time = $end_time_arr['0'];
					}
						
					
					
					
		$sql_Edate = "UPDATE `date` SET 
							  `status` = '0'
							  WHERE `client_id` = '".$this->lib->filter->post('q_id')."';
					 ";			
					
		$result_Edate = $db->query($sql_Edate);
		if(!$result_Edate) {
			echo '0';
			return false;
		}
		
		
		
		
		$sql_Edate = "INSERT INTO `date` SET 
							  `start_date` = '".$start_date."',
							  `start_time` = '".$start_time."',
							  `end_date` = '".$end_date."',
							  `end_time` = '".$end_time."',
							  `client_id` = '".$this->lib->filter->post('q_id')."',
							  `status` = '".$this->lib->filter->post('event_type')."';
					 ";
		
		$result_Edate = $db->query($sql_Edate);
		if(!$result_Edate) {
			echo '0';
			return false;
		}
		
		$date1 = $start_date;
		$date2 = $end_date;
		
		$day_count = $this->lib->date->diff($date1, $date2, $tp = 'd');
		
		
		

			if($day_count > 0) {
				
				$i = 0;
				$cur_date = $start_date;
				
				
				while($i < $day_count) {

					$cur_date = date('Y-m-d', strtotime($cur_date . ' +1 day'));
					
					$sql_Edate = "INSERT INTO `date` SET 
									  `start_date` = '".$cur_date."',
									  `start_time` = '".$start_time."',
									  `end_date` = '".$end_date."',
									  `end_time` = '".$end_time."',
									  `client_id` = '".$this->lib->filter->post('q_id')."',
									  `status` = '".$this->lib->filter->post('event_type')."';
							 ";
					
					$result_Edate = $db->query($sql_Edate);
					if(!$result_Edate) {
						echo '0';
						return false;
					}
				
					$i++;	
				}
			} 
						
		} 
		
		
		// else {
			// $start_date = '';
			// $end_date = '';
			// $start_time = '';
			// $end_time = '';
		// } 
		
		
		
		
		
		
		// Alias issue for file
			
		if (!$this->lib->filter->post('alias')) {
			echo '3';
			return false;			
		}
		
		$alias = mb_strtolower($this->lib->filter->post('alias'), 'UTF-8');
		$old_alias = mb_strtolower($this->lib->filter->post('old_alias'), 'UTF-8');
		
		
		// $homepage = $this->lib->file->read($file);

		$file = TK_CUSTOM_PATH.'config/aliases.ini';
		$this->lib->ini->instance($file);
		
		
		
		if($old_alias !== $alias) {
			if($this->lib->ini->section_exists($alias))	{
				echo '4';
				return false;
			}
			
				if($this->lib->ini->section_exists($old_alias)){
									
					$alias_action =	$this->lib->ini->section_rename($old_alias, $alias);

				} else{
					$items = array('language_prefix'=>$lang, 'id_addon'=>'info', 'action'=>'answers', 'params'=>'id/'.$this->lib->filter->post('q_id'));
					$alias_action =	$this->lib->ini->section_set($alias, $items);
					
				}
					


				
				
			$this->lib->ini->file_save($file, $alias_action);
				
		}	
			
		// End of Alias issue for file	
			
				
			
			
			// var_dump($a); exit;
			
		
		// $content = PHP_EOL .'['.$alias.']'. PHP_EOL .'language_prefix='.$lang.''. PHP_EOL . 'id_addon='.$this->id().''. PHP_EOL .'action=answers'. PHP_EOL .'params=id/'.$this->lib->filter->post('q_id').''. PHP_EOL .';---------------';
		// $this->lib->file->append($file, $content);
		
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



		$name = 'f4974076.jpg';
		$path = $this->app->app_url().'gallery/'.$name;
		
		
		 echo '<a href="'.$path.'" download>Download</a>';
		
		

		exit;
		$date1 = '2017-04-15';
		$date2 = '2017-04-17';
		
		$day_count = $this->lib->date->diff($date1, $date2, $tp = 'd');
		
		$i = 0;
		$cur_date = '2017-04-15';
		while($i < $day_count) {
			
			echo	$cur_date = date('Y-m-d', strtotime($cur_date . ' +1 day'));
			echo '<br />';
			$i++;	
		
		}
		
		
		
		// echo $day_count;
		return true;
	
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
		$select_event_type='';
		$date='';
		$title='';
		$str = '';
		
		$Y=date("Y");
		$m=date("n")-1;
		$d=date("d");
		$limit_date = $Y.','.$m.','.$d;
		
		
		foreach($arr_lang AS $key=>$val){
			$str = $str.'`info_q`.`text_'.$key.'`,';	
					
		}
		
		$db = $this->lib->mysql;
	
		
		$sql = "SELECT 
				  ".$str."
				  `info_q`.`type_id`,				  
				  `alias`.`id` AS `alias_id`,
				  `alias`.`".$arr['1']."`,
				  `date`.`status` 
				FROM
				  `info_q` 
				 LEFT JOIN `alias`
					ON `alias`.`id` = `info_q`.`alias_id`
				 LEFT JOIN `date`
					ON `date`.`client_id` =  '".$arr['0']."'				 
				 WHERE `info_q`.`id` = '".$arr['0']."' 
				";
		$result = $db->query($sql);
		$row = $db->assoc($result);
		
		$sql_event_type = "SELECT * FROM `event_type` WHERE `event_type`.`id` <> '1' AND `event_type`.`status` = '1'";
		$result_event_type = $db->query($sql_event_type);
		
		$select_event_type = '<select name="event_type" id="event_type">
								<option value="1" >'.$this->app->language('choose_event_type').'</option>
		';
				
		$event_selected = '';
		while($row_event_type = $db->assoc($result_event_type)){
			if($row_event_type['id'] == $row['status']){				
				$event_selected = "selected";
			} else {
				$event_selected = '';
				
			}
			$select_event_type = $select_event_type.'<option value="'.$row_event_type['id'].'"  '.$event_selected.' >'.$this->app->language($row_event_type['name']).'</option>';
			
			
		}
		$select_event_type = $select_event_type.'</select>';
		
		
		
		
		
		
		
		
		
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
		
				$jquery='';
		
		if($row['type_id']=='2'){
			
			$start_date='';
			$start_time='';
			$end_date='';
			$end_time='';
			
			$sql_date = "SELECT* FROM `date` WHERE `client_id` = '".$arr['0']."' ";
			$result_date = $db->query($sql_date);
			if($db->num_rows($result_date)>0){
				if($this->lib->url->params('check_modal')=='0'){
					$jquery = '	<script type="text/javascript" src="'.$this->app->app_url().'js/boot/picker.js"></script>
	<script type="text/javascript" src="'.$this->app->app_url().'js/boot/picker.date.js"></script>
	<script type="text/javascript" src="'.$this->app->app_url().'js/boot/picker.time.js"></script>
	<script type="text/javascript" src="'.$this->app->app_url().'js/boot/legacy.js"></script>

			';
				}
				
				$row_date = $db->assoc($result_date);
				$start_date = $row_date['start_date'];
				$start_time = '';
				$end_time = '';
				
				if (strpos($row_date['start_time'], ':')) {
					
					$arr_start_time = explode(':', $row_date['start_time']);
					if((int)$arr_start_time['0']>12) {
						$start_time = (int)$arr_start_time['0']-12;
						$start_time = $start_time.':'.$arr_start_time['1'].' PM';
					} else {
						$start_time = $arr_start_time['0'].':'.$arr_start_time['1'].' AM';
					}
				} 
				
				if (strpos($row_date['end_time'], ':')) {
						
					$arr_end_time = explode(':', $row_date['end_time']);
					if((int)$arr_end_time['0']>12) {
						$end_time = (int)$arr_end_time['0']-12;
						$end_time = $end_time.':'.$arr_end_time['1'].' PM';
					} else {
						$end_time = $arr_end_time['0'].':'.$arr_end_time['1'].' AM';
					}
				}				
					
				
				// $start_time = $row_date['start_time'];
				// $start_time = '09:00 PM';
				
				
				
				// echo $start_time; exit;
				
				
				$end_date = $row_date['end_date'];
				
			}
				
$date=$date.$jquery.'				
	
<script type="text/javascript">
	$(document).ready(function(){';
	 
	 
	 if($row['type_id']=='2'){
	$date = $date.'
	$("#start_date").pickadate({
		  formatSubmit: "yyyy-mm-dd",
		  monthsFull: ["'.$this->app->language('january').'", "'.$this->app->language('february').'", "'.$this->app->language('march').'", "'.$this->app->language('april').'", "'.$this->app->language('may').'", "'.$this->app->language('june').'", "'.$this->app->language('july').'", "'.$this->app->language('august').'", "'.$this->app->language('september').'", "'.$this->app->language('october').'", "'.$this->app->language('november').'", "'.$this->app->language('december').'"],
		  weekdaysShort: ["'.$this->app->language('sun').'", "'.$this->app->language('mon').'", "'.$this->app->language('tue').'", "'.$this->app->language('wed').'", "'.$this->app->language('thu').'", "'.$this->app->language('fri').'", "'.$this->app->language('sat').'"],
		  today: "'.$this->app->language('today').'",
		  clear: "'.$this->app->language('clear').'",
		   min: ['.$limit_date.'],
		  close: "'.$this->app->language('close').'"
		  
	});
	
	$("#end_date").pickadate({
		  formatSubmit: "yyyy-mm-dd",
		  monthsFull: ["'.$this->app->language('january').'", "'.$this->app->language('february').'", "'.$this->app->language('march').'", "'.$this->app->language('april').'", "'.$this->app->language('may').'", "'.$this->app->language('june').'", "'.$this->app->language('july').'", "'.$this->app->language('august').'", "'.$this->app->language('september').'", "'.$this->app->language('october').'", "'.$this->app->language('november').'", "'.$this->app->language('december').'"],
		  weekdaysShort: ["'.$this->app->language('sun').'", "'.$this->app->language('mon').'", "'.$this->app->language('tue').'", "'.$this->app->language('wed').'", "'.$this->app->language('thu').'", "'.$this->app->language('fri').'", "'.$this->app->language('sat').'"],
		  today: "'.$this->app->language('today').'",
		  clear: "'.$this->app->language('clear').'",
		  min: ['.$limit_date.'],
		  close: "'.$this->app->language('close').'"
		 
	});
	
	
	
	// The time picker (read the docs)
	$("#start_time").pickatime({
		formatSubmit: "HH:i"
		
	});
	$("#end_time").pickatime({
		formatSubmit: "HH:i"

	});
	
	});
</script>
			'.$select_event_type.'
			<div>
                <input
                    id="start_date"
                    class="datepicker"
                    name="start_date"
                    type="text"
                    autofocuss
					placeholder="'.$this->app->language('start_date').'"
					style="width:50%; float: left;"	
					value="'.$start_date.'"		
                />

                <input
                    id="start_time"
                    class="timepicker"
                    name="start_time"
                    type="text"
                    autofocuss
					placeholder="'.$this->app->language('start_time').'"	
					style="width:50%; float: left;"		
					value="'.$start_time.'"		
                />
				</div>';
	}

		$date = $date.'
				<div>
                <input
                    id="end_date"
                    class="datepicker"
                    name="end_date"
                    type="text"
                    autofocuss
					placeholder="'.$this->app->language('end_date').'"
					style="width:50%; float: left;"		
					value="'.$end_date.'"		
                />
			
                <input
                    id="end_time"
                    class="timepicker"
                    name="end_time"
                    type="text"
                    autofocuss
					placeholder="'.$this->app->language('end_time').'"	
					style="width:50%; float: left;"		
					value="'.$end_time.'"		
                />
				</div>
				';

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
		<input type="hidden" name="old_alias" value="'.$row[$arr['1']].'"  >
		
		'.$date.'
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
	
	
	
}