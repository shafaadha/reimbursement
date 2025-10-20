#Reimbursement Management System

A web-based reimbursement application built using **CodeIgniter3 (backend)** and **Vue.js (frontend)**.
This project supports reimbursement submissions, approval flow, and email notifications.

## Features
- Employee reimbursement submission form
- Manager approval system
- Email notification (queued & sent asynchronously)
- RESTful API between Vue.js frontend and CI3 backend
- Role-based authentication

## Architecture Overview
- **Frontend:** Vue.js handles UI, routing, and API requests.
- **Backend:** CodeIgniter 3 provides REST API and email queue handling.
- **Database:** Stores reimbursement data, users, logs, and queued emails.


## Design Rationale
- **Email Queue:** To avoid delay during form submission, emails are queued in the `email_queue` table and processed asynchronously by a worker or cron job.
- **CI3 + Vue.js Separation:** Frontend and backend are loosely coupled, improving maintainability.
- **RESTful API:** Enables future scalability, such as mobile app integration.


## Setup Installation
### Backend(CodeIgniter3)
1. Clone this repostiory
2. Configure database in application/config/database.php
3. Configure dummy SMTP in application/config/email.php
4. Import the database schema
5. Run the development server

### Frontend(Vue.js)
1. cd ../frontend
2. npm install
3. npm run dev


