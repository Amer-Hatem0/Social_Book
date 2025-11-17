<?php 
  session_start();

  if (!isset($_SESSION['username'])) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Chat App - Sign Up</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
	<link rel="stylesheet" 
	      href="css/style.css">
	<link rel="icon" href="img/logo.png">
	<link rel="stylesheet" href="../vendor/css/all.min.css">
        <link rel="stylesheet" href="../vendor/css/bootstrap.min.css">
		<link rel="stylesheet" href="../vendor/css/lightbox.min.css">
        <link rel="stylesheet" href="../assets/css/style.css">
		<link rel="stylesheet" href="../assets/css/chat.css">
</head>
<nav class="navbar navbar-expand-lg  fixed-top">
            <div class="container-fluid justify-content-start">
                <a class="navbar-brand fredoka-font" href="../index.html">
                    <img src="../assets/images/logo.png" class="logo ">

                </a>

                <div class="search d-none d-lg-block d-flex align-items-center
                    bg-gray p-2 rounded-pill ms-5">
                    <i class="fa-solid fa-magnifying-glass ms-2 text-secondary"></i>
                    <input type="search" class="bg-transparent border-0 mx-sm-2"
                        placeholder="Start typing to search..">
                </div>

                <div class="first-list d-none d-xl-block"
                    id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page"
                                href="#">
                                <i class="fa-solid fa-house"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../stories.html">
                                <i class="fa-solid fa-bolt"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="../video.html">
                                <i class="fa-solid fa-video"></i>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user.html">
                                <i class="fa-solid fa-user-group"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../shopping.html">
                                <i class="fa-solid fa-bag-shopping"></i>
                            </a>
                        </li>
                    </ul>
                </div>


                <div class="second-list d-none d-lg-block ms-auto"
                    id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active position-relative"
                                aria-current="page" href="#">
                                <i class="fa-solid fa-bell position-relative " onclick="showDropdown()"></i>
                                <span class="p-1 rounded-circle bg-warning
                                    position-absolute"></span>
                                    <div id="dropdown" class="drop" style="display: none;">
                                       <p>Notification</p>
                                        <ul>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-8.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2"> Hurin Seary</h3>
                                                <span class="ms-auto ">2:20 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-7.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">Victor Exrixon</h3>
                                                <span class="ms-auto ">3:28 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-6.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">
                                                    Surfiya Zakir</h3>
                                                <span class="ms-auto ">4:17 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-5.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">Goria Coast</h3>
                                                <span class="ms-auto ">1:33 am</span>
                                            </li>
                                        </ul>
                                      </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fa-regular fa-message message-btn"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="../settings.html"   >
                                <i class="fa-solid fa-gear infinite-rotate"></i>
                            </a>
                        </li>
                        <li class="nav-item" >
                            <a class="nav-link" href=".././php/logout.php">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </a>
                        </li>
                    </ul>
                </div>


                <div class="third-list d-block d-lg-none ms-auto"
                    id="navbarSupportedContent">
                    <ul class="list-unstyled me-auto mb-2 mb-lg-0 d-flex
                        align-items-center">
                        <li class="nav-item">
                            <a class="nav-link active position-relative"
                                aria-current="page" href="#">
                                <i class="fa-solid fa-bell position-relative " onclick="showDropdown2()"></i>
                                <span class="p-1 ms-3 mb-4 rounded-circle bg-warning
                                    position-absolute"></span>
                                    <div id="dropdown2" class="drop2" style="display: none;">
                                       <p>Notification</p>
                                        <ul>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-8.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2"> Hurin Seary</h3>
                                                <span class="ms-auto ">2:20 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-7.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">Victor Exrixon</h3>
                                                <span class="ms-auto ">3:28 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-6.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">
                                                    Surfiya Zakir</h3>
                                                <span class="ms-auto ">4:17 pm</span>
                                            </li>
                                            <li class="ll d-flex align-items-center item mb-2">
                                                <img src="assets/images/user-5.png" alt="user
                                                    image" class="w35">
                                                <h3 class="ms-2">Goria Coast</h3>
                                                <span class="ms-auto ">1:33 am</span>
                                            </li>
                                        </ul>
                                      </div>
                            </a>
                        </li>
                        <li class="nav-item  message-btn">
                            <a class="nav-link active message-btn ">
                                <i class="fa-regular fa-comment message-btn "></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link "  href="../video.html">
                                <i class="fa-solid fa-video"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <button class="offcanva-btn border-0
                                    position-relative" type="button"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasExample"
                                    aria-controls="offcanvasExample">
                                </button>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="offcanvas offcanvas-start d-block d-lg-none"
        data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1"
        id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-body">
            <div class="content-card mb-3 p-2 shadow-xss rounded">
                <p class="text-capitalize text-gray">new feeds</p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="../index.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-tv bg-blue-gradiant"></i>
                            <h3 class="ms-3">Newsfeed</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../badg.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-award bg-red-gradiant"></i>
                            <h3 class="ms-3">Bades</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../stories.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-globe bg-gold-gradiant "></i>
                            <h3 class="ms-3">Explore Stories</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../user.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-bolt bg-mini-gradiant"></i>
                            <h3 class="ms-3">Popular Groups</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../profile.html" class="d-flex
                            align-items-center">
                            <i class="fa-regular fa-user bg-blue-gradiant"></i>
                            <h3 class="ms-3">Author Profile</h3>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="content-card mb-3 p-2 shadow-xss rounded">
                <p class="text-capitalize text-gray">more pages</p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="../email.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-inbox"></i>
                            <h3 class="ms-3">Email Box</h3>
                            <span class="bg-warning text-white ms-auto px-2
                                py-1 rounded">
                                584
                            </span>
                        </a>
                    </li>



  
                    <li class="mb-3">
                        <a href="../event.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-location-dot"></i>
                            <h3 class="ms-3">Latest Events</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../shopping.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-cart-shopping"></i>

                            <h3 class="ms-3">Shop</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../video.html" class="d-flex
                            align-items-center">
                            <i class="fa-brands fa-youtube"></i>
                            <h3 class="ms-3">Live Stream</h3>
                        </a>
                    </li>

                </ul>
            </div>

            <div class="content-card mb-3 p-2 shadow-xss rounded">
                <p class="text-capitalize text-gray">account</p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="../settings.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-gear"></i>
                            <h3 class="ms-3">Settings</h3>
                        </a>
                    </li>

                    <li class="mb-3 message-btn">
                        <a href="#" class="d-flex
                            align-items-center">
                            <i class="fa-regular fa-message"></i>
                            <h3 class="ms-3 message-btn">Chat</h3>
                            <span class="bg-warning text-white ms-auto px-2
                                py-1 rounded">
                                23
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
<body class="d-flex
             justify-content-center
             align-items-center
             vh-100 mt-5">
	 <div class="w-400 p-5 shadow rounded">
	 	<form method="post" 
	 	      action="app/http/signup.php"
	 	      enctype="multipart/form-data">
	 		<div class="d-flex
	 		            justify-content-center
	 		            align-items-center
	 		            flex-column">

	 		<img src="img/logo.png" 
	 		     class="w-25">
	 		<h3 class="display-4 fs-1 
	 		           text-center">
	 			       Sign Up</h3>   
	 		</div>

	 		<?php if (isset($_GET['error'])) { ?>
	 		<div class="alert alert-warning" role="alert">
			  <?php echo htmlspecialchars($_GET['error']);?>
			</div>
			<?php } 
              
              if (isset($_GET['name'])) {
              	$name = $_GET['name'];
              }else $name = '';

              if (isset($_GET['username'])) {
              	$username = $_GET['username'];
              }else $username = '';
			?>

	 	  <div class="mb-3">
		    <label class="form-label">
		           Name</label>
		    <input type="text"
		           name="name"
		           value="<?=$name?>" 
		           class="form-control">
		  </div>

		  <div class="mb-3">
		    <label class="form-label">
		           User name</label>
		    <input type="text" 
		           class="form-control"
		           value="<?=$username?>" 
		           name="username">
		  </div>


		  <div class="mb-3">
		    <label class="form-label">
		           Password</label>
		    <input type="password" 
		           class="form-control"
		           name="password">
		  </div>

		  <div class="mb-3">
		    <label class="form-label">
		           Profile Picture</label>
		    <input type="file" 
		           class="form-control"
		           name="pp">
		  </div>
		  
		  <button type="submit" 
		          class="btn btn-primary">
		          Sign Up</button>
		  <a href="index.php">Login</a>
		</form>
	 </div>
</body>
</html>
<?php
  }else{
  	header("Location: home.php");
   	exit;
  }
 ?>