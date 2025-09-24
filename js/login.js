    function tryLogin(){
       let un=$("#txtUser").val();
       let pw=$("#txtPass").val();
       if(un.trim()!=="" && pw.trim()!==""){
         $.ajax({
            url:"ajaxhandler/loginajax.php",
            type:"POST",
            dataType:"json",
            data:{user_name:un, password:pw, action:"verifyUser"},
            beforeSend:function(){
                 //before ajx call
                 //alert("about to make an ajax call");
                 $("#diverror").removeClass("applyerrordiv");
                 $("#lockscreen").addClass("applylockscreen");
                 //$("#errormessage").text("");

            },
            success:function(rv){
                //alert(JSON.stringify(rv));
                $("#lockscreen").removeClass("applylockscreen");
                if(rv['status']=="ALL OK"){
                    document.location.replace("attendance.php");
                }
                else{
                    //alert(rv['status']);
                    $("#diverror").addClass("applyerrordiv");
                    $("#errormessage").text(rv['status']);
                }
            },
            error:function(){
                //alert("oops! Something went wrong.");
            }
         });
       }
    }
    
    
    $(function(e){
        $(document).on("keyup","input",function(e){
            $("#diverror").removeClass("applyerrordiv");
            //$("#errormessage").text("");
            let un=$("#txtUser").val();
            let pw=$("#txtPass").val();

            if(un.trim()!=="" && pw.trim()!=="")
            {
               $("#btnLogin").removeClass("inactivecolor");
               $("#btnLogin").addClass("activecolor");
           }
            else
           {
               $("#btnLogin").removeClass("activecolor");
               $("#btnLogin").addClass("inactivecolor");
           }

        });
        $(document).on("click","#btnLogin",function(e){
            tryLogin();
        });

    });

