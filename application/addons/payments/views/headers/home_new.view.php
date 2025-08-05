<?


if($this->app->language() == 'ru') {
	$size = '440px';
} else {
	$size = '340px';
}

?>


<style>
.dropbtn {
    background-color: #ec8238!important;
    color: white;
    padding: 16px;
    font-size: 16px;
    border: none;
    cursor: pointer;
}

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #ec8238;
    min-width: <?=$size;?>;
     box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
	text-align: left;
}

.dropdown-content span {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.dropdown-content span:hover {background-color: #ec8238}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown:hover .dropbtn {
    background-color: #ec8238;
}

.dropdown-content {
}
</style>


<?
// overlay-contentN Style
	if ($this->app->language() == 'ru'){
		$style = 'width:100%; margin-left: -2%; ';
	} else {
		$style = 'margin-right: 3%;';
	}
?>

	
				
	<div style="float: left; position: fixed; z-index: 2; margin-left: 1%;">
		<span  id="logo" title="<?=$this->app->language('home');?>">
			<img  alt="<?=$this->app->language('tbilisi_free_tours');?>" src="<?=$this->app->theme_url()?>images/small/logo.png" style="width:100px" >
		</span>
	</div>
		
	
	<div style="width:100%; float: right; position: fixed;  z-index: 1;">
<div  id="myNav" class="overlayN AutoScroll" style=" 
	// opacity: 0.8; filter: alpha(opacity=80);
    padding-top: 2.5%;
    padding-bottom: 2.5%;
    background-color: rgb(236, 130, 56) !important;
    display: block;">

  <div class="overlay-contentN" style="z-index:3;<?=$style;?>">

		<!--
			<a title="<?/*=$this->app->language('second_review');*/?>" data-role="none" class="menu_anchor" target="_blank" href="<?/*=$this->lib->url->url($this->app->language('review'));*/?>"	style="font-size: 150%; text-shadow: none; color: white!important" ><?/*=$this->app->language('review');*/?></a>      
		-->
			
			
			
			<!-- Drop down menue tours -->
			
			<div class="dropdown">
			  <span class="dropbtn" style="font-size:160%; text-shadow: none; color:white!important;" ><?=$this->app->language('tours');?></span>
			  <div class="dropdown-content" style="min-width:242px!important">
				<a style="text-decoration: none;" href="#" class="about" > <span style="font-size:120%; text-shadow: none; /*line-height: 0.1em;*/ "><?=$this->app->language('free_tour');?></span></a>
				<a style="text-decoration: none;" href="<?=$this->lib->url->url($this->app->language('offers_url'));?>" target="_blank" > <span style="font-size:120%; text-shadow: none; /*line-height: 0.1em;*/ "><?=$this->app->language('paid_tours');?></span></a>
				<a style="text-decoration: none;" href="<?=$this->lib->url->url($this->app->language('transfers_in_georgia'));?>" target="_blank" > <span style="font-size:120%; text-shadow: none; /*line-height: 0.1em;*/ "><?=$this->app->language('transfers');?></span></a>
			  </div>
			</div>
			
			<!-- Drop down menue FEEDBACK-->
			
			<div class="dropdown">
			  <span class="dropbtn" style="font-size:160%; text-shadow: none; color:white!important;" ><?=$this->app->language('review');?></span>
			  <div class="dropdown-content" style="min-width:242px!important">
				<a style="text-decoration: none;" href="<?=$this->lib->url->url($this->app->language('review'), false, array('order' => '1'),  true);?>" target="_blank" > <span style="font-size:120%; text-shadow: none; /*line-height: 0.1em;*/ "><?=$this->app->language('leave_feedback');?></span></a>
				<a style="text-decoration: none;" href="<?=$this->lib->url->url($this->app->language('review'));?>" target="_blank" > <span style="font-size:120%; text-shadow: none; /*line-height: 0.1em;*/ "><?=$this->app->language('read_feedbacks');?></span></a>
			  </div>
			</div>

			
			
			<span class="contacts_header"	style="font-size:120%; text-shadow: none; color: #0d4179;" ><?=$this->app->language('contacts');?></span>      
			
			<!--
				<span class="book"  	style="font-size:120%; text-shadow: none; color:white!important;" ><?/*=$this->app->language('book_a_free_tour');*/?></span>
			
			<span class="about" 	style="font-size:120%; text-shadow: none; color: #0d4179;" ><?/*=$this->app->language('about');*/?></span> 
            <span class="venue" 	style="font-size:120%; text-shadow: none; color: #0d4179;" ><?/*=$this->app->language('venue');*/?></span>            
			
			-->
			
			<a data-role="none" class="menu_anchor" target="_blank" href="<?=$this->lib->url->url().$this->app->language('gallery');?>"	style="font-size: 120%; text-shadow: none; color: white!important" ><?=$this->app->language('gallery');?></a>      

   
  
  
			<!--
			
			Drop down menue
			
			<div class="dropdown">
			  <span class="dropbtn" style="font-size:120%; text-shadow: none; color:white!important;" ><?/*=$this->app->language('tours');*/?></span>
			  <div class="dropdown-content">
				<span class="tour_1b" style="font-size:120%; text-shadow: none; line-height: 0.1em;"><?/*=$this->app->language('tour_1');*/?></span>
				<span class="tour_2b" style="font-size:120%; text-shadow: none; line-height: 0.1em;"><?/*=$this->app->language('tour_2');*/?></span>
			  </div>
			</div>
			-->

  
<?=$this->lib->addons->sys->avaliable_languages();?>
  
  
  
		
			</div>
  
</div>
			</div>
			


				
			<div id="myLang" class="overlayPL" style="margin-left: 93%; ">
				


				<span style="margin-top: 0%;">
					<img id="menuS" title="<?=$this->app->language('menu');?>"  src="<?=$this->app->theme_url()?>images/small/manu.png" style="width: 80%; padding-bottom: 30%; display: none;" >
				</span>

			</div>
