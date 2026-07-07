# Chapter 2: Project Description

## 2.1 Introduction to the Main Project: JPNS-eReport
The JPNS-eReport system is an online activity reporting system designed specifically for the Sektor Sumber dan Teknologi Pendidikan at Jabatan Pendidikan Negeri Sarawak (JPNS). The primary objective of this project is to streamline and automate the process of recording, managing, and retrieving reports for various activities and programs held by the sector. 

## 2.2 System Architecture and Evolution
The project underwent a significant architectural transition during the development lifecycle:
- **Initial Architecture (Firebase):** Initially, the system was developed using a serverless architecture leveraging Firebase (Firestore). While this provided rapid prototyping capabilities, it presented long-term challenges regarding data relational complexity, query limitations for complex reporting, and cost-scaling concerns.
- **Current Architecture (Laravel & SQL):** To ensure robustness, maintainability, and advanced relational data management, the system was migrated to a robust Laravel backend with a structured SQL database (SQLite/MySQL). This transition involved redesigning the frontend templates using Laravel Blade components while ensuring secure user authentication and authorization.

## 2.3 Key Features and Functionalities
The JPNS-eReport system provides the following core functionalities:
1. **Automated Report Submission Workflow:** Users can seamlessly submit reports detailing `unit`, `program_name`, `program_date`, `description`, `objective`, and `full_report` narratives. 
2. **Media Integration:** A dedicated subsystem for uploading, managing, and associating relevant event images with specific reports.
3. **Dynamic Data Filtering:** The dashboard implements dynamic dropdowns that automatically populate based on submitted reports, ensuring accurate and real-time data visualization.
4. **Data Migration Tools:** Built-in capabilities to migrate historical data from the legacy Firebase system into the new relational SQL database, ensuring no loss of past activity records.
5. **PDF Export:** Functionality to export standardized reports into PDF formats for official record-keeping and distribution.

# Chapter 3: Overall Experience

## 3.1 Technical Skills Acquired
During the development and migration of the JPNS-eReport system, I gained extensive hands-on experience in full-stack web development. Key technical proficiencies developed include:
- **Backend Development:** Mastering the Laravel MVC framework, implementing RESTful controllers, creating database migrations and seeders, and managing routing.
- **Frontend Refactoring:** Transitioning raw HTML/JS assets into modular Blade templates and implementing dynamic interactive components using JavaScript.
- **Database Management:** Designing relational database schemas, executing complex SQL queries, and managing data migrations between disparate systems (NoSQL to SQL).
- **Deployment and Configuration:** Setting up live production environments, configuring environment variables, and ensuring secure deployment of the Laravel application.

## 3.2 Problem-Solving and Challenges
A significant portion of my industrial training involved troubleshooting and resolving technical hurdles. For instance, migrating historical report data from Firebase to Laravel required writing custom migration scripts and ensuring data integrity. Additionally, resolving UI/UX inconsistencies, such as adapting dashboard layouts and styling components with custom themes, enhanced my problem-solving skills in frontend styling.

## 3.3 Conclusion
The development of the JPNS-eReport system provided a comprehensive and practical learning experience. By successfully transitioning a legacy prototype into a scalable, secure, and fully functional full-stack application, I was able to apply theoretical computer science principles to solve real-world operational challenges at JPNS. This project not only automated critical workflows for the organization but also solidified my professional capabilities as a software developer.
