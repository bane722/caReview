# Car Review Website – Project Concept

## Project Overview

The Car Review Website is a web application that enables users to search for vehicles by entering the **make**, **model**, and **year** of a car. The application then displays a detailed overview of the selected vehicle, including an image, user reviews, and rating information.

The project follows a modern client-server architecture using **Nuxt.js** as the frontend framework and **Laravel** as the backend API.

---

# Objectives

The main objectives of the project are:

* Provide a simple and intuitive interface for searching cars.
* Display an image corresponding to the searched vehicle.
* Allow users to read reviews submitted by other users.
* Allow authenticated users to submit their own reviews and ratings.
* Demonstrate communication between a Nuxt frontend and a Laravel REST API.

---

# Technologies

## Frontend

* Nuxt.js
* Vue.js
* Tailwind CSS
* JavaScript

## Backend

* Laravel
* Laravel Sanctum (Authentication)
* REST API

## Database

* MySQL

---

# Website Workflow

1. The user opens the Home page.
2. The user enters:

   * Car Make
   * Car Model
   * Manufacturing Year
3. The user clicks the **Search** button.
4. The application navigates to the **Overview** page while passing the search parameters.
5. The Overview page requests vehicle information from the Laravel backend.
6. Laravel searches for a suitable car image using an external image service and retrieves review information from the database.
7. The backend returns the collected data as JSON.
8. The Overview page displays:

   * Car image
   * Vehicle information
   * Average rating
   * Existing reviews
9. Authenticated users can add new reviews, which are stored in the database and displayed immediately.

---

# Main Features

## Car Search

Users can search for vehicles using three parameters:

* Make
* Model
* Year

Example:

* Make: Toyota
* Model: corolla
* Year: 2023

---

## Car Overview

After searching, the Overview page presents:

* Vehicle image
* Vehicle name
* Manufacturing year
* Average user rating
* List of reviews

---

## Review System

Registered users can submit reviews consisting of:

* Rating (1–5 stars)
* Written review

Reviews are stored in the database and associated with the selected vehicle.

---

## Authentication

The application uses Laravel Sanctum to authenticate users.

Authenticated users can:

* Add reviews
* Manage their own reviews (if implemented)

Visitors can browse reviews without authentication.

---

# System Architecture

```text
+----------------------+
|      Nuxt Frontend   |
|----------------------|
| Home Page            |
| Overview Page        |
| Review Components    |
+----------+-----------+
           |
           | HTTP Requests
           |
+----------v-----------+
|     Laravel API      |
|----------------------|
| Authentication       |
| Car Search Endpoint  |
| Review Endpoints     |
+----------+-----------+
           |
           |
+----------v-----------+
|       MySQL          |
|----------------------|
| Users                |
| Cars                 |
| Reviews              |
+----------------------+
```
