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

// Function to fetch data based on search
function searchTableData($connect, $table_name, $column_name, $search_value) {
    $query = "SELECT * FROM " . strtoupper($table_name) . " WHERE " . strtoupper($column_name) . " LIKE :search_value";
    $statement = oci_parse($connect, $query);
    $search_value = '%' . $search_value . '%';
    oci_bind_by_name($statement, ":search_value", $search_value);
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
    
    if (isset($_POST['search_column']) && isset($_POST['search_value'])) {
        $search_column = $_POST['search_column'];
        $search_value = $_POST['search_value'];
        $rows = searchTableData($connect, $table_name, $search_column, $search_value);
        $message = count($rows) == 0 ? "Record does not exist" : null;
    } else {
        $rows = getTableData($connect, $table_name);
        $message = null;
    }
    
    $columns = getTableColumns($connect, $table_name);
} else {
    $rows = [];
    $columns = [];
    $message = null;
}


?>

<!-- Render the form for table selection -->
<?php if (!isset($_POST['table_name'])): ?>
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
<?php else: ?>
    <h2>Table: <?= htmlspecialchars($table_name) ?></h2>
    
    <!-- Display table data -->
    <table border="1">
        <thead>
            <tr>
                <?php foreach ($columns as $column): ?>
                    <th><?= htmlspecialchars($column['COLUMN_NAME']) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (count($rows) > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($columns as $column): ?>
                            <td><?= htmlspecialchars($row[$column['COLUMN_NAME']] ?? 'NULL') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= count($columns) ?>">No records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Display search form -->
    <h3>Search Records</h3>
    <form method="POST">
        <input type="hidden" name="table_name" value="<?= htmlspecialchars($table_name) ?>">
        <label for="search_column">Select Column:</label>
        <select name="search_column">
            <?php foreach ($columns as $column): ?>
                <option value="<?= htmlspecialchars($column['COLUMN_NAME']) ?>"><?= htmlspecialchars($column['COLUMN_NAME']) ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="search_value">Search Value:</label>
        <input type="text" name="search_value" id="search_value">
        <br>
        <button type="submit">Search</button>
    </form>

    <!-- Display search result message -->
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
<?php endif; ?>

<?php
echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';
?>