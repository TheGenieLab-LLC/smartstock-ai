# 🚀 SmartStock AI Modernization Guide

Welcome to the SmartStock AI modernization! This guide will help you upgrade your application to use:

- ✅ **Laravel 12** - Latest framework with improved performance
- ✅ **Shopify Polaris** - Modern, accessible UI components  
- ✅ **App Bridge CDN** - Fast, embedded Shopify admin experience
- ✅ **Advanced ML** - Ensemble models with 85%+ accuracy

## 🏗️ Architecture Overview

```
SmartStock AI v2.0
├── Laravel 12 Backend        # API, Models, Jobs
├── React + Polaris Frontend   # Modern Shopify-native UI
├── FastAPI ML Service         # Advanced forecasting models
└── Redis + MySQL             # High-performance data layer
```

## 🚀 Quick Start

### 1. Install Dependencies

```bash
# Laravel dependencies
composer install

# Frontend dependencies  
npm install

# ML service dependencies
pip install -r ml-requirements.txt
```

### 2. Environment Setup

```bash
# Copy environment file
cp .env.modernization .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed sample data (optional)
php artisan db:seed
```

### 3. Start Development Services

```bash
# Option A: Docker (Recommended)
docker-compose -f docker-compose.dev.yml up

# Option B: Individual services
php artisan serve                    # Laravel (port 8000)
npm run dev                          # Frontend (Vite HMR)
cd ml-service && python main.py     # ML API (port 8001)
```

### 4. Run Tests

```bash
# Laravel tests
php artisan test

# Frontend tests
npm run test

# ML service tests
cd ml-service && python -m pytest
```

## 📁 Project Structure

```
smartstock-ai/
├── app/
│   ├── Console/Commands/          # Artisan commands
│   ├── Http/Controllers/          # API & web controllers
│   ├── Jobs/                      # Background jobs
│   ├── Models/                    # Eloquent models
│   └── Services/                  # Business logic
├── resources/
│   ├── js/
│   │   ├── components/            # React components
│   │   ├── pages/                 # Page components
│   │   └── utils/                 # Utilities
│   └── views/                     # Blade templates
├── tests/
│   ├── Feature/                   # Integration tests
│   └── Unit/                      # Unit tests
├── ml-service/
│   ├── main.py                    # FastAPI application
│   ├── models/                    # ML models
│   └── tests/                     # ML tests
└── docker-compose.dev.yml         # Development environment
```

## 🔧 Configuration

### Shopify App Setup

1. **Update app.toml** (if using Shopify CLI):
```toml
[application]
name = "SmartStock AI"
handle = "smartstock-ai"

[build]
automatically_update_urls_on_dev = true
dev_store_url = "your-dev-store.myshopify.com"

[access_scopes]
scopes = "read_products,read_orders,read_inventory,write_products"
```

2. **Configure webhooks**:
```bash
# Register webhooks
php artisan shopify:webhooks:register
```

### ML Service Configuration

The ML service supports multiple forecasting models:

- **Simple Moving Average** - Fast, basic predictions
- **Random Forest** - Feature-engineered predictions  
- **Prophet** - Seasonality and trend detection
- **Ensemble** - Combines all models for best accuracy

## 📊 Features

### Dashboard
- Real-time inventory metrics
- Forecast accuracy tracking
- Product performance analytics
- Reorder point recommendations

### Forecasting  
- 30-day predictions (all plans)
- 90-day predictions (Pro+)
- 365-day predictions (Enterprise)
- Confidence intervals
- Seasonal adjustments

### API Endpoints
- `GET /api/v1/forecasts` - List forecasts
- `POST /api/v1/forecasts/generate` - Generate new forecasts
- `GET /api/v1/analytics` - Performance metrics

## 🧪 Testing

We maintain 95%+ test coverage:

```bash
# Run all tests
composer test

# Run specific test suites
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Generate coverage report
php artisan test --coverage
```

## 🚀 Deployment

### Production Checklist

- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] ML service deployed
- [ ] Redis configured
- [ ] Shopify app published
- [ ] SSL certificates installed
- [ ] Monitoring configured

### Docker Production

```bash
# Build production images
docker-compose -f docker-compose.prod.yml build

# Deploy to production
docker-compose -f docker-compose.prod.yml up -d
```

## 🆘 Troubleshooting

### Common Issues

**Laravel 12 Migration Issues:**
```bash
# Clear config cache
php artisan config:clear
php artisan cache:clear

# Republish configs
php artisan vendor:publish --force
```

**Frontend Build Issues:**
```bash
# Clear node modules
rm -rf node_modules package-lock.json
npm install
```

**ML Service Issues:**
```bash
# Check Python version (3.11+ required)
python --version

# Reinstall dependencies
pip install -r ml-requirements.txt --force-reinstall
```

## 📚 Resources

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Shopify Polaris](https://polaris.shopify.com/)
- [Shopify App Bridge](https://shopify.dev/docs/apps/tools/app-bridge)
- [FastAPI Documentation](https://fastapi.tiangolo.com/)

## 🤝 Contributing

1. Create feature branch from `modernization-v2`
2. Write tests for new features
3. Ensure all tests pass
4. Submit pull request

## 📄 License

Same as original SmartStock AI license.
