# University Record System 🚀

## ✨ Modern PHP University Management System

A complete, secure, responsive web application for managing university records including students, classes, subjects, and results.

### 🚀 Features
- **Student Management**: Add, view, search, delete students with pagination
- **Class & Subject Management**
- **Results Tracking** with grades
- **Responsive Dashboard** with stats
- **User Authentication** (admin/teacher roles)
- **PDF Export** ready (dompdf)
- **Search & Filter** across records
- **Modern UI** - Bootstrap 5 + Custom CSS
- **Security**: PDO, CSRF, prepared statements, .htaccess
- **Responsive Design** - Mobile first

### 🛠️ Quick Setup

```bash
# 1. Clone & Navigate
cd University-Record-System

# 2. Create Database & Import Schema
mysql -u root -p
CREATE DATABASE university_records;
exit
mysql -u root -p university_records < db/schema.sql

# 3. Update DB Config (includes/config.php)
# DB_USER, DB_PASS, DB_NAME

# 4. Start Development Server
php -S localhost:8000

# 5. Open Browser
open http://localhost:8000/login.php
```

**Default Login:**
```
Username: admin
Password: password
```

### 📁 Project Structure
```
├── includes/     # Common PHP files (config, db, header, footer)
├── css/         # Styles + Bootstrap CDN
├── js/          # Client-side JS
├── db/          # Database schema.sql
├── pages/       # login.php, dashboard.php, add-students.php, students-list.php
├── .htaccess    # Security headers
└── README.md
```

### 🔧 Tech Stack
- **Backend**: PHP 8+ , MySQL, PDO
- **Frontend**: Bootstrap 5, Vanilla JS
- **Security**: Sessions, CSRF, Input validation
- **PDF**: dompdf ready

### 📊 Database Schema
Tables: `users`, `students`, `classes`, `subjects`, `subject_combinations`, `results`

### 🚀 Live Demo Commands
```bash
php -S localhost:8000
# Visit: http://localhost:8000/login.php
```

### 🛡️ Security Features
- PDO prepared statements
- CSRF protection
- Session timeout
- XSS protection
- SQL injection prevention
- Secure headers (.htaccess)

### 📱 Responsive
✅ Desktop, Tablet, Mobile optimized

### 🔮 Next Features (Planned)
- [ ] Teacher/Role management
- [ ] Bulk import CSV
- [ ] Advanced reporting
- [ ] Email notifications
- [ ] File uploads (photos)

## Contributing
1. Fork the repo
2. Create feature branch
3. Submit PR

## License
MIT License

---
**Made with ❤️ using modern PHP best practices**

