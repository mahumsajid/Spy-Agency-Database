<?php
// Include the database connection file
include('dbconnect.php');

// insert statements
$sql_statements = [
    // AGENT table inserts
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Frost', '0209', 'Laval, Quebec', 'Cryptic Intelligence')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Flame', '0001', 'Montreal, Quebec', 'Recon')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Storm', '0110', 'Quebec City, Quebec', 'Cyber Security')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Shadow', '0312', 'Laval, Quebec', 'Surveillance')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Viper', '0413', 'Victoria, B.C.', 'Infiltration')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Ghost', '0514', 'Calgary, Alberta', 'Counterintelligence')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Phoenix', '0615', 'Halifax, Nova Scotia', 'Explosive Disposal')",
    "INSERT INTO AGENT (Agent_alias, Agent_number, Agent_location, Specialization) VALUES ('Blaze', '0716', 'Winnipeg, Manitoba', 'Negotiation')",

    // GADGET table inserts
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Grapple Hook', 1010)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Night Vision Goggles', 2020)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Smoke Bomb', 3030)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Mini Drone', 4040)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Taser', 5050)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Lock Pick Set', 6060)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('Disguise Kit', 7070)",
    "INSERT INTO GADGET (Gadget_name, Asset_number) VALUES ('EMP Device', 8080)",

    // VEHICLE table inserts
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Submarine', 1111)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Helicopter', 2222)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('All-Terrain Vehicle', 3333)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Motorcycle', 4444)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Van', 5555)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Stealth Bomber', 6666)",
    "INSERT INTO VEHICLE (Make, Asset_number) VALUES ('Armored Car', 7777)",

    // VICTIM table inserts
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Bob Mitchells', 'Dead', 'Burlington, Ontario')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Sarah Connor', 'Alive', 'Los Angeles, California')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Anna Bell', 'Missing', 'Toronto, Ontario')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Peter Parker', 'Alive', 'New York, New York')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Nancy Drew', 'Dead', 'Chicago, Illinois')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Clark Kent', 'Alive', 'Metropolis, USA')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Bruce Wayne', 'Alive', 'Gotham, USA')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Diana Prince', 'Alive', 'Themyscira')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Bhav Patel', 'Alive', 'Detroit, Michigan')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Jessica Ramirez', 'Dead', 'Timmins, Ontario')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('James Wilson', 'Dead', 'Edmonton, Alberta')",
    "INSERT INTO VICTIM (Victim_name, Status, Victim_location) VALUES ('Lucia Jones', 'Missing', 'Winkler, Manitoba')",

    // WITNESS_PROTECTION table inserts
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Evelyn Barlowe', 'Madison Lee', DEFAULT, '0209')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Mike Doe', 'Mark Smith', 'Vancouver, B.C.', '0001')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Lucy Winters', 'Laura Davis', 'Halifax, Nova Scotia', '0110')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Tom Hardy', 'Tommy Hall', 'Victoria, B.C.', '0413')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Ella Smith', 'Emma Johnson', 'Calgary, Alberta', '0514')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Anna Bell', 'Alice Green', DEFAULT, '0716')",
    "INSERT INTO WITNESS_PROTECTION (Witness_name, New_identity, Witness_location, Assigned_agent_number) VALUES ('Bhav Patel', 'Ben Verma', 'Dearborn, Michigan', '0209')",

    // REPORTED_CRIME table inserts
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC002', 'Murder', 'Bob Mitchells', 'Found in home with gunshot wound', 'Grey Jackson', 'Burlington, Ontario', TO_DATE('08-03-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC003', 'Theft', 'Sarah Connor', 'Stolen vehicle in broad daylight', 'John Smith', 'Los Angeles, California', TO_DATE('09-05-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Location_of_crime, Date_of_reported_crime) VALUES ('RC004', 'Kidnapping', 'Anna Bell', 'Abducted from home', 'Toronto, Ontario', TO_DATE('09-10-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Location_of_crime, Date_of_reported_crime) VALUES ('RC005', 'Assault', 'Peter Parker', 'Attacked in an alley', 'New York, New York', TO_DATE('09-15-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC006', 'Murder', 'Nancy Drew', 'Body found in the lake', 'Edward Finch', 'Chicago, Illinois', TO_DATE('09-18-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC007', 'Theft', 'Clark Kent', 'Stolen car from Metropolis', 'Lex Luthor', 'Metropolis, USA', TO_DATE('09-20-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC008', 'Robbery', 'Bruce Wayne', 'Robbery at Wayne Enterprises', 'Joker', 'Gotham, USA', TO_DATE('09-22-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC009', 'Assault', 'Diana Prince', 'Attacked at a charity event', 'Ares', 'Themyscira', TO_DATE('09-25-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC010', 'Robbery', 'Bhav Patel', 'Abducted from backyard', 'Lex Luthor', 'Detroit, Michigan', TO_DATE('10-16-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC011', 'Arson', 'James Wilson', 'House set on fire while victim inside', 'Grey Jackson', 'Edmonton, Alberta', TO_DATE('10-10-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC012', 'Kidnapping', 'Lucia Jones', 'Abducted from backyard', 'Unknown', 'Winkler, Manitoba', TO_DATE('10-11-2024', 'MM-DD-YYYY'))",
    "INSERT INTO REPORTED_CRIME (Reported_crime_identifier, Crime_commited, Victim_name, Details_of_crime, Prime_suspect, Location_of_crime, Date_of_reported_crime) VALUES ('RC013', 'Murder', 'Jessica Ramirez', 'Body found in the basement', 'Grey Jackson', 'Timmins, Ontario', TO_DATE('10-03-2024', 'MM-DD-YYYY'))",


    // CRIMINAL table inserts
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Grey Jackson', 'Manslaughter', 'At large', 27, 'Toronto, Ontario', 'RC002')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('John Smith', 'Theft', 'At large', 34, 'San Francisco, California', 'RC003')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Tom Hardy', 'Kidnapping', 'Arrested', 40, 'Vancouver, B.C.', 'RC004')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Paul John', 'Assault', 'At large', NULL, 'New York, New York', 'RC005')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Edward Finch', 'Murder', 'In custody', 35, 'Chicago, Illinois', 'RC006')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Lex Luthor', 'Theft', 'At large', 45, 'Metropolis, USA', 'RC007')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Joker', 'Robbery', 'At large', 50, 'Gotham, USA', 'RC008')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Ares', 'Assault', 'At large', 89, 'Themyscira', 'RC009')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Harley Quinn', 'Robbery', 'At large', 35, 'Detroit, Michigan', 'RC010')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Poison Ivy', 'Arson', 'At large', 37, 'Edmonton, Alberta', 'RC011')",
    "INSERT INTO CRIMINAL (Criminal_name, Crime, Status, Age, Last_known_location, Reported_crime_identifier) VALUES ('Penguin', 'Kidnapping', 'At large', 67, 'Winkler, Manitoba', 'RC012')",

    // TASK_FORCE table inserts
    "INSERT INTO TASK_FORCE (Task_force_name, Task_force_number, Head_agent, Task_force_location, Assigned_agent_numbers) VALUES ('EXPO', '001', 'Frost', 'Halifax, Nova Scotia', '0209, 0001')",
    "INSERT INTO TASK_FORCE (Task_force_name, Task_force_number, Head_agent, Task_force_location, Assigned_agent_numbers) VALUES ('SHIELD', '002', 'Storm', 'Ottawa, Ontario', '0110, 0413')",
    "INSERT INTO TASK_FORCE (Task_force_name, Task_force_number, Head_agent, Task_force_location, Assigned_agent_numbers) VALUES ('HORIZON', '003', 'Shadow', 'Victoria, B.C.', '0312, 0514')",

    // CRIMINAL_ORGANIZATION table inserts
    "INSERT INTO CRIMINAL_ORGANIZATION (Organization_name, Head_of_organization, Crime_focus, Headquarters_location, Known_criminals) VALUES ('Red Scorpions', 'Grey Jackson', 'Manslaughter', 'Toronto, Ontario', 'Grey Jackson, John Smith')",
    "INSERT INTO CRIMINAL_ORGANIZATION (Organization_name, Head_of_organization, Crime_focus, Headquarters_location, Known_criminals) VALUES ('Black Shadows', 'Tom Hardy', 'Kidnapping', 'Vancouver, B.C.', 'Tom Hardy')",
    "INSERT INTO CRIMINAL_ORGANIZATION (Organization_name, Head_of_organization, Crime_focus, Headquarters_location, Known_criminals) VALUES ('The Syndicate', 'Ares', 'Manslaughter', 'Themyscira', 'Ares, Joker')",

    // ASSIGNED_MISSION table inserts
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M001', '0209', 'Investigate Theft', 'Los Angeles, California', TO_DATE('08-16-2024', 'MM-DD-YYYY'), 'John Smith', 'Sarah Connor')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M002', '0110', 'Rescue Victim', 'Toronto, Ontario', TO_DATE('08-11-2024', 'MM-DD-YYYY'), 'Tom Hardy', 'Anna Bell')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_victims) VALUES ('M003', '0312', 'Surveillance', 'New York, New York', TO_DATE('09-15-2024', 'MM-DD-YYYY'), 'Peter Parker')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M004', '0413', 'Investigation', 'Chicago, Illinois', TO_DATE('09-19-2024', 'MM-DD-YYYY'), 'Edward Finch', 'Nancy Drew')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M005', '0514', 'Stop Theft', 'Metropolis, USA', TO_DATE('09-23-2024', 'MM-DD-YYYY'), 'Lex Luthor', 'Clark Kent')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M006', '0615', 'Stop Robbery', 'Gotham, USA', TO_DATE('09-27-2024', 'MM-DD-YYYY'), 'Joker', 'Bruce Wayne')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M007', '0209', 'Investigation', 'Toronto, Ontario', TO_DATE('10-02-2024', 'MM-DD-YYYY'), 'Grey Jackson', 'Jessica Ramirez')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M008', '0209', 'Signal interception', 'Detroit, Michigan', TO_DATE('10-06-2024', 'MM-DD-YYYY'), 'Lex Luthor', 'Bhav Patel')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M009', '0110', 'Investigation', 'Edmonton, Alberta', TO_DATE('10-14-2024', 'MM-DD-YYYY'), 'Grey Jackson', 'James Wilson')",
    "INSERT INTO ASSIGNED_MISSION (Mission_identifier, Assigned_agent_number, Task, Mission_location, Mission_date, Associated_criminals, Associated_victims) VALUES ('M010', '0312', 'Covert Ops', 'Winkler, Manitoba', TO_DATE('10-20-2024', 'MM-DD-YYYY'), 'Unknown', 'Lucia Jones')",

    // ASSIGNMENT_REPORT table inserts
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR001' ,'M001', '0209', 'Success', 'Lead on suspect location', 84)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR002' ,'M002', '0110', 'Failed', 'No leads found', 60)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR003' ,'M003', '0312', 'Success', 'Surveillance footage', 72)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR004' ,'M004', '0413', 'Ongoing', 'Interviewing witnesses', 40)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR005' ,'M005', '0514', 'Success', 'Evidence collected', 48)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR006' ,'M006', '0615', 'Success', 'Caught the Joker', 90)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR007' ,'M007', '0209', 'Success', 'Evidence collected', 78)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR008' ,'M008', '0209', 'Failed', 'Target evaded capture', 80)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR009' ,'M009', '0110', 'Ongoing', 'Surveillance footage', 56)",
    "INSERT INTO ASSIGNMENT_REPORT (Assignment_report_identifier, Related_mission_identifier, Assigned_agent_number, Outcome, Intelligence_gained, Hours_spent) VALUES ('AR010' ,'M010', '0312', 'Success', 'Found suspect', 110)",

    // drives table inserts
    "INSERT INTO drives (Agent_number, Asset_number) VALUES ('0209', 1111)",
    "INSERT INTO drives (Agent_number, Asset_number) VALUES ('0110', 2222)",
    "INSERT INTO drives (Agent_number, Asset_number) VALUES ('0312', 4444)",
    "INSERT INTO drives (Agent_number, Asset_number) VALUES ('0413', 3333)",
    "INSERT INTO drives (Agent_number, Asset_number) VALUES ('0514', 5555)",

    // utilizes table inserts
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0001', 1010)",
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0110', 2020)",
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0312', 3030)",
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0413', 4040)",
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0514', 5050)",
    "INSERT INTO utilizes (Agent_number, Asset_number) VALUES ('0615', 6060)",

    // protects table inserts
    "INSERT INTO protects (Agent_number, Witness_name) VALUES ('0001', 'Mike Doe')",
    "INSERT INTO protects (Agent_number, Witness_name) VALUES ('0110', 'Lucy Winters')",
    "INSERT INTO protects (Agent_number, Witness_name) VALUES ('0413', 'Tom Hardy')",

    // sent_on table inserts
    "INSERT INTO sent_on (Agent_number, Mission_identifier) VALUES ('0209', 'M001')",
    "INSERT INTO sent_on (Agent_number, Mission_identifier) VALUES ('0110', 'M002')",
    "INSERT INTO sent_on (Agent_number, Mission_identifier) VALUES ('0312', 'M003')",
    "INSERT INTO sent_on (Agent_number, Mission_identifier) VALUES ('0413', 'M004')",
    "INSERT INTO sent_on (Agent_number, Mission_identifier) VALUES ('0514', 'M005')",

    // part_of table inserts
    "INSERT INTO part_of (Agent_number, Task_force_number) VALUES ('0209', '001')",
    "INSERT INTO part_of (Agent_number, Task_force_number) VALUES ('0110', '002')",
    "INSERT INTO part_of (Agent_number, Task_force_number) VALUES ('0312', '003')",
    "INSERT INTO part_of (Agent_number, Task_force_number) VALUES ('0413', '001')",
    "INSERT INTO part_of (Agent_number, Task_force_number) VALUES ('0514', '002')",

    // involves table inserts
    "INSERT INTO involves (Victim_name, Mission_identifier) VALUES ('Sarah Connor', 'M001')",
    "INSERT INTO involves (Victim_name, Mission_identifier) VALUES ('Anna Bell', 'M002')",
    "INSERT INTO involves (Victim_name, Mission_identifier) VALUES ('Peter Parker', 'M003')",
    "INSERT INTO involves (Victim_name, Mission_identifier) VALUES ('Nancy Drew', 'M004')",
    "INSERT INTO involves (Victim_name, Mission_identifier) VALUES ('Clark Kent', 'M005')",

    // reports table inserts
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Sarah Connor', 'Mike Doe', 'RC003')",
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Anna Bell', 'Lucy Winters', 'RC004')",
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Peter Parker', 'Tom Hardy', 'RC005')",
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Nancy Drew', 'Evelyn Barlowe', 'RC006')",
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Clark Kent', 'Mike Doe', 'RC007')",
    "INSERT INTO reports (Victim_name, Witness_name, Reported_crime_identifier) VALUES ('Bruce Wayne', 'Lucy Winters', 'RC008')",

    // completes table inserts
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR001', 'M001')",
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR002', 'M002')",
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR003', 'M003')",
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR004', 'M004')",
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR005', 'M005')",
    "INSERT INTO completes (Assignment_report_identifier, Mission_identifier) VALUES ('AR006', 'M006')",

    // targets table inserts
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M001', 'Red Scorpions')",
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M002', 'Black Shadows')",
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M003', 'The Syndicate')",
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M004', 'Red Scorpions')",
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M005', 'The Syndicate')",
    "INSERT INTO targets (Mission_identifier, Organization_name) VALUES ('M006', 'Black Shadows')",

    // manages table inserts
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('001', 'M001')",
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('002', 'M002')",
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('003', 'M003')",
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('001', 'M004')",
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('002', 'M005')",
    "INSERT INTO manages (Task_force_number, Mission_identifier) VALUES ('003', 'M006')",

    // commits table inserts
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('John Smith', 'RC003')",
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('Tom Hardy', 'RC004')",
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('Paul John', 'RC005')",
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('Edward Finch', 'RC006')",
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('Lex Luthor', 'RC007')",
    "INSERT INTO commits (Criminal_name, Reported_crime_identifier) VALUES ('Joker', 'RC008')",

    // based_on table inserts
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC003', 'M001')",
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC004', 'M002')",
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC005', 'M003')",
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC006', 'M004')",
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC007', 'M005')",
    "INSERT INTO based_on (Reported_crime_identifier, Mission_identifier) VALUES ('RC008', 'M006')",

    // belongs_to table inserts
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('John Smith', 'Red Scorpions')",
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('Tom Hardy', 'Black Shadows')",
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('Paul John', 'The Syndicate')",
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('Edward Finch', 'Red Scorpions')",
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('Lex Luthor', 'The Syndicate')",
    "INSERT INTO belongs_to (Criminal_name, Organization_name) VALUES ('Joker', 'Black Shadows')",

    // investigates table inserts
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M001', 'John Smith')",
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M002', 'Tom Hardy')",
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M003', 'Paul John')",
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M004', 'Edward Finch')",
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M005', 'Lex Luthor')",
    "INSERT INTO investigates (Mission_identifier, Criminal_name) VALUES ('M006', 'Joker')"
];



// Function to insert data into tables
function insertData($connect, $sql_statements) {
    $success = true;
    $rows_inserted = 0;
    
    // Loop through each SQL statement
    foreach ($sql_statements as $sql) {
        $statement = oci_parse($connect, $sql);
        
        if (oci_execute($statement)) {
            $rows_inserted++;
            echo "Row inserted successfully: " . $sql . "<br>";
        } else {
            $error = oci_error($statement);
            echo "Error inserting row: " . $error['message'] . "<br>";
            $success = false;
        }
        
        oci_free_statement($statement);
    }
    
    return [
        'success' => $success,
        'rows_inserted' => $rows_inserted
    ];
}

// Insert the data
$result = insertData($connect, $sql_statements);

// Display final results
if ($result['success']) {
    echo "<br>All rows inserted successfully! Total rows inserted: " . $result['rows_inserted'];
} else {
    echo "<br>Some rows failed to insert. Successfully inserted rows: " . $result['rows_inserted'];
}

echo '<br><br><button onclick="window.location.href=\'index.php\'">Back to Menu</button>';

// Close the connection
oci_close($connect);
?>
