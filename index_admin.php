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
              <h1>Management page</h1>
              <hr>
            </div>
              <div id=td_content>
                <form name="form1" method="post" action="">
				<fieldset><legend>Change password</legend>
                    
                    <table width="100%"  border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td width="32%">Old password </td>
                        <td width="68%"><input type="text" name="old_password"></td>
                      </tr>
                      <tr>
                        <td>New password</td>
                        <td><input type="text" name="new_password"></td>
                      </tr>
                      <tr>
                        <td>Confirm password</td>
                        <td><input type="text" name="confirmed_password"></td>
                      </tr>
                    </table>
                    
				  </fieldset>
                </form>                  
                <p><br>
                </p>
                <p>  Add new user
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