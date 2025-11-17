<?php 
  session_start();

  if (isset($_SESSION['username'])) {
  	# database connection file
  	include 'app/db.conn.php';

  	include 'app/helpers/user.php';
  	include 'app/helpers/conversations.php';
    include 'app/helpers/timeAgo.php';
    include 'app/helpers/last_chat.php';

  	# Getting User data data
  	$user = getUser($_SESSION['username'], $conn);

  	# Getting User conversations
  	$conversations = getConversation($user['user_id'], $conn);

?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="../vendor/css/all.min.css">
        <link rel="stylesheet" href="../vendor/css/bootstrap.min.css">
		<link rel="stylesheet" href="../vendor/css/lightbox.min.css">
        <link rel="stylesheet" href="../assets/css/style.css">
		<link rel="stylesheet" href="../assets/css/chat.css">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Chat App - Home</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
	<link rel="stylesheet" 
	      href="css/style.css">
	<link rel="icon" href="img/logo.png">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
    <!-- end navbar -->

    <!-- start sidebar -->
    <aside class="sidebar position-fixed d-none d-lg-block " style="height:100vh;width:260px;overflow:auto;padding-bottom:10%">
        <div class="p-3">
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
                        <a href="../video.html" class="d-flex
                            align-items-center">
                            <i class="fa-brands fa-youtube"></i>
                            <h3 class="ms-3">Live Stream</h3>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="../shopping.html" class="d-flex
                            align-items-center">
                            <i class="fa-solid fa-cart-shopping"></i>

                            <h3 class="ms-3">Shop</h3>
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
                    <li class="mb-3">
                        <div class="d-flex message-btn
                            align-items-center">
                            <i class="fa-regular fa-message message-btn"></i>
                            <h3 class="ms-3">Chat</h3>
                            <span class="bg-warning text-white ms-auto px-2
                                py-1 rounded">
                                23
                            </span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
        <!-- end sidebar -->
<body class="d-flex
             justify-content-center
             align-items-center
             vh-100">

			   <!-- start navbar -->
	
    <div class="p-2 w-400
                rounded shadow">
    	<div>
    		<div class="d-flex
    		            mb-3 p-3 bg-light
			            justify-content-between
			            align-items-center">
    			<div class="d-flex
    			            align-items-center">
    			    <img src="uploads/<?=$user['p_p']?>"
    			         class="w-25 rounded-circle">
                    <h3 class="fs-xs m-2"><?=$user['name']?></h3> 
    			</div>
    			<a href="logout.php"
    			   class="btn btn-dark">Logout</a>
    		</div>

    		<div class="input-group mb-3">
    			<input type="text"
    			       placeholder="Search..."
    			       id="searchText"
    			       class="form-control">
    			<button class="btn btn-primary" 
    			        id="serachBtn">
    			        <i class="fa fa-search"></i>	
    			</button>       
    		</div>
    		<ul id="chatList"
    		    class="list-group mvh-50 overflow-auto">
    			<?php if (!empty($conversations)) { ?>
    			    <?php 

    			    foreach ($conversations as $conversation){ ?>
	    			<li class="list-group-item">
	    				<a href="chat.php?user=<?=$conversation['username']?>"
	    				   class="d-flex
	    				          justify-content-between
	    				          align-items-center p-2">
	    					<div class="d-flex
	    					            align-items-center">
	    					    <img src="uploads/<?=$conversation['p_p']?>"
	    					         class="w-10 rounded-circle">
	    					    <h3 class="fs-xs m-2">
	    					    	<?=$conversation['name']?><br>
                      <small>
                        <?php 
                          echo lastChat($_SESSION['user_id'], $conversation['user_id'], $conn);
                        ?>
                      </small>
	    					    </h3>            	
	    					</div>
	    					<?php if (last_seen($conversation['last_seen']) == "Active") { ?>
		    					<div title="online">
		    						<div class="online"></div>
		    					</div>
	    					<?php } ?>
	    				</a>
	    			</li>
    			    <?php } ?>
    			<?php }else{ ?>
    				<div class="alert alert-info 
    				            text-center">
					   <i class="fa fa-comments d-block fs-big"></i>
                       No messages yet, Start the conversation
					</div>
    			<?php } ?>
    		</ul>
    	</div>
    </div>
	  

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
	$(document).ready(function(){
      
      // Search
       $("#searchText").on("input", function(){
		
       	 var searchText = $(this).val();
         if(searchText == "") return;
         $.post('./app/ajax/search.php', 
         	     {
         	     	key: searchText
         	     },
         	   function(data, status){
                  $("#chatList").html(data);
         	   });
       });

       // Search using the button
       $("#serachBtn").on("click", function(){
       	 var searchText = $("#searchText").val();
         if(searchText == "") return;
         $.post('./app/ajax/search.php', 
         	     {
         	     	key: searchText
         	     },
         	   function(data, status){
                  $("#chatList").html(data);
         	   });
       });


      /** 
      auto update last seen 
      for logged in user
      **/
      let lastSeenUpdate = function(){
      	$.get("./app/ajax/update_last_seen.php");
      }
      lastSeenUpdate();
      /** 
      auto update last seen 
      every 10 sec
      **/
      setInterval(lastSeenUpdate, 10000);

    });
</script>

<script src="../vendor/js/bootstrap.min.js"></script>
        <!-- jquery -->
        <script src="../vendor/js/jquery-3.6.4.min.js"></script>
        <!-- lightbox -->
        <script src="../vendor/js/lightbox.min.js"></script>
        <!-- owl -->
        <script src="../vendor/js/owl.carousel.min.js"></script>
        <!-- custmoized --> 
        <script src="../assets/js/main3.js"></script>
        <script src="../assets/js/main.js"></script>
        <script src="../assets/js/main2.js"></script>

</body>
</html>
<?php
  }else{
  	header("Location: index.php");
   	exit;
  }
 ?>