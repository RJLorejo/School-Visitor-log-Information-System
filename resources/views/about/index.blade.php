@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h2 class="font-weight-bold">IT PROJECT DEVELOPMENT PROPOSAL</h2>
            <hr>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Prospect Client</h4>
                <p>
                    The proposed system is intended for schools or educational institutions that require an efficient and
                    secure method of managing visitor records. The client may be a school administration department
                    responsible for monitoring and recording visitor activities.
                </p>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <p class="text-muted" > Project Title</p>
                <h2 class="font-weight-bold">School Visitor Log Information System</h2>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="mb-3"> Project Description</h4>
                <p>
                    The proposed system is a web-based application designed to automate and manage visitor logging processes
                    in a school environment. It replaces traditional manual logbooks with a digital platform that ensures
                    accuracy, security, and real-time tracking of visitor information.
                </p>
                <p>
                    The system provides a user-friendly interface and utilizes modern technologies to enhance efficiency and
                    improve overall security within the institution.
                </p>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="mb-5">📌 Objectives <hr></h4>

                <h5> General Objective</h5>
                <p>
                    To develop an information system that improves the recording, monitoring, and management of school
                    visitors.
                </p>
                <h5>Specific Objectives</h5>
                <ul>
                    <li>To develop a user-friendly interface for ease of use</li>
                    <li>To automate visitor registration and check-in/check-out processes</li>
                    <li>To provide real-time data access and reporting</li>
                    <li>To ensure data accuracy and integrity</li>
                    <li>To enhance school security through monitoring and verification</li>
                </ul>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="mb-3"> Possible Users</h4>

                <p>The system will cater to different types of users depending on their roles and responsibilities:</p>

                <ul>
                    <li><b>Administrator</b> – manages system data and users</li>
                    <li><b>Staff/Guard</b> – monitors visitor logs, handles check-in and check-out of visitors</li>
                    <li><b>Visitors</b> – register and generate access credentials</li>
                </ul>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="mb-3"> Features Accessible Per User</h4>


                <h5>Administrator</h5>
                <ul>
                    <li>Manage user accounts and permission</li>
                    <li>Monitor visitor records and system activities</li>
                    <li>Configure system settings</li>
                </ul>

                <h5>Staff/Guard</h5>
                <ul>
                    <li>View and update visitor records</li>
                    <li>Approve or verify visit requests</li>
                    <li>Register walk-in visitors</li>
                    <li>Verify QR codes or passcodes</li>
                    <li>Generate reports</li>
                    <li>Monitor entry and exit logs</li>
                </ul>

                <h5>Guest/Visitor</h5>
                <ul>
                    <li>Pre-register online or at the gate computer</li>
                    <li>Input personal details and purpose of visit</li>
                    <li>Receive QR code or passcode for access</li>
                </ul>

            </div>
        </div>

        <div class="card mb-4 shadow-sm border-left-primary">
            <div class="card-body">
                <h4 class="mb-3"> Additional Notes</h4>
                <p>
                    The system will be developed using modern web technologies such as a web-based platform to ensure
                    accessibility and scalability. It may include integrations such as QR code generation and basic
                    reporting features.
                </p>
                <p>
                    The development methodology may follow Agile or Waterfall approaches depending on project requirements
                    and timelines.
                </p>
            </div>
        </div>

    </div>
@endsection
