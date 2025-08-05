<div id="container">
	<div id="header">
	
	</div>


	<div id="content">
		
		<div id="nav">
				<!-- My languages -->
			<div id="lang" >My languages</div>
			<div id="select_lang" style="display:none">
<?
		$db = $this->lib->mysql->configure('language');
		$db = $this->lib->mysql;
		
		$sql = "SELECT `id`, `language`	FROM `languages` ";
	  
		if ($this->main) {
			
			if ($this->lang_ids != '') {
				$sql_added = $sql." WHERE FIND_IN_SET(`id`, '".$this->lang_ids."'); ";
			}
			$sql_mylangs = " SELECT* FROM `languages` WHERE find_in_set(`id`, '".$db->escape($this->lang_ids)."')  ";
	
		}
?>
		<!-- End of my languages -->


		<!-- Add language -->
		<select name="add_lang" id="add_lang" multiple="multiple" data-live-search="true">
			<option value="" >Chose</option>
<?
			$result = $db->query($sql." WHERE !FIND_IN_SET(`id`, '".$db->escape($this->lang_ids)."'); ");
			if ($db->num_rows($result) > 0){
				while($row = $db->assoc($result)) {
?>
					<option value="<?=$row['id'];?>"><?=$row['language'];?></option>
<?		
				}
			}
				
			
?>	
		</select>	
		<div id="add_lang_butom">Add</div>

	</div>
	<!-- End of add language -->

	
	<!-- New task -->
		<div id="new_task" >New task</div>
		<div id="make_task" style="display:none" >
			<select  name="my_langs" id="my_langs" data-placeholder="Chose" multiple >
				<option value="" >Chose</option>
<?
			
			$result = $db->query($sql_mylangs);
			while ($row = $db->assoc($result)){
?>
				<option value="<?=$row['id'];?>" ><?=$row['language'];?></option>
<?		
			}	
?>		
			</select>

			<div id="filds">
				Taskname <input type="text" name="taskname" id="taskname" />
			</div>
			<div id="add_task">Make task</div>
		</div>
	<!-- End of new task -->


	<!-- Fill task -->
		<div id="fill_tasks" >Fill task</div>
		<div id="show_task" style="display:none" >
<?
		$sql = " SELECT `id`, `name`, `user`, `status` FROM `word_task` WHERE `user` = '".$db->escape($this->main)."'; ";
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			while($row = $db->assoc($result)) {
?>
			<div class="MyTasks" value="<?=$row['id']?>" ><?=$row['name']?></div>

<?			
			}
		}
?>
		<div id="fillTask" >
		</div>
		</div>
		
		

	<!-- End of fill task -->
	
	
	<!-- My tasks -->
		<div id="my_tasks" >My tasks</div>
		<div id="show_MyTask" style="display:none" >
<?
		$sql = " SELECT `id`, `name`, `user`, `status` FROM `word_task` WHERE `user` = '".$db->escape($this->main)."'; ";
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			while($row = $db->assoc($result)) {
?>
			<div class="learnTask" value="<?=$row['id']?>" ><?=$row['name']?></div>

<?			
			}
		}
?>
		<div id="learnTask" ></div>
		<input type="hidden" id="pageination" >
		</div>
	<!-- End of my tasks -->
	
	
		
		</div>
	
		<div id="main">
			<div id="choseLang" ></div>
			<div id="mainTask" class="mainTask" ></div>
		</div>
	
		
	
	</div>












	
	
	
	
	
	
	
	
	
	
	
	<div id="footer" ></div>

	
	
</div>

























	
	




