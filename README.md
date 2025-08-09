# GitHub Profile Visualizer

A modern web application that allows users to search and visualize GitHub profiles with detailed information, repositories, and statistics. Built with HTML, CSS (Tailwind), JavaScript, PHP, and MySQL.

## Features

- 🔍 **GitHub Profile Search** - Search any GitHub username and get detailed profile information
- 👤 **User Authentication** - Login and signup system with secure password hashing
- 📊 **Profile Visualization** - Display user avatar, bio, repositories, followers, and statistics
- 📈 **Recent Search History** - Store and display recent searches (local storage + database)
- 🎨 **Modern UI** - Beautiful, responsive design using Tailwind CSS
- 📱 **Mobile Responsive** - Works perfectly on all devices
- 🔒 **Secure Backend** - PHP with MySQL database and proper security measures

## Screenshots

The application features:
- Landing page with hero section
- Search functionality with real-time GitHub API integration
- Profile display with avatar, stats, repositories, and followers
- Recent searches section
- Login/Signup modals
- Responsive design for all screen sizes

## Prerequisites

Before running this application, make sure you have:

1. **XAMPP** (or similar local server stack)
   - Download from: https://www.apachefriends.org/
   - Includes Apache, MySQL, and PHP

2. **Web Browser** (Chrome, Firefox, Safari, Edge)

## Installation & Setup

### Step 1: Install XAMPP
1. Download and install XAMPP for your operating system
2. Start XAMPP Control Panel
3. Start Apache and MySQL services

### Step 2: Setup Project
1. Navigate to your XAMPP installation directory:
   - **Windows**: `C:\xampp\htdocs\`
   - **macOS**: `/Applications/XAMPP/htdocs/`
   - **Linux**: `/opt/lampp/htdocs/`

2. Clone or copy this project to the htdocs folder:
   ```bash
   # If using git
   git clone <repository-url> github-visualizer
   
   # Or simply copy the project files to htdocs/github-visualizer/
   ```

### Step 3: Database Setup
1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Create a new database (optional - the app will create it automatically)
3. The application will automatically create the required tables on first run

### Step 4: Configuration (Optional)
If you need to modify database settings, edit `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'github_visualizer');
```

### Step 5: Run the Application
1. Open your web browser
2. Navigate to: `http://localhost/github-visualizer/`
3. The application should now be running!

## Project Structure

```
github-visualizer/
├── index.html              # Main landing page
├── js/
│   └── main.js            # Frontend JavaScript
├── api/
│   ├── config.php         # Database configuration
│   ├── auth.php           # Authentication API
│   └── search_history.php # Search history API
├── README.md              # This file
└── .gitignore            # Git ignore file
```

## Database Schema

### Users Table
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `name` (VARCHAR(255))
- `email` (VARCHAR(255), UNIQUE)
- `password` (VARCHAR(255), HASHED)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

### Search History Table
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `user_id` (INT, FOREIGN KEY)
- `github_username` (VARCHAR(255))
- `profile_data` (JSON)
- `searched_at` (TIMESTAMP)

## API Endpoints

### Authentication
- `POST /api/auth.php` - Login and Signup
  - Action: `login` or `signup`
  - Parameters: `email`, `password`, `name` (for signup)

### Search History
- `POST /api/search_history.php` - Save search
- `GET /api/search_history.php?user_id=X` - Get user's search history

## Features in Detail

### 1. GitHub Profile Search
- Real-time search using GitHub's public API
- Displays user avatar, name, bio, location
- Shows repository count, followers, following
- Lists recent repositories with stars and forks
- Shows recent followers

### 2. User Authentication
- Secure password hashing with PHP's `password_hash()`
- Email validation and duplicate checking
- Session management
- Login/Signup modals with form validation

### 3. Recent Searches
- Stores searches in browser's localStorage
- Also saves to database for logged-in users
- Clickable recent searches for quick access
- Displays search timestamps

### 4. Responsive Design
- Mobile-first approach with Tailwind CSS
- Beautiful gradient backgrounds
- Smooth animations and transitions
- Modern card-based layout

## Troubleshooting

### Common Issues

1. **Apache/MySQL not starting**
   - Check if ports 80 and 3306 are free
   - Restart XAMPP as administrator
   - Check XAMPP error logs

2. **Database connection failed**
   - Ensure MySQL is running in XAMPP
   - Check database credentials in `api/config.php`
   - Verify database exists

3. **GitHub API rate limit**
   - GitHub API has rate limits for unauthenticated requests
   - The app will show an error message if limit is exceeded
   - Wait a few minutes and try again

4. **CORS errors**
   - The API includes CORS headers for cross-origin requests
   - If you're still getting CORS errors, check your browser console

### Error Messages

- **"User not found"** - GitHub username doesn't exist
- **"API limit exceeded"** - GitHub API rate limit reached
- **"Database error"** - Check MySQL connection and permissions
- **"Invalid email format"** - Email validation failed

## Security Features

- Password hashing with `password_hash()`
- SQL injection prevention with prepared statements
- Input validation and sanitization
- CORS headers for API security
- Email format validation

## Browser Compatibility

- ✅ Chrome (recommended)
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ❌ Internet Explorer (not supported)

## Performance

- Fast loading with CDN resources (Tailwind CSS, Font Awesome)
- Optimized API calls with Promise.all()
- Efficient database queries with proper indexing
- Responsive images and lazy loading

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

If you encounter any issues:
1. Check the troubleshooting section above
2. Verify all prerequisites are installed
3. Check browser console for JavaScript errors
4. Check XAMPP error logs for PHP/MySQL issues

## Future Enhancements

- [ ] GitHub OAuth integration
- [ ] Advanced profile analytics
- [ ] Repository language statistics
- [ ] User activity graphs
- [ ] Export profile data
- [ ] Dark mode toggle
- [ ] Multi-language support

---

**Happy coding! 🚀**
