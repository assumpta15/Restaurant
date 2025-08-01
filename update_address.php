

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
    header('location:home.php');
}


if(isset($_POST['submit'])){
    $address = $_POST['flat'] . ',' .$_POST['building'] . ',' .$_POST['area'] . ','
    .$_POST['town'] . ',' .$_POST['city'] .$_POST['state'] . ',' .$_POST['country'] . '-' .$_POST['pin_code'];


    $address = filter_var($address, FILTER_SANITIZE_STRING);
    $update_address = $conn-> prepare('UPDATE `food` SET address = ? WHERE id = ?');
    $update_address->execute([$address, $user_id]);

    $message[] = 'address updated';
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
   border:1px solid var(--black);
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
   border:1px solid var(--black);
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
   border:1px solid var(--black);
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
.disabled{
   opacity: .5;
   user-select: none;
   pointer-events: none;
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
            <a href="profile.php" class="btn">Profile</a>
            <a href="user_logout.php" onclick="return confirm('logout from this website?');" class="delete-btn">logout</a>
         </div>
         <p class="account">
            <a href="login.php">Login</a> or
            <a href="register.php">Register</a>
         </p> 
         <?php
            }else{
         ?>
            <p class="name">please login first!</p>
            <a href="login.php" class="btn">Login</a>
         <?php
          }
         ?>
      </div>

   </section>

</header>

<!-- UPDATE ADDRESS STARTS -->

<section class="form-container">

   <form action="" method="post">
      <h3>your address</h3>
      <input type="text" class="box" placeholder="flat no." required maxlength="50" name="flat">
      <input type="text" class="box" placeholder="building no." required maxlength="50" name="building">
      <input type="text" class="box" placeholder="area name" required maxlength="50" name="area">
      <input type="text" class="box" placeholder="town name" required maxlength="50" name="town">
      <input type="text" class="box" placeholder="city name" required maxlength="50" name="city">
      <input type="text" class="box" placeholder="state name" required maxlength="50" name="state">
      <input type="text" class="box" placeholder="country name" required maxlength="50" name="country">
      <input type="number" class="box" placeholder="pin code" required max="999999" min="0" maxlength="6" name="pin_code">
      <input type="submit" value="save address" name="submit" class="btn">
   </form>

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

<div class="credit">&copy; copyright @ <?= date('Y'); ?> by <span>Assumpta</span> | All rights reserved!</div>
        </footer>
    
</body>
</html>