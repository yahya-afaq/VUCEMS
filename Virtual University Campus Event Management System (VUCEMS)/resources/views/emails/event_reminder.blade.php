<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Reminder</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #f6c23e 0%, #e0a800 100%);
            color: #333;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0;
            opacity: 0.8;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .alert-box {
            background-color: #fff3cd;
            border: 2px solid #f6c23e;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .alert-box h2 {
            color: #856404;
            margin: 0 0 10px;
        }
        .countdown {
            font-size: 32px;
            font-weight: 700;
            color: #f6c23e;
        }
        .event-card {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #4e73df;
        }
        .event-title {
            font-size: 20px;
            font-weight: 700;
            color: #4e73df;
            margin: 0 0 15px;
        }
        .event-details {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .event-details li {
            padding: 8px 0;
            color: #5a5c69;
            display: flex;
            align-items: flex-start;
        }
        .event-details li i {
            width: 20px;
            color: #4e73df;
            margin-right: 10px;
            text-align: center;
        }
        .event-details li strong {
            min-width: 80px;
            color: #333;
        }
        .online-link {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .online-link a {
            color: #4e73df;
            word-break: break-all;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            margin: 20px 0;
        }
        .button:hover {
            opacity: 0.9;
        }
        .button-warning {
            background: linear-gradient(135deg, #f6c23e 0%, #e0a800 100%);
            color: #333;
        }
        .footer {
            background-color: #f8f9fc;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e3e6f0;
        }
        .footer p {
            margin: 5px 0;
            color: #858796;
            font-size: 14px;
        }
        .footer a {
            color: #4e73df;
            text-decoration: none;
        }
        .icon {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        .tips-box {
            background-color: #e8f4f8;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .tips-box h4 {
            color: #36b9cc;
            margin: 0 0 10px;
        }
        .tips-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .tips-box li {
            color: #5a5c69;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>⏰ Event Reminder</h1>
            <p>Your event is coming up tomorrow!</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p class="greeting">Hi {{ $user->name }},</p>
            
            <p>This is a friendly reminder that you have an event scheduled for <strong>tomorrow</strong>! Don't forget to attend.</p>

            <!-- Alert Box -->
            <div class="alert-box">
                <h2>🗓️ Tomorrow!</h2>
                <p class="countdown">{{ \Carbon\Carbon::parse($event->date)->format('l, F d, Y') }}</p>
                <p style="margin: 10px 0 0; color: #856404;">{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</p>
            </div>

            <!-- Event Card -->
            <div class="event-card">
                <h2 class="event-title">{{ $event->title }}</h2>
                
                <ul class="event-details">
                    <li>
                        <span class="icon">📅</span>
                        <div>
                            <strong>Date:</strong>
                            {{ \Carbon\Carbon::parse($event->date)->format('l, F d, Y') }}
                        </div>
                    </li>
                    <li>
                        <span class="icon">🕐</span>
                        <div>
                            <strong>Time:</strong>
                            {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                        </div>
                    </li>
                    <li>
                        <span class="icon">📍</span>
                        <div>
                            <strong>Location:</strong>
                            {{ $event->location }}
                        </div>
                    </li>
                    <li>
                        <span class="icon">👤</span>
                        <div>
                            <strong>Organizer:</strong>
                            {{ $event->organizer->name ?? 'VUCEMS Team' }}
                        </div>
                    </li>
                    <li>
                        <span class="icon">🏷️</span>
                        <div>
                            <strong>Category:</strong>
                            {{ $event->category->name ?? 'General' }}
                        </div>
                    </li>
                </ul>

                @if($event->online_link)
                <div class="online-link">
                    <strong>🌐 Join Online:</strong><br>
                    <a href="{{ $event->online_link }}" target="_blank">{{ $event->online_link }}</a>
                    <p style="margin: 10px 0 0; font-size: 12px; color: #858796;">
                        Click the link above to join the event at the scheduled time.
                    </p>
                </div>
                @endif
            </div>

            <!-- Tips Box -->
            <div class="tips-box">
                <h4>📋 Quick Tips:</h4>
                <ul>
                    <li>Set a reminder on your phone</li>
                    <li>Prepare any materials you might need</li>
                    <li>Join 5 minutes early to settle in</li>
                    @if($event->online_link)
                    <li>Test your internet connection and audio/video</li>
                    @endif
                </ul>
            </div>

            <!-- View Event Button -->
            <div style="text-align: center;">
                <a href="{{ route('events.show', $event->id) }}" class="button">
                    View Event Details
                </a>
            </div>

            <p style="color: #5a5c69; font-size: 14px; text-align: center;">
                Need to cancel? Visit your 
                <a href="{{ route('student.registrations.index') }}" style="color: #4e73df;">My Registrations</a> 
                page.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>VUCEMS</strong> - Virtual University Campus Event Management System
            </p>
            <p>
                This is an automated reminder. Please do not reply directly to this email.
            </p>
            <p>
                <a href="{{ route('home') }}">Visit our website</a> | 
                <a href="{{ route('student.dashboard') }}">My Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>
