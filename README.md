# NexTrip — Tour Management & Reservation System

NexTrip is a full-stack tour management and reservation web application built with **PHP, MySQL, HTML, CSS, and JavaScript**.

The project consists of two main parts: a customer-facing website where visitors can explore tours and make reservations, and an admin dashboard where administrators can manage tours, reservations, customer messages, and administrator accounts.

## Features

### Customer Website

- Browse all available tours
- View tour details, including destination, duration, price, date, description, and images
- Make tour reservations
- Send questions and messages
- View available tours and destinations
- Contact the tour management team

### Admin Dashboard

Administrators can manage the main operations of the website through the dashboard.

#### Tour Management
- Add new tours
- Upload tour images
- Set and manage tour dates
- Update tour information
- Delete tours
- View available tours

#### Reservation Management
- View customer reservations
- Monitor reservation information
- Track reservations by tour

#### Customer Messages
- View questions and messages submitted by customers
- Manage customer communication

#### Admin Management
- View all administrators
- Add new administrators
- Remove administrators
- Change administrator passwords
- Log out securely

## Security

Administrator passwords are not stored as plain text in the database. Passwords are protected using **bcrypt hashing**, making the original passwords unreadable from the database.

Administrator credentials are also not included in the public SQL database dump stored in the repository.

## Database

NexTrip uses **MySQL** to store and manage application data, including:

- Tours
- Reservations
- Customer messages
- Administrator accounts

The database uses relationships between tables. For example, reservations are connected to their corresponding tours through a foreign key relationship.

## Technologies

| Technology | Purpose |
|------------|---------|
| **PHP** | Backend logic and server-side functionality |
| **MySQL** | Database management and data storage |
| **HTML** | Website structure |
| **CSS** | Styling and interface design |
| **JavaScript** | Client-side interactions and dynamic functionality |

 ## Screenshots

![Homepage](ss/homepage.png)
![Tours](ss/tour_details2.png)
![Tour Details](ss/tour-details.png)
![Contact Page](ss/contact.png)
![Admin Login](ss/admin-login.png)
 
