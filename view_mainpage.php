<!DOCTYPE html>
<html>
<head>
    <style>
        #layout-title {
            position:absolute;
            width:100%; height:80px;
            top:0; left:0;
            text-align:center;
            background-color:Beige;
        }
        #layout-left {
            position:absolute;
            top:80px; left:0;
            width:100px; height:calc(100vh - 80px);
            background-color:AliceBlue;
        }
        #layout-right {
            position:absolute;
            top:80px; left:100px;
            width:calc(100vw - 100px); height:calc(100vh - 80px);
        }
        #nav-buttons {
            position:absolute;
            width:80px;
            top:15px; left:calc(50% - 40px);
        }
        #nav-buttons > button {
            display:inline-block;
            width:80px;
        }
        #blanket {
            display:none;
            position:absolute;
            top:0; left:0;
            width:100%; height:100%;
            background-color:LightGrey;
            opacity:0.5;
            z-index:998;
        }
        .modal {
            display:none;
            position:absolute;
            width:400px; height:300px;
            top:calc(50% - 150px); left:calc(50% - 200px);
            border:1px solid black;
            background-color:White;
            z-index:999;
        }
        .modal label {
            display:inline-block; 
            width:80px;
            position:relative;
            left:5px;
        }
        #modal-Question #cancel-question {
            position:absolute;
            left:5px; bottom:5px;
        }
        #modal-ask #submit-ask {
            position:absolute;
            right:5px; bottom:5px;
        }
        #modal-ask #cancel-ask {
            position:absolute;
            left:5px; bottom:5px;
        }
        #modal-Question #submit-question {
            position:absolute;
            right:5px; bottom:5px;
        }
    </style>
</head>
<body>
    <div id='layout-title'>
        <h1>TRU Questions and Answers - MainPage</h1>
    </div>
    
    <div id='layout-left'>
        <div id='nav-buttons'>
            <button class='button-nav' id='button-Question'>Post A Questio</button><br><br>
            <button class='button-nav' id='button-Ask'>Search Question</button><br><br>
            <button class='button-nav' id='button-signout'>SignOut</button>
        </div>
    </div>
    
    <div id='layout-right'>
        <div id='blanket'></div>
        <div class='modal' id='modal-Question'>
            <h2 style='text-align:center'>Post A Question</h2>
            <hr>
            <br>
            <form>
                <input type="hidden" name="page" value="MainPage">
                <input type="hidden" name="command" value="Ask">
                <label for='Question'>Ask A Question:</label>
                <input id='Question2' type='text' name='ask' placeholder = 'Question?'><br>
                <input id='cancel-ask' type='button' value='Cancel'>
                <input id='submit-ask' type='button' value='Submit'>
            </form>
        </div>

        <div id='blanket'></div>
        <div class='modal' id='modal-ask'>
            <h2 style='text-align:center'>Search Question</h2>
            <hr>
            <br>
            <form>
                <input type="hidden" name="page" value="MainPage">
                <input type="hidden" name="command" value="Question">
                <label for='Question'>Search Term:</label>
                <input id='Question1' type='text' name='Term' placeholder = 'Search?'><br>
                <input id='cancel-question' type='button' value='Cancel'>
                <input id='submit-question' type='button' value='Submit'>
            </form>
        </div>

        <div id='blanket'></div>
        <div class='modal' id='modal-signout'>
            <h2 style='text-align:center'>Sign Up</h2>
            <hr>
            <br>
        <div>
            <form id="SignOut" action="controller.php" method="get">
                <input type="hidden" name="page" value="ViewPage">
                <input type="hidden" name="command" value="Signout">
                <input id='signout' type='submit' value='signout'>
            </form>
    </div>
    </div>
</body>

<script>
    document.getElementById('button-Question').addEventListener('click', function() {
        document.getElementById('blanket').style.display = 'block';
        document.getElementById('modal-Question').style.display = 'block';
    });
    document.getElementById('button-Ask').addEventListener('click', function() {
        document.getElementById('blanket').style.display = 'block';
        document.getElementById('modal-ask').style.display = 'block';
    });
    document.getElementById('cancel-ask').addEventListener('click', function() {
        document.getElementById('blanket').style.display = 'none';
        document.getElementById('modal-ask').style.display = 'none';
    });
    document.getElementById('cancel-Question').addEventListener('click', function() {
        document.getElementById('blanket').style.display = 'none';
        document.getElementById('modal-Question').style.display = 'none';
    });
    document.getElementById('blanket').addEventListener('click', function() {
        document.getElementById('blanket').style.display = 'none';
        document.getElementById('modal-Question').style.display = 'none';
        document.getElementById('modal-ask').style.display = 'none';
    });

    document.getElementById('button-signout').addEventListener('click', function() {
        document.getElementById("SignOut").submit();
    });

    document.getElementById('submit-question').addEventListener('click', function() {
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (xhttp.readyState === 4 && xhttp.status === 200) {
                document.getElementById('layout-right').innerText = xhttp.responseText;
            }
        };
        var controller = "controller.php";
        var query = "page=MainPage&command=Question&Term=" + encodeURIComponent(document.getElementById('Question1').value);
        xhttp.open("POST", controller, true);
        xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhttp.send(query);
    });
    
    document.getElementById('submit-ask').addEventListener('click', function() {
        var controller = "controller.php";
        var query = "page=MainPage&command=Ask&ask=" + encodeURIComponent(document.getElementById('Question2').value);
        xhttp.open("POST", controller, true);
        xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhttp.send(query);
    });
</script>

</html>

