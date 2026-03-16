# PHP Question & Answer Web Application

This project is a lightweight **Question & Answer web application** built using **PHP, MySQL, HTML, and JavaScript**.  
It demonstrates core backend web development concepts including **MVC architecture, database interaction, authentication workflows, and AJAX-based dynamic updates**.

The application allows users to create accounts, sign in, search for questions, and submit new questions through a simple web interface.

The goal of the project was to practice building a small full-stack web application while learning how server-side logic, databases, and client-side interactions work together.

---

# Technologies Used

The project uses the following technologies:

- **PHP** – server-side application logic
- **MySQL** – relational database for storing users and questions
- **HTML** – page structure and layout
- **JavaScript (AJAX)** – dynamic updates without page reload
- **MVC Design Pattern** – separation of application logic and user interface

---

### controller.php

Acts as the **central controller** and entry point for the application.

Responsibilities include:

- Handling incoming requests
- Processing user login and signup
- Connecting to the database
- Executing queries
- Determining which view should be displayed

---

### view_startpage.php

Provides the **authentication interface** where users can:

- Create a new account
- Log in to the application

This page demonstrates form handling and server-side validation.

---

### view_mainpage.php

Displays the **main application interface** once a user is logged in.

Users can:

- Search for questions
- Submit new questions
- View results dynamically

AJAX requests are used to communicate with the controller so that content updates without refreshing the page.

---

# Key Concepts Demonstrated

### MVC Architecture

The project follows a simplified **Model–View–Controller structure**, separating:

- **Controller** → application logic and routing
- **Views** → user interface
- **Database interactions** → handled by the controller

This separation improves code organization and maintainability.

---

### Server-Side Development

PHP is used to process:

- User authentication
- Form submissions
- Database queries
- Application routing

This project demonstrates how server-side code controls application behavior and page flow.

---

### Database Integration

The application connects to a MySQL database using **MySQLi**.

Example connection:

```php
$conn = mysqli_connect('localhost', 'your_db_username', 'your_db_password', 'your_db_name');
```
---

### Database Queries

Database queries are used to:

- Validate users
- Store questions
- Search and retrieve questions

---

### AJAX Communication

JavaScript is used to send asynchronous requests to the server.

This allows the application to:

- Search questions dynamically
- Submit questions without refreshing the page
- Update page content in real time

---

### Authentication Workflow

The project includes a simple authentication flow where users can:

- Create an account
- Log in with their credentials
- Access the main application page after authentication

---

## Running the Application

To run the project you need a **PHP server environment with MySQL**.

Recommended environments:

- XAMPP
- MAMP
- WAMP
- LAMP

---

## Skills Demonstrated

This project demonstrates practical experience with:

- PHP backend development
- Database-driven web applications
- MVC architecture
- AJAX-based client–server communication
- User authentication workflows
- Full-stack application structure