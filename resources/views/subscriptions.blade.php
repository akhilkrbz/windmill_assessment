<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscriptions</title>
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f7fafc;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .field {
            margin-bottom: 12px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dfe3e8;
            border-radius: 6px;
        }

        .error {
            color: #b91c1c;
            font-size: 0.9rem;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 18px;
        }

        button {
            background: #2563eb;
            color: #fff;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .secondary {
            background: transparent;
            color: #2563eb;
            border: 1px solid #c7d2fe;
        }

        .note {
            font-size: 0.9rem;
            color: #475569;
        }

        /* Subscriptions table styles */
        .table-wrap {
            overflow-x: auto;
            margin-top: 18px;
        }

        .subscriptions-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
            background: #ffffff;
        }

        .subscriptions-table th,
        .subscriptions-table td {
            padding: 12px 14px;
            text-align: left;
            vertical-align: middle;
        }

        .subscriptions-table thead th {
            background: linear-gradient(180deg, #111827, #0f172a);
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
        }

        .subscriptions-table tbody tr {
            border-bottom: 1px solid #e6e8eb;
        }

        .subscriptions-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .subscriptions-table tbody tr:hover {
            background: #eef2ff;
        }

        .btn {
            background: #2563eb;
            color: #fff;
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-default {
            background: #6b7280;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 style="margin-top:0;">Subscriptions</h1>
        <h2>Welcome, {{ auth()->user()->name }} - {{ auth()->user()->role }}</h2>

        <a href="{{ route('logout') }}"><button type="button" class="btn btn-default">Logout</button></a>
        <a href="{{ route('new_subscription') }}"><button type="button" class="btn">New Subscription</button></a>

        <div class="table-wrap table-responsive">
            <table class="table table-striped table-hover table-bordered subscriptions-table">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Type</th>
                    <th>Trial End</th>
                    <th>Actions</th>
                </tr>
                @foreach ($subs as $subscription)
                    <tr>
                        <td>{{ $subscription->id }}</td>
                        <td>{{ $subscription->user->name }}</td>
                        <td>{{ $subscription->plan->name }}</td>
                        <td>{{ $subscription->status }}</td>
                        <td>{{ $subscription->type }}</td>
                        <td>{{ $subscription->trial_end_at ? date('d-m-Y h:i', strtotime($subscription->trial_end_at)) : 'N/A' }}
                        </td>
                        <td>
                            @if($subscription->status == 'active' && auth()->user()->role == 'owner')
                                <form method="POST" action="{{ route('cancel_subscription', $subscription->id) }}"
                                    onsubmit="return confirm('Are you sure you want to cancel this subscription?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Cancel</button>
                                </form>
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>


    </div>
</body>

</html>