# Generic Rental Marketplace

## Project Overview

Generic Rental Marketplace is a web-based rental platform developed using Laravel and PHP. It provides a centralized platform for managing rental products, vendors, categories, bookings, advertisements and marketplace operations.

The application includes an administrative dashboard to manage marketplace activities, vendors, products, bookings and marketing operations.

## Technologies Used

- **Backend:** PHP, Laravel
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **CSS Framework:** Bootstrap / Tailwind CSS (as implemented)
- **Build Tool:** Vite
- **Testing:** PHPUnit

## Key Features

### 1. Admin Dashboard
- Centralized admin dashboard.
- Marketplace activity management.
- Administrative operations.

### 2. Vendor Management
- Vendor listing and management.
- Vendor approval and rejection.
- Vendor status management.

### 3. Category Management
- Create, update and delete categories.
- Category and subcategory management.
- Category data management.

### 4. Product Management
- Product listing management.
- Product moderation.
- Product approval functionality.

### 5. Booking Management
- View and manage bookings.
- Booking status updates.
- Booking administration.

### 6. Campaign & Advertisement Management
- Campaign management.
- Advertisement creation and management.

### 7. Growth & Marketing
- Coupon management.
- Referral management.
- Loyalty program management.

### 8. Legal & CMS Management
- Legal page creation.
- Update and manage website content.
- Legal page administration.

### 9. Trust & Moderation
- Trust-related issue management.
- Moderation and resolution workflows.
- Issue dismissal functionality.

### 10. Review Management
- View customer reviews.
- Review administration and deletion.

## Project Structure

```text
generic-rental-marketplace/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
└── phpunit.xml
```

## Installation & Setup

### Requirements
- PHP
- Composer
- MySQL
- Node.js and NPM
- XAMPP or another local development environment

### Installation Steps

1. Clone the repository:

```bash
git clone https://github.com/sachinkhairna/generic-rental-marketplace.git
```

2. Navigate to the project directory:

```bash
cd generic-rental-marketplace
```

3. Install PHP dependencies:

```bash
composer install
```

4. Create environment configuration:

```bash
copy .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Configure your MySQL database in the `.env` file.

7. Run database migrations:

```bash
php artisan migrate
```

8. Install frontend dependencies:

```bash
npm install
```

9. Build frontend assets:

```bash
npm run build
```

10. Start the Laravel development server:

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

## Automated Testing

Run Laravel automated tests:

```bash
php artisan test
```

The project includes PHPUnit-based feature and unit testing.

## Developer

**Role:** PHP / Laravel Developer

**GitHub:** https://github.com/sachinkhairna

---

*This project is developed to demonstrate Laravel application development, database management, backend functionality and marketplace administration.*
