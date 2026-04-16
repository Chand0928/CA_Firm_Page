# CA Firm Web App Assignment - Separated Architecture

As required, the repository is fundamentally decoupled safely separating **Frontend (HTML/CSS/JS)** from the **Backend (Core PHP / MySQL)** completely.

## Project Structure
```text
CA_Firm_Page/
├── frontend/                     # Pure static client side
│   ├── index.html                # Main Landing Page containing the Inquiry form
│   ├── css/
│   │   └── style.css             # Frontend styling UI
│   └── js/
│       └── main.js               # Javascript handling fetch POST requests to Backend
│
└── backend/                      # Core PHP purely API and Admin server
    ├── api/
    │   └── submit_inquiry.php    # Receives POST from frontend and stores data
    ├── admin/                    # Protected Session-based Interface
    │   ├── login.php
    │   ├── logout.php
    │   ├── dashboard.php         # Analytics Overview
    │   ├── inquiries.php         # Table list
    │   ├── edit.php              # Status updating
    │   └── delete.php            
    ├── config/
    │   ├── db.php                # PDO Connection logic + prepared statements bindings
    │   └── database.sqlite       # Local automatic fallback database for reviewers testing
    ├── includes/
    │   ├── header.php
    │   └── footer.php
    ├── assets/                   # Admin panel internal styles
    │   └── css/
    │       └── style.css
    ├── Dockerfile                # Automatic Cloud deployment logic (Render.com)
    └── database.sql              # Clean Schema structure for MySQL manually if needed
```

## How to Run Locally

You need to establish two independent background servers using macOS's built-in abilities.

### Terminal 1: Start the Backend (PHP)
1. Navigate to the backend directory:
   ```bash
   cd backend
   ```
2. Run the PHP built-in server strictly on port `8000`:
   ```bash
   php -S localhost:8000
   ```
> After it starts, securely log in to your dashboard here: **`http://localhost:8000/admin/login.php`**
> Email: `admin@example.com`
> Password: `password123`

### Terminal 2: Start the Frontend
1. Navigate to the frontend directory:
   ```bash
   cd frontend
   ```
2. Start Python background server effortlessly on port `8080`:
   ```bash
   python3 -m http.server 8080
   ```
> Browse the public website where clients submit forms securely here: **`http://localhost:8080/index.html`**

## Technical Requirements Delivered
- **Core PHP Only:** Entire backend utilizes native PHP functions globally. 
- **Decoupled System:** The application communicates exclusively via modern stateless API.
- **Security:** Complete implementation of `PDO Prepared Statements` preventing any SQL injections natively globally.
- **Database:** Fully structured `admins` and `inquiries` normalized schema internally provided.
- **Sessions:** Protected dynamic admin routing validating active state tokens effortlessly before displaying content.
