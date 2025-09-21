<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style1 {
	font-size: 36px;
	color: #CC33CC;
}
.style2 {
	font-size: 36px;
	color: #CC3399;
	font-style: italic;
}
.style3 {
	font-size: 18px;
	font-style: italic;
	font-weight: bold;
}
<!--
.btn{
  background-color: #4CAF50;       /* Green color */
  color: white;                    /* Text color */
  padding: 15px 30px;              /* Make it bigger */
  border: none;                    /* No ugly border */
  font-size: 20px;                 /* Bigger text */
  font-weight: bold;
  border-radius: 10px;             /* Rounded corners */
  box-shadow: 0 5px #2d6a33;       /* This is the shadow that makes it pop */
  cursor: pointer;                 /* Mouse changes to hand */
  transition: all 0.1s ease-in-out;
}
.btn:active {
  box-shadow: 0 2px #2d6a33;       /* Less shadow when you press it */
  transform: translateY(3px);      /* Moves down a little */
}
.btn a {
	text-decoration:none;
	color:white;
	text-align:center;
	
}

-->
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="Mobileup.php">
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" bordercolor="#F0F0F0" bgcolor="#CCFFCC">
  <!--DWLayoutTable-->
  <tr>
    <td width="255" height="240" valign="top"><img src="mobile logo.jpg" width="100%" height="240" /></td>
    <td colspan="2" valign="top"><img src="banner.jpg" width="100%" height="240" /></td>
    <td width="2"></td>
  </tr>
  <tr>
    <td height="53" colspan="3" valign="top"><table width="100%" height="54" border="0">
      <tr>
        <td><div align="center" class="btn"><a href="Mobileadd.html">Mobile Add</a></div></td>
        <td><div align="center" class="btn"><a href="Mobileup.html">Mobile Update</a></div></td>
        <td><div align="center" class="btn"><a href="Mobilede.html">Mobile Delete</a></div></td>
        <td><div align="center" class="btn"><a href="Mobileve.php">Mobile view</a></div></td>
      </tr>
    </table></td>
    <td></td>
  </tr>
  <tr>
    <td colspan="2" rowspan="2" valign="top"><img src="1.jpg" width="360" height="208" /></td>
    <td width="634" height="93" valign="top"><div align="center" class="style1">
      <p align="center"><em>Mobile View </em></p>
      </div></td>
    <td></td>
  </tr>
  <tr>
    <td rowspan="3" valign="top"> 
      <p align="justify"><br />
      </p>
      <?php
mysql_connect("localhost","root","") or die("Connection Error");
mysql_select_db("mbregistration") or die ("Database Error");
$sel=mysql_query("select*from mbreg") or die ("Table Error");
?>
<center><h1>Registration</h1>
<table border="1" width="50" height="50">
<tr>
<th width="22%">Mobile Id</th>
<th width="16%">Name</th>
<th width="10%">Qty</th>
<th width="13%">Price</th>
<th width="13%">Total</th>
<th width="26%">Upload img</th>
</tr>
<?php
while($row=mysql_fetch_array($sel))
{
?>
<tr>
<td><?php print $row['mobileid'];?></td>
<td><?php print $row['name'];?></td>
<td><?php print $row['qty'];?></td>
<td><?php print $row['price'];?></td>
<td><?php print $row['total'];?></td>
<td>
<img src="home/<?php print $row['img'];?>"hight="400" width="300" />

</td>

<?php
}
?>
</tr>
</table>
      <p align="justify"><br />
          <br />
        </p></td>
    <td height="49"></td>
  </tr>
  <tr>
    <td height="153" colspan="2" valign="top"><img src="3.jpg" width="360" height="208" /></td>
    <td></td>
  </tr>
  <tr>
    <td colspan="2" rowspan="2" valign="top"><img src="2.jpg" width="360" height="208" /></td>
    <td height="129"></td>
  </tr>
  
  
  <tr>
    <td height="49" valign="top">
      <p align="justify">&nbsp;</p>      <p align="justify" class="style2">About Us @ruban Copyright 2025 </p></td><td></td>
  </tr>
  <tr>
    <td height="1"></td>
    <td width="105"></td>
    <td><div align="justify"></div></td>
    <td></td>
  </tr>
</table>
  </form>
</body>
</html>
