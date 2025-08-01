<?php


$db_name = 'mysql:host=localhost;dbname=digital';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

session_start();

$message = [];

$user_id = $_SESSION['user_id'] ?? 0;

$fetch_profile = null;

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
};

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);

   if(!empty($name)){
      $update_name = $conn->prepare("UPDATE `food` SET name = ? WHERE id = ?");
      $update_name->execute([$name, $user_id]);
   }

   if(!empty($email)){
      $select_email = $conn->prepare("SELECT * FROM `food` WHERE email = ?");
      $select_email->execute([$email]);
      if($select_email->rowCount() > 0){
         $message[] = 'email already taken!';
      }else{
         $update_email = $conn->prepare("UPDATE `food` SET email = ? WHERE id = ?");
         $update_email->execute([$email, $user_id]);
      }
   }

   if(!empty($number)){
      $select_number = $conn->prepare("SELECT * FROM `food` WHERE number = ?");
      $select_number->execute([$number]);
      if($select_number->rowCount() > 0){
         $message[] = 'number already taken!';
      }else{
         $update_number = $conn->prepare("UPDATE `food` SET number = ? WHERE id = ?");
         $update_number->execute([$number, $user_id]);
      }
   }
   
   $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
   $select_prev_pass = $conn->prepare("SELECT password FROM `food` WHERE id = ?");
   $select_prev_pass->execute([$user_id]);
   $fetch_prev_pass = $select_prev_pass->fetch(PDO::FETCH_ASSOC);
   $prev_pass = $fetch_prev_pass['password'];
   $old_pass = sha1($_POST['old_pass']);
   $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
   $new_pass = sha1($_POST['new_pass']);
   $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
   $confirm_pass = sha1($_POST['confirm_pass']);
   $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);

   if($old_pass != $empty_pass){
      if($old_pass != $prev_pass){
         $message[] = 'old password not matched!';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'confirm password not matched!';
      }else{
         if($new_pass != $empty_pass){
            $update_pass = $conn->prepare("UPDATE `food` SET password = ? WHERE id = ?");
            $update_pass->execute([$confirm_pass, $user_id]);
            $message[] = 'password updated successfully!';
         }else{
            $message[] = 'please enter a new password!';
         }
      }
   }  

}

















// if(!isset($admin_id)){

    //  $admin_id = $_SESSION['admin_id'];
//  header('location:admin_login.php');
// exit;
// }

// $admin_id = $_SESSION['admin_id'];



// if(isset($_POST['submit'])){

//    $name = $_POST['name'] ?? '';
//    $name = filter_var($name, FILTER_SANITIZE_STRING);

//    if(!empty($name)){
//       $select_name = $conn->prepare("SELECT * FROM `food` WHERE name = ?");
//       $select_name->execute([$name]);
      
      
//       if($select_name->rowCount() > 0){
//          $message[] = 'username already taken!';
//       }else{
//          $update_name = $conn->prepare("UPDATE `food` SET name = ? WHERE id = ?");
//          $update_name->execute([$name, $admin_id]);
//           $message[] = 'Name updated successfully!';
//       }
//    }

//    $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
//    $select_old_pass = $conn->prepare("SELECT password FROM `food` WHERE id = ?");
//    $select_old_pass->execute([$admin_id]);
//    $fetch_prev_pass = $select_old_pass->fetch(PDO::FETCH_ASSOC);
//    $prev_pass = $fetch_prev_pass['password'];
//    $old_pass = sha1($_POST['old_pass']);
//    $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
//    $new_pass = sha1($_POST['new_pass']);
//    $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
//    $confirm_pass = sha1($_POST['confirm_pass']);
//    $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);

//    if($old_pass != $empty_pass){
//       if($old_pass != $prev_pass){
//          $message[] = 'old password not matched!';
//       }elseif($new_pass != $confirm_pass){
//          $message[] = 'confirm password not matched!';
//       }else{
//          if($new_pass != $empty_pass){
//             $update_pass = $conn->prepare("UPDATE `food` SET password = ? WHERE id = ?");
//             $update_pass->execute([$confirm_pass, $admin_id]);
//             $message[] = 'password updated successfully!';
//          }else{
//             $message[] = 'please enter a new password!';
//          }
//       }
//    }

// }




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


<!-- UPDATE PROFILE SECTION -->

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>


<section class="form-container update-form">

   <form action="" method="post">
      <h3>update profile</h3>
      <input type="text" name="name" placeholder="<?= $fetch_profile['name']  ?? ''  ?>" class="box" maxlength="50">
      <input type="email" name="email" placeholder="<?= $fetch_profile['email']  ?? ''  ?>" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="number" name="number" placeholder="<?= $fetch_profile['number']  ?? '' ?>" class="box" min="0" max="9999999999" maxlength="10">
      <input type="password" name="old_pass" placeholder="enter your old password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="new_pass" placeholder="enter your new password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="confirm_pass" placeholder="confirm your new password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="submit" value="update now" name="submit" class="btn">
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