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
          <td width="200" valign="top"><?php include ("left_menu.php"); ?>
          </td>
          <td valign="top"><div id=content_headline>
              <?php include ("update.php"); ?>
              <hr>
            </div>
              <div id=td_content>
                <iframe src="https://www.google.com/calendar/embed?height=300&amp;wkst=1&amp;bgcolor=%23FFFFFF&amp;src=theson.viethan%40gmail.com&amp;color=%232952A3&amp;ctz=Europe%2FLondon" style=" border-width:0 " width="560" height="420" frameborder="0" scrolling="no"></iframe>
                <p><br>
                </p>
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