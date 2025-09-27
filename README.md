# Mini Real Estate Management App

This is a mini application for storing real estate information and displaying it with a Persian-language user interface.

## Features

- Store property information including address, area, price, and year.
- Display stored information in a user-friendly interface.
- Fully compatible with Persian language characters.

## Prerequisites

- PHP >= 7.0
- MySQL
- A web server like Apache or Nginx
- Basic knowledge of MySQL and PHP


## Setup

Before using the application, create a MySQL database named `melk` (or any name you prefer) with the following query:

```sql
CREATE DATABASE IF NOT EXISTS melk
CHARACTER SET utf8
COLLATE utf8_persian_ci;
```
Next create table named `data` using the following query:
```sql
USE melk;

CREATE TABLE data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    address VARCHAR(50),
    area INT,
    price BIGINT,
    year INT
)
```
Finally, configure the `Database.php` file to match your database settings.

## Licence
- This project is open source and free to use.
- copyrighted by A.MAHAM.
- All rights reserved © 2025.

