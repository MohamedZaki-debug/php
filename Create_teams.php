<?php

    include("./include/db.php");
    include("./include/header.php");
    


?>

<body>


    <div class="card mx-auto w-50 mt-5" >
        <div class=" card-header text-white" style="background-color: rgb(86, 53, 135);">
            <h3>Add a team</h3>
        </div>

        <div class="card-body" style="background-color:rgb(235, 235, 235) ;">
                <form action="" method="post">
                    
                <div class="mb-2">
                    <label for="class_name" class=" form-label">Name</label>
                    <input type="text" name="class_name" class=" form-control" required>
                </div>

                <div class="mb-2">
                    <label for="points" class=" form-label">Points</label>
                    <input type="number" name="points" class=" form-control" min="0" required>
                </div>

                <div class="mb-2">
                    <label for="goals-scored" class=" form-label">Goals scored</label>
                    <input type="number" name="goals_scored" class=" form-control" min="0" required>
                </div>

                <div class="mb-2">
                    <label for="goals_conceded" class=" form-label">Goals Conceded</label>
                    <input type="number" name="goals_conceded" class=" form-control" min="0" required>
                </div>

                <div>
                    <button class="w-100 mt-3 btn_ind" type="submit">ADD</button>
                </div>


                </form>
        </div>
    </div>
    
    <?php
    
    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $class_name = $_POST["class_name"];
        $points = $_POST["points"];
        $goals_scored = $_POST["goals_scored"];
        $goals_conceded = $_POST["goals_conceded"];

        $stmt = $pdo -> prepare("INSERT INTO `teams`(`class_name`, `points`, `goals_scored`, `goals_conceded`) VALUES (?,?,?,?)");

        $stmt -> execute([$class_name,$points,$goals_scored,$goals_conceded]);

        header("Location:./index.php");

    }

    
    ?>
    

    <script src="./js/bootstrap.bundle.min.js"></script>
</body>


<?php include("./include/footer.php")?>


</html>