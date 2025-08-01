
<?php

$db_name = 'mysql:host=localhost;dbname=digital';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

session_start();

$message= [];

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};


if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}





if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      header('location:login.php');
   }else{

      // $pid = $_POST['pid'];
      $pid = isset($_POST['pid']) ? $_POST['pid'] : '';
      $pid = filter_var($pid, FILTER_SANITIZE_STRING);
      // $name = $_POST['name'];
      $name = isset($_POST['name']) ? $_POST['name'] : '';
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      // $price = $_POST['price'];
      $price = isset($_POST['price']) ? $_POST['price'] : '';
      $price = filter_var($price, FILTER_SANITIZE_STRING);
      // $image = $_POST['image'];
      $image = isset($_POST['image']) ? $_POST['image'] : '';
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);

      $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
      $check_cart_numbers->execute([$name, $user_id]);

      if($check_cart_numbers->rowCount() > 0){
         $message[] = 'already added to cart!';
      }else{
         $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
         $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
         $message[] = 'added to cart!';
         
      }

   }

}

?>











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-...your-sha-hash-here..." crossorigin="anonymous" referrerpolicy="no-referrer" />



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- swiperjs -->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


     <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> -->


  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-indigo.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600&display=swap');

:root{
   --yellow:#fed330;
   --red:#e74c3c;
   --white:#fff;
   --black:#222;
   --light-color:#777;
   --border:.2rem solid var(--black);
}

*{
   font-family: 'Rubik', sans-serif;
   margin:0; padding:0;
   box-sizing: border-box;
   outline: none; border: none;
   text-decoration: none;
}

*::selection{
   background-color: var(--yellow);
   color:var(--black);
}

::-webkit-scrollbar{
   height: .5rem;
   width: 1rem;
}

::-webkit-scrollbar-track{
   background-color: transparent;
}

::-webkit-scrollbar-thumb{
   background-color: var(--yellow);
}

html{
   font-size: 62.5%;
   overflow-x: hidden;
   scroll-behavior: smooth;
   stop-opacity: 7rem;
}

section{
   margin:0 auto;
   max-width: 1200px;
   padding:2rem;
}

.title{
   text-align: center;
   margin-bottom: 2.5rem;
   font-size: 4rem;
   color:var(--black);
   text-transform: uppercase;
   text-decoration: underline;
   text-underline-offset: 1rem;
}

.heading{
   display: flex;
   align-items: center;
   justify-content: center;
   gap:1rem;
   flex-flow: column;
   background-color: var(--black);
   min-height: 20rem;
}
   
.heading h3{
   font-size: 5rem;
   color:var(--white);
   text-transform: capitalize;
}

.heading p{
   font-size: 2.3rem;
   color:var(--light-color);
}

.heading p a{
   color:var(--yellow);
}

.heading p a:hover{
   text-decoration: underline;
   color:var(--white);
}

.btn,
.delete-btn{
   margin-top: 1rem;
   display: inline-block;
   font-size: 2rem;
   padding:1rem 3rem;
   cursor: pointer;
   text-transform: capitalize;
   transition: .2s linear;
}

.btn{
   background-color: var(--yellow);
   color:var(--black);
}

.delete-btn{
   background-color: var(--red);
   color:var(--white);
}

.btn:hover,
.delete-btn:hover{
   letter-spacing: .2rem;
}

.disabled{
   opacity: .5;
   user-select: none;
   pointer-events: none;
}

.message{
   position: sticky;
   top:0;
   max-width: 1200px;
   margin:0 auto;
   padding:2rem;
   display: flex;
   align-items: center;
   gap:1rem;
   justify-content: space-between;
   background-color: var(--yellow);
}

.message span{
   font-size: 2rem;
   color:var(--black);
}

.message i{
   font-size: 2.5rem;
   color:var(--red);
   cursor: pointer;
}

.message i:hover{
   color:var(--black);
}

.empty{
   border:var(--border);
   padding:1.5rem;
   text-align: center;
   width: 100%;
   font-size: 2rem;
   text-transform: capitalize;
   color:var(--red);
}

.flex-btn{
   display: flex;
   gap:1rem;
}

.header{
   position: sticky;
   top:0; left:0; right:0;
   z-index: 1000;
   background-color: var(--white);
   border-bottom: var(--border);
}

.header .flex{
   display: flex;
   align-items: center;
   justify-content: space-between;
   position: relative;
}

.header .flex .logo{
   font-size: 2.5rem;
   color:var(--black);
}

.header .flex .navbar a{
   font-size: 2rem;
   color:var(--black);
   margin:0 1rem;
}

.header .flex .navbar a:hover{
   color:var(--yellow);
   text-decoration: underline;
}

.header .flex .icons > *{
   margin-left: 1.5rem;
   font-size: 2.5rem;
   color:var(--black);
   cursor: pointer;
}

.header .flex .icons > *:hover{
   color: var(--yellow);
}

.header .flex .icons span{
   font-size: 2rem;
}

#menu-btn{
   display: none;
}

.header .flex .profile{
   background-color: var(--white);
   border:var(--border);
   padding:1.5rem;
   text-align: center;
   position: absolute;
   top:125%; right:2rem;
   width: 30rem;
   display: none;
   animation: fadeIn .2s linear;
}

.header .flex .profile.active{
   display: inline-block;
}

@keyframes fadeIn {
   0%{
      transform: translateY(1rem);
   }
}

.header .flex .profile .name{
   font-size: 2rem;
   color:var(--black);
   margin-bottom: .5rem;
}

.header .flex .profile .account{
   margin-top: 1.5rem;
   font-size: 2rem;
   color:var(--light-color);
}

.header .flex .profile .account a{
   color:var(--black);
}

.header .flex .profile .account a:hover{
   color:var(--yellow);
   text-decoration: underline;
}

.hero .slide{
   display: flex;
   align-items: center;
   flex-wrap: wrap-reverse;
   gap:2rem;
   margin-bottom: 4rem;
}

.hero .slide .image{
   flex:1 1 40rem;
}

.hero .slide .image img{
   width: 100%;
}

.hero .slide .content{
   flex:1 1 40rem;
   text-align: center;
}

.hero .slide .content span{
   font-size: 2.5rem;
   color:var(--light-color);
}

.hero .slide .content h3{
   margin:1rem 0;
   font-size: 6rem;
   color:var(--black);
   text-transform: capitalize;
}

.swiper-pagination-bullet-active{
   background-color: var(--yellow);
}

.category .box-container{
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(27rem, 1fr));
   gap:1.5rem;
   align-items: flex-start;
}

.category .box-container .box{
   border:var(--border);
   padding:2rem;
   text-align: center;
}

.category .box-container .box img{
   width: 100%;
   height: 10rem;
   object-fit: contain;
}

.category .box-container .box h3{
   font-size: 2rem;
   margin-top: 1.5rem;
   color:var(--black);
   text-transform: capitalize;
}

.category .box-container .box:hover{
   background-color: var(--black);
}

.category .box-container .box:hover img{
   filter: invert(1);
}

.category .box-container .box:hover h3{
   color:var(--white);
}

.products .box-container{
   display: grid;
   grid-template-columns: repeat(auto-fit, 33rem);
   justify-content: center;
   align-items: flex-start;
   gap:1.5rem;
}

.products .box-container .box{
   border:var(--border);
   padding:1.5rem;
   position: relative;
   overflow: hidden;
}

.products .box-container .box img{
   height: 25rem;
   width: 100%;
   object-fit: contain;
   margin-bottom: 1rem;
}

.products .box-container .box .fa-eye,
.products .box-container .box .fa-shopping-cart{
   position: absolute;
   top:1rem;
   height: 4.5rem;
   width: 4.5rem;
   line-height: 4.3rem;
   border:var(--border);
   background-color: var(--white);
   cursor: pointer;
   font-size: 2rem;
   color:var(--black);
   transition: .2s linear;
   text-align: center;
}

.products .box-container .box .fa-eye:hover,
.products .box-container .box .fa-shopping-cart:hover{
   background-color: var(--black);
   color:var(--white);
}

.products .box-container .box .fa-eye{
   left: -10rem;
}

.products .box-container .box .fa-shopping-cart{
   right: -10rem;
}

.products .box-container .box:hover .fa-eye{
   left: 1rem;
}

.products .box-container .box:hover .fa-shopping-cart{
   right: 1rem;
}

.products .box-container .box .cat{
   font-size: 1.8rem;
   color:var(--light-color);
}

.products .box-container .box .cat:hover{
   color:var(--black);
   text-decoration: underline;
}

.products .box-container .box .name{
   font-size: 2rem;
   color:var(--black);
   margin:1rem 0;
}

.products .box-container .box .flex{
   display: flex;
   align-items: center;
   gap:1rem;
   margin-top: 1.5rem;
}

.products .box-container .box .flex .price{
   margin-right: auto;
   font-size: 2.5rem;
   color:var(--black);
}

.products .box-container .box .flex .price span{
   color:var(--light-color);
   font-size: 1.8rem;
}

.products .box-container .box .flex .qty{
   padding:1rem;
   border:var(--border);
   font-size: 1.8rem;
   color:var(--black);
}

.products .box-container .box .flex .fa-edit{
   width: 5rem;
   background-color: var(--yellow);
   color:var(--black);
   cursor: pointer;
   font-size: 1.8rem;
   height: 4.5rem;
   border:var(--border);
}

.products .box-container .box .flex .fa-edit:hover{
   background-color: var(--black);
   color:var(--white);
}

.products .box-container .box .fa-times{
   position: absolute;
   top:1rem; right:1rem;
   background-color: var(--red);
   color:var(--white);
   border:var(--border);
   line-height:4rem;
   height: 4.3rem;
   width: 4.5rem;
   cursor: pointer;
   font-size: 2rem;
}

.products .box-container .box .fa-times:hover{
   background-color: var(--black);
   color:var(--white);
}

.products .box-container .box .sub-total{
   margin-top: 1rem;
   font-size: 1.8rem;
   color:var(--light-color);
}

.products .box-container .box .sub-total span{
   color:var(--red);
}

.products .more-btn{
   margin-top: 1rem;
   text-align: center;
}

.products .cart-total{
   display: flex;
   align-items: center;
   gap:1.5rem;
   flex-wrap: wrap;
   justify-content: space-between;
   margin-top: 3rem;
   border:var(--border);
   padding:1rem;
}

.products .cart-total p{
   font-size: 2.5rem;
   color:var(--light-color);
}

.products .cart-total p span{
   color:var(--red);
}

.products .cart-total .btn{
   margin-top: 0;
}

.about .row{
   display: flex;
   align-items: center;
   flex-wrap: wrap;
   gap:1.5rem;
}

.about .row .image{
   flex:1 1 40rem;
}

.about .row .image img{
   width: 100%;
}

.about .row .content{
   flex:1 1 40rem;
   text-align: center;
}

.about .row .content h3{
   font-size: 3rem;
   color:var(--black);
   text-transform: capitalize;
   margin-bottom: 1rem;
}

.about .row .content p{
   padding:1rem 0;
   line-height: 2;
   font-size: 1.6rem;
   color:var(--light-color);
}

.steps .box-container{
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
   gap:1.5rem;
   align-items: flex-start;
}

.steps .box-container .box{
   text-align: center;
   border:var(--border);
   padding:2rem;
}

.steps .box-container .box img{
   height: 15rem;
   width: 100%;
   object-fit: contain;
   margin-bottom: 1rem;
}

.steps .box-container .box h3{
   font-size: 2.3rem;
   margin:1rem 0;
   color:var(--black);
   text-transform: capitalize;
}

.steps .box-container .box p{
   line-height: 2;
   font-size: 1.6rem;
   color:var(--light-color);
}

.reviews .slide{
   margin-bottom: 4rem;
   border:var(--border);
   padding:2rem;
   text-align: center;
}

.reviews .slide img{
   height: 10rem;
   width: 10rem;
   border-radius: 50%;
}

.reviews .slide p{
   padding:1.5rem 0;
   line-height: 2;
   font-size: 1.6rem;
   color:var(--light-color);
}

.reviews .slide .stars{
   display: inline-block;
   padding:.5rem 1.5rem;
   border:var(--border);
}

.reviews .slide .stars i{
   font-size: 1.8rem;
   color:var(--yellow);
}

.reviews .slide h3{
   font-size: 2rem;
   margin-top: 1.5rem;
   text-transform: capitalize;
   color:var(--black);
}

.contact .row{
   display: flex;
   align-items: center;
   flex-wrap: wrap;
   gap:1.5rem;
}

.contact .row .image{
   flex:1 1 40rem;
}

.contact .row .image img{
   width: 100%;
}

.contact .row form{
   border:var(--border);
   flex:1 1 40rem;
   padding:2rem;
   text-align: center;
}

.contact .row form h3{
   font-size: 2.5rem;
   color:var(--black);
   margin-bottom: 1rem;
   text-transform: capitalize;
}

.contact .row form .box{
   margin:.7rem 0;
   font-size: 1.8rem;
   color:var(--black);
   border:var(--border);
   padding:1.4rem;
   width: 100%;
}

.contact .row form textarea{
   height: 15rem;
   resize: none;
}

.search-form form{
   display: flex;
   gap:1.3rem;
}

.search-form form .box{
   width: 100%;
   border:var(--border);
   padding:1.4rem;
   font-size: 1.8rem;
   color:var(--black);
}

.search-form form .fa-search{
   width: 6rem;
   background-color: var(--black);
   color:var(--white);
   cursor: pointer;
   font-size: 2.5rem;
}

.search-form form .fa-search:hover{
   background-color: var(--yellow);
   color:var(--black);
}

.checkout form{
   max-width: 50rem;
   margin:0 auto;
   border:var(--border);
   padding:2rem;
}

.checkout form h3{
   font-size: 2.5rem;
   text-transform: capitalize;
   padding: 2rem 0;
   color:var(--black);
}

.checkout form .cart-items{
   background-color: var(--black);
   padding:2rem;
   padding-top: 0;
}

.checkout form .cart-items h3{
   color:var(--white);
}

.checkout form .cart-items p{
   display: flex;
   align-items: center;
   gap:1.5rem;
   justify-content: space-between;
   margin:1rem 0;
   line-height: 1.5;
   font-size: 2rem;
}

.checkout form .cart-items p .name{
   color:var(--light-color);
}

.checkout form .cart-items p .price{
   color:var(--yellow);
}

.checkout form .cart-items .grand-total{
   background-color: var(--white);
   padding:.5rem 1.5rem;
}

.checkout form .cart-items .grand-total .price{
   color:var(--red);
}

.checkout form .user-info p{ 
   font-size: 2rem;
   line-height: 1.5;
   padding:1rem 0;
}

.checkout form .user-info p i{
   color:var(--light-color);
   margin-right: 1rem;
}

.checkout form .user-info p span{
   color:var(--black);
}

.checkout form .user-info .box{
   width: 100%;
   border:var(--border);
   padding:1.4rem;
   margin-top: 2rem;
   margin-bottom: 1rem;
   font-size: 1.8rem;
}

.orders .box-container{
   display: flex;
   flex-wrap: wrap;
   gap:1.5rem;
   align-items: flex-start;
}

.orders .box-container .box{
   padding:1rem 2rem;
   border:var(--border);
   flex:1 1 40rem;
}

.orders .box-container .box p{
   line-height: 1.5;
   margin:1rem 0;
   font-size: 2rem;
   color:var(--light-color);
}

.orders .box-container .box p span{
   color:var(--black);
}

.form-container form{
   border:var(--border);
   margin:0 auto;
   max-width: 50rem;
   padding:2rem;
   text-align: center;
}

.form-container form h3{
   font-size: 2.5rem;
   color:var(--black);
   text-transform: uppercase;
   margin-bottom: 1rem;
}

.form-container form .box{
   margin:.7rem 0;
   width: 100%;
   border:var(--border);
   padding:1.4rem;
   font-size: 1.8rem;
   color:var(--black);
}

.form-container form p{
   margin-top: 1.5rem;
   font-size: 2rem;
   color:var(--light-color);
}

.form-container form p a{
   color:var(--black);
}

.form-container form p a:hover{
   text-decoration: underline;
}

.user-details .user{
   max-width: 50rem;
   margin:0 auto;
   border:var(--border);
   padding:2rem;
}

.user-details .user img{
   width: 100%;
   height: 20rem;
   object-fit: contain;
   margin-bottom: 1rem;
}

.user-details .user p{
   padding:1rem 0;
   line-height: 1.5;
   font-size: 2rem;
}

.user-details .user p span{
   color:var(--black);
}

.user-details .user p i{
   margin-right: 1rem;
   color:var(--light-color);
}

.user-details .user .address{
   margin-top: 1rem;
}

.quick-view form{
   max-width: 40rem;
   padding:2rem;
   border:var(--border);
   position: relative;
   margin:0 auto;
}

.quick-view form img{
   height: 25rem;
   width: 100%;
   object-fit: contain;
   margin-bottom: 1rem;
}

.quick-view form .cat{
   font-size: 1.8rem;
   color:var(--light-color);
}

.quick-view form .cat:hover{
   color:var(--black);
   text-decoration: underline;
}

.quick-view form .name{
   font-size: 2rem;
   margin:.5rem 0;
}

.quick-view form .flex{
   display: flex;
   justify-content: space-between;
   align-items: center;
   gap:1.5rem;
   margin:1rem 0;
}

.quick-view form .flex .price{
   font-size: 2.5rem;
   color:var(--black);
}

.quick-view form .flex .price span{
   font-size: 2rem;
   color:var(--light-color);
}

.quick-view form .flex .qty{
   border:var(--border);
   padding:1rem;
   font-size: 1.8rem;
   color:var(--black);
}

.quick-view form .cart-btn{
   width: 100%;
   padding:1rem 3rem;
   text-align: center;
   border:var(--border);
   font-size: 2rem;
   color:var(--black);
   cursor: pointer;
   text-transform: capitalize;
   background: none;
   margin-top: 1rem;
}

.quick-view form .cart-btn:hover{
   background-color: var(--black);
   color:var(--white);
}













.footer .grid{
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(27rem, 1fr));
   gap:1.5rem;
   align-items: flex-start;
}

.footer .grid .box{
   border:var(--border);
   padding:2rem;
   text-align: center;
}

.footer .grid .box img{
   height: 10rem;
   width: 100%;
   object-fit: contain;
   margin-bottom: .5rem;
}

.footer .grid .box h3{
   margin:1rem 0;
   font-size: 2rem;
   color:var(--black);
   text-transform: capitalize;
}

.footer .grid .box p,
.footer .grid .box a{
   display: block;
   font-size: 1.7rem;
   color:var(--light-color);
   line-height: 1.8;
}

.footer .grid .box a:hover{
   text-decoration: underline;
}

.credit{
   padding:3rem 2rem;
   text-align: center;
   background-color: var(--black);
   color:var(--white);
   font-size: 2rem;
   text-transform: capitalize;
   /* padding-bottom: 10rem; */
}

.credit span{
   color:var(--yellow);
}

.loader{
   position: fixed;
   top:0; left:0; right:0; bottom: 0;
   z-index: 1000000;
   background-color: var(--white);
   display: flex;
   align-items: center;
   justify-content: center;
}

.loader img{
   height: 25rem;
}



/* media queries  */

@media (max-width:991px) {
   
   html{
      font-size: 55%;
   }

}

@media (max-width:768px){

   #menu-btn{
      display: inline-block;
   }

   .header .flex .navbar{
      position: absolute;
      top:99%; left: 0; right: 0;
      border-top: var(--border);
      border-bottom: var(--border);
      background-color: var(--white);
      transition: .2s linear;
      clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
   }

   .header .flex .navbar a{
      display: block;
      margin:2rem;
   }

   .header .flex .navbar.active{
      clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
   }

}

@media (max-width:450px) {
   
   html{
      font-size: 50%;
   }

   .title{
      font-size: 3rem;
   }

   .header .flex .logo{
      font-size: 2rem;
   }

   .hero .slide .content h3{
      font-size: 5rem;
   }

   .products .box-container{
      grid-template-columns: 1fr;
   }

   .heading h3{
      font-size: 3.5rem;
   }

   .products .cart-total{
      padding:1.5rem;
      justify-content: center;
   }

   .flex-btn{
      flex-flow: column;
      gap:0;
   }   

}

.w3-container{
   color: #fff;
}
.category .box-containerb.box{
   box-shadow: 0 0 15px #f0f0f0;
}
.box-container:active{
   border-color: #43A047;
    color: #43A047;
    font-weight: 600;
}
.box-container .box:hover{
  background-color: #D32F2F;
}
</style>
</head>
<body>
  
<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>



<header class="header">

   <section class="flex">

      <a href="home.php" class="logo">yum-yum 😋</a>

      <nav class="navbar">
         <a href="home.php">Home</a>
         <a href="about.php">About</a>
         <a href="menu.php">Menu</a>
         <a href="orders.php">Orders</a>
         <a href="contact.php">Contact</a>
      </nav>

      

      <div class="icons">
         <?php
            $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $count_cart_items->execute([$user_id]);
            $total_cart_items = $count_cart_items->rowCount();
         ?>
         <a href="search.php"><i class="fas fa-search"></i></a>
         <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $total_cart_items; ?>)</span></a>
         <!-- <div id="user-btn" class="fas fa-user"></div> -->

  <div class="profile-dropdown">
  <i class="fas fa-user" id="profile-icon"></i>

  <div class="dropdown-menu" id="profile-menu">
    <p class="username"></p>
    <a href="profile.php" class="btn yellow">Profile</a>
    <a href="logout.php" class="btn red">Logout</a>
    <p class="login-register"><a href="login.php">Login</a>/<a href="register.php">Register</a></p>
  </div>
</div> 


         <div id="menu-btn" class="fas fa-bars"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p class="name"><?= $fetch_profile['name']; ?></p>
         <div class="flex">
            <a href="profile.php" class="btn">profile</a>
            <a href="user_logout.php" onclick="return confirm('logout from this website?');" class="delete-btn">logout</a>
         </div>
         <p class="account">
            <a href="login.php">login</a> or
            <a href="register.php">register</a>
         </p> 
         <?php
            }else{
         ?>
            <p class="name">please login first!</p>
            <a href="login.php" class="btn">login</a>
         <?php
          }
         ?>
      </div>

   </section>

</header>



<section class="hero">


<!-- Swiper Container -->
<div class="swiper mySwiper home-slider">
  <div class="swiper-wrapper">
    <!-- Slide 1 -->
     
    <div class="swiper-slide slide">

 <div class="contnt">
        <h2>Delicious Pizza </h2>
      <p>Order Online</p>
        <a href="menu.php" class="btn">See menus</a>
      </div>


        <div class="image">
          <img  src="https://media.istockphoto.com/id/483948874/photo/world-cuisine-collage-globe.webp?a=1&b=1&s=612x612&w=0&k=20&c=Oum_gi6xJRTgMlRKTJRgA-M-KWgRC_jMBWqC9rT34J8=" alt="" >
</div>
   


   
 <!-- <div class="text-overlay">
      <h2>Delicious Pizza</h2>
      <p>Freshly baked with cheese & love</p>
      <a href="menu.html" class="btn">Order Now</a>
    </div> -->

    </div>
    <!-- Slide 2 -->
    <div class="swiper-slide slide">


       <div class="contnt">
      <h2>Cheessy Burger</h2>
      <p>Order online</p>
      <a href="menu.php" class="btn">Order Now</a>
    </div>
        <div class="image">
            <img src="https://media.istockphoto.com/id/182744943/photo/burger.webp?a=1&b=1&s=612x612&w=0&k=20&c=L8McUlbfT8LxTHSGsgGNNZ6Tr02Cz64mXPRg3jGlkHQ=" alt="">
        </div>
       
    

   
    </div>
    <!-- Slide 3 -->
    <div class="swiper-slide slide">
        
     <div class="contnt">
     
      <h2>Roasted Chicken</h2>
         <p>order online</p>
        <a href="menu.php" class="btn">See Menus</a>
      
    </div>

    <div class="image">
      <img src="https://media.istockphoto.com/id/171159323/photo/roast-chicken-on-a-plate-of-vegetables.webp?a=1&b=1&s=612x612&w=0&k=20&c=hIr8IdzdAZRo4hvRiHLqoBY9nAEY7910bWkHTV2ZsZY=" alt="">
    </div>
    </div>

    <!-- Add more slides as needed -->
  </div>

  <!-- Pagination and Navigation -->
  <div class="swiper-pagination"></div>
  <!-- <div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div> -->
</div>














       
    </div>
</section>


<!-- CATEGORY SECTION -->

<section class="category">
    <h1 style="text-align: center; font-size: 50px;text-shadow:1px 1px 0 #444" 
    class="w3-monospace"class="title">food category</h1>
<div >
    <div class="box-container" >
        <a style="border-radius: 10px; box-shadow: 5px 5px gray; background-color: #FFFBF2; border: 2px solid #ddd;" 
        href="category.php?category=fast food" class="box">
           <img style="color:green;" src="https://cdn-icons-png.flaticon.com/128/738/738079.png" alt="">
            <h3 class="w3-text-black" style="font-weight: bold; font-size: 20px; ">Fast Food</h3>
        </a>

         <a style="border-radius: 10px; box-shadow: 5px 5px gray; background-color: #FFFBF2; border: 2px solid #ddd;"  href="category.php?category=main dish" class="box">
            <img class="w3-hover-opacity" src="https://cdn-icons-png.flaticon.com/128/1609/1609986.png" alt="">
            <h3 class="w3-text-black" style="font-weight: bold; font-size: 20px;">Main dishes</h3>
        </a>


       <a style="border-radius: 10px; box-shadow: 5px 5px gray; background-color: #FFFBF2; border: 2px solid #ddd;"  
       href="category.php?category=main dish" class="box">
        <img class="w3-hover-opacity" src="https://cdn-icons-png.flaticon.com/128/2907/2907439.png" alt="">
            <h3 class="w3-text-black" style="font-weight: bold; font-size: 20px;">Drinks</h3>
        </a>


        <a style="border-radius: 10px; box-shadow: 5px 5px gray; background-color: #FFFBF2; border: 2px solid #ddd;"  href="category.php?category=main dish" class="box"> 
         <!-- <a href="#" class="box" class="col-sm-6" style="background-color:pink;"> -->
            <img class="w3-hover-opacity"  src="https://cdn-icons-png.flaticon.com/128/6366/6366141.png" alt="">
         <h3 class="w3-text-black" style="font-weight: bold; font-size: 20px;">Drinks</h3>
         </a>

        
    </div>

    </div>
</section>



<!-- HOME SECTION -->


<section class="products">
    <h1 style="text-align: center; font-size: 50px;" class="w3-monospace" class="title">Latest dishes</h1>


     <div class="box-container"> 

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>

    <!-- <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

        <img src="https://media.istockphoto.com/id/182744943/photo/burger.webp?a=1&b=1&s=612x612&w=0&k=20&c=L8McUlbfT8LxTHSGsgGNNZ6Tr02Cz64mXPRg3jGlkHQ=" alt="">
        <a href="#" class="cat">Fast Food</a>
        <div class="name">Cheessy burger 01</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form> -->


    <!-- <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

      <img src="https://img.freepik.com/free-photo/spaghetti-with-meatballs-isolated-white-background_123827-30499.jpg?uid=R204750610&ga=GA1.1.250671687.1750243869&semt=ais_hybrid&w=740" alt="">
        <a href="#" class="cat">Dishes</a>
        <div class="name">Main dish 01</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form> -->


     <!-- <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

       <img src="https://img.freepik.com/premium-photo/chocolate-brownies-with-chocolate-ice-cream_1339-60158.jpg?ga=GA1.1.250671687.1750243869&semt=ais_hybrid&w=740" alt="">
        <a href="#" class="cat">Desserts</a>
        <div class="name">Desserts 01</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form> -->


    <!-- <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

       <img src="https://img.freepik.com/premium-photo/red-alcohol-cocktail-with-fruit-ice-crush-lime-slices-isolated_80510-38.jpg?uid=R204750610&ga=GA1.1.250671687.1750243869&semt=ais_hybrid&w=740" alt="">
        <a href="#" class="cat">Drinks</a>
        <div class="name">Cold drinks 01</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form>






    <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

       <img src="https://img.freepik.com/premium-photo/pepperoni-pizza-cheese-pizza-food-pizza-pizza-pepperoni-mozzarella-mozzarella-cheese-cheese_812450-5.jpg?uid=R204750610&ga=GA1.1.250671687.1750243869&semt=ais_hybrid&w=740" alt="">
        <a href="#" class="cat">Pizza</a>
        <div class="name">Delicious pizza 01</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form>


    <form action="" method="post" class="box">

        <button type="submit" class="fa-solid fa-eye" name="quick_view"></button>
        <button type="submit" class="fa-solid fa-cart-shopping" name="add_to_cart"></button>

      <img src="https://img.freepik.com/premium-photo/pilaf-isolated-white-background_311158-1446.jpg?uid=R204750610&ga=GA1.1.250671687.1750243869&semt=ais_hybrid&w=740" alt="">
        <a href="#" class="cat">Dish</a>
        <div class="name">Main dish 02</div>


        <div class="flex">
            <div class="price"><span>$</span>3</div>

            <input type="number" name="qty" id="qty" min="1" max="99" value="1" class="qty"
            onkeypress="if(this.value.length==2) return false;">


        </div>

    </form> -->

 










 <!-- <form action="" method="post" class="box"></form>


    <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
         <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
         <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
         <div class="name"><?= $fetch_products['name']; ?></div>
         <div class="flex">
            <div class="price"><span>$</span><?= $fetch_products['price']; ?></div>
            <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
         </div>
      </form>   -->

    <?php
            }
         }else{
            echo '<p class="empty">no products added yet!</p>';
         }
      ?>


    </div>




    <div class="more-btn">
      <a style="font-weight: bold; border: w3-monospace; ;" class="w3-button w3-khaki w3-round-xxlarge" href="menu.php" class="btn">View all</a>
    </div>
</section>




</div>

        <footer class="footer">
            <section class="grid">
                <div class="box">
                    <!-- <i class="fa-solid fa-envelope"></i> -->
                     <img src="image/mail_34dp_000000_FILL0_wght400_GRAD0_opsz40.svg" alt="">
                <h3>Our Email</h3>
                <a href="mailto:assumptaozor6@gmail.com">Assumpta</a>
                <a href="mailto:assumpta6@iclod.com">Ezinne</a>
                </div>

                 <div class="box">
                  <img src="image/schedule_40dp_000000_FILL0_wght400_GRAD0_opsz40.svg" alt="">
                <h3>Opemning Hours</h3>
               <p>7:00am to 10:00pm</p>
                
                </div>

                <div class="box">
                    
                     <img src="image/location_on_40dp_000000_FILL0_wght400_GRAD0_opsz40.svg" alt="">
                <h3>Location</h3>
                
                <a href="#">Lagos, Nigeria.</a>
                </div>


                <div class="box">
                   
                     <img src="image/call_40dp_000000_FILL0_wght400_GRAD0_opsz40.svg" alt="">
                <h3>Phone</h3>
                <a href="tel:08109241264">08109241264</a>
                <a href="tel:08144561528">08144561528</a>
                </div>


               
            </section>

            <div class="credit">&copy; copyright @ <?= date('Y'); ?> by <span>Assumpta</span> | All rights reserved!</div>
        </footer>


       






  <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
   <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    
<script src="script.js"></script>
   





<script>
  const swiper = new Swiper('.mySwiper', {
    loop: true,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
  });










  const profileIcon = document.getElementById("profile-icon");
const profileMenu = document.getElementById("profile-menu");

profileIcon.addEventListener("click", () => {
  profileMenu.classList.toggle("show-menu");
});

// Optional: Hide dropdown when clicking outside
window.addEventListener("click", (e) => {
  if (!e.target.closest(".profile-dropdown")) {
    profileMenu.classList.remove("show-menu");
  }
});




navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   profile.classList.remove('active');
}

// function loader(){
//    document.querySelector('.loader').style.display = 'none';
// }

// function fadeOut(){
//    setInterval(loader, 2000);
// }

// window.onload = fadeOut;


function loader(){
   document.querySelector('.loader').style.display = 'none';
}

function fadeOut(){
   setTimeout(loader, 2000); // delay hiding once
}

window.onload = fadeOut;


document.querySelectorAll('input[type="number"]').forEach(numberInput => {
   numberInput.oninput = () =>{
      if(numberInput.value.length > numberInput.maxLength) numberInput.value = numberInput.value.slice(0, numberInput.maxLength);
   };
});




 setTimeout(() => {
      const msg = document.querySelector('.message');
      if(msg) msg.remove();
   }, 5000);




   function myFunction() {
  let x = document.body;
  x.classList.toggle("w3-black");
}





navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   profile.classList.remove('active');
}

</script>

   
   
</body>
</html>