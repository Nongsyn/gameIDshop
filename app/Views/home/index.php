<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #101014;
            color: #ffffff;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px;
        }

        header {
            padding: 20px;
            background: #171725;
            border-bottom: 1px solid #292943;
        }

        .logo {
            color: #a78bfa;
            font-size: 25px;
            font-weight: bold;
        }

        .hero {
            margin-top: 60px;
            padding: 60px 25px;
            text-align: center;
            background: #1b1930;
            border: 1px solid #39305f;
            border-radius: 16px;
        }

        h1 {
            color: #a78bfa;
            font-size: 38px;
        }

        p {
            color: #c4c4d4;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 25px;
            background: #8b5cf6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <header>
        <div class="container">
            <div class="logo">GAMEIDSHOP</div>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h1>WELCOME TO GAMEIDSHOP</h1>

            <p>
                <?= htmlspecialchars($description) ?>
            </p>

            <a href="/products" class="btn">
                ดูสินค้าเกม
            </a>
        </section>
    </main>

</body>
</html>
