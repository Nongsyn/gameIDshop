<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | GameIDShop</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #101014;
            color: white;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: #1b1b27;
            border: 1px solid #343047;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        .logo {
            text-align: center;
            color: #a78bfa;
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 30px;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ddd;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #39354d;
            border-radius: 8px;
            background: #11111a;
            color: white;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #8b5cf6;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #8b5cf6;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #7c3aed;
        }

        .footer {
            text-align: center;
            color: #777;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <div class="logo">GAMEIDSHOP</div>

        <h2>Admin Login</h2>

        <p class="subtitle">
            เข้าสู่ระบบจัดการร้านค้า
        </p>

        <form action="/admin/login" method="POST">

            <label for="username">ชื่อผู้ใช้</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="กรอกชื่อผู้ใช้"
                required
            >

            <label for="password">รหัสผ่าน</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="กรอกรหัสผ่าน"
                required
            >

            <button type="submit">
                เข้าสู่ระบบ
            </button>

        </form>

        <div class="footer">
            GAMEIDSHOP ADMIN PANEL
        </div>

    </div>

</body>
</html>
