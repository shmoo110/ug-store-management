# XAMPP Backend Setup Instructions

## 1. Install XAMPP
- Download XAMPP from https://www.apachefriends.org/
- Install XAMPP on your computer
- Start Apache and MySQL services from XAMPP Control Panel

## 2. Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `ug_store_management`
3. Import the SQL file: `backend/sql/create_database.sql`

## 3. Copy Backend Files
1. Copy the entire `backend` folder to `C:\xampp\htdocs\`
2. Your structure should be: `C:\xampp\htdocs\backend\`

## 4. Test Backend
- Visit: http://localhost/backend/api/auth.php
- You should see a blank page (no errors)

## 5. API Endpoints
- **Authentication**: `POST http://localhost/backend/api/auth.php`
- **Items**: `GET/POST/PUT/DELETE http://localhost/backend/api/items.php`
- **Requests**: `GET/POST/PUT http://localhost/backend/api/requests.php`

## 6. Frontend Integration
Update your React app to use these endpoints instead of localStorage:

```javascript
// Example API call
const response = await fetch('http://localhost/backend/api/items.php');
const items = await response.json();
```

## 7. Test Login
Use these credentials:
- **Admin**: name="admin", password="any"
- **Headmaster**: name="mr sifa", password="any"
- **Staff**: name="vera", password="any"

## 8. Database Connection
The backend connects to MySQL with these settings:
- Host: localhost
- Database: ug_store_management
- Username: root
- Password: (empty)

## Troubleshooting
- Ensure Apache and MySQL are running in XAMPP
- Check phpMyAdmin for database creation
- Verify file permissions in htdocs folder
- Check browser console for CORS errors