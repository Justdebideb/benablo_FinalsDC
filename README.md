# FAQ Management System

A modern, full-stack web application for managing Frequently Asked Questions (FAQs) built with Laravel 12, Vue 3, Inertia.js, and Tailwind CSS.

## Features

### Core Functionality
- **Full CRUD Operations**: Create, read, update, and delete FAQs and categories
- **Category Management**: Organize FAQs into logical categories
- **Search & Filter**: Dynamic search functionality with category filtering
- **Public API**: RESTful API endpoint for external integrations
- **Responsive Design**: Mobile-first design that works on all devices

### User Experience
- **Modern UI**: Clean, professional interface with gradients and animations
- **Admin Dashboard**: Comprehensive dashboard with statistics and quick actions
- **Authentication**: Secure user authentication with middleware protection
- **Real-time Updates**: Dynamic content loading with Vue 3 reactivity

### Technical Features
- **Laravel 12**: Latest Laravel framework with modern PHP features
- **Vue 3**: Composition API with `<script setup>` syntax
- **Inertia.js**: Seamless SPA-like experience without API complexity
- **Tailwind CSS**: Utility-first CSS framework for modern styling
- **Axios Integration**: HTTP client for API calls and data fetching

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Vue 3, Inertia.js
- **Styling**: Tailwind CSS
- **Database**: MySQL/PostgreSQL (configurable)
- **HTTP Client**: Axios
- **Build Tools**: Vite

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18 or higher
- npm or yarn
- Database (MySQL, PostgreSQL, or SQLite)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd faq_managements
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

5. **Configure database**
   - Edit `.env` file with your database credentials
   - Example for MySQL:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=faq_managements
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

6. **Run database migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   # Start Laravel server
   php artisan serve
   
   # In another terminal, start Vite dev server
   npm run dev
   ```

9. **Access the application**
   - Frontend: `http://localhost:8000`
   - API: `http://localhost:8000/api`

## Usage

### Public Interface
- **Homepage**: Browse FAQs by category or search for specific questions
- **FAQ Listing**: View all FAQs with category filters
- **Search**: Real-time search across questions and answers

### Admin Interface
- **Dashboard**: Overview with statistics and quick actions
- **FAQ Management**: Create, edit, and delete FAQs
- **Category Management**: Organize and manage categories
- **User Authentication**: Secure login and registration

### API Endpoints
- `GET /api/faqs` - Get all FAQs with optional search and filtering
- `GET /api/faqs/{id}` - Get a specific FAQ

**API Usage Examples:**
```bash
# Get all FAQs
curl http://localhost:8000/api/faqs

# Search FAQs
curl "http://localhost:8000/api/faqs?search=account"

# Filter by category
curl "http://localhost:8000/api/faqs?category_id=1"
```

## Project Structure

```
faq_managements/
app/
  Http/
    Controllers/
      FAQController.php          # FAQ CRUD operations
      CategoryController.php     # Category CRUD operations
      API/
        FAQController.php        # API endpoints
      HomeController.php          # Homepage controller
  Models/
    FAQ.php                      # FAQ model with relationships
    Category.php                 # Category model with relationships
database/
  migrations/
    2024_01_01_000003_create_categories_table.php
    2024_01_01_000004_create_faqs_table.php
  seeders/
    CategorySeeder.php           # Sample categories
    FAQSeeder.php                # Sample FAQs
resources/
  js/
    Pages/
      Home.vue                   # Homepage
      Dashboard.vue              # Admin dashboard
      FAQs/
        Index.vue                # FAQ listing
        Create.vue               # Create FAQ
        Edit.vue                 # Edit FAQ
      Categories/
        Index.vue                # Category listing
        Create.vue               # Create category
        Edit.vue                 # Edit category
    Components/
      FAQCard.vue               # Reusable FAQ card
      SearchBar.vue             # Search component
routes/
  web.php                       # Web routes
  api.php                       # API routes
```

## Database Schema

### Categories Table
- `id` - Primary key
- `name` - Category name (unique)
- `description` - Optional description
- `created_at`, `updated_at` - Timestamps

### FAQs Table
- `id` - Primary key
- `question` - FAQ question text
- `answer` - FAQ answer text
- `category_id` - Foreign key to categories
- `created_at`, `updated_at` - Timestamps

### Relationships
- One Category has many FAQs
- Each FAQ belongs to one Category

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
# PHP code formatting
./vendor/bin/pint

# JavaScript linting
npm run lint
```

### Building for Production
```bash
# Optimize the application
php artisan optimize

# Build production assets
npm run build
```

## Features Demonstration

### 1. Homepage Features
- Hero section with search functionality
- Category browsing with FAQ counts
- Featured FAQs display
- Responsive design

### 2. Admin Dashboard
- Real-time statistics
- Quick action buttons
- Recent FAQs display
- System status indicators

### 3. FAQ Management
- Full CRUD operations
- Category assignment
- Search and filtering
- Bulk operations support

### 4. API Integration
- RESTful endpoints
- Search parameters
- Category filtering
- JSON responses

## Screenshots

*(Add screenshots of your application here)*

### Homepage
![Homepage](screenshots/homepage.png)

### Admin Dashboard
![Dashboard](screenshots/dashboard.png)

### FAQ Management
![FAQ Management](screenshots/faq-management.png)

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please contact:
- Email: support@example.com
- Issues: [GitHub Issues](https://github.com/your-username/faq-managements/issues)

---

**Built with** Laravel 12, Vue 3, Inertia.js, and Tailwind CSS
