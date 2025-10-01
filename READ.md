#  Student Record Management System (SRMS)

**Individual Capstone Project**

A secure, web-based application built for administrators to manage student data using standard CRUD (Create, Read, Update, Delete) operations. This project is containerized using Docker Compose for easy setup and consistent deployment.

---

##  Technical Stack

| Component | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend** | PHP (8.2-Apache) | Server-side logic and processing. |
| **Database** | MySQL (8.0) | Persistent storage for student and admin data. |
| **Containerization** | Docker & Docker Compose | Packaging the application and database into isolated, portable environments. |
| **Frontend** | HTML/CSS (Minimal) | User interface for interaction and viewing. |

---

##  Features

* **Secure Admin Login:** Exclusive access portal for the administrator.
* **CRUD Functionality:** Full management of student records.
* **Data Fields:** Name, Roll Number, Email, Course, and Grades.
* **User-Friendly Interface:** Simple HTML interface for data viewing and interaction.
* **Containerized Setup:** Easy, one-command deployment via Docker Compose.

---

##  Setup and Installation Guide

### Prerequisites

You must have **Docker** and **Docker Compose** installed on your system.

### Step 1: Clone the Repository

Clone your project from GitHub (assuming you pushed it successfully):

```bash
git clone [https://github.com/gopilucky2000/srms-capstone.git](https://github.com/gopilucky2000/srms-capstone.git)
cd srms-capstone


1. Access the Application
Open your web browser and navigate to:

http://localhost/
2. Administrator Credentials
Use the following credentials to log in:

Field	Value
Username	admin
Password	password123

Export to Sheets
3. Workflow
Login using the credentials above.

Use the Dashboard (READ) to see all students.

Click "Add New Student" (CREATE).

Use the Edit and Delete links next to each record (UPDATE/DELETE).