<?php
require_once __DIR__ . "/model/domain.php";

$model = new domaine();
$db = null;
$testName = "domain_test_" . bin2hex(random_bytes(6));
$exitCode = 0;

try {
    $db = $model->get_db();

    $rows = $model->model_fetch_data();
    if (!is_array($rows)) {
        throw new RuntimeException("model_fetch_data() did not return an array.");
    }

    if (!$model->model_recieve_data($testName, "Temporary test row")) {
        throw new RuntimeException("model_recieve_data() did not insert the test row.");
    }

    if (!$model->is_name_existe(strtoupper($testName))) {
        throw new RuntimeException("is_name_existe() did not find the inserted row.");
    }

    echo "PASS: fetch, insert, and name check worked." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, "FAIL: " . $exception->getMessage() . PHP_EOL);
    $exitCode = 1;
} finally {
    if ($db instanceof PDO) {
        try {
            $delete = $db->prepare("DELETE FROM table_project_1 WHERE name_table = ?");
            $delete->execute([$testName]);
        } catch (Throwable $exception) {
            fwrite(STDERR, "Cleanup failed: " . $exception->getMessage() . PHP_EOL);
            $exitCode = 1;
        }
    }
}

exit($exitCode);