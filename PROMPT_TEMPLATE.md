# Template Prompt untuk Aplikasi Management System
## Berdasarkan Design & Fitur SIMR UNP

---

## 🎨 **Design System & UI Guidelines**

### **Framework & Teknologi Frontend**
- **CSS Framework**: Tailwind CSS (utility-first, responsive)
- **JavaScript**: Vanilla JS + jQuery (untuk DataTable, interaksi dinamis)
- **Charts**: Chart.js untuk visualisasi data
- **Icons**: Inline SVG atau icon library minimal
- **DataTable**: jQuery DataTable dengan pagination, search, dan export

### **Design Principles**
1. **Modern & Clean**: Minimalist design dengan spacing yang luas
2. **Card-based Layout**: Gunakan rounded corners (`rounded-xl`), shadow (`shadow-sm`)
3. **Color Palette**:
   - Primary: Blue (`#3B82F6` / `bg-blue-600`)
   - Success: Green (`#10B981` / `bg-green-600`)
   - Warning: Yellow/Orange (`#F59E0B` / `bg-yellow-500`)
   - Danger: Red (`#EF4444` / `bg-red-600`)
   - Gray scale untuk text dan borders
4. **Typography**: Text sizing dengan `text-xs`, `text-sm`, `text-base`, font-semibold untuk headings
5. **Spacing**: Consistent padding (`p-4`, `p-6`) dan gap (`gap-4`, `gap-6`)
6. **Responsive**: Mobile-first dengan breakpoint `md:`, `lg:`, hidden classes

### **UI Components Pattern**

#### **Dashboard Cards**
```html
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Label</p>
            <p class="text-3xl font-bold text-gray-800">123</p>
        </div>
        <div class="p-3 bg-blue-100 rounded-lg">
            <!-- Icon SVG -->
        </div>
    </div>
</div>
```

#### **Data Tables**
```html
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b">
        <h3 class="text-sm font-semibold text-gray-700">Title</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="dataTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Column</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <!-- rows with hover:bg-gray-50 -->
            </tbody>
        </table>
    </div>
</div>
```

#### **Forms**
```html
<form class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Label <span class="text-red-500">*</span></label>
        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" />
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm transition-colors">Submit</button>
</form>
```

#### **Badges & Status**
```html
<span class="px-2 py-0.5 rounded text-xs font-medium text-white bg-green-500">Active</span>
<span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">Draft</span>
```

#### **Tabs**
```html
<div class="flex space-x-2 border-b mb-4">
    <button class="tab-btn active px-4 py-2 text-sm font-medium border-b-2 border-blue-600 text-blue-600">Tab 1</button>
    <button class="tab-btn px-4 py-2 text-sm font-medium text-gray-500">Tab 2</button>
</div>
<div id="tab-1" class="tab-content">Content</div>
```

#### **Flash Messages**
```html
<div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4">
    <p class="text-sm">Success message</p>
</div>
```

---

## 🚀 **Fitur & Fungsionalitas**

### **Core Features Checklist**

#### **1. Authentication & Authorization**
- [x] Login/Logout dengan session
- [x] Role-based access control (RBAC): admin, user, manager, dll
- [x] Password hashing (bcrypt)
- [x] Session timeout otomatis
- [x] Middleware auth untuk protect routes
- [x] Redirect ke halaman sesuai role setelah login

#### **2. Dashboard**
- [x] Dashboard berbeda per role
- [x] Card statistik dengan icon dan angka besar
- [x] Chart visualisasi (pie, bar, line) menggunakan Chart.js
- [x] Quick actions / shortcuts
- [x] Recent activities / notifications

#### **3. CRUD Operations**
- [x] Create: Form dengan validasi client & server side
- [x] Read: DataTable dengan search, pagination, sorting
- [x] Update: Form edit dengan prepopulated data
- [x] Delete: Soft delete dengan konfirmasi
- [x] Bulk actions (optional)
- [x] Export to Excel/PDF

#### **4. Data Management**
- [x] Master data (users, categories, settings)
- [x] Transaction data dengan workflow
- [x] Relational data dengan JOIN queries
- [x] File upload (validation: type, size, storage)
- [x] Audit trail / log aktivitas

#### **5. Workflow & Status Management**
- [x] Multi-step workflow (draft → submit → review → approve)
- [x] Status tracking dengan visual indicator
- [x] Role-specific actions berdasarkan status
- [x] Rejection dengan alasan (notes)
- [x] History tracking

#### **6. Notification System**
- [x] In-app notifications (badge counter)
- [x] Notification list dengan read/unread
- [x] Mark as read functionality
- [x] Auto-generate notifications pada event tertentu
- [x] Email notification (optional)

#### **7. Reporting & Analytics**
- [x] Multiple report types
- [x] Filter by date range, category, unit, dll
- [x] Preview report di browser (DataTable)
- [x] Export to PDF dengan header/footer custom
- [x] Chart & visualization di report

#### **8. Advanced Features**
- [x] Search & filter (global + per kolom)
- [x] Sorting & pagination
- [x] Tabbed interface untuk detail page
- [x] Modal dialogs untuk quick actions
- [x] Responsive design (mobile-friendly)
- [x] Loading states & skeleton screens
- [x] Form validation dengan feedback
- [x] CSRF protection

---

## 🏗️ **Arsitektur & Struktur**

### **Backend Architecture** (PHP Custom MVC)

#### **Folder Structure**
```
app/
├── config/           # Database, constants
├── controllers/      # Business logic per module
│   ├── admin/        # Admin-specific controllers
│   └── ...
├── models/           # Database interaction
├── views/            # HTML templates
│   ├── layouts/      # Header, footer, sidebar
│   └── [module]/     # Views per module
└── helpers/          # Utility functions

core/
├── App.php           # Router
├── Controller.php    # Base controller
├── Model.php         # Base model
├── Database.php      # PDO connection
└── ...

public/
├── index.php         # Entry point
├── assets/           # CSS, JS, images
└── uploads/          # User-uploaded files

database/
└── schema.sql        # Database schema + dummy data
```

#### **Core Classes Pattern**

**Router** (`core/App.php`):
```php
- Parse URL
- Map to controller/method
- Support route parameters
- Hyphen-to-camelCase conversion
```

**Base Model** (`core/Model.php`):
```php
class Model {
    protected $table;
    protected $db;
    
    public function findAll() {}
    public function findById($id) {}
    public function insert($data) {}
    public function update($id, $data) {}
    public function delete($id) {}
    public function query($sql, $params) {}
}
```

**Base Controller** (`core/Controller.php`):
```php
class Controller {
    public function view($view, $data) {}
    public function redirect($url) {}
    public function post($key, $default) {}
    public function get($key, $default) {}
}
```

**Auth Helper**:
```php
class Auth {
    public static function login($userId, $role) {}
    public static function logout() {}
    public static function requireLogin() {}
    public static function requireRole($roles) {}
    public static function id() {}
    public static function role() {}
}
```

**Validation**:
```php
class Validation {
    public function validate($data, $rules) {}
    public function errors() {}
}
// Rules: required, email, min, max, integer, date, in:val1,val2
```

---

## 📝 **Prompt Template untuk Project Baru**

### **Format Prompt**

```markdown
Buatkan aplikasi web management system untuk [DOMAIN/TUJUAN] dengan spesifikasi:

## Fitur Utama
1. [Fitur 1 - detail singkat]
2. [Fitur 2 - detail singkat]
3. [Fitur 3 - detail singkat]
...

## Role & Akses
- **[Role 1]**: [Hak akses & fungsi]
- **[Role 2]**: [Hak akses & fungsi]
- **[Role 3]**: [Hak akses & fungsi]

## Workflow
```
[Status 1] → [Status 2] → [Status 3]
                ↓
           [Status Reject/Alternate]
```

## Teknologi Stack
- **Backend**: PHP >= 7.4, Custom MVC, PDO MySQL
- **Frontend**: Tailwind CSS, Vanilla JS/jQuery, Chart.js
- **Database**: MySQL/MariaDB
- **Libraries**: Dompdf (PDF), DataTables (table)

## Design Requirements
- Modern, clean, card-based UI dengan Tailwind CSS
- Responsive design (mobile-first)
- Dashboard dengan statistik card & chart visualisasi
- DataTable dengan search, filter, pagination, export
- Form dengan validation client & server side
- Notification system dengan badge counter
- Status badges dengan warna berbeda
- Tabbed interface untuk detail pages

## Arsitektur
- Custom MVC pattern (tanpa framework)
- Router dengan clean URL (mod_rewrite)
- Role-based access control (RBAC)
- Session-based authentication
- CSRF protection
- Audit trail / log aktivitas
- File upload dengan validasi

## Database Schema
[Jelaskan entitas utama dan relasi]:
- Tabel 1: [deskripsi & kolom utama]
- Tabel 2: [deskripsi & kolom utama]
...

## Deliverables
1. Struktur folder lengkap
2. Database schema SQL dengan dummy data
3. Semua controller, model, view per module
4. Authentication & authorization system
5. Dashboard per role dengan chart & statistik
6. CRUD lengkap untuk setiap entitas
7. Workflow management dengan status tracking
8. Reporting & PDF export
9. Notification system
10. Setup guide dalam markdown

## Kriteria Sukses
- Semua fitur berfungsi tanpa bug
- UI responsive dan konsisten
- Validasi form client & server
- Security best practices (hash, CSRF, sanitize)
- Kode clean, readable, dengan komentar
```

---

## 🎯 **Contoh Prompt Lengkap**

```markdown
Buatkan aplikasi web Sistem Manajemen Proyek (Project Management System) dengan spesifiksi:

## Fitur Utama
1. Manajemen proyek dengan milestone dan task
2. Assignment task ke team member
3. Time tracking dan progress monitoring
4. File sharing per project
5. Discussion board per project
6. Reporting dan analytics
7. Notification untuk deadline dan updates

## Role & Akses
- **Admin**: Kelola user, client, settings, view semua project
- **Project Manager**: Buat/edit project, assign task, approve timesheet, generate report
- **Team Member**: View assigned task, update progress, log time, upload file
- **Client**: View project progress (read-only), comment/feedback

## Workflow
```
Project: Draft → Active → On Hold → Completed → Archived
Task: To Do → In Progress → Review → Done
```

## Teknologi Stack
- **Backend**: PHP >= 7.4, Custom MVC, PDO MySQL
- **Frontend**: Tailwind CSS, Vanilla JS, jQuery, Chart.js
- **Database**: MySQL
- **Libraries**: Dompdf (PDF export), DataTables, FullCalendar

## Design Requirements
- Modern dashboard dengan card statistics (total projects, active tasks, team utilization)
- Kanban board untuk task management (drag-and-drop)
- Gantt chart untuk project timeline
- DataTable untuk list view dengan filter
- Tabbed detail page (overview, tasks, files, discussion, timesheet)
- Notification dropdown dengan unread badge
- Responsive mobile-first design
- Color-coded status badges

## Arsitektur
- Custom MVC dengan routing clean URL
- Session-based auth dengan role middleware
- File upload untuk project attachments
- CSRF token di semua form POST
- Soft delete untuk projects
- Audit log untuk semua major actions

## Database Schema
- users (id, nama, email, password, role, foto, is_active)
- projects (id, nama, client_id, manager_id, start_date, end_date, budget, status)
- tasks (id, project_id, judul, assigned_to, priority, status, deadline, progress)
- timesheets (id, task_id, user_id, tanggal, jam, deskripsi)
- files (id, project_id, nama_file, path, uploaded_by)
- discussions (id, project_id, user_id, message, parent_id)
- notifications (id, user_id, judul, pesan, jenis, is_read)

## Deliverables
1. Full MVC structure dengan semua core files
2. Database SQL dengan dummy data (5 projects, 20 tasks, 10 users)
3. Dashboard per role dengan chart & quick stats
4. CRUD projects, tasks, timesheets
5. Kanban board untuk task management
6. File upload/download per project
7. Discussion thread per project
8. Report: project summary, time tracking, team performance
9. PDF export untuk report
10. Notification system
11. Setup guide markdown

## Kriteria Sukses
- UI modern seperti Monday.com / Asana
- Smooth UX dengan loading states
- Real-time update (manual refresh OK)
- Mobile responsive
- Secure (bcrypt, CSRF, sanitize)
- Clean code dengan comment
- No major bugs
```

---

## 💡 **Tips Menggunakan Template**

1. **Be Specific**: Jelaskan domain dan use case dengan detail
2. **List All Roles**: Definisikan semua role dengan hak aksesnya
3. **Define Workflow**: Gambarkan alur status dan transisi
4. **Detail Database**: Sebutkan entitas utama dan relasi penting
5. **UI Reference**: Sebutkan app sejenis sebagai referensi design (jika ada)
6. **Prioritize Features**: Beri label [CRITICAL], [IMPORTANT], [NICE-TO-HAVE]
7. **Set Boundaries**: Jelaskan batasan (misalnya: "tanpa real-time websocket", "single tenant")
8. **Request Documentation**: Minta setup guide dan user manual dalam markdown

---

## 📚 **Key Patterns dari SIMR**

### **Security Patterns**
- CSRF token di semua form POST
- Password hashing dengan bcrypt
- Input sanitization (htmlspecialchars)
- Prepared statements (PDO) untuk SQL
- File upload validation (type, size, extension)
- Session timeout otomatis

### **UX Patterns**
- Flash message untuk feedback (success, error, warning)
- Confirmation dialog untuk delete/critical action
- Loading state pada submit button
- Disabled state untuk prevent double-submit
- Breadcrumb navigation
- Back to list button di form/detail

### **Data Patterns**
- Soft delete dengan flag is_active/deleted_at
- Timestamp (created_at, updated_at) di semua tabel transaksional
- Audit trail dengan user_id + timestamp
- Status enum untuk workflow tracking
- Foreign key constraints dengan ON DELETE behavior

### **Code Patterns**
- DRY: Helper functions untuk operasi umum
- Base classes (Model, Controller) untuk inheritance
- Config centralization (Config.php)
- Naming convention: camelCase method, snake_case DB column
- RESTful-like routing (list, detail, create, store, edit, update, delete)

---

*Template ini based on SIMR UNP v2.0 - Sistem Informasi Manajemen Risiko Universitas Negeri Padang*
