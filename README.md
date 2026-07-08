<div align="center">

# Ticketing App — Backend API

> A RESTful backend service built with Laravel to manage authentication, ticket sales, transactions, and user data for the Ticketing App mobile application.

</div>

---

## Overview

Ticketing App Backend is a RESTful API developed using Laravel to support a mobile ticketing application. The system manages user authentication, ticket information, categories, transactions, profile management, and communication with the Flutter application through secure API endpoints.

The backend follows Laravel's MVC architecture and provides a scalable foundation for handling ticket purchases and user interactions while maintaining clean and organized application logic.

This project was developed as an academic project to implement modern backend development practices using Laravel.

---

## Features

### Authentication

* User Registration
* Secure Login & Logout
* Token-based Authentication using Laravel Sanctum

### Ticket Management

* Ticket CRUD
* Category Management
* Ticket Listing
* Search and Filtering

### Transaction Management

* Ticket Ordering
* Transaction Processing
* Purchase History

### User Management

* User Profile
* Profile Image Upload
* Favorite Tickets
* User Account Management

---

## Tech Stack

### Backend

* Laravel
* PHP
* Laravel Sanctum

### Database

* MySQL

### API

* REST API
* JSON

---

## System Architecture

```text
Flutter Mobile Application
            │
       REST API (JSON)
            │
Laravel Controllers (MVC)
            │
     Business Logic
            │
        MySQL Database
```

---

## Mobile Application

The Flutter mobile application for this project is available here:

**Ticketing App (Flutter)**

https://github.com/naylafaradillaharmen/ticketingFlutter

---

## My Responsibilities

My contributions to this project included:

* Designing the relational database structure.
* Developing RESTful APIs using Laravel.
* Implementing secure authentication with Laravel Sanctum.
* Building CRUD operations for ticket and category management.
* Developing transaction and order processing features.
* Implementing profile management, including image upload functionality.
* Integrating backend services with the Flutter mobile application.
* Designing consistent API responses for frontend integration.
* Testing, debugging, and optimizing backend functionality throughout development.

---

## Challenges

Building a backend that could reliably communicate with the Flutter application was one of the primary challenges throughout the project.

The application required consistent API responses, secure authentication, efficient database relationships, and reliable data synchronization between frontend and backend components.

Developing this project strengthened my understanding of REST API development, Laravel architecture, authentication, database design, and backend integration for mobile applications.

---

## Running the Project

### Prerequisites

* PHP 8.2 or later
* Composer
* MySQL

### Setup

Install project dependencies.

```bash
composer install
```

Copy the environment configuration.

```bash
cp .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Configure your database inside the `.env` file.

Run the database migrations.

```bash
php artisan migrate
```

Create the storage link.

```bash
php artisan storage:link
```

Start the development server.

```bash
php artisan serve
```

---

## Future Improvements

Potential enhancements for future development include:

* Payment gateway integration.
* QR code-based ticket validation.
* Transaction reporting and analytics.
* Multi-role user management.
* Email notifications.
* API documentation using Swagger.
* Performance optimization and caching.

---

## Project Status

Academic Project

Developed as the backend service for a mobile ticketing application, demonstrating REST API development, authentication, database management, and Laravel-Flutter integration.
