<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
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
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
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
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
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
        .success-icon {
            font-size: 48px;
            color: #1cc88a;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🎉 Registration Confirmed!</h1>
            <p>You have successfully registered for an event</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p class="greeting">Dear {{ $user->name }},</p>
            
            <p>Thank you for registering! Your spot has been confirmed for the following event:</p>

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
                    <strong>🌐 Online Event Link:</strong><br>
                    <a href="{{ $event->online_link }}" target="_blank">{{ $event->online_link }}</a>
                    <p style="margin: 10px 0 0; font-size: 12px; color: #858796;">
                        Please use this link to join the event on the scheduled date and time.
                    </p>
                </div>
                @endif
            </div>

            <!-- View Event Button -->
            <div style="text-align: center;">
                <a href="{{ route('events.show', $event->id) }}" class="button">
                    View Event Details
                </a>
            </div>

            <p style="color: #5a5c69; font-size: 14px;">
                <strong>Important:</strong> Please save this email for your records. You can view all your registrations in your 
                <a href="{{ route('student.registrations.index') }}" style="color: #4e73df;">Student Dashboard</a>.
            </p>

            <p style="color: #5a5c69; font-size: 14px;">
                If you need to cancel your registration, please do so at least 24 hours before the event through your dashboard.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>VUCEMS</strong> - Virtual University Campus Event Management System
            </p>
            <p>
                This is an automated email. Please do not reply directly to this message.
            </p>
            <p>
                <a href="{{ route('home') }}">Visit our website</a> | 
                <a href="{{ route('student.dashboard') }}">My Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>
