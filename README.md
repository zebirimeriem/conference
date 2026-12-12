# Conference Website

A website for a scientific conference, built from scratch as a web development mini-project. Visitors can read about the conference, register, and contact the organizers. Organizers log in to an admin area to manage everything.

## Features

**For visitors**
- Home page with a countdown to the conference
- Information pages, speakers, team, gallery and FAQ
- Registration form (the student enrollment certificate upload is optional)
- Contact form

**For organizers**
- Secure login
- Dashboard with an overview
- Management of registrations and contact messages

## Technologies

- HTML, CSS, JavaScript, jQuery
- PHP (using PDO to talk to the database)
- MySQL / SQL
- Git and GitHub

## How to run it on your computer

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\` and name it `conference`.
3. Open `http://localhost/phpmyadmin` and create a database named `conference_db`.
4. Import the file `database/conference_db.sql` into that database.
5. Check the database settings in `[your config/connection file, e.g. includes/db.php]`.
6. Open `http://localhost/conference` in your browser.

## Organizer login

Go to `http://localhost/conference/admin`.
Test account: `[email or username]` / `[password]`

## Project structure

```
conference/
├── admin/        organizer pages (login, dashboard, management)
├── includes/     shared files (database connection, header, footer, functions)
├── css/          styles
├── js/           scripts
├── images/       pictures
└── database/     SQL file of the database
```

## Author

Meriem, Computer Science student, Université Abdelhamid Mehri Constantine 2.