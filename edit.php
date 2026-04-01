<?php

include("./include/db.php");
include("./include/header.php");
include

    $id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM `teams` WHERE id = ?");
$stmt->execute([$id]);
$team = $stmt->fetch();
?>

<div class="card mx-auto w-50 mt-5 text-white" style="background-color: rgb(86, 53, 135);">
    <div class=" card-header">
        <h3>Edit the Team Info</h3>
    </div>

    <div class="card-body">
        <form action="" method="post">

            <div class="mb-2">
                <label for="class_name" class=" form-label">Name</label>
                <input type="text" name="class_name" class=" form-control">
            </div>

            <div class="mb-2">
                <label for="points" class=" form-label">Points</label>
                <input type="number" name="points" class=" form-control">
            </div>

            <div class="mb-2">
                <label for="goals-scored" class=" form-label">Goals scored</label>
                <input type="number" name="goals_scored" class=" form-control">
            </div>

            <div class="mb-2">
                <label for="goals_conceded" class=" form-label">Goals Conceded</label>
                <input type="number" name="goals_conceded" class=" form-control">
            </div>

            <div>
                <button class="w-100 btn btn-light mt-3" type="submit">Update</button>
            </div>


        </form>
    </div>
</div>

<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {


    $class_name = $_POST["class_name"];
    $points = $_POST["points"];
    $goals_scored = $_POST["goals_scored"];
    $goals_conceded = $_POST["goals_conceded"];

    $stmt = $pdo->prepare("UPDATE `teams` SET `class_name`=?,`points`=?,`goals_scored`=?,`goals_conceded`=? WHERE id = ?");

    $stmt->execute([$class_name, $points, $goals_scored, $goals_conceded, $id]);

    header("Location: ./index.php");
}

?>


<script src="./js/bootstrap.bundle.min.js"></script>
</body>

</html>