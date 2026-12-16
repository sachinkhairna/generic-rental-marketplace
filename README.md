# 🚀 Generic Rental Marketplace
### Subscription-Based Rental Marketplace & Vendor Growth Platform

A Laravel-powered marketplace designed to connect customers with rental vendors and service providers through a centralized digital platform.

The platform provides marketplace administration, vendor management, rental product listings, booking operations and marketing tools. Its business model is designed around vendor subscription plans, helping vendors manage and grow their rental businesses while creating recurring revenue opportunities for the platform.

---

## 📌 Project Overview

**Generic Rental Marketplace** is a web-based marketplace application developed using PHP and Laravel.

The platform is designed to support multiple vendors, rental categories, products and marketplace operations through a centralized administration system.

It focuses on two major areas:

- **Customer Experience:** Discover rental products, explore categories and access rental services.
- **Vendor Business Management:** Manage vendor profiles, products, bookings and promotional activities.

The platform also follows a subscription-based vendor business model, with scope for premium vendor services, featured listings, advertisements and business growth tools.

## ✨ Key Features

### 1. Admin Dashboard
- Centralized marketplace administration.
- Manage vendors, products, categories and bookings.
- Monitor marketplace activities.
- Control administrative operations.

### 2. Vendor Management
- Vendor registration and management.
- Vendor approval and rejection.
- Vendor account status management.
- Centralized vendor administration.

### 3. Category & Subcategory Management
- Create, update and delete categories.
- Manage category hierarchies.
- Organize rental products by category.
- Dynamic category management.

### 4. Rental Product Management
- Manage rental product listings.
- Product approval and moderation.
- Organize products under categories.
- Manage product information and availability.

### 5. Booking Management
- View and manage rental bookings.
- Update booking statuses.
- Centralized booking administration.
- Support for rental marketplace workflows.

### 6. Vendor Subscription Business Model
Designed around multiple vendor subscription levels:

| Plan | Proposed Price |
|---|---:|
| Free | ₹0 |
| Starter | ₹499/month |
| Professional | ₹999/month |
| Premium | ₹1,999/month |

Potential subscription benefits include:
- Increased product listing limits.
- Vendor analytics.
- Featured product and vendor placement.
- Campaign and promotional tools.
- Lead management and priority support.

*Note: These are proposed business plans. Subscription payments, renewals and plan-based restrictions should be considered implemented only when the corresponding functionality is available in the application.*

### 7. Campaign & Advertisement Management
- Campaign management.
- Advertisement creation and management.
- Promotional listing opportunities.
- Vendor marketing support.

### 8. Growth & Marketing Management
- Coupon management.
- Referral management.
- Loyalty program management.
- Promotional activities.

### 9. Review Management
- View customer reviews.
- Manage marketplace feedback.
- Review administration and moderation.

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| Laravel | Application framework |
| MySQL | Relational database |
| HTML5 | Page structure |
| CSS3 | Styling |
| JavaScript | Frontend interactions |
| Tailwind CSS | UI styling |
| Vite | Frontend asset compilation |
| PHPUnit | Automated testing |

---

## 🏗️ Project Architecture

The application follows Laravel's structured MVC architecture.

```text
generic-rental-marketplace/
│
├── app/
│   ├── Actions/
│   ├── Services/
│   ├── Repositories/
│   ├── Policies/
│   ├── Models/
│   ├── Events/
│   ├── Listeners/
│   └── Jobs/
│
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
│
├── artisan
├── composer.json
├── package.json
└── phpunit.xml
```

*The architecture folders above are illustrative. Keep only directories that actually exist in your repository.*

---

## 📸 Application Screenshots

Screenshots of the actual application are available in the `screenshots/` directory.

Add your screenshot images below as they become available.

Example:

```markdown
![Homepage](screenshots/homepage-full.png)

![Admin Dashboard](screenshots/admin-dashboard.png)

![Category Page](screenshots/category-full.png)
```

---

## ⚙️ Installation & Setup

### Prerequisites

- PHP
- Composer
- MySQL
- Node.js and NPM
- XAMPP or another PHP development environment

### 1. Clone the Repository

```bash
git clone https://github.com/sachinkhairna/generic-rental-marketplace.git
```

### 2. Navigate to the Project

```bash
cd generic-rental-marketplace
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Update the database credentials in your `.env` file.

Create the required MySQL database before running migrations.

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start Laravel Development Server

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

---

## 🧪 Automated Testing

Run the Laravel test suite:

```bash
php artisan test
```

Tests are managed through Laravel's testing environment and PHPUnit.

---

## 🔐 Security & Configuration

- Keep environment credentials in `.env`.
- Never commit passwords, API keys or production credentials.
- Configure database credentials locally.
- Use Laravel authentication and authorization controls where implemented.

---

## 🎯 Project Goals & Future Enhancements

The platform's longer-term business and technical roadmap includes:

- Vendor subscription payment integration.
- Automated subscription renewal and expiry.
- Plan-based feature access and product limits.
- Vendor analytics and business insights.
- Rental availability calendar.
- Online payment integration.
- Location-based vendor discovery.
- Advanced promotion and coupon engine.
- Progressive Web App (PWA) support.
- AI-powered vendor business tools.

---

## 👨‍💻 Developer

**Role:** PHP / Laravel Developer

**GitHub:** [sachinkhairna](https://github.com/sachinkhairna)

**Project Repository:** [Generic Rental Marketplace](https://github.com/sachinkhairna/generic-rental-marketplace)

---

## 💡 Project Vision

The vision is to build more than a rental listing website — a scalable vendor growth platform that connects customers with rental businesses and helps vendors manage, promote and grow their businesses through technology.

**One Platform. Multiple Vendors. Smarter Rental Management.**

---
