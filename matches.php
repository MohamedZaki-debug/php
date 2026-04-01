<?php

    include("./include/header.php");
    include("./include/db.php");

    $stmt = $pdo -> prepare("SELECT * FROM `teams`");
    $stmt -> execute();
    $teams = $stmt -> fetchAll();


?>

<div class=" card mx-auto w-50 mt-5">
    <div class=" card-header text-white" style="background-color: rgb(86, 53, 135);">
        <h3>Add a New Match</h3>
    </div>
    <div class=" card-body" style="background-color:rgb(235, 235, 235) ;"> 
        <form action="" method="post" >

            <div class="mb-2">
                <label for="frs_team" class=" form-label">Select the First Team</label>
                <select name="frs_team" id="frs_team" class=" form-select" required>
                    <option value=""></option>
                    <?php foreach($teams as $team):?>
                        <option value="<?= $team["id"]?>"><?= $team["class_name"]?></option>
                    <?php endforeach?>
                </select>
            </div>

            <div class=" mb-2">
                <label for="sec_team" class=" form-label">Select the Second Team</label>
                <select name="sec_team" id="sec_team" class=" form-select" required>
                    <option value=""></option>
                    <?php foreach($teams as $team):?>
                        <option value="<?= $team["id"]?>"><?= $team["class_name"]?></option>
                    <?php endforeach?>
                </select>
            </div>

            <div class="mb-2">
                <label for="team1_goals" class=" form-label">Number of Goals of the First Team</label>
                <input type="number" name="team1_goals" class="form-control" min="0" required>
            </div>

            <div class=" mb-2">
                <label for="team2_goals" class=" form-label">Number of Goals of the Second Team</label>
                <input type="number" name="team2_goals" class="form-control" min="0" required>
            </div>

            <div class="col-md-3">
                <label for="match_date">Match Date</label>
                <input type="datetime-local" name="match_date" class="form-control" required>
            </div>

            <div>
                <button type="submit" class="btn_ind w-100 mt-3">Save</button>
            </div>
        </form>
    </div>
</div>



<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $frs_team = $_POST["frs_team"];
    $sec_team = $_POST["sec_team"];
    $team1_goals = $_POST["team1_goals"];
    $team2_goals = $_POST["team2_goals"];
    $match_date = $_POST["match_date"];

    if($frs_team == $sec_team){
        echo "Teams cannot be the same!";
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO matches (team1_id, team2_id, team1_goals, team2_goals, match_date)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([$frs_team,$sec_team,$team1_goals,$team2_goals,$match_date]);


    header("Location:matches.php");
    exit;
}


include("./include/footer.php")
?>