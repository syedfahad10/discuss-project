


    <?php
    session_start();

    include("../common/db.php");



    if (isset($_POST['signup'])) {

        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $address = $_POST['address'];



        $users = $conn->prepare("INSERT INTO `users` (username, email, password, address) VALUES ('$username', '$email', '$password','$address')");
        $result = $users->execute();


        if ($result) {
            header("location:/discussproject");
        } else {
            echo "New user not registered";
        }
    } else if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $username = "";
        $query = "select * from users where email='$email' and password='$password' ";

        $result = $conn->query($query);

        if ($result->num_rows == 1) {

            foreach ($result as $row) {
                $username = $row['username'];
            }

            $_SESSION["users"] = ["username" => $username, "email" => $email, "user_id" => $row['id']];
            header("location:/discussproject");
        } else {
            echo "New user not registered";
        }
    } else if (isset($_GET['logout'])) {
        session_unset();
        header("location:/discussproject?login=true");
    } else if (isset($_POST["ask"])) {


        $title = $_POST['title'];
        $description = $_POST['description'];
        $category_id = $_POST['category'];
        $user_id = $_SESSION['users']['user_id'];



        $questions = $conn->prepare("INSERT INTO `questions` (title, description, category_id, user_id) VALUES ('$title', '$description', '$category_id','$user_id')");
        $result = $questions->execute();


        if ($result) {
            header("location:/discussproject");
        } else {
            echo "question is added to website";
        }
    } else if (isset($_POST["answer"])) {

        $answer = $_POST['myanswer'];
        $question_id = $_POST['question_id'];
        $user_id = $_SESSION['users']['user_id'];



        $query = $conn->prepare("INSERT INTO `answers` (answer, question_id , user_id) VALUES ('$answer', '$question_id','$user_id')");
        $result = $query->execute();


        if ($result) {
            header("location:/discussproject");
        } else {
            echo "Answer is not submitted";
        }
    }else if (isset($_GET["delete"])){
        $qid= $_GET['delete'];
        $query= $conn->prepare("delete from questions where id =$qid");
        $result = $query->execute();
            header("location:/discussproject?u-id=1");

    if ($result) {
            header("location:/discussproject");
    }else {
            echo "question not delete";
        }
    }


    ?>





