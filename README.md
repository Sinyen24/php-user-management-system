# 👥 PHP User Management System

A simple user management system developed as part of a web development class practical.

The project demonstrates basic PHP form processing, HTML/CSS interface design, input validation, and file-based data storage using CSV files.

## ✨ Features

- Display registered users
- Add new users through a web form
- Delete existing users
- Validate user input
- Store user records in a CSV file
- Automatically update the displayed user list

## 🛠️ Technologies Used

- PHP
- HTML
- CSS
- CSV File Handling
- WAMP Server

## 📁 Project Structure

```text
php-user-management-system/
├── add_user.php
├── delete_user.php
├── index.php
├── form.css
├── style.css
├── users.csv
├── screenshots/
└── README.md
```

## ⚙️ How It Works

### User List

The main page reads user information stored in `users.csv` and displays the records in a table.

### Add User

Users can enter their information through a form. PHP processes the submitted data and stores the new record in the CSV file.

### Delete User

Existing user records can be removed through the delete functionality.

## 🖥️ Screenshots

### User List

![User List](screenshots/UserList.png)

### Add User

![Add User](screenshots/AddUser.png)

### Delete User

![Delete User](screenshots/DeleteUser.png)

## 🚀 How to Run

This project requires a local PHP server environment such as WAMP or XAMPP.

Using WAMP:

1. Copy the project folder into the WAMP `www` directory.
2. Start the Apache server through WAMP.
3. Open your browser.
4. Navigate to the project through `localhost`.

## 📚 What I Learned

Through this practical project, I gained experience in:

- Building basic dynamic web pages using PHP
- Processing HTML form submissions
- Reading and writing data using CSV files
- Implementing basic input validation
- Displaying stored data dynamically
- Implementing add and delete operations
- Styling web pages using CSS
- Running PHP applications using a local web server

## ℹ️ Project Note

This project was developed as a class practical exercise to strengthen my understanding of fundamental PHP and web development concepts.
