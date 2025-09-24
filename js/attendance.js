
/*$.ajax({
    url:"ajaxhandler/logoutAjax.php",
            type:"POST",
            dataType:"json",
    data:{},
    beforeSend:function(e)
    {

    },
    success:function(rv)
    {
        
    },
    error:function(e)
    {
        
    }
   });*/

 function getSessionHTML(rv){
     let x='';
     x=`<option value=-1>SELECT ONE</option>`;
     let i=0;
     for(i=0;i<rv.length;i++)
     {
        let cs=rv[i];
        x=x+`<option value=${cs['id']}>${cs['year']+" "+cs['term']}</option>`;
     }
     return x;
 }

function loadSessions()
{
   $.ajax({
    url:"ajaxhandler/attendanceAJAX.php",
    type:"POST",
    dataType:"json",
    data:{action:"getSessions"},
    beforeSend:function(e)
    {

    },
    success:function(rv)
    {
        //alert(JSON.stringify(rv));
        let x=getSessionHTML(rv);
        $("#ddclass").html(x);
    },
    error:function(e)
    {
        alert("!OOOPS");
    }
   });
}

function getCourseCardHTML(classlist){
    let x=``;
    x=``;
    let i=0;
    for(i=0;i<classlist.length;i++)
    {
        let cc=classlist[i];
        x=x+`<div class="classcard" data-classobject='${JSON.stringify(cc)}'>${cc['code']}</div>`;
    }
    return x;

}

function fetchFacultyCourses(facid,sessionid)
{
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{facid :facid,sessionid:sessionid,action:"getFacultyCourses"},
        beforeSend:function(e)
        {
    
        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv));
            let x=getCourseCardHTML(rv);
            $("#classlistarea").html(x);
        },
        error:function(e)
        {
            alert("Something went wrong");
        }
       });
}

function getClassdetailsAreaHTML(classobject){
    let dobj=new Date();
    let ondate=`2024-09-18`;
    let year=dobj.getFullYear();
    let month=dobj.getMonth()+1;
    if(month<10)
    {
        month="0"+month;
    }
    let day=dobj.getDate();
    if(day<10)
    {
            day="0"+day;
    }
    ondate=year+"-"+month+"-"+day;
    //alert(ondate);
    let x=`<div class="classdetails">
     <div class="codearea">${classobject['code']}</div>
     <div class="titlearea">${classobject['title']}</div>
     <div class="ondate-area">
        <input type="date" value='${ondate}' id='dtpondate'>
     </div>
    </div>`;
    return x;
}

function getStudentListHTML(studentList)
{
   let x=`<div class="studentlist">
   <label>STUDENT LIST</label>
            </div>`;

    let i=0;
    for(i=0;i<studentList.length;i++)
        {
            let cs=studentList[i];
            let checkedState=``;
            if(cs['isPresent']=='YES'){
                checkedState=`checked`;
            }


            x=x+`<div class="studentdetails">
            <div class="slno-area">${(i+1)}</div>
            <div class="rollno-area">${cs['roll_no']}</div>
            <div class="name-area">${cs['name']}</div>
            <div class="checkbox-area" data-studentid='${cs['id']}'>
                <input type="checkbox" class="cbpresent" data-studentid='${cs['id']}' ${checkedState}>
            </div>
         </div>`;
        }      
        x=x+`<div class="reportsection">
            <button id="btnReport">Generate Report</button>
             </div>
             <div id="divReport"></div>
             `;     
            
   return x;
}

function fetchStudentList(sessionid,classid,facid,ondate){
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{sessionid:sessionid,classid:classid,facid:facid,ondate:ondate,action:"getStudentList"},
        beforeSend:function(e)
        {
    
        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv));
            // //studentlist html edkkuka
            let x=getStudentListHTML(rv);
            $("#studentlistarea").html(x);
        },
        error:function(e)
        {
            
        }
       });
} 

function saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent)
{
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{studentid:studentid,courseid:courseid,facultyid:facultyid,sessionid:sessionid,ondate:ondate,ispresent:ispresent,action:"saveattendance"},
        beforeSend:function(e)
        {
    
        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv));
        },
        error:function(e)
        {
            alert("oopp");
        }
       });
}

function downloadCSV(sessionid,classid,facid)
{
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{sessionid:sessionid,classid:classid,facid:facid,action:"downloadReport"},
        beforeSend:function(e)
        {
    
        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv));
            let x=`
            <object data=${rv['filename']} type="text/html" target="_parent"></object>
            `;
            $("#divReport").html(x);
        },
        error:function(e)
        {
            alert("PPPP");
        }
       });
}

$(function(e)
{
  $(document).on("click","#btnLogout",function(ee)
  {
       $.ajax(
        {
            url:"ajaxhandler/logoutAjax.php",
            type:"POST",
            dataType:"json",
            data:{id:1},
            beforeSend:function(e){

            },
            success:function(e){
                document.location.replace("login.php");
            },
            error:function(e){
                alert("Something went wrong");
            }

        }
       )
  });
 loadSessions();

  $(document).on("change","#ddclass",function(e)
  {
     $("#classlistarea").html(``);
     $("#classdetailsarea").html(``);
     $("#studentlistarea").html(``);
     let si=$("#ddclass").val();
     if(si!=-1)
     {
        let sessionid=si;
        let facid=$("#hiddenFacId").val();
        fetchFacultyCourses(facid,sessionid);
     }
  });


  $(document).on("click",".classcard",function(e){
     let classobject=$(this).data('classobject');
     //alert(JSON.stringify(s));
     $("#hiddenSelectedCourseID").val(classobject['id']);
     let x=getClassdetailsAreaHTML(classobject);
     $("#classdetailsarea").html(x);

     let sessionid=$("#ddclass").val();
     let classid=classobject['id'];
     let facid=$("#hiddenFacId").val();
     let ondate=$("#dtpondate").val();
     if(sessionid!=-1)
     {
        fetchStudentList(sessionid,classid,facid,ondate);
     }
    
  });

  $(document).on("click",".cbpresent",function(e){
      let ispresent=this.checked;
      if(ispresent){
         ispresent="YES";
      }
      else{
         ispresent="NO";
      }
      //alert(ispresent);
      let studentid= $(this).data('studentid');
      let courseid= $("#hiddenSelectedCourseID").val();
      let facultyid= $("#hiddenFacId").val();
      let sessionid= $("#ddclass").val();
      let ondate=$("#dtpondate").val();
      //alert(studentid+" "+courseid+" "+facultyid+" "+sessionid+" "+ondate);
      saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent);
  });

  $(document).on("change","#dtpondate",function(e){
    //alert($("#dtpondate").val());
    let sessionid=$("#ddclass").val();
    let classid=$("#hiddenSelectedCourseID").val();
    let facid=$("#hiddenFacId").val();
    let ondate=$("#dtpondate").val();
    if(sessionid!=-1)
    {
        fetchStudentList(sessionid,classid,facid,ondate);
    }
  });

  $(document).on("click","#btnReport",function(e){
      //alert("CLICKED");
    let sessionid=$("#ddclass").val();
    let classid=$("#hiddenSelectedCourseID").val();
    let facid=$("#hiddenFacId").val();
    downloadCSV(sessionid,classid,facid);
  });
});