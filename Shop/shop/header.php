<nav class="navbar navbar-inverse navabar-fixed-top">
               <div class="container">
                   <div class="navbar-header">
                       <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                           <span class="icon-bar"></span>
                           <span class="icon-bar"></span>
                           <span class="icon-bar"></span>
                       </button>
                       <a href="" class="navbar-brand"><font size="30" face="Baskerville Old Face">Paws & Tails</font></a>
                   </div>
                   
                   <div class="collapse navbar-collapse" id="myNavbar">
                       <ul class="nav navbar-nav navbar-right">
                           <?php
                           if(isset($_SESSION['email'])){
                           ?>
                          <li><a href="http://localhost:8080/Project_6BCA/signup/Website/Home/Home.html"><span class="glyphicon glyphicon-shopping-cart"></span><font face="Baskerville Old Face" size="6 "> Home</font></a></li>
 	<li><a href="cart.php"><span class="glyphicon glyphicon-shopping-cart"></span><font face="Baskerville Old Face" size="6 "> Cart</font></a></li>
                           <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span><font face="Baskerville OldFace" size="6">  Logout</font></a></li>
                           <?php
                           }else{
                            ?>
                            <li><a href="http://localhost:8080/Project_6BCA/signup/Website/Home/Home.html"><span class="glyphicon glyphicon-user"></span><font face="Baskerville Old Face" size="6"> Home</font></a></li>
	<li><a href="cart.php"><span class="glyphicon glyphicon-user"></span><font face="Baskerville Old Face" size="6"> Cart</font></a></li>
                           <li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span><font face="Baskerville Old Face" size="6"> Logout</font></a></li>
                           <?php
                           }
                           ?>
                           
                       </ul>
                   </div>
               </div>
</nav>