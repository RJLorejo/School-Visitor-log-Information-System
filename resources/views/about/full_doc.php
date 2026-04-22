@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="font-weight-bold">School Visitor Log Information System</h2>
        <p class="text-muted" style="margin-left: 200px;"> System Title</p>
        <hr>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">📌 Project Overview</h4>
            <p>
                The School Visitor Log Information System is a web-based platform designed to modernize
                and automate visitor management in schools. It replaces traditional logbooks with a
                secure, efficient, and real-time tracking system.
            </p>
            <p>
                Visitors can pre-register online or at the gate’s computer, receive QR codes or passcodes, and administrators
                can monitor activities through an analytics dashboard.
            </p>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> Objectives</h4>
            <ul>
                <li>Automate visitor log management</li>
                <li>Ensure secure storage of data</li>
                <li>Provide modern and responsive UI</li>
                <li>Generate QR codes and passcodes</li>
                <li>Track visitor analytics (daily & weekly)</li>
            </ul>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> Admin Panel Features</h4>

            <h5> User Management</h5>
            <ul>
                <li>Add, edit, delete, and search users</li>
                <li>Secure password hashing using bcrypt()</li>
                <li>Validation using Laravel Request rules</li>
            </ul>

            <h5> Visitor Management</h5>
            <ul>
                <li>Search, edit, and delete visitors</li>
                <li>Auto-create visitor if not existing</li>
                <li>Link visits to existing visitors</li>
            </ul>

            <h5> Visit Management</h5>
            <ul>
                <li>Check-in / Check-out system</li>
                <li>QR code & passcode generation</li>
                <li>Add, edit, delete, and search visits</li>
                <li>Search visit history</li>
            </ul>

            <h5> Security</h5>
            <ul>
                <li>Authentication & session control</li>
                <li>CSRF protection</li>
                <li>Input sanitization</li>
                <li>Error logging</li>
            </ul>

            <h5> Dashboard</h5>
            <ul>
                <li>Daily & weekly charts (Chart.js)</li>
                <li>Total visitors, active visits</li>
                <li>Real-time statistics</li>
            </ul>

            <h5> UI/UX</h5>
            <ul>
                <li>Bootstrap + AdminLTE design</li>
                <li>Responsive layout</li>
                <li>Notifications & alerts</li>
            </ul>

        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> Public Registration</h4>

            <p>Visitors can register online or at the school gate.</p>

            <h5>Form Fields</h5>
            <ul>
                <li>Full Name</li>
                <li>Email (optional)</li>
                <li>Contact Number</li>
                <li>Purpose</li>
                <li>Person to Visit</li>
                <li>Department</li>
            </ul>

            <h5>Workflow</h5>
            <ol>
                <li>Visitor submits form</li>
                <li>System validates input</li>
                <li>Checks if visitor exists</li>
                <li>Creates visit record</li>
                <li>Generates QR & passcode</li>
                <li>Displays confirmation</li>
                <li>Guard verifies at gate</li>
            </ol>

        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> System Architecture</h4>

            <h5>Technologies</h5>
            <ul>
                <li>Frontend: HTML, Bootstrap, AdminLTE, JavaScript</li>
                <li>Backend: Laravel</li>
                <li>Database: MySQL</li>
                <li>QR Code: SimpleSoftwareIO</li>
                <li>Charts: Chart.js</li>
            </ul>

            <h5>Database Tables</h5>
            <ul>
                <li><strong>Users</strong>: id, name, email, password, role</li>
                <li><strong>Visitors</strong>: full_name, contact_number, email</li>
                <li><strong>Visits</strong>: purpose, time_in, time_out, passcode</li>
            </ul>

        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">Security & Validation</h4>
            <ul>
                <li>Password hashing using bcrypt()</li>
                <li>Laravel session authentication</li>
                <li>Input validation (email, phone, required fields)</li>
                <li>SQL injection protection via Eloquent ORM</li>
                <li>Error handling & logging</li>
            </ul>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> Dashboard & Analytics</h4>
            <ul>
                <li>Daily & weekly visitor charts</li>
                <li>Recent visit logs</li>
                <li>Quick stats (today, active visits)</li>
                <li>Real-time updates</li>
            </ul>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> QR Code / Passcode System</h4>
            <ul>
                <li>Unique passcode per visit</li>
                <li>QR code generated automatically</li>
                <li>Stored in database</li>
                <li>Used for gate verification</li>
            </ul>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3"> UI/UX Design</h4>
            <ul>
                <li>Clean and consistent design</li>
                <li>Mobile responsive</li>
                <li>Professional dashboard layout</li>
                <li>Alerts and feedback messages</li>
            </ul>
        </div>
    </div>

    <div class="card mb-4 shadow-sm border-left-primary">
        <div class="card-body">
            <h4 class="mb-3"> Conclusion</h4>
            <p>
                This system provides a secure, efficient, and modern solution for managing school visitors.
                It improves security, reduces manual work, and enhances user experience through automation
                and real-time monitoring.
            </p>
        </div>
    </div>

</div>
@endsection