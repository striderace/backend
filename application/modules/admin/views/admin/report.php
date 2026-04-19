<?php
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
//header("Content-Type: application/force-download");
header("Content-Type: application/octet-stream");
//header("Content-Type: application/vnd.ms-excel;charset=UTF-8");
header("Content-Type: application/download");
header("Content-Disposition: attachment; filename=".date('Y-m-d')."_User_list.xls");

?>
<table cellpadding="0" cellspacing="0" border="0" class="table table-bordered">
<thead>
    <tr>
      <td colspan="8" align="center"><font size="5">Customer List</font></td>
    </tr>
    
    <tr>
    <th>Id</th>
    <th >Name</th>
    <th >Email</th>
    <th >Mobile Number</th>
    <th >City</th>
    <th >Login</th>
    <th >Last Login</th>
</tr>
</thead>
<tbody>
<?php 
if(!empty($data_list))
{
  foreach ($data_list as $key => $row){  ?>
    <tr class="gradeX odd">
        <td><strong><?php echo $key+1;?></strong></td>
        <th><?php echo $row['name']; ?></th>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['mobile']; ?></td>
        <td><?php if($row['login'] == 'login'){ echo 'Login';}else{ echo 'Logout';} ?></td>
        <td><?php if($row['last_login'] == '0000-00-00 00:00:00'){ echo '';}else{ echo date('m-d-Y H:i:s',strtotime($row['last_login']));} ?></td>
    </tr>
<?php } }?> 
</tbody>
</table>