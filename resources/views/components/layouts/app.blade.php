@props(['title' => 'Laravel Workshop'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Laravel Workshop</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            min-height: 100vh;
        }

        /* Navigation */
        nav {
            background: #172554;
            padding: 18px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.3px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        nav a {
            color: #dbeafe;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        nav a:hover {
            color: white;
        }

        nav form {
            display: inline;
        }

        nav button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 7px;
            font-weight: 600;
        }

        /* Main content */
        main {
            max-width: 1200px;
            width: 92%;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            min-height: 400px;
        }

        h1 {
            font-size: 29px;
            color: #172554;
            margin-bottom: 25px;
            font-weight: 800;
        }

        h2, h3 {
            color: #1e293b;
            margin-bottom: 15px;
        }

        p {
            line-height: 1.7;
            color: #64748b;
        }

        /* Links and buttons */
        a {
            color: #2563eb;
            text-decoration: none;
        }

        main a {
            font-weight: 600;
        }

        main a:hover {
            text-decoration: underline;
        }

        button, .button {
            cursor: pointer;
            display: inline-block;
            border: none;
            background: #2563eb;
            color: white;
            padding: 10px 17px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        button:hover, .button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Forms */
        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            margin-top: 7px;
            margin-bottom: 17px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: #fff;
            color: #1e293b;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        label {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            text-align: left;
            font-weight: 700;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        tr:hover td {
            background: #f8fafc;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin: 18px 0;
        }

        /* Footer */
        footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            padding: 20px;
        }

        @media (max-width: 650px) {
            nav {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 14px;
            }

            main {
                padding: 20px;
                margin: 20px auto;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
    <x-navbar />

    <main>
        {{ $slot }}
    </main>

        <footer>
        Laravel Workshop · Student and Course Management System
    </footer>

    @stack('scripts')
</body>
</body>
</html>
