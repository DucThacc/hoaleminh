<?php include ("db_connect.php"); ?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="css/style.css" rel="stylesheet" type="text/css" />
<title>Le Minh Hoa</title>
<script type="text/javascript">
function writeText(txt)
{
document.getElementById("table_menu").innerHTML=txt;
}
</script>

</head>

<body>
<div align="center">
<table border="0" width="1000" cellspacing="0" cellpadding="0" align="center" style="border:solid 0px #EAE6E6;">
  <tr>
    <?php include ("header.php"); ?>
  </tr>
  <tr>
    <?php include ("menu.php"); ?>
	
  </tr>
  <tr>
    <td height="100%" valign="top">
	<table width="100%" height="600" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
        <tr>
          <td width="200" valign="top"><?php include ("left_menu_admin.php"); ?>
          </td>
          <td valign="top"><div id=content_headline>
              <?php include ("update.php"); ?>
              <hr>
            </div>
              <div id=td_content>
                
                <p><?php include ("publication_list.php"); ?>
                </p>
                <form name="form1" method="post" action="publication_addForm.php">
                  <input type="submit" name="Submit" value="Add">
                  <input type="button" name="Remove" value="Remove" onClick="window.location.href='publication_removeForm.php';">
                  <input type="button" name="Update" value="Update">
                </form>
                <p>&nbsp;                </p>
                <p>  
            </div></td>
          <td width="200" valign="top"><?php include ("right_menu.php"); ?>
          </td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <?php include("footer.php"); ?>
  </tr>
</table>
</div>
</body>

</html>
<?php include ("db_disconnect.php"); ?>