<?php
// Include the database connection file
include('dbconnect.php');

// Function to fetch table columns
function getTableColumns($connect, $table_name) {
    $query = "SELECT column_name, data_type FROM user_tab_columns WHERE table_name = UPPER(:table_name)";
    $statement = oci_parse($connect, $query);
    oci_bind_by_name($statement, ":table_name", $table_name);
    oci_execute($statement);
    $columns = [];
    while ($row = oci_fetch_assoc($statement)) {
        $columns[] = $row;
    }
    oci_free_statement($statement);
    return $columns;
}

// Function to fetch table data
function getTableData($connect, $table_name) {
    $query = "SELECT * FROM " . strtoupper($table_name);
    $statement = oci_parse($connect, $query);
    oci_execute($statement);
    $rows = [];
    while ($row = oci_fetch_assoc($statement)) {
        $rows[] = $row;
    }
    oci_free_statement($statement);
    return $rows;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table_name = $_POST['table_name'];
    $columns = getTableColumns($connect, $table_name);
    $values = [];
    $placeholders = [];
    foreach ($columns as $column) {
        $column_name = $column['COLUMN_NAME'];
        $values[$column_name] = $_POST[$column_name] ?? null;
        $placeholders[] = ":$column_name";
    }

    $insert_query = "INSERT INTO $table_name (" . implode(", ", array_keys($values)) . ") VALUES (" . implode(", ", $placeholders) . ")";
    $statement = oci_parse($connect, $insert_query);
    foreach ($values as $key => $value) {
        oci_bind_by_name($statement, ":$key", $values[$key]);
    }

    if (@oci_execute($statement)) {
        echo "Record inserted successfully!";
    }

    oci_free_statement($statement);
}

// Render the form
if (!isset($_POST['table_name'])) {
    ?>
    <form method="POST">
        <label for="table_name">Select Table:</label>
        <select name="table_name">
            <option value="AGENT">AGENT</option>
            <option value="GADGET">GADGET</option>
            <option value="VEHICLE">VEHICLE</option>
            <option value="VICTIM">VICTIM</option>
            <option value="WITNESS_PROTECTION">WITNESS_PROTECTION</option>
            <option value="REPORTED_CRIME">REPORTED_CRIME</option>
            <option value="CRIMINAL">CRIMINAL</option>
            <option value="CRIMINAL_ORGANIZATION">CRIMINAL_ORGANIZATION</option>
            <option value="ASSIGNED_MISSION">ASSIGNED_MISSION</option>
            <option value="TASK_FORCE">TASK_FORCE</option>
            <option value="ASSIGNMENT_REPORT">ASSIGNMENT_REPORT</option>
        </select>
        <button type="submit">Next</button>
    </form>
    <?php
} else {
    $table_name = $_POST['table_name'];
    $columns = getTableColumns($connect, $table_name);
    $rows = getTableData($connect, $table_name);
    ?>

    <h2>Table: <?= htmlspecialchars($table_name) ?></h2>
    <table border="1">
        <thead>
            <tr>
                <?php foreach ($columns as $column) { ?>
                    <th><?= htmlspecialchars($column['COLUMN_NAME']) ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) { ?>
                <tr>
                    <?php foreach ($columns as $column) { ?>
                        <td><?= htmlspecialchars($row[$column['COLUMN_NAME']] ?? 'NULL') ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h3>Insert a Record</h3>
    <form method="POST">
        <input type="hidden" name="table_name" value="<?= htmlspecialchars($table_name) ?>">
        <?php foreach ($columns as $column) { ?>
            <label for="<?= htmlspecialchars($column['COLUMN_NAME']) ?>"><?= htmlspecialchars($column['COLUMN_NAME']) ?> (<?= htmlspecialchars($column['DATA_TYPE']) ?>):</label>
            <input type="text" name="<?= htmlspecialchars($column['COLUMN_NAME']) ?>" id="<?= htmlspecialchars($column['COLUMN_NAME']) ?>">
            <br>
        <?php } ?>
        <button type="submit">Insert Record</button>
    </form>

    <?php
}

echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';
?>
