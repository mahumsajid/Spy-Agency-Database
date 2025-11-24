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

// Function to fetch table data (rows)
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

// Handle form submission for deleting a record
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    echo "Submitting request to delete...";

    $table_name = $_POST['table_name'];
    $primary_key = $_POST['primary_key'];
    $primary_value = $_POST[$primary_key];

    // Delete the record from the table
    $delete_query = "DELETE FROM $table_name WHERE $primary_key = :primary_value";
    $statement = oci_parse($connect, $delete_query);
    oci_bind_by_name($statement, ":primary_value", $primary_value);

    if (oci_execute($statement)) {
        $delete_message = "Record deleted successfully!";
    } else {
        $delete_message = "Error deleting record.";
    }

    oci_free_statement($statement);
}

if (!isset($_POST['table_name'])) {
    echo '<br><div class="message">Important Note: You may only delete a record if and only if it has no existing constraints that prevent it from being deleted.</div> <br> <br>';

    // Initial table selection form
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
} else if (!isset($_POST['delete']) && !isset($_POST['load'])) {
    // After selecting a table, show records to choose from
    echo "Fetching records...";  // Debugging statement
    $table_name = $_POST['table_name'];
    $columns = getTableColumns($connect, $table_name);
    $rows = getTableData($connect, $table_name);
    $primary_key = $columns[0]['COLUMN_NAME']; // Assume first column is primary key

    ?>
    <form method="POST">
        <input type="hidden" name="table_name" value="<?= $table_name ?>">
        <input type="hidden" name="primary_key" value="<?= $primary_key ?>">
        <label for="record">Select Record:</label>
        <select name="<?= $primary_key ?>">
            <?php foreach ($rows as $row) { ?>
                <option value="<?= $row[$primary_key] ?>"><?= $row[$primary_key] ?></option>
            <?php } ?>
        </select>
        <button type="submit" name="load">Load Record</button>
    </form>
    <?php
} else if (isset($_POST['load'])) {
    // After selecting a record, show the record to be deleted
    echo "Loading record for deletion..."; 
    $table_name = $_POST['table_name'];
    $primary_key = $_POST['primary_key'];
    $primary_value = $_POST[$primary_key];
    $columns = getTableColumns($connect, $table_name);

    // Fetch the record for the selected primary key
    $query = "SELECT * FROM $table_name WHERE $primary_key = :primary_value";
    $statement = oci_parse($connect, $query);
    oci_bind_by_name($statement, ":primary_value", $primary_value);
    oci_execute($statement);
    $record = oci_fetch_assoc($statement);
    oci_free_statement($statement);

    // Display the record before the form
    if ($record) {
        echo "<h3>Record to be Deleted</h3>";
        echo "<table border='1'><tr>";
        foreach ($columns as $column) {
            echo "<th>" . htmlspecialchars($column['COLUMN_NAME']) . "</th>";
        }
        echo "</tr><tr>";
        foreach ($columns as $column) {
            echo "<td>" . htmlspecialchars($record[$column['COLUMN_NAME']] ?? 'NULL') . "</td>";
        }
        echo "</tr></table>";
    }

    // Display the delete confirmation form
    ?>
    <form method="POST">
        <input type="hidden" name="table_name" value="<?= $table_name ?>">
        <input type="hidden" name="primary_key" value="<?= $primary_key ?>">
        <input type="hidden" name="<?= $primary_key ?>" value="<?= $primary_value ?>">
        <p>Are you sure you want to delete this record?</p>
        <button type="submit" name="delete">Delete Record</button>
    </form>
    <?php
}

echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';
?>
