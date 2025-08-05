<link rel="stylesheet" href="<?=$this->app->theme_url(); ?>css/jquery.tzCheckbox.css">
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	$row = $db->assoc($this->result); 
?>
		<div class="aj_modal">
		<div class="modal-header">
             <button type="button" class="close" data-dismiss="modal" aria-hidden="true" title="<?=$this->language('Close')?>">&times;</button>
					<? echo $this->lib->addons->sys->get_title($this->app->id_addon(), $this->lib->url->action()); ?>
		</div>
		
		<form>
		          <div class="modal-body">
	
	<div class="error alert alert-warning" style="display:none;"></div>

		<!--Name-->
		<div class="modal_left"><?=$this->language('name');?></div>	
		<? $rname = 'name_'.$lang;?>
		<input class="marbot" name="name" type="text" value="<?=$row[$rname];?>" required><br>
		
		<!--Action-->
		<div class="modal_left"><?=$this->language('action');?></div>		
		<input class="marbot" name="action" type="text" value="<?=$row['action'];?>" required><br>

		
		<!-- Status -->	
	<div class="modal_left"><?=$this->language('status');?></div>

		<ul>

	        <li style="list-style:none">
				<label for="ch_emails"></label>
				 <input type="checkbox" <?=( $row['status'] == 1 ? "checked" : "")?>  name="status" value="1" data-on="<?=$this->language('active');?>" data-off="<?=$this->language('deactive');?>" class="act_pas"/>
			</li>
			
        </ul>
		<br/>
	
					<input name="id" type="hidden"  value="<?=$row['id'];?>" >
		</div>
<div class="modal-footer">		
	<div id="loader" class="btn btn-primary" disabled="disabled" style="display:none"><?=$this->language('Saveing...');?></div><div class="btn btn-primary" class="buttom" id="edit"><?=$this->language('edit');?></div>
</div>
</form>
</div>
<script type="text/javascript" src="<?=$this->app->tk_url()?>js/jquery/jquery.tzCheckbox.js"></script> 
<script type="text/javascript" src="<?=$this->app->tk_url()?>js/jquery/endis.js"></script> 