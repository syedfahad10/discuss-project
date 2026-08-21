
<div class="container">
    <h1 class="heading">Question</h1>
    <div class="row">
        <div class="col-8">
            <?php
            // include("../common/db.php");
            $query = "select * from questions where id =$qid";
            $result = $conn->query($query);
            $row = $result->fetch_assoc();
            $cid = $row["category_id"];
            echo "<h4 class='margin-bottom-15 question-title' > Questions:  " . $row['title'] . "</h4>
    <p class='margin-bottom-15'>" . $row['description'] . "</p>";
            include("answers.php");
            ?>
            <form action="<?php echo $base_url . '/server/requests.php' ?>" method="post">
                <input type="hidden" name="question_id" value="<?php echo $qid ?>">
                <textarea class="form-control class='margin-bottom-15'" name="myanswer" placeholder="Type your answer..."></textarea>

                <input type="submit" name="answer" value="write  your answer" class="btn btn-primary class='margin-bottom-15">
            </form>
        </div>
        <div class="col-4">
            <?php
            $CategoryQuery="select  name from category where id=$cid";
            $CategoryResult=$conn->query($CategoryQuery);
            $categoryRow=$CategoryResult->fetch_assoc(); 
            echo "<h1>".$categoryRow['name']."</h1>";

            $query="select * from questions where category_id=$cid and id!=$qid";
            $result=$conn->query($query);
        foreach($result as $row);
        $id=$row['id'];
        $title=$row['title'];

        echo "<div class='question-list'> <h4> <a href='?q-id=$id'>$title</a> </h4> </div>";
         
      

            ?>
        </div>
    </div>
</div>