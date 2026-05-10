# Real Smart Attendance Tracking System (PHP + MySQL)

## Project Overview

A complete web-based attendance tracking system built with PHP and MySQL, featuring user authentication, check-in/check-out functionality, and attendance history tracking.

## 1. Project Folder Structure

```
attendance-system/
│
├── index.php
├── dashboard.php
├── checkin.php
├── checkout.php
├── db.php
├── logout.php
├── style.css
└── database.sql
```

---

## 2. Features Working

✅ Login System  
✅ Session Management  
✅ Check In  
✅ Check Out  
✅ Attendance History  
✅ Database Connection  
✅ Logout System  
✅ Dashboard  

---

## 3. How to Run the Project

### Step 1: Install Requirements
- XAMPP (or any Apache + MySQL server)
- VS Code or any text editor

### Step 2: Start Server
- Open XAMPP Control Panel
- Start **Apache**
- Start **MySQL**

### Step 3: Setup Database
1. Go to `http://localhost/phpmyadmin`
2. Create a new database named `attendance_system`
3. Import `database.sql` file

### Step 4: Place Project Files
Copy the project folder into:
```
C:\xampp\htdocs\attendance-system
```

### Step 5: Run Project
Open in browser:
```
http://localhost/attendance-system
```

---

## 4. Login Information

```
Email: admin@gmail.com
Password: 1234
```

---

## 5. Database Schema

### Users Table
- Stores user credentials
- Fields: id, name, email, password

### Attendance Table
- Tracks attendance records
- Fields: id, user_id, checkin, checkout, status
- Foreign key relation with users table

---

## 6. Future Upgrade Ideas

- 🗺️ GPS Location Tracking
- 👤 Face Recognition Attendance
- 📱 QR Code Attendance
- 📲 Mobile App Version
- 🔐 Admin Panel
- 📄 Attendance PDF Report
- 🏖️ Employee Leave Management
- 💰 Payroll System

---

## 7. Advanced Features (Future Implementation)

- Modern Dashboard UI
- Prevent Double Check-In
- Responsive Design
- Improved Attendance Table
- Better CSS Layout
- Real-time Status Updates

---

## Project Files Description

- **index.php** - Login page
- **dashboard.php** - Main dashboard with attendance history
- **checkin.php** - Check-in functionality
- **checkout.php** - Check-out functionality
- **db.php** - Database connection
- **logout.php** - User logout
- **style.css** - Styling
- **database.sql** - Database schema and initial data

---

## Security Notes

⚠️ **Current Version**: For educational purposes only
- Uses plain text passwords (should use password hashing in production)
- Vulnerable to SQL injection (should use prepared statements)
- No input validation (should be added)

**Recommended for Production:**
- Use `password_hash()` and `password_verify()`
- Implement prepared statements with mysqli
- Add input validation and sanitization
- Use HTTPS
- Add CSRF tokens
- Implement proper error handling

---

## Author

**0324664066-rgb**

GitHub: [0324664066-rgb](https://github.com/0324664066-rgb)
