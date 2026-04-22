  School Visitor Log Information System

  Overview
The **School Visitor Log Information System** is a web-based application designed to automate and manage visitor logging processes within an educational institution.

This system replaces traditional manual logbooks with a digital platform that ensures accuracy, security, and real-time tracking of visitor information.

It is developed to improve efficiency, enhance monitoring, and strengthen school security through a modern and user-friendly interface.

---

  Objectives

 General Objective
To develop an information system that improves the recording, monitoring, and management of school visitors.

 Specific Objectives
- Provide a user-friendly interface for ease of use  
- Automate visitor registration and check-in/check-out processes  
- Enable real-time data access and reporting  
- Ensure data accuracy and integrity  
- Enhance school security through monitoring and verification  

---

  Target Users

The system is designed for different user roles:

 Administrator
- Manages system data and user accounts  
- Monitors visitor records and activities  
- Configures system settings  

 Staff / Guard
- Handles visitor check-in and check-out  
- Verifies visitor credentials (QR code or passcode)  
- Registers walk-in visitors  
- Monitors entry and exit logs  
- Generates reports  

 Visitor
- Pre-registers online or at the gate  
- Inputs personal details and purpose of visit  
- Receives QR code or passcode for access  

---

 Key Features

- Visitor registration system (online and walk-in)  
- QR code / passcode verification  
- Real-time visitor monitoring  
- Check-in and check-out tracking  
- Admin dashboard for management  
- Role-based access control  
- Reporting and logs generation  

---
  Prospect Client
This system is intended for schools or educational institutions that require a secure and efficient way to manage visitor records.

---

 Technologies Used

- Backend: Laravel (PHP Framework)  
- Frontend: Blade Templates, Bootstrap  
- Database: MySQL  
- Other: QR Code Integration  

---

 Installation Guide

```bash
git clone https://github.com/RJLorejo/school-visitor-log-information-system.git
cd school-visitor-log-information-system
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
