<div class="container">
    <h1>Login</h1>
   
    <form action="<?php echo $base_url.'/server/requests.php'?>" method="Post">
  

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="email" class="form-label">User Email</label>
    <input type="text" name="email" class="form-control" id="Email" placeholder="Enter Email Id">
    
  </div>


  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="password" class="form-label">User Password</label>
    <input type="text" name="password" class="form-control" id="password" placeholder="Enter password">
    
  </div>

 
 
<div class="col-6 offset-sm-3">
  <button type="submit" name="login" class="btn btn-primary">login</button>
  </div>
</form>
</div>