<? if($this->message != '') { ?>
<p class="login-error">
<?=$this->message?>
</p>
<? } ?>
<form method="post" action="">
	<div>
    	<label>
        Enter your e-mail address to get your username and password. 
        </label>
		<label>
			<span>E-mail</span>
		</label>
       	<input type="text" name="email" class="text" value="<?=$this->email?>">
		<label class="check">
				<span><a href="<?=$this->lib->url->url('user', 'login')?>">Return</a></span>
		</label>
        <input type="submit" value="Submit" name="submit" class="button">
	</div>
</form>