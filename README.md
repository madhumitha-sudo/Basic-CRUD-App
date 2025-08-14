# Blog CRUD Application with User Authentication

A simple PHP-based web application that allows users to perform CRUD operations (Create, Read, Update, Delete) on blog posts with secure user authentication.

## Features

- **User Authentication**: Register, login, and logout functionality
- **CRUD Operations**: Create, read, update, and delete blog posts
- **Security**: Password hashing, SQL injection prevention, session management
- **Responsive Design**: Modern UI using Bootstrap 5
- **User Permissions**: Users can only edit/delete their own posts

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or XAMPP/WAMP/MAMP
- PDO extension enabled
- Session support enabled

## Installation

### 0. Clone the Repository

```bash
git clone https://github.com/yourusername/blog-crud-app.git
cd blog-crud-app
```

### 1. Database Setup

1. Create a MySQL database named `blog`
2. Import the database schema:
   ```bash
   mysql -u root -p blog < database.sql
   ```
   
   Or manually run the SQL commands in `database.sql`

### 2. Configuration

1. Copy the configuration template:
   ```bash
   cp includes/config.example.php includes/config.php
   ```

2. Open `includes/config.php` and update the database configuration:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'blog');
   define('DB_USER', 'root');        // Your MySQL username
   define('DB_PASS', '');            // Your MySQL password
   ```

3. Update the site URL if needed:
   ```php
   define('SITE_URL', 'http://localhost/task2');
   ```

### 3. Web Server Setup

#### Using XAMPP/WAMP/MAMP:
1. Place the project files in your web server's document root (e.g., `htdocs` for XAMPP)
2. Start Apache and MySQL services
3. Access the application at `http://localhost/task2`

#### Using Apache/Nginx:
1. Configure your web server to point to the project directory
2. Ensure PHP is properly configured
3. Access the application through your configured domain

## Project Structure

```
task2/
├── auth/                  # Authentication files
│   ├── login.php         # User login
│   ├── register.php      # User registration
│   └── logout.php        # User logout
├── posts/                # CRUD operations for posts
│   ├── create.php        # Create new post
│   ├── view.php          # View individual post
│   ├── edit.php          # Edit post
│   └── delete.php        # Delete post
├── includes/             # Core functionality
│   ├── config.php        # Configuration settings
│   ├── database.php      # Database connection class
│   └── functions.php     # Helper functions
├── assets/               # Static assets
│   └── css/
│       └── style.css     # Custom styles
├── database.sql          # Database schema
├── index.php             # Main page (post listing)
└── README.md             # This file
```

## Usage

### For Users:

1. **Registration**: Visit `/auth/register.php` to create a new account
2. **Login**: Visit `/auth/login.php` to log in to your account
3. **View Posts**: Browse all posts on the main page
4. **Create Posts**: Click "New Post" to create a blog post (requires login)
5. **Edit/Delete**: Use the buttons on your own posts to edit or delete them

### Default Test Account:

- Username: `admin`
- Password: `password`

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` and `password_verify()`
- **SQL Injection Prevention**: All database queries use prepared statements
- **Session Security**: Secure session configuration with CSRF protection
- **Input Validation**: Comprehensive validation for all user inputs
- **XSS Prevention**: Output is properly escaped using `htmlspecialchars()`

## Database Schema

### Users Table
- `id` (INT, Primary Key, Auto Increment)
- `username` (VARCHAR(50), Unique, Not Null)
- `password` (VARCHAR(255), Hashed, Not Null)
- `created_at` (TIMESTAMP, Default: CURRENT_TIMESTAMP)

### Posts Table
- `id` (INT, Primary Key, Auto Increment)
- `title` (VARCHAR(255), Not Null)
- `content` (TEXT, Not Null)
- `user_id` (INT, Foreign Key to users.id)
- `created_at` (TIMESTAMP, Default: CURRENT_TIMESTAMP)
- `updated_at` (TIMESTAMP, Default: CURRENT_TIMESTAMP, ON UPDATE)

## API Endpoints

The application uses traditional form-based interactions rather than REST APIs. All operations are performed through:

- **GET requests**: Display pages and forms
- **POST requests**: Process form submissions

## Error Handling

The application includes comprehensive error handling:
- Database connection errors
- Validation errors
- Authentication errors
- Permission errors
- General application errors

All errors are displayed to users in a user-friendly format.

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Performance Considerations

- Database queries are optimized with proper indexing
- Prepared statements are used for all database operations
- Session data is kept minimal
- Static assets are served efficiently

## Troubleshooting

### Common Issues:

1. **Database Connection Error**:
   - Verify MySQL is running
   - Check database credentials in `config.php`
   - Ensure the `blog` database exists

2. **Permission Denied**:
   - Check file permissions (should be 644 for files, 755 for directories)
   - Verify web server has read access to project files

3. **Session Issues**:
   - Ensure PHP sessions are enabled
   - Check session directory permissions
   - Verify session configuration in `config.php`

4. **404 Errors**:
   - Check web server configuration
   - Verify file paths are correct
   - Ensure URL rewriting is properly configured

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For support or questions, please create an issue in the project repository.

## Changelog

### Version 1.0.0
- Initial release
- Basic CRUD functionality
- User authentication
- Responsive design
- Security features
