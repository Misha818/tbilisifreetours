			<a href="<?=$this->lib->url->url('user', 'logout', false, true);?>"><?=$this->app->language('logout');?></a>
<?
	$lang = $this->app->language();
	$db = $this->lib->mysql;
	
	echo '<ul class="menu">';
	while ($row = $db->assoc($this->result)) {
		if ($row['type'] == 2) {
		//if ($row['type'] == 2 or $row['type'] == 1) {
?>
			<div class="main_menu">
			<a target="_blanck" href="<?=$this->lib->url->url($row['addon'], $row['action'], false, true);?>">
			<!-- <div class="mm_img tab_left">
			<img title="<?//=$row['name'].'" src="'.$this->app->theme_url().'images/user/big/'.$row['icon'];?>">
			</div>
			-->
			<div class="mm_title">
			<span style="margin-bottom:7px; display:inline-block; word-wrap:break-word"><?=$row['name'];?></span><br>
			<span class="title_descr"><?=$row['description'];?></span>
			</div>
			</a>
			</div>
<?			
		}
	}
	echo '</ul>';
// $addon = $this->app->id_addon();
// $action = $this->lib->url->action();
?>