# Bakery Management System

## Overview

The Bakery Management System is a web-based application developed to manage bakery operations efficiently. The system handles ingredient inventory, product management, recipe-based production, order processing, and pricing calculation.

Unlike simple inventory systems, this application models real-world bakery workflows where products are dynamically produced from ingredients using predefined recipes. It also integrates cost-based pricing to ensure accurate and consistent product pricing.

## Features

User and Role Management

* Multiple roles: Admin, Kasir, Karyawan
* Role-based access control
* User data management with soft delete (is_archived)

Ingredient Management

* Add, edit, and archive ingredients
* Track stock levels and unit prices
* Monitor raw material availability

Product and Category Management

* Create product categories with:

  * labor cost
  * overhead cost
  * profit margin
* Add and manage products
* Assign products to categories

Recipe System

* Define recipes for each product
* Specify required ingredients and quantities
* Establish relationship between products and ingredients

Production (Cook) System

* Produce products based on available ingredients
* Automatically calculate maximum producible quantity
* Reduce ingredient stock after production
* Increase product stock after production

Pricing System

* Automatically calculate product price based on:

  * ingredient cost
  * labor cost
  * overhead cost
  * profit margin
* Ensures consistent and cost-based pricing

Order Management

* Create customer orders
* Add multiple products to a single order
* Calculate total payment
* Store order details and transaction data

Stock Handling

* Reduce product stock when orders are placed
* Support requested stock logic (orders can still be placed even if stock is insufficient, depending on ingredient availability)

## Tech Stack

Backend: PHP (Native)
Database: MySQL
Frontend: HTML, CSS, Bootstrap
Environment: XAMPP / Laragon

## Database Setup

This project requires a database import before it can run.

Steps:

1. Open phpMyAdmin or any MySQL client
2. Create a new database
3. Import the SQL file included in this project folder
4. Ensure the database configuration in the project matches your local setup

Example configuration:
$host = "localhost";
$user = "root";
$password = "";
$database = "your_database_name";

## How to Run

1. Place the project folder inside your web server directory
   XAMPP: htdocs
   Laragon: www

2. Start Apache and MySQL

3. Open your browser and go to
   [http://localhost/your-project-folder](http://localhost/your-project-folder)

4. Login using existing user data or create a new user if available

## System Workflow

1. Admin manages ingredients, categories, and products
2. Admin defines recipes for each product
3. Karyawan produces products using the cook system
4. System calculates how many products can be produced based on ingredient stock
5. Ingredient stock is reduced and product stock is increased
6. Kasir creates orders from available products
7. Product stock is reduced when orders are placed
8. System records transaction data

## Notes

* Products are not manually stocked; they are produced using ingredient-based recipes
* The system uses a soft delete mechanism with is_archived instead of permanently deleting data
* Pricing is calculated dynamically using cost-based formulas
* Ensure the database is properly imported before running the application

## Author

M. Hisyam Al Firdaus