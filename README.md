# AutoLoan - Automated Loan Application System

A comprehensive loan application management system built with Laravel, featuring automated underwriting, document verification with OCR, and role-based access control for managing the complete loan lifecycle.

## Overview

AutoLoan is a full-featured loan origination and management platform designed to streamline the loan application process from submission to approval. The system provides automated underwriting capabilities, intelligent document verification, real-time notifications, and comprehensive audit trails. It supports multiple user roles including borrowers, loan officers, customer support, and administrators.

## Key Features

### Application Management
- **Multi-step Wizard Interface** - Intuitive 8-step loan application process
- **Draft Saving** - Save and resume applications at any stage
- **Bulk Operations** - Manage multiple applications efficiently
- **Real-time Status Tracking** - Monitor application progress through the pipeline

### Automated Underwriting
- **Rule-based Engine** - Configurable underwriting rules with priority management
- **Automated Decision Making** - Instant preliminary decisions based on defined criteria
- **Rule Testing** - Test underwriting rules before activation
- **Flexible Configuration** - Create, activate, and deactivate rules dynamically

### Document Management
- **OCR Integration** - Automated text extraction from uploaded documents
- **Document Verification** - Intelligent document type detection and validation
- **Secure Storage** - Protected document storage with signed download links
- **Multiple Document Types** - Support for ID, income proof, bank statements, and more

### User Roles & Permissions
- **Borrower (User)** - Submit and track loan applications
- **Loan Officer (Manager)** - Review, approve, reject, or hold applications
- **Customer Support** - View and assist with customer inquiries
- **Administrator** - Full system access and configuration management

### API Integration
- **RESTful API** - Complete API for third-party integrations
- **Token Authentication** - Secure API access with Sanctum tokens
- **OTP Verification** - Additional security layer for API access
- **Rate Limiting** - Built-in throttling for API endpoints

### Notifications & Communication
- **Email Notifications** - Automated emails for application status changes
- **In-app Notifications** - Real-time notifications within the dashboard
- **Multi-channel Support** - Extensible notification system

### Security & Compliance
- **OAuth Integration** - Google OAuth for seamless authentication
- **Audit Logging** - Comprehensive audit trails for all actions
- **Policy-based Authorization** - Fine-grained access control
- **Secure Actions** - Additional verification for sensitive operations

### Monitoring & Observability
- **Laravel Pulse** - Real-time application monitoring
- **Queue Management** - Background job processing for heavy operations
- **Performance Tracking** - Monitor slow requests, queries, and jobs
- **Error Logging** - Comprehensive error tracking and reporting

## Technology Stack

### Backend
- **PHP 8.2+** - Modern PHP with type safety and performance improvements
- **Laravel 12** - Latest Laravel framework with cutting-edge features
- **PostgreSQL** - Robust relational database for data integrity
- **Redis** - High-performance caching and session management

### Frontend
- **Blade Templates** - Server-side rendering with Laravel's templating engine
- **Alpine.js** - Lightweight JavaScript framework for interactivity
- **Tailwind CSS 3** - Utility-first CSS framework
- **Flowbite** - Tailwind-based component library
- **Vite** - Modern build tool for fast development

### Key Laravel Packages
- **Laravel Sanctum** - API authentication system
- **Laravel Socialite** - OAuth provider integration
- **Laravel Pulse** - Application monitoring and observability
- **Laravel Breeze** - Authentication scaffolding
- **Laravel Pail** - Real-time log viewing

### Additional Libraries
- **Smalot PDF Parser** - PDF text extraction for document processing
- **PHPUnit** - Testing framework for unit and feature tests

## Project Structure

```
app/
├── Console/Commands/          # Artisan commands
│   ├── PulseSmokeCommand.php
│   └── VerifyUnderwritingEngine.php
├── DTOs/                      # Data Transfer Objects
├── Events/                    # Application events
│   ├── LoanApplicationSubmitted.php
│   ├── LoanApproved.php
│   └── LoanRejected.php
├── Http/
│   ├── Controllers/
│   │   ├── Api/              # API controllers
│   │   ├── Auth/             # Authentication controllers
│   │   └── Web/              # Web controllers
│   ├── Middleware/           # Custom middleware
│   ├── Policies/             # Authorization policies
│   └── Requests/             # Form request validation
├── Jobs/                      # Background jobs
│   ├── AnalyzeLoanDocuments.php
│   ├── ExtractOcrTextForLoanDocument.php
│   └── ProcessLoanApplication.php
├── Listeners/                 # Event listeners
├── Mail/                      # Email templates
├── Models/                    # Eloquent models
│   ├── LoanApplication.php
│   ├── LoanDocument.php
│   ├── User.php
│   └── UnderwritingRule.php
├── Notifications/             # Notification classes
├── Observers/                 # Model observers
├── Policies/                  # Authorization policies
├── Repositories/              # Repository pattern implementation
│   ├── Contracts/
│   ├── CreditRepository.php
│   ├── KycRepository.php
│   └── LoanRepository.php
└── Services/                  # Business logic services
    ├── DocumentVerification/
    │   ├── DocumentTypeDetector.php
    │   ├── DocumentVerificationService.php
    │   └── OcrText.php
    ├── Loan/
    │   └── LoanApplicationService.php
    ├── Ocr/
    │   └── OcrService.php
    └── Underwriting/
        ├── UnderwritingEngine.php
        ├── UnderwritingFactsBuilder.php
        └── UnderwritingResult.php

database/
├── migrations/                # Database migrations
│   ├── audit_logs/
│   ├── credit_checks/
│   ├── kyc_checks/
│   ├── loans/
│   ├── loan_documents/
│   ├── notifications/
│   ├── roles/
│   ├── underwriting_rules/
│   └── users/
└── seeders/                   # Database seeders
    ├── AdminUserSeeder.php
    └── RolesTableSeeder.php

resources/
├── css/                       # Stylesheets
├── js/                        # JavaScript files
└── views/                     # Blade templates
    ├── admin/                # Admin views
    ├── auth/                 # Authentication views
    ├── emails/               # Email templates
    ├── loans/                # Loan application views
    └── officer/              # Loan officer views

routes/
├── api.php                    # API routes
├── auth.php                   # Authentication routes
└── web.php                    # Web routes

tests/
├── Feature/                   # Feature tests
│   ├── Auth/
│   ├── LoanLifecycleEmailsTest.php
│   └── LoanWizardTest.php
└── Unit/                      # Unit tests
    └── DocumentVerificationParsersTest.php
```

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- PostgreSQL 14+
- Redis (optional but recommended)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd autoloan
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
```bash
cp .env.example .env
```

Edit `.env` file with your database and mail credentials:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=autoloan
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

4. **Generate application key**
```bash
php artisan key:generate
```

5. **Run migrations and seeders**
```bash
php artisan migrate --seed
```

6. **Build frontend assets**
```bash
npm run build
```

7. **Start the development server**
```bash
composer run dev
```

This will start:
- Laravel development server (http://localhost:8000)
- Queue worker for background jobs
- Vite development server for hot module replacement
- Laravel Pail for real-time logs

### Alternative: Individual Services

If you prefer to run services separately:

```bash
# Terminal 1: Application server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:work

# Terminal 3: Frontend build
npm run dev

# Terminal 4: Logs (optional)
php artisan pail
```

## Configuration

### Database
The application requires PostgreSQL. Update your `.env` file with the correct database credentials.

### Cache & Sessions
For production, configure Redis for better performance:
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### Queue
Configure queue driver for background job processing:
```env
QUEUE_CONNECTION=database  # or redis for better performance
```

### Google OAuth (Optional)
To enable Google authentication:
```env
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Laravel Pulse (Monitoring)
Enable application monitoring:
```env
PULSE_ENABLED=true
PULSE_PATH=pulse
```

Access Pulse dashboard at `/pulse` (admin only)

## Usage

### Default Users
After running seeders, you can log in with:

**Admin User:**
- Check `database/seeders/AdminUserSeeder.php` for credentials

**Creating Additional Users:**
- Register through the web interface at `/register`
- Or use the admin panel to create users with specific roles

### API Usage

1. **Generate API Token**
   - Log in to the web interface
   - Navigate to Dashboard → API Keys
   - Request OTP verification
   - Generate a new API token

2. **API Authentication**
```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer YOUR_API_TOKEN"
```

3. **Submit Loan Application**
```bash
curl -X POST http://localhost:8000/api/loans \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "loan_amount": 50000,
    "loan_purpose": "auto",
    "loan_term_months": 60
  }'
```

### Underwriting Rules

Loan officers and administrators can create custom underwriting rules:

1. Navigate to Underwriting Rules section
2. Create a new rule with conditions (e.g., minimum credit score, maximum DTI ratio)
3. Set rule priority
4. Test the rule with sample data
5. Activate the rule

Rules are evaluated in priority order during loan processing.

## Testing

Run the test suite:

```bash
# Run all tests
composer test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## API Documentation

API documentation is available at `/api-docs` when the application is running.

For detailed API specifications, refer to the Postman collection in the `postman/` directory.

## Security

- All passwords are hashed using bcrypt
- API tokens are securely generated and stored
- CSRF protection on all forms
- SQL injection prevention through Eloquent ORM
- XSS protection through Blade templating
- Rate limiting on authentication and API endpoints
- Signed URLs for document downloads
- Policy-based authorization for all resources

## Performance Optimization

- Database query optimization with eager loading
- Redis caching for frequently accessed data
- Queue-based processing for heavy operations (OCR, document analysis)
- Asset optimization with Vite
- Database indexing on frequently queried columns
- Lazy loading for large datasets

## Troubleshooting

### Queue Jobs Not Processing
```bash
# Check queue worker is running
php artisan queue:work

# Clear failed jobs
php artisan queue:flush
```

### Cache Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Permission Issues
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License.

## Acknowledgments

- Laravel Framework and its ecosystem
- Tailwind CSS and Flowbite for UI components
- All open-source contributors whose packages made this project possible
