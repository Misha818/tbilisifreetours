						<?if($this->s_count != 0 || $this->kurs == 1) { ?>
						<tr class="tr_style2"  style="height:35px">
								
							<td align="left" style="padding-left:3px"><?=$this->masnagitutiun?></td>
							<td style="text-align:center"><?=$this->kurs?></td>
							
							<td width="50" style="text-align:center"><?=($this->s_count==0 ? "" : $this->s_count)?></td>
							<?
								if ($this->show_h) {
									?>
									<td width="30" style="text-align:center" rowspan="<?=$this->hosq_cnt?>"><?=(($this->student_cnt==0 ) ? $this->s_count : $this->student_cnt)?></td>
									<?
								}
							?>
							<td style="text-align:center"><?=($this->h_count==0 ? "" : $this->h_count)?></td>
							<?
								if ($this->show_h) {
									?>
									<td style="text-align:center" rowspan="<?=$this->hosq_cnt?>"><?=($this->notproff_h_count==0 ? "" : $this->notproff_h_count)?></td>
									<?
								}
							?>
							<td style="text-align:center"><?=($this->g_count==0 ? "" : $this->g_count)?></td>
							<?
								if ($this->show_g) {
									?>
									<td style="text-align:center" rowspan="<?=$this->group_cnt?>"><?=($this->notproff_g_count==0 ? "" : $this->notproff_g_count)?></td>
									<?
								}
							?>
							<td style="text-align:center"><?=($this->sg_count==0 ? "" : $this->sg_count)?></td>
							<?
								if ($this->show_sg) {
									?>
									<td style="text-align:center" rowspan="<?=$this->sg_cnt?>"><?=($this->notproff_sg_count==0 ? "" : $this->notproff_sg_count)?></td>
									<?
								}
							?>
							
						</tr>
						<?}?>