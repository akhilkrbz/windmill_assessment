<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login</title>
        <style>
            body { font-family: Arial, Helvetica, sans-serif; background: #f7fafc; }
            .container { max-width: 420px; margin: 60px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); }
            .field { margin-bottom: 12px; }
            label { display:block; font-weight:600; margin-bottom:6px; }
            input[type="email"], input[type="password"] { width:100%; padding:10px 12px; border:1px solid #dfe3e8; border-radius:6px; }
            .error { color:#b91c1c; font-size:0.9rem; margin-top:6px; }
            .actions { display:flex; align-items:center; justify-content:space-between; margin-top:18px; }
            button { background:#2563eb; color:#fff; padding:10px 16px; border:none; border-radius:6px; cursor:pointer; }
            .secondary { background:transparent; color:#2563eb; border:1px solid #c7d2fe; }
            .note { font-size:0.9rem; color:#475569; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1 style="margin-top:0;">Sign in</h1>

            @if(session('status'))
                <div class="note">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">
                    <strong>There were some problems with your input.</strong>
                    <ul style="margin:8px 0 0 16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/login_validate') }}" novalidate style="margin-top:16px;">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus />
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required />
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit">Sign in</button>
                </div>
            </form>
        </div>
    </body>
</html>
