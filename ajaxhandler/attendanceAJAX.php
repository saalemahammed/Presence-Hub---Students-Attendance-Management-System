
<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
require_once $path."/attendanceapp/database/sessionDetails.php";
require_once $path."/attendanceapp/database/facultyDetails.php";
require_once $path."/attendanceapp/database/CourseRegistrationDetails.php";
require_once $path."/attendanceapp/database/attendanceDetails.php";

function createCSVReport($list,$filename)
{
    $error=0;
    $path=$_SERVER['DOCUMENT_ROOT'];
    $finalfilename=$path.$filename;
    try{
       $fp= fopen($finalfilename,'w');
       foreach($list as $line)
       {
          fputcsv($fp, $line);
       }
    }
    catch(Exception $e)
    {
       $error= 1;
    }
}


if(isset($_REQUEST['action']))
{
    $action = $_REQUEST['action'];
    if($action == "getSessions")
    {
        //fetch session from db and clientin return chyyuka
        $dbo=new Database() ;
        $sobj=new SessionDetails() ;
        $rv=$sobj->getSessions($dbo) ;
        //$rv=["2024 ODD SEMESTER","2024 EVEN SEMESTER"];
        echo json_encode($rv);

    }

// data:{facid:facid,sessionid:sessionid,action:"getFacultyCourses"},

    if($action=="getFacultyCourses")
    {
        $facid=$_POST['facid'];
        $sessionid=$_POST['sessionid'];
        $dbo=new Database();
        $fo=new faculty_details();
        $rv=$fo->getCoursesInASession($dbo,$sessionid,$facid);
        //$rv=[];
        echo json_encode($rv);

     }

    //data:{sessionid:sessionid,classid:classid,facid:facid,ondate:ondate,action:"getStudentList"}
    if($action=="getStudentList")
    {
        $classid=$_POST['classid'];
        $sessionid=$_POST['sessionid'];
        $facid=$_POST['facid'];
        $ondate=$_POST['ondate'];
        $dbo=new Database();
        $crgo=new CourseRegistrationDetails();
        $allstudents=$crgo->getRegisteredStudents($dbo,$sessionid,$classid);

        $ado=new attendanceDetails();
        $presentStudents=$ado->getPresentOfaClassbyaFacOnadate($dbo,$sessionid,$classid,$facid,$ondate);

        for($i= 0;$i<count($allstudents);$i++)
        {
            $allstudents[$i]['isPresent']='NO';
            for($j= 0;$j<count($presentStudents);$j++)
            {
                if($allstudents[$i]['id']==$presentStudents[$j]['student_id'])
                {
                    $allstudents[$i]['isPresent']='YES';
                    break;
                }
            }
        }
        
        //$rv=[];
        echo json_encode($allstudents);

     } 

    //data:{studentid:studentid,courseid:courseid
    //,facultyid:facultyid,sessionid:sessionid,ondate:ondate,action:"saveattendance"}
    if($action=="saveattendance")
    {
       $studentid=$_POST['studentid'];
       $courseid=$_POST['courseid'];
       $facultyid=$_POST['facultyid'];
       $sessionid=$_POST['sessionid'];
       $ondate=$_POST['ondate'];
       $status=$_POST['ispresent'];

       $dbo=new Database();
       $ado=new attendanceDetails();
       $rv=$ado->saveAttendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate,$status);
       echo json_encode($rv);
       
    } 

    //data:{sessionid:sessionid,classid:classid,facid:facid,action:"downloadReport"}
    if($action=="downloadReport")
    {
       $courseid=$_POST['classid'];
       $facultyid=$_POST['facid'];
       $sessionid=$_POST['sessionid'];

       $dbo=new Database();
       $ado=new attendanceDetails();
       //$rv=$ado->saveAttendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate,$status);
       $list=[
        [1,"CST222",20.0],
        [2,"CST33",30.0],
        [3,"CST2112",44.0]
       ];
       $list=$ado->getAttendancereport($dbo,$sessionid,$courseid,$facultyid);
       $filename="/attendanceapp/report.csv";
       
       $rv=["filename"=>$filename];
       createCSVReport($list,$filename);
       echo json_encode($rv);
       
    }  
         
}
?>