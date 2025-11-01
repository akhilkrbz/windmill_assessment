<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Subscription</title>
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f7fafc;
        }

        .container {
            max-width: 420px;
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

        .btn-default {
            background: #6b7280;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 style="margin-top:0;">New Subscription</h1>
        <a href="{{ route('logout') }}"><button type="button" class="btn btn-default">Logout</button></a>
        <br/>

        @if(session('status'))
            <div class="note">{{ session('status') }}</div>
        @endif
        <strong>7 Days free trial. Auto upgrade after free trial period.</strong>

        @if ($errors->any())
            <div class="error">

                <ul style="margin:8px 0 0 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/create_subscription') }}" novalidate style="margin-top:16px;">
            @csrf

            <div class="field">
                <label for="plan_id">Select Plan</label>
                @foreach($plans as $plan)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" checked id="plan_{{ $plan->id }}" name="plan_id" value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'checked' : '' }} required />
                        <label class="form-check-label" for="plan_{{ $plan->id }}">{{ $plan->name }} - AED {{ number_format($plan->price, 2) }} / {{ $plan->billing_period }}</label>
                    </div>
                @endforeach
                @error('plan_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <input type="hidden" name="status" value="active" />
            <input type="hidden" name="type" value="trial" />


            <div class="actions mt-3">
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </div>
        </form>
    </div>
</body>

</html>