# PayHub Production Implementation Plan
**Version**: 2.4.0-stable | **Date**: May 23, 2026 | **Status**: Phase 1 - Foundation

## 📋 Project Scope Summary

PayHub is a production-ready VTU (Virtual Top-Up) & Bill Payment Platform with:
- **Core Services**: Airtime, Data, Cable TV, Utility Bills, Exam PINs, Betting, Gift Cards
- **Integrations**: DataGifting (Primary), ClubKonnect, VTPass, Paystack, DeepSeek AI
- **Architecture**: Vanilla PHP 8.1+ with server-side API proxying for security
- **Design**: Futuristic PalmPay aesthetic (Purple/Magenta, Glassmorphism, Tailwind CSS)
- **Multi-User**: Consumers, Resellers/Developers, Super-Admin

---

## 📂 Project Structure

```
payhub_production/
├── public/                      # Web-accessible directory
│   ├── index.php               # Main entry point (routing)
│   ├── api.php                 # RESTful API endpoint
│   ├── assets/
│   │   ├── css/               # Tailwind + Custom styles
│   │   ├── js/                # Client-side logic
│   │   └── img/               # Logos, icons
│   └── .htaccess              # Apache rewrite rules
│
├── app/
│   ├── Core/
│   │   ├── Database.php        # PDO wrapper
│   │   ├── Router.php          # Request routing
│   │   ├── Auth.php            # Authentication/Sessions
│   │   └── Logger.php          # Audit logging
│   ├── Classes/
│   │   ├── User.php            # User model
│   │   ├── Wallet.php          # Wallet operations
│   │   ├── Transaction.php     # Transaction model
│   │   ├── APIProxy.php        # Server-side API calls
│   │   └── EmailService.php    # PHPMailer integration
│   └── Controllers/
│       ├── AuthController.php
│       ├── UserController.php
│       ├── WalletController.php
│       ├── TransactionController.php
│       ├── AdminController.php
│       └── AIController.php
│
├── views/
│   ├── partials/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   ├── footer.php
│   │   └── navbar-mobile.php
│   ├── user/
│   │   ├── dashboard.php
│   │   ├── profile.php
│   │   ├── transactions.php
│   │   └── services/
│   │       ├── airtime.php
│   │       ├── data.php
│   │       ├── bills.php
│   │       └── ai-assistant.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── users.php
│   │   ├── transactions.php
│   │   ├── routing.php
│   │   └── settings.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── forgot-password.php
│   └── landing.php            # Landing page
│
├── install/                    # Installer wizard
│   ├── index.php              # Installer entry
│   └── templates/
│       ├── stage1.php
│       ├── stage2.php
│       ├── stage3.php
│       └── stage4.php
│
├── config/
│   ├── config.php             # Generated during install
│   └── database.sql           # Schema
│
├── storage/                    # Writable directories
│   ├── uploads/
│   └── cache/
│
├── logs/                       # Application logs
│   ├── error.log
│   ├── audit.log
│   └── transaction.log
│
├── cron/
│   ├── settlement.php
│   ├── failover-check.php
│   └── email-queue.php
│
├── .env.example               # Environment template
├── README.md                  # Documentation
└── .htaccess                  # Root rewrite rules
```

---

## 🔐 Security Architecture

### Request Flow (API Proxying)
```
User/App Request
    ↓
PHP Session Validation
    ↓
Request Sanitization & Validation
    ↓
Server-Side API Call (Keys hidden)
    ↓
Response Transformation
    ↓
User Response
```

### Key Security Measures
- **API Keys**: Never exposed to client; proxied via PHP
- **SQL**: Prepared statements with parameterized queries
- **Sessions**: PHP native with secure cookie flags
- **Passwords**: bcrypt hashing (cost 12)
- **2FA**: TOTP-based authentication
- **Rate Limiting**: By IP + User ID
- **CSRF**: Token validation on all state-changing operations

---

## 📦 Core Components

### 1. **Database Layer** (app/Core/Database.php)
- PDO wrapper with connection pooling
- Prepared statement helpers
- Transaction management
- Query logging for audits

### 2. **Authentication** (app/Core/Auth.php)
- User login/registration
- Session management
- 2FA/TOTP validation
- API key generation & validation
- Role-based access control (User, Reseller, Admin)

### 3. **API Proxy** (app/Classes/APIProxy.php)
- Server-side HTTP client (cURL)
- Request signing (DataGifting API)
- Response caching for failover
- Rate limiting per user
- Encrypted key storage

### 4. **Wallet Management** (app/Classes/Wallet.php)
- Balance queries
- Debit/Credit operations
- Transaction atomic operations
- Settlement batch processing
- Cashback calculation

### 5. **Email Service** (app/Classes/EmailService.php)
- PHPMailer SMTP configuration
- Template rendering
- Email queuing
- Delivery tracking

### 6. **Logging** (app/Core/Logger.php)
- Audit trail for all operations
- Transaction logs with status
- Error logging with stack traces
- Security event tracking

---

## 🗄️ Database Schema

### Core Tables
1. **users** - User accounts (email, phone, KYC status, 2FA)
2. **wallets** - User wallet balances and history
3. **transactions** - VTU/Bill payment records
4. **api_keys** - Reseller API credentials
5. **payments** - Payment gateway records
6. **admin_logs** - Admin actions audit trail
7. **api_logs** - API call history
8. **email_queue** - Pending email notifications
9. **service_routing** - API provider routing rules
10. **pricing_tiers** - Commission/margin configurations

---

## 🚀 Installation Process

### Stage 1: Welcome & Environment Check
- Verify PHP 8.1+
- Check required extensions: curl, pdo_mysql, mbstring, openssl, json
- Verify directory permissions

### Stage 2: Database Setup
- Form: Host, Database, Username, Password
- Test connection
- Auto-create database if it doesn't exist
- Run SQL schema

### Stage 3: Admin Configuration
- Set Super-Admin email/password/PIN
- Configure SMTP settings
- Generate API keys
- Set API provider keys (DataGifting, Paystack)

### Stage 4: Completion
- Create config.php
- Display admin login link
- Show cron job setup instructions
- Delete install/ directory for security

---

## 🔌 API Integration Points

### DataGifting API (Primary)
- **Endpoint**: https://v6.datagifting.com.ng/web/api/
- **Services**: All VTU + Bills
- **Auth**: API Key in header
- **Rate Limit**: Via server-side queue

### Paystack (Payment Gateway)
- **Initialize**: Create payment intent
- **Verify**: Webhook validation
- **Settle**: Retrieve customer balance

### DeepSeek AI
- **Endpoint**: https://v6.datagifting.com.ng/web/api/ai-chat.php
- **Purpose**: Natural language transactions
- **Cost**: ₦2 per successful request

---

## 📊 Key Metrics

| Metric | Target |
|--------|--------|
| Page Load Time | < 2s |
| API Response | < 500ms |
| Uptime | 99.9% |
| Transaction Success | > 98% |
| KYC Approval | Auto (L0), Manual (L1+) |

---

## 🔄 Deployment Checklist

- [ ] Install PHP 8.1+ on server
- [ ] Run installer
- [ ] Configure cron jobs
- [ ] Set up SSL certificate
- [ ] Configure CDN for assets
- [ ] Test all payment gateways
- [ ] Verify email delivery
- [ ] Enable monitoring/logging
- [ ] Create admin user
- [ ] Test end-to-end transactions

---

## 📝 Next Steps

1. **Phase 1 (NOW)**: Database schema, Core classes, Installer
2. **Phase 2**: UI templates, Landing page, Auth views
3. **Phase 3**: VTU services, Transaction handling
4. **Phase 4**: Payment gateways, Wallet logic
5. **Phase 5**: Admin panel, User management
6. **Phase 6**: AI integration, Advanced features
7. **Phase 7**: Developer portal, API docs
8. **Phase 8**: Mobile endpoints, Deployment

---

**Maintained by**: PayHub Technologies | **License**: Proprietary
