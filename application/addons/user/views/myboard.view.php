		
<?
	$db = $this->lib->mysql;
	$lang = $this->app->language();
	
?>

			
	

	
	
	
<body>
<div class="w3-content" style="max-width:1476px;position:relative">

		

		<div id="formadiv">

				<table>
					<thead>
						<tr>
							<td>Name</td>
							<td>Subject</td>
							<td>Text</td>
							<td>Reply</td>
						</tr>
					</head>
					<tbody>
					
<?
			if ($this->r) {
				while($row = $db->assoc($this->r)) {
?>			

				<tr>				
					<td><?=$row['name'];?></td>
					<td><?=$row['subject'];?></td>
					<td><?=$row['text'];?></td>
					<td><span class="reply" data-val="<?=$row['id'];?>">Reply</span></td>
				</tr>
				<tr>
					<td>
					<div style="display: none" id="box_<?=$row['id'];?>" >
						<input name="email" type="text" id="email_<?=$row['id'];?>" />
						<textarea name="text" id="text_<?=$row['id'];?>" ></textarea>
					</div>
					</td>
				</tr>
<?			
				}
?>
			
<?				
			}
?>					
					
					
					
					
					
					</tbody>
					
				</table>

		
		</div>
						

						
</div>


