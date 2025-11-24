<?php
// Include the database connection file
include('dbconnect.php');

// queries with titles
$sql_queries = [
    [
        'title' => 'Count of Successful Missions in Agent Locations',
        'query' => "
            SELECT a.Agent_location, COUNT(am.Mission_identifier) AS Successful_Missions
            FROM ASSIGNED_MISSION am
            JOIN AGENT a ON am.Assigned_agent_number = a.Agent_number
            WHERE EXISTS (
                SELECT 1
                FROM ASSIGNMENT_REPORT ar
                WHERE ar.Related_mission_identifier = am.Mission_identifier
                AND ar.Outcome = 'Success'
            )
            GROUP BY a.Agent_location
            ORDER BY Successful_Missions DESC
        "
    ],
    [
        'title' => 'Crime Types with an Average Age of over 30',
        'query' => "
            SELECT Crime, AVG(Age) AS Average_Age
            FROM CRIMINAL C
            GROUP BY C.Crime
            HAVING AVG(C.Age) > 30
            MINUS
            SELECT Crime, AVG(Age)
            FROM CRIMINAL C
            GROUP BY C.Crime
            HAVING AVG(Age) <= 30
        "
    ],
    [
        'title' => 'Victims that are Dead or Missing in September',
        'query' => "
            SELECT v.Status, COUNT(v.Victim_name) AS Victim_count
            FROM VICTIM v
            WHERE v.Status = 'Dead' OR (v.Status = 'Missing' 
            AND EXISTS (
                SELECT 1
                FROM REPORTED_CRIME r
                WHERE r.Victim_name = v.Victim_name
                AND TO_CHAR(r.Date_of_reported_crime, 'MM') = '09'
            ))
            GROUP BY v.Status
        "
    ],
    [
        'title' => 'The Average, Maximum, and Minimum Amount of Time Taken to Complete Successful Missions',
        'query' => "
            SELECT 'The Average Time it Took for a Mission to Succeed: ' AS Description, AVG(Hours_spent) AS Time
            FROM ASSIGNMENT_REPORT
            WHERE Hours_spent IS NOT NULL AND Outcome = 'Success'
            UNION
            SELECT 'The Longest Time it Took for a Mission to Succeed: ', MAX(Hours_spent) AS Time
            FROM ASSIGNMENT_REPORT
            WHERE Hours_spent IS NOT NULL AND Outcome = 'Success'
            UNION
            SELECT 'The Shortest Time it Took for a Mission to Succeed: ', MIN(Hours_spent) AS Time
            FROM ASSIGNMENT_REPORT
        "
    ],
    [
        'title' => 'Agents That Have Been Assigned Any Kind of Civilian',
        'query' => "
            SELECT Assigned_agent_number, Associated_victims AS Civilians FROM ASSIGNED_MISSION
            UNION
            SELECT Assigned_agent_number, Witness_name FROM WITNESS_PROTECTION
            ORDER BY Assigned_agent_number
        "
    ]
];

// Function to execute queries and display results
function displayQueryResults($connect, $sql_queries) {
    foreach ($sql_queries as $query_info) {
        // Display the title
        echo "<h2>" . $query_info['title'] . "</h2>";

        $statement = oci_parse($connect, $query_info['query']);
        
        if (oci_execute($statement)) {
            // Fetch and display the results
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            echo "<tr>";
            

            $num_columns = oci_num_fields($statement);
            for ($i = 1; $i <= $num_columns; $i++) {
                $column_name = oci_field_name($statement, $i);
                echo "<th>" . htmlspecialchars($column_name) . "</th>";
            }
            echo "</tr>";
            
            while ($row = oci_fetch_assoc($statement)) {
                echo "<tr>";
                foreach ($row as $column_value) {
                    echo "<td>" . htmlspecialchars($column_value) . "</td>";
                }
                echo "</tr>";
            }
            
            echo "</table><br>";
        } else {
            $error = oci_error($statement);
            echo "<p>Error executing query: " . htmlspecialchars($error['message']) . "</p><br>";
        }
        
        oci_free_statement($statement);
    }
}

// Display query results
displayQueryResults($connect, $sql_queries);

echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';

// Close the connection
oci_close($connect);
?>
