# 🚀 Portfolio - Professional PHP MVC Portfolio with Admin Panel

A modern, professional portfolio website built with **PHP OOP (MVC Pattern)** featuring a complete admin panel for managing all content.

## ✨ Features

### Frontend
- 🎨 **Premium Dark Theme** with glassmorphism, gradients, and micro-animations
- 📱 **Fully Responsive** design that works on all devices
- 🚀 **Animated Sections** - Hero, About, Skills, Services, Projects, Experience, Testimonials, Contact
- 📬 **AJAX Contact Form** with real-time validation
- ⚡ **Smooth Scrolling** and scroll-reveal animations
- 🔍 **SEO Optimized** with proper meta tags

### Admin Panel
- 📊 **Dashboard** with content statistics
- 📁 **Projects Management** - CRUD with image uploads, featured flags, sorting
- 💡 **Skills Management** - With percentage bars and categories
- 🛠 **Services Management** - Icon + description
- 📋 **Experience Management** - Work + Education timeline
- 💬 **Testimonials Management** - With client photos and ratings
- 📨 **Messages** - View and manage contact form submissions
- ⚙️ **Site Settings** - Hero, About, Contact, Social Links, SEO
- 👤 **Profile** - Change name, email, avatar, and password

## 🛠 Tech Stack

- **Backend:** PHP 7.4+ (OOP with MVC Pattern)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Libraries:** Bootstrap 5, jQuery 3.7, Font Awesome 6
- **Design:** Custom CSS with CSS variables, glassmorphism, gradients

## 📦 Installation

### 1. Start XAMPP
Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Import Database
- Open **phpMyAdmin** at `http://localhost/phpmyadmin`
- Create a new database called `portfolio_db`
- Import the file: `database/schema.sql`
- Or run: `mysql -u root -e "source /path/to/portfolio/database/schema.sql"`

### 3. Configure
Edit `config/config.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_URL', 'http://localhost/portfolio');
```

### 4. Set Permissions
Ensure the `public/uploads/` directory is writable.

### 5. Access the Site
- **Portfolio:** `http://localhost/portfolio`
- **Admin Panel:** `http://localhost/portfolio/admin/login`

## 🔐 Default Admin Credentials

| Field | Value |
|-------|-------|
| Email | `admin@portfolio.com` |
| Password | `admin123` |

> ⚠️ **Change these after first login!**

## 📁 Project Structure

```
portfolio/
├── app/
│   ├── controllers/          # MVC Controllers
│   │   ├── Controller.php    # Base controller
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   ├── ProjectController.php
│   │   ├── SkillController.php
│   │   ├── ServiceController.php
│   │   ├── ExperienceController.php
│   │   ├── TestimonialController.php
│   │   ├── MessageController.php
│   │   └── SettingController.php
│   ├── models/               # MVC Models
│   │   ├── Model.php         # Base model
│   │   ├── User.php
│   │   ├── Project.php
│   │   ├── Skill.php
│   │   ├── Service.php
│   │   ├── Experience.php
│   │   ├── Testimonial.php
│   │   ├── Message.php
│   │   └── Setting.php
│   ├── views/                # MVC Views
│   │   ├── layouts/          # Layout templates
│   │   ├── home/             # Frontend views
│   │   ├── admin/            # Admin panel views
│   │   ├── auth/             # Login view
│   │   └── errors/           # Error pages
│   └── core/                 # Framework core
│       ├── App.php           # Application bootstrap
│       ├── Router.php        # URL Router
│       ├── Database.php      # PDO Database singleton
│       └── Session.php       # Session management
├── config/
│   └── config.php            # Application configuration
├── database/
│   └── schema.sql            # Database schema + seed data
├── public/
│   ├── css/                  # Stylesheets
│   ├── js/                   # JavaScript files
│   ├── uploads/              # User uploaded files
│   ├── index.php             # Application entry point
│   └── .htaccess             # URL rewriting
└── .htaccess                 # Root URL rewriting
```

## 🎨 Design Features

- **Dark Theme** with carefully curated color palette
- **Glassmorphism** effects with backdrop blur
- **Gradient Text** and button effects
- **Floating Cards** with smooth animations
- **Timeline Layout** for experience/education
- **Skill Progress Bars** with shimmer effect
- **Hover Micro-animations** on every interactive element
- **Toast Notifications** for user feedback
- **Custom Scrollbar** styling

## 📝 License

This project is open-source and available for personal use.
