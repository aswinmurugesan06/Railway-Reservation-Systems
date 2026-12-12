# RailReserve - Railway Ticket Reservation System

A complete, beginner-friendly full-stack Railway Ticket Reservation System built with **HTML5, CSS3, JavaScript, PHP, and MySQL** (designed for **XAMPP** on Windows).

---

## Folder Structure

```text
Railway-Ticket-Reservation-System/
├── frontend/
│   ├── index.html        # Home page with train search
│   ├── login.html        # User login page
│   ├── register.html     # User registration page
│   ├── trains.html       # Train search results
│   ├── booking.html      # Ticket booking & PNR confirmation
│   ├── dashboard.html    # User dashboard, stats & booking history
│   ├── style.css         # Navy blue & white responsive theme
│   └── script.js         # Shared API & auth helper functions
├── backend/
│   ├── db.php            # PDO MySQL connection & session helpers
│   ├── register.php      # User registration API
│   ├── login.php         # User login & session status API
│   ├── logout.php        # Session logout API
│   ├── search_trains.php # Train search & details API
│   ├── book_ticket.php   # Transactional ticket booking & PNR API
│   ├── booking_history.php # Dashboard stats & PNR search API
│   └── cancel_booking.php  # Transactional ticket cancellation API
├── database/
│   └── railway.sql       # MySQL schema + 10 sample trains + demo user
└── README.md
```

---

## How to Run Locally Using XAMPP (Windows)

1. **Install XAMPP** (if not already installed) and open the **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.
3. **Move or Copy the Project Folder** into `C:\xampp\htdocs\Railway-Ticket-Reservation-System`.
4. **Import the Database**:
   - Open `http://localhost/phpmyadmin` in your browser.
   - Click **Import** in the top menu.
   - Choose `database/railway.sql` and click **Go**.
   - This creates the `railway_reservation` database, all 4 tables (`users`, `trains`, `bookings`, `passengers`), 10 sample trains, and 1 demo user.
5. **Open the Application**:
   - Visit: `http://localhost/Railway-Ticket-Reservation-System/frontend/index.html`

---

## Sample Login Credentials

- **Email:** `demo@railway.com`
- **Password:** `password123`

*(You can also register a brand-new account on `register.html`.)*

---

## Testing Instructions

1. **Registration & Login**:
   - Go to `register.html`, create a new user, and verify you are redirected to `login.html`.
   - Log in with your new account (or `demo@railway.com` / `password123`).
2. **Train Search**:
   - On `index.html` or `trains.html`, search from `Mumbai` to `New Delhi` (or leave fields blank to view all 10 trains).
3. **Ticket Booking**:
   - Click **Book Now** on any train.
   - Select the number of passengers (1–6), enter their details, and verify the total fare updates automatically.
   - Click **Confirm Booking** and verify a unique **PNR** and seat numbers are displayed.
4. **Dashboard & Cancellation**:
   - Open `dashboard.html` to view your Total, Confirmed, and Cancelled booking counts.
   - Search for a booking by its **PNR**.
   - Click **Cancel** on a confirmed ticket and verify the status changes to `CANCELLED` and seats are released back to the train.

---

## GitHub Upload Instructions

```bash
git init
git add .
git commit -m "Initial commit: Railway Ticket Reservation System"
git branch -M main
git remote add origin https://github.com/<your-username>/Railway-Ticket-Reservation-System.git
git push -u origin main
```
