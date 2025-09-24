<?php
 $path=$_SERVER['DOCUMENT_ROOT'];
 require_once $path."/attendanceapp/database/database.php";
 function clearTable($dbo,$tabName){
    $c="Delete from : tabname";
    $s=$dbo->conn->prepare($c);
    try{
        $s->execute([":tabname"=>$tabName]);
    }
    catch(PDOException $o){
        
    }
}   
 $dbo=new Database();
 
 $c ="create table student_details
 ( id int auto_increment primary key,
   roll_no varchar(20) unique,
   name varchar(50)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>Student_details created");
 }

 catch(PDOException $o){
    echo("<br>Student_details not created");
 }

 $c ="create table course_details
 ( id int auto_increment primary key,
   code varchar(20) unique,
   title varchar(50),
   credit int
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>Course_details created");
 }

 catch(PDOException $o){
    echo("<br>Course_details not created");
 }

 $c ="create table faculty_details
 ( id int auto_increment primary key,
   user_name varchar(20) unique,
   name varchar(50),
   password varchar(50)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>faculty_details created");
 }

 catch(PDOException $o){
    echo("<br>faculty_details not created");
 }

 $c ="create table session_details
 ( id int auto_increment primary key,
   year int,
   term varchar(50),
   unique(year,term)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>session_details created");
 }

 catch(PDOException $o){
    echo("<br>session_details not created");
 }

 $c ="create table course_registration
 ( student_id int,
   course_id int,
   session_id int,
   primary key(student_id,course_id,session_id)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>course_registration created");
 }

 catch(PDOException $o){
    echo("<br>course_registration not created");
 }

 $c ="create table course_allotment
 ( faculty_id int,
   course_id int,
   session_id int,
   primary key(faculty_id,course_id,session_id)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>course_allotment created");
 }

 catch(PDOException $o){
    echo("<br>course_allotment not created");
 }

 $c ="create table attendance_details
 ( faculty_id int,
   course_id int,
   session_id int,
   student_id int,
   on_date date,
   status varchar(10),
   primary key(faculty_id,course_id,session_id,student_id,on_date)
 )";
 $s=$dbo->conn->prepare($c);
 try{
     $s->execute();
     echo("<br>attendance_details created");
 }

 catch(PDOException $o){
    echo("<br>attendance_details not created");
 }

$c="insert into student_details
(id,roll_no,name)
values
(1,'21RR012','ABDULLA ABDUL ASSIS'),
(2,'21RR157','ABHIJITH M B'),
(3,'21RR034','ABHIMANYU R'),
(4,'21RR004','ABHISHEK SAJEEV NAIR'),
(5,'21RR001','ADITHYA AJITH'),
(6,'21RR316','ADORN JOSHI'),
(7,'21RR337','ALBERT JUSTIN'),
(8,'21RR150','ALEENA THOMAS'),
(9,'21RR151','ALEESHA THOMAS'),
(10,'21RR317','AMAL JOE FRANCIS'),
(11,'21RR070','AMANTA PHELIX'),
(12,'21RR037','AMINA ASHRAF'),
(13,'21RR318','ANN MARIA SAJI'),
(14,'21RR127','ANN MARY WILSON'),
(15,'21RR026','ANU ANNA BABY'),
(16,'21RR105','APARNA RAJAN'),
(17,'21RR125','ASWATHY RAVINDRAN'),
(18,'21RR033','ATHIL BABY'),
(19,'21RR319','AUSTLE JAISON'),
(20,'21RR338','BECHU KURIAN BENNY')";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o){
    echo("<br>Duplicate entry");
}

$c="insert into faculty_details
(id,user_name,password,name)
values
(1,'slm','321','Saalem ahammed'),
(2,'aaa','123','ali ahammed'),
(3,'rstn','123','rashthan'),
(4,'shz','123','shaz'),
(5,'zee','321','ziyana')";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o){
    echo("<br>Duplicate entry");
}

$c="insert into session_details
(id,year,term)
values
(1,2024,'ODD SEMESTER'),
(2,2024,'EVEN SEMESTER')";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o){
    echo("<br>Duplicate entry");
}

$c="insert into course_details
(id,title,code,credit)
values
(1,'Compiler Design','CST306',3),
(2,'Operating system','CST302',3),
(3,'Networking Lab','CSL336',2),
(4,'Web programming','CSQ416',4),
(5,'Programming in Python','CST362',2),
(6,'CGIP','CST304',4)";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o){
    echo("<br>Duplicate entry");
}


clearTable($dbo,"course_registration");

$c="insert into course_registration
(student_id,course_id,session_id)
values
(:sid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);


for($i=1;$i<=20;$i++)
{
    for($j=0;$j<3;$j++)
    {
        $cid=rand(1,6);

        try{
        $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>1]);
        }
        catch(PDOException $pe){

        }

        $cid=rand(1,6);

        try{
        $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>2]);
        }
        catch(PDOException $pe){

        }
    }
}

clearTable($dbo,"course_allotment");

$c="insert into course_allotment
(faculty_id,course_id,session_id)
values
(:fid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);


for($i=1;$i<=5;$i++)
{
    for($j=0;$j<2;$j++)
    {
        $cid=rand(1,6);

        try{
        $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>1]);
        }
        catch(PDOException $pe){

        }

        $cid=rand(1,6);

        try{
        $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>2]);
        }
        catch(PDOException $pe){

        }

    }
}


?>