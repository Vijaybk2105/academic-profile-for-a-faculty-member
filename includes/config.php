<?php

declare(strict_types=1);

/**
 * Central application and faculty profile configuration.
 *
 * NOTE: Faculty details below are clearly labelled demonstration data.
 * Replace with verified institutional information before live deployment.
 */

const FACULTY_NAME = 'Dr. Asha Rao';
const FACULTY_INITIALS = 'AR';
const FACULTY_DESIGNATION = 'Associate Professor';
const FACULTY_DEPARTMENT = 'Department of Computer Science & Engineering';
const FACULTY_INSTITUTION = 'Demo University of Technology';
const FACULTY_LOCATION = 'Bengaluru, Karnataka, India';
const FACULTY_EMAIL = 'faculty.demo@example.edu';
const FACULTY_PHONE = '+91 98765 43210';
const FACULTY_OFFICE = 'Block C, Room 304 · Academic Complex';
const FACULTY_OFFICE_HOURS = 'Mon – Fri · 10:00 AM – 12:30 PM & 2:30 PM – 4:00 PM';
const FACULTY_YEARS_TEACHING = '12+';
const FACULTY_FUNDED_PROJECTS = '8';

// Optional email notifications are disabled by default.
// Enable only after configuring a working SMTP / mail transport on the server.
const ENABLE_EMAIL_NOTIFICATIONS = false;
const NOTIFICATION_RECIPIENT = FACULTY_EMAIL;

const STUDENT_AUTHOR_NAME = 'Vijay Bharadwaj K';
const STUDENT_AUTHOR_USN = '1EP24CS173';

const SITE_NAV_ITEMS = [
    'index.php' => 'Home',
    'resume.php' => 'Resume',
    'bio-data.php' => 'Bio-Data',
    'publications.php' => 'Publications',
    'patents.php' => 'Patents',
    'achievements.php' => 'Achievements',
    'contact.php' => 'Contact',
];

const RESEARCH_INTERESTS = [
    [
        'number' => '01',
        'icon' => 'brain',
        'title' => 'Artificial Intelligence',
        'summary' => 'Explainable machine learning, intelligent decision systems, and trustworthy AI for real-world deployment.',
    ],
    [
        'number' => '02',
        'icon' => 'chart',
        'title' => 'Data Science',
        'summary' => 'Predictive analytics, educational data mining, visual storytelling, and evidence-based modelling.',
    ],
    [
        'number' => '03',
        'icon' => 'layers',
        'title' => 'Software Engineering',
        'summary' => 'Scalable cloud architectures, maintainable code quality, and outcome-driven agile practices.',
    ],
    [
        'number' => '04',
        'icon' => 'shield',
        'title' => 'Responsible Computing',
        'summary' => 'Data privacy, algorithmic fairness, transparency, and the societal impact of emerging technologies.',
    ],
];

const TECHNICAL_SKILLS = [
    ['name' => 'Python & Machine Learning', 'level' => 94],
    ['name' => 'Data Analytics & SQL', 'level' => 90],
    ['name' => 'Java & Software Design', 'level' => 86],
    ['name' => 'PHP & Web Development', 'level' => 84],
    ['name' => 'Research Writing & Ethics', 'level' => 92],
    ['name' => 'Cloud Architecture', 'level' => 78],
];

const EDUCATION_RECORDS = [
    [
        'degree' => 'Ph.D. in Computer Science',
        'institution' => 'Demo Institute of Technology',
        'year' => '2012',
        'grade' => 'Awarded',
        'focus' => 'Doctoral research in intelligent and explainable data systems.',
    ],
    [
        'degree' => 'M.Tech. in Computer Science',
        'institution' => 'Demo University',
        'year' => '2007',
        'grade' => 'First Class with Distinction',
        'focus' => 'Specialization in Software Engineering and Distributed Systems.',
    ],
    [
        'degree' => 'B.E. in Information Science',
        'institution' => 'Demo Engineering College',
        'year' => '2005',
        'grade' => 'First Class with Distinction',
        'focus' => 'Core foundation in algorithms, databases, and computer networks.',
    ],
];

const EXPERIENCE_RECORDS = [
    [
        'period' => '2015 – Present',
        'role' => 'Associate Professor',
        'institution' => FACULTY_INSTITUTION,
        'description' => 'Teaching undergraduate and postgraduate courses in Artificial Intelligence, Machine Learning, Data Structures, and Software Engineering. Leading student capstone mentorship and outcome-based curriculum coordination.',
    ],
    [
        'period' => '2012 – 2015',
        'role' => 'Assistant Professor',
        'institution' => 'Demo College of Engineering',
        'description' => 'Delivered core computer science lectures, coordinated programming and database laboratories, and guided undergraduate mini-projects and technical seminars.',
    ],
];

const ACADEMIC_ROLES = [
    'Outcome-Based Education (OBE) Department Coordinator',
    'Faculty Mentor — Student Innovation & Capstone Projects',
    'Principal Investigator — Demonstration Applied AI Research Group',
    'Reviewer — Demonstration National & International Computing Journals',
    'Board of Studies Member — Undergraduate Curriculum Design (Demo)',
];

const BIODATA_PERSONAL = [
    'Full Name' => FACULTY_NAME,
    'Date of Birth' => '15 August 1983 (Demo)',
    'Gender' => 'Female',
    'Nationality' => 'Indian',
    'Current City' => 'Bengaluru, Karnataka',
    'Languages Known' => 'English, Hindi, Kannada',
];

const BIODATA_PROFESSIONAL = [
    'Designation' => FACULTY_DESIGNATION,
    'Department' => FACULTY_DEPARTMENT,
    'Institution' => FACULTY_INSTITUTION,
    'Total Experience' => FACULTY_YEARS_TEACHING . ' Years (Teaching & Research)',
    'Primary Domain' => 'Artificial Intelligence & Data Science',
    'ORCID iD (Demo)' => '0000-0000-0000-0000',
];

const BIODATA_LANGUAGES = [
    ['language' => 'English', 'proficiency' => 'Professional'],
    ['language' => 'Kannada', 'proficiency' => 'Native'],
    ['language' => 'Hindi', 'proficiency' => 'Conversational'],
];
