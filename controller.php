<?php
    // TODO: Replace the dummy database credentials below with your own values
        $conn = mysqli_connect('localhost', 'your_db_username', 'your_db_password', 'your_db_name');
        if (mysqli_connect_errno()) {
            echo 'Failed to connect: ' . mysqli_connect_error();
            exit();
        }
    function isValidUser($conn, $username, $password) {
        
        $sql = "SELECT * FROM Users WHERE Username = '$username' AND Password = '$password'";
        $result = mysqli_query($conn, $sql);

        return mysqli_num_rows($result) > 0;
    }

    function SignupUser($conn, $username, $password, $email) {
        $username = $_GET['username'];
        $password = $_GET['password'];
        $email = $_GET['email'];
        $current_date = date("Ymd");
        $sql = "insert into Users values (NULL, '$username', '$password', '$email', '$current_date')";
        $result = mysqli_query($conn, $sql);

        return $result;
    }

    function userExists($conn, $username) {
        $sql = "SELECT * FROM Users WHERE Username = '$username'";
        $result = mysqli_query($conn, $sql);

        return mysqli_num_rows($result) > 0;
    }

    function searchQuestions($term, $conn) {
        $sql = "SELECT * FROM Questions WHERE Question LIKE '%$term%'";
        $result = mysqli_query($conn, $sql);
        return json_encode($result);
    }

    if (empty($_GET['page'])) {
        $display_modal_window = 'none';
        include('view_startpage.php');
        exit();

    } elseif ($_GET['page'] == 'StartPage') {
        if ($_GET['command'] == 'Signup') {
            $username = $_GET['username'];
            $password = $_GET['password'];
            $email = $_GET['email'];
            SignupUser($conn, $username, $password, $email);
            $display_modal_window = 'signin';
            include('view_startpage.php');
        }
        
        if ($_GET['command'] == 'SignIn') {
            $username = $_GET['username'];
            $password = $_GET['password'];
            if (!isValidUser($conn, $username, $password)) {
                $display_modal_window = 'signin';
                include('view_startpage.php');
            } else {
                include('view_mainpage.php');
            }
        }
    } elseif ($_GET['page'] == 'ViewPage') {
        if ($_GET['command'] == 'Signout') {
            include('view_startpage.php');
        }
    }
    elseif ($_POST['page'] == 'MainPage') {
        if ($_POST['command'] == 'Question') {
            $term = $_POST['Term'];
            $result = searchQuestions($term, $conn);
            echo $result;  
        }
    }
    elseif ($_POST['page'] == 'MainPage') {
        if ($_POST['command'] == 'Ask') {
            $term = $_POST['Ask'];
            $username = $_GET['username'];
            $sql = "insert into Questions values (NULL,'$term','$username','$current_date')"; 
            $result = mysqli_query($conn, $sql);

            return $result;
        }
    }
?>
