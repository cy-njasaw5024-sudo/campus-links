# Campus Links - Student Social Platform

A fully functioning PHP-based web application that allows students to create accounts, build profiles, and chat with each other in real-time.

## 🎯 Features

- **User Authentication**
  - Secure registration and login
  - Password hashing with bcrypt
  - Session management

- **User Profiles**
  - Create and edit profiles
  - Display name, bio, major, and interests
  - Avatar upload functionality
  - View other students' profiles

- **Real-time Chat**
  - Campus-wide chat room
  - Send and receive messages
  - See other students' messages with timestamps
  - Automatic message polling

- **Student Directory**
  - Browse all registered students
  - View student profiles and information
  - Connect with other campus members

## 📋 Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache, Nginx, or PHP Built-in Server

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher with MySQLi extension
- MySQL/MariaDB Server
- Web server (Apache/Nginx) or use PHP's built-in server

### Installation

1. **Create Database**
   ```sql
   CREATE DATABASE campus_links;
   USE campus_links;
   ```

2. **Run Database Schema**
   - Execute the `database.sql` file in your MySQL client

3. **Configure Database Connection**
   - Edit `config.php`
   - Update DB_HOST, DB_USER, DB_PASS, and DB_NAME

4. **Place Files in Web Root**
   - Copy all files to your web server directory

5. **Start Server**
   ```bash
   php -S localhost:8000
   ```

6. **Access Application**
   - Open http://localhost:8000 in your browser

## 📁 File Structure

```
campus-links/
├── index.html              # Setup & installation guide
├── login.html              # Login page
├── register.html           # Registration page
├── dashboard.html          # Main dashboard
├── profile.html            # User profile management
├── chat.html               # Campus chat room
│
├── config.php              # Database configuration
├── auth.php                # Authentication endpoints
├── profile.php             # Profile management endpoints
├── chat.php                # Chat functionality endpoints
├── database.sql            # Database schema
│
├── css/
│   └── style.css           # Main stylesheet (responsive)
│
├── js/
│   ├── auth.js             # Authentication utilities
│   ├── dashboard.js        # Dashboard functionality
│   ├── profile.js          # Profile page logic
│   └── chat.js             # Chat page logic
│
└── uploads/                # Avatar uploads directory (auto-created)
```

## 🔐 Security Features

- Password hashing using PHP's `password_hash()` (bcrypt)
- SQL prepared statements to prevent injection
- Session-based authentication
- HTML escaping for XSS prevention
- CSRF protection through sessions

## 💬 How to Use

### Registration
1. Click "Sign up" on the login page
2. Enter your details (full name, username, email, password)
3. Submit the form

### Login
1. Enter your username/email and password
2. Click "Login"

### Profile
1. Go to Profile section
2. Update your display name, major, and bio
3. Upload an avatar (JPG, PNG, GIF - max 2MB)
4. Click "Save Profile"

### Chat
1. Go to Chat section
2. Type your message in the input field
3. Click "Send"
4. Messages update automatically

### Find Students
1. Go to Dashboard
2. Click "View All Students"
3. Browse student profiles

## 🎨 Customization

- Edit `css/style.css` to change colors and styling
- Modify `config.php` for different database configurations
- Update PHP files to add more features

## 📝 Database Schema

### Users Table
```sql
- id: Primary key
- username: Unique username
- email: Unique email address
- password_hash: Hashed password
- display_name: User's display name
- bio: User biography
- major: Field of study
- avatar_url: Path to avatar image
- created_at: Account creation timestamp
```

### Messages Table
```sql
- id: Primary key
- user_id: Foreign key to users
- message: Message content
- created_at: Message timestamp
```

## 🐛 Troubleshooting

**Database Connection Error**
- Verify MySQL is running
- Check config.php settings
- Ensure database exists

**File Upload Issues**
- Create `uploads/` directory with write permissions
- Check file size limits
- Verify allowed file types

**Session Issues**
- Clear browser cookies
- Restart PHP server
- Check session storage directory permissions

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop browsers (1920px+)
- Tablets (768px - 1024px)
- Mobile phones (320px - 767px)

## 🚀 Future Enhancements

- WebSocket support for real-time chat (Socket.io)
- Private messaging between users
- User profiles with connections/friends
- Search functionality
- Notifications system
- Image gallery in profiles
- User blocking
- Message history archiving

## 📄 License

This project is open source and available for educational purposes.

## 💡 Tips

- Regularly backup your database
- Use strong passwords
- Test on multiple browsers
- Monitor uploads folder size
- Keep PHP and MySQL updated

---

**Happy connecting!** 🎓

For questions or issues, refer to the setup guide in `index.html` or check the code comments.
