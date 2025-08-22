# Demo Instructions - Multi-Organization Contacts and Notes Application

## 🚀 Quick Start Demo

### 1. Start the Application
```bash
# In the project directory
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. Access the Application
Open your browser and navigate to: `http://127.0.0.1:8000`

### 3. Demo Credentials
The application comes with pre-seeded demo data:

**Admin User (Full Access):**
- Email: `admin@example.com`
- Password: `password`
- Role: Admin (can manage everything)

**Member User (Limited Access):**
- Email: `member@example.com`
- Password: `password`
- Role: Member (view contacts, manage own notes only)

## 🎯 Demo Walkthrough

### Step 1: Authentication
1. Navigate to `/login`
2. Use admin credentials: `admin@example.com` / `password`
3. You'll be redirected to the dashboard

### Step 2: Organization Management
1. **View Current Organization**: See "Demo Organization" as your active org
2. **Create New Organization**: 
   - Click "Create Organization"
   - Enter name: "Test Corp"
   - Click "Create"
3. **Switch Organizations**: Use the organization switcher to toggle between orgs

### Step 3: Contact Management
1. **View Contacts**: Navigate to `/contacts` to see existing demo contacts
2. **Create Contact**:
   - Click "Create Contact"
   - Fill in details (try using an existing email to test duplicate detection)
   - Upload an avatar image
   - Submit
3. **Test Duplicate Email**: Try creating a contact with `john@demo.com` (should get 422 error)
4. **View Contact Details**: Click on any contact to see full details

### Step 4: Notes and Custom Fields
1. **Add Notes**: On any contact detail page, add a note
2. **Custom Fields**: Add key/value pairs (e.g., "Department" = "Engineering")
3. **Edit/Delete**: Test CRUD operations on notes and custom fields

### Step 5: Advanced Features
1. **Duplicate Contact**: Use the duplicate button to copy a contact (email will be null)
2. **Search**: Use the search bar to find contacts by name or email
3. **Avatar Management**: Upload and manage contact avatars

## 🔍 Testing Key Features

### ✅ Organization Isolation
- Create contacts in different organizations
- Switch between organizations
- Verify contacts are properly scoped

### ✅ Duplicate Email Handling
- Try to create a contact with an existing email
- Should receive 422 response with specific JSON payload
- Check logs for "duplicate_contact_blocked" entries

### ✅ Data Scoping
- Contacts, notes, and meta fields are all organization-scoped
- Users can only access data within their current organization

### ✅ Role-based Access
- Admin user (`admin@example.com`) has Admin role with full access
- Member user (`member@example.com`) has Member role with limited access
- Test both roles to see different permission levels

## 🧪 Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --filter="DuplicateEmailTest"
php artisan test --filter="CrossOrgIsolationTest"

# Run with coverage (if configured)
php artisan test --coverage
```

## 🐛 Troubleshooting

### Common Issues
1. **Database Errors**: Run `php artisan migrate:fresh --seed`
2. **Frontend Build Issues**: Run `npm run build`
3. **Storage Issues**: Run `php artisan storage:link`
4. **Permission Issues**: Check file permissions on storage directory

### Health Check
Visit `/healthz` to verify the application is running correctly.

## 📱 Frontend Features

- **Responsive Design**: Works on desktop and mobile
- **Modern UI**: Clean, minimal black and white design
- **TypeScript**: Full type safety throughout
- **Inertia.js**: Seamless SPA experience

## 🔐 Security Features

- **Organization Isolation**: Strict data scoping
- **Form Validation**: Server-side validation for all inputs
- **Authorization**: Role-based access control
- **Session Management**: Secure organization context

---

**Demo Duration**: 10-15 minutes  
**Key Learning**: Multi-tenant architecture and data isolation  
**Technical Highlights**: Laravel 12, React 19, TypeScript, Inertia.js
