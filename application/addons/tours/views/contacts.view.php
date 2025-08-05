		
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




<br />
<br />


<div class="w3-content" style="max-width:1476px;position:relative">

		

		<div id="formadiv">

			<img  src="<?=$this->app->theme_url()?>images/small/contacts_1w.png" style="width: 65%;  margin: 0 0 0 259px;" >
			<img  src="<?=$this->app->theme_url()?>images/small/contacts_2w.png" style="width: 65%;  margin: 0 0 0 259px;" >
						
						
						<table style="width: 80%; margin: 8px 11%;
padding: 12px 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    box-shadow: 10px 10px 15px #888888;">
						<tr>
							<td>
	<div class="">				
		<p style="text-align: center; font: italic bold 12px/30px Georgia, serif; font-size: 250%;   color: #4caf50;" ><?=$this->app->language('message_us');?></p>
		<form id="forma" class="forma"  method="post"  >




			<input name="name" type="text" id="name" placeholder="<?=$this->app->language('your_name');?>" />



			<input name="email" id="email" type="text" placeholder="<?=$this->app->language('your_email');?>" />


			<input name="subject"  type="text"  placeholder="<?=$this->app->language('subject');?>" />

			
			<textarea id="text" name="text" style="width: 98%; height: 150px;

    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;"  placeholder="<?=$this->app->language('your_message');?>" ></textarea>



		    <div value="Send" type="submit" id="submit"><?=$this->app->language('send');?></div>

	</form>
		
		
		</div>
		
	</div>
	

	</td>
	<td>
	
		<div  class="fb-page" data-href="https://www.facebook.com/TbilisiFreeTours/" data-tabs="messages, events, share" data-width="400" data-height="510" data-small-header="false" data-adapt-container-width="false" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/TbilisiFreeTours/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/TbilisiFreeTours/">Free walking tour in Tbilisi</a></blockquote></div>

	
	</td>
	</tr>
</table>

	
	<? $this->lib->addons->tours->footer();?>
						
</div>







		
		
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
	 
		var oll = mm+'/'+dd+'/'+yy;


$(function() {
    <!-- $('input[name="daterange"]').daterangepicker(); -->
	
	
	$('#visitdate').daterangepicker({
    "singleDatePicker": true,
    "locale": {
        "format": "MM/DD/YYYY",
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


	
	
	
	
	
	
	
	
	
	
	
