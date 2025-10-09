-- MindCanvas Blog System Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS mindcanvas_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mindcanvas_blog;

-- Users Table
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts Table
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    author_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_author (author_id),
    INDEX idx_created (created_at),
    FULLTEXT INDEX idx_search (title, content)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
-- Password hash generated with: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@mindcanvas.com', 'admin'),
('editor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor@mindcanvas.com', 'editor');

-- Insert sample posts
INSERT INTO posts (title, slug, content, excerpt, featured_image, author_id, status, created_at) VALUES
('Welcome to MindCanvas', 'welcome-to-mindcanvas',
'Welcome to MindCanvas, your creative blogging platform! This is a sample post to demonstrate the features of our blog system.

With MindCanvas, you can:
- Create and publish blog posts
- Manage your content easily
- Search through your posts
- Organize your thoughts and ideas
- Customize your blog appearance

Our platform is built with modern web technologies and follows best practices for security and performance. Whether you''re a beginner or an experienced blogger, MindCanvas provides all the tools you need to share your ideas with the world.

Start creating amazing content today!',
'Discover the features of MindCanvas, your new creative blogging platform. Learn how to get started and make the most of our powerful tools.',
'',
1, 'published', NOW()),

('Getting Started with PHP', 'getting-started-with-php',
'PHP is a powerful server-side scripting language that is especially suited for web development. In this post, we''ll explore the basics of PHP and how to get started.

PHP stands for PHP: Hypertext Preprocessor. It is widely used for creating dynamic web pages and applications. From simple websites to complex web applications, PHP powers a significant portion of the web.

Key features of PHP include:
- Easy to learn and use
- Open source and free
- Cross-platform compatibility
- Excellent database integration
- Large community support
- Rich set of built-in functions

Whether you''re building a blog, e-commerce site, or web application, PHP provides the flexibility and power you need.

Let''s dive into PHP programming!',
'Learn the basics of PHP programming and web development. Perfect for beginners looking to start their journey in backend development.',
'',
1, 'published', DATE_SUB(NOW(), INTERVAL 2 DAY)),

('Building a Blog System', 'building-a-blog-system',
'Creating a blog system from scratch is a great way to learn web development. In this comprehensive tutorial series, we''ll build a complete blog system using PHP and MySQL.

We''ll cover everything you need to know:
- Database design and normalization
- User authentication and sessions
- CRUD operations (Create, Read, Update, Delete)
- Security best practices
- Frontend design with HTML and CSS
- JavaScript for interactivity

This project will give you hands-on experience with real-world web development concepts. You''ll learn how to structure your code, handle user input, and create a secure, functional web application.

By the end of this series, you''ll have a fully functional blog system that you can customize and extend.

Stay tuned for more updates!',
'A comprehensive guide to building your own blog system with PHP and MySQL. Follow along and create your own blogging platform.',
'',
1, 'published', DATE_SUB(NOW(), INTERVAL 5 DAY)),

('Web Development Best Practices', 'web-development-best-practices',
'Following best practices in web development ensures your applications are secure, maintainable, and scalable.

Some key practices include:
- Writing clean, readable code
- Using version control (Git)
- Implementing security measures
- Testing your code thoroughly
- Optimizing performance
- Following coding standards
- Documenting your code
- Using design patterns

Security should always be a top priority. Always validate and sanitize user input, use prepared statements for database queries, and keep your dependencies up to date.

Performance matters too. Optimize your database queries, use caching where appropriate, and minimize HTTP requests.

Always keep learning and improving your skills!',
'Essential best practices every web developer should follow to create secure, efficient, and maintainable applications.',
'',
1, 'draft', DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Introduction to MySQL', 'introduction-to-mysql',
'MySQL is one of the most popular database management systems in the world. It''s used by millions of websites and applications, from small personal blogs to large enterprise systems.

In this post, we''ll explore:
- What is MySQL and why use it?
- Basic SQL commands
- Database design principles
- Working with tables and relationships
- Indexing for performance
- Backup and recovery

MySQL is a relational database management system (RDBMS) that uses Structured Query Language (SQL). It''s known for its reliability, ease of use, and excellent performance.

Whether you''re building a simple website or a complex application, understanding database management is crucial.

Let''s get started with MySQL!',
'Learn about MySQL, the world''s most popular open-source database. A beginner-friendly introduction to database management.',
'',
1, 'published', DATE_SUB(NOW(), INTERVAL 7 DAY)),

('Responsive Web Design Tips', 'responsive-web-design-tips',
'In today''s mobile-first world, responsive web design is essential. Your website needs to look great and function perfectly on all devices.

Key principles of responsive design:
- Flexible grid layouts
- Responsive images
- Media queries
- Mobile-first approach
- Touch-friendly interfaces
- Performance optimization

Use CSS frameworks like Bootstrap or create your own responsive grid system. Always test your designs on multiple devices and screen sizes.

Remember: responsive design is not just about making things fit on smaller screens, it''s about creating the best user experience for each device.

Happy designing!',
'Master the art of responsive web design and create websites that look amazing on any device.',
'',
1, 'published', DATE_SUB(NOW(), INTERVAL 10 DAY));
