# Battho Khalasi

A simple bus fare computation and route management web application built with PHP and MySQL.

## Features

*   **User Roles & Authentication**
    *   Secure login and registration for users and administrators.
    *   Separate login flows and access control for Admins and standard Users.
*   **Admin Dashboard**
    *   **Manage Routes:** Create, update, and delete bus routes (source to destination).
    *   **Manage Buses:** Add and remove buses, assign capacities, and link buses to specific routes.
    *   **Manage Users:** View and manage registered users.
*   **User Features**
    *   **Fare Calculation:** Dynamically calculate fares based on source and destination routes.
    *   **Student Discount:** Apply reduced fares for users with student status.
    *   **Contact Form:** Allow users to submit queries and messages.

## Database Schema Overview

*   **`users`**: Stores user accounts, including passwords and roles (`admin` or `user`).
*   **`routes`**: Defines the source, destination, and base fare for each route.
*   **`buses`**: Stores bus details (number, capacity) and links them to specific routes.
*   **`fares`**: Records fare calculations and ticket details made by users.
*   **`contacts`**: Stores messages submitted via the contact form.

## Tech Stack

*   **Backend:** PHP
*   **Database:** MySQL
*   **Frontend:** HTML, CSS, JavaScript (Vanilla)
