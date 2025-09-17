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
                      <td><input type="text" class="form-control" disabled value="Discount"/></td>
                      <td><center><input type="checkbox" value="1" name="discount" <?php if($frmCus[0]->discount=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="discounttitle" value="<?php if($frmCus[0]->discounttitle==""){ }else{echo $frmCus[0]->discounttitle;}?>" /></td>
                  </tr>
                  
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Site"/></td>
                      <td><center><input type="checkbox" value="1" name="site" <?php if($frmCus[0]->site=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="sitetitle" value="<?php if($frmCus[0]->sitetitle==""){ }else{echo $frmCus[0]->sitetitle;}?>" /></td>
                  </tr>
                 
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Class"/></td>
                      <td><center><input type="checkbox" value="1" name="class" <?php if($frmCus[0]->class=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="classtitle" value="<?php if($frmCus[0]->classtitle==""){ }else{echo $frmCus[0]->classtitle;}?>" /></td>
                  </tr>
                  
                  <tr>
                      <td><input type="text" class="form-control" disabled value="Unit"/></td>
                      <td><center><input type="checkbox" value="1" name="unit" <?php if($frmCus[0]->unit=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="unittitle" value="<?php if($frmCus[0]->unittitle==""){ }else{echo $frmCus[0]->unittitle;}?>" /></td>
                  </tr>
                  
              </tbody>
              
              
          </table>