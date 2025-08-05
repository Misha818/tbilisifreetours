<?


$modal_style = "
	display:none;
	width: 100%;
	background-color: #e3e3ff;
	overflow:auto;
	overflow-x: hidden;
";
$modal_childe_style = "
	text-align: center;
	padding: 10% 0% 10% 0%;	
";

$db = $this->lib->mysql;
$lang = $this->app->language();
?>

<div class="modal"  style="<?=$modal_style?>">


<div style="<?=$modal_childe_style;?>">
	
<?
	while($row = $db->assoc($this->result)) {

?>
	<h3 style="text-alighn: center; color:black"><?=$row['name'];?></h3>
	<h3 style="text-alighn: center; color:black"><?=$row['email'];?></h3>
	<h3 style="text-alighn: center; color:black"><?=$row['phone'];?></h3>

	<br />
	
	<h3 style="text-alighn: center; color:black"><?=$row['product_name'];?></h3>
	<h4 style="text-alighn: center; color:black"><?=$this->app->language('date').' <span style="">&#8680;</span> '.$row['start_date'];?></h4>
	<h4 style="text-alighn: center; color:black"><?=$this->app->language('language').' &#8680; '.$this->app->language($row['language']);?></h4>
	<h4 style="text-alighn: center; color:black"><?=$this->app->language('price').' &#8680; '.$this->price_text;?></h4>
	<br />

<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
<input type="hidden" name="cmd" value="_xclick">
<input type="hidden" name="business" value="HC4LTR6T7697S">
<input type="hidden" name="lc" value="GE">
<input type="hidden" name="item_name" value="<?=$row['product_name'];?>">
<input type="hidden" name="amount" value="<?=$row['price'];?>.00">
<input type="hidden" name="currency_code" value="USD">
<input type="hidden" name="button_subtype" value="services">
<input type="hidden" name="no_note" value="1">
<input type="hidden" name="no_shipping" value="1">
<input type="hidden" name="rm" value="1">
<input type="hidden" name="return" value="<?=$this->lib->url->url($this->app->language('offers_url'));?>">
<input type="hidden" name="cancel_return" value="<?=$this->lib->url->url($this->alias);?>">
<input type="hidden" name="bn" value="PP-BuyNowBF:btn_buynowCC_LG.gif:NonHosted">


<!-- Also check product price in my server -->
<input type="hidden" name="custom" value="<?=$row['event_id'];?>"/>





<input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
<img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1">
</form>
<?		
	}
?>
	
<br />
<a href="#close" rel="modal:close"><?=$this->app->language('back');?></a>

</div>
</div>

		