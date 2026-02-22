<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duplicate Lead Detected</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px 5px 0 0;
            border-bottom: 2px solid #dee2e6;
        }
        .content {
            background-color: #ffffff;
            padding: 30px;
            border: 1px solid #dee2e6;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 0 0 5px 5px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        .alert {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 5px 10px 0;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .detail-row {
            margin: 10px 0;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .label {
            font-weight: bold;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0; color: #dc3545;">⚠️ Duplicate Lead Detected</h2>
    </div>

    <div class="content">
        <p>Hello {{ $recipient->name ?? $recipient->username }},</p>

        <div class="alert">
            <strong>⚠️ Duplicate Attempt Detected:</strong>
            <p style="margin: 10px 0 0 0;">
                Lead <strong>{{ $notificationData['duplicate_lead_name'] }}</strong> (Lead #{{ $notificationData['duplicate_lead_id'] }}) 
                was already locked under <strong>{{ $notificationData['original_owner_name'] }}</strong>.
            </p>
            <p style="margin: 10px 0 0 0;">
                Another broker <strong>{{ $notificationData['duplicate_owner_name'] }}</strong> has now submitted a visit form 
                within the lock-in period ({{ $notificationData['remaining_days'] }} days remaining).
            </p>
        </div>

        <div class="info-box">
            <h3 style="margin-top: 0;">Lead Details</h3>
            
            <div class="detail-row">
                <span class="label">Original Lead:</span>
                {{ $originalLead->client_name }} (Lead #{{ $originalLead->id }})
            </div>

            <div class="detail-row">
                <span class="label">Duplicate Lead:</span>
                {{ $duplicateLead->client_name }} (Lead #{{ $duplicateLead->id }})
            </div>

            <div class="detail-row">
                <span class="label">Locked To:</span>
                {{ $notificationData['original_owner_name'] }}
            </div>

            <div class="detail-row">
                <span class="label">Duplicate Attempt By:</span>
                {{ $notificationData['duplicate_owner_name'] }}
            </div>

            @if($notificationData['visit_date'])
            <div class="detail-row">
                <span class="label">Visit Date:</span>
                {{ $notificationData['visit_date'] }}
            </div>
            @endif

            @if($notificationData['project'] && $notificationData['project'] !== 'N/A')
            <div class="detail-row">
                <span class="label">Project:</span>
                {{ $notificationData['project'] }}
            </div>
            @endif

            <div class="detail-row">
                <span class="label">Remaining Lock-In Period:</span>
                {{ $notificationData['remaining_days'] }} days
            </div>
        </div>

        <div style="margin: 30px 0;">
            <a href="{{ $leadUrl }}" class="btn">🔍 View Lead</a>
        </div>

        <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6;">
            <strong>Note:</strong> This is an automated notification. The duplicate submission was silently accepted. 
            No action is required unless you need to investigate or resolve a conflict.
        </p>
    </div>

    <div class="footer">
        <p style="margin: 0;">
            This is an automated notification from Akasa Group.<br>
            Please do not reply to this email.
        </p>
    </div>
</body>
</html>

