# Laravel E-Commerce System

A comprehensive Laravel-based e-commerce system with separate frontend and backend applications, built with modern technologies and best practices.

## 🚀 Features

### Backend (Admin Dashboard)
- **Authentication & Authorization**: Role-based access (Admin, Staff, Customer)
- **Dashboard**: Sales overview, analytics, charts, and key metrics
- **Product Management**: CRUD operations, image uploads, stock management
- **Category Management**: Organize products with categories
- **Order Management**: View, filter, and update order statuses
- **Customer Management**: View and manage customer accounts
- **Reports**: Sales, revenue, and customer analytics with export options
- **Settings**: Site configuration and payment settings

### Frontend (Customer Website)
- **Homepage**: Featured products, categories, and promotional banners
- **Product Catalog**: Category-based listing with filters and pagination
- **Product Details**: Detailed product information with image galleries
- **Shopping Cart**: Add, update, and remove items
- **Checkout Process**: Secure checkout with multiple payment options
- **User Authentication**: Login, registration, and password recovery
- **Order Management**: Order history and tracking
- **Responsive Design**: Mobile-first, modern UI/UX

## 🛠️ Technology Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Sanctum (API) + Laravel Breeze (Web)
- **JavaScript**: Alpine.js for interactivity
- **Charts**: Chart.js for analytics
- **Icons**: Font Awesome
- **Styling**: Tailwind CSS

## 📁 Project Structure

```
resources/views/
├── backend/                     # Admin dashboard views
│   ├── layouts/                 # Master layout for backend
│   │   └── app.blade.php
│   ├── dashboard.blade.php
│   ├── categories/              # Category CRUD views
│   ├── products/                # Product CRUD views
│   ├── orders/                  # Order management views
│   ├── customers/               # Customer management
│   └── reports/                 # Reports section
│
├── frontend/                    # Customer-facing views
│   ├── layouts/                 # Master layout for frontend
│   │   └── app.blade.php
│   ├── home.blade.php           # Homepage
│   ├── shop/                    # Product catalog & detail
│   ├── cart/                    # Shopping cart
│   ├── checkout/                # Checkout process
│   ├── orders/                  # Order history
│   ├── auth/                    # Authentication pages
│   └── pages/                   # Static pages
```

## 🗄️ Database Schema

### Core Models
- **Users**: Customers, admins, and staff with role-based access
- **Categories**: Product categorization
- **Products**: Product information with images and attributes
- **Orders**: Order management with status tracking
- **OrderItems**: Individual items within orders
- **Carts**: Shopping cart functionality
- **Payments**: Payment processing and tracking

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/SQLite

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd new-lara
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🔐 Default Credentials

### Admin Access
- **Email**: admin@example.com
- **Password**: password
- **Role**: Admin

### Staff Access
- **Email**: staff@example.com
- **Password**: password
- **Role**: Staff

### Customer Access
- **Email**: john@example.com
- **Password**: password
- **Role**: Customer

## 🌐 API Endpoints

### Authentication
- `POST /api/v1/login` - User login
- `POST /api/v1/register` - User registration
- `POST /api/v1/logout` - User logout

### Public Endpoints
- `GET /api/v1/products` - List products
- `GET /api/v1/products/{id}` - Get product details
- `GET /api/v1/categories` - List categories
- `GET /api/v1/categories/{id}` - Get category details

### Customer Endpoints (Protected)
- `GET /api/v1/customer/profile` - Get user profile
- `PUT /api/v1/customer/profile` - Update profile
- `GET /api/v1/customer/cart` - Get cart items
- `POST /api/v1/customer/cart` - Add to cart
- `PUT /api/v1/customer/cart/{id}` - Update cart item
- `DELETE /api/v1/customer/cart/{id}` - Remove from cart
- `GET /api/v1/customer/orders` - Get order history
- `POST /api/v1/customer/orders` - Create order

### Admin Endpoints (Protected)
- `GET /api/v1/admin/dashboard` - Dashboard data
- `GET /api/v1/admin/categories` - List categories
- `POST /api/v1/admin/categories` - Create category
- `PUT /api/v1/admin/categories/{id}` - Update category
- `DELETE /api/v1/admin/categories/{id}` - Delete category
- `GET /api/v1/admin/products` - List products
- `POST /api/v1/admin/products` - Create product
- `PUT /api/v1/admin/products/{id}` - Update product
- `DELETE /api/v1/admin/products/{id}` - Delete product
- `GET /api/v1/admin/orders` - List orders
- `PUT /api/v1/admin/orders/{id}/status` - Update order status
- `GET /api/v1/admin/customers` - List customers
- `GET /api/v1/admin/payments` - List payments

## 🎨 Frontend Routes

### Public Routes
- `/` - Homepage
- `/shop` - Product catalog
- `/shop/{product}` - Product details
- `/auth/login` - Login page
- `/auth/register` - Registration page
- `/pages/about` - About page
- `/pages/contact` - Contact page

### Protected Routes
- `/cart` - Shopping cart
- `/checkout` - Checkout process
- `/orders` - Order history
- `/orders/{order}` - Order details
- `/profile` - User profile

### Admin Routes
- `/admin` - Admin dashboard
- `/admin/categories` - Category management
- `/admin/products` - Product management
- `/admin/orders` - Order management
- `/admin/customers` - Customer management
- `/admin/reports` - Reports and analytics

## 🔧 Configuration

### Environment Variables
```env
APP_NAME="E-Commerce Store"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=localhost:8000
```

### Payment Configuration
The system supports multiple payment methods:
- Cash on Delivery
- Stripe (configurable)
- PayPal (configurable)

## 📊 Features Overview

### Admin Dashboard
- Real-time analytics and charts
- Order status management
- Product inventory tracking
- Customer management
- Sales reports and exports
- Responsive admin interface

### Customer Experience
- Modern, responsive design
- Fast product search and filtering
- Secure checkout process
- Order tracking
- User account management
- Mobile-optimized interface

## 🚀 Deployment

### Production Setup
1. Configure production environment variables
2. Set up SSL certificates
3. Configure web server (Apache/Nginx)
4. Set up database backups
5. Configure payment gateways
6. Set up monitoring and logging

### Docker Support
```bash
# Build and run with Docker
docker-compose up -d
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📝 License

This project is licensed under the MIT License.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the API endpoints

## 🔄 Version History

- **v1.0.0** - Initial release with core e-commerce functionality
- Complete frontend and backend separation
- API-first architecture
- Modern UI/UX design
- Comprehensive admin dashboard

---

**Built with ❤️ using Laravel and modern web technologies**