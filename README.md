# MealKits - Meal Kit Delivery Service 🍽️

<p align="center">
<img src="https://img.shields.io/badge/Laravel-11-red?style=for-the-badge&logo=laravel" alt="Laravel">
<img src="https://img.shields.io/badge/PHP-8.4-blue?style=for-the-badge&logo=php" alt="PHP">
<img src="https://img.shields.io/badge/MongoDB-Database-green?style=for-the-badge&logo=mongodb" alt="MongoDB">
</p>

## About This Project 📚

MealKits is a complete meal kit delivery website built with Laravel and MongoDB. This application features:

- **Full-Stack Web Development** with Laravel MVC architecture
- **Database Design** and relationships using MySQL
- **User Authentication** and authorization systems
- **CRUD Operations** for managing data
- **API Integration** with external services
- **Responsive Web Design** with Tailwind CSS

## Features Implemented ✨

- ✅ **User Authentication** - Registration, login, logout with Laravel Jetstream
- ✅ **Meal Browsing** - Dynamic meal display from MySQL database
- ✅ **Shopping Cart** - Add, update, remove items with AJAX
- ✅ **Order Management** - Complete checkout process with address collection
- ✅ **Admin Panel** - User, meal, and order management (only for admin users)
- ✅ **API Integration** - Random recipes from TheMealDB API
- ✅ **Responsive Design** - Works on mobile, tablet, and desktop
- ✅ **Form Validation** - Server-side validation for all forms
- ✅ **Database Relationships** - Proper foreign keys and constraints

## Technologies Used 💻

- **Backend**: Laravel 11.x, PHP 8.4
- **Database**: MongoDB with Laravel MongoDB package
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Authentication**: Laravel Jetstream with Fortify
- **Build Tools**: Vite, NPM
- **Version Control**: Git

## Database Structure 🗄️

**MongoDB Collections:**

```
users: { _id, name, email, password, is_admin, created_at, updated_at }
meals: { _id, name, description, price, image, created_at, updated_at }
carts: { _id, user_id, meal_id, quantity, created_at, updated_at }
orders: { _id, user_id, total_amount, status, address, phone, city, district, created_at, updated_at }
order_items: { _id, order_id, meal_id, quantity, price, created_at, updated_at }
```

## How to Run This Project 🚀

1. **Clone the repository**
   ```bash
   git clone [repository-url]
   cd MealKits
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   - Start MongoDB service
   - Update `.env` with your MongoDB connection string
   - The application will automatically create collections as needed

5. **Build Assets and Start Server**
   ```bash
   npm run build
   php artisan serve
   ```

6. **Visit**: `http://127.0.0.1:8000`

## Technical Features 📖

This application includes:

- **MVC Architecture** - Laravel framework structure
- **MongoDB Database** - NoSQL document storage
- **Authentication Systems** - Secure user registration and login
- **CRUD Operations** - Complete data management functionality
- **API Integration** - External recipe API consumption
- **Responsive Design** - Mobile-first UI implementation
- **Security Features** - CSRF protection, input validation, data sanitization

## Future Improvements 🔮

If I continue developing this project, I would add:

- 💳 Payment gateway integration (Stripe/PayPal)
- 📧 Email notifications for order confirmations
- ⭐ User reviews and meal ratings
- 🔍 Advanced search and filtering
- 📱 Progressive Web App (PWA) features
- 📊 Analytics dashboard for admins

## Contributing 🤝

Feel free to fork this project and submit pull requests for any improvements.

## License �

This project is open source and available under the [MIT License](LICENSE).
