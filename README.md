<div align="center">

# 🗳️ TvojGlas

### Every voice matters.

A student voting platform where every opinion counts.

![Status](https://img.shields.io/badge/Status-Completed-brightgreen?style=for-the-badge)
![Project](https://img.shields.io/badge/Type-School%20Project-blue?style=for-the-badge)

<br>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter%204-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

</div>

---

## 📑 Table of Contents

- [About](#-about)
- [Academic Information](#-academic-information)
- [Project Status and Context](#-project-status-and-context)
- [Features](#-features)
- [Technologies](#-technologies)
- [Installation](#-installation)
- [Database](#-database)
- [Architecture](#-architecture)
- [Routes](#-routes)
- [How It Works](#-how-it-works)
- [Validation Rules](#-validation-rules)
- [Security](#-security)
- [User Interface](#-user-interface)
- [Known Limitations and Possible Improvements](#-known-limitations-and-possible-improvements)
- [Author](#-author)
- [License](#-license)

## 📌 About

**TvojGlas** ("Your Voice" / "Your Vote") is a web application that gives students a place to vote on questions and topics related to their faculty.

Administrators create polls and verify student accounts. Verified students cast one vote per poll and follow the results. The user interface is in **Montenegrin**; this documentation is in English.

## 🎓 Academic Information

- **School:** Srednja elektrotehnička škola „Vaso Aligrudić“
- **Educational Program:** Web and Mobile Application Development Technician
- **Grade:** 4th Year
- **Subject:** Web Application Development 2
- **Academic Year:** 2026/2027
- **Author:** Miloš Vidaković

## ✅ Project Status and Context

The project is **completed**.

> **Please note:** TvojGlas is a **school project**, designed and developed by one person, **Miloš Vidaković**, within a **short time frame**.

Because time was limited, the work focused on a complete and reliable core: registration, account verification, poll management, voting and results. Features outside that core are listed under [Known Limitations and Possible Improvements](#-known-limitations-and-possible-improvements).

## ✨ Features

| Feature                         | Guest | Student | Administrator |
| ------------------------------- | :---: | :-----: | :-----------: |
| View the welcome page           |  ✅   |   ✅    |      ✅       |
| Register an account             |  ✅   |    –    |       –       |
| Log in (verified accounts only) |  ✅   |    –    |       –       |
| View polls and results          |   –   |   ✅    |      ✅       |
| View own profile                |   –   |   ✅    |      ✅       |
| Vote, once per poll             |   –   |   ✅    |       –       |
| Create polls with 2–10 options  |   –   |    –    |      ✅       |
| Close active polls              |   –   |    –    |      ✅       |
| Delete closed polls             |   –   |    –    |      ✅       |
| List and filter students        |   –   |    –    |      ✅       |
| Verify student accounts         |   –   |    –    |      ✅       |

## 🛠 Technologies

| Part                    | Technology                                         |
| ----------------------- | -------------------------------------------------- |
| Backend                 | PHP 8.2, CodeIgniter 4.7.7                         |
| Database                | MySQL (MariaDB 10.4, as bundled with XAMPP)        |
| Frontend                | HTML5, CSS3 and a small amount of plain JavaScript |
| Local server            | XAMPP (Apache)                                     |
| Database administration | phpMyAdmin                                         |
| Version control         | Git                                                |

No CSS or JavaScript frameworks are used. CodeIgniter is included in the `system/` folder, so **Composer is not needed** to run the application.

## 🚀 Installation

The project was developed and run locally with **XAMPP**.

### Requirements

- XAMPP with **PHP 8.2 or newer**
- PHP extensions `intl`, `mbstring` and `mysqli`
- Apache with `mod_rewrite` enabled

### Steps

1. **Copy the project** into the XAMPP `htdocs` folder and name the folder `tvojglas`:

   | System  | Path                         |
   | ------- | ---------------------------- |
   | Linux   | `/opt/lampp/htdocs/tvojglas` |
   | Windows | `C:\xampp\htdocs\tvojglas`   |

2. **Start Apache and MySQL** from the XAMPP control panel. On Linux you can also use:

   ```bash
   sudo /opt/lampp/lampp start
   ```

3. **Create the database** by following [Creating the database in phpMyAdmin](#creating-the-database-in-phpmyadmin).

4. **Check the configuration:**
   - `app/Config/Database.php`: host, username, password and database name
   - `app/Config/App.php`: `$baseURL`, which must match the project folder

   Values set in the `.env` file override the values in these files.

5. **Make `writable/` writable** by the web server. Sessions, logs and cache are stored there.

6. **Open the application:** <http://localhost/tvojglas/public/>

7. **Create the first administrator** by following [Creating the first administrator](#creating-the-first-administrator).

## 🗄 Database

The database is named **`tvojglas_db`**. It was created manually in **phpMyAdmin**, using the **MySQL** server that comes with XAMPP. The project therefore has no CodeIgniter migrations or seeders, and the SQL below is the reference for its structure.

### Overview

| Table          | Purpose                            |
| -------------- | ---------------------------------- |
| `users`        | Student and administrator accounts |
| `polls`        | Polls and their status             |
| `poll_options` | The options offered in each poll   |
| `poll_votes`   | Votes cast by students             |

All tables use the InnoDB engine, which supports the transactions and row locks used by the application, and the `utf8mb4` character set, which supports letters such as č, ć, š, ž and đ.

### Relationships

```mermaid
erDiagram
    users ||--o{ poll_votes : "casts"
    polls ||--o{ poll_options : "offers"
    polls ||--o{ poll_votes : "receives"
    poll_options ||--o{ poll_votes : "is chosen in"

    users {
        int id PK
        varchar username UK
        varchar fullName
        varchar passwordHash
        enum role
        tinyint isVerified
        datetime createdAt
        datetime updatedAt
    }
    polls {
        int id PK
        varchar title
        text description
        enum status
        datetime createdAt
        datetime updatedAt
    }
    poll_options {
        int id PK
        int pollId
        varchar optionText
        datetime createdAt
    }
    poll_votes {
        int id PK
        int pollId
        int optionId
        int userId
        datetime votedAt
    }
```

These relationships are **logical**: the tables do not define `FOREIGN KEY` constraints. The application keeps the data consistent by checking that an option belongs to its poll before saving a vote, and by deleting a poll with its options and votes in one transaction.

### Table `users`

| Column         | Type                     | Default        | Description                                    |
| -------------- | ------------------------ | -------------- | ---------------------------------------------- |
| `id`           | INT UNSIGNED             | auto increment | Primary key                                    |
| `username`     | VARCHAR(50)              | –              | Unique username used to log in                 |
| `fullName`     | VARCHAR(100)             | –              | First and last name                            |
| `passwordHash` | VARCHAR(255)             | –              | Password hash, never the plain password        |
| `role`         | ENUM('admin', 'student') | `student`      | User role                                      |
| `isVerified`   | TINYINT(1)               | `0`            | `1` once an administrator verifies the account |
| `createdAt`    | DATETIME, nullable       | current time   | Registration time                              |
| `updatedAt`    | DATETIME, nullable       | current time   | Updated automatically on every change          |

### Table `polls`

| Column        | Type                     | Default        | Description                                    |
| ------------- | ------------------------ | -------------- | ---------------------------------------------- |
| `id`          | INT                      | auto increment | Primary key                                    |
| `title`       | VARCHAR(255)             | –              | Poll title                                     |
| `description` | TEXT                     | –              | Poll description                               |
| `status`      | ENUM('active', 'closed') | `active`       | Only active polls accept votes                 |
| `createdAt`   | DATETIME                 | current time   | Creation time                                  |
| `updatedAt`   | DATETIME                 | current time   | Set by the application when the poll is closed |

### Table `poll_options`

| Column       | Type         | Default        | Description                                  |
| ------------ | ------------ | -------------- | -------------------------------------------- |
| `id`         | INT          | auto increment | Primary key                                  |
| `pollId`     | INT          | –              | The poll this option belongs to (`polls.id`) |
| `optionText` | VARCHAR(255) | –              | Option text                                  |
| `createdAt`  | DATETIME     | current time   | Creation time                                |

### Table `poll_votes`

| Column     | Type     | Default        | Description                           |
| ---------- | -------- | -------------- | ------------------------------------- |
| `id`       | INT      | auto increment | Primary key                           |
| `pollId`   | INT      | –              | The poll voted in (`polls.id`)        |
| `optionId` | INT      | –              | The chosen option (`poll_options.id`) |
| `userId`   | INT      | –              | The student who voted (`users.id`)    |
| `votedAt`  | DATETIME | current time   | Time of the vote                      |

The unique index **`unique_student_vote (pollId, userId)`** guarantees at database level that a student can vote only once per poll, even if two requests arrive at the same moment.

### Creating the database in phpMyAdmin

1. Open <http://localhost/phpmyadmin>.
2. Open the **SQL** tab.
3. Paste the script below and click **Go**.

```sql
CREATE DATABASE tvojglas_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE tvojglas_db;

CREATE TABLE users (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username     VARCHAR(50)  NOT NULL,
    fullName     VARCHAR(100) NOT NULL,
    passwordHash VARCHAR(255) NOT NULL,
    role         ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    isVerified   TINYINT(1)   NOT NULL DEFAULT 0,
    createdAt    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updatedAt    DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE polls (
    id          INT          NOT NULL AUTO_INCREMENT,
    title       VARCHAR(255) NOT NULL,
    description TEXT         NOT NULL,
    status      ENUM('active', 'closed') NOT NULL DEFAULT 'active',
    createdAt   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updatedAt   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE poll_options (
    id         INT          NOT NULL AUTO_INCREMENT,
    pollId     INT          NOT NULL,
    optionText VARCHAR(255) NOT NULL,
    createdAt  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE poll_votes (
    id       INT      NOT NULL AUTO_INCREMENT,
    pollId   INT      NOT NULL,
    optionId INT      NOT NULL,
    userId   INT      NOT NULL,
    votedAt  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_student_vote (pollId, userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### Creating the first administrator

Every new account is an unverified student, and administrators cannot be created through the interface. To create the first one:

1. Register a normal account in the application.
2. In phpMyAdmin, run this query with your own username:

   ```sql
   UPDATE users
   SET role = 'admin', isVerified = 1
   WHERE username = 'your_username';
   ```

3. Log in with that account.

## 🏗 Architecture

The application follows the **MVC** (Model–View–Controller) pattern of CodeIgniter 4:

1. Every request enters through `public/index.php`.
2. `app/Config/Routes.php` matches the URL to a controller method. Auto-routing is off, so only listed routes exist.
3. Filters check CSRF tokens and access rights.
4. The controller validates input and uses models to work with the database.
5. The controller returns a view or redirects with a message.

### Project structure

```text
tvojglas/
├── app/
│   ├── Config/         # Routes, filters, database and other settings
│   ├── Controllers/    # Request handling
│   ├── Filters/        # AuthFilter, GuestFilter, AdminFilter
│   ├── Models/         # Database access
│   └── Views/          # HTML pages
├── licenses/           # CodeIgniter license
├── public/             # Public web folder
│   ├── assets/css/     # Page stylesheets
│   ├── assets/js/      # Script for the poll creation form
│   └── index.php       # Front controller
├── system/             # CodeIgniter 4 framework (do not edit)
├── tests/              # CodeIgniter sample tests
└── writable/           # Sessions, logs and cache
```

### Controllers

| Controller           | Responsibility                                       |
| -------------------- | ---------------------------------------------------- |
| `WelcomeController`  | Public welcome page                                  |
| `RegisterController` | Registration form and account creation               |
| `LoginController`    | Login and logout                                     |
| `HomeController`     | Overview of active and closed polls                  |
| `ProfileController`  | Profile of the logged-in user                        |
| `PollsController`    | Poll details, creation, voting, closing and deletion |
| `StudentsController` | Student list, filtering and verification             |

### Models

| Model             | Table          | Notes                                                                    |
| ----------------- | -------------- | ------------------------------------------------------------------------ |
| `UserModel`       | `users`        | Does not allow `role` and `isVerified` to be mass-assigned               |
| `PollModel`       | `polls`        | `withResults()` adds options, totals, percentages and the leading option |
| `PollOptionModel` | `poll_options` | `withVoteCounts()` counts votes for many polls in one query              |
| `PollVoteModel`   | `poll_votes`   | Stores and finds votes                                                   |

### Filters

| Filter  | Rule                                                                |
| ------- | ------------------------------------------------------------------- |
| `guest` | Only for visitors who are not logged in; others go to `/home`       |
| `auth`  | Only for logged-in users; others go to `/login`                     |
| `admin` | Only for administrators; guests go to `/login`, students to `/home` |

## 🧭 Routes

| Method | URL                  | Action                                                            | Access            |
| ------ | -------------------- | ----------------------------------------------------------------- | ----------------- |
| GET    | `/`                  | Welcome page                                                      | Everyone          |
| GET    | `/register`          | Registration form                                                 | Guests            |
| POST   | `/register`          | Create an account                                                 | Guests            |
| GET    | `/login`             | Login form                                                        | Guests            |
| POST   | `/login`             | Log in                                                            | Guests            |
| POST   | `/logout`            | Log out                                                           | Everyone          |
| GET    | `/home`              | Poll overview                                                     | Logged-in users   |
| GET    | `/profile`           | Own profile                                                       | Logged-in users   |
| GET    | `/polls/{id}`        | Poll details and results                                          | Logged-in users   |
| POST   | `/polls/{id}/vote`   | Cast a vote                                                       | Verified students |
| GET    | `/polls/create`      | Poll creation form                                                | Administrators    |
| POST   | `/polls`             | Create a poll                                                     | Administrators    |
| POST   | `/polls/{id}/close`  | Close a poll                                                      | Administrators    |
| POST   | `/polls/{id}/delete` | Delete a closed poll                                              | Administrators    |
| GET    | `/students`          | Student list; optional `?status=verified` or `?status=unverified` | Administrators    |
| POST   | `/students/verify`   | Verify a student by username                                      | Administrators    |

## 🔄 How It Works

### Registration and verification

1. A visitor registers with a username, full name and password.
2. The account is saved as an **unverified student** and cannot log in yet.
3. An administrator enters the username on the **Studenti** page to verify the account.
4. The student can now log in and vote.

### Poll lifecycle

```mermaid
stateDiagram-v2
    [*] --> Active: Administrator creates the poll
    Active --> Closed: Administrator closes the poll
    Closed --> [*]: Administrator deletes the poll
```

- **Active:** students can vote, and current results are visible to all logged-in users.
- **Closed:** voting is no longer possible, and the final results show the winner. If options are tied for first place, each is marked as a winner.
- **Deleted:** the poll, its options and its votes are permanently removed. An active poll must be closed first.

A closed poll cannot be reopened.

### Voting

Before a vote is saved, the server checks that:

1. the user is a student whose account is verified, using current data from the database;
2. an option was selected;
3. the poll exists and is active;
4. the option belongs to that poll;
5. the student has not already voted in it.

The poll row is locked (`SELECT ... FOR UPDATE`) during the transaction, so a poll cannot be closed while a vote is being saved. Votes cannot be changed after they are submitted.

## 📝 Validation Rules

All rules are checked on the server.

| Field                 | Rules                                                                                                          |
| --------------------- | -------------------------------------------------------------------------------------------------------------- |
| Username              | Required, 5–50 characters, no uppercase letters or spaces, unique                                              |
| Full name             | Required, up to 100 characters, letters and spaces only; extra spaces are removed and each word is capitalized |
| Password              | Required, at least 8 characters, no spaces                                                                     |
| Password confirmation | Required, must match the password                                                                              |
| Poll title            | Required, 3–255 characters                                                                                     |
| Poll description      | Required, up to 2000 characters                                                                                |
| Poll options          | 2–10 options, up to 255 characters each, no duplicates (case-insensitive)                                      |

## 🔒 Security

- **Passwords** are hashed with `password_hash()` and checked with `password_verify()`.
- **CSRF protection** is enabled globally, and every form includes a token.
- **XSS protection:** user-entered data is escaped with `esc()` when displayed.
- **SQL injection protection:** queries use the CodeIgniter query builder or bound parameters.
- **Session fixation protection:** the session ID is regenerated after login.
- **Access control** is enforced on the server by route filters, with extra checks for voting and deletion.
- **Protected fields:** registration cannot set `role` or `isVerified`.
- **Login errors** do not reveal whether a username exists or the password was wrong.
- **State-changing actions**, including logout, accept only POST requests.

> The default configuration is intended for local development. Before any public deployment, use a dedicated database user with a strong password, enable HTTPS and keep credentials out of version control.

## 🎨 User Interface

- The main pages use a light layout with blue as the brand color; the welcome page has a dark blue gradient.
- Shared colors are defined as CSS variables.
- Layouts adapt to desktop, tablet and mobile screens.
- On small screens, the student table shows a label next to each value.
- JavaScript is used for adding and removing poll options and for confirming the closing or deletion of a poll.

## 🔭 Known Limitations and Possible Improvements

These follow mainly from the short development period and could be added later:

- Password reset and profile editing
- Managing administrators and removing verification through the interface
- Editing polls and scheduling their closing date
- Search and pagination for polls and students
- Foreign key constraints and CodeIgniter migrations for the database
- Automated tests for the application's own features; `tests/` currently contains only CodeIgniter's sample tests
- Fully anonymous voting: the interface never shows who voted for what, but `poll_votes` links each vote to a user in order to prevent double voting

## 👤 Author

**Miloš Vidaković**

Sole designer and developer of the project, created as a school assignment for the subject _Web Application Development 2_.

## 📄 License

CodeIgniter 4 is distributed under the MIT License. Its license is in the `licenses/` folder.

---

<div align="center">

**TvojGlas — Because every voice deserves to be heard.**

</div>
