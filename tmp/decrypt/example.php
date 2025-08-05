<?php
	include('decrypt.php');
	$private_key = 'lab_new_pass';
	$text = 'OJITN+FN7zeCLReBotrSfAbhDx4fAnBSc0Oy44PI52rgLLvCzYTpZVYpUqQk9so0a/8Q3GJn9BUKTvd4lMLScEzC/GyqNALu2eh34IeVgsveNV71MWZRrpIR+9ncX2H93o5qFIzsNhDcUXWzq4soh7';
	
	echo $data = decrypt($text, $private_key);
?>