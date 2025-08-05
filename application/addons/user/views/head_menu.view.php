	<div id="top_navigation">
    	<div class="top_logo"><a href="<?=$this->lib->url->url(false, false, false, false)?>"> <img src="<?=$this->app->theme_url()?>images/user/logo/small.png" /> </a></div>
    	<div class="log_out">
        	<a href="<?=$this->lib->url->url('user', 'logout', false, true)?>">
				<div class="log"><?=$this->language('log_out');?></div>
			</a>
        </div>
        <div class="top_menu">
            <div class="link_item"><a href="<?=$this->lib->url->url('user', 'index', false, true);?>"><?=$this->language('home');?></a></div>
            <div class="link_item"><a href="#"><?=$this->language('help');?></a> </div>
            
            <div class="hello"><?=$this->language('welcome');?> <?=$this->name;?></div>
        </div>
    </div>