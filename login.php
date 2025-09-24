<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="Frontend\login.css">
    <link rel="stylesheet" href="Frontend\loader.css">
    <title>Login Page</title>
</head>
<body>
   
   <section class="w-100 p-4 p-xl-5" style="background-color: rgb(129, 168, 182); border-radius: .5rem .5rem 0 0;">
      <div class="row d-flex justify-content-center">
        <div class="col-12">
          <div class="card" style="border-radius: 1rem;">
            <div class="row g-0">
              <div class="col-md-6 col-lg-5 d-none d-md-block">
                <img src="Frontend/21201156.jpg" height="100vh" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem">
              </div>
              <div class="col-md-6 col-lg-7 d-flex align-items-center">
                <div class="card-body p-4 p-lg-5">

                  <form>

                    <div class="d-flex align-items-center mb-3 pb-1">
                      <i class="fas fa-cubes fa-2x me-3" style="color: #000000ff;"></i>
                      <span class="h1 fw-bold mb-0">Presence Hub</span>
                    </div>

                    <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5>

               <div data-mdb-input-init="" class="form-outline mb-4" data-mdb-input-initialized="true">
                      <input type="text" id="txtUser" class="form-control form-control-lg">
                      <label class="form-label" for="txtUser" style="margin-left: 0px;">Username</label>
                  <div class="form-notch">
                     <div class="form-notch-leading" style="width: 9px;"></div>

                    <div class="form-notch-middle" style="width: 88.8px;"></div>
                    <div class="form-notch-trailing"></div>
                  </div>
               </div>

               <div data-mdb-input-init="" class="form-outline mb-4" data-mdb-input-initialized="true">
                      <input type="password" id="txtPass" class="form-control form-control-lg">
                      <label class="form-label" for="txtPass" style="margin-left: 0px;">Password</label>
                  <div class="form-notch">
                     <div class="form-notch-leading" style="width: 9px;"></div>
                     <div class="form-notch-middle" style="width: 64px;"></div>
                     <div class="form-notch-trailing"></div>
                  </div>
               </div>

                    <div class="pt-1 mb-4">
                      <button data-mdb-button-init="" data-mdb-ripple-init="" 
                      class="btn btn-dark btn-lg btn-block btnlogin" 
                      id="btnLogin"type="button" data-mdb-button-initialized="true">Login</button>
                    </div>
            </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- <div class="loginform">
        
         <div class="inputgrp topmargin">
            <input type="text" id="txtUser" required>
            <label for="txtUser" id="lablPassword">USER NAME</label>

         </div>

         <div class="inputgrp topmargin">
            <input type="password" id="txtPass" required>
            <label for="txtPass" id="lablPassword">PASSWORD</label>
         </div>

         <div class="actionl topmarginlarge">
            <button class="btnlogin inactivecolor" id="btnLogin">LOGIN</button>
         </div>

         <div class="diverror topmargin" id="diverror">
            <label class="errrormessage" id="errormessage">SOMETHING GOES WRRRR</label>
         </div>
    </div>

    <div class="lockscreen" id="lockscreen">
      <div class="spinner"id="spinner"></div>
      <label class="lblwait topmargin" id="lblwait">PLEASE WAIT</label>
    </div> -->

    <script src="js/jquery.js"></script>
    <script src="js/login.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
crossorigin="anonymous"></script>
</body>
</html>
