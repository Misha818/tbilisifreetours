		
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	 
?>
	
	
	
<body>


<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v2.7";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>







<? $this->lib->addons->tours->header_2();?>






<div class="w3-content" style="max-width:1476px;position:relative">










		
		

		<div id="formadiv">
					<div >
						<div style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 200%" padding: 8px; margin-top: 20px; ><?=$this->app->language("free_walking_tour_in_tbilisi");?> </div>
						<p class="free-text descript"  ><?=$this->app->language("tour_p_1");?>
						</p>
						<p class="free-text" style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%">
						<?=$this->app->language("tour_p_2");?>
						</p>
						
						<p class="free-text" style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 100%">
						 <?=$this->app->language("tour_p_3");?>   <span class="hover-more scroll" style="font-size: 136%; color: blue ;  " id="hover-more" >  ......... <span style="font-size: 70%">Read more about tour </span></span>
						</p>
						<div id="panel">
						
						<p class="descript" id="target" ><?=$this->app->language("tour_p_4");?></p>
						<p class="descript" ><?=$this->app->language("tour_p_5");?></p>

						<p class="descript" ><?=$this->app->language("tour_p_6");?></p>
						<img src="<?=$this->app->theme_url()?>images/middle/town-hall.jpg" style=" width: 65%; height: auto; margin-bottom: 10px;" >
						<p class="descript" ><?=$this->app->language("tour_p_7");?></p>
					
						<p class="descript" ><?=$this->app->language("tour_p_8");?></p>

						<p class="descript" ><?=$this->app->language("tour_p_9");?></p>

						<p class="descript"><img src="<?=$this->app->theme_url()?>images/middle/map.jpg" style=" width: 65%; height: auto; margin-bottom: 10px;" ></p>

						<p class="descript" ><?=$this->app->language("tour_p_10");?></p>
						
						
						<p class="descript">
<span id="close" class="hover-more " style="font-size: 136%"> ......... </span>
</p>
						
						
						
						
						
						


						<div style="text-align: center; font: italic bold 12px/30px Georgia, serif;	font-size: 200%" padding: 8px; margin-top: 20px; >
						<?=$this->app->language('book_a_free_tour');?>
						</div>
					
						
	
						
					</div>
		
		
		
		
		<form id="forma" class="forma"  method="post"  >



			<label for="name"> </label>
			<input name="name" type="text" id="name" placeholder="<?=$this->app->language('name');?>" />


			<label for="email"> </label>
			<input name="email" id="email" type="text" placeholder="<?=$this->app->language('email');?>" />

			<label for="number" > </label>
			<input name="number" id="number" type="text"  placeholder="<?=$this->app->language('number_of_people');?>" />


			
			
			 <label for="country"></label>
			<select id="country" name="country" class="selectpicker" data-live-search="true" style="font-style:italic;" >
			
			  <option  value="" style="font-style:italic;" ><?=$this->app->language('country');?></option>
<?
			while($row = $db->assoc($this->result)){
?>				
			  <option value="<?=$row['id']?>"><?=$row['country_name'];?></option>
<?				
			}

?>			
			</select>
					
					
	
	
			<label for="number"><?=$this->app->language('date');?> </label>
			<input  name="visitdate" id="visitdate"  type="text" />


<div class="daterangepicker dropdown-menu ltr single openscenter">
	<div class="calendar left single">
		<div class="daterangepicker_input">
			<input style="display: none;" class="input-mini form-control" name="daterangepicker_start" type="text">
				<i style="display: none;" class="fa fa-calendar glyphicon glyphicon-calendar"></i>
					<div style="display: none;" class="calendar-time">
						<div></div>
						<i class="fa fa-clock-o glyphicon glyphicon-time"></i>
					</div>
		</div>
		<div class="calendar-table"></div>
	</div>
	<div style="display: none;" class="calendar right">
		<div class="daterangepicker_input">
			<input style="display: none;" class="input-mini form-control" name="daterangepicker_end" type="text">
			<i style="display: none;" class="fa fa-calendar glyphicon glyphicon-calendar"></i>
				<div style="display: none;" class="calendar-time"><div></div>
				<i class="fa fa-clock-o glyphicon glyphicon-time"></i>
				</div>
		</div>
		<div class="calendar-table"></div>
	</div>
	<div style="display: none;" class="ranges">
		<div class="range_inputs">
			<button class="applyBtn btn btn-sm btn-success" disabled="disabled" type="button"><?=$this->app->language('apply');?></button> 
			<button class="cancelBtn btn btn-sm btn-default" type="button"><?=$this->app->language('cancel');?></button>
		</div>
	</div>
</div>

	
<input type="hidden" name="tour" value="1" />

		    <div value="Send" type="submit" id="submit"><?=$this->app->language('submit');?></div>

			</form>
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		</div>


<? $this->lib->addons->tours->footer();?>




		
		
<script type="text/javascript">
	
		$(document).ready(function(){

		

		
		
		
		
		$('.scroll').click(function()
		
		{

			$('body, html').animate(
			{
			scrollTop:$('#forma').offset().top
			},
		'slow'	
			)
		});
		});
		
		
		
		
	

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

				else if (Number(id) == 2) {
					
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
    
	
	
	
	setTimeout(carousel, 10000);
	
	
	
	
	
}
</script>
	
<script type="text/javascript">

$(document).ready(function(){

    var y = new Date();
    var yy = y.getFullYear();

	var d = new Date();
    var dd = d.getDate();

	var m = new Date();
    var mm = d.getMonth();
	 mm = mm + 1;
	 if (mm < 10) {
		 mm = '0'+mm
	 }
	 
		var oll = dd+'/'+mm+'/'+yy;


$(function() {
    <!-- $('input[name="daterange"]').daterangepicker(); -->
	
	
	$('#visitdate').daterangepicker({
    "singleDatePicker": true,
    "locale": {
        "format": "DD/MM/YYYY",
        "separator": " - ",
        "applyLabel": "Apply",
        "cancelLabel": "Cancel",
        "fromLabel": "From",
        "toLabel": "To",
        "customRangeLabel": "Custom",
        "weekLabel": "W",
        "daysOfWeek": [
            "Su",
            "Mo",
            "Tu",
            "We",
            "Th",
            "Fr",
            "Sa"
        ],
        "monthNames": [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"
        ],
        "firstDay": 1
    },
    "linkedCalendars": false,
    "showCustomRangeLabel": false,
    "startDate": oll,

    "opens": "center",
    "drops": "up"
}, function(start, end, label) {
  console.log("New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')");
});
	
	
	});
	
});
</script>



	
	
	
	
	
	
	
	
	
	
	
