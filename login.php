<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --accent: #0d9488;
            --accent-dark: #0f766e;
            --bg: #f8fafc;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", sans-serif;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .shell {
            width: 100%;
            max-width: 400px;
        }

        .badge {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
        }

        .badge svg {
            width: 24px;
            height: 24px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 36px 32px;
        }

        .card h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 4px;
            text-align: center;
        }

        .card .sub {
            text-align: center;
            color: var(--muted);
            font-size: 0.88rem;
            margin: 0 0 28px;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .field-wrap {
            position: relative;
            display: flex;
            align-items: center;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            background: var(--bg);
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .field-wrap:focus-within {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
        }

        .field-wrap span {
            padding-left: 14px;
            opacity: 0.5;
            font-size: 0.95rem;
            display: flex;
        }

        .field-wrap input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            font-family: "Inter", sans-serif;
            font-size: 0.92rem;
            color: var(--ink);
            padding: 12px 12px;
        }

        .field-wrap button {
            background: none;
            border: none;
            cursor: pointer;
            opacity: 0.5;
            padding: 4px 12px;
            font-size: 0.92rem;
        }

        .field-wrap button:hover {
            opacity: 0.85;
        }

        .submit-btn {
            width: 100%;
            font-family: "Inter", sans-serif;
            font-weight: 600;
            font-size: 0.94rem;
            color: #fff;
            background: var(--ink);
            border: none;
            border-radius: 10px;
            padding: 13px;
            margin-top: 6px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .submit-btn:hover {
            background: var(--accent-dark);
        }

        .foot-note {
            text-align: center;
            color: var(--muted);
            font-size: 0.76rem;
            margin-top: 22px;
        }
    </style>
</head>
<body>

    <div class="shell">
        <div class="badge">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm0 2a3 3 0 0 1 3 3v3H9V7a3 3 0 0 1 3-3Zm0 10a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z" fill="#fff"/>
            </svg>
        </div>

        <div class="card">
            <h1>เข้าสู่ระบบ</h1>
            <p class="sub">กรอกชื่อผู้ใช้และรหัสผ่านเพื่อเข้าใช้งาน</p>

            <form action="check_login.php" method="post">

                <div class="field">
                    <label for="username">ชื่อผู้ใช้</label>
                    <div class="field-wrap">
                        <span>👤</span>
                        <input type="text" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" autocomplete="username">
                    </div>
                </div>

                <div class="field">
                    <label for="password">รหัสผ่าน</label>
                    <div class="field-wrap">
                        <span>🔒</span>
                        <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่าน" autocomplete="current-password">
                        <button type="button" onclick="togglePassword()" aria-label="แสดง/ซ่อนรหัสผ่าน">👁️</button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">เข้าสู่ระบบ</button>

            </form>
        </div>

        <p class="foot-note">ระบบจัดการสำหรับผู้ดูแลเท่านั้น</p>
    </div>

<script>
function togglePassword() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>