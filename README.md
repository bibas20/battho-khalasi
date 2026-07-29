# Battho Khalasi

A simple bus fare computation and route management web application built with PHP and MySQL.

## Features

*   **User Roles & Authentication**
    *   Secure login and registration for users and administrators.
    *   Separate login flows and access control for Admins and standard Users.
*   **Admin Dashboard**
    *   **Manage Routes & Intermediate Stops:** Create and delete bus routes, add/remove intermediate bus stops with sequence numbers, GPS coordinates, and stage fares.
    *   **Manage Buses:** Add and remove buses, assign capacities, and link buses to specific routes.
    *   **Manage Users:** View and manage registered users.
*   **User Features**
    *   **Interactive Bus Route & Stop Maps:** View bus routes and intermediate stop markers on Leaflet maps. Select pickup and destination stops to visualize route segment polylines.
    *   **Stage-Based Fare Calculation:** Dynamically compute stage fares based on intermediate stop distances.
    *   **Student Discount:** Apply 40% reduced fares for users with student status.
    *   **Contact Form & eSewa Payment:** Full ticket booking with online eSewa ePay v2 integration.

## Database Schema Overview

*   **`users`**: Stores user accounts, including passwords and roles (`admin` or `user`).
*   **`routes`**: Defines the source, destination, and base fare for main routes.
*   **`route_stops`**: Stores intermediate stops with order sequence, GPS coordinates (Lat/Lng), and stage fares from origin.
*   **`buses`**: Stores bus details (number, capacity) and links them to specific routes.
*   **`fares`**: Records fare calculations and ticket details made by users.
*   **`contacts`**: Stores messages submitted via the contact form.

## Tech Stack

*   **Backend:** PHP
*   **Database:** MySQL
*   **Frontend:** HTML, CSS, JavaScript (Vanilla, Leaflet.js, OpenStreetMap)

