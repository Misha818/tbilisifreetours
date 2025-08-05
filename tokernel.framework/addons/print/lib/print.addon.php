<?php
/**
 * Post addon lib 
 */

/* Restrict direct access to this file */
defined('TK_EXEC') or die('Restricted area.');

class print_addon extends addon {
	
	public function __construct($params, $config) {
		parent::__construct($params, $config);
	}
	
	public function action_index() {
		$this->app->error_404('Page not found');
		return true;
	}

/*	public function action_home() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false) {
			$this->app->redirect($this->lib->url->url('signin', false, false, true));
		}
	}
	
	public function load_menu() {
		$view = $this->load_view('left_menu');
		echo $view->run();
	}
*/	
			
		
		
	public function action_print_usplan() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		//$this->lib->tcpdf;
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf2.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
		
	
			// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 20);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table_us.jpg', 15, 82, 273, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
		$new_old = substr($sql, -2); 
		$kurs = substr($sql, -4, 2);
		$ahm_id = substr($sql, -6, 2);
		$masnagit_id = substr($sql, -8, 2);
		
		
		$sql = substr($sql, 0, -8);
		
		$masnagit = $this->lib->mysql->result("SELECT masnagitutiun  FROM masnagitutiunner WHERE  id = '".$db->escape($masnagit_id)."' ");
		$ahm = $this->lib->mysql->result("SELECT usucman_dzev_name FROM usucman_dzev WHERE  id = '".$db->escape($ahm_id)."' ");
		
		$sql1 = $db->query($sql);//echo $sql1_text;
		$sql2 = $db->query("SELECT us_planner.*, ambions.amb_dasich, ararkaner.ararka, masnagitutiunner.masnagitutiun,
									usucman_dzev.usucman_dzev_name FROM us_planner 
			
								LEFT JOIN ambions ON us_planner.ambion_id =ambions.id
								LEFT JOIN ararkaner ON us_planner.ararka_id =ararkaner.id
								LEFT JOIN masnagitutiunner ON us_planner.masnagit_id = masnagitutiunner.id
								LEFT JOIN usucman_dzev ON us_planner.ahm_id = usucman_dzev.id
								WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
								and new_old = '".$db->escape($new_old)."' and kisamyak = 2
								ORDER BY sorting,id
					"); 
				$sum_shabat_can = $sum_kredit = $sum_ynd = 0; $sum_shabat_can2 = $sum_kredit2 = $sum_ynd2 = 0;
				$color = 0;
				
						$ghasg = '';
						
						$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						
						<table align="center" >
							<tr>
								<td style="border:none">
									<p style="font-size:large">ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ <br />
											ՈՒՍՈՒՄՆԱԿԱՆ ՊԼԱՆ</p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
									<p>Հաստատում եմ</p>
									<p>___________________</p>
									<p>"___" ___________'.date("Y").'թ.</p>
								</td>
								<td width="400" style="border:none">
									<p style="font-size:35px"> Մասնագիտություն - 010400</p>				
									<p style="font-size:38px"> '.$masnagit.' </p>
								</td>
								<td width="190" style="border:none" align="left">
									<p>Որակավորման աստիճանը </p>
									<p>Ուսման տևողությունը </p>
									<p>Կրթության հիմքը </p>
									<p>Ուսուցման ձևը </p>
									<p>Կուրսը </p>
								</td>
								<td width="250" style="border:none">
									<p>մանկավարժության բակալավր, ուսուցիչ </p>
									<p>4 տարի </p>
									<p>Միջնակարգ (լրիվ) ընդհանուր </p>
									<p>Առկա </p>
									<p>'.$kurs.' </p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
								
								</td>
								<td style="border:none" width="450">
									<p style="font-size:35px"> 1 ՈՒսումնական գործնթացի ժամանակացույց </p>
								</td>
								<td style="border:none" width="350">
									<p style="font-size:35px"> 2 Ժամանակի բյուջեի ամփոփ տվյալներ (շաբաթներով)</p>
								</td>
							</tr>
							
						</table>
						<br /><br /><br /><br /><br /><br /><br /><br /><br />
						';
						
						$ghasg .= '<table class="table_horiz" cellspacing="0" cellpadding="0" width="878" align="center">
									<thead>
										<tr class="tr_number"> 
											<td align="center" width="20">1</td> <td align="center">2</td><td align="center" width="130">3</td><td align="center">4</td>
											<td align="center" >5</td><td align="center" >6</td><td align="center">7</td>
											<td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
											<td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
											<td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
											<td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
											<td align="center">28</td><td align="center">29</td>
										</tr>
									</thead>
									<tbody>';
					$top=0; $i=1; $i2=1; $sorting = "";
					if ($db->num_rows($sql1) > 0) {
					
						$kis_shab_1 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 1 
									"); 
					
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="26" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 1-ԻՆ ԿԻՍԱՄՅԱԿ - '.$kis_shab_1.' 	</td>
										
								   </tr>';		// '.$row['shabat_qanak'].'				
						
						while($row = $db->assoc($sql1)) {
						//===============
						$str_ambion = "";
						$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich FROM usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion.= $row1['amb_dasich']." ";
												}
											}
						//==================
								if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting=substr($row['sorting'],1);}
								else {$sorting=$row['sorting'];}

						
							if(($ahm_id == 1 || $ahm_id == 10 ) && $new_old == 1) {
								$number = 0; $rowspan = 0; $many = 0; $sum_number = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0) {
									$number = 1; $rowspan = 1; $sum_number = 0;
									$sql = "SELECT COUNT(*) FROM us_planner
										WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
										and kisamyak = 1 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."' 
									"; 
									$many = $db->result($sql);
									$many = $many+1;
								}
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0) {
									$number = 2; $sum_number = 1;
								}
								if($id_for_many >0 || $numb == 4) {
									$sum_number = 1;
								}
								
								if($sum_number == 0) {
										$sum_ynd = $sum_ynd + $row['ust_ynd']; 
										$sum_kredit = $sum_kredit + $row['kreditner']; 
										$sum_shabat_can = $sum_shabat_can + $row['shabat_can'];
										$color = 1;
								}
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number !=2 ) {
									$ghasg .= '<td width="20" rowspan="'.$many.'"  valign="middle">'.$sorting.'</td>'; // '.($rowspan==1 ? "rowspan='".$many."' " : "").'
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion==100 ? "" : $str_ambion).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_esse'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_portfolio'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_prezentacia'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_sashx'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_test'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_kashxp'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_hashvetv'].'</td>';
									}
									if($number !=2) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
										<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>

										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>
										<td valign="middle">'.($row['ust_inqnuruyn_qnn']==0 ? "" : $row['ust_inqnuruyn_qnn']).'</td>
									
										<td valign="middle"></td>
											<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
											<td valign="middle"></td>
										<td valign="middle"></td>

										<td valign="middle"></td>
										<td valign="middle"></td>';
									if($number !=2) {
										$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
									if($number !=2) {
										$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
									}
								
									$ghasg .= '	</tr>';
									
								
							}
						
						
						}
						
						$ghasg .= '	<tr id=tf_row>
										<td colspan="3" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
										<td colspan="8" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic"></td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd.'</td>
										<td colspan="15" style="border-bottom:2px solid #000"></td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit.'</td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can.'</td>
									</tr>';
						
					}		
						
						
					$str_ambion2 = "";$sorting2 = ""; $color2 = 0;;
					if ($db->num_rows($sql2) > 0) {
						
						$kis_shab_2 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 2 
									");
						
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="26" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 2-ՐԴ ԿԻՍԱՄՅԱԿ - '.$kis_shab_2.' 	</td>
								   </tr>';		// '.$row['shabat_qanak'].'
					
						while($row = $db->assoc($sql2)) {
							$str_ambion2 = "";
							//===============
							$str_ambion2 = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich from usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion2.= $row1['amb_dasich']." ";
												}
											}
							//==================
							if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting2=substr($row['sorting'],1);}
							else {$sorting2=$row['sorting'];}

							if(($ahm_id == 1 || $ahm_id == 10 ) && $new_old == 1) {
								$number2 = 0; $rowspan2 = 0; $many2 = 0; $sum_number2 = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0)
								{
									$number2 = 1; $rowspan2 = 1; $sum_number2 = 0;
									$sql = "SELECT COUNT(*) from us_planner
										WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
										and kisamyak = 2 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."'
								"; 
								$many2 = $db->result($sql);
								$many2 = $many2+1;

								}
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0)
								{
									$number2 = 2; $sum_number2 = 1;
								}
								if($id_for_many >0 || $numb == 4)
								{
									$sum_number2 = 1;
								}
								

								if($sum_number2 == 0)
								{
									$color2 = 1;
									$sum_ynd2 = $sum_ynd2 + $row['ust_ynd']; 
									$sum_kredit2 = $sum_kredit2 + $row['kreditner']; 
									$sum_shabat_can2 = $sum_shabat_can2 + $row['shabat_can']; 
								}
								
								
								
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number2 !=2 ) {
									$ghasg .= '<td width="20" rowspan="'.$many2.'" valign="middle">'.$sorting2.'</td>'; // '.($rowspan2==1 ? "rowspan='".$many2."' " : "").' 
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion2==100 ? "" : $str_ambion2).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_esse'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_portfolio'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_prezentacia'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_sashx'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_test'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_kashxp'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_hashvetv'].'</td>';
									}
									//if($number !=2) {
									$ghasg .= '<td valign="middle"></td>';
									//}
									$ghasg .= '	<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>

										<td valign="middle"></td>
										<td valign="middle"></td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
										<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>
										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>

										<td valign="middle">'.($row['ust_inqnuruyn_qnn']==0 ? "" : $row['ust_inqnuruyn_qnn']).'</td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
									}
								
									$ghasg .= '	</tr>';
								
							}
							
						
								////////////
						}
						
					$ghasg .= '	<tr id=tf_row>
							<td colspan="3" style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
							<td colspan="16" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd2.'</td>
							<td colspan="7" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit2.'</td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can2.'</td>
						</tr>';
						
					}
					
			$ghasg .= ' </tbody>';
			$ghasg .= '</table>';
			
			$pdf->writeHTML($ghasg, true, false, true, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
	}	
		
		
	


	public function action_print_usplan_old() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		//$this->lib->tcpdf;
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf3.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
		
	
			// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 22);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table_us_old.jpg', 15, 82, 273, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
		$new_old = substr($sql, -2); 
		$kurs = substr($sql, -4, 2);
		$ahm_id = substr($sql, -6, 2);
		$masnagit_id = substr($sql, -8, 2);
		
		
		$sql = substr($sql, 0, -8);
		
		$masnagit = $this->lib->mysql->result("SELECT masnagitutiun  FROM masnagitutiunner WHERE  id = '".$db->escape($masnagit_id)."' ");
		$ahm = $this->lib->mysql->result("SELECT usucman_dzev_name FROM usucman_dzev WHERE  id = '".$db->escape($ahm_id)."' ");
		
		$sql1 = $db->query($sql);//echo $sql1_text;
		$sql2 = $db->query("SELECT us_planner.*, ambions.amb_dasich, ararkaner.ararka, masnagitutiunner.masnagitutiun,
									usucman_dzev.usucman_dzev_name FROM us_planner 
			
								LEFT JOIN ambions ON us_planner.ambion_id =ambions.id
								LEFT JOIN ararkaner ON us_planner.ararka_id =ararkaner.id
								LEFT JOIN masnagitutiunner ON us_planner.masnagit_id = masnagitutiunner.id
								LEFT JOIN usucman_dzev ON us_planner.ahm_id = usucman_dzev.id
								WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
								and new_old = '".$db->escape($new_old)."' and kisamyak = 2
								ORDER BY sorting,id
					"); 
				$sum_shabat_can = $sum_kredit = $sum_ynd = 0; $sum_shabat_can2 = $sum_kredit2 = $sum_ynd2 = 0;
				$color = 0;
				
						$ghasg = '';
						
						$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						
						<table align="center" >
							<tr>
								<td style="border:none">
									<p style="font-size:large">ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ <br />
											ՈՒՍՈՒՄՆԱԿԱՆ ՊԼԱՆ</p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
									<p>Հաստատում եմ</p>
									<p>___________________</p>
									<p>"___" ___________'.date("Y").'թ.</p>
								</td>
								<td width="400" style="border:none">
									<p style="font-size:35px"> Մասնագիտություն - 010400</p>				
									<p style="font-size:38px"> '.$masnagit.' </p>
								</td>
								<td width="190" style="border:none" align="left">
									<p>Որակավորման աստիճանը </p>
									<p>Ուսման տևողությունը </p>
									<p>Կրթության հիմքը </p>
									<p>Ուսուցման ձևը </p>
									<p>Կուրսը </p>
								</td>
								<td width="250" style="border:none">
									<p>մանկավարժության բակալավր, ուսուցիչ </p>
									<p>4 տարի </p>
									<p>Միջնակարգ (լրիվ) ընդհանուր </p>
									<p>Առկա </p>
									<p>'.$kurs.' </p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
								
								</td>
								<td style="border:none" width="450">
									<p style="font-size:35px"> 1 ՈՒսումնական գործնթացի ժամանակացույց </p>
								</td>
								<td style="border:none" width="350">
									<p style="font-size:35px"> 2 Ժամանակի բյուջեի ամփոփ տվյալներ (շաբաթներով)</p>
								</td>
							</tr>
							
						</table>
						<br /><br /><br /><br /><br /><br /><br /><br /><br />
						';
						
						$ghasg .= '<table class="table_horiz" cellspacing="0" cellpadding="0" width="873" align="center">
									<thead>
										<tr class="tr_number"> 
											<td align="center" width="20">1</td> <td align="center">2</td><td align="center" width="130">3</td><td align="center">4</td>
											<td align="center" >5</td><td align="center" >6</td><td align="center">7</td>
											<td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
											<td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
											<td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
											<td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
											<td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td>										</tr>
									</thead>
									<tbody>';
					$top=0; $i=1; $i2=1; $sorting = "";
					if ($db->num_rows($sql1) > 0) {
					
						$kis_shab_1 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 1 
									"); 
					
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="28" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 1-ԻՆ ԿԻՍԱՄՅԱԿ - '.$kis_shab_1.' 	</td>
										
								   </tr>';		// '.$row['shabat_qanak'].'				
						
						while($row = $db->assoc($sql1)) {
							//===============
							$str_ambion = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich FROM usplan_ambions
										LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
										WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
												"); 
												if ($db->num_rows($sql) > 0) {	
													while($row1 = $db->assoc($sql)) {
														$str_ambion.= $row1['amb_dasich']." ";
													}
												}
							//==================
									if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting=substr($row['sorting'],1);}
									else {$sorting=$row['sorting'];}

							
							if(($ahm_id == 1 || $ahm_id == 10 ) && $new_old == 2) {
									$number = 0; $rowspan = 0; $many = 0; $sum_number = 0;
									$nid = $row['id'];
									$numb = $row['numb'];
									$id_for_many = $row['id_for_many'];
									$lr_inf = $row['lr_inf'];
									
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0) {
										$number = 1; $rowspan = 1; $sum_number = 0;
										$sql = "SELECT COUNT(*) FROM us_planner
											WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
											and kisamyak = 1 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."' 
										"; 
										$many = $db->result($sql);
										$many = $many+1;
									}
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0) {
										$number = 2; $sum_number = 1;
									}
									if($id_for_many >0 || $numb == 4) {
										$sum_number = 1;
									}
									
									if($sum_number == 0) {
											$sum_ynd = $sum_ynd + $row['ust_ynd']; 
											$sum_kredit = $sum_kredit + $row['kreditner']; 
											$sum_shabat_can = $sum_shabat_can + $row['shabat_can'];
											$color = 1;
									}
									
									
									
									
									
								/*	$ghasg .= ' <tr id=tf_row >
													<td colspan="29" style="border-bottom:solid;font-size:35px; font-weight:600">1-ԻՆ ԿԻՍԱՄՅԱԿ - '.$row['shabat_qanak'].' 	</td>
											   </tr>'; */
										
										$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
										if($number !=2 ) {
										$ghasg .= '<td width="20" rowspan="'.$many.'"  valign="middle">'.$sorting.'</td>'; // '.($rowspan==1 ? "rowspan='".$many."' " : "").'
										 } 
										$ghasg .= '<td height="25" valign="middle">'.($str_ambion==100 ? "" : $str_ambion).'</td>
												<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

										if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_stugarq'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_esse'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_portfolio'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_prezentacia'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_sashx'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_test'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_kashxp'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_hashvetv'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_aa_old'].'</td>';
										}
										if($number !=2) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
										}
										$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
											<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
											<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
											<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
											<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>
											<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>

											<td valign="middle">'.($row['ust_inqnuruyn_qnn']==0 ? "" : $row['ust_inqnuruyn_qnn']).'</td>
										
											<td valign="middle"></td>
												<td valign="middle"></td>
												<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>
												<td valign="middle"></td>
											<td valign="middle"></td>

											<td valign="middle"></td>';
										if($number !=2) {
											$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
										}
										if($number !=2) {
											$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
										}
									
										$ghasg .= '	</tr>';
									
							
							
							}
						}
						
							$ghasg .= '	<tr id=tf_row>
											<td colspan="3" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
											<td colspan="10" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic"></td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd.'</td>
											<td colspan="15" style="border-bottom:2px solid #000"></td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit.'</td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can.'</td>
										</tr>';
							
								
					}	
						
					$str_ambion2 = "";$sorting2 = ""; $color2 = 0;;
					if ($db->num_rows($sql2) > 0) {
						
						$kis_shab_2 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 2 
									");
						
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="28" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 2-ՐԴ ԿԻՍԱՄՅԱԿ - '.$kis_shab_2.' 	</td>
								   </tr>';		// '.$row['shabat_qanak'].'
					
						while($row = $db->assoc($sql2)) {
							$str_ambion2 = "";
							//===============
							$str_ambion2 = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich from usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion2.= $row1['amb_dasich']." ";
												}
											}
							//==================
							if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting2=substr($row['sorting'],1);}
							else {$sorting2=$row['sorting'];}

							if(($ahm_id == 1 || $ahm_id == 10 ) && $new_old == 2) {
								$number2 = 0; $rowspan2 = 0; $many2 = 0; $sum_number2 = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0)
								{
									$number2 = 1; $rowspan2 = 1; $sum_number2 = 0;
									$sql = "SELECT COUNT(*) from us_planner
										WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
										and kisamyak = 2 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."'
								"; 
								$many2 = $db->result($sql);
								$many2 = $many2+1;

								}
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0)
								{
									$number2 = 2; $sum_number2 = 1;
								}
								if($id_for_many >0 || $numb == 4)
								{
									$sum_number2 = 1;
								}
								

								if($sum_number2 == 0)
								{
									$color2 = 1;
									$sum_ynd2 = $sum_ynd2 + $row['ust_ynd']; 
									$sum_kredit2 = $sum_kredit2 + $row['kreditner']; 
									$sum_shabat_can2 = $sum_shabat_can2 + $row['shabat_can']; 
								}
								
								
								
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number2 !=2 ) {
									$ghasg .= '<td width="20" rowspan="'.$many2.'" valign="middle">'.$sorting2.'</td>'; // '.($rowspan2==1 ? "rowspan='".$many2."' " : "").' 
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion2==100 ? "" : $str_ambion2).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_stugarq'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_esse'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_portfolio'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_prezentacia'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_sashx'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_test'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_kashxp'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_hashvetv'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_aa_old'].'</td>';
									}
									$ghasg .= '	<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
										<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>
										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>

										<td valign="middle">'.($row['ust_inqnuruyn_qnn']==0 ? "" : $row['ust_inqnuruyn_qnn']).'</td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'" valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
									}
								
									$ghasg .= '	</tr>';
								
							}
							
						
								////////////
						}
						
						$ghasg .= '	<tr id=tf_row>
							<td colspan="3" style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
							<td colspan="18" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd2.'</td>
							<td colspan="7" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit2.'</td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can2.'</td>
						</tr>';
						
					}
					
			$ghasg .= ' </tbody>';
			$ghasg .= '</table>';
			
			$pdf->writeHTML($ghasg, true, false, true, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
	}
	
	
	
	
	public function action_print_usplan_her() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		//$this->lib->tcpdf;
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf4.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
		
	
			// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 20);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table_us_her.jpg', 15, 82, 268, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
		$new_old = substr($sql, -2); 
		$kurs = substr($sql, -4, 2);
		$ahm_id = substr($sql, -6, 2);
		$masnagit_id = substr($sql, -8, 2);
		
		
		$sql = substr($sql, 0, -8);
		
		$masnagit = $this->lib->mysql->result("SELECT masnagitutiun  FROM masnagitutiunner WHERE  id = '".$db->escape($masnagit_id)."' ");
		$ahm = $this->lib->mysql->result("SELECT usucman_dzev_name FROM usucman_dzev WHERE  id = '".$db->escape($ahm_id)."' ");
		
		$sql1 = $db->query($sql);//echo $sql1_text;
		$gjvjvh = "SELECT us_planner.*, ambions.amb_dasich, ararkaner.ararka, masnagitutiunner.masnagitutiun,
									usucman_dzev.usucman_dzev_name FROM us_planner 
			
								LEFT JOIN ambions ON us_planner.ambion_id =ambions.id
								LEFT JOIN ararkaner ON us_planner.ararka_id =ararkaner.id
								LEFT JOIN masnagitutiunner ON us_planner.masnagit_id = masnagitutiunner.id
								LEFT JOIN usucman_dzev ON us_planner.ahm_id = usucman_dzev.id
								WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
								and new_old = '".$db->escape($new_old)."' and kisamyak = 2
								ORDER BY sorting,id
					";
				$sql2 = $db->query($gjvjvh);
				$sum_shabat_can = $sum_kredit = $sum_ynd = 0; $sum_shabat_can2 = $sum_kredit2 = $sum_ynd2 = 0;
				$color = 0;
				
				$ghasg = '';
						
						$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						
						<table align="center" >
							<tr>
								<td style="border:none">
									<p style="font-size:large">ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ <br />
											ՈՒՍՈՒՄՆԱԿԱՆ ՊԼԱՆ</p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
									<p>Հաստատում եմ</p>
									<p>___________________</p>
									<p>"___" ___________'.date("Y").'թ.</p>
								</td>
								<td width="400" style="border:none">
									<p style="font-size:35px"> Մասնագիտություն - 010400</p>				
									<p style="font-size:38px"> '.$masnagit.' </p>
								</td>
								<td width="190" style="border:none" align="left">
									<p>Որակավորման աստիճանը </p>
									<p>Ուսման տևողությունը </p>
									<p>Կրթության հիմքը </p>
									<p>Ուսուցման ձևը </p>
									<p>Կուրսը </p>
								</td>
								<td width="250" style="border:none">
									<p>մանկավարժության բակալավր, ուսուցիչ </p>
									<p>5 տարի </p>
									<p>Միջնակարգ (լրիվ) ընդհանուր </p>
									<p>Հեռակա </p>
									<p>'.$kurs.' </p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
								
								</td>
								<td style="border:none" width="450">
									<p style="font-size:35px"> 1 ՈՒսումնական գործնթացի ժամանակացույց </p>
								</td>
								<td style="border:none" width="350">
									<p style="font-size:35px"> 2 Ժամանակի բյուջեի ամփոփ տվյալներ (շաբաթներով)</p>
								</td>
							</tr>
							
						</table>
						<br /><br /><br /><br /><br /><br /><br /><br /><br />
						';
						
						$ghasg .= '<table class="table_horiz" cellspacing="0" cellpadding="0" width="880" align="center">
									<thead>
										<tr class="tr_number"> 
											<td align="center" width="20">1</td> <td align="center">2</td><td align="center" width="130">3</td><td align="center">4</td>
											<td align="center" >5</td><td align="center" >6</td><td align="center">7</td>
											<td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
											<td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
											<td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
										</tr>
									</thead>
									<tbody>';
					$top=0; $i=1; $i2=1; $sorting = "";
					if ($db->num_rows($sql1) > 0) {
					
						$kis_shab_1 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 1 
									"); 
					
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td colspan="19" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 1-ԻՆ ԿԻՍԱՄՅԱԿ 	</td>
											
									   </tr>';		// '.$row['shabat_qanak'].'				
						
						while($row = $db->assoc($sql1)) {
							//===============
							$str_ambion = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich FROM usplan_ambions
										LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
										WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
												"); 
												if ($db->num_rows($sql) > 0) {	
													while($row1 = $db->assoc($sql)) {
														$str_ambion.= $row1['amb_dasich']." ";
													}
												}
							//==================
									if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting=substr($row['sorting'],1);}
									else {$sorting=$row['sorting'];}

							
							if($ahm_id == 5 && $new_old == 1) {
									$number = 0; $rowspan = 0; $many = 0; $sum_number = 0;
									$nid = $row['id'];
									$numb = $row['numb'];
									$id_for_many = $row['id_for_many'];
									$lr_inf = $row['lr_inf'];
									
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0) {
										$number = 1; $rowspan = 1; $sum_number = 0;
										$sql = "SELECT COUNT(*) FROM us_planner
											WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
											and kisamyak = 1 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."' 
										"; 
										$many = $db->result($sql);
										$many = $many+1;
									}
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0) {
										$number = 2; $sum_number = 1;
									}
									if($id_for_many >0 || $numb == 4) {
										$sum_number = 1;
									}
									
									if($sum_number == 0) {
											$sum_ynd = $sum_ynd + $row['ust_ynd']; 
											$sum_kredit = $sum_kredit + $row['kreditner']; 
											$sum_shabat_can = $sum_shabat_can + $row['shabat_can'];
											$color = 1;
									}
									
									
									
										
										$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
										if($number !=2 ) {
										$ghasg .= '<td width="20"  valign="middle">'.$sorting.'</td>'; //  '.($rowspan==1 ? "rowspan='".$many."' " : "").' 
										 } 
										$ghasg .= '<td height="25" valign="middle">'.($str_ambion==100 ? "" : $str_ambion).'</td>
												<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

										if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
										}if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_2_mij'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_kashxp'].'</td>';
										} if($number !=2 ) {
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_hashvetv'].'</td>';
										}
										if($number !=2) {
											$ghasg .= '<td valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
										}
										$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
											<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
											<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
											<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
											<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>

											<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>
										
											<td valign="middle"></td>
												<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>
												<td valign="middle"></td>
											<td valign="middle"></td>

											<td valign="middle"></td>';
										if($number !=2) {
											$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
										}
									
										$ghasg .= '	</tr>';
							
							
							}
						}
						
							$ghasg .= '	<tr id=tf_row>
											<td colspan="3" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
											<td colspan="4" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic"></td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd.'</td>
											<td colspan="13" style="border-bottom:2px solid #000"></td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit.'</td>
										</tr>';
							
								
					}	
						
					$str_ambion2 = "";$sorting2 = ""; $color2 = 0;;
					if ($db->num_rows($sql2) > 0) {
						
						$kis_shab_2 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 2 
									");
						
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="19" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 2-ՐԴ ԿԻՍԱՄՅԱԿ 	</td>
								   </tr>';		// '.$row['shabat_qanak'].'
					
						while($row = $db->assoc($sql2)) {
							$str_ambion2 = "";
							//===============
							$str_ambion2 = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich from usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion2.= $row1['amb_dasich']." ";
												}
											}
							//==================
							if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting2=substr($row['sorting'],1);}
							else {$sorting2=$row['sorting'];}

							if($ahm_id == 5 && $new_old == 1) {
								$number2 = 0; $rowspan2 = 0; $many2 = 0; $sum_number2 = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0)
								{
									$number2 = 1; $rowspan2 = 1; $sum_number2 = 0;
									$sql = "SELECT COUNT(*) from us_planner
										WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
										and kisamyak = 2 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."'
								"; 
								$many2 = $db->result($sql);
								$many2 = $many2+1;

								}
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0)
								{
									$number2 = 2; $sum_number2 = 1;
								}
								if($id_for_many >0 || $numb == 4)
								{
									$sum_number2 = 1;
								}
								

								if($sum_number2 == 0)
								{
									$color2 = 1;
									$sum_ynd2 = $sum_ynd2 + $row['ust_ynd']; 
									$sum_kredit2 = $sum_kredit2 + $row['kreditner']; 
									$sum_shabat_can2 = $sum_shabat_can2 + $row['shabat_can']; 
								}
								
								
								
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number2 !=2 ) {
									$ghasg .= '<td width="20" rowspan="'.$many2.'"  valign="middle">'.$sorting2.'</td>';  // '.($rowspan2==1 ? "rowspan='".$many2."' " : "").' 
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion2==100 ? "" : $str_ambion2).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_2_mij'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_kashxp'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_hashvetv'].'</td>';
									}
									//if($number2 !=2) {
									$ghasg .= '<td valign="middle"></td>';
									//}
									$ghasg .= '	<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>

										<td valign="middle"></td>';
									if($number2 !=2) {
										$ghasg .= '	<td valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
										<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td> 

										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'"  valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
								
									$ghasg .= '	</tr>';
								
							}
							
						
								////////////
						}
						
						$ghasg .= '	<tr id=tf_row>
							<td colspan="3" style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
							<td colspan="11" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd2.'</td>
							<td colspan="6" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit2.'</td>
						</tr>'; 
						
					}
					
			$ghasg .= ' </tbody>';
			$ghasg .= '</table>';
						
			
			$pdf->writeHTML($ghasg, true, false, true, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
	}
	
	
	public function action_print_usplan_her_old() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		//$this->lib->tcpdf;
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf6.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
		
	
			// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 24);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table_us_her_old.jpg', 15, 82, 268, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
		$new_old = substr($sql, -2); 
		$kurs = substr($sql, -4, 2);
		$ahm_id = substr($sql, -6, 2);
		$masnagit_id = substr($sql, -8, 2);
		
		
		$sql = substr($sql, 0, -8);
		
		$masnagit = $this->lib->mysql->result("SELECT masnagitutiun  FROM masnagitutiunner WHERE  id = '".$db->escape($masnagit_id)."' ");
		$ahm = $this->lib->mysql->result("SELECT usucman_dzev_name FROM usucman_dzev WHERE  id = '".$db->escape($ahm_id)."' ");
		
		$sql1 = $db->query($sql);//echo $sql1_text;
		$gjvjvh = "SELECT us_planner.*, ambions.amb_dasich, ararkaner.ararka, masnagitutiunner.masnagitutiun,
									usucman_dzev.usucman_dzev_name FROM us_planner 
			
								LEFT JOIN ambions ON us_planner.ambion_id =ambions.id
								LEFT JOIN ararkaner ON us_planner.ararka_id =ararkaner.id
								LEFT JOIN masnagitutiunner ON us_planner.masnagit_id = masnagitutiunner.id
								LEFT JOIN usucman_dzev ON us_planner.ahm_id = usucman_dzev.id
								WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
								and new_old = '".$db->escape($new_old)."' and kisamyak = 2
								ORDER BY sorting,id
					";
				$sql2 = $db->query($gjvjvh);
				$sum_shabat_can = $sum_kredit = $sum_ynd = 0; $sum_shabat_can2 = $sum_kredit2 = $sum_ynd2 = 0;
				$color = 0;
				
				$ghasg = '';
						
						$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						
						<table align="center" >
							<tr>
								<td style="border:none">
									<p style="font-size:large">ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ <br />
											ՈՒՍՈՒՄՆԱԿԱՆ ՊԼԱՆ</p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
									<p>Հաստատում եմ</p>
									<p>___________________</p>
									<p>"___" ___________'.date("Y").'թ.</p>
								</td>
								<td width="400" style="border:none">
									<p style="font-size:35px"> Մասնագիտություն - 010400</p>				
									<p style="font-size:38px"> '.$masnagit.' </p>
								</td>
								<td width="190" style="border:none" align="left">
									<p>Որակավորման աստիճանը </p>
									<p>Ուսման տևողությունը </p>
									<p>Կրթության հիմքը </p>
									<p>Ուսուցման ձևը </p>
									<p>Կուրսը </p>
								</td>
								<td width="250" style="border:none">
									<p>մանկավարժության բակալավր, ուսուցիչ </p>
									<p>5 տարի </p>
									<p>Միջնակարգ (լրիվ) ընդհանուր </p>
									<p>Հեռակա </p>
									<p>'.$kurs.' </p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
								
								</td>
								<td style="border:none" width="450">
									<p style="font-size:35px"> 1 ՈՒսումնական գործնթացի ժամանակացույց </p>
								</td>
								<td style="border:none" width="350">
									<p style="font-size:35px"> 2 Ժամանակի բյուջեի ամփոփ տվյալներ (շաբաթներով)</p>
								</td>
							</tr>
							
						</table>
						<br /><br /><br /><br /><br /><br /><br /><br /><br />
						';
						
						$ghasg .= '<table class="table_horiz" cellspacing="0" cellpadding="0" width="897" align="center">
									<thead>
										
										<tr class="tr_number"> 
											<td align="center" width="20">1</td> <td align="center">2</td><td align="center" width="133">3</td><td align="center">4</td>
											<td align="center" >5</td><td align="center" >6</td><td align="center">7</td>
											<td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
											<td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
											<td align="center">18</td>
										</tr>
									</thead>
									<tbody>';
					$top=0; $i=1; $i2=1; $sorting = "";
					if ($db->num_rows($sql1) > 0) {
					
						$kis_shab_1 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 1 
									"); 
					
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td width="133" bgcolor="#999" style="border-bottom:2px solid black;"></td>
											<td colspan="15" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 1-ԻՆ ԿԻՍԱՄՅԱԿ 	</td>
											
									   </tr>';		// '.$row['shabat_qanak'].'				
						
						while($row = $db->assoc($sql1)) {
							//===============
							$str_ambion = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich FROM usplan_ambions
										LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
										WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
												"); 
												if ($db->num_rows($sql) > 0) {	
													while($row1 = $db->assoc($sql)) {
														$str_ambion.= $row1['amb_dasich']." ";
													}
												}
							//==================
									if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting=substr($row['sorting'],1);}
									else {$sorting=$row['sorting'];}

							
							if($ahm_id == 5 && $new_old == 2) {
									$number = 0; $rowspan = 0; $many = 0; $sum_number = 0;
									$nid = $row['id'];
									$numb = $row['numb'];
									$id_for_many = $row['id_for_many'];
									$lr_inf = $row['lr_inf'];
									
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0) {
										$number = 1; $rowspan = 1; $sum_number = 0;
										$sql = "SELECT COUNT(*) FROM us_planner
											WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
											and kisamyak = 1 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."' 
										"; 
										$many = $db->result($sql);
										$many = $many+1;
									}
									
									if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0) {
										$number = 2; $sum_number = 1;
									}
									if($id_for_many >0 || $numb == 4) {
										$sum_number = 1;
									}
									
									if($sum_number == 0) {
											$sum_ynd = $sum_ynd + $row['ust_ynd']; 
											$sum_kredit = $sum_kredit + $row['kreditner']; 
											$sum_shabat_can = $sum_shabat_can + $row['shabat_can'];
											$color = 1;
									}
									
									
									
										
										$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									
										$ghasg .= '<td width="20"  valign="middle">'.$sorting.'</td>'; //  '.($rowspan==1 ? "rowspan='".$many."' " : "").' 
										
										$ghasg .= '<td height="20" valign="middle">'.($str_ambion==100 ? "" : $str_ambion).'</td>
												<td align="left" width="133">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_her_old1'].'</td>';
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_her_old2'].'</td>';
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_2_mij'].'</td>';
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_kashxp'].'</td>';
											$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_hashvetv'].'</td>';
											
										$ghasg .= '	
											<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
											<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
											<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
											<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>
										
											<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>';
											$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['ust_aa_k']==0 ? "" : $row['ust_aa_k']).'</td>';
									
									
										$ghasg .= '	</tr>';
							
							
							}
						}
						
						/*	$ghasg .= '	<tr id=tf_row>
											<td colspan="3" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
											<td colspan="4" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic"></td>
											<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd.'</td>
											<td colspan="13" style="border-bottom:2px solid #000"></td>
										</tr>';
						*/	
								
					}	
						
					$str_ambion2 = "";$sorting2 = ""; $color2 = 0;;
					if ($db->num_rows($sql2) > 0) {
						
						$kis_shab_2 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 2 
									");
						
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="133" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="15" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 2-ՐԴ ԿԻՍԱՄՅԱԿ 	</td>
								   </tr>';		// '.$row['shabat_qanak'].'
					
						while($row = $db->assoc($sql2)) {
							$str_ambion2 = "";
							//===============
							$str_ambion2 = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich from usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$row['id']."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion2.= $row1['amb_dasich']." ";
												}
											}
							//==================
							if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting2=substr($row['sorting'],1);}
							else {$sorting2=$row['sorting'];}

							if($ahm_id == 5 && $new_old == 2) {
								$number2 = 0; $rowspan2 = 0; $many2 = 0; $sum_number2 = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0)
								{
									$number2 = 1; $rowspan2 = 1; $sum_number2 = 0;
									$sql = "SELECT COUNT(*) from us_planner
										WHERE ahm_id = '".$ahm_id."' and  masnagit_id = '".$masnagit_id."' and kurs = '".$kurs."' 
										and kisamyak = 2 and id_for_many = '".$nid."' and lr_inf = '".$lr_inf."'
								"; 
								$many2 = $db->result($sql);
								$many2 = $many2+1;

								}
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0)
								{
									$number2 = 2; $sum_number2 = 1;
								}
								if($id_for_many >0 || $numb == 4)
								{
									$sum_number2 = 1;
								}
								

								if($sum_number2 == 0)
								{
									$color2 = 1;
									$sum_ynd2 = $sum_ynd2 + $row['ust_ynd']; 
									$sum_kredit2 = $sum_kredit2 + $row['kreditner']; 
									$sum_shabat_can2 = $sum_shabat_can2 + $row['shabat_can']; 
								}
								
								
								
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
								
									$ghasg .= '<td width="20" rowspan="'.$many2.'"  valign="middle">'.$sorting2.'</td>';  // '.($rowspan2==1 ? "rowspan='".$many2."' " : "").' 
									 
									$ghasg .= '<td height="20" valign="middle">'.($str_ambion2==100 ? "" : $str_ambion2).'</td>
											<td align="left" width="133">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_her_old1'].'</td>';
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_her_old2'].'</td>';
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_2_mij'].'</td>';
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_kashxp'].'</td>';
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_hashvetv'].'</td>'; 
								
									$ghasg .= '	
											<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>
											<td valign="middle"></td>';
											
									$ghasg .= '	
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_lab']==0 ? "" : $row['ust_lab']).'</td>
										<td valign="middle">'.($row['ust_anhatakan']==0 ? "" : $row['ust_anhatakan']).'</td>';
										$ghasg .= '	<td rowspan="'.$many2.'"  valign="middle">'.($row['ust_aa_k']==0 ? "" : $row['ust_aa_k']).'</td>';
								
								
									$ghasg .= '	</tr>';
								
							}
							
						
								////////////
						}
						
					/*	$ghasg .= '	<tr id=tf_row>
							<td colspan="3" style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
							<td colspan="11" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd2.'</td>
							<td colspan="6" style="border-bottom:border-bottom:2px solid #000"></td>
						</tr>'; 
					*/	
					}
					
			$ghasg .= ' </tbody>';
			$ghasg .= '</table>';
						
			
			$pdf->writeHTML($ghasg, true, false, true, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
	}
	
	
	
	
	
	public function action_print_usplan_mag() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		//$this->lib->tcpdf;
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf5.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
		
	
			// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 22);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table_us_mag.jpg', 15, 82, 270, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
		$new_old = substr($sql, -2); 
		$kurs = substr($sql, -4, 2);
		$ahm_id = substr($sql, -6, 2);
		$masnagit_id = substr($sql, -8, 2);
		
		if($ahm_id == 2) {
			$usucman_dzev = 'Առկա Մագիստրատուրա';
		} elseif($ahm_id == 6) {
			$usucman_dzev = 'Հեռակա Մագիստրատուրա'; 
		}
		
		$sql = substr($sql, 0, -8);
		
		$masnagit = $this->lib->mysql->result("SELECT masnagitutiun  FROM masnagitutiunner WHERE  id = '".$db->escape($masnagit_id)."' ");
		$ahm = $this->lib->mysql->result("SELECT usucman_dzev_name FROM usucman_dzev WHERE  id = '".$db->escape($ahm_id)."' ");
		
		$sql1 = $db->query($sql);//echo $sql1_text;
		$sql2 = $db->query("SELECT us_planner.*, ambions.amb_dasich, ararkaner.ararka, masnagitutiunner.masnagitutiun,
									usucman_dzev.usucman_dzev_name FROM us_planner 
			
								LEFT JOIN ambions ON us_planner.ambion_id =ambions.id
								LEFT JOIN ararkaner ON us_planner.ararka_id =ararkaner.id
								LEFT JOIN masnagitutiunner ON us_planner.masnagit_id = masnagitutiunner.id
								LEFT JOIN usucman_dzev ON us_planner.ahm_id = usucman_dzev.id
								WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
								and new_old = '".$db->escape($new_old)."' and kisamyak = 2
								ORDER BY sorting,id
					"); 
				$sum_shabat_can = $sum_kredit = $sum_ynd = 0; $sum_shabat_can2 = $sum_kredit2 = $sum_ynd2 = 0;
				$color = 0;
				
						$ghasg = '';
						
						$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						
						<table align="center" >
							<tr>
								<td style="border:none">
									<p style="font-size:large">ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ <br />
											ՈՒՍՈՒՄՆԱԿԱՆ ՊԼԱՆ</p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
									<p>Հաստատում եմ</p>
									<p>___________________</p>
									<p>"___" ___________'.date("Y").'թ.</p>
								</td>
								<td width="400" style="border:none">
									<p style="font-size:35px"> Մասնագիտություն - 010400</p>				
									<p style="font-size:38px"> '.$masnagit.' </p>
								</td>
								<td width="190" style="border:none" align="left">
									<p>Որակավորման աստիճանը </p>
									<p>Ուսման տևողությունը </p>
									<p>Կրթության հիմքը </p>
									<p>Ուսուցման ձևը </p>
									<p>Կուրսը </p>
								</td>
								<td width="250" style="border:none">
									<p>մանկավարժության մագիստրոս </p>
									<p>2 տարի </p>
									<p>Բակալավր </p>
									<p>'.$usucman_dzev.'</p>
									<p>'.$kurs.' </p>
								</td>
							</tr>
							<tr>
								<td width="150" style="border:none">
								
								</td>
								<td style="border:none" width="450">
									<p style="font-size:35px"> 1 ՈՒսումնական գործնթացի ժամանակացույց </p>
								</td>
								<td style="border:none" width="350">
									<p style="font-size:35px"> 2 Ժամանակի բյուջեի ամփոփ տվյալներ (շաբաթներով)</p>
								</td>
							</tr>
							
						</table>
						<br /><br /><br /><br /><br /><br /><br /><br /><br />
						'; 
						
						$ghasg .= '<table class="table_horiz" cellspacing="0" cellpadding="0" width="880" align="center">
										<tr class="tr_number"> 
											<td align="center" width="20">1</td> <td align="center">2</td><td align="center" width="130">3</td><td align="center">4</td>
											<td align="center" >5</td><td align="center" >6</td><td align="center">7</td>
											<td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
											<td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
											<td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
											<td align="center">23</td><td align="center">24</td>
										</tr>
									<tbody>';
					$top=0; $i=1; $i2=1; $sorting = "";
					if ($db->num_rows($sql1) > 0) {
					
						$kis_shab_1 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 1 
									"); 
					
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="21" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 1-ԻՆ ԿԻՍԱՄՅԱԿ - '.$kis_shab_1.' 	</td>
										
								   </tr>';		// '.$row['shabat_qanak'].'				
						
						while($row = $db->assoc($sql1)) {
						//===============
						$str_ambion = "";
						$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich FROM usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion.= $row1['amb_dasich']." ";
												}
											}
						//==================
								if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting=substr($row['sorting'],1);}
								else {$sorting=$row['sorting'];}
								$sorting =  (substr($sorting,1,1)!='.' ? $sorting : (strlen($sorting)>2 ? $sorting : ""));


						
							if($ahm_id == 2 || $ahm_id == 6) {
								$number = 0; $rowspan = 0; $many = 0; $sum_number = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0) {
									$number = 1; $rowspan = 1; $sum_number = 0;
									$sql = "SELECT COUNT(*) FROM us_planner
										WHERE ahm_id = '".$ahm_id."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
										and kisamyak = 1 and id_for_many = '".$db->escape($nid)."' and lr_inf = '".$db->escape($lr_inf)."' 
									"; 
									$many = $db->result($sql);
									$many = $many+1;
									//echo $many;
								}
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0) {
									$number = 2; $sum_number = 1;
								}
								if($id_for_many >0 || $numb == 4) {
									$sum_number = 1;
								}
								
								if($sum_number == 0) {
										$sum_ynd = $sum_ynd + $row['ust_ynd']; 
										$sum_kredit = $sum_kredit + $row['kreditner']; 
										$sum_shabat_can = $sum_shabat_can + $row['shabat_can'];
										$color = 1;
								}
								
								
									
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number !=2) {
									$ghasg .= '<td width="20" rowspan="'.$many.'" valign="middle">'.$sorting.'</td>'; // '.($rowspan==1 ? "rowspan='".$many."' " : "") .'
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion==100 ? "" : $str_ambion).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'"  valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_test'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_esse'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_portfolio'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_prezentacia'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_sashx'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_hashvetv'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_ampop_qnn'].'</td>';
									} if($number !=2 ) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.$row['gm_mag_atest'].'</td>';
									}
									if($number !=2) {
										$ghasg .= '<td rowspan="'.$many.'" valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>
									
										<td valign="middle"></td>
											<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>';
									if($number !=2) {
										$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
									if($number !=2) {
										$ghasg .= '	<td rowspan="'.$many.'" valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
									}
								
									$ghasg .= '	</tr>';
									
								
							}
						
						
						}
						
						$ghasg .= '	<tr id=tf_row>
										<td colspan="3" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
										<td colspan="9" style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic"></td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd.'</td>
										<td colspan="9" style="border-bottom:2px solid #000"></td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit.'</td>
										<td style="border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can.'</td>
									</tr>';
						
					}		
						
						
					$str_ambion2 = "";$sorting2 = ""; $color2 = 0;;
					if ($db->num_rows($sql2) > 0) {
						
						$kis_shab_2 = $db->result("SELECT shabat_qanak FROM us_planner
									 WHERE ahm_id = '".$db->escape($ahm_id)."' and  masnagit_id = '".$db->escape($masnagit_id)."' and kurs = '".$db->escape($kurs)."' 
									and new_old = '".$db->escape($new_old)."' and kisamyak = 2 
									");
						
						$ghasg .= ' <tr id=tf_row >
										<td width="20" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td width="130" bgcolor="#999" style="border-bottom:2px solid black;"></td>
										<td colspan="21" style="border-bottom:2px solid black; font-size:35px; font-weight:600" align="left" bgcolor="#999">&nbsp;&nbsp;&nbsp; 2-ՐԴ ԿԻՍԱՄՅԱԿ - '.$kis_shab_2.' 	</td>
								   </tr>';		// '.$row['shabat_qanak'].'
					
						while($row = $db->assoc($sql2)) {
							$str_ambion2 = "";
							//===============
							$str_ambion2 = "";
							$sql = $db->query("SELECT usplan_ambions.*, ambions.amb_dasich from usplan_ambions
									LEFT JOIN ambions ON usplan_ambions.ambion_id = ambions.id
									WHERE usplan_ambions.usplan_id = '".$db->escape($row['id'])."'
											"); 
											if ($db->num_rows($sql) > 0) {	
												while($row1 = $db->assoc($sql)) {
													$str_ambion2.= $row1['amb_dasich']." ";
												}
											}
							//==================
							if(substr($row['sorting'],0,1)==9 && strlen($row['sorting'])>1){$sorting2=substr($row['sorting'],1);}
							else {$sorting2=$row['sorting'];}
							$sorting2 =  (substr($sorting2,1,1)!='.' ? $sorting2 : (strlen($sorting2)>2 ? $sorting2 : ""));


							if($ahm_id == 2 || $ahm_id == 6) {
								$number2 = 0; $rowspan2 = 0; $many2 = 0; $sum_number2 = 0;
								$nid = $row['id'];
								$numb = $row['numb'];
								$id_for_many = $row['id_for_many'];
								$lr_inf = $row['lr_inf'];
								
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many == 0)
								{
									$number2 = 1; $rowspan2 = 1; $sum_number2 = 0;
									$sql = "SELECT COUNT(*) from us_planner
										WHERE ahm_id = '".$ahm_id."' and  masnagit_id = '".$masnagit_id."' and kurs = '".$kurs."' 
										and kisamyak = 2 and id_for_many = '".$nid."' and lr_inf = '".$lr_inf."'
								"; 
								$many2 = $db->result($sql);
								$many2 = $many2+1;

								}
								if(($numb == 1 || $numb == 2 || $numb == 4) && $id_for_many >0)
								{
									$number2 = 2; $sum_number2 = 1;
								}
								if($id_for_many >0 || $numb == 4)
								{
									$sum_number2 = 1;
								}
								

								if($sum_number2 == 0)
								{
									$color2 = 1;
									$sum_ynd2 = $sum_ynd2 + $row['ust_ynd']; 
									$sum_kredit2 = $sum_kredit2 + $row['kreditner']; 
									$sum_shabat_can2 = $sum_shabat_can2 + $row['shabat_can']; 
								}
								
								
								
								
								
									$ghasg .= '<tr id="tf_row" class="tr_style" align="center" >';
									if($number2 !=2 ) {
									$ghasg .= '<td width="20" rowspan="'.$many2.'"  valign="middle">'.$sorting2.'</td>'; //  '.($rowspan2==1 ? "rowspan='".$many2."' " : "").'
									 } 
									$ghasg .= '<td height="25" valign="middle">'.($str_ambion2==100 ? "" : $str_ambion2).'</td>
											<td align="left" width="130">'.$row['ararka'].($row['m_no']==0 ? "" : "(մ)").($row['sh_qanak_praktika']==0 ? "" : "(մ)").'</td>';

									if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'" valign="middle">'.$row['gm_qnnutyun'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_test'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_esse'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_portfolio'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_prezentacia'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_sashx'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_hashvetv'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_ampop_qnn'].'</td>';
									} if($number2 !=2 ) {
										$ghasg .= '<td rowspan="'.$many2.'"  valign="middle">'.$row['gm_mag_atest'].'</td>';
									}
									//if($number !=2) {
									$ghasg .= '<td valign="middle"></td>';
									//}
									$ghasg .= '	<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>
										<td valign="middle"></td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'"  valign="middle">'.($row['ust_ynd']==0 ? "" : $row['ust_ynd']).'</td>';
									}
									$ghasg .= '	<td valign="middle">'.($row['ust_lsaran']==0 ? "" : $row['ust_lsaran']).'</td>
										<td valign="middle">'.($row['ust_das']==0 ? "" : $row['ust_das']).'</td>
										<td valign="middle">'.($row['ust_gorc']==0 ? "" : $row['ust_gorc']).'</td>
										<td valign="middle">'.($row['ust_inqnuruyn']==0 ? "" : $row['ust_inqnuruyn']).'</td>';
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'"  valign="middle">'.($row['kreditner']==0 ? "" : $row['kreditner']).'</td>';
									}
									if($number2 !=2) {
										$ghasg .= '	<td rowspan="'.$many2.'"  valign="middle">'.($row['shabat_can']==0 ? "" : $row['shabat_can']).'</td>';
									}
								
									$ghasg .= '	</tr>';
								
							}
							
						
								////////////
						}
						
					$ghasg .= '	<tr id=tf_row>
							<td colspan="3" style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic" align="right">ԸՆԴԱՄԵՆԸ</td>
							<td colspan="14" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_ynd2.'</td>
							<td colspan="4" style="border-bottom:border-bottom:2px solid #000"></td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_kredit2.'</td>
							<td style="border-bottom:border-bottom:2px solid #000; font-size:35px; font-weight:600; font-style:italic">'.$sum_shabat_can2.'</td>
						</tr>';
						
					}  
					
			$ghasg .= ' </tbody>';
			$ghasg .= '</table>';
			
			//echo $ghasg;
			
			$pdf->writeHTML($ghasg, true, false, true, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
	}
	
	
	
	
	
	public function action_print_caval() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table.jpg', 15, 49, 273, 35, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			
			
		$kurs = substr($sql, -2); 
		$ahm_id = substr($sql, -4, 3);
		$ambion_id = substr($sql, -7, 3);
		$row_hight = substr($sql, -10, 3);
		
		$sql = substr($sql, 0, -10);
		$ambion = $db->result('select ambion from ambions where id = "'.$db->escape($ambion_id).'"');
		$fakultet = $db->result('select fakultets.fakultet from fakultets, ambions where ambions.id = "'.$db->escape($ambion_id).'" and fakultets.id = ambions.fakultet_id');
		
		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			
			
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:32px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div class="head-text"  style="text-align:center" width="500">
					
				</div>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="848" align="center">	
					<thead>
						<tr class="tr_number"> 
						 <td align="center" width="15">1</td> <td align="center" width="80">2</td><td align="center" width="40">3</td><td align="center" width="70">4</td>
						 <td align="center" width="25">5</td><td align="center" width="15">6</td><td align="center" width="15">7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
						 <td align="center">33</td><td align="center">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
						 <td  align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
						 </tr>
					</thead>
					';
					
					$i=1;
					while($row_ar = $db->assoc($result)) {
						//echo ("caval_real");echo ($sql_caval);echo ($sql_c);
						$sql_kisamyak1 = "SELECT tbl.*,ararkaner.ararka,fakultets.dasich,usucman_dzev.usucman_dzev_name FROM 
									(SELECT * FROM caval_real WHERE ambion_id='".$db->escape($ambion_id)."' 
										 

										 and	 ahm_id='".$db->escape($ahm_id)."' 										
										and kurs='".$db->escape($kurs)."' 
										and ararka_id='".$db->escape($row_ar['ararka_id'])."' 
										 and facultet_id='".$db->escape($row_ar['facultet_id'])."'
										 and masnagit_id='".$db->escape($row_ar['masnagit_id'])."'
										 and m_no='".$db->escape($row_ar['m_no'])."'
										ORDER BY id)  tbl
										   
									 LEFT JOIN ararkaner ON tbl.ararka_id =ararkaner.id
									 LEFT JOIN usucman_dzev  ON tbl.ahm_id =usucman_dzev.id
									 LEFT JOIN fakultets ON tbl.facultet_id =fakultets.id
									 WHERE kisamyak=1
							";
							// echo "<br />";
						$row_kisamyak1 = $db->fetch_assoc($sql_kisamyak1);
						//echo "kk";if( $row_kisamyak1>0){echo "aa";}else {echo "bb";}
						//echo "kisamyak1";echo $sql_kisamyak1 ;
						///////////////////
						$sql_kisamyak2 = "SELECT tbl.*,ararkaner.ararka,fakultets.dasich,usucman_dzev.usucman_dzev_name FROM 
									(SELECT * FROM caval_real WHERE ambion_id='".$db->escape($ambion_id)."' 
										 
										 and	 ahm_id='".$db->escape($ahm_id)."' 										
										and kurs='".$db->escape($kurs)."' 
										and ararka_id='".$db->escape($row_ar['ararka_id'])."' 
										 and facultet_id='".$db->escape($row_ar['facultet_id'])."'
										  and masnagit_id='".$db->escape($row_ar['masnagit_id'])."'
										 and m_no='".$db->escape($row_ar['m_no'])."'

										ORDER BY id)  tbl
										   
									 LEFT JOIN ararkaner ON tbl.ararka_id =ararkaner.id
									 LEFT JOIN usucman_dzev  ON tbl.ahm_id =usucman_dzev.id
									 LEFT JOIN fakultets ON tbl.facultet_id =fakultets.id
									 WHERE kisamyak=2
						";
						$row_kisamyak2 = $db->fetch_assoc($sql_kisamyak2);
						
						$m_no_new = 0; $m_no_new2 = 0;
						$sh_praktika = $row_kisamyak1['sh_qanak_praktika'];
						$sh_praktika2 = $row_kisamyak2['sh_qanak_praktika'];
						
						switch ($row_kisamyak1['m_no'])
						{
							case 1:
							$m_no_new = "մ";
							  break;
							case 2:
							$m_no_new = "մթ";
							  break;
							case 3:
							 $m_no_new = "հգ";
							  break;
							case 4:
							  $m_no_new = "մկ";
							  break;
							case 5:
							 $m_no_new ="պղ";
							  break;
							case 6:
							 $m_no_new ="ճ";
							  break;

							default:
							  $m_no_new = "";
						}
						switch ($row_kisamyak2['m_no'])
						{
							case 1:
							$m_no_new2 = "մ";
							  break;
							case 2:
							$m_no_new2 = "մթ";
							  break;
							case 3:
							 $m_no_new2 = "հգ";
							  break;
							case 4:
							  $m_no_new2 = "մկ";
							  break;
							case 5:
							 $m_no_new2 ="պղ";
							  break;
							case 6:
							 $m_no_new2 ="ճ";
							  break;

							default:
							  $m_no_new2 = "";
						}
						
						//$i=1;
						if( $row_kisamyak1) {
							if($row_kisamyak2) {
								$ghasg .= ' <tr >';
								$ghasg .= ' <td rowspan="2" width="15" height="'.$row_hight.'">'.$i.'</td>';
								$ghasg .= ' <td style="font-size:32px" rowspan="2" align="left" width="80" >'.$row_kisamyak1['ararka']." ".($m_no_new=="" ? "" : "(").$m_no_new.($m_no_new==""  ?  "" : ")").($sh_praktika==0 ? "" : "(".$sh_praktika."շ.)").'</td>';
								$ghasg .= ' <td rowspan="2" width="40" >'.$row_kisamyak1['dasich'].'</td>';
								$ghasg .= ' <td rowspan="2" width="70" >'.$row_kisamyak1['masnagit_id'].'</td>';
								$ghasg .= ' <td rowspan="2" width="25" >'.$row_kisamyak1['usucman_dzev_name'].'</td>';
								$ghasg .= ' <td rowspan="2" width="15" >'.$row_kisamyak1['kurs'].'</td>';
								$ghasg .= ' <td width="15" height="'.$row_hight_part = $row_hight/2 .'">'.$row_kisamyak1['kisamyak'].'</td>
								<td >'.($row_kisamyak1['usanox']==0 ? "" : $row_kisamyak1['usanox']).'</td>
								<td >'.($row_kisamyak1['hosq']==0 ? "" : $row_kisamyak1['hosq']).'</td>
								<td >'.($row_kisamyak1['xumb']==0 ? "" : $row_kisamyak1['xumb']).'</td>
								<td >'.($row_kisamyak1['entaxumb']==0 ? "" : $row_kisamyak1['entaxumb']).'</td>
											
								<td >'.($row_kisamyak1['das_up']==0 ? "" : $row_kisamyak1['das_up']).'</td>
								<td >'.($row_kisamyak1['das_ynd']==0 ? "" : $row_kisamyak1['das_ynd']) .'</td>
								<td >'.($row_kisamyak1['gorc_up']==0 ? "" : $row_kisamyak1['gorc_up']) .'</td>
								<td >'.($row_kisamyak1['gorc_ynd']==0 ? "" : $row_kisamyak1['gorc_ynd']) .'</td>
								<td >'.($row_kisamyak1['lab_up']==0 ? "" : $row_kisamyak1['lab_up']).'</td>
								<td >'.($row_kisamyak1['lab_ynd']==0 ? "" : $row_kisamyak1['lab_ynd']).'</td>
								
								<td >'.($row_kisamyak1['anhatakan']==0 ? "" : $row_kisamyak1['anhatakan']) .'</td>
								<td >'.($row_kisamyak1['inqnuruyn']==0 ? "" : $row_kisamyak1['inqnuruyn']) .'</td>
								<td >'.($row_kisamyak1['yntacik_st']==0 ? "" : $row_kisamyak1['yntacik_st']) .'</td>
								<td >'.($row_kisamyak1['stugarq']==0 ? "" : $row_kisamyak1['stugarq']) .'</td>
								<td >'.($row_kisamyak1['konsultacia']==0 ? "" : $row_kisamyak1['konsultacia']) .'</td>
								<td >'.($row_kisamyak1['aknarkayin']==0 ? "" : $row_kisamyak1['aknarkayin']) .'</td>
								<td >'.($row_kisamyak1['qnnutyun_kis']==0 ? "" : $row_kisamyak1['qnnutyun_kis']) .'</td>
								<td >'.($row_kisamyak1['qnnutyun_pet']==0 ? "" : $row_kisamyak1['qnnutyun_pet']) .'</td>
								
								<td >'.($row_kisamyak1['ka_xek']==0 ? "" : $row_kisamyak1['ka_xek']) .'</td>
								<td >'.($row_kisamyak1['kap_andamakc']==0 ? "" : $row_kisamyak1['kap_andamakc']).'</td>
								
								<td >'.($row_kisamyak1['praktika_us']==0 ? "" : $row_kisamyak1['praktika_us']).'</td>
								<td >'.($row_kisamyak1['praktika_mank']==0 ? "" : $row_kisamyak1['praktika_mank']).'</td>
								<td >'.($row_kisamyak1['praktika_hetaz']==0 ? "" : $row_kisamyak1['praktika_hetaz']).'</td>
								
								<td >'.($row_kisamyak1['avart_ashx']==0 ? "" : $row_kisamyak1['avart_ashx']).'</td>
								<td >'.($row_kisamyak1['aa_graxos']==0 ? "" : $row_kisamyak1['aa_graxos']).'</td>
								
								<td >'.($row_kisamyak1['mt_xek']==0 ? "" : $row_kisamyak1['mt_xek']).'</td>
								<td >'.($row_kisamyak1['mt_pashtpan']==0 ? "" : $row_kisamyak1['mt_pashtpan']).'</td>
								
								<td >'.($row_kisamyak1['ha_xek']==0 ? "" : $row_kisamyak1['ha_xek']).'</td>
								<td >'.($row_kisamyak1['haycord_xek']==0 ? "" : $row_kisamyak1['haycord_xek']).'</td>
								
								<td >'.($row_kisamyak1['aspirant_xek']==0 ? "" : $row_kisamyak1['aspirant_xek']).'</td>
								<td >'.($row_kisamyak1['ga_stugum']==0 ? "" : $row_kisamyak1['ga_stugum']).'</td>

								<td >'.($row_kisamyak1['empty']==0 ? "" : $row_kisamyak1['empty']).'</td>

								<td >'.($row_kisamyak1['dasalsum']==0 ? "" : $row_kisamyak1['dasalsum']).'</td>
								
								<td >'.($row_kisamyak1['1_2_kis']==0 ? "" : $row_kisamyak1['1_2_kis']).'</td>
								<td rowspan="2" >'.(($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])==0 ? "" : ($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])).'</td>	
								';		
								$ghasg .= ' </tr>';
							
								$ghasg .= ' <tr>';
								
								$ghasg .= ' <td height="'.$row_hight_part = $row_hight/2 .'">'.$row_kisamyak2['kisamyak'].'</td>
								<td >'.($row_kisamyak2['usanox']==0 ? "" : $row_kisamyak2['usanox']).'</td>
								<td >'.($row_kisamyak2['hosq']==0 ? "" : $row_kisamyak2['hosq']).'</td>
								<td >'.($row_kisamyak2['xumb']==0 ? "" : $row_kisamyak2['xumb']).'</td>
								<td >'.($row_kisamyak2['entaxumb']==0 ? "" : $row_kisamyak2['entaxumb']).'</td>
											
								<td >'.($row_kisamyak2['das_up']==0 ? "" : $row_kisamyak2['das_up']).'</td>
								<td >'.($row_kisamyak2['das_ynd']==0 ? "" : $row_kisamyak2['das_ynd']) .'</td>
								<td >'.($row_kisamyak2['gorc_up']==0 ? "" : $row_kisamyak2['gorc_up']) .'</td>
								<td >'.($row_kisamyak2['gorc_ynd']==0 ? "" : $row_kisamyak2['gorc_ynd']) .'</td>
								<td >'.($row_kisamyak2['lab_up']==0 ? "" : $row_kisamyak2['lab_up']).'</td>
								<td >'.($row_kisamyak2['lab_ynd']==0 ? "" : $row_kisamyak2['lab_ynd']).'</td>
								
								<td >'.($row_kisamyak2['anhatakan']==0 ? "" : $row_kisamyak2['anhatakan']) .'</td>
								<td >'.($row_kisamyak2['inqnuruyn']==0 ? "" : $row_kisamyak2['inqnuruyn']) .'</td>
								<td >'.($row_kisamyak2['yntacik_st']==0 ? "" : $row_kisamyak2['yntacik_st']) .'</td>
								<td >'.($row_kisamyak2['stugarq']==0 ? "" : $row_kisamyak2['stugarq']) .'</td>
								<td >'.($row_kisamyak2['konsultacia']==0 ? "" : $row_kisamyak2['konsultacia']) .'</td>
								<td >'.($row_kisamyak2['aknarkayin']==0 ? "" : $row_kisamyak2['aknarkayin']) .'</td>
								<td >'.($row_kisamyak2['qnnutyun_kis']==0 ? "" : $row_kisamyak2['qnnutyun_kis']) .'</td>
								<td >'.($row_kisamyak2['qnnutyun_pet']==0 ? "" : $row_kisamyak2['qnnutyun_pet']) .'</td>
								
								<td >'.($row_kisamyak2['ka_xek']==0 ? "" : $row_kisamyak2['ka_xek']) .'</td>
								<td >'.($row_kisamyak2['kap_andamakc']==0 ? "" : $row_kisamyak2['kap_andamakc']).'</td>
								
								<td >'.($row_kisamyak2['praktika_us']==0 ? "" : $row_kisamyak2['praktika_us']).'</td>
								<td >'.($row_kisamyak2['praktika_mank']==0 ? "" : $row_kisamyak2['praktika_mank']).'</td>
								<td >'.($row_kisamyak2['praktika_hetaz']==0 ? "" : $row_kisamyak2['praktika_hetaz']).'</td>
								
								<td >'.($row_kisamyak2['avart_ashx']==0 ? "" : $row_kisamyak2['avart_ashx']).'</td>
								<td >'.($row_kisamyak2['aa_graxos']==0 ? "" : $row_kisamyak2['aa_graxos']).'</td>
								
								<td >'.($row_kisamyak2['mt_xek']==0 ? "" : $row_kisamyak2['mt_xek']).'</td>
								<td >'.($row_kisamyak2['mt_pashtpan']==0 ? "" : $row_kisamyak2['mt_pashtpan']).'</td>
								
								<td >'.($row_kisamyak2['ha_xek']==0 ? "" : $row_kisamyak2['ha_xek']).'</td>
								<td >'.($row_kisamyak2['haycord_xek']==0 ? "" : $row_kisamyak2['haycord_xek']).'</td>
								
								<td >'.($row_kisamyak2['aspirant_xek']==0 ? "" : $row_kisamyak2['aspirant_xek']).'</td>
								<td >'.($row_kisamyak2['ga_stugum']==0 ? "" : $row_kisamyak2['ga_stugum']).'</td>

								<td >'.($row_kisamyak2['empty']==0 ? "" : $row_kisamyak2['empty']).'</td>

								<td >'.($row_kisamyak2['dasalsum']==0 ? "" : $row_kisamyak2['dasalsum']).'</td>
								
								<td >'.($row_kisamyak2['1_2_kis']==0 ? "" : $row_kisamyak2['1_2_kis']).'</td>
									
								';		
								$ghasg .= ' </tr>';
							} else {
								$ghasg .= ' <tr >';
								$ghasg .= ' <td rowspan="2" width="15" height="'.$row_hight.'">'.$i.'</td>';
								$ghasg .= ' <td style="font-size:32px" rowspan="2" align="left" width="80" >'.$row_kisamyak1['ararka']." ".($m_no_new=="" ? "" : "(").$m_no_new.($m_no_new==""  ?  "" : ")").($sh_praktika==0 ? "" : "(".$sh_praktika."շ.)").'</td>';
								$ghasg .= ' <td rowspan="2" width="40" >'.$row_kisamyak1['dasich'].'</td>';
								$ghasg .= ' <td rowspan="2" width="70" >'.$row_kisamyak1['masnagit_id'].'</td>';
								$ghasg .= ' <td rowspan="2" width="25" >'.$row_kisamyak1['usucman_dzev_name'].'</td>';
								$ghasg .= ' <td rowspan="2" width="15" >'.$row_kisamyak1['kurs'].'</td>';
								$ghasg .= ' <td width="15" height="'.$row_hight_part = $row_hight/2 .'">'.$row_kisamyak1['kisamyak'].'</td>
								<td >'.($row_kisamyak1['usanox']==0 ? "" : $row_kisamyak1['usanox']).'</td>
								<td >'.($row_kisamyak1['hosq']==0 ? "" : $row_kisamyak1['hosq']).'</td>
								<td >'.($row_kisamyak1['xumb']==0 ? "" : $row_kisamyak1['xumb']).'</td>
								<td >'.($row_kisamyak1['entaxumb']==0 ? "" : $row_kisamyak1['entaxumb']).'</td>
											
								<td >'.($row_kisamyak1['das_up']==0 ? "" : $row_kisamyak1['das_up']).'</td>
								<td >'.($row_kisamyak1['das_ynd']==0 ? "" : $row_kisamyak1['das_ynd']) .'</td>
								<td >'.($row_kisamyak1['gorc_up']==0 ? "" : $row_kisamyak1['gorc_up']) .'</td>
								<td >'.($row_kisamyak1['gorc_ynd']==0 ? "" : $row_kisamyak1['gorc_ynd']) .'</td>
								<td >'.($row_kisamyak1['lab_up']==0 ? "" : $row_kisamyak1['lab_up']).'</td>
								<td >'.($row_kisamyak1['lab_ynd']==0 ? "" : $row_kisamyak1['lab_ynd']).'</td>
								
								<td >'.($row_kisamyak1['anhatakan']==0 ? "" : $row_kisamyak1['anhatakan']) .'</td>
								<td >'.($row_kisamyak1['inqnuruyn']==0 ? "" : $row_kisamyak1['inqnuruyn']) .'</td>
								<td >'.($row_kisamyak1['yntacik_st']==0 ? "" : $row_kisamyak1['yntacik_st']) .'</td>
								<td >'.($row_kisamyak1['stugarq']==0 ? "" : $row_kisamyak1['stugarq']) .'</td>
								<td >'.($row_kisamyak1['konsultacia']==0 ? "" : $row_kisamyak1['konsultacia']) .'</td>
								<td >'.($row_kisamyak1['aknarkayin']==0 ? "" : $row_kisamyak1['aknarkayin']) .'</td>
								<td >'.($row_kisamyak1['qnnutyun_kis']==0 ? "" : $row_kisamyak1['qnnutyun_kis']) .'</td>
								<td >'.($row_kisamyak1['qnnutyun_pet']==0 ? "" : $row_kisamyak1['qnnutyun_pet']) .'</td>
								
								<td >'.($row_kisamyak1['ka_xek']==0 ? "" : $row_kisamyak1['ka_xek']) .'</td>
								<td >'.($row_kisamyak1['kap_andamakc']==0 ? "" : $row_kisamyak1['kap_andamakc']).'</td>
								
								<td >'.($row_kisamyak1['praktika_us']==0 ? "" : $row_kisamyak1['praktika_us']).'</td>
								<td >'.($row_kisamyak1['praktika_mank']==0 ? "" : $row_kisamyak1['praktika_mank']).'</td>
								<td >'.($row_kisamyak1['praktika_hetaz']==0 ? "" : $row_kisamyak1['praktika_hetaz']).'</td>
								
								<td >'.($row_kisamyak1['avart_ashx']==0 ? "" : $row_kisamyak1['avart_ashx']).'</td>
								<td >'.($row_kisamyak1['aa_graxos']==0 ? "" : $row_kisamyak1['aa_graxos']).'</td>
								
								<td >'.($row_kisamyak1['mt_xek']==0 ? "" : $row_kisamyak1['mt_xek']).'</td>
								<td >'.($row_kisamyak1['mt_pashtpan']==0 ? "" : $row_kisamyak1['mt_pashtpan']).'</td>
								
								<td >'.($row_kisamyak1['ha_xek']==0 ? "" : $row_kisamyak1['ha_xek']).'</td>
								<td >'.($row_kisamyak1['haycord_xek']==0 ? "" : $row_kisamyak1['haycord_xek']).'</td>
								
								<td >'.($row_kisamyak1['aspirant_xek']==0 ? "" : $row_kisamyak1['aspirant_xek']).'</td>
								<td >'.($row_kisamyak1['ga_stugum']==0 ? "" : $row_kisamyak1['ga_stugum']).'</td>

								<td >'.($row_kisamyak1['empty']==0 ? "" : $row_kisamyak1['empty']).'</td>

								<td >'.($row_kisamyak1['dasalsum']==0 ? "" : $row_kisamyak1['dasalsum']).'</td>
								
								<td >'.($row_kisamyak1['1_2_kis']==0 ? "" : $row_kisamyak1['1_2_kis']).'</td>
								<td rowspan="2" >'.(($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])==0 ? "" : ($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])).'</td>	
								';		
								$ghasg .= ' </tr>';
								
								
								$ghasg .= ' <tr>';
								$ghasg .= ' <td width="15" height="'.$row_hight_part = $row_hight/2 .'">2</td>
								<td ></td>
								<td ></td>
								<td ></td>
								<td ></td>
											
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
									
								';		
								$ghasg .= ' </tr>';
							
							}
						} else {
						
							$ghasg .= ' <tr>';
							$ghasg .= ' <td rowspan="2" width="15" height="'.$row_hight .'">'.$i.'</td>';
							$ghasg .= ' <td style="font-size:32px" rowspan="2" align="left" width="80" >'.$row_kisamyak2['ararka']." ".($m_no_new2=="" ? "" : "(").$m_no_new2.($m_no_new2=="" ? "" : ")").($sh_praktika2==0 ? "" : "(".$sh_praktika2."շ.)").'</td>';
							$ghasg .= ' <td rowspan="2" width="40" >'.$row_kisamyak2['dasich'].'</td>';
							$ghasg .= ' <td rowspan="2" width="70" >'.$row_kisamyak2['masnagit_id'].'</td>';
							$ghasg .= ' <td rowspan="2" width="25" >'.$row_kisamyak2['usucman_dzev_name'].'</td>';
							$ghasg .= ' <td rowspan="2" width="15" >'.$row_kisamyak2['kurs'].'</td>';
							$ghasg .= ' <td width="15" height="'.$row_hight_part = $row_hight/2 .'">1</td>
								<td ></td>
								<td ></td>
								<td ></td>
								<td ></td>
											
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td ></td>
								
								<td ></td>
								
								<td ></td>
								<td ></td>

								<td ></td>
								
								<td ></td>
								<td rowspan="2" >'.(($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])==0 ? "" : ($row_kisamyak1['1_2_kis'] + $row_kisamyak2['1_2_kis'])).'</td>
							';		
							$ghasg .= ' </tr>';
							
							$ghasg .= ' <tr >';
							$ghasg .= ' <td width="15" height="'.$row_hight_part = $row_hight/2 .'">2</td>
							<td >'.($row_kisamyak2['usanox']==0 ? "" : $row_kisamyak2['usanox']).'</td>
							<td >'.($row_kisamyak2['hosq']==0 ? "" : $row_kisamyak2['hosq']).'</td>
							<td >'.($row_kisamyak2['xumb']==0 ? "" : $row_kisamyak2['xumb']).'</td>
							<td >'.($row_kisamyak2['entaxumb']==0 ? "" : $row_kisamyak2['entaxumb']).'</td>
										
							<td >'.($row_kisamyak2['das_up']==0 ? "" : $row_kisamyak2['das_up']).'</td>
							<td >'.($row_kisamyak2['das_ynd']==0 ? "" : $row_kisamyak2['das_ynd']) .'</td>
							<td >'.($row_kisamyak2['gorc_up']==0 ? "" : $row_kisamyak2['gorc_up']) .'</td>
							<td >'.($row_kisamyak2['gorc_ynd']==0 ? "" : $row_kisamyak2['gorc_ynd']) .'</td>
							<td >'.($row_kisamyak2['lab_up']==0 ? "" : $row_kisamyak2['lab_up']).'</td>
							<td >'.($row_kisamyak2['lab_ynd']==0 ? "" : $row_kisamyak2['lab_ynd']).'</td>
							
							<td >'.($row_kisamyak2['anhatakan']==0 ? "" : $row_kisamyak2['anhatakan']) .'</td>
							<td >'.($row_kisamyak2['inqnuruyn']==0 ? "" : $row_kisamyak2['inqnuruyn']) .'</td>
							<td >'.($row_kisamyak2['yntacik_st']==0 ? "" : $row_kisamyak2['yntacik_st']) .'</td>
							<td >'.($row_kisamyak2['stugarq']==0 ? "" : $row_kisamyak2['stugarq']) .'</td>
							<td >'.($row_kisamyak2['konsultacia']==0 ? "" : $row_kisamyak2['konsultacia']) .'</td>
							<td >'.($row_kisamyak2['aknarkayin']==0 ? "" : $row_kisamyak2['aknarkayin']) .'</td>
							<td >'.($row_kisamyak2['qnnutyun_kis']==0 ? "" : $row_kisamyak2['qnnutyun_kis']) .'</td>
							<td >'.($row_kisamyak2['qnnutyun_pet']==0 ? "" : $row_kisamyak2['qnnutyun_pet']) .'</td>
							
							<td >'.($row_kisamyak2['ka_xek']==0 ? "" : $row_kisamyak2['ka_xek']) .'</td>
							<td >'.($row_kisamyak2['kap_andamakc']==0 ? "" : $row_kisamyak2['kap_andamakc']).'</td>
							
							<td >'.($row_kisamyak2['praktika_us']==0 ? "" : $row_kisamyak2['praktika_us']).'</td>
							<td >'.($row_kisamyak2['praktika_mank']==0 ? "" : $row_kisamyak2['praktika_mank']).'</td>
							<td >'.($row_kisamyak2['praktika_hetaz']==0 ? "" : $row_kisamyak2['praktika_hetaz']).'</td>
							
							<td >'.($row_kisamyak2['avart_ashx']==0 ? "" : $row_kisamyak2['avart_ashx']).'</td>
							<td >'.($row_kisamyak2['aa_graxos']==0 ? "" : $row_kisamyak2['aa_graxos']).'</td>
							
							<td >'.($row_kisamyak2['mt_xek']==0 ? "" : $row_kisamyak2['mt_xek']).'</td>
							<td >'.($row_kisamyak2['mt_pashtpan']==0 ? "" : $row_kisamyak2['mt_pashtpan']).'</td>
							
							<td >'.($row_kisamyak2['ha_xek']==0 ? "" : $row_kisamyak2['ha_xek']).'</td>
							<td >'.($row_kisamyak2['haycord_xek']==0 ? "" : $row_kisamyak2['haycord_xek']).'</td>
							
							<td >'.($row_kisamyak2['aspirant_xek']==0 ? "" : $row_kisamyak2['aspirant_xek']).'</td>
							<td >'.($row_kisamyak2['ga_stugum']==0 ? "" : $row_kisamyak2['ga_stugum']).'</td>

							<td >'.($row_kisamyak2['empty']==0 ? "" : $row_kisamyak2['empty']).'</td>

							<td >'.($row_kisamyak2['dasalsum']==0 ? "" : $row_kisamyak2['dasalsum']).'</td>
							
							<td >'.($row_kisamyak2['1_2_kis']==0 ? "" : $row_kisamyak2['1_2_kis']).'</td>
							</tr>';
						}
						$i++;
					}
					
					
					
					
					
					$sql_sum = "SELECT  sum(das_ynd) as das_ynd,     		 sum(gorc_ynd) as gorc_ynd,		   sum(lab_ynd) as lab_ynd,
							sum(anhatakan) as anhatakan, 		sum(inqnuruyn) as inqnuruyn,	  sum(yntacik_st) as yntacik_st, 
							sum(stugarq) as stugarq,     		sum(konsultacia) as konsultacia,  sum(aknarkayin) as aknarkayin, 
							sum(qnnutyun_kis) as qnnutyun_kis,	sum(qnnutyun_pet) as qnnutyun_pet,sum(yntacik_st) as yntacik_st, 
							sum(ka_xek) as ka_xek,				sum(kap_andamakc) as kap_andamakc,sum(praktika_us) as praktika_us,
							sum(praktika_mank) as praktika_mank,sum(praktika_hetaz) as praktika_hetaz,
							sum(avart_ashx) as avart_ashx,		sum(aa_graxos) as aa_graxos, 
							sum(mt_xek) as mt_xek,				sum(mt_pashtpan) as mt_pashtpan,  sum(ha_xek) as ha_xek, 
							sum(haycord_xek) as haycord_xek,	sum(aspirant_xek) as aspirant_xek,sum(ga_stugum) as ga_stugum,
							sum(empty) as empty,	sum(dasalsum) as dasalsum,sum(1_2_kis) as 1_2_kis  
							 
										 FROM caval_real 
									     WHERE caval_real.ambion_id='".$ambion_id."' and											 
										     caval_real.ahm_id='".$ahm_id."' and
										     caval_real.kurs='".$kurs."'   ORDER BY id  ";	
					$row_sum = $this->lib->mysql->fetch_assoc($sql_sum);
			
			
			$ghasg .= ' <tr> ';
			// '.($row_kisamyak['gorc_up']==0 ? "" : $row_kisamyak['gorc_up']).'
			// '.($row_kisamyak['lab_up']==0 ? "" : $row_kisamyak['lab_up']).'
			// '.($row_sum['yndameny']==0 ? "" : $row_sum['yndameny']).'
			$ghasg .= ' <td  align="center" colspan="11"  >ԸՆԴԱՄԵՆԸ</td>
				<td height="25" ></td> 
				<td >'.($row_sum['das_ynd']==0 ? "" : $row_sum['das_ynd']).'</td>
				<td ></td>   
				<td >'.($row_sum['gorc_ynd']==0 ? "" : $row_sum['gorc_ynd']).'</td>
				<td ></td>
				<td >'.($row_sum['lab_ynd']==0 ? "" : $row_sum['lab_ynd']).'</td>
	
				<td >'.($row_sum['anhatakan']==0 ? "" : $row_sum['anhatakan']).'</td>
				<td >'.($row_sum['inqnuruyn']==0 ? "" : $row_sum['inqnuruyn']).'</td>
				<td >'.($row_sum['yntacik_st']==0 ? "" : $row_sum['yntacik_st']).'</td>
				<td >'.($row_sum['stugarq']==0 ? "" : $row_sum['stugarq']).'</td>
				<td >'.($row_sum['konsultacia']==0 ? "" : $row_sum['konsultacia']).'</td>
				<td >'.($row_sum['aknarkayin']==0 ? "" : $row_sum['aknarkayin']).'</td>
				<td >'.($row_sum['qnnutyun_kis']==0 ? "" : $row_sum['qnnutyun_kis']).'</td>
				<td >'.($row_sum['qnnutyun_pet']==0 ? "" : $row_sum['qnnutyun_pet']).'</td>
				
				<td >'.($row_sum['ka_xek']==0 ? "" : $row_sum['ka_xek']).'</td>
				<td >'.($row_sum['kap_andamakc']==0 ? "" : $row_sum['kap_andamakc']).'</td>
				
				<td >'.($row_sum['praktika_us']==0 ? "" : $row_sum['praktika_us']).'</td>
				<td >'.($row_sum['praktika_mank']==0 ? "" : $row_sum['praktika_mank']).'</td>
				<td >'.($row_sum['praktika_hetaz']==0 ? "" : $row_sum['praktika_hetaz']).'</td>
				
				<td >'.($row_sum['avart_ashx']==0 ? "" : $row_sum['avart_ashx']).'</td>
				<td >'.($row_sum['aa_graxos']==0 ? "" : $row_sum['aa_graxos']).'</td>
				
				<td >'.($row_sum['mt_xek']==0 ? "" : $row_sum['mt_xek']).'</td>
				<td >'.($row_sum['mt_pashtpan']==0 ? "" : $row_sum['mt_pashtpan']).'</td>
				
				<td >'.($row_sum['ha_xek']==0 ? "" : $row_sum['ha_xek']).'</td>
				<td >'.($row_sum['haycord_xek']==0 ? "" : $row_sum['haycord_xek']).'</td>
				
				<td >'.($row_sum['aspirant_xek']==0 ? "" : $row_sum['aspirant_xek']).'</td>
				<td >'.($row_sum['ga_stugum']==0 ? "" : $row_sum['ga_stugum']).'</td>

				<td >'.($row_sum['empty']==0 ? "" : $row_sum['empty']).'</td>
				<td >'.($row_sum['dasalsum']==0 ? "" : $row_sum['dasalsum']).'</td>	
				<td >'.($row_sum['1_2_kis']==0 ? "" : $row_sum['1_2_kis']).'</td>
				<td >'.($row_sum['1_2_kis']==0 ? "" : $row_sum['1_2_kis']).'</td>
            			
			</tr>';	
					
					
					
					
			
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			/*
			while($row = $db->assoc($result)) {
				$table[] = $row; 
			}
				*/
			//$view->table = $table;
			//echo $view->run();
			
			

			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
		} else {
			echo '-2';
			return false; 
		}
			
			
	}
	
	
	
	
	

	public function action_print_groups() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			$pdf->SetPrintHeader(false);
			// set default header data
			//$pdf->SetHeaderData(PDF_HEADER_TITLE.' 008', PDF_HEADER_STRING);
			
			
			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, 15, PDF_MARGIN_RIGHT);
			$pdf->SetHeaderMargin(false);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 37); //27

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(5, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 11);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(13, 5);
	
	
		$usucman_dzev = substr($sql, -2);
		$fakultet = substr($sql, -4);
		$position = substr($sql, -6);
		$sql = substr($sql, 0, -6);

		$usucman_dzev_name = '';
		$fakultet_name = $db->result("SELECT fakultet FROM fakultets WHERE id = '".$db->escape($fakultet)."'");
		$usucman_dzev = $db->result("SELECT id FROM usucman_dzev WHERE id = '".$db->escape($usucman_dzev)."'");
		if($usucman_dzev == 1) {
			$usucman_dzev_name = 'առկա բակալավր';
		} elseif ($usucman_dzev == 5) {
			$usucman_dzev_name = 'հեռակա բակալավր';
		} elseif ($usucman_dzev == 2) {
			$usucman_dzev_name = 'առկա մագիստրատուրա';
		} elseif ($usucman_dzev == 6) {
			$usucman_dzev_name = 'հեռակա մագիստրատուրա';
		}

		$result = $db->query($sql);
		if ($db->num_rows($result) > 0) {
			$ghasg = '';
			$table = array();
			$view = $this->load_view('view_groups_middle');
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
				<div class="head-text"  style="text-align:center">
					<p>'.$fakultet_name.' ֆակուլտետի 2013-2014 ուստարվա '.$usucman_dzev_name.' ուսուցման ուսանողների թվային բաշխումը ըստ կուրսերի, հոսքերի, խմբերի և ենթախմբերի</p>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0">	
					<thead class="thead">
						<tr>
							<td rowspan="2" width="170" class="title"><b>Մասնագիտություն</b></td>
							<td rowspan="2" width="40" class="title"><b>Կուրս</b></td>
							<td rowspan="2" colspan="2" width="60" class="title"><b>Ուս. թիվը</b></td>
							<td colspan="2" width="100" class="title"><b>Հոսքերի թիվը</b></td>
							<td colspan="2" width="100" class="title"><b>Սեմինար և գործնական խմբերի թիվը</b></td>
							<td rowspan="2" width="70" class="title"><b>Մասնագ. գործն.</b></td>
							<td colspan="2" width="100" class="title"><b>Լաբորատոր ենթախմբերի թիվը</b></td>
						</tr>
						<tr>
							<td width="50" class="sub-title">Մասն.</td>
							<td width="50" class="sub-title">Ոչ Մասն.</td>
							<td width="50" class="sub-title">Մասն.</td>
							<td width="50" class="sub-title">Ոչ Մասն.</td>
							<td width="50" class="sub-title">Մասն.</td>
							<td width="50" class="sub-title">Ոչ Մասն.</td>
						</tr>						
					</thead>';
					$first_h = '';
					$first_g = '';
					$first_sg = '';
					$first_prof_g = '';
					while($row = $db->assoc($result)) {
						$hosq_cnt = $db->result("Select count(merg_notproff_hosq) from hosq_group_lab where kurs='".$db->escape($row['kurs'])."' and fakultet_id = '".$db->escape($fakultet)."' and merg_notproff_hosq='".$db->escape($row['merg_notproff_hosq'])."' and merg_notproff_hosq<>'0' and position = '".$db->escape($position)."'");
						$group_cnt = $db->result("Select count(merg_notproff_group) from hosq_group_lab where kurs='".$db->escape($row['kurs'])."' and fakultet_id = '".$db->escape($fakultet)."' and merg_notproff_group='".$db->escape($row['merg_notproff_group'])."' and merg_notproff_group<>'0' and position = '".$db->escape($position)."'");
						$sg_cnt = $db->result("Select count(merg_notproff_subgroup) from hosq_group_lab where kurs='".$db->escape($row['kurs'])."' and fakultet_id = '".$db->escape($fakultet)."' and merg_notproff_subgroup='".$db->escape($row['merg_notproff_subgroup'])."' and merg_notproff_subgroup<>'0' and position = '".$db->escape($position)."'");
						$prof_group_cnt = $db->result("Select count(merg_proff_group) from hosq_group_lab where kurs='".$db->escape($row['kurs'])."' and fakultet_id = '".$db->escape($fakultet)."' and merg_proff_group='".$db->escape($row['merg_proff_group'])."' and merg_proff_group<>'0' and position = '".$db->escape($position)."'");						

						$student_cnt = $db->result("Select sum(s_count) from hosq_group_lab where kurs='".$db->escape($row['kurs'])."' and fakultet_id = '".$db->escape($fakultet)."' and merg_notproff_hosq='".$db->escape($row['merg_notproff_hosq'])."' and merg_notproff_hosq<>'0' and position = '".$db->escape($position)."'");


					/*	$hosq_cnt = $db->result($sql);
						$group_cnt = $db->result($sql2);
						$sg_cnt = $db->result($sql3); */
						
						if (!$first_h) {
							$first_h = $hosq_cnt;
							$view->show_h=true;							
						} elseif ($first_h!=$hosq_cnt) {
							$first_h = $hosq_cnt;
							$view->show_h=true;					
						} else {
							$view->show_h=false;
						}
						
						if (!$first_g) {
							$first_g = $group_cnt;
							$view->show_g=true;							
						} elseif ($first_g!=$group_cnt) {
							$first_g = $group_cnt;
							$view->show_g=true;					
						} else {
							$view->show_g=false;
						}
						
						if (!$first_sg) {
							$first_sg = $sg_cnt;
							$view->show_sg=true;							
						} elseif ($first_sg!=$sg_cnt) {
							$first_sg = $sg_cnt;
							$view->show_sg=true;					
						} else {
							$view->show_sg=false;
						}

						if (!$first_prof_g) {
							$first_prof_g = $prof_group_cnt;
							$view->show_prof_g=true;							
						} elseif ($first_prof_g!=$prof_group_cnt) {
							$first_prof_g = $prof_group_cnt;
							$view->show_prof_g=true;					
						} else {
							$first_prof_g = '';
							$view->show_prof_g=false;
						}
						
						$date = $row['date'];
						 
						if($row['s_count'] != 0) {
						$ghasg .= '<tr class="tr_style2"  style="height:35px">';	
						$ghasg .= '<td valign="middle" width="170" height="38" align="left" style="padding-left:3px">'.$row['masnagitutiun'].'</td>';
						$ghasg .= '<td valign="middle" width="40" style="text-align:center">'.$row['kurs_name'].'</td>';
								
						$ghasg .= '<td valign="middle" width="30"  style="text-align:center">'.($row['s_count']==0 ? "" : $row['s_count']).'</td>';
						if ($view->show_h) {
							$ghasg .= '<td width="30" style="text-align:center" rowspan="'.$hosq_cnt.'">'.(($student_cnt==0) ? $row['s_count'] : $student_cnt).'</td>';
						}			
						$ghasg .= '<td valign="middle" width="50" style="text-align:center">'.($row['h_count']==0 ? "" : $row['h_count']).'</td>';
						if ($view->show_h) {
							$ghasg .= '<td valign="middle" width="50"  style="text-align:center" rowspan="'.$hosq_cnt.'">'.($row['notproff_h_count']==0 ? "" : $row['notproff_h_count']).'</td>';
						}
						if ($view->show_prof_g) {
							$ghasg .= '<td valign="middle" width="50"   style="text-align:center" rowspan="'.$prof_group_cnt.'">'.($row['g_count']==0 ? "" : $row['g_count']).'</td>';
						}
						if ($view->show_g) {
							$ghasg .= '<td valign="middle" width="50" style="text-align:center" rowspan="'.$group_cnt.'">'.($row['notproff_g_count']==0 ? "" : $row['notproff_g_count']).'</td>';
						}
						$ghasg .= '<td width="70" style="text-align:center">'.($row['lang_g_count']==0 ? "" : $row['lang_g_count']).'</td>';
						$ghasg .= '<td valign="middle" width="50"  style="text-align:center">'.($row['sg_count']==0 ? "" : $row['sg_count']).'</td>';
						if ($view->show_sg) {
							$ghasg .= '<td valign="middle" width="50"  style="text-align:center" rowspan="'.$sg_cnt.'">'.($row['notproff_sg_count']==0 ? "" : $row['notproff_sg_count']).'</td>';
						} 
						$ghasg .= '</tr>';
						}
					};
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div class="footer" style="text-align:center">
								<div class="dekan">
									<p>ՖԱԿՈՒԼՏԵՏԻ ԴԵԿԱՆ՝ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														_____________________________________</p>
									<p>Կ.Տ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;			
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;		
														
											"'.$date.'"</p>
								</div>
							</div>';

			while($row = $db->assoc($result)) {
				$table[] = $row; 
			}
			
			//$view->table = $table;
			//echo $view->run();
			
			

			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');

			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
		} else {
			echo '-2';
			return false;
		}
			
			
	}



	/////////////////////////////////////////////////////
	
	/////////////////////////////////////////////////////
	
	
	
	
	
	
	
	public function action_print_information() {
		if($this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(FALSE);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/ampopich_tvyalner.jpg', 15, 41, 271, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
			$split_array = explode('@##@', $sql);
			$type = $split_array[0]."<br />";	
			$ambion_id = $split_array[1]."<br />"; 
		
			$user_id = $this->lib->addons->user->auth->id();	
			$db = $this->lib->mysql;	
	 		$ident_id = $db->result("select ident_id from users where id = ".$user_id." ");	 
			$ambion = $db->result("select ambion from ambions where id = ".$ident_id." ");		
			$fakultet_name = $db->result("SELECT fakultet FROM fakultets,ambions WHERE ambions.fakultet_id = fakultets.id and ambions.id = '".$db->escape($ident_id)."'");
			$table = array();
			
			if ($type == 0) {
				$table_name = "caval_real";
				$type  ="";
			} else {
				$table_name = "caval_fixed";
				$type = " and status_type = '".$type."' ";
			}
			
			if (!$ambion_id) {
				$ident_id = $db->result("SELECT ident_id FROM users WHERE id = ".$user_id." ");			
			} else {
				$ident_id = $ambion_id;
			}
			
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:37px">ՈՒՍՈՒՄՆԱԿԱԶՄԱԿԵՐՊՉԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>ռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div class="head-text"  style="text-align:center" width="500">
					
				</div>
				<div style="height:100px">
					<div>
						<br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="851" align="center">	
					<thead>
						<tr class="tr_number"> 
						 <td align="center" width="140">1</td><td align="center" >2</td><td align="center" >3</td><td align="center">4</td>
						 <td align="center">5</td><td align="center">6</td><td align="center">7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center" bgcolor="#CCCCCC">28</td>
						 </tr>
					</thead>
					';
					
					$sql = "
						SELECT ahm_id,SUM(das_ynd) as sum_das,
						SUM(gorc_ynd) as sum_gorc, 
						SUM(lab_ynd) as sum_lab,
						SUM(anhatakan) as sum_anhatakan,
						SUM(inqnuruyn) as sum_inqnuruyn,
						SUM(yntacik_st) as sum_yntacik_st,
						SUM(stugarq) as sum_stugarq,
						SUM(konsultacia) as sum_konsultacia,
						SUM(aknarkayin) as sum_aknarkayin,
						SUM(qnnutyun_kis) as sum_qnnutyun_kis,
						SUM(qnnutyun_pet) as sum_qnnutyun_pet,
						SUM(ka_xek) as sum_ka_xek,
						SUM(kap_andamakc) as sum_kap_andamakc,
						SUM(praktika_us) as sum_praktika_us,
						SUM(praktika_mank) as sum_praktika_mank,
						SUM(praktika_hetaz) as sum_praktika_hetaz,
						SUM(avart_ashx) as sum_avart_ashx,
						SUM(aa_graxos) as sum_aa_graxos,
						SUM(mt_xek) as sum_mt_xek,
						SUM(mt_pashtpan) as sum_mt_pashtpan,
						SUM(ha_xek) as sum_ha_xek,
						SUM(haycord_xek) as sum_haycord_xek,
						SUM(aspirant_xek) as sum_aspirant_xek,
						SUM(ga_stugum) as sum_ga_stugum,
						SUM(empty) as sum_empty,
						SUM(dasalsum) as sum_dasalsum,
						SUM(das_ynd+gorc_ynd+lab_ynd+anhatakan+inqnuruyn+yntacik_st+stugarq+konsultacia+
							aknarkayin+qnnutyun_kis+qnnutyun_pet+ka_xek+kap_andamakc+praktika_us+praktika_mank+
							praktika_hetaz+avart_ashx+aa_graxos+mt_xek+mt_pashtpan+ha_xek+haycord_xek+aspirant_xek+
							ga_stugum+dasalsum) as sum_yndameny
							from ".$table_name."
							where  ".$table_name.".ambion_id='".$ident_id."' ".$type." group by ".$table_name.".ahm_id";

						$result = $this->lib->mysql->query($sql);

		
			if ($this->lib->mysql->num_rows($result) > 0) {
		
					while($row = mysql_fetch_assoc($result)) {
						if ($row['ahm_id']==1) {
							$us_cev = "Առկա բակալավր";
						} elseif ($row['ahm_id']==2) {
							$us_cev = "Առկա մագիստրատուրա";
						} elseif ($row['ahm_id']==5) {
							$us_cev = "Հեռակա բակալավր";
						} elseif ($row['ahm_id']==6) {
							$us_cev = "Հեռակա մագիտրատուրա";
						} elseif ($row['ahm_id']==9) {
							$us_cev = "Ասպիրանտուրա";
						} elseif ($row['ahm_id']==10) {
							$us_cev = "Լրացուցիչ կրթություն";
						} elseif ($row['ahm_id']==11) {
							$us_cev = "Նախապատրաստական";
						}
						
						$ghasg.=($row['sum_yndameny']==0 ? "" :'<tr style="font-size:34px;font-weight:400" align="center" class="tr_style" ><td width="140" height="20px" >'.$us_cev.'</td>
									<td id="t_'.$row['sum_das'].'">'. ($row['sum_das']==0 ? "":$row['sum_das']).'</td>
									<td  id="t_'.$row['sum_gorc'].'">'. ($row['sum_gorc']==0 ? "":$row['sum_gorc']).'</td>
									<td  id="t_'.$row['sum_lab'].'">'. ($row['sum_lab']==0 ? "":$row['sum_lab']).'</td>
									<td  id="t_'.$row['sum_anhatakan'].'">'. ($row['sum_anhatakan']==0 ? "":$row['sum_anhatakan']).'</td>
									<td  id="t_'.$row['sum_inqnuruyn'].'">'. ($row['sum_inqnuruyn']==0 ? "":$row['sum_inqnuruyn']).'</td>
									<td  id="t_'.$row['sum_yntacik_st'].'">'. ($row['sum_yntacik_st']==0 ? "":$row['sum_yntacik_st']).'</td>
									<td  id="t_'.$row['sum_stugarq'].'">'. ($row['sum_stugarq']==0 ? "":$row['sum_stugarq']).'</td>
									<td  id="t_'.$row['sum_konsultacia'].'">'. ($row['sum_konsultacia']==0 ? "":$row['sum_konsultacia']).'</td>
									<td  id="t_'.$row['sum_aknarkayin'].'">'. ($row['sum_aknarkayin']==0 ? "":$row['sum_aknarkayin']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_kis'].'">'. ($row['sum_qnnutyun_kis']==0 ? "":$row['sum_qnnutyun_kis']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_pet'].'">'. ($row['sum_qnnutyun_pet']==0 ? "":$row['sum_qnnutyun_pet']).'</td>
									<td  id="t_'.$row['sum_ka_xek'].'">'. ($row['sum_ka_xek']==0 ? "":$row['sum_ka_xek']).'</td>
									<td  id="t_'.$row['sum_kap_andamakc'].'">'. ($row['sum_kap_andamakc']==0 ? "":$row['sum_kap_andamakc']).'</td>
									<td  id="t_'.$row['sum_praktika_us'].'">'. ($row['sum_praktika_us']==0 ? "":$row['sum_praktika_us']).'</td>
									<td  id="t_'.$row['sum_praktika_mank'].'">'. ($row['sum_praktika_mank']==0 ? "":$row['sum_praktika_mank']).'</td>
									<td  id="t_'.$row['sum_praktika_hetaz'].'">'. ($row['sum_praktika_hetaz']==0 ? "":$row['sum_praktika_hetaz']).'</td>
									<td  id="t_'.$row['sum_avart_ashx'].'">'. ($row['sum_avart_ashx']==0 ? "":$row['sum_avart_ashx']).'</td>
									<td  id="t_'.$row['sum_aa_graxos'].'">'. ($row['sum_aa_graxos']==0 ? "":$row['sum_aa_graxos']).'</td>
									<td  id="t_'.$row['sum_mt_xek'].'">'. ($row['sum_mt_xek']==0 ? "":$row['sum_mt_xek']).'</td>
									<td  id="t_'.$row['sum_mt_pashtpan'].'">'. ($row['sum_mt_pashtpan']==0 ? "":$row['sum_mt_pashtpan']).'</td>
									<td  id="t_'.$row['sum_ha_xek'].'">'. ($row['sum_ha_xek']==0 ? "":$row['sum_ha_xek']).'</td>
									<td  id="t_'.$row['sum_haycord_xek'].'">'. ($row['sum_haycord_xek']==0 ? "":$row['sum_haycord_xek']).'</td>
									<td  id="t_'.$row['sum_aspirant_xek'].'">'. ($row['sum_aspirant_xek']==0 ? "":$row['sum_aspirant_xek']).'</td>
									<td  id="t_'.$row['sum_ga_stugum'].'">'. ($row['sum_ga_stugum']==0 ? "":$row['sum_ga_stugum']).'</td>
									<td  id="t_'.$row['sum_empty'].'">'. ($row['sum_empty']==0 ? "":$row['sum_empty']).'</td>
									<td id="t_'.$row['sum_dasalsum'].'">'. ($row['sum_dasalsum']==0 ? "":$row['sum_dasalsum']).'</td>
									<td id="t_'.$row['sum_yndameny'].'" bgcolor="#CCCCCC">'. ($row['sum_yndameny']==0 ? "":$row['sum_yndameny']).'</td>
									</tr>');
							}
					}
						
					$sql = "
					SELECT ahm_id,SUM(das_ynd) as sum_das,
					SUM(gorc_ynd) as sum_gorc, 
					SUM(lab_ynd) as sum_lab,
					SUM(anhatakan) as sum_anhatakan,
					SUM(inqnuruyn) as sum_inqnuruyn,
					SUM(yntacik_st) as sum_yntacik_st,
					SUM(stugarq) as sum_stugarq,
					SUM(konsultacia) as sum_konsultacia,
					SUM(aknarkayin) as sum_aknarkayin,
					SUM(qnnutyun_kis) as sum_qnnutyun_kis,
					SUM(qnnutyun_pet) as sum_qnnutyun_pet,
					SUM(ka_xek) as sum_ka_xek,
					SUM(kap_andamakc) as sum_kap_andamakc,
					SUM(praktika_us) as sum_praktika_us,
					SUM(praktika_mank) as sum_praktika_mank,
					SUM(praktika_hetaz) as sum_praktika_hetaz,
					SUM(avart_ashx) as sum_avart_ashx,
					SUM(aa_graxos) as sum_aa_graxos,
					SUM(mt_xek) as sum_mt_xek,
					SUM(mt_pashtpan) as sum_mt_pashtpan,
					SUM(ha_xek) as sum_ha_xek,
					SUM(haycord_xek) as sum_haycord_xek,
					SUM(aspirant_xek) as sum_aspirant_xek,
					SUM(ga_stugum) as sum_ga_stugum,
					SUM(empty) as sum_empty,
					SUM(dasalsum) as sum_dasalsum,
					SUM(das_ynd+gorc_ynd+lab_ynd+anhatakan+inqnuruyn+yntacik_st+stugarq+konsultacia+
						aknarkayin+qnnutyun_kis+qnnutyun_pet+ka_xek+kap_andamakc+praktika_us+praktika_mank+
						praktika_hetaz+avart_ashx+aa_graxos+mt_xek+mt_pashtpan+ha_xek+haycord_xek+aspirant_xek+
						ga_stugum+dasalsum) as sum_yndameny
						from ".$table_name."
						where  ".$table_name.".ambion_id='".$ident_id."' ".$type." ";

		$result = $this->lib->mysql->query($sql);
		
		if ($this->lib->mysql->num_rows($result) > 0) {
		
					while($row = mysql_fetch_assoc($result)) {
						$us_cev = "Ընդամենը";
						
						$ghasg.=($row['sum_yndameny']==0 ? "" :'<tr style="font-size:34px;font-weight:400;" align="center" class="tr_style"><td width="140" height="20px" >'.$us_cev.'</td>
									<td id="t_'.$row['sum_das'].'">'. ($row['sum_das']==0 ? "":$row['sum_das']).'</td>
									<td  id="t_'.$row['sum_gorc'].'">'. ($row['sum_gorc']==0 ? "":$row['sum_gorc']).'</td>
									<td  id="t_'.$row['sum_lab'].'">'. ($row['sum_lab']==0 ? "":$row['sum_lab']).'</td>
									<td  id="t_'.$row['sum_anhatakan'].'">'. ($row['sum_anhatakan']==0 ? "":$row['sum_anhatakan']).'</td>
									<td  id="t_'.$row['sum_inqnuruyn'].'">'. ($row['sum_inqnuruyn']==0 ? "":$row['sum_inqnuruyn']).'</td>
									<td  id="t_'.$row['sum_yntacik_st'].'">'. ($row['sum_yntacik_st']==0 ? "":$row['sum_yntacik_st']).'</td>
									<td  id="t_'.$row['sum_stugarq'].'">'. ($row['sum_stugarq']==0 ? "":$row['sum_stugarq']).'</td>
									<td  id="t_'.$row['sum_konsultacia'].'">'. ($row['sum_konsultacia']==0 ? "":$row['sum_konsultacia']).'</td>
									<td  id="t_'.$row['sum_aknarkayin'].'">'. ($row['sum_aknarkayin']==0 ? "":$row['sum_aknarkayin']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_kis'].'">'. ($row['sum_qnnutyun_kis']==0 ? "":$row['sum_qnnutyun_kis']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_pet'].'">'. ($row['sum_qnnutyun_pet']==0 ? "":$row['sum_qnnutyun_pet']).'</td>
									<td  id="t_'.$row['sum_ka_xek'].'">'. ($row['sum_ka_xek']==0 ? "":$row['sum_ka_xek']).'</td>
									<td  id="t_'.$row['sum_kap_andamakc'].'">'. ($row['sum_kap_andamakc']==0 ? "":$row['sum_kap_andamakc']).'</td>
									<td  id="t_'.$row['sum_praktika_us'].'">'. ($row['sum_praktika_us']==0 ? "":$row['sum_praktika_us']).'</td>
									<td  id="t_'.$row['sum_praktika_mank'].'">'. ($row['sum_praktika_mank']==0 ? "":$row['sum_praktika_mank']).'</td>
									<td  id="t_'.$row['sum_praktika_hetaz'].'">'. ($row['sum_praktika_hetaz']==0 ? "":$row['sum_praktika_hetaz']).'</td>
									<td  id="t_'.$row['sum_avart_ashx'].'">'. ($row['sum_avart_ashx']==0 ? "":$row['sum_avart_ashx']).'</td>
									<td  id="t_'.$row['sum_aa_graxos'].'">'. ($row['sum_aa_graxos']==0 ? "":$row['sum_aa_graxos']).'</td>
									<td  id="t_'.$row['sum_mt_xek'].'">'. ($row['sum_mt_xek']==0 ? "":$row['sum_mt_xek']).'</td>
									<td  id="t_'.$row['sum_mt_pashtpan'].'">'. ($row['sum_mt_pashtpan']==0 ? "":$row['sum_mt_pashtpan']).'</td>
									<td  id="t_'.$row['sum_ha_xek'].'">'. ($row['sum_ha_xek']==0 ? "":$row['sum_ha_xek']).'</td>
									<td  id="t_'.$row['sum_haycord_xek'].'">'. ($row['sum_haycord_xek']==0 ? "":$row['sum_haycord_xek']).'</td>
									<td  id="t_'.$row['sum_aspirant_xek'].'">'. ($row['sum_aspirant_xek']==0 ? "":$row['sum_aspirant_xek']).'</td>
									<td  id="t_'.$row['sum_ga_stugum'].'">'. ($row['sum_ga_stugum']==0 ? "":$row['sum_ga_stugum']).'</td>
									<td  id="t_'.$row['sum_empty'].'">'. ($row['sum_empty']==0 ? "":$row['sum_empty']).'</td>
									<td id="t_'.$row['sum_dasalsum'].'">'. ($row['sum_dasalsum']==0 ? "":$row['sum_dasalsum']).'</td>
									<td id="t_'.$row['sum_yndameny'].'" bgcolor="#CCCCCC">'. ($row['sum_yndameny']==0 ? "":$row['sum_yndameny']).'</td>
									</tr>');
			}
	}	
	$sql = "
		SELECT ahm_id,SUM(das_ynd) as sum_das,
		SUM(gorc_ynd) as sum_gorc, 
		SUM(lab_ynd) as sum_lab,
		SUM(anhatakan) as sum_anhatakan,
		SUM(inqnuruyn) as sum_inqnuruyn,
		SUM(yntacik_st) as sum_yntacik_st,
		SUM(stugarq) as sum_stugarq,
		SUM(konsultacia) as sum_konsultacia,
		SUM(aknarkayin) as sum_aknarkayin,
		SUM(qnnutyun_kis) as sum_qnnutyun_kis,
		SUM(qnnutyun_pet) as sum_qnnutyun_pet,
		SUM(ka_xek) as sum_ka_xek,
		SUM(kap_andamakc) as sum_kap_andamakc,
		SUM(praktika_us) as sum_praktika_us,
		SUM(praktika_mank) as sum_praktika_mank,
		SUM(praktika_hetaz) as sum_praktika_hetaz,
		SUM(avart_ashx) as sum_avart_ashx,
		SUM(aa_graxos) as sum_aa_graxos,
		SUM(mt_xek) as sum_mt_xek,
		SUM(mt_pashtpan) as sum_mt_pashtpan,
		SUM(ha_xek) as sum_ha_xek,
		SUM(haycord_xek) as sum_haycord_xek,
		SUM(aspirant_xek) as sum_aspirant_xek,
		SUM(ga_stugum) as sum_ga_stugum,
		SUM(empty) as sum_empty,
		SUM(dasalsum) as sum_dasalsum,
		SUM(das_ynd+gorc_ynd+lab_ynd+anhatakan+inqnuruyn+yntacik_st+stugarq+konsultacia+
			aknarkayin+qnnutyun_kis+qnnutyun_pet+ka_xek+kap_andamakc+praktika_us+praktika_mank+
			praktika_hetaz+avart_ashx+aa_graxos+mt_xek+mt_pashtpan+ha_xek+haycord_xek+aspirant_xek+
			ga_stugum+dasalsum) as sum_yndameny
			from caval_sent
			where  caval_sent.ambion_id='".$ident_id."'";
			
		$result = $this->lib->mysql->query($sql);
		
		if ($this->lib->mysql->num_rows($result) > 0) {
		
					while($row = mysql_fetch_assoc($result)) {
						$us_cev = "Ուղարկված ժամաքանակը";
						
						$ghasg.=($row['sum_yndameny']==0 ? "" :'<tr style="font-size:34px;font-weight:400;" align="center" class="tr_style"><td width="140" height="20px" >'.$us_cev.'</td>
									<td id="t_'.$row['sum_das'].'">'. ($row['sum_das']==0 ? "":$row['sum_das']).'</td>
									<td  id="t_'.$row['sum_gorc'].'">'. ($row['sum_gorc']==0 ? "":$row['sum_gorc']).'</td>
									<td  id="t_'.$row['sum_lab'].'">'. ($row['sum_lab']==0 ? "":$row['sum_lab']).'</td>
									<td  id="t_'.$row['sum_anhatakan'].'">'. ($row['sum_anhatakan']==0 ? "":$row['sum_anhatakan']).'</td>
									<td  id="t_'.$row['sum_inqnuruyn'].'">'. ($row['sum_inqnuruyn']==0 ? "":$row['sum_inqnuruyn']).'</td>
									<td  id="t_'.$row['sum_yntacik_st'].'">'. ($row['sum_yntacik_st']==0 ? "":$row['sum_yntacik_st']).'</td>
									<td  id="t_'.$row['sum_stugarq'].'">'. ($row['sum_stugarq']==0 ? "":$row['sum_stugarq']).'</td>
									<td  id="t_'.$row['sum_konsultacia'].'">'. ($row['sum_konsultacia']==0 ? "":$row['sum_konsultacia']).'</td>
									<td  id="t_'.$row['sum_aknarkayin'].'">'. ($row['sum_aknarkayin']==0 ? "":$row['sum_aknarkayin']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_kis'].'">'. ($row['sum_qnnutyun_kis']==0 ? "":$row['sum_qnnutyun_kis']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_pet'].'">'. ($row['sum_qnnutyun_pet']==0 ? "":$row['sum_qnnutyun_pet']).'</td>
									<td  id="t_'.$row['sum_ka_xek'].'">'. ($row['sum_ka_xek']==0 ? "":$row['sum_ka_xek']).'</td>
									<td  id="t_'.$row['sum_kap_andamakc'].'">'. ($row['sum_kap_andamakc']==0 ? "":$row['sum_kap_andamakc']).'</td>
									<td  id="t_'.$row['sum_praktika_us'].'">'. ($row['sum_praktika_us']==0 ? "":$row['sum_praktika_us']).'</td>
									<td  id="t_'.$row['sum_praktika_mank'].'">'. ($row['sum_praktika_mank']==0 ? "":$row['sum_praktika_mank']).'</td>
									<td  id="t_'.$row['sum_praktika_hetaz'].'">'. ($row['sum_praktika_hetaz']==0 ? "":$row['sum_praktika_hetaz']).'</td>
									<td  id="t_'.$row['sum_avart_ashx'].'">'. ($row['sum_avart_ashx']==0 ? "":$row['sum_avart_ashx']).'</td>
									<td  id="t_'.$row['sum_aa_graxos'].'">'. ($row['sum_aa_graxos']==0 ? "":$row['sum_aa_graxos']).'</td>
									<td  id="t_'.$row['sum_mt_xek'].'">'. ($row['sum_mt_xek']==0 ? "":$row['sum_mt_xek']).'</td>
									<td  id="t_'.$row['sum_mt_pashtpan'].'">'. ($row['sum_mt_pashtpan']==0 ? "":$row['sum_mt_pashtpan']).'</td>
									<td  id="t_'.$row['sum_ha_xek'].'">'. ($row['sum_ha_xek']==0 ? "":$row['sum_ha_xek']).'</td>
									<td  id="t_'.$row['sum_haycord_xek'].'">'. ($row['sum_haycord_xek']==0 ? "":$row['sum_haycord_xek']).'</td>
									<td  id="t_'.$row['sum_aspirant_xek'].'">'. ($row['sum_aspirant_xek']==0 ? "":$row['sum_aspirant_xek']).'</td>
									<td  id="t_'.$row['sum_ga_stugum'].'">'. ($row['sum_ga_stugum']==0 ? "":$row['sum_ga_stugum']).'</td>
									<td  id="t_'.$row['sum_empty'].'">'. ($row['sum_empty']==0 ? "":$row['sum_empty']).'</td>
									<td id="t_'.$row['sum_dasalsum'].'">'. ($row['sum_dasalsum']==0 ? "":$row['sum_dasalsum']).'</td>
									<td id="t_'.$row['sum_yndameny'].'" bgcolor="#CCCCCC">'. ($row['sum_yndameny']==0 ? "":$row['sum_yndameny']).'</td>
									</tr>');
			}
	}	
	$sql = "
		SELECT ahm_id,SUM(das_ynd) as sum_das,
		SUM(gorc_ynd) as sum_gorc, 
		SUM(lab_ynd) as sum_lab,
		SUM(anhatakan) as sum_anhatakan,
		SUM(inqnuruyn) as sum_inqnuruyn,
		SUM(yntacik_st) as sum_yntacik_st,
		SUM(stugarq) as sum_stugarq,
		SUM(konsultacia) as sum_konsultacia,
		SUM(aknarkayin) as sum_aknarkayin,
		SUM(qnnutyun_kis) as sum_qnnutyun_kis,
		SUM(qnnutyun_pet) as sum_qnnutyun_pet,
		SUM(ka_xek) as sum_ka_xek,
		SUM(kap_andamakc) as sum_kap_andamakc,
		SUM(praktika_us) as sum_praktika_us,
		SUM(praktika_mank) as sum_praktika_mank,
		SUM(praktika_hetaz) as sum_praktika_hetaz,
		SUM(avart_ashx) as sum_avart_ashx,
		SUM(aa_graxos) as sum_aa_graxos,
		SUM(mt_xek) as sum_mt_xek,
		SUM(mt_pashtpan) as sum_mt_pashtpan,
		SUM(ha_xek) as sum_ha_xek,
		SUM(haycord_xek) as sum_haycord_xek,
		SUM(aspirant_xek) as sum_aspirant_xek,
		SUM(ga_stugum) as sum_ga_stugum,
		SUM(empty) as sum_empty,
		SUM(dasalsum) as sum_dasalsum,
		SUM(das_ynd+gorc_ynd+lab_ynd+anhatakan+inqnuruyn+yntacik_st+stugarq+konsultacia+
			aknarkayin+qnnutyun_kis+qnnutyun_pet+ka_xek+kap_andamakc+praktika_us+praktika_mank+
			praktika_hetaz+avart_ashx+aa_graxos+mt_xek+mt_pashtpan+ha_xek+haycord_xek+aspirant_xek+
			ga_stugum+dasalsum) as sum_yndameny
			from caval_sent
			where  caval_sent.to_ambion='".$ident_id."' and sending_status <> 1";

		$result = $this->lib->mysql->query($sql);
		
		if ($this->lib->mysql->num_rows($result) > 0) {
		
					while($row = mysql_fetch_assoc($result)) {
						$us_cev = "Ստացված ժամանաքանակը";
						
						$ghasg.=($row['sum_yndameny']==0 ? "" :'<tr style="font-size:34px;font-weight:400;" align="center" class="tr_style"><td width="140" height="20px" >'.$us_cev.'</td>
									<td id="t_'.$row['sum_das'].'">'. ($row['sum_das']==0 ? "":$row['sum_das']).'</td>
									<td  id="t_'.$row['sum_gorc'].'">'. ($row['sum_gorc']==0 ? "":$row['sum_gorc']).'</td>
									<td  id="t_'.$row['sum_lab'].'">'. ($row['sum_lab']==0 ? "":$row['sum_lab']).'</td>
									<td  id="t_'.$row['sum_anhatakan'].'">'. ($row['sum_anhatakan']==0 ? "":$row['sum_anhatakan']).'</td>
									<td  id="t_'.$row['sum_inqnuruyn'].'">'. ($row['sum_inqnuruyn']==0 ? "":$row['sum_inqnuruyn']).'</td>
									<td  id="t_'.$row['sum_yntacik_st'].'">'. ($row['sum_yntacik_st']==0 ? "":$row['sum_yntacik_st']).'</td>
									<td  id="t_'.$row['sum_stugarq'].'">'. ($row['sum_stugarq']==0 ? "":$row['sum_stugarq']).'</td>
									<td  id="t_'.$row['sum_konsultacia'].'">'. ($row['sum_konsultacia']==0 ? "":$row['sum_konsultacia']).'</td>
									<td  id="t_'.$row['sum_aknarkayin'].'">'. ($row['sum_aknarkayin']==0 ? "":$row['sum_aknarkayin']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_kis'].'">'. ($row['sum_qnnutyun_kis']==0 ? "":$row['sum_qnnutyun_kis']).'</td>
									<td  id="t_'.$row['sum_qnnutyun_pet'].'">'. ($row['sum_qnnutyun_pet']==0 ? "":$row['sum_qnnutyun_pet']).'</td>
									<td  id="t_'.$row['sum_ka_xek'].'">'. ($row['sum_ka_xek']==0 ? "":$row['sum_ka_xek']).'</td>
									<td  id="t_'.$row['sum_kap_andamakc'].'">'. ($row['sum_kap_andamakc']==0 ? "":$row['sum_kap_andamakc']).'</td>
									<td  id="t_'.$row['sum_praktika_us'].'">'. ($row['sum_praktika_us']==0 ? "":$row['sum_praktika_us']).'</td>
									<td  id="t_'.$row['sum_praktika_mank'].'">'. ($row['sum_praktika_mank']==0 ? "":$row['sum_praktika_mank']).'</td>
									<td  id="t_'.$row['sum_praktika_hetaz'].'">'. ($row['sum_praktika_hetaz']==0 ? "":$row['sum_praktika_hetaz']).'</td>
									<td  id="t_'.$row['sum_avart_ashx'].'">'. ($row['sum_avart_ashx']==0 ? "":$row['sum_avart_ashx']).'</td>
									<td  id="t_'.$row['sum_aa_graxos'].'">'. ($row['sum_aa_graxos']==0 ? "":$row['sum_aa_graxos']).'</td>
									<td  id="t_'.$row['sum_mt_xek'].'">'. ($row['sum_mt_xek']==0 ? "":$row['sum_mt_xek']).'</td>
									<td  id="t_'.$row['sum_mt_pashtpan'].'">'. ($row['sum_mt_pashtpan']==0 ? "":$row['sum_mt_pashtpan']).'</td>
									<td  id="t_'.$row['sum_ha_xek'].'">'. ($row['sum_ha_xek']==0 ? "":$row['sum_ha_xek']).'</td>
									<td  id="t_'.$row['sum_haycord_xek'].'">'. ($row['sum_haycord_xek']==0 ? "":$row['sum_haycord_xek']).'</td>
									<td  id="t_'.$row['sum_aspirant_xek'].'">'. ($row['sum_aspirant_xek']==0 ? "":$row['sum_aspirant_xek']).'</td>
									<td  id="t_'.$row['sum_ga_stugum'].'">'. ($row['sum_ga_stugum']==0 ? "":$row['sum_ga_stugum']).'</td>
									<td  id="t_'.$row['sum_empty'].'">'. ($row['sum_empty']==0 ? "":$row['sum_empty']).'</td>
									<td id="t_'.$row['sum_dasalsum'].'">'. ($row['sum_dasalsum']==0 ? "":$row['sum_dasalsum']).'</td>
									<td id="t_'.$row['sum_yndameny'].'" bgcolor="#CCCCCC">'. ($row['sum_yndameny']==0 ? "":$row['sum_yndameny']).'</td>
									</tr>');
			}
	}
					
					
					
					
			
				$ghasg .= 	'</table>';
				//$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none; padding:none">ԸՆԴԱՄԵՆԸ ԺԱՄ &nbsp; - &nbsp; </td>
									<td style="border:none; padding:none">ԹԱՓՈՒՐ ԺԱՄ &nbsp; - &nbsp; </td>
									<td style="border:none; padding:none"> = &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
									<td style="border:none; font-size:26px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(փաստացի բաշխված հաստիքային ժամաքանակ)</td>
								</tr>
								<tr>
									<td colspan="3" style="border:none; font-size:28px; text-align:center" align="center">ԱՄԲԻՈՆԻ ԴԱՍԱԽՈՍՆԵՐԻ ՈՒՍԲԵՌՆՎԱԾՈՒԹՅԱՆ ՄԻՋԻՆԸ  </td>
									
								</tr>
							</table>';
				$ghasg .=   '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
				$ghasg .= 	'<table class="footer" cellspacing="0" cellpadding="0" style="padding:none; font-size:32px" align="center" width="367">
								<tr>
									<td colspan="2" height="21">ԴԱՍԱԽՈՍԱԿԱՆ ՀԱՍՏԻՔՆԵՐ</td>
								</tr>
								<tr>
									<td style="padding:10px; font-size:35px"><p><br />Հաստիք<br /></p></td>
									<td style="font-size:35px"><p><br />'.date("Y").'/'.$aa=(date("Y")+1) .' ուստարում <br /></p></td>
								</tr>
								<tr>
									<td height="20">Ամբիոնի վարիչ</td>
									<td style="font-size:28px"></td>
								</tr>
								<tr>
									<td height="20">Պրոֆեսոր</td>
									<td style="font-size:28px"></td>
								</tr>
								<tr>
									<td height="20">Դոցենտ</td>
									<td style="font-size:28px"></td>
								</tr>
								<tr>
									<td height="20">Ասիստենտ</td>
									<td style="font-size:28px"></td>
								</tr>
								<tr>
									<td height="20">Դասախոս</td>
									<td style="font-size:28px"></td>
								</tr>
								<tr>
									<td height="20">Ընդամենը</td>
									<td style="font-size:28px"></td>
								</tr>
							</table>';
				$ghasg .= 	'<div></div>';
				$ghasg .= 	'<table class="footer"  style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Պրոռեկտոր՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			
			return true;
			
			
	}
	
	
	public function action_print_bashxum() {
		if($this->lib->addons->user->auth->is_correct_type(2) == false && $this->lib->addons->user->auth->is_correct_type(5) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf7.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 7);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/bashxum.jpg', 15, 48, 271, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
		

		$split_array = explode('@##@', $sql);
		$ararka_id = $split_array[0]."<br />";	
		$ahm_id = $split_array[1]."<br />";
		$kurs = $split_array[2]."<br />";
		
		if($this->lib->addons->user->auth->is_correct_type(2) == false) {
			$ambion_id = $split_array[3]."<br />";
		}
		
		
		$user_id = $this->lib->addons->user->auth->id();		
		$db = $this->lib->mysql;
		if($this->lib->addons->user->auth->is_correct_type(5) == false) {
			$ambion_id = $db->result("select ident_id from users where id = ".$user_id." ");
		}
		$ambion = $db->result("select ambion from ambions where id = ".$ambion_id." ");		
		$fakultet_name = $db->result("SELECT fakultet FROM fakultets,ambions WHERE ambions.fakultet_id = fakultets.id and ambions.id = '".$db->escape($ambion_id)."'");
		
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:32px; padding:0px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="852" align="center">	
					<thead>
						<tr class="tr_number"> 
						 <td align="center" width="55">1</td> <td align="center" width="80">2</td><td align="center">3</td><td align="center" width="30">4</td>
						 <td align="center">5</td><td align="center">6</td><td align="center" >7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
						 <td align="center">33</td><td align="center">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
						 <td  align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
						 <td  align="center">43</td><td align="center">44</td><td align="center">45</td>
						 </tr>
					</thead>
					';
					
					if($this->lib->valid->id($ararka_id)) {
						$sql_caval = "SELECT bashxum.*,usucman_dzev.usucman_dzev_name as ahm_id, ararkaner.ararka,fakultets.dasich,
									dasaxosner.anun, dasaxosner.azganun
										FROM bashxum 
												 LEFT JOIN ararkaner ON bashxum.ararka_id =ararkaner.id
												 LEFT JOIN fakultets ON bashxum.facultet_id =fakultets.id
												 LEFT JOIN dasaxosner ON bashxum.dasaxos_id = dasaxosner.id
												 LEFT JOIN usucman_dzev ON bashxum.ahm_id = usucman_dzev.id
												 WHERE bashxum.ambion_id='".$db->escape($ambion_id)."' and
														 ararkaner.id='".$db->escape($ararka_id)."' 
														 ORDER BY bashxum.id";
					
					} else {
					
						$sql_caval = "SELECT bashxum.*,usucman_dzev.usucman_dzev_name as ahm_id, ararkaner.ararka,fakultets.dasich,
									dasaxosner.anun, dasaxosner.azganun
										FROM bashxum 
												 LEFT JOIN ararkaner ON bashxum.ararka_id =ararkaner.id
												 LEFT JOIN fakultets ON bashxum.facultet_id =fakultets.id
												 LEFT JOIN dasaxosner ON bashxum.dasaxos_id = dasaxosner.id
												 LEFT JOIN usucman_dzev ON bashxum.ahm_id = usucman_dzev.id
												 WHERE bashxum.ambion_id='".$db->escape($ambion_id)."' and											 
														 bashxum.ahm_id='".$db->escape($ahm_id)."' and
														 bashxum.kurs='".$db->escape($kurs)."'  
														 ORDER BY bashxum.id";
					}
					//echo $sql_caval;
					$sql_c = $db->query($sql_caval);
						$row_hight = 60;
						$i=1;
						if ($db->num_rows($sql_c) > 0) {
							while($row_caval = $db->assoc($sql_c)) {
								$ghasg .= ' <tr >';
								$ghasg .= ' <td style="font-size:28px" width="55" height="'.$row_hight.'">'.$row_caval['azganun'].' '.$row_caval['anun'].'</td>';
								$ghasg .= ' <td style="font-size:28px" align="left" width="80" >'.$row_caval['ararka'].'</td>';
								$ghasg .= ' <td >'.$row_caval['m_no'].'</td>';
								$ghasg .= ' <td width="30">'.$row_caval['dasich'].'</td>';
								$ghasg .= ' <td >'.$row_caval['masnagit_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['ahm_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kurs'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kisamyak'].'</td>
								<td >'.($row_caval['usanox']==0 ? "" : $row_caval['usanox']).'</td>
								<td >'.($row_caval['hosq']==0 ? "" : $row_caval['hosq']).'</td>
								<td >'.($row_caval['xumb']==0 ? "" : $row_caval['xumb']).'</td>
								<td >'.($row_caval['entaxumb']==0 ? "" : $row_caval['entaxumb']).'</td>
								
								<td >'.($row_caval['jamaqanak']==0 ? "" : $row_caval['jamaqanak']).'</td>
								<td >'.($row_caval['sh_qanak_praktika']==0 ? "" : $row_caval['sh_qanak_praktika']).'</td>
								<td >'.($row_caval['anhatakanjq']==0 ? "" : $row_caval['anhatakanjq']).'</td>
								<td >'.($row_caval['das_up']==0 ? "" : $row_caval['das_up']).'</td>
								<td >'.($row_caval['das_ynd']==0 ? "" : $row_caval['das_ynd']) .'</td>
								<td >'.($row_caval['gorc_up']==0 ? "" : $row_caval['gorc_up']) .'</td>
								<td >'.($row_caval['gorc_ynd']==0 ? "" : $row_caval['gorc_ynd']) .'</td>
								<td >'.($row_caval['lab_up']==0 ? "" : $row_caval['lab_up']).'</td>
								<td >'.($row_caval['lab_ynd']==0 ? "" : $row_caval['lab_ynd']).'</td>
								<td >'.($row_caval['anhatakan']==0 ? "" : $row_caval['anhatakan']) .'</td>
								<td >'.($row_caval['inqnuruyn']==0 ? "" : $row_caval['inqnuruyn']) .'</td>
								<td >'.($row_caval['yntacik_st']==0 ? "" : $row_caval['yntacik_st']) .'</td>
								<td >'.($row_caval['stugarq']==0 ? "" : $row_caval['stugarq']) .'</td>
								<td >'.($row_caval['konsultacia']==0 ? "" : $row_caval['konsultacia']) .'</td>
								<td >'.($row_caval['aknarkayin']==0 ? "" : $row_caval['aknarkayin']) .'</td>
								<td >'.($row_caval['qnnutyun_kis']==0 ? "" : $row_caval['qnnutyun_kis']) .'</td>
								<td >'.($row_caval['qnnutyun_pet']==0 ? "" : $row_caval['qnnutyun_pet']) .'</td>
								<td >'.($row_caval['ka_xek']==0 ? "" : $row_caval['ka_xek']) .'</td>
								<td >'.($row_caval['kap_andamakc']==0 ? "" : $row_caval['kap_andamakc']).'</td>
								<td >'.($row_caval['praktika_us']==0 ? "" : $row_caval['praktika_us']).'</td>
								<td >'.($row_caval['praktika_mank']==0 ? "" : $row_caval['praktika_mank']).'</td>
								<td >'.($row_caval['praktika_hetaz']==0 ? "" : $row_caval['praktika_hetaz']).'</td>
								
								<td >'.($row_caval['avart_ashx']==0 ? "" : $row_caval['avart_ashx']).'</td>
								<td >'.($row_caval['aa_graxos']==0 ? "" : $row_caval['aa_graxos']).'</td>
								<td >'.($row_caval['mt_xek']==0 ? "" : $row_caval['mt_xek']).'</td>
								<td >'.($row_caval['mt_pashtpan']==0 ? "" : $row_caval['mt_pashtpan']).'</td>
								<td >'.($row_caval['ha_xek']==0 ? "" : $row_caval['ha_xek']).'</td>
								<td >'.($row_caval['haycord_xek']==0 ? "" : $row_caval['haycord_xek']).'</td>
								<td >'.($row_caval['aspirant_xek']==0 ? "" : $row_caval['aspirant_xek']).'</td>
								<td >'.($row_caval['ga_stugum']==0 ? "" : $row_caval['ga_stugum']).'</td>
								<td >'.($row_caval['empty']==0 ? "" : $row_caval['empty']).'</td>
								<td >'.($row_caval['dasalsum']==0 ? "" : $row_caval['dasalsum']).'</td>
								<td >'.($row_caval['1_2_kis']==0 ? "" : $row_caval['1_2_kis']).'</td>
								';		
								
								$ghasg .= ' </tr>';
								$i = $i + 1;
							}
						} 
					
			
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			/*
			while($row = $db->assoc($result)) {
				$table[] = $row; 
			}
				*/
			//$view->table = $table;
			//echo $view->run();
			
			

			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			

			
			
	}
	
/////////////////////////////////////////////////


	public function action_print_geted_hs() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'sent_tcpdf.php';
		$res = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 40, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 7);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/sent_hs.jpg', 15, 48, 271, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
		$user_id = $this->lib->addons->user->auth->id();		
		$db = $this->lib->mysql;	
		
		$split_array = explode('@##@', $res);
		$row_hight = $split_array[2];
		$ambion_id = $split_array[1];
		$sql = $split_array[0];

		$ambion = $db->result("select ambion from ambions where id = ".$ambion_id." ");		
		$fakultet_name = $db->result("SELECT fakultet FROM fakultets,ambions WHERE ambions.fakultet_id = fakultets.id and ambions.id = '".$db->escape($ambion_id)."'");
		
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:32px; padding:0px">ԱՅԼ ԱՄԲԻՈՆՆԵՐԻՑ ՍՏԱՑՎԱԾ ԺԱՄԵՐ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="852" align="center">	
					<thead>
						<tr class="tr_number"> 
						 <td align="center" width="55">1</td> <td align="center" width="80">2</td><td align="center">3</td><td align="center" width="30">4</td>
						 <td align="center">5</td><td align="center">6</td><td align="center" >7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
						 <td align="center">33</td><td align="center">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
						 <td  align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
						 <td  align="center">43</td><td align="center">44</td><td align="center">45</td>
						 </tr>
					</thead>
					';
					
					$sql_c = $db->query($sql);
						$i=1;
						if ($db->num_rows($sql_c) > 0) {
							while($row_caval = $db->assoc($sql_c)) {
								//$row_hight = 60;
								$ghasg .= ' <tr >';
								$ghasg .= ' <td style="font-size:28px" width="55" height="'.$row_hight.'">'.$row_caval['ambion'].'</td>';
								$ghasg .= ' <td style="font-size:28px" align="left" width="80" >'.$row_caval['ararka'].'</td>';
								$ghasg .= ' <td >'.($row_caval['m_no']==0 ? "" : "մ").'</td>';
								$ghasg .= ' <td width="30">'.$row_caval['dasich'].'</td>';
								$ghasg .= ' <td >'.$row_caval['masnagit_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['ahm_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kurs'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kisamyak'].'</td>
								<td >'.($row_caval['usanox']==0 ? "" : $row_caval['usanox']).'</td>
								<td >'.($row_caval['hosq']==0 ? "" : $row_caval['hosq']).'</td>
								<td >'.($row_caval['xumb']==0 ? "" : $row_caval['xumb']).'</td>
								<td >'.($row_caval['entaxumb']==0 ? "" : $row_caval['entaxumb']).'</td>
								
								<td >'.($row_caval['jamaqanak']==0 ? "" : $row_caval['jamaqanak']).'</td>
								<td >'.($row_caval['sh_qanak_praktika']==0 ? "" : $row_caval['sh_qanak_praktika']).'</td>
								<td >'.($row_caval['anhatakanjq']==0 ? "" : $row_caval['anhatakanjq']).'</td>
								<td >'.($row_caval['das_up']==0 ? "" : $row_caval['das_up']).'</td>
								<td >'.($row_caval['das_ynd']==0 ? "" : $row_caval['das_ynd']) .'</td>
								<td >'.($row_caval['gorc_up']==0 ? "" : $row_caval['gorc_up']) .'</td>
								<td >'.($row_caval['gorc_ynd']==0 ? "" : $row_caval['gorc_ynd']) .'</td>
								<td >'.($row_caval['lab_up']==0 ? "" : $row_caval['lab_up']).'</td>
								<td >'.($row_caval['lab_ynd']==0 ? "" : $row_caval['lab_ynd']).'</td>
								<td >'.($row_caval['anhatakan']==0 ? "" : $row_caval['anhatakan']) .'</td>
								<td >'.($row_caval['inqnuruyn']==0 ? "" : $row_caval['inqnuruyn']) .'</td>
								<td >'.($row_caval['yntacik_st']==0 ? "" : $row_caval['yntacik_st']) .'</td>
								<td >'.($row_caval['stugarq']==0 ? "" : $row_caval['stugarq']) .'</td>
								<td >'.($row_caval['konsultacia']==0 ? "" : $row_caval['konsultacia']) .'</td>
								<td >'.($row_caval['aknarkayin']==0 ? "" : $row_caval['aknarkayin']) .'</td>
								<td >'.($row_caval['qnnutyun_kis']==0 ? "" : $row_caval['qnnutyun_kis']) .'</td>
								<td >'.($row_caval['qnnutyun_pet']==0 ? "" : $row_caval['qnnutyun_pet']) .'</td>
								<td >'.($row_caval['ka_xek']==0 ? "" : $row_caval['ka_xek']) .'</td>
								<td >'.($row_caval['kap_andamakc']==0 ? "" : $row_caval['kap_andamakc']).'</td>
								<td >'.($row_caval['praktika_us']==0 ? "" : $row_caval['praktika_us']).'</td>
								<td >'.($row_caval['praktika_mank']==0 ? "" : $row_caval['praktika_mank']).'</td>
								<td >'.($row_caval['praktika_hetaz']==0 ? "" : $row_caval['praktika_hetaz']).'</td>
								
								<td >'.($row_caval['avart_ashx']==0 ? "" : $row_caval['avart_ashx']).'</td>
								<td >'.($row_caval['aa_graxos']==0 ? "" : $row_caval['aa_graxos']).'</td>
								<td >'.($row_caval['mt_xek']==0 ? "" : $row_caval['mt_xek']).'</td>
								<td >'.($row_caval['mt_pashtpan']==0 ? "" : $row_caval['mt_pashtpan']).'</td>
								<td >'.($row_caval['ha_xek']==0 ? "" : $row_caval['ha_xek']).'</td>
								<td >'.($row_caval['haycord_xek']==0 ? "" : $row_caval['haycord_xek']).'</td>
								<td >'.($row_caval['aspirant_xek']==0 ? "" : $row_caval['aspirant_xek']).'</td>
								<td >'.($row_caval['ga_stugum']==0 ? "" : $row_caval['ga_stugum']).'</td>
								<td >'.($row_caval['empty']==0 ? "" : $row_caval['empty']).'</td>
								<td >'.($row_caval['dasalsum']==0 ? "" : $row_caval['dasalsum']).'</td>
								<td >'.($row_caval['1_2_kis']==0 ? "" : $row_caval['1_2_kis']).'</td>
								';		
								
								$ghasg .= ' </tr>';
								$i = $i + 1;
							}
						} 
					
			
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			/*
			while($row = $db->assoc($result)) {
				$table[] = $row; 
			}
				*/
			//$view->table = $table;
			//echo $view->run();
			
			

			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			

			
			
	}
	
	
	
	public function action_print_sent_hs() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'sent_tcpdf.php';
		$res = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 40, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 7);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/sent_hs.jpg', 15, 48, 271, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
		

		$split_array = explode('@##@', $res);
		$type = $split_array[3];
		$row_hight = $split_array[2];
		$ambion_id = $split_array[1];
		$sql = $split_array[0];
			
	
		$user_id = $this->lib->addons->user->auth->id();		
		$db = $this->lib->mysql;	
	 		 
		$ambion = $db->result("select ambion from ambions where id = ".$ambion_id." ");		
		$fakultet_name = $db->result("SELECT fakultet FROM fakultets,ambions WHERE ambions.fakultet_id = fakultets.id and ambions.id = '".$db->escape($ambion_id)."'");
		$id = $db->result("select ident_id from users where id = ".$user_id." ");
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:32px; padding:0px">ԱՅԼ ԱՄԲԻՈՆՆԵՐԻՆ ՓՈԽԱՆՑԱԾ ԺԱՄԵՐ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="852" align="center">	
					<thead>
						<tr class="tr_number"> 
						 <td align="center" width="55">1</td> <td align="center" width="80">2</td><td align="center">3</td><td align="center" width="30">4</td>
						 <td align="center">5</td><td align="center">6</td><td align="center" >7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
						 <td align="center">33</td><td align="center">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
						 <td  align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
						 <td  align="center">43</td><td align="center">44</td><td align="center">45</td>
						 </tr>
					</thead>
					';
					
						$sql_c = $db->query($sql);
						$i=1;
						if ($db->num_rows($sql_c) > 0) {
							while($row_caval = $db->assoc($sql_c)) {
								//$row_hight = 60;
								$ghasg .= ' <tr >';
								$ghasg .= ' <td style="font-size:28px" width="55" height="'.$row_hight.'">'.$row_caval['ambion'].'</td>';
								$ghasg .= ' <td style="font-size:28px" align="left" width="80" >'.$row_caval['ararka'].'</td>';
								$ghasg .= ' <td >'.($row_caval['m_no']==0 ? "" : "մ").'</td>';
								$ghasg .= ' <td width="30">'.$row_caval['dasich'].'</td>';
								$ghasg .= ' <td >'.$row_caval['masnagit_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['ahm_id'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kurs'].'</td>';
								$ghasg .= ' <td >'.$row_caval['kisamyak'].'</td>
								<td >'.($row_caval['usanox']==0 ? "" : $row_caval['usanox']).'</td>
								<td >'.($row_caval['hosq']==0 ? "" : $row_caval['hosq']).'</td>
								<td >'.($row_caval['xumb']==0 ? "" : $row_caval['xumb']).'</td>
								<td >'.($row_caval['entaxumb']==0 ? "" : $row_caval['entaxumb']).'</td>
								
								<td >'.($row_caval['jamaqanak']==0 ? "" : $row_caval['jamaqanak']).'</td>
								<td >'.($row_caval['sh_qanak_praktika']==0 ? "" : $row_caval['sh_qanak_praktika']).'</td>
								<td >'.($row_caval['anhatakanjq']==0 ? "" : $row_caval['anhatakanjq']).'</td>
								<td >'.($row_caval['das_up']==0 ? "" : $row_caval['das_up']).'</td>
								<td >'.($row_caval['das_ynd']==0 ? "" : $row_caval['das_ynd']) .'</td>
								<td >'.($row_caval['gorc_up']==0 ? "" : $row_caval['gorc_up']) .'</td>
								<td >'.($row_caval['gorc_ynd']==0 ? "" : $row_caval['gorc_ynd']) .'</td>
								<td >'.($row_caval['lab_up']==0 ? "" : $row_caval['lab_up']).'</td>
								<td >'.($row_caval['lab_ynd']==0 ? "" : $row_caval['lab_ynd']).'</td>
								<td >'.($row_caval['anhatakan']==0 ? "" : $row_caval['anhatakan']) .'</td>
								<td >'.($row_caval['inqnuruyn']==0 ? "" : $row_caval['inqnuruyn']) .'</td>
								<td >'.($row_caval['yntacik_st']==0 ? "" : $row_caval['yntacik_st']) .'</td>
								<td >'.($row_caval['stugarq']==0 ? "" : $row_caval['stugarq']) .'</td>
								<td >'.($row_caval['konsultacia']==0 ? "" : $row_caval['konsultacia']) .'</td>
								<td >'.($row_caval['aknarkayin']==0 ? "" : $row_caval['aknarkayin']) .'</td>
								<td >'.($row_caval['qnnutyun_kis']==0 ? "" : $row_caval['qnnutyun_kis']) .'</td>
								<td >'.($row_caval['qnnutyun_pet']==0 ? "" : $row_caval['qnnutyun_pet']) .'</td>
								<td >'.($row_caval['ka_xek']==0 ? "" : $row_caval['ka_xek']) .'</td>
								<td >'.($row_caval['kap_andamakc']==0 ? "" : $row_caval['kap_andamakc']).'</td>
								<td >'.($row_caval['praktika_us']==0 ? "" : $row_caval['praktika_us']).'</td>
								<td >'.($row_caval['praktika_mank']==0 ? "" : $row_caval['praktika_mank']).'</td>
								<td >'.($row_caval['praktika_hetaz']==0 ? "" : $row_caval['praktika_hetaz']).'</td>
								
								<td >'.($row_caval['avart_ashx']==0 ? "" : $row_caval['avart_ashx']).'</td>
								<td >'.($row_caval['aa_graxos']==0 ? "" : $row_caval['aa_graxos']).'</td>
								<td >'.($row_caval['mt_xek']==0 ? "" : $row_caval['mt_xek']).'</td>
								<td >'.($row_caval['mt_pashtpan']==0 ? "" : $row_caval['mt_pashtpan']).'</td>
								<td >'.($row_caval['ha_xek']==0 ? "" : $row_caval['ha_xek']).'</td>
								<td >'.($row_caval['haycord_xek']==0 ? "" : $row_caval['haycord_xek']).'</td>
								<td >'.($row_caval['aspirant_xek']==0 ? "" : $row_caval['aspirant_xek']).'</td>
								<td >'.($row_caval['ga_stugum']==0 ? "" : $row_caval['ga_stugum']).'</td>
								<td >'.($row_caval['empty']==0 ? "" : $row_caval['empty']).'</td>
								<td >'.($row_caval['dasalsum']==0 ? "" : $row_caval['dasalsum']).'</td>
								<td >'.($row_caval['1_2_kis']==0 ? "" : $row_caval['1_2_kis']).'</td>
								';		
								
								$ghasg .= ' </tr>';
								$i = $i + 1;
							}
						} 
						
						$sql_sum = "SELECT  sum(das_ynd) as das_ynd,     		 sum(gorc_ynd) as gorc_ynd,		   sum(lab_ynd) as lab_ynd,
							sum(anhatakan) as anhatakan, 		sum(inqnuruyn) as inqnuruyn,	  sum(yntacik_st) as yntacik_st, 
							sum(stugarq) as stugarq,     		sum(konsultacia) as konsultacia,  sum(aknarkayin) as aknarkayin, 
							sum(qnnutyun_kis) as qnnutyun_kis,	sum(qnnutyun_pet) as qnnutyun_pet,sum(yntacik_st) as yntacik_st, 
							sum(ka_xek) as ka_xek,				sum(kap_andamakc) as kap_andamakc,sum(praktika_us) as praktika_us,
							sum(praktika_mank) as praktika_mank,sum(praktika_hetaz) as praktika_hetaz,
							sum(avart_ashx) as avart_ashx,		sum(aa_graxos) as aa_graxos, 
							sum(mt_xek) as mt_xek,				sum(mt_pashtpan) as mt_pashtpan,  sum(ha_xek) as ha_xek, 
							sum(haycord_xek) as haycord_xek,	sum(aspirant_xek) as aspirant_xek,sum(ga_stugum) as ga_stugum,
							sum(empty) as empty,	sum(dasalsum) as dasalsum,sum(1_2_kis) as 1_2_kis  
							 
										 FROM caval_sent
									     WHERE caval_sent.ambion_id='".$db->escape($ambion_id)."'
										 and  caval_sent.status_type ='".$db->escape($type)."'";
						$row_sum = $this->lib->mysql->fetch_assoc($sql_sum);
						$ghasg .= ' <tr> ';
						$ghasg .= ' <td  align="center" colspan="15"  >ԸՆԴԱՄԵՆԸ</td>
							<td height="25" ></td> 
							<td >'.($row_sum['das_ynd']==0 ? "" : $row_sum['das_ynd']).'</td>
							<td ></td>   
							<td >'.($row_sum['gorc_ynd']==0 ? "" : $row_sum['gorc_ynd']).'</td>
							<td ></td>
							<td >'.($row_sum['lab_ynd']==0 ? "" : $row_sum['lab_ynd']).'</td>
				
							<td >'.($row_sum['anhatakan']==0 ? "" : $row_sum['anhatakan']).'</td>
							<td >'.($row_sum['inqnuruyn']==0 ? "" : $row_sum['inqnuruyn']).'</td>
							<td >'.($row_sum['yntacik_st']==0 ? "" : $row_sum['yntacik_st']).'</td>
							<td >'.($row_sum['stugarq']==0 ? "" : $row_sum['stugarq']).'</td>
							<td >'.($row_sum['konsultacia']==0 ? "" : $row_sum['konsultacia']).'</td>
							<td >'.($row_sum['aknarkayin']==0 ? "" : $row_sum['aknarkayin']).'</td>
							<td >'.($row_sum['qnnutyun_kis']==0 ? "" : $row_sum['qnnutyun_kis']).'</td>
							<td >'.($row_sum['qnnutyun_pet']==0 ? "" : $row_sum['qnnutyun_pet']).'</td>
							
							<td >'.($row_sum['ka_xek']==0 ? "" : $row_sum['ka_xek']).'</td>
							<td >'.($row_sum['kap_andamakc']==0 ? "" : $row_sum['kap_andamakc']).'</td>
							
							<td >'.($row_sum['praktika_us']==0 ? "" : $row_sum['praktika_us']).'</td>
							<td >'.($row_sum['praktika_mank']==0 ? "" : $row_sum['praktika_mank']).'</td>
							<td >'.($row_sum['praktika_hetaz']==0 ? "" : $row_sum['praktika_hetaz']).'</td>
							
							<td >'.($row_sum['avart_ashx']==0 ? "" : $row_sum['avart_ashx']).'</td>
							<td >'.($row_sum['aa_graxos']==0 ? "" : $row_sum['aa_graxos']).'</td>
							
							<td >'.($row_sum['mt_xek']==0 ? "" : $row_sum['mt_xek']).'</td>
							<td >'.($row_sum['mt_pashtpan']==0 ? "" : $row_sum['mt_pashtpan']).'</td>
							
							<td >'.($row_sum['ha_xek']==0 ? "" : $row_sum['ha_xek']).'</td>
							<td >'.($row_sum['haycord_xek']==0 ? "" : $row_sum['haycord_xek']).'</td>
							
							<td >'.($row_sum['aspirant_xek']==0 ? "" : $row_sum['aspirant_xek']).'</td>
							<td >'.($row_sum['ga_stugum']==0 ? "" : $row_sum['ga_stugum']).'</td>

							<td >'.($row_sum['empty']==0 ? "" : $row_sum['empty']).'</td>
							<td >'.($row_sum['dasalsum']==0 ? "" : $row_sum['dasalsum']).'</td>	
							<td >'.($row_sum['1_2_kis']==0 ? "" : $row_sum['1_2_kis']).'</td>
									
						</tr>';
			
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			/*
			while($row = $db->assoc($result)) {
				$table[] = $row; 
			}
				*/
			//$view->table = $table;
			//echo $view->run();
			
			

			
			
			//$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
			

			
			
	}
	
	
	public function action_print_bernvacq() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'pernvacq_tcpdf.php';
		//die(K_PATH_URL_CACHE);
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 41, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 7);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/bernvacq.jpg', 15, 68, 275, 30, '', '', '', false, 300, '', false, false, 0);
			//------------
			
			
		$split_array = explode('@##@', $sql);
		$dasaxos_id = $split_array[1];
		$height = $split_array[0];
		
		$user_id = $this->lib->addons->user->auth->id();		
		$db = $this->lib->mysql;	
	 	$ambion_id = $db->result("select ident_id from users where id = ".$user_id." ");	 
		$ambion = $db->result("select ambion from ambions where id = ".$ambion_id." ");		
		$fakultet_name = $db->result("SELECT fakultet FROM fakultets,ambions WHERE ambions.fakultet_id = fakultets.id and ambions.id = '".$db->escape($ambion_id)."'");
		
		$dasaxos_sql = $db->query("SELECT anun, azganun, hayranun, gitast, kochum, druyq, pashton from dasaxosner where id = ".$dasaxos_id." ");
		while($dasaxos = $db->assoc($dasaxos_sql)) {
			$dasaxos_name = $dasaxos['azganun'].' ';
			$dasaxos_name .= $dasaxos['anun'].' ';
			$dasaxos_name .= $dasaxos['hayranun'].' ';
			$dasaxos_kochum = $dasaxos['gitast'].' ';
			$dasaxos_kochum .= ', '.$dasaxos['kochum'];
			$dasaxos_kochum .= ', '.$dasaxos['pashton'];
			
			$druyq = $dasaxos['druyq'];
			
		}
			
		$table = array();

		$ghasg = '<style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:29px; padding:0px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԲԵՌՆՎԱԾՈՒԹՅՈՒՆ (ԴԱՍԱԲԱՇԽՈՒՄ)  '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
							<tr>
								<td style="border:none" align="left">
									<p style="font-size:34px; padding:0px">Ազգանուն, անուն, հայրանուն՝ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '.$dasaxos_name.' </p>
									<p style="font-size:30px; padding:0px">Գիտ. աստիճան, կոչում և պաշտոն՝ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '.$dasaxos_kochum.' </p>
									<p style="font-size:30px; padding:0px">Դրույք՝ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '.$druyq.' </p>
								</td>
							</tr>
						</table>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="875" align="center">	
						<tr class="tr_number"> 
							 <td align="center" width="15">1</td> <td align="center" width="60">2</td><td align="center" width="30">3</td><td align="center" width="40">4</td>
							 <td align="center">5</td><td align="center">6</td><td align="center" >7</td>
							 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
							 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
							 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
							 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
							 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
							 <td align="center">33</td><td align="center" bgcolor="#ccc" width="18">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
							 <td align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
							 <td align="center">43</td><td align="center">44</td><td align="center">45</td><td align="center">46</td><td align="center">47</td>
							 <td align="center">48</td><td align="center">49</td><td align="center">50</td><td align="center">51</td><td align="center">52</td>
							 <td align="center">53</td><td align="center">54</td><td align="center">55</td><td align="center">56</td><td align="center">57</td>
							 <td align="center">58</td><td align="center">59</td><td align="center">60</td><td align="center" bgcolor="#ccc" width="18">61</td><td align="center" bgcolor="#ccc" width="17">62</td>
						 </tr>
					';
					//die($this->lib->addons->ambion->get_d_bernvacq($dasaxos_id));
				$ghasg .= $this->lib->addons->ambion->get_d_bernvacq($dasaxos_id, $height);
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			
//echo $ghasg;
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			//Close and output PDF document
			$pdf->Output('Bashxum.pdf', 'I');
	}
	
	public function action_print_caval_fix() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			$pdf->Image($this->app->theme_url().'img/imgs/head-table.jpg', 15, 49, 273, 35, '', '', '', false, 300, '', false, false, 0);
			//------------
			
		$split_array = explode('@##@', $sql);
		$ambion_id = $split_array[0]."<br />";	
		$ahm_id = $split_array[1]."<br />";		
		$kurs = $split_array[2]."<br />";
		$fix = $split_array[3]."<br />";
		$row_hight = $split_array[4];
		
		$ambion = $db->result('select ambion from ambions where id = "'.$db->escape($ambion_id).'"');
		$fakultet = $db->result('select fakultets.fakultet from fakultets, ambions where ambions.id = "'.$db->escape($ambion_id).'" and fakultets.id = ambions.fakultet_id');
		
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet.' ֆակուլտետ, '.$ambion.' ամբիոն </p>
					<p style="font-size:32px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div class="head-text"  style="text-align:center" width="500">
					
				</div>
				<div style="height:100px">
					<div>
						<br /><br/><br /><br/><br /><br/>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="848" align="center">	
						<tr class="tr_number"> 
						 <td align="center" width="15">1</td> <td align="center" width="80">2</td><td align="center" width="40">3</td><td align="center" width="70">4</td>
						 <td align="center" width="25">5</td><td align="center" width="15">6</td><td align="center" width="15">7</td>
						 <td align="center">8</td><td align="center">9</td><td align="center">10</td><td align="center">11</td><td align="center">12</td>
						 <td align="center">13</td><td align="center">14</td><td align="center">15</td><td align="center">16</td><td align="center">17</td>
						 <td align="center">18</td><td align="center">19</td><td align="center">20</td><td align="center">21</td><td align="center">22</td>
						 <td align="center">23</td><td align="center">24</td><td align="center">25</td><td align="center">26</td><td align="center">27</td>
						 <td align="center">28</td><td align="center">29</td><td align="center">30</td><td align="center">31</td><td align="center">32</td>
						 <td align="center">33</td><td align="center">34</td><td align="center">35</td><td align="center">36</td><td align="center">37</td>
						 <td  align="center">38</td><td align="center">39</td><td align="center">40</td><td align="center">41</td><td align="center">42</td>
						</tr>';
				//$ghasg .= $this->lib->addons->ambion->get_d_bernvacq($dasaxos_id, $height);	
				$ghasg .= $this->lib->addons->ambion->get_d_view_caval_fix($ambion_id, $ahm_id, $kurs, $fix, $row_hight);
					
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
	}
	
	
	public function action_print_grutyunner() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			//$pdf->Image($this->app->theme_url().'img/imgs/head-table.jpg', 15, 49, 273, 35, '', '', '', false, 300, '', false, false, 0);
			//------------
			
		$split_array = explode('@##@', $sql);
		$proffesion = $split_array[0];	
		$usucman_dzev = $split_array[1];		
		$fakultet = $split_array[2];
		$graf_type = $split_array[3];
		
		//$ambion = $db->result('select ambion from ambions where id = "'.$db->escape($ambion_id).'"');
		$fakultet_name = $db->result('select fakultet from fakultets where fakultets.id = "'.$db->escape($fakultet).'"');
		
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ,  ամբիոն </p>
					<p style="font-size:32px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div class="head-text"  style="text-align:center" width="500">
					
				</div>
				<div style="height:100px">
					<div>
					</div>
				</div>
				</div>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<table class="table_st" cellspacing="0" cellpadding="0" width="848" align="center" border="1" style="font-size:38px">	
						<tr class="tr_number"> 
						 <td align="center" >Կուրսը</td> <td align="center" >Ուսանողների թիվը</td>
						 <td align="center" >Կիսամյակ</td><td align="center" >Կուրսային աշխատանք /Ուս. Քանակը/</td>
						 <td align="center" >Ամբիոն (դասիչ)</td>
						</tr>';
				//$ghasg .= $this->lib->addons->ambion->get_d_bernvacq($dasaxos_id, $height);	
				$ghasg .= $this->lib->addons->usmas->get_view_bashx_graf($proffesion, $usucman_dzev, $fakultet, $graf_type);
					
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
	}
	
	
	public function action_print_foreign_languages() {
		if($this->lib->addons->user->auth->is_correct_type(5) == false && $this->lib->addons->user->auth->is_correct_type(2) == false) {
			$this->app->error_404('Page not found');	
		}
		
		$db = $this->lib->mysql;
		//$this->app->set_template('students.view');
		//$view = $this->load_view('view_students');
		
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'config' . TK_DS . 'lang' . TK_DS . 'eng.php';
		require_once TK_PATH . 'addons' . TK_DS . 'print' . TK_DS . 'tcpdf.php';
		$sql = base64_decode($this->lib->url->params('data'));
	
	
	
		// create new PDF document
			$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false);
			
			
			// set document information
			$pdf->SetCreator(PDF_CREATOR);

			// set default header data
			$pdf->SetHeaderData('', PDF_HEADER_LOGO_WIDTH);

			// set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			//set margins
			$pdf->SetMargins(15, 45, PDF_MARGIN_RIGHT);
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 21);

			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			//set some language-dependent strings
			$pdf->setLanguageArray($l);

			// ---------------------------------------------------------
			
			$pdf->setCellPaddings(7, 5, 5, 5);

			// set default font subsetting mode
			$pdf->setFontSubsetting(true);

			// set font
			$pdf->SetFont('freeserif', '', 8);

			// add a page
			$pdf->AddPage();
	
			$pdf->SetXY(12, 5);
			
			//image on head page 
			//$pdf->Image($this->app->theme_url().'img/imgs/head-table.jpg', 15, 49, 273, 35, '', '', '', false, 300, '', false, false, 0);
			//------------
			
		$split_array = explode('@##@', $sql);
		$proffesion = $split_array[0];	
		$usucman_dzev = $split_array[1];		
		$fakultet = $split_array[2];
		$graf_type = $split_array[3];
		
		//$ambion = $db->result('select ambion from ambions where id = "'.$db->escape($ambion_id).'"');
		$fakultet_name = $db->result('select fakultet from fakultets where fakultets.id = "'.$db->escape($fakultet).'"');
		
			
			//$ghasg = '';
			$table = array();
			//$view = $this->load_view('view_caval'); 
			$ghasg = '';
			$ghasg .= ' <style>
						table {
							width:100%;
							border-spacing: 2px 4px;
						}
						   
						
						td {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #000;
							/*padding:2px;*/
						}
						
						th {
							vertical-align:middle;
							background: #F9FBFC;  
							padding: 2px 5px 2px 5px;
							color:#000;
							border:1px solid #575757;
							/*padding:2px;*/
						}
						
						tr {
							background-color:#fff;
							border:1px solid #09C;
						}
						
						tr.tr_style2{
							border:2px solid #999;
							background:#d2d4d6;
							height:50px;
							text-align:center;
						}

						table.table_st{
							border-spacing:3px 3px;
						}   
						
						.title{
							padding:0px;
							color:#666;
							border-bottom:3px  solid #575757;
							background:#eee;
							height:60px;
							text-align:center;
						}
						
						.vt {
							-webkit-transform: rotate(-90deg); 
							-moz-transform: rotate(-90deg);
						}

						.sub-title{
							height:40px;
							border-bottom:3px  solid #575757;
							text-align:center;
						}	
						</style>
						<table  align="center" >
							<tr>
								<td width="750" style="border:none">
									<p style="font-size:large">ՀՀ ԿՐԹՈՒԹՅԱՆ ԵՎ ԳԻՏՈՒԹՅԱՆ ՆԱԽԱՐԱՐՈՒԹՅՈՒՆ <br />
													ԽԱՉԱՏՈՒՐ ԱԲՈՎՅԱՆԻ ԱՆՎԱՆ ՀԱՅԿԱԿԱՆ ՊԵՏԱԿԱՆ ՄԱՆԿԱՎԱՐԺԱԿԱՆ ՀԱՄԱԼՍԱՐԱՆ </p>
					<p style="font-size:30px">'.$fakultet_name.' ֆակուլտետ,  ամբիոն </p>
					<p style="font-size:32px">ՊՐՈՖԵՍՈՐԱԴԱՍԱԽՈՍԱԿԱՆ ԱՆՁՆԱԿԱԶՄԻ ՈՒՍՈՒՄՆԱԿԱՆ ԱՇԽԱՏԱՆՔՆԵՐԻ ԾԱՎԱԼԸ '.date("Y").'-'.$aa=(date("Y")+1) .' ՈՒՍՈՒՄՆԱԿԱՆ ՏԱՐԻ</p>
								</td>
		
								<td width="200" style="border:none">
									<p>Հաստատում եմ</p>
									<p>պրոռեկտոր ___________________</p>
									<p>"___" _________________'.date("Y").'թ.</p>
								</td>
							</tr>
						</table>
				<div class="head-text"  style="text-align:center" width="500">
					
				</div>
				<div style="height:100px">
					<div>
					</div>
				</div>
				</div>
				<table class="table_st" cellspacing="0" cellpadding="0" width="848" align="center" border="1" style="font-size:38px">	
						<tr class="tr_number"> 
						 <td align="center" >Կուրսը</td> <td align="center" >Ուսանողների թիվը</td>
						 <td align="center" >Կիսամյակ</td><td align="center" >Կուրսային աշխատանք /Ուս. Քանակը/</td>
						 <td align="center" >Ամբիոն (դասիչ)</td>
						</tr>';
				//$ghasg .= $this->lib->addons->ambion->get_d_bernvacq($dasaxos_id, $height);	
				$ghasg .= $this->lib->addons->usmas->get_view_bashx_graf($proffesion, $usucman_dzev, $fakultet, $graf_type);
					
				$ghasg .= 	'</table>';
				$ghasg .= 	'<div><br /><br /></div>';
				$ghasg .= 	'<table class="footer" style="text-align:center; padding:none; font-size:32px" width="967">
								<tr>
									<td style="border:none">Դեկան՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">Ամբիոնի վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
									<td style="border:none">ՄԹԲ վարիչ՝ &nbsp;&nbsp; ________________________________________</td>
								</tr>
								<tr>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
									<td style="border:none; font-size:28px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ստորագրություն, անուն, ազգանուն</td>
								</tr>
							</table>';
			
			$pdf->writeHTML($ghasg, true, false, false, false, '');
			
			//Close and output PDF document
			$pdf->Output('example.pdf', 'I');
	}
} 
?>
