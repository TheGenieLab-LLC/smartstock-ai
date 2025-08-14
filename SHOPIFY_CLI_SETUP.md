# Alternative: Using Shopify CLI (if you want to start fresh)

## Install Shopify CLI
```bash
# Install Shopify CLI
npm install -g @shopify/cli @shopify/theme

# Or using Homebrew (Mac)
brew tap shopify/shopify
brew install shopify-cli
```

## Create New Shopify App (if starting fresh)
```bash
# Create new app
shopify app init smartstock-ai

# Choose:
# - PHP (Laravel)
# - Yes to create frontend
# - React

cd smartstock-ai
```

## Or Connect Existing App
```bash
# In your existing Laravel project
shopify app init

# This will add Shopify app configuration to existing project
```
