
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$row = $db->assoc($this->result);
	if($this->voted){
?>		
	<div id="status" class="vote_alert_box">
		<p><?=$this->app->language('hi').' <b>'.$this->name;?>!</b>
		<?=$this->app->language('great_to_see');?>!</p>
		<p><?=$this->app->language('help').' <b>'.$row['name'].'</b> '.$this->app->language('to_win_the_contest');?>!<br />
		<?=$this->app->language('like_and_share').'. '.$this->app->language('more_visites');?>!</p>
		<p><?=$this->app->language('as_visits').' <b>'.$row['name'].'</b> '.$this->app->language('increasing').' <b>'.$row['name'].'</b> '.$this->app->language('to_win_the_contest');?></p>
<?	
	$link = $row['alias'];
?>


<iframe src="https://www.facebook.com/plugins/like.php?href=http%3A%2F%2Ftbilisifreetours.com%2F<?=$link;?>&width=450&layout=standard&action=like&size=large&show_faces=true&share=true&height=80&appId=1299519143404472" width="450" height="80" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>



</div>	
<?		
	} else {
?>

		
<div id="status" class="vote_alert_box">
		<p><?=$this->app->language('thank_you_vote').' <b>'.$this->name;?></b>!</p>
		<p><?=$this->app->language('great_help').'! '.$this->app->language('do_more').' <b>'.$row['name'];?></b>.</p>
		<?=$this->app->language('like_and_share').'. '.$this->app->language('more_visites');?>!</p>
		<p><?=$this->app->language('as_visits').' <b>'.$row['name'].'</b> '.$this->app->language('increasing').' <b>'.$row['name'].'</b> '.$this->app->language('to_win_the_contest');?>.</p>
<?	
		$link = $row['alias'];
?>

		<iframe src="https://www.facebook.com/plugins/like.php?href=http%3A%2F%2Ftbilisifreetours.com%2F<?=$link;?>&width=450&layout=standard&action=like&size=large&show_faces=true&share=true&height=80&appId=1299519143404472" width="450" height="80" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>

</div>	

		
<?		
	}
	
?>	
