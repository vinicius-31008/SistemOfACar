<?php

require __DIR__ . "/../src/Senai.SistemOfACar.php/conecta.php";

$migrationsPath = __DIR__ . "/migrations";

$files = scandir($migrationsPath);

foreach ($files as $file) {

    if (pathinfo($file, PATHINFO_EXTENSION) != "sql") {
        continue;
    }

    $check = $conn->query("SELECT * FROM migrations WHERE migration = '$file'");

    if ($check->num_rows == 0) {

        $sql = file_get_contents($migrationsPath . "/" . $file);

        if ($conn->multi_query($sql)) {

            $conn->query("INSERT INTO migrations (migration) VALUES ('$file')");

            echo "Migration executada: $file\n";

        } else {

            echo "Erro em $file: " . $conn->error . "\n";

        }

        while ($conn->more_results() && $conn->next_result()) {;}

    }

}