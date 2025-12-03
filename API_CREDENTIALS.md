# API Credentials & Postman Collection

## Default Admin Credentials

After running the seeder, you can login with:

**Admin User:**
- **Email:** `admin@lawfirm.com`
- **Password:** `password`
- **Role:** Admin

**Lawyer User:**
- **Email:** `lawyer@lawfirm.com`
- **Password:** `password`
- **Role:** Lawyer

**Staff User:**
- **Email:** `staff@lawfirm.com`
- **Password:** `password`
- **Role:** Staff

## How to Use Postman Collection

1. **Import Collection:**
   - Open Postman
   - Click "Import" button
   - Select `postman_collection.json` file
   - Collection will be imported with all endpoints

2. **Set Base URL:**
   - The collection uses variable `{{base_url}}` (default: `http://localhost:8000/api`)
   - You can change it in Collection Variables if your server runs on different port

3. **Authentication:**
   - First, run the **"Login"** request in Authentication folder
   - The token will be automatically saved to `{{auth_token}}` variable
   - All other requests will use this token automatically

4. **Testing:**
   - All requests are pre-configured with example data
   - Update the data as needed for your tests
   - Replace IDs (like `/contacts/1`) with actual IDs from your database

## API Base URL

Default: `http://localhost:8000/api`

Change in Postman:
- Click on Collection → Variables tab
- Update `base_url` value

## Authentication Flow

1. **Login** → Get token (auto-saved)
2. **Use token** → All protected endpoints use Bearer token automatically
3. **Logout** → Clear token (optional)

## Important Notes

- **Settings endpoints** require Admin role
- **Register endpoint** requires Admin role
- All other endpoints require authenticated user (any role)
- Token expires when user logs out or token is revoked

## Quick Start

1. Start Laravel server: `php artisan serve`
2. Import `postman_collection.json` into Postman
3. Run "Login" request with admin credentials
4. Token is automatically saved
5. Test any endpoint!

