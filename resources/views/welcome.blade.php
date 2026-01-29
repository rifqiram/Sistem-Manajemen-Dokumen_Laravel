<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container {
            text-align: center;
            background: #fff;
            padding: 45px 65px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            animation: fadeSlide 1s ease forwards;
            opacity: 0;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            margin-bottom: 15px;
            color: #333;
            font-size: 28px;
            min-height: 40px;
        }

        p {
            margin-bottom: 35px;
            color: #666;
            font-size: 15px;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        a {
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        a.login {
            background: #4f46e5;
        }

        a.register {
            background: #22c55e;
        }

        a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,.2);
        }

        /* Ripple effect */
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

        footer {
            margin-top: 25px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>

<body>

<div class="container">
    <h1 id="typing"></h1>
    <p>Sistem Manajemen Dokumen Abal-Abal </p>

    <div class="actions">
        <a href="{{ route('login') }}" class="login btn">Login</a>
        <a href="{{ route('register') }}" class="register btn">Register</a>
    </div>

    <footer>
        © {{ date('Y') }} Rifqi Ramadhan. All rights reserved.
    </footer>
</div>

<script>
    /* ======================
       Typing Effect
    ====================== */
    const text = "Selamat Datang 👋";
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
       Ripple Button Effect
    ====================== */
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const circle = document.createElement('span');
            const diameter = Math.max(this.clientWidth, this.clientHeight);
            const radius = diameter / 2;

            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${e.clientX - this.offsetLeft - radius}px`;
            circle.style.top = `${e.clientY - this.offsetTop - radius}px`;
            circle.classList.add('ripple');

            const ripple = this.getElementsByClassName('ripple')[0];
            if (ripple) {
                ripple.remove();
            }

            this.appendChild(circle);
        });
    });
</script>

</body>
</html>
