		
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	if($this->email and $this->name) {
		echo '1'; exit;
?>

			<input type="hidden" name="name" value="<?=$this->name;?>" />
			<input type="hidden" name="email" value="<?=$this->email;?>" />
			
<?		
	}
		
?>
	
	

	
	
	
<body>





<? $this->lib->addons->tours->header_2();?>





<div class="w3-content" style="max-width:1476px;position:relative">

		

		<div id="formadiv">

					<br />

						<div style="font-size: 200%">Coming soon</div>
						
	
						
		</div>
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


	
	
	
	
	
	
	
	
	
	
	
