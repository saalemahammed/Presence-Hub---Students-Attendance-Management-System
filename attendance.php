<?php
session_start();
if(isset($_SESSION["current_user"]))
{
   $facid=$_SESSION["current_user"];
}
else{
    header("location:"."/attendanceapp/login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="Frontend/attendance.css">
    <title>Document</title>
</head>
<body>
    <!--<h1 style="color:red">Heloo</h1>
    <button id="btnLogout">LOGOUT</button>-->
    <div class="page">
        <div class="header-part">
           <div class="logo-area"><h2 class="logo">SLM'S ATTENDANCE APP</h2></div>
           <div class="logout-area"><button class="btnlogout" id="btnLogout">LOGOUT</button></div>
        </div>

        <div class="session-area">
            <div class="label-area"><label>SESSION</label></div>
            <div class="dropdown-area">
                <select class="ddclass" id="ddclass">
                   <!-- <option>SELECT ONE</option>
                    <option>2024 ODD SEMESTER</option>
                    <option>2024 EVEN SEMESTER</option>-->
                </select>
            </div>
        </div>

        <div class="classlist" id="classlistarea">
           <!-- <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>
            <div class="classcard">CST306</div>-->
        </div>

        <div class="classdetails-area" id="classdetailsarea">
           <!-- <div class="classdetails">
                <div class="codearea">CST306</div>
                <div class="titlearea">INTRODUCTION TO SCIENTIFIC COMPUTING</div>
                <div class="ondate-area">
                    <input type="date">
                </div>
           </div> -->
        </div>

        <div class="studentlist-area" id="studentlistarea">
             <!-- <div class="studentlist"><label>STUDENT LIST</label></div>
             <div class="studentdetails">
                <div class="slno-area">1111</div>
                <div class="rollno-area">21RR210</div>
                <div class="name-area">Saalemahammed</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
             </div>

             <div class="studentdetails">
                <div class="slno-area">1111</div>
                <div class="rollno-area">21RR210</div>
                <div class="name-area">Saalemahammed</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
             </div>

             <div class="studentdetails">
                <div class="slno-area">1111</div>
                <div class="rollno-area">21RR210</div>
                <div class="name-area">Saalemahammed</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
             </div>

             <div class="studentdetails">
                <div class="slno-area">1111</div>
                <div class="rollno-area">21RR210</div>
                <div class="name-area">Saalemahammed</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
             </div>

             <div class="studentdetails">
                <div class="slno-area">1111</div>
                <div class="rollno-area">21RR210</div>
                <div class="name-area">Saalemahammed</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
             </div> -->
             
        </div>
    </div>
    <input type="hidden" id="hiddenFacId" value=<?php echo ($facid) ?>>
    <input type="hidden" id="hiddenSelectedCourseID" value=-1>
    <script src="js/jquery.js"></script>
    <script src="js/attendance.js"></script>
</body>
</html>