<?php

    include("./include/header.php");
    include("./include/db.php")


?>

<body class="d-flex flex-column min-vh-100">
    

    <div
        class="table-responsive-md m-5 flex-grow-1"
    >
        <div class="mb-3">
            <a href="./Create_teams.php" class="btn_ind">Add A New Team</a>
        </div>
        <table
            class="table table-light"
        >
            <thead>
                <tr class=" text-center">
                    <th scope="col">#</th>
                    <th scope="col">Class Name</th>
                    <th scope="col">Points</th>
                    <th scope="col">Goals Scored</th>
                    <th scope="col">Goals Conceded</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stmt = $pdo -> prepare("SELECT * FROM `teams` ORDER BY points DESC");
                $stmt -> execute();
                $teams = $stmt -> fetchAll();
                foreach($teams as $index => $team):
                ?>
                <tr class=" text-center">
                    <td><?= $index +1 ?></td>
                    <td><?= $team["class_name"] ?></td>
                    <td><?= $team["points"] ?></td>
                    <td><?= $team["goals_scored"] ?></td>
                    <td><?= $team["goals_conceded"] ?></td>
                    <td>
                        <a href="delete.php?id=<?= $team["id"] ?>" class="btn btn-danger">Delete</a>
                        <a href="edit.php?id=<?= $team["id"] ?>" class="btn btn-warning">Edit</a>
                    </td>
                <?php endforeach?>
            </tbody>
        </table>

    </div>

    <?php include("./include/footer.php") ?>

</body>
