<?

	$this->lib->addons->sys->read_more_headers('home_new');
	
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>	 
	 	
		
		
<span class="sections closeAll">
		
<?	
	
	// Slides 
	// $this->lib->addons->sys->MainSlides();
	
	
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;	
 
?>

	</span>
<?	
	// Social Widgets
	$this->lib->addons->sys->social_widgets('offers', $this->func);
?>	
	
	<input type="hidden" name="mark" value="<?=$this->func;?>" />
	
	
	
	
	



<div style="" class="w3-display-container" >
		



<div style="text-align: center; " >

</div>	
	
	

<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].onclick = function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight){
  	  panel.style.maxHeight = null;
    } else {
  	  panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  }
}




$('body').on('click', '.accordion, .contacts',	function() {
	
	var target = $(this).attr('value');	
	
	
$("#accordion_"+target).slideDown("slow");						
						$('body, html').animate(
						{
						scrollTop:$("#accordion_"+target).offset().top
						},
					'slow'	
						)
});

</script>

		
		
	
	
	
	
	
	
	
	
	
	
	
	
	
	

	
	<?
		$this->lib->Mobile_Detect;
		$detect = new Mobile_Detect;
		if ($detect->isMobile() OR $detect->isTablet()) {
			
			$new_box = '';
				
		} else {
			$new_box = 'new_box';
			
		}
	// $offer_alias = $this->lib->alias->get($this->app->alias());
	
		
	
	
	
		
	
	
	?>
		
	
		<div id="offer" class="<?=$new_box;?>"  >
		
<br />
<br />
<br />
<br />
<br />
<br />
			<h3 style="text-align: center;"><?=$this->app->language('one_day_tours');?></h3>
				
				
			<? $this->lib->addons->sys->action_offers('16', '1'); ?>			
				

			<h3 style="text-align: center;"><?=$this->app->language('transfers');?></h3>
			<br />
			
			<div class="boss" style="">

				<a target="_blank" href="<?=$this->lib->url->url($this->app->language('transfers_in_georgia'));?>" title="<?=$this->app->language('transfers');?>" class="ui-link">	
					<div class="" style=" border: none;  ">
						<div class="td_oval" style="width: 100%;">

									
										<img style="margin: auto;
													left: -100%;
													right: -100%;
													top: -100%;
													bottom: -100%;
													// width: 350px;
													// height: 240px;
													object-fit: cover;
										" alt="<?=$this->app->language('transfers');?>" class="friend-img" src="<?=$this->app->app_url();?>/images//transfer.jpg">	
															
											
																	
				
											
													
											
						</div>
					</div>
					
					</a>
					</div>

					
<br />
				<h3 style="text-align: center;"><?=$this->app->language('tbilisi_tours');?></h3>	
				<? $this->lib->addons->sys->action_offers('19', '1'); ?>	
<br />

		</div>

		
		<div class="w3-display-container">	
			
			<div class="con closeAll" id="con" style="text-align: justify; text-align: center; "  >		

				<p  style="text-align: justify; width: 83%; margin: 5% 10% 5% 10%; font: italic bold 12px/30px Georgia, serif;	font-size: 100%;" >
					<?=$this->app->language("feel_free_contact");?>
				</p>
			
		
				<?$this->lib->addons->sys->contacts();?>
			</div>		
		</div>
		<br />	
		
		<?=$this->lib->addons->sys->footer('main');?>
		

<script type="text/javascript">




/* Open the sidenav */
function openNav() {
    document.getElementById("mySidenav").style.width = "100%";
}

/* Close/hide the sidenav */
function closeAllNav() {
    document.getElementById("mySidenav").style.width = "0";
}

</script>

<script>
var slideIndex = 1;
showDivs(slideIndex);

function plusDivs(n) {
  showDivs(slideIndex += n);

}

function currentDiv(n) {
  showDivs(slideIndex = n);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("demo");
  if (n > x.length) {slideIndex = 1}
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
     x[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
     dots[i].className = dots[i].className.replace(" w3-white", "");
  }
  x[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " w3-white";
}



</script>

<script>
var myIndex = 0;
carousel();

function carousel() {
	
    var i;
    var x = document.getElementsByClassName("mySlides");
	var newid = 0;
	
    for (i = 0; i < x.length; i++) {

		x[i].style.display = "none";
				var id = document.getElementsByClassName("w3-white")[0].id;


				
				
			if (i == 1) {	
			
				if (id == 'f1') {
					
					$('#f1').attr('id','1');

				} 

				else if (Number(id) == 3) {
					
					newid = Number('1');


				} else {
					newid = Number(id)+1;
				}
				
				newid = newid.toString();
				

				$("#"+id).removeClass("w3-badge demo w3-border w3-transparent w3-hover-white w3-white");
				
				$("#"+id).addClass("w3-badge");
				$("#"+id).addClass("demo");
				$("#"+id).addClass("w3-border");
				$("#"+id).addClass("w3-transparent");
				$("#"+id).addClass("w3-hover-white");
				
				$("#"+newid).removeClass("w3-badge demo w3-border w3-transparent w3-hover-white");
				
				$("#"+newid).addClass("w3-badge");
				$("#"+newid).addClass("demo");
				$("#"+newid).addClass("w3-border");
				$("#"+newid).addClass("w3-transparent");
				$("#"+newid).addClass("w3-hover-white");
				$("#"+newid).addClass("w3-white");
				
			}	
			   
    }
    myIndex++;
    if (myIndex > x.length) {myIndex = 1}
    x[myIndex-1].style.display = "block";
    
	
	
	
	setTimeout(carousel, 12000);
	
	
	
	
	
}
</script>
	

  

  </div>