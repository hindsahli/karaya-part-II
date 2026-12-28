# Kraya , Car Rental Management System

## 1. Project Overview

Kraya is a car rental agency based in Nador. This project consists of developing a web application to help manage the agency's daily activities, including clients, vehicles, reservations, payments, and vehicle maintenance.

The application is developed using procedural PHP and MySQL. PDO is used to communicate with the database, and Tailwind CSS is used for the interface.

**Project type:** Individual project  
**Database:** MySQL (`kari`)  
**Backend:** PHP (procedural)  
**Frontend:** HTML and Tailwind CSS  
**Database access:** PDO

---

## 2. Project Objectives

The main objectives are to:

- Connect a PHP application to a MySQL database using PDO.
- Perform CRUD operations on related database tables.
- Process form submissions using `$_POST`.
- Retrieve information using `$_GET`.
- Validate user input before inserting or updating records.
- Use prepared statements to protect against SQL injection.
- Prevent XSS attacks using `htmlspecialchars()`.
- Handle database errors without exposing sensitive information.

---

## 3. Project Structure

The project is organized into the following files:

```text
kraya-php/
│
├── config/
│   └── db.php
│
├── includes/
│   └── functions.php
│
├── index.php
├── clients.php
├── vehicles.php
├── reservations.php
├── payments.php
├── maintenances.php
│
├── database.sql
└── README.md
```

### File descriptions

| File | Description |
|---|---|
| `config/db.php` | Contains the PDO database connection function. |
| `includes/functions.php` | Contains reusable functions for validation, escaping output, and redirection. |
| `index.php` | Main page with navigation to the different management sections. |
| `clients.php` | Manages client records. |
| `vehicles.php` | Manages vehicle records. |
| `reservations.php` | Manages reservations and their relationships with clients and vehicles. |
| `payments.php` | Adds and displays reservation payments. |
| `maintenances.php` | Adds and displays vehicle maintenance records. |
| `database.sql` | Contains the database schema and test data. |

---

## 4. Database Structure

The application uses a MySQL database named `kari`.

It contains five main tables:

### Clients
Stores client information, including:
- First and last name
- Phone number
- Email
- City
- Driving licence date

### Vehicles
Stores vehicle information, including:
- Registration number
- Brand and model
- Year
- Fuel type
- Colour
- Daily rental price
- Mileage

### Reservations
Connects clients with vehicles and stores:
- Reservation start and end dates
- Daily price
- Deposit
- Reservation status
- Creation date

### Payments
Stores payments linked to reservations:
- Reservation ID
- Payment date
- Amount in centimes
- Payment method

### Maintenance
Stores maintenance records linked to vehicles:
- Vehicle registration number
- Maintenance type
- Planned date
- Actual date
- Cost in centimes

### Relationships

- One client can have multiple reservations.
- One vehicle can have multiple reservations.
- One reservation can have multiple payments.
- One vehicle can have multiple maintenance records.

---

## 5. Implemented Features

### US-01 — PDO Connection

A reusable database connection is created using PDO.

The connection uses:

- `PDO::ERRMODE_EXCEPTION` to handle database errors.
- A reusable `db()` function.
- A generic error message when the connection fails.

Other reusable functions include:

- `redirect()` to redirect users to another page.
- `e()` to escape displayed values using `htmlspecialchars()`.

### US-02 — Clients and Vehicles

The application allows users to:

- Display all clients and vehicles.
- Add new clients and vehicles.
- Edit existing records.
- Delete records when they are not referenced by reservations.

Before deleting a client or vehicle, the application checks whether reservations reference that record. If reservations exist, deletion is refused with an explanatory message.

### US-03 — Reservations

The reservation page allows users to:

- Create reservations.
- Select an existing client.
- Select an existing vehicle.
- Set the start and end dates.
- Enter the daily price and deposit.
- Choose a reservation status.
- Edit and delete reservations.

The reservation list uses SQL joins to display client and vehicle information.

The application also checks that the end date is after the start date.

### US-04 — Payments and Maintenance

**Payments**

The payment page allows users to:

- Select an existing reservation.
- Enter a payment amount in centimes.
- Select a payment date.
- Choose a payment method: cash, card, or bank transfer.
- Display recorded payments.

The reservation price is calculated using the daily price and reservation duration. The current payment validation accepts only an amount equal to the calculated reservation price and rejects smaller or larger amounts.

**Maintenance**

The maintenance page allows users to:

- Select an existing vehicle.
- Enter the maintenance type.
- Set a planned maintenance date.
- Optionally enter the actual maintenance date.
- Enter the maintenance cost in centimes.
- Display maintenance history with vehicle information.

The maintenance history uses an SQL join to display the vehicle registration number, brand, and model alongside each maintenance record.

### US-05 — Security and Errors

Security measures implemented in the application include:

- Prepared statements for database operations that use user input.
- `htmlspecialchars()` through the reusable `e()` function when displaying user-provided values.
- Input validation before inserting or updating records.
- A generic error message for database connection failures.

The client search and complete error-handling requirements should be verified separately before considering US-05 fully completed.

---

## 6. Validation Rules

The application uses validation functions to check user input.

| Field | Validation rule |
|---|---|
| Name | Between 2 and 40 characters |
| Phone number | Must follow `06XXXXXXXX` |
| Registration number | Must follow `12345-A-6` |
| Email | Must be a valid email address when provided |
| Daily price | Integer between 20,000 and 80,000 centimes |
| Deposit | Integer between 0 and 500,000 centimes |
| Reservation dates | End date must be after start date |
| Maintenance cost | Must be a non-negative numeric value |

### Regular expressions

Phone number:

```php
/^06[0-9]{8}$/
```

Vehicle registration number:

```php
/^[0-9]{5}-[A-Z]-[0-9]$/
```

### Money format

All monetary values are stored and entered in centimes as integers.

For example:

- 200 MAD = 20,000 centimes
- 450 MAD = 45,000 centimes
- 800 MAD = 80,000 centimes

---

## 7. Technical Choices

### Procedural PHP

The application uses procedural PHP as required by the assignment. No object-oriented application architecture, framework, or ORM is used.

### PDO

PDO provides the connection between PHP and MySQL. Prepared statements are used for operations involving user-provided values.

### HTML and Tailwind CSS

The supplied HTML structure is used to build the application pages. Tailwind CSS is used for styling without introducing a frontend framework.

### Reusable Functions

Common operations are placed in reusable functions to avoid repeating the same code across pages.

---

## 8. Installation and Setup

### Requirements

- PHP
- MySQL
- Apache server
- XAMPP (or an equivalent local development environment)

### Step 1 — Clone the repository

```bash
git clone <repository-url>
```

### Step 2 — Move the project

Place the project folder inside the XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\kraya-php
```

### Step 3 — Create the database

Open phpMyAdmin or the MySQL command line and execute the `database.sql` file.

Using the command line:

```bash
mysql -u root -p < database.sql
```

This creates the `kari` database, its tables, and the test data.

### Step 4 — Configure the connection

Update the database credentials in `config/db.php` according to your local MySQL configuration.

Do not publish real database passwords or sensitive credentials in the public repository.

### Step 5 — Start the application

Start Apache and MySQL from XAMPP.

Open the following URL in your browser:

```text
http://localhost/kraya-php/
```

---

## 9. Test Dataset

The database includes fictional test data for the different application features:

- Clients
- Vehicles
- Reservations
- Payments
- Maintenance records

All names, phone numbers, emails, and other personal details are fictional.

The dataset can be reloaded by executing `database.sql` in a fresh database.

---

## 10. Difficulties and Learning Outcomes

During development, several concepts required particular attention:

- Understanding how PDO connects PHP to MySQL.
- Using prepared statements and named placeholders.
- Managing relationships between database tables.
- Retrieving related information using SQL joins.
- Processing form data with `$_POST` and `$_GET`.
- Validating dates and monetary values.
- Handling optional database values, such as the actual maintenance date.
- Preserving database history when deleting related records.
- Escaping displayed values to prevent XSS.

This project helped reinforce the connection between PHP, SQL, HTML forms, and database security.

---

## 11. Future Improvements

Possible improvements include:

- Completing the remaining US-05 security requirements.
- Implementing partial payments with a `SUM()` calculation to track the amount already paid and the remaining balance.
- Improving validation and error messages.
- Adding additional search and filtering options.

---

## 12. Author

**Project:** Kraya — Car Rental Management System  
**Developer:** [Hind Sahli]  
**Training:** YouCode — UM6P  
