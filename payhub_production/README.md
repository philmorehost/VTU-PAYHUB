# PayHub - VTU & Bill Payment Platform

> Production-ready Vanilla PHP 8.1+ application for VTU and bill payment services

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+ with extensions: curl, pdo_mysql, mbstring, openssl, json
- MySQL 5.7+ or MariaDB 10.3+
- Composer (optional, for dependencies)
- Apache 2.4+ with mod_rewrite

### Installation

1. **Clone Repository**
   ```bash
   git clone https://github.com/payhub/payhub-production.git
   cd payhub-production
   ```

2. **Run Installer**
   ```bash
   php install/index.php
   # Or access via browser: http://localhost/payhub-production/install/
   ```

3. **Follow Setup Wizard**
   - Stage 1: Environment check
   - Stage 2: Database configuration
   - Stage 3: Admin & API setup
   - Stage 4: Completion

4. **Configure Web Server**
   ```apache
   <VirtualHost *:443>
       ServerName payhub.example.com
       DocumentRoot /var/www/payhub-production/public
       
       <Directory /var/www/payhub-production/public>
           AllowOverride All
           Require all granted
       </Directory>
       
       SSLEngine on
       SSLCertificateFile /path/to/cert.pem
       SSLCertificateKeyFile /path/to/key.pem
   </VirtualHost>
   ```

5. **Set Permissions**
   ```bash
   chmod 755 /path/to/payhub-production
   chmod 755 logs storage
   chmod 600 config/config.php
   ```

6. **Setup Cron Jobs**
   ```bash
   # Settlement processing (hourly)
   0 * * * * /usr/bin/php /var/www/payhub-production/cron/settlement.php >> /var/log/payhub-settlement.log 2>&1

   # Email queue (every minute)
   * * * * * /usr/bin/php /var/www/payhub-production/cron/email-queue.php >> /var/log/payhub-email.log 2>&1

   # Failover check (every 5 minutes)
   */5 * * * * /usr/bin/php /var/www/payhub-production/cron/failover-check.php >> /var/log/payhub-failover.log 2>&1
   ```

7. **Access Application**
   - Landing Page: `https://payhub.example.com`
   - Admin Login: `https://payhub.example.com/admin/login`
   - Default credentials: From installer (Stage 3)

---

## 📚 Project Structure

```
payhub-production/
├── public/                 # Web root
│   ├── index.php          # Main entry point
│   ├── api.php            # API endpoint
│   └── assets/            # CSS, JS, images
│
├── app/
│   ├── Core/              # Core classes (Database, Auth, Router, Logger)
│   ├── Classes/           # Business logic (Wallet, APIProxy, etc)
│   └── Controllers/       # Request handlers
│
├── views/                 # UI templates
│   ├── partials/          # Reusable components
│   ├── user/              # User pages
│   └── admin/             # Admin pages
│
├── install/               # Setup wizard
├── config/                # Configuration & schema
├── storage/               # Uploads & cache
├── logs/                  # Application logs
└── cron/                  # Background jobs
```

---

## 🔌 API Integration Points

### DataGifting (Primary)
```php
// Already configured in APIProxy class
$proxy->callDataGifting('services');
$proxy->processVTU('MTN', '08012345678', 1000, 'airtime');
```

### Paystack (Payment Gateway)
```php
$proxy->initPaystackTransaction($email, $amount, $metadata);
$proxy->verifyPaystackPayment($reference);
```

### DeepSeek AI
```php
$proxy->callAIChat($userId, 'Buy MTN airtime for 08012345678', $context);
```

---

## 💰 Core Features

### User Features
- ✅ User registration & authentication
- ✅ KYC verification (L0-L3 levels)
- ✅ Wallet management
- ✅ Airtime & data purchase
- ✅ Utility bill payments
- ✅ Transaction history
- ✅ 2FA/TOTP support
- ✅ API key generation

### Admin Features
- ✅ User management
- ✅ Transaction monitoring
- ✅ KYC approval workflow
- ✅ Wallet manual credit/debit
- ✅ Service routing configuration
- ✅ Pricing & commission management
- ✅ Audit logging
- ✅ System settings

### Merchant/Reseller Features
- ✅ Reseller portal
- ✅ API documentation
- ✅ Commission tracking
- ✅ Sub-user management
- ✅ Integration guides

---

## 🔐 Security

### Implemented
- 🔒 Bcrypt password hashing (cost 12)
- 🔒 TOTP 2FA authentication
- 🔒 CSRF token validation
- 🔒 SQL prepared statements
- 🔒 Server-side API key proxying
- 🔒 SSL/TLS enforcement
- 🔒 Rate limiting per user
- 🔒 Audit logging
- 🔒 Session hardening

### Recommended
- Use environment variables for secrets (not in config.php)
- Enable WAF (Web Application Firewall)
- Set up intrusion detection
- Regular security audits
- Keep PHP and dependencies updated

---

## 📊 Database Schema

### Core Tables
- `users` - User accounts with KYC tracking
- `wallets` - User wallet balances
- `transactions` - VTU/Bill payment records
- `payments` - Payment gateway records
- `api_keys` - Reseller API credentials
- `service_routing` - API provider routing
- `pricing_tiers` - Commission configurations
- `audit_logs` - Admin action tracking
- `email_queue` - Email delivery queue
- `api_logs` - API call history

---

## 🚀 Deployment

### Development Environment
```bash
cd payhub-production
php -S localhost:8000 -t public/
# Access at http://localhost:8000
```

### Production Environment
1. Use managed hosting (AWS, Azure, DigitalOcean, etc)
2. Enable HTTPS with valid SSL certificate
3. Configure database backups (daily)
4. Set up monitoring & alerting
5. Use CDN for static assets
6. Enable caching headers
7. Use environment variables for secrets
8. Set `APP_DEBUG = false`

### Docker Deployment
```dockerfile
FROM php:8.1-apache
RUN docker-php-ext-install pdo pdo_mysql curl mbstring openssl
COPY . /var/www/html
RUN a2enmod rewrite
EXPOSE 80
```

---

## 📈 Performance Optimization

- Database query optimization with indexes
- Response caching with TTL
- API request batching
- Static asset CDN delivery
- Database connection pooling
- Query logging for slow queries

---

## 🔄 API Endpoints

### Authentication
```
POST /api/auth/register
POST /api/auth/login
POST /api/auth/verify-2fa
```

### Wallet
```
GET  /api/wallet/balance
POST /api/wallet/fund
GET  /api/wallet/transactions
```

### Transactions
```
POST /api/transactions/airtime
POST /api/transactions/data
POST /api/transactions/bills
GET  /api/transactions/status/{ref}
```

### AI Assistant
```
POST /api/ai/chat
POST /api/ai/confirm
```

---

## 📞 Support & Maintenance

### Troubleshooting

**"Database connection failed"**
- Verify MySQL credentials in config.php
- Check database user permissions
- Ensure database exists

**"API rate limit exceeded"**
- Check user's rate limit setting in database
- Implement caching to reduce API calls
- Consider upgrading user's tier

**"Payment verification failed"**
- Check Paystack API keys in config
- Verify payment reference in database
- Review Paystack error logs

### Monitoring

Monitor these metrics:
- Transaction success rate (target: >98%)
- API response time (target: <500ms)
- Wallet balance accuracy
- Email delivery rate
- API provider health

---

## 📝 Logging

- **error.log** - Application errors
- **transaction.log** - Transaction records
- **api.log** - API call history
- **audit.log** - Admin actions

---

## 🔄 Backup & Recovery

```bash
# Daily database backup
0 2 * * * mysqldump -u root -p payhub_db | gzip > /backups/payhub_$(date +\%Y\%m\%d).sql.gz

# Backup configuration
0 3 * * * cp /var/www/payhub-production/config/config.php /backups/config_$(date +\%Y\%m\%d).php
```

---

## 📚 Additional Resources

- [API Documentation](./IMPLEMENTATION_PLAN.md)
- [Database Schema](./config/database.sql)
- [Security Guidelines](./SECURITY.md)
- [Troubleshooting Guide](./TROUBLESHOOTING.md)

---

## 📄 License

Proprietary - © 2024 PayHub Technologies. NDIC Insured & CBN Licensed.

---

## 🤝 Support

For issues, questions, or contributions:
- Email: support@payhub.ng
- Slack: [PayHub Dev Community](https://payhub-dev.slack.com)
- GitHub Issues: [Report Bug](https://github.com/payhub/payhub-production/issues)

---

**Last Updated**: May 23, 2026 | **Version**: 2.4.0-stable
