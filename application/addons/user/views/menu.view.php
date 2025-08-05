<?
	$lang = $this->app->language();
	$db = $this->lib->mysql;
	
	
	echo '<div id="left_menu">';
	echo '<div id="menu">';
	echo '<ul class="menu">';
	while ($row = $db->assoc($this->result)) {
		if ($row['type'] == 2) {
		echo '<a href="'.$this->lib->url->url($row['addon'], $row['action'], false, true).'">';
			echo '<li>';
			echo '<img title="'.$row['name'].'" src="'.$this->app->theme_url().'images/user/small/'.$row['icon'].'">';			
			
			echo $row['name'];
			
			echo '</li>';
			echo '</a>';
		}
	}
	
	

	
	echo '</ul>';
	echo '</div>';
	echo '</div>';
// $addon = $this->app->id_addon();
// $action = $this->lib->url->action();
?>