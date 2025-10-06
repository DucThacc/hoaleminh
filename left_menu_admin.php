<table border="0" width="200" height="100%" cellspacing="0" cellpadding="0">
					<tr height="25">
						<td id="left_menu_header">My Menu</td>
						<td ><img src="images/corner.gif" width=15 height="25"></td>
					</tr>
					<tr>
						<td id="left_menu_content">
						
                        <h2>&nbsp;</h2>
						<div id="left_menu_subcontent">
						  <ul>
						    <li><a href="research_profiles.php">Research Profiles</a></li>								
					      
						<li><a href="teaching.php">Teaching</a></li>
						<li><a href="grants.php">Grants & Awards</a></li>
						
						<li><a href="publication_admin.php">Publications</a> </li>
						
						<li><a href="collaborations.php">Collaborations</a></li>
												
					        
						  </ul>
						</div>
						
						<h2>My logon</h2>
						<div id="left_menu_subcontent">
						<form action="logout.php" method="post">
						<table>
						<tr>
						<td>Username</td>
						<td><?php echo "admin" ?></td>
						</tr>
						<tr>
						<td>Logon at </td>
						<td><?php
 								$my_t=getdate(date("U"));
 								print("$my_t[weekday], $my_t[month] $my_t[mday], $my_t[year]");
 						?></td>
						</tr>
						</table>
						
						  <input type="submit" name="Submit" value="Log out">
						</form>   
						</div>						
					  </td>
						<td bgcolor="#F2F2F2">&nbsp;</td>

</table>
<table border="0" width="200" cellspacing="0" cellpadding="0" bgcolor="#F2F2F2">
<tr> 
<td>&nbsp;  </td>
</tr>
</table>