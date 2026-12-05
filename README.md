# St.Roselle — Campus Event Management System (CEMS)

St.Roselle is a web-based event management system for a campus community. Users can register an account, browse upcoming events, register for (or cancel) event participation, and organise their own events with poster uploads.

This repository is used for the **KK45103 Software Evolution Management** group project (UMS, Semester I 2026/2027).

| Release | Description |
|---|---|
| `v1.0` | Initial legacy baseline: the system as originally developed for the Web Engineering course |
| `v2.0` | Evolved system baseline after approved Change Requests (planned) |

## Features (v1.0)

- Account registration and login (passwords stored as bcrypt hashes)
- Browse approved events on the home page and view event details
- Register for / cancel registration to an event
- Create, edit and delete your own events, with up to 4 poster images
- View and remove participants of your events
- View events you have registered for
- Edit profile (name, phone, organisation, interests, profile picture) and change password

## Technology

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, vanilla JavaScript |
| Back end | PHP 8.2 (procedural, `mysqli`) |
| Database | MariaDB 10.4 / MySQL |
| Local server | XAMPP 8.2 (Apache + MariaDB + PHP) |

## Project structure

```
st-roselle/
├── cems_db.sql              Database schema + sample data (phpMyAdmin export)
└── code/
    ├── index.php            Home page: list of approved events
    ├── login.html / login.php
    ├── register.html / register.php
    ├── logout.php
    ├── profile.php          User dashboard (profile, my events, participated events)
    ├── create_event_form.php      Event creation form (included in profile.php)
    ├── handle_event_creation.php  Saves a new event
    ├── edit_event.php / update_event.php
    ├── delete_event.php
    ├── event_detail.php     Single event page with register/cancel button
    ├── register_event.php   AJAX endpoint: register / cancel participation
    ├── remove_participant.php     AJAX endpoint: organiser removes a participant
    ├── participated_events.php    Events the user registered for (included in profile.php)
    ├── update_password.php
    ├── db_connect.php       Database connection settings
    ├── css/                 Stylesheet, fonts and theme images
    ├── img/                 Site images
    └── uploads/             User-uploaded posters and profile pictures
```

## Setup (Windows + XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) (version 8.2 or newer).
2. Copy this whole folder into `C:\xampp\htdocs\` so that you have `C:\xampp\htdocs\st-roselle\code\index.php`.
3. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
4. Go to <http://localhost/phpmyadmin>, create a database named **`cems_db`**, select it, then use **Import** to load `cems_db.sql`.
5. If your MySQL user is not `root` with an empty password, edit the settings in `code/db_connect.php`.
6. Open <http://localhost/st-roselle/code/index.php> in your browser.

## Sample data

`cems_db.sql` contains dummy users and events for testing. You can also register a new account from the Register page.

## Team

| Role | Member |
|---|---|
| Codebase Custodian & Evolution Governance Architect | *(Member 1)* |
| Lead Comprehension & Reverse Engineering Analyst | *(Member 2)* |
| Lead SCM | *(Member 3)* |
