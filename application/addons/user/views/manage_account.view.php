<div id="content">

		<h2><?php echo $this->title; ?></h2>

<div class="col-16">
	<?php if($this->show_username == true) { ?>
	<h3>Login: <?=$this->username?></h3>
    <?php } ?>
		<?
        if($this->error_messages) {
		?>
        <div class="error-box">
        <?
			foreach($this->error_messages as $message) {
				?> <p><?=$message?></p><?
			}
			?>
            </div>
            <?
		}
		?>
		
        <?
        if($this->success_message != '') {
			?>
			<div class="success-box">
            <?=$this->success_message?>
            </div>
			<?
		}
		?>
        
		<form method="post" action="" class="standard">
			<div class="grouping">
				<label for="first_name">
					<span>First name</span>
				</label>
                	<input type="text" value="<?=$this->first_name?>" name="first_name" class="text large">
				<label for="last_name">
					<span>Last name</span>
				</label>
                	<input type="text" value="<?=$this->last_name?>" name="last_name" class="text large">
				<label for="email">
					<span>Email</span>
				</label>
                	<input type="text" value="<?=$this->email?>" name="email" class="text large">
				<?php if($this->assign_login == true) { ?>
                	<label for="username">
					<span>Login</span>
				</label>
                	<input type="text" value="<?=$this->username?>" name="username" class="text large">
                <?php } ?>
                <label for="password">
					<span>New Password</span>
				</label>
                	<input type="password" name="password" class="text large">
				<label for="repeat_password">
					<span>Repeat Password</span>
				</label>
                	<input type="password" name="repeat_password" class="text large">
                  
                	<input type="submit" value="<?php echo $this->button_label; ?>" name="update" class="button continue">
			</div><!--end .grouping-->
		</form>
</div><!--end .col-16-->
</div>