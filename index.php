
<?php
  session_start();
?>

<html>
  <head>
  <link href="src/bootstrap.min.css" rel="stylesheet">
  <link href="src/style.css" rel="stylesheet">
  </head>
  <body>
  <div class="col-6 container">
    <h1 class="main-title f-fa">
      ثبت اطلاعات ملک</h1>
  </div>
    <br>
    
 
  
  <form action="./control/insert.php"  onsubmit="return Val()" method="post">
    <div class="container">
      <div class="row g-3">
        
        <hr>
        <!-- سه تا اول -->
        <!-- ******** address INPUT ***************** -->
        <div class="col-4">
          <div class="input-group">
            <span class="input-group-text btn btn-info f-fa">منطقه</span>
            <input id="address" name="address" type="text" class="form-control f-fa" >
          </div>
        </div>
        <!-- ******** AREA INPUT ***************** -->
        <div class="col-4">
          <div class="input-group">
            <span class="input-group-text btn btn-info f-fa">متراژ (متر)</span>
            <input id="area"  type="text" class="form-control fa" placeholder="">
            <input id="area11" name="area" type="hidden" class="form-control" placeholder="">
          </div>
        </div>
        <!-- ******** PRICE INPUT ***************** -->
        <div class="col-4">
          <div class="input-group">
            <span class="input-group-text btn btn-info f-fa">قیمت (تومان)</span>
            <input id="price"  type="text" class="form-control fa" placeholder="">
            <input id="price11" name="price" type="hidden" class="form-control" placeholder="">
          </div>
        </div>
      </div>
      
        <br>
      <div class="row g-3">
        <div class="col-4">
          <div class="input-group">
            <span class="input-group-text btn btn-info f-fa">سال ساخت</span>
            <input id="year" name="year" type="text" class="form-control fa" placeholder="">
          </div>
        </div>
        <br>
        <br>
        
        <div class="input-group justify-content-center">
        <button name="sunmit" type="submit" class="btn btn-warning btn-lg f-fa col-2">ثبت</button>
        </div>
        <hr>
        <br>
        
      </div>
   
    </div>
  </form>
    <br>
  <div class="d-flex justify-content-center">
  <a href="show.html" class="btn1 btn1-white btn1-animation-1 f-fa">
    نمایش اطلاعات
  </a> 
  <br>
</div>
  <div id="div-err" class="div-err">
    <span id="span" class="f-fa span"></span>
  </div>

 <br>
 <br>
  <?php
    if(isset($_SESSION['status'])){
      echo '
      <div  class="div-suc">
      <span class="f-fa span-suc">'.$_SESSION['status'].'</span>
      </div>
      ';
    }
    $_SESSION['status']=null;
  ?>
  
  
    <script src="src/bootstrap.min.js"></script>
    <script>
      function Val()
      {
          var address=document.getElementById("address").value;
       
          var area=document.getElementById("area").value;

          
          var price=document.getElementById("price").value;
          var year=document.getElementById("year").value;

          document.getElementById("address").innerHTML='';
          document.getElementById("area").innerHTML='';
          document.getElementById("price").innerHTML='';
          document.getElementById("year").innerHTML='';

         if(address==""){
          document.getElementById("div-err").style.display='flex';
          document.getElementById("span").innerHTML="فیلد منطقه را پرکنید";
          return false;
         } 
         
         if(area==""){
          document.getElementById("div-err").style.display='flex';
          document.getElementById("span").innerHTML="متراژ ملک را وارد کنید";
          return false;
         } 

         if(price==""){
          document.getElementById("div-err").style.display='flex';
          document.getElementById("span").innerHTML="ارزش ملک را وارد کنید";
          return false;
         } 
         
         if(year==""){
          document.getElementById("div-err").style.display='flex';
          document.getElementById("span").innerHTML="سال ساخت ملک را وارد کنید";
          return false;
         } 

      }

      const enToFaDigits = {
          '0': '۰', '1': '۱', '2': '۲', '3': '۳', '4': '۴',
          '5': '۵', '6': '۶', '7': '۷', '8': '۸', '9': '۹'
          };

      const faToEnDigits = {
          '۰': '0', '۱': '1', '۲': '2', '۳': '3', '۴': '4',
          '۵': '5', '۶': '6', '۷': '7', '۸': '8', '۹': '9'
          };

  function toFaDigits(str) {
    return str.replace(/\d/g, d => enToFaDigits[d]);
  }

  function toEnDigits(str) {
    return str.replace(/[۰-۹]/g, d => faToEnDigits[d]);
  }


      var area1=document.getElementById("area");
      var real_area=document.getElementById("area11");
      area1.addEventListener("input", function () {
            let raw = toEnDigits(this.value).replace(/\D/g, "");
            let formatted = raw.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            formatted=toFaDigits(formatted);
            this.value = formatted;
            real_area.value = raw;
            // console.log(real_area);
          });
      
      const price1=document.getElementById("price");
      const price11=document.getElementById("price11");
      price1.addEventListener("input", function () {
            let raw = toEnDigits(this.value).replace(/\D/g, "");
            let formatted = raw.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            formatted=toFaDigits(formatted);
            this.value = formatted;
            price11.value = raw;
          });



    </script>
  </body>
</html>