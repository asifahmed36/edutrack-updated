# EduTrack

EduTrack is a web portal that connects students with job providers. Students build a career profile and apply for jobs. Job providers post openings and review applicants.

![Home page](screenshots/home.png)

## Features

### Students
- Register and log in
- Personal dashboard
- Profile builder: personal info, education, work experience, accomplishments
- Upload a profile photo and a CV (PDF)
- Browse available jobs and view job details
- Apply for jobs with a cover letter and CV
- Track applied jobs and application details

### Job providers
- Register and log in as a company
- Provider dashboard and company profile
- Create, edit and list job posts
- View applicants for each job and read their application details

## Screenshots

The screenshots below were taken with sample data.

| Available jobs | Job details |
|---|---|
| ![Jobs](screenshots/jobs.png) | ![Job details](screenshots/job-details.png) |

## Tech stack

- PHP (mysqli)
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5, Bootstrap Icons

## Project structure

```
.
├── ssss.sql              # Database schema (import this first)
├── screenshots/          # Images used in this README
└── edutrack/             # The website
    ├── index.php         # Landing page
    ├── jobs.php          # Available jobs
    ├── job-details.php   # Single job page
    ├── apply.php         # Apply for a job
    ├── config/           # Database settings
    ├── includes/         # Shared header, footer, sidebars
    ├── modules/          # Student and job provider pages
    ├── assets/css/       # Styles
    └── uploads/          # Uploaded photos, CVs, accomplishments
```

## Requirements

- PHP 8.x with the mysqli extension
- MySQL or MariaDB
- XAMPP is the easiest way to get both on Windows

## Setup

1. **Get the code**
   ```
   git clone https://github.com/asifahmed36/edutrack-updated.git
   ```

2. **Start MySQL.** Open the XAMPP Control Panel and start **Apache** and **MySQL**.

3. **Create the database**
   - Open http://localhost/phpmyadmin
   - Create a new database named `edutrack`
   - Open the `edutrack` database, go to **Import**, choose `ssss.sql`, and click **Import**

4. **Check the database settings** in `edutrack/config/config.php`:
   ```php
   define("DB_HOST", "localhost");
   define("DB_USER", "root");
   define("DB_PASS", "");
   define("DB_NAME", "edutrack");
   ```
   Change these if your MySQL setup is different.

5. **Run the site.** Open a terminal in the inner `edutrack/` folder (the one with `index.php`) and run:
   ```
   C:\xampp\php\php.exe -S localhost:8000
   ```
   Then open http://localhost:8000

   Alternatively, copy the inner `edutrack/` folder to `C:\xampp\htdocs\` and open http://localhost/edutrack/

## Usage

| Role | Register | Login |
|---|---|---|
| Student | `/modules/register.php` | `/modules/login.php` |
| Job provider | `/modules/job-provider-register.php` | `/modules/job-provider-login.php` |

The database starts empty. Create a job provider account and post a job, then create a student account to browse and apply.

## Troubleshooting

- **"Database connection failed"**: MySQL is not running, or the database is not named `edutrack`.
- **Uploads fail**: make sure the folders inside `edutrack/uploads/` exist and are writable.
- **Port 8000 is busy**: run the server on another port, for example `-S localhost:8080`.

## Future improvements

- Use prepared statements on every database query, including the profile edit pages
- Replace MD5 password hashing with `password_hash()` and `password_verify()`
- Validate uploaded file types on the server
- Replace the sample numbers on the landing page with real counts from the database

## Credits

Originally created by [Asif Ahmed](https://github.com/asifahmed36).

Changes in this version:
- Redesigned the interface with a minimal, professional blue theme (new stylesheet, navbar and landing page)
- Added this README, screenshots and a `.gitignore`
- Removed sample uploaded files from the repository

## Author

Sheak Soliaman Munna
- GitHub: [SS-Munna](https://github.com/SS-Munna)
