# PHP Programming – Chapter 6

# Introduction to MySQL – Practical Assignment

## 1. Assignment Title

Introduction to MySQL: Database and Table Management Using SQL.

## 2. Project Description

This practical assignment focuses on learning how to create and manage databases and tables using MySQL through the XAMPP Shell.

We used MariaDB through the MySQL command-line client to execute SQL queries. The practical work includes creating a database, creating tables, applying constraints, inserting records, copying table data, and retrieving information using SELECT statements.

The practical exercises were completed using a database named `firstsql`.

## 3. Objectives

The main objectives of this practical assignment are:

- To understand MySQL and database management.
- To connect to MySQL using the XAMPP Shell.
- To create and manage databases.
- To create tables using SQL statements.
- To understand rows, columns, and records.
- To apply Primary Key and AUTO_INCREMENT constraints.
- To use DEFAULT and UNIQUE constraints.
- To insert records into tables.
- To copy data from one table to another.
- To retrieve information using SELECT statements.
- To format date values using DATE_FORMAT().

## 4. Technologies Used

- **XAMPP:** Used as the local server environment.
- **MariaDB:** Used as the database management system.
- **MySQL Client:** Used to execute SQL commands.
- **SQL:** Used to create databases, tables, insert records, and retrieve data.

## 5. Database Information

**Database Name:** `firstsql`

The database was created using:

```sql
CREATE DATABASE firstsql;
```

To select the database:

```sql
USE firstsql;
```

To check the current database:

```sql
SELECT DATABASE();
```

## 6. Practical Exercises

### Exercise 1: Show Databases

Used the SHOW DATABASES statement to display all available databases.

```sql
SHOW DATABASES;
```

### Exercise 2: Create Database

Created a new database named firstsql.

```sql
CREATE DATABASE firstsql;
```

### Exercise 3: Select Database

Selected the database to perform the remaining SQL operations.

```sql
USE firstsql;
```

### Exercise 4: Create Customers Table

Created a customers table with ID, first name, last name, and age columns.

```sql
CREATE TABLE customers (
    id INT,
    firstName VARCHAR(20),
    lastName VARCHAR(20),
    age INT
);
```

### Exercise 5: Show Tables and Columns

Used the following statements to display tables and their structures.

```sql
SHOW TABLES;
```

```sql
SHOW COLUMNS FROM customers;
```

```sql
DESCRIBE customers;
```

### Exercise 6: Primary Key and AUTO_INCREMENT

Created a courses table named myCourses with a primary key and automatic ID generation.

```sql
CREATE TABLE myCourses (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(60) NOT NULL,
    description VARCHAR(200)
);
```

### Exercise 7: DEFAULT Constraint

Created a table with a default address value.

```sql
CREATE TABLE students_default (
    id INT,
    firstName VARCHAR(20),
    lastName VARCHAR(20),
    age INT,
    address VARCHAR(100)
    DEFAULT 'Laba Dhagax, Warta Nabadda'
);
```

### Exercise 8: UNIQUE Constraint

Created a table with a UNIQUE constraint to prevent duplicate names.

```sql
CREATE TABLE students_unique (
    id VARCHAR(15) NOT NULL,
    name VARCHAR(100) UNIQUE
);
```

### Exercise 9: Create Table Like Another Table

Created a new table with the same structure as an existing table.

```sql
CREATE TABLE students_copy LIKE myStudents;
```

### Exercise 10: Insert Records

Inserted customer records into the customers table.

```sql
INSERT INTO customers
VALUES (5, 'Axmed', 'Faarax', 21);
```

Also inserted records by specifying column names.

```sql
INSERT INTO customers
(id, firstName, lastName, age)
VALUES (6, 'Maxamed', 'Faarax', 19);
```

### Exercise 11: Insert Student Information

Practiced inserting student information, including date values.

```sql
INSERT INTO students_dates
VALUES (3, 'Xasan', 'Yuusuf',
'Shibis', '1990-12-28');
```

### Exercise 12: Insert Current Date

Used the CURDATE() function to insert the current date.

```sql
INSERT INTO students_dates
VALUES (2, 'Cabdifataax', 'Jaamac',
'Howlwadaag', CURDATE());
```

### Exercise 13: Insert Multiple Records

Inserted three student records into the myStudents table.

```sql
INSERT INTO myStudents
VALUES
(1, 'Ahmed', 'Ali', 20),
(2, 'Hassan', 'Omar', 22),
(3, 'Mohamed', 'Jama', 21);
```

### Exercise 14: Copy Table Data

Copied all records from myStudents into students_copy.

```sql
INSERT INTO students_copy
SELECT * FROM myStudents;
```

The query successfully copied three records.

### Exercise 15: SELECT Statement

Used SELECT to retrieve all records from a table.

```sql
SELECT * FROM customers;
```

### Exercise 16: Select Specific Columns

Displayed only the firstName and lastName columns.

```sql
SELECT firstName, lastName
FROM customers;
```

### Exercise 17: Select All Columns

Used the asterisk (*) to retrieve all columns.

```sql
SELECT * FROM customers;
```

### Exercise 18: Display Copied Records

Retrieved the records copied into students_copy.

```sql
SELECT * FROM students_copy;
```

### Exercise 19: Format Date

Practiced formatting dates using the DATE_FORMAT() function.

```sql
SELECT
    stdNo,
    stdName,
    stdAddress,
    DATE_FORMAT(stddob, '%d-%m-%y') AS TAARIIKHDA
FROM Students;
```

This function displays the date in day-month-year format.

## 7. Important SQL Statements Covered

| SQL Statement | Purpose |
|---|---|
| SHOW DATABASES | Displays databases |
| CREATE DATABASE | Creates a database |
| USE | Selects a database |
| SELECT DATABASE() | Shows current database |
| CREATE TABLE | Creates a table |
| DROP DATABASE | Deletes a database |
| SHOW TABLES | Displays tables |
| DESCRIBE | Displays table structure |
| PRIMARY KEY | Uniquely identifies records |
| AUTO_INCREMENT | Automatically generates IDs |
| DEFAULT | Sets a default value |
| UNIQUE | Prevents duplicate values |
| INSERT INTO | Inserts new records |
| SELECT | Retrieves records |
| CURDATE() | Returns the current date |
| DATE_FORMAT() | Formats date values |

## 8. How to Run the Practical

**Prerequisites**

- XAMPP installed.
- MySQL service running in XAMPP.
- MariaDB/MySQL command-line client.

**Steps**

1. Open XAMPP Control Panel.
2. Start MySQL.
3. Click the Shell button.
4. Connect using the following command:

```bash
mysql -u root -p
```

5. Enter the MySQL password.
6. Create the database:

```sql
CREATE DATABASE firstsql;
```

7. Select the database:

```sql
USE firstsql;
```

8. Execute the SQL queries one by one.
9. Check the output after each query.
10. Take screenshots of the practical results.

## 9. Project Structure

```text
Chapter6_MySQL/
│
├── README.md
│
└── Screenshots/
    ├── 00_MySQL_Connection_Success.png
    ├── 01_Show_All_Databases.png
    ├── 02_Create_Database_firstsql.png
    ├── 03_Select_Database_firstsql.png
    ├── 04_Show_Current_Database.png
    ├── 05_Show_Databases.png
    └── Other_Practical_Screenshots.png
```

## 10. Summary

In this practical assignment, we learned how to work with MySQL databases using XAMPP and MariaDB.

We created a database named firstsql, created different tables, applied constraints, inserted student and customer records, copied table data, retrieved information, and practiced date formatting.

The practical work covers the Chapter 6 material up to Slide 43, before the Filter and Sort section.

## 11. Learning Outcomes

After completing this practical assignment, students should be able to:

- Connect to MySQL using the command line.
- Create and select databases.
- Create tables with different data types.
- Understand Primary Key and UNIQUE constraints.
- Use AUTO_INCREMENT and DEFAULT.
- Insert single and multiple records.
- Copy records between tables.
- Retrieve information using SELECT.
- Use date functions in SQL.
- Understand basic database management.