# Freelancer Availability CMS

A modern, secure content management system for freelancers to manage their availability and connect with clients. Built with PHP and MySQL, this system provides a clean, responsive interface for both freelancers and clients.

## 🚀 Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+ / MariaDB 10.2+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Web Server:** Apache with mod_rewrite
- **Security:** bcrypt password hashing, CSRF protection, session management
- **Responsive Design:** CSS Grid, Flexbox, Mobile-first approach
- **Development Environment:** XAMPP, WAMP, or similar local development setup

## 📋 Project Overview

The Freelancer Availability CMS is designed to bridge the gap between freelancers and potential clients by providing a transparent availability scheduling system. Freelancers can manage their time slots, set availability status, and maintain professional profiles that clients can browse and evaluate.

This system eliminates the back-and-forth communication typically required to determine availability, making it easier for both parties to connect and schedule consultations or project work.

## ✨ Key Features

### Core Functionality
- **User Authentication System** - Secure registration, login, and session management
- **Availability Management** - Add, edit, and manage time slots with status tracking
- **Public Profiles** - Shareable availability pages for clients
- **Responsive Design** - Mobile-friendly interface that works on all devices
- **Real-time Updates** - Instant availability status changes
- **Search & Filtering** - Date-based availability filtering for clients

### Technical Features
- **Security First** - CSRF protection, password hashing, input sanitization
- **Database Optimization** - Efficient queries with proper indexing
- **Clean URLs** - SEO-friendly routing with .htaccess support
- **Cross-browser Compatibility** - Works on all modern browsers
- **Accessibility** - Screen reader friendly with proper ARIA labels

## 👥 User Roles

### Freelancers
- **Profile Management** - Create and maintain professional profiles
- **Availability Control** - Set available, busy, or tentative time slots
- **Client Visibility** - Control what clients see in public profiles
- **Dashboard Access** - Manage availability and view activity

### Clients
- **Browse Freelancers** - View all available freelancers
- **Check Availability** - See real-time availability schedules
- **Profile Review** - Evaluate freelancer skills and experience
- **Contact Information** - Access freelancer details for outreach

### Administrators
- **System Management** - Monitor user accounts and system health
- **Content Moderation** - Review and approve user content if needed
- **System Configuration** - Manage application settings and features

## 🏗️ Project Structure

```
freelancer-cms/
├── assets/                 # Static assets
│   ├── css/               # Stylesheets (style.css)
│   ├── js/                # JavaScript files (main.js)
│   └── images/            # Image assets
├── config/                 # Configuration files
│   ├── config.php         # Main application configuration
│   └── database.php       # Database connection settings
├── includes/               # PHP classes and libraries
│   ├── User.php           # User management and authentication
│   └── Availability.php   # Availability management system
├── public/                 # Public web files
│   ├── index.php          # Main public page
│   ├── login.php          # User authentication
│   ├── register.php       # User registration
│   ├── dashboard.php      # User dashboard
│   ├── availability.php   # Availability management
│   ├── profile.php        # Profile management
│   ├── logout.php         # Session termination
│   └── .htaccess          # URL rewriting rules
├── sql/                    # Database files
│   └── setup.sql          # Database structure and sample data
├── index.php               # Main entry point
└── README.md               # This file
```

## ⚙️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Apache web server with mod_rewrite enabled
- XAMPP, WAMP, or similar local development environment

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/freelancer-cms.git
   cd freelancer-cms
   ```

2. **Database Setup**
   - Create a new MySQL database named `freelancer_cms`
   - Import the database structure from `sql/setup.sql`
   - Update database credentials in `config/database.php` if needed

3. **Configuration**
   - Copy `config/config.example.php` to `config/config.php`
   - Update database credentials and application settings
   - Configure your web server document root

4. **Web Server Configuration**
   - Ensure `mod_rewrite` is enabled
   - The `.htaccess` file handles URL rewriting automatically
   - Point your web server to the project directory

5. **File Permissions**
   - Ensure `config/` directory is writable
   - Verify web server can access all project files

### Quick Start
1. Place the project in your web server's document root
2. Access via `http://localhost/freelancer-cms/`
3. The system automatically redirects to `public/index.php`
4. Register a new account or use test credentials

## 📖 Usage

### For Freelancers

1. **Registration & Setup**
   - Visit `/public/register.php` to create an account
   - Complete your profile with bio and skills
   - Set your initial availability schedule

2. **Managing Availability**
   - Access dashboard to view current availability
   - Add new time slots with status (available/busy/tentative)
   - Edit existing slots or mark them as unavailable
   - Add notes for specific time periods

3. **Profile Management**
   - Update personal information and bio
   - Control what clients see in your public profile
   - Monitor profile views and activity

### For Clients

1. **Browsing Freelancers**
   - Visit the main page to see all available freelancers
   - Use date filters to find availability in specific time periods
   - Review freelancer profiles and skills

2. **Checking Availability**
   - Click on individual freelancers to view detailed schedules
   - Filter by date ranges to find suitable time slots
   - Review availability status and notes

3. **Making Contact**
   - Use provided contact information to reach out
   - Reference specific availability slots in communications
   - Schedule consultations or project discussions

## 🎯 Intended Use

### Demo & Development
- **Learning Purposes** - Study PHP/MySQL application architecture
- **Development Testing** - Test web development concepts and practices
- **Portfolio Projects** - Showcase development skills and capabilities
- **Educational Use** - Teach web development and database concepts

### Personal & Small Business
- **Personal Branding** - Individual freelancers managing their availability
- **Small Teams** - Small groups of freelancers coordinating schedules
- **Consulting Services** - Professional service providers managing client bookings
- **Event Planning** - Coordinating availability for events or meetings

### Commercial Applications
- **Freelance Platforms** - Base system for larger freelance marketplaces
- **Consulting Firms** - Managing consultant availability and client bookings
- **Service Businesses** - Scheduling appointments and availability
- **Agency Management** - Coordinating team member availability

## 🔧 Troubleshooting

### Common Issues

1. **404 Errors**
   - Ensure `mod_rewrite` is enabled
   - Check `.htaccess` file permissions
   - Verify web server configuration

2. **Database Connection**
   - Verify database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Check database exists and user has permissions

3. **Session Issues**
   - Verify PHP session configuration
   - Check session directory permissions
   - Ensure proper session handling

4. **Asset Loading**
   - Check file paths and permissions
   - Verify web server can serve static files
   - Clear browser cache if needed

### Debug Mode
Enable debug mode in `config/config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📄 License

**License for RiverTheme**

[RiverTheme.com](https://RiverTheme.com) makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**Developed by RiverTheme** - Professional web development solutions for modern businesses.