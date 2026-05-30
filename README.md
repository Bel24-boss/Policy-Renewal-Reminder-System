# Zimnat Policy Renewal Reminder System

## 1. Project Overview
The **Policy Renewal Reminder System** is a professional, enterprise-grade internal web application developed for **Zimnat Life Assurance**. It replaces manual spreadsheet tracking with a secure, centralized digital platform to manage insurance policy renewals, associated documents, and system users.

The system is built with a focus on security, scalability, and Role-Based Access Control (RBAC), ensuring that staff can efficiently track upcoming renewals and maintain compliance.

## 2. Key Features
- **Dashboard Analytics:** Visual overview of Total, Active, Expired, and Expiring policies.
- **Policy Management:** Complete CRUD (Create, Read, Update, Delete) for insurance policies.
- **Automated Alerts:** Detection of policies expiring within 30 days.
- **Document Management:** Secure upload and retrieval of policy-related documents (PDF, JPG, PNG).
- **RBAC Security:** Three distinct roles (Admin, Policy Officer, Viewer) with enforced permissions.
- **Audit Logging:** Comprehensive tracking of user actions for accountability.
- **Professional UI:** Clean, responsive executive dashboard with corporate insurance branding.

## 3. Technology Stack
- **Backend:** PHP 8.1+ (Strict OOP & MVC-inspired architecture)
- **Database:** MySQL / MariaDB (PDO Prepared Statements for Security)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Chart.js
- **Icons:** FontAwesome 6

## 4. Security Measures
- **SQL Injection Prevention:** 100% usage of PDO prepared statements.
- **Password Security:** Industry-standard `password_hash()` and `password_verify()`.
- **Role Enforcement:** Middleware-level authorization checks for all sensitive actions.
- **Safe File Uploads:** MIME-type validation, extension white-listing, and file renaming.
- **Session Protection:** Secure session management for authenticated users.

## 5. Role-Based Access Control (RBAC)
| Feature | Admin | Policy Officer | Viewer |
| :--- | :---: | :---: | :---: |
| View Dashboard | ✅ | ✅ | ✅ |
| Manage Policies | ✅ | ✅ | ❌ |
| Manage Users | ✅ | ❌ | ❌ |
| Upload Documents | ✅ | ✅ | ❌ |
| View Documents | ✅ | ✅ | ✅ |
| Delete Actions | ✅ | ✅ | ❌ |

## 6. Installation Instructions

### Prerequisites
- PHP 8.1 or higher
- MySQL / MariaDB
- Web server (Apache/Nginx/XAMPP/WAMP)

### Setup Steps
1. **Clone/Extract** the project to your web server's root directory.
2. **Database Setup:**
   - Open your database management tool (e.g., phpMyAdmin).
   - Create a new database named `zimnat_policy_system`.
   - Import the SQL schema file located at `/database/schema.sql`.
3. **Configuration:**
   - Open `/config/config.php`.
   - Update `DB_NAME`, `DB_USER`, `DB_PASS`, and `APP_URL` to match your local environment.
4. **Access the Application:**
   - Navigate to `http://localhost/zimnat_policy_system/public/index.php`.

## 7. Demo Accounts
| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | admin@zimnat.local | `Admin123!` |
| **Policy Officer** | officer@zimnat.local | `Officer123!` |
| **Viewer** | viewer@zimnat.local | `Viewer123!` |

## 8. Folder Structure Explanation
- `/app`: Main application logic (Controllers, Models, Services, Core classes).
- `/config`: Centralized settings and autoloader.
- `/database`: SQL schema and seed data.
- `/public`: Public entry point, CSS, JS, and Images.
- `/uploads`: Encrypted/renamed document storage.
- `/views`: Front-end templates and layouts.

## 9. Assumptions Made
- **Local Environment:** It is assumed the assessor will run this in a standard LAMP/WAMP/XAMPP environment.
- **File Storage:** Local filesystem is used for document storage (as per lightweight requirements) rather than cloud storage.
- **Session Timeout:** Default PHP session timeouts are assumed sufficient for this internal tool.
- **Currency:** All financial figures are assumed to be in USD ($) unless otherwise specified.

## 10. AI Usage Disclosure

This project was developed primarily through my own analysis, design, implementation, testing, and decision-making processes. Artificial Intelligence tools, including **Claude Opus 4**, were utilized as development assistants to support code suggestions, documentation refinement, debugging guidance, and productivity enhancement. All system requirements, business logic, architectural decisions, feature implementations, testing procedures, and final project outcomes were planned, reviewed, customized, and validated by me to ensure compliance with assessment requirements and project objectives.

## 11. Future Improvements
- Email/SMS notifications for upcoming renewals.
- Automatic policy number generation.
- Detailed PDF report generation for analytics.
- Multi-factor authentication (MFA).

---
*Developed for Zimnat Life Assurance Technical Assessment.*
