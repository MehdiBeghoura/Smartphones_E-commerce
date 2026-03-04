# PhonePortal - Smartphone E-commerce Website

PhonePortal is a web-based e-commerce platform dedicated to smartphones. It allows users to browse, search, and purchase the latest smartphones from top brands. The project also features an administrative panel for managing products, orders, and users.

## 🚀 Features

### Customer Features
- **Product Browsing:** Explore a wide range of smartphones with detailed specifications.
- **Search & Filter:** Find devices by keywords, brand, or price range.
- **Shopping Cart:** Add products to a cart, update quantities, and manage items before checkout.
- **User Authentication:** Secure login and registration for customers.
- **Order Management:** View order history and status (pending, completed, cancelled).
- **Profile Management:** Update user profile details.

### Administrative Features
- **Dashboard:** Overview of store statistics.
- **Product Management:** Add, edit, and delete smartphone listings.
- **Order Management:** View and process customer orders.
- **User Management:** View and manage registered users.

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Icons:** Font Awesome

## ⚙️ Setup Instructions

### Prerequisites
- A local web server (e.g., XAMPP, WAMP, or MAMP).
- PHP 7.4 or higher.
- MySQL database.

### Installation
1. **Clone the Repository:**
   ```bash
   git clone <your-repository-url>
   ```
2. **Database Configuration:**
   - Open your MySQL management tool (e.g., phpMyAdmin).
   - Create a new database named `smartphones_db`.
   - Import the SQL files from the `database/` folder in the following order:
     1. `Tables.sql`
     2. `Procedures.sql`
     3. `Triggers.sql`
3. **Configure the Project:**
   - Edit `includes/config.php` if your database credentials (username/password) differ from the default (`root` and empty password).
4. **Run the Project:**
   - Move the project folder to your web server's root directory (e.g., `htdocs` for XAMPP).
   - Access the project in your browser at `http://localhost/Smartphones_E-commerce`.

## 🛡️ Database Schema
The database consists of the following tables:
- `smartphones`: Stores product details.
- `users`: Manages customer and admin accounts.
- `orders`: Tracks customer purchases.
- `order_details`: Stores individual items within each order.
- `cancelled_orders`: Logs cancelled order information.
- `cart`: Manages temporary shopping cart items.

## 🤝 Contributing
Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License
This project is open-source and available under the [MIT License](LICENSE).
