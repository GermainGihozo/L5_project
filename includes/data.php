<?php
// Class Information Data

// Class Details
$class_info = [
    'name' => 'Web Development with PHP',
    'code' => 'CS-301',
    'instructor' => 'Dr. Sarah Johnson',
    'email' => 'sarah.johnson@university.edu',
    'semester' => 'Spring 2024',
    'room' => 'Computer Lab 205',
    'credits' => 3,
    'description' => 'An introduction to server-side web development using PHP. Students will learn to create dynamic websites, work with databases, and implement modern web development practices.'
];

// Students List
$students = [
    [
        'id' => 1,
        'name' => 'John Smith',
        'email' => 'john.smith@student.edu',
        'major' => 'Computer Science',
        'year' => 'Junior',
        'gpa' => 3.7
    ],
    [
        'id' => 2,
        'name' => 'Emily Davis',
        'email' => 'emily.davis@student.edu',
        'major' => 'Information Technology',
        'year' => 'Sophomore',
        'gpa' => 3.9
    ],
    [
        'id' => 3,
        'name' => 'Michael Chen',
        'email' => 'michael.chen@student.edu',
        'major' => 'Computer Science',
        'year' => 'Senior',
        'gpa' => 3.5
    ],
    [
        'id' => 4,
        'name' => 'Sarah Williams',
        'email' => 'sarah.williams@student.edu',
        'major' => 'Web Design',
        'year' => 'Junior',
        'gpa' => 3.8
    ],
    [
        'id' => 5,
        'name' => 'David Martinez',
        'email' => 'david.martinez@student.edu',
        'major' => 'Computer Science',
        'year' => 'Sophomore',
        'gpa' => 3.6
    ],
    [
        'id' => 6,
        'name' => 'Jessica Taylor',
        'email' => 'jessica.taylor@student.edu',
        'major' => 'Information Systems',
        'year' => 'Junior',
        'gpa' => 3.4
    ],
    [
        'id' => 7,
        'name' => 'James Anderson',
        'email' => 'james.anderson@student.edu',
        'major' => 'Computer Science',
        'year' => 'Senior',
        'gpa' => 3.9
    ],
    [
        'id' => 8,
        'name' => 'Ashley Brown',
        'email' => 'ashley.brown@student.edu',
        'major' => 'Information Technology',
        'year' => 'Junior',
        'gpa' => 3.7
    ]
];

// Class Schedule
$schedule = [
    [
        'day' => 'Monday',
        'time' => '10:00 AM - 11:30 AM',
        'topic' => 'PHP Basics & Syntax',
        'room' => 'Computer Lab 205'
    ],
    [
        'day' => 'Wednesday',
        'time' => '10:00 AM - 11:30 AM',
        'topic' => 'Working with Forms & Data',
        'room' => 'Computer Lab 205'
    ],
    [
        'day' => 'Friday',
        'time' => '10:00 AM - 11:30 AM',
        'topic' => 'Lab Session & Project Work',
        'room' => 'Computer Lab 205'
    ]
];

// Assignments
$assignments = [
    [
        'id' => 1,
        'title' => 'PHP Basics - Variables and Functions',
        'description' => 'Create a PHP script demonstrating variables, data types, and custom functions.',
        'due_date' => '2024-02-15',
        'points' => 100,
        'status' => 'completed'
    ],
    [
        'id' => 2,
        'title' => 'Contact Form with Validation',
        'description' => 'Build a contact form with server-side validation and email functionality.',
        'due_date' => '2024-03-01',
        'points' => 150,
        'status' => 'completed'
    ],
    [
        'id' => 3,
        'title' => 'Database Integration Project',
        'description' => 'Create a CRUD application using PHP and MySQL.',
        'due_date' => '2024-03-20',
        'points' => 200,
        'status' => 'active'
    ],
    [
        'id' => 4,
        'title' => 'Session Management & Authentication',
        'description' => 'Implement user login system with sessions and password hashing.',
        'due_date' => '2024-04-10',
        'points' => 150,
        'status' => 'upcoming'
    ],
    [
        'id' => 5,
        'title' => 'Final Project - Web Application',
        'description' => 'Develop a complete web application incorporating all concepts learned.',
        'due_date' => '2024-05-05',
        'points' => 300,
        'status' => 'upcoming'
    ]
];

// Announcements
$announcements = [
    [
        'date' => '2024-03-15',
        'title' => 'Midterm Exam Schedule',
        'content' => 'The midterm exam will be held on March 25th. It will cover all topics from weeks 1-7. Please review your notes and assignments.'
    ],
    [
        'date' => '2024-03-10',
        'title' => 'Guest Lecture Next Week',
        'content' => 'We will have a guest speaker from a local web development company discussing real-world PHP applications on March 18th.'
    ],
    [
        'date' => '2024-03-05',
        'title' => 'Lab Hours Extended',
        'content' => 'The computer lab will now be open until 8 PM on weekdays for students working on their projects.'
    ]
];

// Helper function to get student count
function getStudentCount() {
    global $students;
    return count($students);
}

// Helper function to get active assignments count
function getActiveAssignmentsCount() {
    global $assignments;
    return count(array_filter($assignments, function($assignment) {
        return $assignment['status'] === 'active';
    }));
}

// Helper function to calculate class average GPA
function getClassAverageGPA() {
    global $students;
    $total_gpa = array_sum(array_column($students, 'gpa'));
    return round($total_gpa / count($students), 2);
}
