<?
		$db = $this->lib->mysql;
		$lang = $this->app->language();
		$q_id = $this->q_id;
		
		$title = '';
		$description = '';
		$og_url = '';
		$og_site_name = '';
		$og_image = '';
		$og_video = '';
		
		if($db->num_rows($this->result)>0) {
			$row = $db->assoc($this->result);
			$title = $row['title_'.$lang];
			$description = $row['description_'.$lang];
			$og_url = $row['og_url_'.$lang];
			$og_site_name = $row['og_site_name_'.$lang];
			$og_image = $row['og_image'];
			$og_video = $row['og_video'];
		}
		
?>

<!-- Modal HTML embedded directly into document -->
	

				
				<div style="">
					<h3 style="text-alighn: center; color:#4caf50"><?=$this->app->language('add_edit_meta_tags');?></h3>
				</div>
				
				<form id="meta_data" method="post" enctype="multipart/form-data">
					<input type="hidden" name="q_id" id="q_id" value="<?=$q_id;?>"   />
					
					<input type="text" name="title" id="title" placeholder="<?=$this->app->language('title');?>" value="<?=$title;?>"   />
					
					<textarea name="description" id="description" placeholder="<?=$this->app->language('description');?>" class="textarea"  ><?=$description;?></textarea>
					
					<!-- Facebook part -->
					<textarea name="og_url"        id="og_url"        placeholder="<?=$this->app->language('og_url');?>" class="textarea"  ><?=$og_url;?></textarea>
					<textarea name="og_site_name"  id="og_site_name"  placeholder="<?=$this->app->language('og_site_name');?>" class="textarea"  ><?=$og_site_name;?></textarea>
					<textarea name="og_image"      id="og_image"      placeholder="<?=$this->app->language('og_image');?>" class="textarea"  ><?=$og_image;?></textarea>
					<textarea name="og_video"      id="og_video"      placeholder="<?=$this->app->language('og_video');?>" class="textarea"  ><?=$og_video;?></textarea>
					
				</form>

					<button class="common_submit add_edit_meta_tags"><?=$this->app->language('submit');?></button>		
					<div class="loader show" style="display:none"><?=$this->app->language('Loading...');?></div>


