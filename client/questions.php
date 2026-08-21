 <div class="container">
   <div class="row">
     <div class="col-8">
       <h1 class="heading">Question</h1>

       <?php
        // include("../common/db.php");
        if (isset($_GET["c-id"])) {
          $query = "select * from questions where category_id= $cid";
        } else if (isset($_GET["u-id"])) {
          $query = "select * from questions where user_id= $uid";
        } else if (isset($_GET["latest"])) {
          $query = "select * from questions order by id desc";
        } else if (isset($_GET["search"])) {
          $query = "select * from questions where `title` like '%$search%'   ";
          $result = $conn->query($query);
          foreach ($result as $row) {
            $title = $row['title'];
            $id = $row['id'];
            echo "<div class='row question-list'>
        <h4 class='myquestion'><a href='?q-id=$id'>$title </a>";
            echo isset($uid) ? "<a href='".$base_url."/server/requests.php?delete=$id'>Delete</a>" : NULL;
            echo "</h4></div>";
          }
        } else {
          $query = "select * from questions";
        };
        $result = $conn->query($query);
        foreach ($result as $row) {
          $title = $row['title'];
          $id = $row['id'];
          echo "<div class='row question-list'>
        <h4 class='myquestion'><a href='?q-id=$id'>$title </a>";
          echo isset($uid) ? "<a href='".$base_url."/server/requests.php?delete=$id'>Delete</a>" : NULL;
          echo "</h4></div>";
        }


        ?>
     </div>

     <div class="col-4">
       <?php
        include('categorylist.php');
        ?>
     </div>


   </div>
 </div>