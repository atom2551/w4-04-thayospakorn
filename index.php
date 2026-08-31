<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก</title>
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
            --danger: #dc2626;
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

        .card {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 40px 32px 32px;
            text-align: center;
        }

        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff;
            text-transform: uppercase;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--accent-dark);
            background: rgba(13, 148, 136, 0.1);
            border-radius: 999px;
            padding: 5px 12px;
            margin-bottom: 16px;
        }

        .status-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            display: inline-block;
        }

        .welcome-label {
            color: var(--muted);
            font-size: 0.85rem;
            margin: 0 0 6px;
        }

        .welcome-name {
            font-weight: 700;
            font-size: 1.35rem;
            color: var(--ink);
            margin: 0 0 30px;
            word-break: break-word;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            font-family: "Inter", sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--danger);
            background: rgba(220, 38, 38, 0.06);
            border: 1px solid rgba(220, 38, 38, 0.2);
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .logout-btn:hover {
            background: rgba(220, 38, 38, 0.12);
        }
    </style>
</head>
<body>

    <?php
        session_start();

        if(!isset($_SESSION["username"])){
            header("location: login.php");
            exit;
        }
    ?>

    <div class="shell">
        <div class="card">
            <div class="avatar"><?= substr($_SESSION["username"], 0, 1) ?></div>
            <div class="status-pill">ออนไลน์</div>
            <p class="welcome-label">ยินดีต้อนรับกลับมา</p>
            <p class="welcome-name">คุณ <?= $_SESSION["username"] ?></p>
            <a href="logout.php" class="logout-btn">🔓 ออกจากระบบ</a>
        </div>
    </div>

</body>
</html>