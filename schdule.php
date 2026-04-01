<?php
include("./include/header.php");
include("./include/db.php");

$stmt = $pdo->prepare("
    SELECT 
        t1.class_name AS team1,
        t2.class_name AS team2,
        m.team1_goals,
        m.team2_goals,
        m.match_date
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
");
$stmt->execute();
$matches = $stmt->fetchAll();
?>

<div class="table-responsive-md m-5">
    <table class="table table-light">
        <thead>
            <tr>
                <th>#</th>
                <th>Team 1</th>
                <th>Team 2</th>
                <th>Score</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($matches as $index => $match): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $match["team1"] ?></td>
                <td><?= $match["team2"] ?></td>
                <td><?= $match["team1_goals"] ?> - <?= $match["team2_goals"] ?></td>
                <td><?= $match["match_date"] ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>