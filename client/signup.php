<div class="container">
    <h1>signup</h1>
   
    <form method="post" action="<?php echo $base_url.'/server/requests.php'?>">
  <div class="col-6 offset-sm-3 margin-bottom-15" >
    <label for="username" class="form-label ">User Name</label>
    <input type="text" class="form-control" name="username" id="Username" placeholder="Enter username">
    
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="username" class="form-label">User Email</label>
    <input type="text" class="form-control" name="email" id="Email1" placeholder="Enter Email Id">
    
  </div>


  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="username" class="form-label">User Password</label>
    <input type="text" class="form-control" name="password" id="password" placeholder="Enter password">
    
  </div>

  
  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="username" class="form-label">User Address</label>
    <input type="text" class="form-control" name="address" id="address" placeholder="Enter address">
    
  </div>
 
<div class="col-6 offset-sm-3">
  <button type="submit" name="signup" class="btn btn-primary" value="signup">signup</button>
  </div>
</form>
</div>