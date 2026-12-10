# Production Deployment Guide (`family-app` + `family_tree_mobile`)

## 1. Laravel Backend (`family-app`)

### Server Requirements
- PHP **8.3+** or **8.4** with extensions: `pdo_mysql`, `openssl`, `mbstring`, `curl`, `fileinfo`, `intl`, `gd`, `zip`, `exif`
- MySQL 8.0+ or MariaDB 10.4+
- Composer 2.x, Node.js 20+ (for building Vite assets)
- HTTPS reverse proxy (Nginx or Apache pointing document root to `public/`)

### Production `.env` Configuration
Copy `.env.example` to `.env` and set production values:
```dotenv
APP_NAME="Salman Family Tree"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.salmanfamily.ng

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=familytree_prod
DB_USERNAME=familytree_user
DB_PASSWORD=STRONG_UNIQUE_DB_PASSWORD

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-user
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS="noreply@salmanfamily.ng"

SANCTUM_TOKEN_EXPIRATION=10080
CORS_ALLOWED_ORIGINS=https://salmanfamily.ng,https://admin.salmanfamily.ng
```

### Deploy Commands
```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force

# Create your production Super Admin (DO NOT run demo UserSeeder in production)
php artisan app:create-admin --name="Your Name" --email="admin@salmanfamily.ng" --role=super_admin

# Cache config, routes, events, and Blade views for production performance
php artisan optimize
```

### Background Worker (Supervisor / systemd)
Run a persistent queue worker for notifications/jobs:
```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

---

## 2. Flutter Mobile App (`family_tree_mobile`)

### Android Release Keystore Setup
1. Generate a private upload keystore (store safely outside Git):
   ```powershell
   keytool -genkey -v -keystore upload-keystore.jks -keyalg RSA -keysize 2048 -validity 10000 -alias upload
   ```
2. Copy `android/key.properties.example` to `android/key.properties` and fill in your keystore path, alias, and passwords (`android/key.properties` and `*.jks` are gitignored).

### Build Production Android App Bundle (Google Play) or APK
```powershell
flutter pub get
flutter build appbundle --release `
  --dart-define=API_BASE_URL=https://api.salmanfamily.ng/api `
  --dart-define=ENABLE_DEMO_DATA=false
```
Or for a direct release APK:
```powershell
flutter build apk --release `
  --dart-define=API_BASE_URL=https://api.salmanfamily.ng/api `
  --dart-define=ENABLE_DEMO_DATA=false
```

### Production Guarantees Enabled Automatically in Release Builds
- Prototype demo seeding (`PrototypeData`) and static demo `Chats` are automatically disabled (`ENABLE_DEMO_DATA=false`).
- Unauthenticated launches open `/auth` directly; expired `401` tokens are cleared automatically from encrypted storage (`flutter_secure_storage`).
- Android release manifest enforces HTTPS-only traffic (cleartext HTTP is restricted to `debug` builds only) and runs R8 code shrinking + obfuscation under `ng.salmanfamily.app`.
