<html>
<head>
<title>view compliant page</title>
<link rel="stylesheet" href="lawerlog.css">
</head>
<body><center>
<h1>compliant details</h1>
<hr/>
<table class="content-table" border="3">
<tr>
<th>username</th>
<th>city</th>
<th>email</th>
<th>address</th>
<th>phone</th>
<th>fathername</th>
<th>mothername</th>
<th>age</th>
<th>casedetail</th>
<th>gender</th>
</tr>
<?php
$con=mysqli_connect("localhost","root","","compliantform");
if($con->connect_error){
die("connection failed:".$con->connect_error);
}

$sql="SELECT username,city,email,address,phone,fathername,mothername,age,casedetail,gender from registrationpage";
$result=$con->query($sql);

if($result->num_rows >0)
{
while($row=$result->fetch_assoc())
{
echo "<tr><td>".$row["username"]."</td><td>".$row["city"]."</td><td>".$row["email"]."</td><td>".$row["address"]."</td><td>".$row["phone"]."</td><td>".$row["fathername"]."</td><td>".$row["mothername"]."</td><td>".$row["age"]."</td><td>".$row["casedetail"]."</td><td>".$row["gender"]."</td></tr>";
}
echo "</table>";
}
else
{
echo "0 result";
}
$con->close();
?>
</table>
</center>
</body>
</html>