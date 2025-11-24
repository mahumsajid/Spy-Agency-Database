<?php
// Include the database connection file
include('dbconnect.php');

// statements to create tables
$sql_statements = [
    "CREATE TABLE AGENT (
        Agent_alias VARCHAR2(20) NOT NULL UNIQUE,
        Agent_number VARCHAR2(4),
        Agent_location VARCHAR2(20) DEFAULT 'Headquarters',
        Specialization VARCHAR2(20) NOT NULL UNIQUE,
        PRIMARY KEY (Agent_number)
    )",
    
    "CREATE TABLE GADGET (
        Gadget_name VARCHAR2(20) NOT NULL UNIQUE,
        Asset_number INT,
        PRIMARY KEY (Asset_number)
    )",
    
    "CREATE TABLE VEHICLE (
        Make VARCHAR2(20) NOT NULL UNIQUE,
        Asset_number INT,
        PRIMARY KEY (Asset_number)
    )",
    
    "CREATE TABLE VICTIM (
        Victim_name VARCHAR2(20),
        Status VARCHAR2(10) NOT NULL,
        Victim_location VARCHAR2(30) NOT NULL,
        PRIMARY KEY (Victim_name)
    )",
    
    "CREATE TABLE WITNESS_PROTECTION (
        Witness_name VARCHAR2(20),
        New_identity VARCHAR2(20) NOT NULL UNIQUE,
        Witness_location VARCHAR2(30) DEFAULT 'Headquarters',
        Assigned_agent_number VARCHAR2(4),
        PRIMARY KEY (Witness_name),
        FOREIGN KEY (Assigned_agent_number) REFERENCES AGENT(Agent_number)
    )",
    
    "CREATE TABLE REPORTED_CRIME (
        Reported_crime_identifier VARCHAR2(10),
        Crime_commited VARCHAR2(20),
        Victim_name VARCHAR2(20),
        Details_of_crime VARCHAR2(100),
        Prime_suspect VARCHAR2(20),
        Location_of_crime VARCHAR2(30) NOT NULL,
        Date_of_reported_crime DATE NOT NULL,
        PRIMARY KEY (Reported_crime_identifier),
        FOREIGN KEY (Victim_name) REFERENCES VICTIM(Victim_name)
    )",

    "CREATE TABLE CRIMINAL (
        Criminal_name VARCHAR2(20),
        Crime VARCHAR2(20) NOT NULL,
        Status VARCHAR2(20),
        Age INT,
        Last_known_location VARCHAR2(30) NOT NULL,
        Reported_crime_identifier VARCHAR2(10),
        PRIMARY KEY (Criminal_name),
        FOREIGN KEY (Reported_crime_identifier) REFERENCES REPORTED_CRIME(Reported_crime_identifier)
    )",

    "CREATE TABLE CRIMINAL_ORGANIZATION (
        Organization_name VARCHAR2(20),
        Head_of_organization VARCHAR2(20) NOT NULL UNIQUE,
        Crime_focus VARCHAR2(60) NOT NULL,
        Headquarters_location VARCHAR2(20) DEFAULT 'Headquarters',
        Known_criminals VARCHAR2(50) NOT NULL UNIQUE,
        PRIMARY KEY (Organization_name)
    )",

    "CREATE TABLE ASSIGNED_MISSION (
        Mission_identifier VARCHAR2(10),
        Assigned_agent_number VARCHAR2(4),
        Task VARCHAR2(20) NOT NULL,
        Mission_location VARCHAR2(30) NOT NULL,
        Mission_date DATE, 
        Associated_criminals VARCHAR2(30),
        Associated_victims VARCHAR2(30),
        PRIMARY KEY (Mission_identifier),
        FOREIGN KEY (Assigned_agent_number) REFERENCES AGENT(Agent_number)
    )",

    "CREATE TABLE TASK_FORCE (
        Task_force_name VARCHAR2(20),
        Task_force_number VARCHAR2(3),
        Head_agent VARCHAR2(20) NOT NULL UNIQUE,
        Task_force_location VARCHAR2(20) DEFAULT 'Headquarters',
        Assigned_agent_numbers VARCHAR2(50),
        PRIMARY KEY (Task_force_number)
    )",

    "CREATE TABLE ASSIGNMENT_REPORT (
        Assignment_report_identifier VARCHAR2(5),
        Related_mission_identifier VARCHAR2(5),
        Assigned_agent_number VARCHAR2(4),
        Outcome VARCHAR2(7) NOT NULL,
        Intelligence_gained VARCHAR2(60) NOT NULL,
        Hours_spent INT,
        PRIMARY KEY (Assignment_report_identifier),
        FOREIGN KEY (Related_mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier),
        FOREIGN KEY (Assigned_agent_number) REFERENCES AGENT(Agent_number)
    )",

    /* Relations */
    "CREATE TABLE drives (
        Agent_number VARCHAR2(4),
        Asset_number INT,
        PRIMARY KEY (Agent_number, Asset_number),
        FOREIGN KEY (Agent_number) REFERENCES AGENT(Agent_number),
        FOREIGN KEY (Asset_number) REFERENCES VEHICLE(Asset_number)
    )",

    "CREATE TABLE utilizes (
        Agent_number VARCHAR2(4),
        Asset_number INT,
        PRIMARY KEY (Agent_number, Asset_number),
        FOREIGN KEY (Agent_number) REFERENCES AGENT(Agent_number),
        FOREIGN KEY (Asset_number) REFERENCES GADGET(Asset_number)
    )",

    "CREATE TABLE protects (
        Agent_number VARCHAR2(4),
        Witness_name VARCHAR2(20),
        PRIMARY KEY (Agent_number, Witness_name),
        FOREIGN KEY (Agent_number) REFERENCES AGENT(Agent_number),
        FOREIGN KEY (Witness_name) REFERENCES WITNESS_PROTECTION(Witness_name)
    )",

    "CREATE TABLE sent_on (
        Agent_number VARCHAR2(4),
        Mission_identifier VARCHAR2(10),
        PRIMARY KEY (Agent_number, Mission_identifier),
        FOREIGN KEY (Agent_number) REFERENCES AGENT(Agent_number),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier)
    )",

    "CREATE TABLE part_of (
        Agent_number VARCHAR2(4),
        Task_force_number VARCHAR2(3),
        PRIMARY KEY (Agent_number, Task_force_number),
        FOREIGN KEY (Agent_number) REFERENCES AGENT(Agent_number),
        FOREIGN KEY (Task_force_number) REFERENCES TASK_FORCE(Task_force_number)
    )",

    "CREATE TABLE involves (
        Victim_name VARCHAR2(20),
        Mission_identifier VARCHAR2(10),
        PRIMARY KEY (Victim_name, Mission_identifier),
        FOREIGN KEY (Victim_name) REFERENCES VICTIM(Victim_name),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier)
    )",

    "CREATE TABLE reports (
        Victim_name VARCHAR2(20),
        Witness_name VARCHAR2(20),
        Reported_crime_identifier VARCHAR2(10),
        PRIMARY KEY (Victim_name, Witness_name, Reported_crime_identifier),
        FOREIGN KEY (Victim_name) REFERENCES VICTIM(Victim_name),
        FOREIGN KEY (Witness_name) REFERENCES WITNESS_PROTECTION(Witness_name),
        FOREIGN KEY (Reported_crime_identifier) REFERENCES REPORTED_CRIME(Reported_crime_identifier)
    )",

    "CREATE TABLE completes (
        Assignment_report_identifier VARCHAR2(10),
        Mission_identifier VARCHAR2(10),
        PRIMARY KEY (Assignment_report_identifier, Mission_identifier),
        FOREIGN KEY (Assignment_report_identifier) REFERENCES ASSIGNMENT_REPORT(Assignment_report_identifier),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier)
    )",

    "CREATE TABLE targets (
        Mission_identifier VARCHAR2(10),
        Organization_name VARCHAR2(20),
        PRIMARY KEY (Mission_identifier, Organization_name),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier),
        FOREIGN KEY (Organization_name) REFERENCES CRIMINAL_ORGANIZATION(Organization_name)
    )",

    "CREATE TABLE manages (
        Task_force_number VARCHAR2(3),
        Mission_identifier VARCHAR2(10),
        PRIMARY KEY (Task_force_number, Mission_identifier),
        FOREIGN KEY (Task_force_number) REFERENCES TASK_FORCE(Task_force_number),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier)
    )",

    "CREATE TABLE commits (
        Criminal_name VARCHAR2(20),
        Reported_crime_identifier VARCHAR2(10),
        PRIMARY KEY (Criminal_name, Reported_crime_identifier),
        FOREIGN KEY (Criminal_name) REFERENCES CRIMINAL(Criminal_name),
        FOREIGN KEY (Reported_crime_identifier) REFERENCES REPORTED_CRIME(Reported_crime_identifier)
    )",

    "CREATE TABLE based_on (
        Reported_crime_identifier VARCHAR2(10),
        Mission_identifier VARCHAR2(10),
        PRIMARY KEY (Reported_crime_identifier, Mission_identifier),
        FOREIGN KEY (Reported_crime_identifier) REFERENCES REPORTED_CRIME(Reported_crime_identifier),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier)
    )",

    "CREATE TABLE belongs_to (
        Criminal_name VARCHAR2(20),
        Organization_name VARCHAR2(20),
        PRIMARY KEY (Criminal_name, Organization_name),
        FOREIGN KEY (Criminal_name) REFERENCES CRIMINAL(Criminal_name),
        FOREIGN KEY (Organization_name) REFERENCES CRIMINAL_ORGANIZATION(Organization_name)
    )",

    "CREATE TABLE investigates (
        Mission_identifier VARCHAR2(10),
        Criminal_name VARCHAR2(20),
        PRIMARY KEY (Mission_identifier, Criminal_name),
        FOREIGN KEY (Mission_identifier) REFERENCES ASSIGNED_MISSION(Mission_identifier),
        FOREIGN KEY (Criminal_name) REFERENCES CRIMINAL(Criminal_name)
    )",

    /* Views */
    "CREATE VIEW Agents_In_Quebec (Agent_alias, Agent_number, Specialization, Agent_location) AS
        (SELECT Agent_alias, Agent_number, Specialization, Agent_location
        FROM AGENT
        WHERE Agent_location LIKE '%Quebec%')",

    "CREATE VIEW Living_Victims (Victim_name, Status, Victim_location) AS
        (SELECT Victim_name, Status, Victim_location
        FROM VICTIM
        WHERE Status = 'Alive')",

    "CREATE VIEW Criminals_At_Large (Criminal_name, Status, Crime, Last_known_location) AS
        (SELECT Criminal_name, Status, Crime, Last_known_location
        FROM CRIMINAL
        WHERE Status = 'At large')",

    "CREATE VIEW Crimes_Involving_Assault (Crime_commited, Victim_name, Prime_suspect, Location_of_crime, Date_of_reported_crime) AS
        (SELECT Crime_commited, Victim_name, Prime_suspect, Location_of_crime, Date_of_reported_crime
        FROM REPORTED_CRIME
        WHERE Crime_commited = 'Assault')",

    "CREATE VIEW Successful_Assignment_Reports (Assignment_report_identifier, Outcome, Assigned_agent_number, Intelligence_gained, Hours_spent) AS
        (SELECT Assignment_report_identifier, Outcome, Assigned_agent_number, Intelligence_gained, Hours_spent
        FROM ASSIGNMENT_REPORT
        WHERE Outcome = 'Success')",

    "CREATE VIEW Witnesses_Not_At_Headquarters (Witness_name, New_identity, Witness_location) AS
        (SELECT Witness_name, New_identity, Witness_location
        FROM WITNESS_PROTECTION
        WHERE Witness_location <> 'Headquarters')",

    "CREATE VIEW Missions_In_August (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date) AS
        (SELECT Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date
        FROM ASSIGNED_MISSION
        WHERE to_char(Mission_date, 'MM') = 08)"
];


// Function to create tables
function createTables($connect, $sql_statements) {
    $success = true;
    $tables_created = 0;
    
    foreach ($sql_statements as $sql) {
        $statement = oci_parse($connect, $sql);
        
        if (oci_execute($statement)) {
            $tables_created++;
            echo "Table created successfully.<br>";
        } else {
            $error = oci_error($statement);
            echo "Error creating table: " . $error['message'] . "<br>";
            $success = false;
        }
        
        oci_free_statement($statement);
    }
    
    return [
        'success' => $success,
        'tables_created' => $tables_created
    ];
}

// Create the tables
$result = createTables($connect, $sql_statements);

// Display final results
if ($result['success']) {
    echo "<br>All tables created successfully! Total tables created: " . $result['tables_created'];
} else {
    echo "<br>Some tables failed to create. Successfully created tables: " . $result['tables_created'];
}

echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';

oci_close($connect);
?>