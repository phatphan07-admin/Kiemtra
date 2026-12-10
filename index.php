<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi thông báo</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(135deg, #eaf5ff 0%, #f5f2ff 55%, #e8fbf6 100%);
            color: #172554;
            font-family: Arial, sans-serif;
        }

        .form-card {
            width: min(100%, 400px);
            padding: 28px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 8px 24px rgba(49, 64, 112, 0.14);
        }

        h1 {
            margin: 0 0 20px;
            color: #172554;
            font-size: 24px;
            text-align: center;
        }

        .field {
            margin-bottom: 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 0.92rem;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe3ef;
            border-radius: 6px;
            outline: none;
            background: #fbfdff;
            color: #172554;
            font: inherit;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        input::placeholder {
            color: #9aa8bb;
        }

        input:focus {
            border-color: #5b7cfa;
            box-shadow: 0 0 0 4px rgba(91, 124, 250, 0.14);
        }

        .submit-button {
            width: 100%;
            margin-top: 16px;
            padding: 12px;
            border: 0;
            border-radius: 6px;
            background: linear-gradient(100deg, #536df3, #7657dc);
            box-shadow: 0 9px 18px rgba(91, 99, 220, 0.24);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(91, 99, 220, 0.3);
        }

        .submit-button:focus-visible {
            outline: 3px solid #a5b4fc;
            outline-offset: 3px;
        }
    </style>
</head>
<body>
    <main class="form-card">
        <h1>Gửi thông báo</h1>
        <form method="post" action="result.php">
            <div class="field">
                <label for="message">Email hoặc SMS</label>
                <input
                    type="text"
                    id="message"
                    name="message"
                    placeholder="Nhập Email hoặc SMS"
                    required
                >
            </div>
            <button class="submit-button" type="submit">OK</button>
        </form>
    </main>
</body>
</html>