<?php
session_start();

$servername = "sql1.njit.edu";
$username = "bef";
$password = "_{jCu*=h0>Zikyi{;Q++";
$dbname = "bef";
$con = mysqli_connect($servername,$username,$password,$dbname);
if (mysqli_connect_error())
{
echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
// Access the row the stated user's row
function getUser($con, $name){
	$sql = mysqli_prepare($con,"SELECT * FROM P3Table WHERE username = ?");
	mysqli_stmt_bind_param($sql, "s", $name);
	mysqli_stmt_execute($sql);
	$result = mysqli_stmt_get_result($sql);
  return mysqli_fetch_array($result);
}
// functions are assigned actions that will signal what operations this php will perform
if (isset($_GET["action"])){
    $action = $_GET["action"];
} else {
    $action = "";
}
// function to get each username, and append them to a string which is sent to html 
if ($action == "list"){
    $result = mysqli_query($con, "SELECT username FROM P3Table");
    $names = "";
    while ($row = mysqli_fetch_array($result)){
        $names = $names . $row["username"] . ",";
    }
    echo $names;
    
} elseif ($action == "login"){
  $row = getUser($con, $_GET["username"]);
  if ($row && $row["password"] === $_GET["password"]){
    echo "ok";
  } else {
    echo "bad";
  }
// function handling remembering user message
} elseif ($action == "save"){
    $username = $_GET["username"];
    $message  = $_GET["message"];
    $row = getUser($con, $username);

    // the server re-checks the password every time, never trusting the page
    if ($row && $row["password"] === $_GET["password"]){
        $sql = mysqli_prepare($con, "UPDATE P3Table SET message = ? WHERE username = ?");
        mysqli_stmt_bind_param($sql, "ss", $message, $username);
        mysqli_stmt_execute($sql);
        echo "saved";
    } else {
        echo "bad";
    }

} elseif ($action == "response"){
    $row = getUser($con, $_GET["receiver"]);
    if ($row){
        echo $row["message"];
    } else {
        echo "notfound";
    }
}
mysqli_close($con);
?>