<div class="container">
    <h1>Ask A Question</h1>
   
    <form action="<?php echo $base_url.'/server/requests.php'?>" method="Post">
  

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="title" class="form-label"> title</label>
    <input type="text" name="title" class="form-control" id="title" placeholder="Enter Question">
    
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="Description" class="form-label"> Description</label>
    <textarea  name="description" class="form-control" id="Description" placeholder="Enter Description"></textarea>
    
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="category" class="form-label"> category</label>
   <?php
   include("category.php");
   ?>
    
  </div>

 
 
<div class="col-6 offset-sm-3">
  <button type="submit" name="ask" class="btn btn-primary" value="ask">Ask Question</button>
  </div>
</form>
</div>