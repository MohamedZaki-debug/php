<?php


include("./include/db.php");
include("./include/header.php"); 


if (!isset($_GET['id'])) {
    die("No team ID specified.");
}

$team_id = $_GET['id'];

try {

    $pdo->beginTransaction();


    $stmt = $pdo->prepare("DELETE FROM matches WHERE team1_id = ? OR team2_id = ?");
    $stmt->execute([$team_id, $team_id]);


    $stmt = $pdo->prepare("DELETE FROM teams WHERE id = ?");
    $stmt->execute([$team_id]);


    $pdo->commit();

    echo "Team and related matches deleted successfully.";

} catch (PDOException $e) {

    $pdo->rollBack();
    echo "Error deleting team: " . $e->getMessage();
}
