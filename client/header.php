<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="" />
    </a>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="./">Home</a>
        </li>
        <?php

        if (isset($_SESSION['users']['username'])) { ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo $base_url . '/server/requests.php' ?>?logout=true">logout(<?php echo$_SESSION['users']['username']; ?>)</a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="?ask=true">Ask A Question</a>
          </li>

          <li class="nav-item">
           
            <a class="nav-link " href="?u-id=<?php echo $_SESSION['users']['user_id'];?>">My Questions</a>
          </li>
        <?php  } ?>



        <?php
             if (isset($_SESSION['users']['username'])) {

             }else{
         ?>
          <li class="nav-item">
            <a class="nav-link" href="?login=true">login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?signup=true">signup</a>
          </li>
        <?php  
             }
        ?>



        <li class="nav-item">
          <a class="nav-link" href="#">category</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?latest=true">latest Question</a>

        </li>
      </ul>
      <form action="" class="d-flex">
        <input type="search" class="form-control me-2" name="search" placeholder="search questions">
        <button type="submit" class="btn btn-outline-success" >search</button>

      </form>
    </div>
  </div>
</nav>