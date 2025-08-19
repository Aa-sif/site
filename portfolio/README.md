# Asiful Islam - Portfolio Website

A modern, responsive portfolio website built with HTML, CSS, JavaScript, and PHP backend. Features a stunning design with glassmorphism effects, smooth animations, and a complete admin panel for managing contact form submissions.

## 🌟 Features

### Frontend
- **Modern Design**: Glassmorphism effects with stunning gradients
- **Responsive Layout**: Mobile-first design that works on all devices
- **Smooth Animations**: CSS animations and transitions for enhanced UX
- **Interactive Elements**: Hover effects, scroll animations, and dynamic content
- **Contact Form**: Professional contact form with validation and AJAX submission

### Backend
- **PHP Backend**: Robust server-side processing
- **MySQL Database**: Secure data storage for contact messages
- **Admin Panel**: Complete dashboard for managing submissions
- **Security Features**: Input validation, SQL injection prevention, XSS protection
- **Email Notifications**: Optional email alerts for new messages

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or local development environment (XAMPP, WAMP, etc.)

### Installation

1. **Clone or Download** the project files to your web server directory

2. **Database Setup**
   ```bash
   # Navigate to your project directory
   cd /path/to/portfolio
   
   # Run the database setup script in your browser
   # Visit: http://your-domain/setup_database.php
   ```

3. **Configure Database** (if needed)
   - Edit `config/database.php` with your database credentials
   - Default settings work with XAMPP/WAMP local installations

4. **Test the Website**
   - Visit your main portfolio page
   - Test the contact form
   - Access admin panel at `/admin/login.php`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `admin123`
- **⚠️ IMPORTANT**: Change these credentials after first login!

## 📁 Project Structure

```
portfolio/
├── index.html              # Main portfolio page
├── about.html              # About page
├── works.html              # Portfolio works page
├── contact.html            # Contact page with form
├── styles.css              # Main stylesheet
├── additional-styles.css   # Additional styles
├── script.js               # Frontend JavaScript
├── images/                 # Image assets
├── config/
│   └── database.php        # Database configuration
├── admin/                  # Admin panel
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── logout.php          # Logout script
│   ├── update_status.php   # Status update API
│   ├── admin-styles.css    # Admin panel styles
│   └── admin-script.js     # Admin panel JavaScript
├── process_contact.php     # Contact form processor
├── setup_database.php      # Database setup script
└── README.md               # This file
```

## 🛠️ Backend Features

### Contact Form Processing
- **Input Validation**: Server-side validation for all form fields
- **Security**: Protection against SQL injection and XSS attacks
- **Database Storage**: All messages stored securely in MySQL
- **AJAX Submission**: Smooth form submission without page reload
- **Response Handling**: Success/error messages with user feedback

### Admin Panel
- **Dashboard**: Overview of message statistics
- **Message Management**: View, read, and manage all submissions
- **Status Tracking**: Mark messages as new, read, or replied
- **Responsive Design**: Works on desktop and mobile devices
- **Secure Access**: Session-based authentication

### Database Schema
- **Messages Table**: Stores all contact form submissions
- **Admin Users**: Secure admin authentication
- **Status Tracking**: Message workflow management
- **Audit Trail**: IP addresses and timestamps for security

## 🔧 Configuration

### Database Settings
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');     // Database host
define('DB_NAME', 'portfolio_db');  // Database name
define('DB_USER', 'root');         // Database username
define('DB_PASS', '');             // Database password
```

### Email Settings
To enable email notifications, uncomment and configure in `process_contact.php`:
```php
// Uncomment and configure your mail server
mail($to, $email_subject, $email_body, $headers);
```

## 🚀 Deployment

### Local Development
1. Use XAMPP, WAMP, or similar local server
2. Place files in `htdocs` or `www` directory
3. Start Apache and MySQL services
4. Access via `http://localhost/portfolio`

### Production Server
1. Upload files to your web hosting
2. Create MySQL database on your hosting
3. Update database credentials in `config/database.php`
4. Set proper file permissions
5. Delete `setup_database.php` for security

### Security Considerations
- Change default admin credentials
- Use strong passwords
- Keep PHP and MySQL updated
- Enable HTTPS in production
- Regular database backups

## 📱 Responsive Design

The website is fully responsive and optimized for:
- **Desktop**: Full-featured experience with sidebar navigation
- **Tablet**: Adaptive layout with touch-friendly elements
- **Mobile**: Mobile-first design with collapsible navigation

## 🎨 Customization

### Colors and Themes
Edit CSS variables in `styles.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #8b5cf6;
    --accent-color: #06b6d4;
    /* ... more variables */
}
```

### Content Updates
- **Personal Info**: Update details in HTML files
- **Images**: Replace images in `images/` folder
- **Projects**: Modify `works.html` with your projects
- **Skills**: Update skills and services sections

## 🔍 Troubleshooting

### Common Issues

**Database Connection Error**
- Check MySQL service is running
- Verify database credentials
- Ensure database exists

**Contact Form Not Working**
- Check PHP error logs
- Verify file permissions
- Test database connection

**Admin Panel Access Issues**
- Clear browser cookies
- Check session configuration
- Verify admin user exists in database

### Debug Mode
Enable error reporting in PHP for development:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📞 Support

For technical support or questions:
- **Email**: asifulislam7777@gmail.com
- **GitHub**: [Your GitHub Profile]
- **Portfolio**: [Your Portfolio URL]

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- Modern CSS techniques and animations
- PHP community for best practices

---

**Built with ❤️ by Asiful Islam**

*Last updated: January 2025*
