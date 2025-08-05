<style>
/* CSS */

#gallery{
  position:relative;
  width:60%;
  height:150px;
  margin:0 auto;
  padding-bottom:30px;
}

#gallery_overflow{
  position:relative;
  overflow:hidden;
  width:99%;
  height:250px;
}
#slider{
  position:absolute;
  left:0;
}
#slider img{
  float:left; 
}
#prev, #next{
  cursor:pointer;
  width:50px;
  height:50px;
  background:#fff;
  position:absolute;
  top:85px;
  opacity:0.5;
  -webkit-border-radius:25px;
          border-radius:25px;
}
#prev:hover, #next:hover{
  opacity:0.8;
}
#prev{
  left:-25px;
}
#next{
  right:-25px;
}


#gallery_nav{
  position:absolute;
  top:160px;
  width:300px;
  height:15px;
  text-align:center;
}

#gallery_nav span{
  font-size:12px;
  cursor:pointer;
  color:#49c;
  opacity:0.6;
  background:#fff;
  margin:0 3;
  display:inline-block;
  width:15px;
  height:15px;
  text-align:center;
   -webkit-border-radius:25px;
          border-radius:25px;
}

#gallery_nav span:hover{
  opacity:0.8;

}

#gallery_nav span.active{
 opacity:0.9;
 background:#49c;
 color:#fff;
}









































// body{
  // background:#444;
  // background-size:cover;
  // color:white;
  // margin:30px;
  // font-family:Arial;
// }
h1, h2{
  text-transform:uppercase;
  letter-spacing:-1px;
  border-bottom:3px solid #fff;
  text-shadow:0px 2px 4px #000;
}


</style>

<script>

/* JS */

$(function(){
    
  var galW = $('#gallery').width(),   // 300
      imgN = $('#slider div').length, // 4
      c = 0;
  
  for(i=0; i<imgN; i++){
    
    $('<span>').text(i+1).appendTo('#gallery_nav');
    
  }
  
  
  function anim(){
    
    $('#slider').stop().animate({left: -c*galW}, 800);
    $('#gallery_nav span').removeClass('active').eq( c ).addClass('active');
    
  }
  anim();
  
  
  $('#slider').width( galW*imgN );
  
  $('#prev, #next').click(function(){          
    var myId = this.id=='next' ? c++ : c-- ;   
    c = c===-1 ? imgN-1 : c%imgN ; 
    anim();
  });
  
  $('#gallery_nav span').click(function(){
    
    c = $(this).index();
    anim();
    
  });

});
</script>




  
<div id="gallery">  
  
  <div id="gallery_overflow">  
  
    <div id="slider">
   
    
  
 

		
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
?>



<?	
	while($row = $db->assoc($this->result)) {
?>		

	<a target="_blank" href="<?=$this->lib->url->url().$row['alias_'.$lang];?>">	
      <div class="friend" style=" border: none;
									width: 200px;
									height: 200px;
									overflow: hidden;
									margin: 10px;
									position: relative;
	  ">

						
							<img style="
							 position: absolute;
    margin: auto; 
    min-height: 100%;
    min-width: 100%;

    /* For the following settings we set 100%, but it can be higher if needed 
    See the answer's update */
    left: -100%;
    right: -100%;
    top: -100%;
    bottom: -100%;
							width: 300px; height: 190px; object-fit: cover; /* position: relative; */" alt="<?=$row['q_'.$lang];?>" class="friend-img" src="<?=$this->app->app_url().'images/'.$row['file_url'];?>">	
												
								
														
									<div style="
										margin-left: -20px;
										margin-top: -12px;
									    padding: 1px 5px 1px 6px;
										color: white;
										font: bold 24px/45px Helvetica, Sans-Serif;
										letter-spacing: -1px;
										background: #e28a4a;
										opacity: 0.8;
										filter: alpha(opacity=80);
										text-shadow: none; position: absolute;">
													
										<? 
										
										 $text = $this->lib->addons->sys->action_wrap($row['q_'.$lang], 'b_l');		
										 $strlen = strlen($this->lib->addons->sys->action_wrap($row['q_'.$lang], 'b_l'));
										if ($strlen > 15) {
											$text = substr($text, 0, 15);
											$text = $text.'...';
										}
										echo $text;
										
										?>			
									
									</div>	
								
										
								
					</div>
					
					</a>

	
<?		
	}
?>	
	



 </div>
 </div>
  
  <div style="background-color:#ec8238; text-align: center; font-size: 225%; color: white;" id="prev">&#x276E;</div>
  <div style="background-color:#ec8238; text-align: center; font-size: 225%; color: white;" id="next">&#x276F;</div>

 <!-- 
  <div id="gallery_nav"></div>
  -->

</div>