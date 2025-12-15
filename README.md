# Football Agent Sierra Leone - Website

A comprehensive football management website for the Sierra Leone Premier League featuring match fixtures, ticket purchasing, player management, and user authentication.

## 🚀 Features

### Public Features
- **Homepage**: Latest news, match schedule preview, top goalscorers
- **Fixtures Page**: Complete list of all upcoming matches with team logos
- **Ticket Purchase**: Buy tickets for matches with multiple stand options and payment methods
- **About Page**: Agency history, achievements, and stadium information
- **Contact Page**: Contact form and office information

### User Authentication
- Role-based access (Admin, Agent, Player, Club Manager)
- Secure login and registration
- Role-specific dashboards

### Admin Features
- User management
- Club management
- Message management
- Player approvals

### Agent Features
- Add and manage players
- View player profiles

### Club Manager Features
- Browse player database
- View player profiles

## 📋 Prerequisites

- **XAMPP** (Apache + MySQL)
- **PHP 8+**
- **MySQL Database**

## 🛠️ Installation & Setup

### 1. Install XAMPP
Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)

### 2. Setup Project
1. Copy the `football_website` folder to your XAMPP `htdocs` directory:
   ```
   /Applications/XAMPP/xamppfiles/htdocs/football_website
   ```

2. Start Apache and MySQL in XAMPP Control Panel

### 3. Database Setup
1. **Create Database** (if not exists):
   - Visit: `http://localhost/football_website/connect.php`
   - This creates the `football_agent_db` database

2. **Create Tables**:
   - Visit: `http://localhost/football_website/dbTable.php`
   - This creates the initial `users` and `messages` tables

3. **Setup Schema**:
   - Visit: `http://localhost/football_website/admin/setup_schema.php`
   - This creates `clubs`, `players`, `fixtures`, and `tickets` tables

4. **Populate Sample Fixtures**:
   - Visit: `http://localhost/football_website/populate_fixtures.php`
   - This adds sample match fixtures to the database

### 4. Access the Website
- **Homepage**: `http://localhost/football_website/index.php`
- **Fixtures**: `http://localhost/football_website/fixtures.php`
- **About**: `http://localhost/football_website/about.php`
- **Contact**: `http://localhost/football_website/contact.php`

## 📁 Project Structure

```
football_website/
├── index.php              # Homepage with news, matches, players
├── fixtures.php           # Full fixtures page with ticket purchase
├── about.php              # About page with agency info
├── contact.php            # Contact page with form
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout handler
├── purchase_ticket.php    # Ticket purchase API endpoint
├── populate_fixtures.php  # Script to add sample fixtures
├── send.php               # Contact form handler
├── dbconnect.php          # Database connection
├── dbTable.php            # Initial table creation
├── connect.php            # Database creation
├── styles.css             # Main stylesheet
├── script.js              # JavaScript functionality
├── images/                # Website images (hero, stadium, etc.)
├── logos/                  # Team logos (17 teams)
├── admin/                  # Admin dashboard and management
│   ├── dashboard.php
│   ├── users.php
│   ├── messages.php
│   ├── clubs.php
│   └── setup_schema.php
├── agent/                  # Agent dashboard
│   ├── dashboard.php
│   ├── add_player.php
│   └── my_players.php
├── manager/                # Club manager dashboard
│   ├── dashboard.php
│   └── players.php
├── player/                 # Player dashboard
│   ├── dashboard.php
│   └── profile.php
└── includes/               # Shared components
    ├── header.php
    ├── footer.php
    └── auth.php
```

## 🗄️ Database Schema

### Tables

1. **users**: User accounts (admin, agent, player, club manager)
2. **players**: Player profiles and information
3. **clubs**: Football club information
4. **messages**: Contact form submissions
5. **fixtures**: Match fixtures and schedules
6. **tickets**: Ticket purchases and receipts

See `DATABASE_SCHEMA.md` for complete schema documentation.

## 🎫 Ticket Purchase System

### Features
- **Stand Options**:
  - Open Stand: Le 50,000
  - Covered Stand: Le 75,000
  - Presidential Stand: Le 150,000

- **Payment Methods**:
  - Afrimoney
  - Orange Money
  - QMoney

- **Receipt Generation**: Downloadable/printable receipts with unique reference numbers

### How to Purchase
1. Navigate to Fixtures page
2. Click "Buy Tickets" on any match
3. Fill in customer details
4. Select payment method and stand
5. Complete purchase
6. Download/print receipt

## 👥 User Roles

### Admin
- Manage all users
- Approve agents and players
- Manage clubs
- View messages

### Agent
- Add and manage players
- View player profiles
- Manage player information

### Player
- View own profile
- Update profile information

### Club Manager
- Browse player database
- View player profiles
- Contact players/agents

## 🎨 Design Features

- **Modern Dark Theme**: Sierra Leone flag colors (Blue #1D7ED8, Green #2EBB4E)
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Team Logos**: 17 team logos displayed in circular containers
- **Smooth Animations**: Scroll animations and transitions
- **Card-based Layout**: Modern card design throughout

## 📝 Key Files

- **fixtures.php**: Main fixtures page with all matches
- **purchase_ticket.php**: Handles ticket purchase requests
- **populate_fixtures.php**: Adds sample fixtures to database
- **admin/setup_schema.php**: Creates database tables

## 🔧 Configuration

### Database Connection
Edit `dbconnect.php` if your database credentials differ:
```php
$serverName = "localhost";
$userName = "root";
$pass = "";
$dbName = "football_agent_db";
```

### Image Paths
- **Logos**: `/football_website/logos/`
- **Images**: `/football_website/images/`

## 📚 Documentation

- **WEBSITE_GUIDE.md**: Complete walkthrough of all features
- **DATABASE_SCHEMA.md**: Detailed database documentation
- **DATABASE_SUMMARY.md**: Quick database reference

## 🐛 Troubleshooting

### Fixtures Not Showing
- Run `populate_fixtures.php` again
- Check database connection in `dbconnect.php`
- Verify `fixtures` table exists

### Logos Not Displaying
- Verify logo files exist in `/football_website/logos/`
- Check file permissions
- Ensure team names match logo mapping in `fixtures.php`

### Ticket Purchase Fails
- Verify `tickets` table exists
- Check `purchase_ticket.php` file permissions
- Review PHP error logs

## 👨‍💻 Development

### Adding New Fixtures
1. Insert directly into `fixtures` table, OR
2. Add to `populate_fixtures.php` array and run script

### Adding Team Logos
1. Add logo file to `/football_website/logos/`
2. Update logo mapping in `fixtures.php` and `index.php`

## 📧 Contact

For questions or issues, use the contact form on the website.

## 📄 License

This project is for educational purposes.

---

**Note**: Make sure to run all setup scripts in order:
1. `connect.php` → Creates database
2. `dbTable.php` → Creates initial tables
3. `admin/setup_schema.php` → Creates additional tables
4. `populate_fixtures.php` → Adds sample data
