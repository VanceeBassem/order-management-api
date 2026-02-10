# Order & Payment Management API

A Laravel-based RESTful API for managing orders and processing payments,
built with clean code principles and extensibility in mind. The system
supports multiple payment gateways using a strategy-based architecture,
allowing new gateways to be added with minimal effort.

## Features

-   JWT-based authentication (register & login)
-   Order management (create, update, list, delete)
-   Payment processing with business rules
-   Extensible payment gateway system (Strategy Pattern)
-   Pagination for listing endpoints (orders, payments)
-   Input validation and meaningful error responses
-   Feature and unit tests for core logic (paymet test)

## Tech Stack

-   PHP 8+
-   Laravel
-   MySQL
-   JWT Authentication (tymon/jwt-auth)
-   PHPUnit
-   Postman

## Setup Instructions

### Clone the repository

git clone `<repository-url>`{=html} (https://github.com/VanceeBassem/order-management-api.git)
cd order-management-api

### Install dependencies

composer install

### Environment configuration

cp .env.example .env

Update database credentials in `.env`.

### Generate application key

php artisan key:generate

### Configure JWT

php artisan jwt:secret

### Run migrations

php artisan migrate

### Start the server

php artisan serve

API base URL: http://127.0.0.1:8000/api

## Authentication

The API uses JWT authentication. All protected endpoints require:

Authorization: Bearer `<token>`{=html}

## Order Management

-   Create orders with multiple items
-   Update order status
-   View all orders or filter by status
-   Delete orders only if no payments exist

Order statuses: - pending - confirmed - cancelled

## Payment Management

### Business Rules

-   Payments can only be processed for confirmed orders
-   Orders cannot be deleted if they have payments

### Supported Payment Methods

-   credit_card
-   paypal

## Payment Gateway Extensibility

The payment system uses the Strategy Pattern.

### How it works

-   PaymentGatewayInterface defines the contract
-   Each gateway implements its own logic
-   PaymentGatewayFactory resolves the gateway dynamically

### Adding a New Payment Gateway

1.  Create a new gateway class implementing PaymentGatewayInterface
2.  Register it in the PaymentGatewayFactory
3.  Send the gateway name in the payment request

No existing code needs to be modified.

## Gateway Configuration

Gateway credentials can be configured using `.env` or stored in a
database.

Example:

PAYPAL_API_KEY=your_key

## API Documentation

-   Postman collection included
-   Endpoints grouped by Authentication, Orders, Payments
-   Includes success and error examples
-   Collection can be imported directly

Note: After login the token will be saved directly to the global token by a script code for the Authentication

## Testing

Run tests using:

php artisan test

Tests include: - Payment rules - Authentication checks - Order lifecycle

## Notes & Assumptions

-   Payments are simulated
-   No external payment APIs are used
-   Users can access only their own data
-   Focus is on backend design and extensibility

## Conclusion

This project demonstrates clean architecture, extensibility, and secure
API design.
