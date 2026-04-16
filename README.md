# ParkSync - Car Parking Management System

A sleek, premium, and beginner-friendly web application for managing car parking facilities, built for university DBMS projects.

## Tech Stack
- Frontend: HTML5, Vanilla CSS (Glassmorphism & Neon accents), Vanilla JavaScript
- Backend: PHP (Procedural)
- Database: MySQL

## Features
- **Real-time Dashboard:** View total, available, and occupied slots with a visual grid.
- **Vehicle Entry:** Register incoming vehicles; auto-assigns an available slot.
- **Vehicle Exit:** Quick-find checkout system that calculates parking duration and frees up the slot.
- **History/Logs:** Searchable parking history log with timestamps and duration.

## Setup Instructions (for XAMPP)

1. **Move Files:** Ensure this entire folder (`parking management system/`) is inside your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\parking management system\`).
2. **Start Services:** Open XAMPP Control Panel and Start **Apache** and **MySQL**.
3. **Database Setup:** 
   - Open your browser and go to `http://localhost/phpmyadmin/`.
   - The application relies on `database.sql`. You can either:
     - Run `database.sql` directly by going to the "Import" tab, selecting `database.sql`, and clicking "Import" / "Go". This will create the `parking_db` and insert 10 initial slots.
     - OR, manually create a database named `parking_db` and then import `database.sql` into it.
4. **Run Application:** Open your browser and go to `http://localhost/parking management system/`.

## Author / Customization
- Built to be easily read and modified.
- To change the number of maximum slots, simply modify the `INSERT INTO ParkingSlots` block in `database.sql` and add or remove rows. Do not forget to re-import it (drop the existing db first) or manually insert rows via phpMyAdmin.
