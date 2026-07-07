# Software Requirement Specification (SRS)
**Project Name:** JPNS-eReport  
**Prepared For:** Sektor Sumber dan Teknologi Pendidikan, Jabatan Pendidikan Negeri Sarawak (JPNS)  

---

## 1. Introduction

### Purpose of this Document
The purpose of this document is to clearly define and describe the software requirements for the **JPNS-eReport** system. It serves as a comprehensive blueprint outlining the system's intended behavior, functional and non-functional requirements, design constraints, and overall scope. This document is intended for stakeholders, developers, testers, and project managers to ensure a shared understanding of the final software product.

### Scope of this document
This document covers the complete lifecycle requirements of the JPNS-eReport application. The system's primary objective is to streamline and automate the process of recording, managing, and retrieving reports for various activities and programs held by the sector. It provides significant value to the organization by eliminating manual reporting bottlenecks, centralizing data, and offering real-time dashboard analytics. The project was developed as part of an Industrial Training program, utilizing open-source web technologies to minimize development costs.

### Overview
JPNS-eReport is a web-based activity reporting system built on a robust Laravel framework and SQL database architecture (transitioned from an initial Firebase serverless model). It features an intuitive web interface for staff to submit detailed programmatic reports, upload related media, and a comprehensive administrative dashboard for data visualization, dynamic filtering, and performance tracking.

---

## 2. General Description
The JPNS-eReport system is tailored for use by the staff and administrators of JPNS. 
- **User Objective:** To securely and efficiently submit, manage, and review programmatic activity reports.
- **User Characteristics:** Users range from administrative staff submitting routine reports to managers analyzing overall operational performance and expenditures.
- **Features & Benefits:** The system transitions the department from manual or fragmented report tracking to a unified digital platform. Features include a dynamic dashboard, automated report submission workflows, dynamic unit dropdown filtering, custom dark mode aesthetics, and data migration utilities.

---

## 3. Functional Requirements
The system must perform the following core operations:

1. **User Authentication & Authorization:**
   - The system must securely authenticate users before granting access to the reporting modules or dashboard.
   - Different permission levels (e.g., admin vs. standard staff) must be supported.

2. **Automated Report Submission Workflow:**
   - The system must allow users to submit reports containing specific fields: `unit`, `program_name`, `program_date`, `description`, `objective`, and `full_report` narratives.
   - The system must validate inputs before saving them to the SQL database.

3. **Media Integration & Management:**
   - The system must allow users to upload, store, and manage event images associated with specific activity reports.

4. **Dynamic Dashboard Analytics:**
   - The system must aggregate submitted report data to display analytics, including financial metrics (e.g., Total Audited Spend in MYR) and category breakdowns.
   - The system must feature dynamic dropdown filters that automatically populate based only on units with submitted reports.

5. **PDF Export functionality:**
   - The system must allow users to export specific reports into a standardized PDF format for official offline record-keeping and distribution.

6. **Legacy Data Migration:**
   - The system must include a mechanism to securely import historical report data from the legacy Firebase (Firestore) database into the current relational SQL database.

---

## 4. Interface Requirements
- **User Interface (UI):** The application relies on a web-based interface built with modern web standards (HTML5, CSS3, JavaScript) and integrated via Laravel Blade components.
- **Aesthetics & Theme:** The UI must adhere to a modern design aesthetic, incorporating a responsive layout, custom category breakdown styling, and a functional dark mode theme utilizing semantic Material-UI theme tokens.
- **Communication Interfaces:** The backend communicates with the frontend via standard HTTP/HTTPS protocols and RESTful patterns for form submissions and dynamic data fetching.

---

## 5. Performance Requirements
- **Response Time:** Dashboard analytics and standard report retrieval should execute swiftly, ensuring minimal wait times for the end user.
- **Database Execution (Dynamic):** The system must execute complex SQL queries and relational joins efficiently, particularly when generating the dynamic unit dropdowns and dashboard metrics.
- **Capacity (Static):** The system must be capable of storing years of historical report data and associated media uploads without degrading general application performance.

---

## 6. Design Constraints
- **Framework Limitation:** The backend architecture must be strictly developed using the Laravel MVC (Model-View-Controller) framework (PHP).
- **Database Constraint:** Data must be stored in a structured SQL relational database (SQLite/MySQL), explicitly moving away from NoSQL solutions like Firebase.
- **Environment and Security:** Configuration variables (such as database credentials and application keys) must be strictly maintained in `.env` files and securely excluded from version control systems (Git) to prevent exposure.

---

## 7. Non-Functional Attributes
- **Security:** The system must implement robust session management, secure routing, and database protection against common vulnerabilities (e.g., SQL injection, CSRF attacks) inherently provided by Laravel.
- **Reliability & Data Integrity:** Ensure that the data migration from Firebase to SQL maintains complete data integrity without loss of historical records.
- **Scalability:** The relational database schema must be designed to accommodate future expansions, such as adding new reporting fields or expanding to other departments.
- **Usability:** The interface must be highly intuitive, ensuring that staff members require minimal training to navigate the application and submit reports.

---

## 8. Preliminary Schedule and Budget
- **Schedule:** Developed iteratively over the duration of the developer's Industrial Training period, encompassing planning, prototyping (Firebase), migration (Laravel), frontend polishing, and live deployment phases.
- **Budget:** Built primarily utilizing open-source and free-tier technologies (Laravel, PHP, MySQL/SQLite, HTML/CSS/JS). The budget is constrained to standard server hosting and domain registration costs for live deployment.

---

## 9. Appendices
- **JPNS:** Jabatan Pendidikan Negeri Sarawak
- **MVC:** Model-View-Controller (A software design pattern)
- **SQL:** Structured Query Language
- **CSRF:** Cross-Site Request Forgery
- **SRS:** Software Requirement Specification

---

## 10. Conclusion
Software development requires a well-structured Software Requirement Specification (SRS). It helps stakeholders communicate, provides a roadmap for development teams, guides testers in creating effective test plans, guides maintenance and support employees, informs project management decisions, and sets customer expectations. The SRS document helps ensure that the software meets functional and non-functional requirements, resulting in a quality product on time and within budget. This document specifically ensures the successful deployment and maintainability of the JPNS-eReport system.
