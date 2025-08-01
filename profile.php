<?php

$db_name = 'mysql:host=localhost;dbname=digital';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
//    header('location:home.php');
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>profile</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="style.css">


   <style>
    .footer .grid{
    /* display: grid;
    grid-template-columns: repeat(auto, minmax(27rem, 1fr));
    gap: 2rem;
    align-items: flex-start; */

     display: grid;
  grid-template-columns: auto auto auto auto;
  /* background-color: dodgerblue; */
  padding: 10px;
  align-items: flex-start;
}
.user-profile .box{
    /* border: 1px solid var(--black); */
    padding: 2rem;
     text-align: center; 
    max-width: 40rem;
    margin: 0 auto;
   
}
.user-profile .box img{
    width: 100%;
    height: 20rem;
    object-fit: contain;
}
.user-profile .box p{
    margin: 1.5rem 0;
    line-height: 1.5;
   
    font-size: 1.6rem;

}
.user-profile .box p i{
    color: var(--light-color);
    margin-right: 1.7rem;
}
.user-profile .box p span{
    color: var(--black);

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

</style>

</head>
<body>
   
<!-- header section starts  -->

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
         <a href="home.php">home</a>
         <a href="about.php">about</a>
         <a href="menu.php">menu</a>
         <a href="orders.php">orders</a>
         <a href="contact.php">contact</a>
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
    <p class="username">shaikh anas</p>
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



<!-- header section ends -->

<section class="user-details">

   <div class="user">
      <?php
         
      ?>
      <img src="image/user-icon.png" alt="">
      <p><i class="fas fa-user"></i><span><span><?= (isset($fetch_profile['name']))  ?></span></span></p>
      <p><i class="fas fa-phone"></i><span><?= (isset( $fetch_profile['number'])) ?></span></p>
      <p><i class="fas fa-envelope"></i><span><?= (isset($fetch_profile['email'])) ?></span></p>
      <a href="update_profile.php" class="btn">update info</a>
      <p class="address"><i class="fas fa-map-marker-alt"></i><span><?php 
 
if (!isset($fetch_profile['address']) || $fetch_profile['address'] == '') {
    echo 'Please enter your address';
} else {
    echo $fetch_profile['address'];
}
?>
</span></p>
      <a href="update_address.php" class="btn">update address</a>
   </div>

</section>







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

             <div class="credit">&copy; copyright @ <?= date('Y'); ?> by <span>Assumpta</span> | all rights reserved!</div>
        </footer>









<!-- custom js file link  -->
<script src="js/script.js"></script>


<script>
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


avbar = document.querySelector('.header .flex .navbar');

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