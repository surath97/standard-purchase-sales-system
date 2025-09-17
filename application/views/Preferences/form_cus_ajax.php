 <table class="col-sm-7 table pull-right" style="width:76%;">
              <thead>
                  <tr>
                      <th>Default</th>
                      <th>Value</th>
                      <th>Title</th>
                  </tr>
              </thead>
              
              <tbody>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Order By"/></td>
                      <td><center><input type="checkbox" value="1" name="orderby" <?php if($frmCus[0]->orderBy=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="orderbytitle" value="<?php if($frmCus[0]->orderBytitle==""){ }else{echo $frmCus[0]->orderBytitle;}?>" /></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Checked By"/></td>
                      <td><center><input type="checkbox" value="1" name="chkby" <?php if($frmCus[0]->checkedBy=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="chkbytitle" value="<?php if($frmCus[0]->checkedBytitle==""){ }else{echo $frmCus[0]->checkedBytitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Buyer"/></td>
                      <td><center><input type="checkbox" value="1" name="buyer" <?php if($frmCus[0]->buyer=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="buyertitle" value="<?php if($frmCus[0]->buyertitle==""){ }else{echo $frmCus[0]->buyertitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Ship Via"/></td>
                      <td><center><input type="checkbox" value="1" name="shipvia" <?php if($frmCus[0]->shipVia=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="shipviatitle" value="<?php if($frmCus[0]->shipViatitle==""){}else{echo $frmCus[0]->shipViatitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Po No"/></td>
                      <td><center><input type="checkbox" value="1" name="pono" <?php if($frmCus[0]->poNo=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="ponotitle" value="<?php if($frmCus[0]->poNotitle==""){}else{echo $frmCus[0]->poNotitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Other 3"/></td>
                      <td><center><input type="checkbox" value="1" name="other3" <?php if($frmCus[0]->other3=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="other3title" value="<?php if($frmCus[0]->other3title==""){ }else{echo $frmCus[0]->other3title;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Expected Date"/></td>
                      <td><center><input type="checkbox" value="1" name="expdate"  <?php if($frmCus[0]->expDate=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="expdatetitle" value="<?php if($frmCus[0]->expDatetitle==""){ }else{echo $frmCus[0]->expDatetitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Job No"/></td>
                      <td><center><input type="checkbox" value="1" name="jobno" <?php if($frmCus[0]->jobNo=="1"){echo "checked";}?> /></center></td>
                      <td><input type="text" class="form-control" name="jobnotitle" value="<?php if($frmCus[0]->jobNotitle==""){ }else{echo $frmCus[0]->jobNotitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Attent"/></td>
                      <td><center><input type="checkbox" value="1" name="attent" <?php if($frmCus[0]->attent=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="attenttitle" value="<?php if($frmCus[0]->attenttitle==""){ }else{echo $frmCus[0]->attenttitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Terms"/></td>
                      <td><center><input type="checkbox" value="1" name="terms" <?php if($frmCus[0]->terms=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="termstitle" value="<?php if($frmCus[0]->termstitle==""){}else{echo $frmCus[0]->termstitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Due Date"/></td>
                      <td><center><input type="checkbox" value="1" name="duedate" <?php if($frmCus[0]->dueDate=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="duedatetitle" value="<?php if($frmCus[0]->dueDatetitle==""){ }else{echo $frmCus[0]->dueDatetitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Deliver To"/></td>
                      <td><center><input type="checkbox" value="1" name="delto" <?php if($frmCus[0]->deliverTo=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="deltotitle" value="<?php if($frmCus[0]->deliverTotitle==""){}else{echo $frmCus[0]->deliverTotitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="FOB"/></td>
                      <td><center><input type="checkbox" value="1" name="fob" <?php if($frmCus[0]->fob=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="fobtitle" value="<?php if($frmCus[0]->fobtitle==""){ }else{echo $frmCus[0]->fobtitle;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Other 1"/></td>
                      <td><center><input type="checkbox" value="1" name="other1" <?php if($frmCus[0]->other1=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="other1title"value="<?php if($frmCus[0]->other1title==""){ }else{echo $frmCus[0]->other1title;}?>"/></td>
                  </tr>
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Other 2"/></td>
                      <td><center><input type="checkbox" value="1" name="other2" <?php if($frmCus[0]->other2=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="other2title" value="<?php if($frmCus[0]->other2title==""){ }else{echo $frmCus[0]->other2title;}?>"/></td>
                  </tr>
              </tbody>
              
              
          </table>