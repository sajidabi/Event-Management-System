# EventEase – Event Management System

## Online Event Planning and Management Platform

EventEase is a web-based Event Management System developed using Laravel 12. It provides an online platform where customers can explore event services, compare packages and prices, and book services for their special occasions.

The system connects customers with event vendors and allows administrators to manage the overall platform.

EventEase supports different events, including Weddings, Mehndi, Walima, Birthday Parties, and Bridal Showers.

## 1. Modules

EventEase consists of three main modules.

| Module | Features |
|---|---|
| **1. Admin Module** | Manage users, vendors, categories, services, bookings, reviews, and reports. |
| **2. Vendor Module** | Manage vendor profile, add and manage services, packages, gallery images, availability, and booking requests. |
| **3. Customer Module** | Browse services, view packages, book services, manage bookings, cancel eligible bookings, submit reviews, and manage profile. |

### Admin Module
- View admin dashboard statistics.
- Manage customers and vendors.
- Activate and deactivate vendor accounts.
- Add, edit, and delete event categories.
- Manage vendor services and their status.
- View and manage customer bookings.
- Manage customer reviews.
- View reports and analytics.

### Vendor Module
- Manage vendor profile.
- Add, edit, and delete event services.
- Manage service packages and prices.
- Upload and manage gallery images.
- Set available days and timings.
- View customer booking requests.
- Accept or reject booking requests.
- View customer reviews.

### Customer Module
- Register and log in.
- Browse available event services.
- View service details and packages.
- Book event services.
- View booking status.
- Cancel pending or accepted bookings.
- Submit reviews for services.
- Manage profile and password.

## 2. Requirements Coverage

| Requirement | Implementation in EventEase |
|---|---|
| Authentication | Customer, Vendor, and Admin login |
| Registration | Customer and Vendor registration |
| Role-Based Access | Separate dashboards and protected routes |
| CRUD Operations | Users, Categories, Services, Packages, Gallery, and other records |
| Service Management | Vendors can add, edit, and delete services |
| Package Management | Vendors can manage service packages |
| Booking Management | Customers can book services and vendors can manage requests |
| Booking Cancellation | Customers can cancel pending or accepted bookings |
| Availability Management | Vendors can set available days and timings |
| File Uploads | Vendor profile, service, and gallery images |
| Search and Filters | Search and filter records in management sections |
| Reviews | Customers can submit reviews and Admin can manage review status |
| Reports | Admin can view platform statistics and reports |

## 3. Technologies Used

- **Backend:** PHP 8.2, Laravel 12
- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Database:** MySQL / MariaDB
- **Template Engine:** Laravel Blade
- **Development Environment:** XAMPP
- **Version Control:** Git and GitHub

## 4. Requirements

The following software and tools are required to run EventEase:

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL or MariaDB
- XAMPP
- Git

## 5. Installation and Setup

Follow these steps to install and run EventEase on your local computer.

### Step 1: Clone the Repository

```bash
git clone https://github.com/sajidabi/Event-Management-System.git
```

### Step 2: Open the Project Folder

```bash
cd Event-Management-System
```

### Step 3: Install PHP Dependencies

```bash
composer install
```

### Step 4: Create Environment File

For Windows:

```bash
copy .env.example .env
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

### Step 6: Create and Configure Database

Open phpMyAdmin and create an empty database named `school-lms`.

Update the database settings in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=school-lms
DB_USERNAME=root
DB_PASSWORD=
```

Note: Change the database port according to your local MySQL or MariaDB configuration.

### Step 7: Import Demo Database

The project includes a database backup containing the database structure and demo records.

1. Open phpMyAdmin.
2. Select the `school-lms` database.
3. Click the Import tab.
4. Choose `database/backup/eventease_demo.sql`.
5. Click Import.

Note: Import the SQL backup into an empty database. Do not run `php artisan migrate` after importing the backup because it already contains the database tables.

### Step 8: Create Storage Link

```bash
php artisan storage:link
```

### Step 9: Install Frontend Dependencies

```bash
npm install
```

### Step 10: Build Frontend Assets

```bash
npm run build
php artisan optimize:clear
```

### Step 11: Start the Application

```bash
php artisan serve
```

Open the following URL in your browser:

```text
http://127.0.0.1:8000
```

## 6. How to Use

### Admin
1. Log in using an Admin account.
2. Manage customers and vendors.
3. Manage event categories and vendor services.
4. Manage bookings and customer reviews.
5. View reports and analytics.

### Vendor
1. Register or log in as a Vendor.
2. Complete the vendor profile.
3. Add event services and packages.
4. Upload service and gallery images.
5. Set availability days and timings.
6. View and manage customer booking requests.

### Customer
1. Register or log in as a Customer.
2. Browse available event services.
3. View service details and packages.
4. Book an event service.
5. Track booking status.
6. Cancel eligible bookings.
7. Submit reviews and manage profile information.

## 7. Screenshots

### 1. Public Homepage

![EventEase Public Homepage](screenshots/puublic.PNG)

### 2. Login Page

![EventEase Login Page](screenshots/login.PNG)

### 3. Registration Page

![EventEase Registration Page](screenshots/reg.PNG)

### 4. Admin Dashboard

![EventEase Admin Dashboard](screenshots/admin.PNG)

### 5. Vendor Dashboard

![EventEase Vendor Dashboard](screenshots/ven.PNG)

### 6. Customer Dashboard

![EventEase Customer Dashboard](screenshots/customer.PNG)

### 7. Service Management

![EventEase Service Management](screenshots/service.PNG)

### 8. Booking Management

![EventEase Booking Management](screenshots/booking.PNG)

## 8. Project Information

- **Project Name:** EventEase – Event Management System
- **Project Type:** Final Year Project (FYP)

- **GitHub Repository:** [EventEase – Event Management System](https://github.com/sajidabi/Event-Management-System)

---

© 2026 EventEase. All Rights Reserved.