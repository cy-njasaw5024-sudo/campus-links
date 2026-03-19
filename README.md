# 🎓 Campus Links - Student Social Platform

A complete PHP/MySQL web application for students to create accounts, build profiles, and chat in real-time.

![Campus Links](https://img.shields.io/badge/Status-Ready-green) ![PHP](https://img.shields.io/badge/PHP-7.4+-blue) ![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)

## ✨ Features

- 🔐 **Secure Authentication** - User registration and login with bcrypt password hashing
- 👤 **Profile Management** - Create and edit profiles with avatars, bio, and major
- 💬 **Real-time Chat** - Campus-wide messaging system
- 👥 **Student Directory** - Browse and connect with other students
- 📱 **Responsive Design** - Works perfectly on desktop and mobile
- 🎨 **Modern UI** - Clean, professional interface

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB database
- Web server (Apache/Nginx) or PHP built-in server

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/campus-links.git
   cd campus-links
   ```

2. **Set up the database**
   ```sql
   CREATE DATABASE campus_links;
   -- Import database.sql file
   ```

3. **Configure database connection**
   - Edit `config.php` with your database credentials

4. **Set up file permissions**
   ```bash
   mkdir uploads
   chmod 755 uploads
   ```

5. **Start the server**
   ```bash
   php -S localhost:8000
   ```

6. **Access the application**
   - Open http://localhost:8000 in your browser
   - Click "Join Campus Links" to create your account

## 📁 Project Structure

```
campus-links/
├── index.html              # Landing page
├── login.html              # Login page
├── register.html           # Registration page
├── dashboard.html          # Main dashboard
├── profile.html            # Profile management
├── chat.html               # Chat interface
│
├── auth.php                # Authentication API
├── profile.php             # Profile management API
├── chat.php                # Chat functionality API
├── config.php              # Database configuration
├── database.sql            # Database schema
│
├── css/
│   └── style.css           # Main stylesheet
│
├── js/
│   ├── auth.js             # Authentication utilities
│   ├── dashboard.js        # Dashboard functionality
│   ├── profile.js          # Profile page logic
│   └── chat.js             # Chat system
│
└── uploads/                # Avatar storage (auto-created)
```

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Security**: bcrypt, prepared statements, session management

## 🔒 Security Features

- Password hashing with bcrypt
- SQL injection prevention via prepared statements
- XSS protection with HTML escaping
- Session-based authentication
- File upload validation

## 📱 Screenshots

### Landing Page
Beautiful welcome page with feature highlights and clear call-to-actions.

### Dashboard
Student directory and quick access to all features.

### Profile Management
Complete profile editing with avatar upload and live preview.

### Real-time Chat
Campus-wide messaging system with instant updates.

## 🌐 Hosting & Deployment

### Recommended Hosts
- **Bluehost** - $2.95/month, perfect for beginners
- **Hostinger** - $2.69/month, great performance
- **DigitalOcean** - $6/month, full control
- **SiteGround** - Premium hosting with excellent support

### Deployment Steps
1. Upload all files to your web host
2. Create MySQL database
3. Import `database.sql`
4. Update `config.php` with database credentials
5. Set proper permissions on `uploads/` folder
6. Access your live site!

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the MIT License.

## 🙏 Acknowledgments

- Built for students, by students
- Inspired by modern social platforms
- Designed with accessibility in mind

## 📞 Support

Need help? Check the `SETUP_GUIDE.md` file for detailed installation instructions.

---

**Happy connecting!** 🎓✨

*Built with ❤️ for the student community*