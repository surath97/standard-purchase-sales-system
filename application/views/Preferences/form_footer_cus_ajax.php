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
                      <td><input type="text" class="form-control" disabled value="NBT"/></td>
                      <td><center><input type="checkbox" value="1" name="nbt" <?php if($frmCus[0]->nbt=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="nbttitle" value="<?php if($frmCus[0]->nbttitle==""){ }else{echo $frmCus[0]->nbttitle;}?>" /></td>
                  </tr>
                  
                  <tr>
                      <td><input type="text" class="form-control" disabled value="VAT"/></td>
                      <td><center><input type="checkbox" value="1" name="vat" <?php if($frmCus[0]->vat=="1"){echo "checked";}?>/></center></td>
                      <td><input type="text" class="form-control" name="vattitle" value="<?php if($frmCus[0]->vattitle==""){ }else{echo $frmCus[0]->vattitle;}?>" /></td>
                  </tr>
                 
                  
              </tbody>
              
              
          </table>