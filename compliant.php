<?php
$servername="localhost";
$username="root";
$password="";
$dbname="compliantform";
$link=mysqli_connect($servername,$username,$password,$dbname);
$con=mysqli_select_db($link,$dbname);

if($con)
{
	echo("Registration Page");
}
else
{
	die("connection failed because" .mysqli_connect_error());
}
?>

<html>
<head><title>Registration  Form</title></head>
<body><center>
<h1>COMPLIANT DETAIL</h1>
<form name="form1" action="" method="post">
<table>
<tr>
<td>username</td>
<td><input type="text" name="username"></td>
</tr>
<tr>
<td>city</td>
<td><input type="text" name="city"></td>
</tr>
<tr>
<td>email</td>
<td><input type="email" name="email"></td>
</tr>
<tr>
<td>address</td>
<td><input type="address" name="address"></td>
</tr>
<tr>
<td>phone</td>
<td><input type="phone" name="phone"></td>
</tr>
<tr>
<td>fathername</td>
<td><input type="text" name="fathername"></td>
</tr>
<tr>
<td>mothername</td>
<td><input type="text" name="mothername"></td>
</tr>
<tr>
<td>age</td>
<td><input type="age" name="age"></td>
</tr>
<tr>
<td>casedetail</td>
<td><input type="casedetail" name="casedetail"></td>
</tr>
<tr>
<td>gender</td>
<td><input type="text" name="gender"></td>
</tr>
<td colspan ="2" align="center">
<input type="submit" name="submit1" value="insert">
<input type="submit" name="submit2" value="delete">
<input type="submit" name="submit3" value="update">
<input type="submit" name="submit4" value="display">
<input type="submit" name="submit5" value="search">
</td>
</tr>
</table>
</form></center>
</body>
</html>


<?php
if(isset($_POST["submit1"]))
{
mysqli_query($link,"insert into registrationpage values('$_POST[username]','$_POST[city]','$_POST[email]','$_POST[address]','$_POST[phone]','$_POST[fathername]','$_POST[mothername]','$_POST[age]','$_POST[casedetail]','$_POST[gender]')");
echo"Record inserted successfully";
}
if(isset($_POST["submit2"]))
{
mysqli_query($link,"delete from registrationpage where username='$_POST[username]'");
echo"Record deleted dsuccessfully";
}
if(isset($_POST["submit3"]))
{
mysqli_query($link,"update  registrationpage set username='$_POST[city]' where username='$_POST[username]'");
}

if(isset($_POST["submit4"]))
{
$res=mysqli_query($link,"select * from registrationpage");
echo"<table border=1>";
     echo"<tr>";
     echo"<th>"; echo"name";  echo"</th>";
	 echo"<th>"; echo"city";  echo"</th>";
	 echo"<th>"; echo"email"; echo"</th>";
	 echo"<th>"; echo"address"; echo"</th>";
	 echo"<th>"; echo"phone"; echo"</th>";
	 echo"<th>"; echo"fathername"; echo"</th>";
	 echo"<th>"; echo"mothername"; echo"</th>";
	 echo"<th>"; echo"age"; echo"</th>";
	 echo"<th>"; echo"casedetail"; echo"</th>";
	 echo"<th>"; echo"gender"; echo"</th>";
	 echo"</tr>";
while($row=mysqli_fetch_array($res))
{
	echo"<tr>";
	echo"<td>"; echo $row["username"]; echo"</td>";
	echo"<td>"; echo $row["city"]; echo"</td>";
	echo"<td>"; echo $row["email"]; echo"</td>";
	echo"<td>"; echo $row["address"]; echo"</td>";
	echo"<td>"; echo $row["phone"]; echo"</td>";
	echo"<td>"; echo $row["fathername"]; echo"</td>";
	echo"<td>"; echo $row["mothername"]; echo"</td>";
	echo"<td>"; echo $row["age"]; echo"</td>";
	echo"<td>"; echo $row["casedetail"]; echo"</td>";
	echo"<td>"; echo $row["gender"]; echo"</td>";
	echo"</tr>";
}
echo"</table>";
}
if(isset($_POST["submit5"]))
{
$res=mysqli_query($link,"select * from registrationpage where username='$_POST[username]'");
echo"<table border=1>";
     echo"<tr>";
	 echo"<th>"; echo"name"; echo"</th>";
	 echo"<th>"; echo"city"; echo"</th>";
	 echo"<th>"; echo"email"; echo"</th>";
	 echo"<th>"; echo"address"; echo"</th>";
	 echo"<th>"; echo"phone"; echo"</th>";
	 echo"<th>"; echo"fathername"; echo"</th>";
	 echo"<th>"; echo"mothername"; echo"</th>";
	 echo"<th>"; echo"age"; echo"</th>";
	 echo"<th>"; echo"casedetail"; echo"</th>";
	 echo"<th>"; echo"gender"; echo"</th>";
	 echo"</tr>";
while($row=mysqli_fetch_array($res))
{
	echo"<tr>";
	echo"<td>"; echo $row["username"]; echo"</td>";
	echo"<td>"; echo $row["city"]; echo"</td>";
	echo"<td>"; echo $row["email"]; echo"</td>";
	echo"<td>"; echo $row["address"]; echo"</td>";
	echo"<td>"; echo $row["phone"]; echo"</td>";
	echo"<td>"; echo $row["fathername"]; echo"</td>";
	echo"<td>"; echo $row["mothername"]; echo"</td>";
	echo"<td>"; echo $row["age"]; echo"</td>";
	echo"<td>"; echo $row["casedetail"]; echo"</td>";
	echo"<td>"; echo $row["gender"]; echo"</td>";
	echo"</tr>";
}
echo"</table>";
}
?>