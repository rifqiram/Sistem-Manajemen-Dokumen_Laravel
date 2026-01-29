<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            opacity: .9;
        }

        .back-btn:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .container {
            background: #fff;
            padding: 45px 50px;
            border-radius: 14px;
            box-shadow: 0 25px 45px rgba(0,0,0,.25);
            width: 360px;
            text-align: center;
            animation: fadeScale .9s ease forwards;
            opacity: 0;
        }

        @keyframes fadeScale {
            from {
                opacity: 0;
                transform: scale(.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        h1 {
            margin-bottom: 25px;
            color: #333;
            min-height: 32px;
        }

        .alert {
            border: 1px solid #f44336;
            background: #fdecea;
            color: #b71c1c;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: left;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 13px;
            color: #667eea;
            user-select: none;
        }

        button {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 12px;
            background: #22c55e;
            color: #fff;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform .2s ease, box-shadow .2s ease;
            margin-top: 5px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,.25);
        }

        p {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        p a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }

        /* Ripple */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.6);
            transform: scale(0);
            animation: ripple 600ms linear;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</head>

<body>

<a class="back-btn" href="{{ route('welcome') }}">⬅ Kembali</a>

<div class="container">
    <h1 id="typing"></h1>

    @if($errors->any())
        <div class="alert">
            <ul style="padding-left:18px;margin:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nama Lengkap"
               value="{{ old('name') }}" required>

        <input type="email" name="email" placeholder="Email"
               value="{{ old('email') }}" required>

        <div class="password-wrapper">
            <input type="password" id="password" name="password"
                   placeholder="Password" required>
            <span class="toggle-password" onclick="togglePassword('password')">👁</span>
        </div>

        <div class="password-wrapper">
            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Konfirmasi Password" required>
            <span class="toggle-password"
                  onclick="togglePassword('password_confirmation')">👁</span>
        </div>

        <button type="submit" class="btn">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</div>

<script>
    /* ======================
       Typing Effect
    ====================== */
    const text = "Register Akun Baru";
    const typingEl = document.getElementById("typing");
    let index = 0;

    function typeText() {
        if (index < text.length) {
            typingEl.textContent += text.charAt(index);
            index++;
            setTimeout(typeText, 80);
        }
    }
    typeText();

    /* ======================
       Toggle Password
    ====================== */
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === "password" ? "text" : "password";
    }

    /* ======================
       Ripple Effect Button
    ====================== */
    document.querySelector('.btn').addEventListener('click', function(e) {
        const circle = document.createElement('span');
        const diameter = Math.max(this.clientWidth, this.clientHeight);
        const radius = diameter / 2;

        circle.style.width = circle.style.height = `${diameter}px`;
        circle.style.left = `${e.clientX - this.offsetLeft - radius}px`;
        circle.style.top = `${e.clientY - this.offsetTop - radius}px`;
        circle.classList.add('ripple');

        const ripple = this.getElementsByClassName('ripple')[0];
        if (ripple) ripple.remove();

        this.appendChild(circle);
    });
</script>

</body>
</html>
