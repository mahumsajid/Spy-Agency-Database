<?php
// Include the database connection file
include('dbconnect.php');

// drop views and tables
$sql_statements = [
    "DROP VIEW Agents_In_Quebec",
    "DROP VIEW Criminals_At_Large",
    "DROP VIEW Crimes_Involving_Assault",
    "DROP VIEW Living_Victims",
    "DROP VIEW Successful_Assignment_Reports",
    "DROP VIEW Witnesses_Not_At_Headquarters",
    "DROP VIEW Missions_In_August",
    "DROP TABLE reports CASCADE CONSTRAINTS",
    "DROP TABLE involves CASCADE CONSTRAINTS",
    "DROP TABLE part_of CASCADE CONSTRAINTS",
    "DROP TABLE sent_on CASCADE CONSTRAINTS",
    "DROP TABLE protects CASCADE CONSTRAINTS",
    "DROP TABLE utilizes CASCADE CONSTRAINTS",
    "DROP TABLE drives CASCADE CONSTRAINTS",
    "DROP TABLE commits CASCADE CONSTRAINTS",
    "DROP TABLE based_on CASCADE CONSTRAINTS",
    "DROP TABLE belongs_to CASCADE CONSTRAINTS",
    "DROP TABLE completes CASCADE CONSTRAINTS",
    "DROP TABLE targets CASCADE CONSTRAINTS",
    "DROP TABLE manages CASCADE CONSTRAINTS",
    "DROP TABLE investigates CASCADE CONSTRAINTS",
    "DROP TABLE WITNESS_PROTECTION CASCADE CONSTRAINTS",
    "DROP TABLE ASSIGNED_MISSION CASCADE CONSTRAINTS",
    "DROP TABLE REPORTED_CRIME CASCADE CONSTRAINTS",
    "DROP TABLE CRIMINAL CASCADE CONSTRAINTS",
    "DROP TABLE VICTIM CASCADE CONSTRAINTS",
    "DROP TABLE VEHICLE CASCADE CONSTRAINTS",
    "DROP TABLE GADGET CASCADE CONSTRAINTS",
    "DROP TABLE AGENT CASCADE CONSTRAINTS",
    "DROP TABLE TASK_FORCE CASCADE CONSTRAINTS",
    "DROP TABLE CRIMINAL_ORGANIZATION CASCADE CONSTRAINTS",
    "DROP TABLE ASSIGNMENT_REPORT CASCADE CONSTRAINTS"
];

// Function to drop views and tables
function dropTablesAndViews($connect, $sql_statements) {
    $success = true;
    $objects_dropped = 0;
    
    foreach ($sql_statements as $sql) {
        $statement = oci_parse($connect, $sql);
        
        if (oci_execute($statement)) {
            $objects_dropped++;
            echo "Object dropped successfully: " . $sql . "<br>";
        } else {
            $error = oci_error($statement);
            echo "Error dropping object: " . $error['message'] . "<br>";
            $success = false;
        }
        
        oci_free_statement($statement);
    }
    
    return [
        'success' => $success,
        'objects_dropped' => $objects_dropped
    ];
}

// Drop the tables and views
$result = dropTablesAndViews($connect, $sql_statements);

// Display final results
if ($result['success']) {
    echo "<br>All objects (tables and views) dropped successfully! Total objects dropped: " . $result['objects_dropped'];
} else {
    echo "<br>Some objects failed to drop. Successfully dropped objects: " . $result['objects_dropped'];
}
echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';

oci_close($connect);
?>
