<?php
session_start();

if(isset($_POST['formSubmit']))
{
	$name=$_POST['name'];
}
	
if(empty($name)==true){
	echo '<FORM METHOD=post>
	Please Enter Name: <input type=text name=name>
	<input type=submit name=formSubmit value=Submit>
	</FORM>';
	}

if(isset($_post) && $_post['name']=== 'name')
{$_SESSION['name']=true;
}
if($_REQUEST['name']){
	$_SESSION['name']=$_REQUEST['name'];
}
echo "Entered Name: [$_SESSION[name]]";
session_commit();

echo "<br>"
?>
<a href='logout.php'>Logout Here</a>
<?php