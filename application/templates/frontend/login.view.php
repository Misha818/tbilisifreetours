<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?=$this->app->language('tbilisi_free_tours')?></title>
<link rel="stylesheet" href="<?=$this->app->theme_url()?>css/style.css">
</head>
<body class="home_body">
<div id="wrapper_home">
<!--LOGIN FORM-->
<form name="login-form" class="login-form" action="" method="post">
	<!--HEADER-->
    <div class="header">
    <!--TITLE--><h1><?=$this->language('login');?></h1><!--END TITLE-->
    <!--DESCRIPTION--><span><? if($this->message != '') { ?>
<p class="login-error">
<?=$this->message?>
</p>
<? } ?></span><!--END DESCRIPTION-->
    </div>
    <!--END HEADER-->
	<!--CONTENT-->
    <div class="content">
	<!--USERNAME--><input style="width:auto" name="username" type="text" class="input username" value="<?=$this->language('username');?>" placeholder="<?=$this->language('username');?>" onfocus="this.value=''" /><!--END USERNAME-->
    <!--PASSWORD--><input style="width:auto" name="password" type="password" class="input password" value="<?=$this->language('password');?>" placeholder="<?=$this->language('password');?>" onfocus="this.value=''" /><!--END PASSWORD-->
    </div>
    <!--END CONTENT-->
    <!--FOOTER-->
    <div class="footer">
    <!--LOGIN BUTTON--><input type="submit" name="submit" value="<?=$this->language('login');?>" class="button" /><!--END LOGIN BUTTON-->
    <!--REGISTER BUTTON--><!--<a class="forgotten" href="<?=$this->lib->url->url('user', 'reset_password')?>">I've forgotten my username or password.</a>--><!--END REGISTER BUTTON-->
    </div>
    <!--END FOOTER-->
</form>
<!--END LOGIN FORM-->
</div>
<div class="home_footer_text">

ATTENTION! YOU ARE IN THE PRIVATE ZONE. PLEASE DON'T TRY TO DO ANY ACTION WITH THE SERVER WITHOUT SPECIAL PERMISSION OF THE OWNER.<br>

</div>
</body>
</html>