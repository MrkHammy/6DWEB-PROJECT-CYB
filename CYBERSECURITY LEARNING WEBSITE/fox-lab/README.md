# 🦊 Fox Lab - Cybersecurity Education Platform

A comprehensive, fully functional cybersecurity education platform built with PHP, MySQL, and modern frontend technologies.

![Fox Lab](assets/img/logonav.png)

## 🚀 Features

### Core Features
- **Phishing Email Simulator** - Interactive phishing detection training with realistic email scenarios
- **Password Strength Tester** - Real-time password analysis with strength indicators and best practices
- **Online Code Compiler** - Browser-based code editor supporting Python, JavaScript, and Java
- **Cybersecurity Terminologies** - Interactive dictionary with definitions, key concepts, and related terms
- **Blog Platform** - Educational articles on cybersecurity topics
- **Partner Organizations** - Information about partner organizations (CSIA, CISCO, GDG)

### Design Features
- Modern **Glassmorphism** UI with gradient blue theme
- Fully **responsive** design (desktop, tablet, mobile)
- Clean and intuitive user interface
- Consistent visual language across all pages

## 🛠️ Tech Stack

- **Backend**: PHP 8.0+ (Native/Vanilla)
- **Database**: MySQL 5.7+ with PDO
- **Frontend**: HTML5, CSS3 (Flexbox/Grid), Vanilla JavaScript
- **Fonts**: Inter (Google Fonts)
- **Icons**: SVG (inline)

## 📁 Project Structure

```
fox-lab/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet (3000+ lines)
│   ├── js/
│   │   ├── main.js            # Global UI interactions
│   │   ├── password.js        # Password tester logic
│   │   ├── compiler.js        # Code editor functionality
│   │   └── phishing.js        # Phishing simulator logic
│   └── img/
│       └── logonav.png        # Logo image
├── includes/
│   ├── db.php                 # Database connection & helpers
│   ├── header.php             # Global header/navigation
│   └── footer.php             # Global footer
├── pages/
│   ├── home.php               # Landing page
│   ├── blog.php               # Blog listing
│   ├── organizations.php      # Partner organizations
│   ├── password-tester.php    # Password strength tester
│   ├── phishing-sim.php       # Phishing email simulator
│   ├── compiler.php           # Online code compiler
│   └── terminologies.php      # Cybersecurity dictionary
├── database.sql               # Database schema & sample data
├── index.php                  # Entry point (redirects to home)
└── README.md                  # This file
```

## 🔧 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Modern web browser

### Step 1: Clone/Download
Place the `fox-lab` folder in your web server's document root.

### Step 2: Database Setup
1. Create a MySQL database named `fox_lab`
2. Import the database schema:
```bash
mysql -u username -p fox_lab < database.sql
```

### Step 3: Configure Database Connection
Edit `includes/db.php` and update the database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'fox_lab');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Step 4: Access the Platform
Navigate to `http://localhost/fox-lab/` in your browser.

## 📊 Database Schema

| Table | Description |
|-------|-------------|
| `users` | User accounts and authentication |
| `blogs` | Blog posts and articles |
| `organizations` | Partner organization details |
| `terminologies` | Cybersecurity terms dictionary |
| `projects` | User code projects (compiler) |
| `phishing_emails` | Sample phishing emails for training |
| `user_sessions` | Training session progress |
| `security_tips` | Security tips for homepage |

## 🎨 Design System

### Color Palette
- **Primary Gradient**: `#0f2027` → `#203a43` → `#2c5364`
- **Accent Blue**: `#2563eb`
- **Success Green**: `#10b981`
- **Warning Amber**: `#f59e0b`
- **Error Red**: `#ef4444`

### Typography
- **Font Family**: Inter
- **Weights**: 300, 400, 500, 600, 700, 800

### Components
- Glassmorphism cards with backdrop blur
- Gradient buttons with hover effects
- Animated form inputs
- Toast notifications
- Progress indicators

## 📱 Responsive Breakpoints

| Breakpoint | Target |
|------------|--------|
| 1200px | Large tablets/small laptops |
| 1024px | Tablets |
| 768px | Small tablets/large phones |
| 480px | Mobile phones |

## 🔐 Security Features

- PDO prepared statements for SQL injection prevention
- XSS protection with `htmlspecialchars()`
- Session-based authentication
- Password hashing with `password_hash()`
- CSRF protection ready

## 📝 Pages Overview

### Home (`pages/home.php`)
- Hero section with CTA buttons
- Features grid showcasing platform capabilities
- Stats bar with key metrics
- Security tips section
- Partner organizations showcase

### Password Tester (`pages/password-tester.php`)
- Real-time password strength analysis
- Visual strength meter (5 levels)
- Password criteria checklist
- Breach/compromise check simulation
- Best practices guide

### Phishing Simulator (`pages/phishing-sim.php`)
- Realistic email simulations
- Identify phishing attempts
- Red flag detection training
- Scoring and feedback system
- Training vs. Test modes

### Code Compiler (`pages/compiler.php`)
- Multi-language support (Python, JS, Java)
- Syntax-highlighted editor
- Line numbers
- Simulated code execution
- Project management sidebar

### Terminologies (`pages/terminologies.php`)
- Alphabetical term listing
- Category filtering
- Search functionality
- Detailed definitions
- Related terms and resources

### Blog (`pages/blog.php`)
- Featured articles
- Category filtering
- Responsive grid layout
- Author information
- Read time estimates

### Organizations (`pages/organizations.php`)
- Partner showcase cards
- Organization benefits
- Feature highlights
- Call-to-action buttons

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📄 License

This project is for educational purposes. Feel free to use and modify as needed.

## 👥 Credits

- **Design**: Glassmorphism UI concept
- **Icons**: Custom SVG icons
- **Fonts**: Google Fonts (Inter)

---

Made with ❤️ for cybersecurity education
