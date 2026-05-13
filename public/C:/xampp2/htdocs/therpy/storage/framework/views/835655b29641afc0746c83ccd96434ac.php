<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - 404</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4b6cb7, #182848);
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }
        .error-container {
            max-width: 480px;
            padding: 30px;
        }
        h1 {
            font-size: 8rem;
            font-weight: 700;
            margin: 0;
            color: #fff;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }
        h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        p {
            font-size: 1.1rem;
            margin-bottom: 25px;
            color: #e0e0e0;
        }
        a {
            text-decoration: none;
            background: #fff;
            color: #182848;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        a:hover {
            background: #f1f1f1;
            transform: scale(1.05);
        }
        footer {
            position: absolute;
            bottom: 20px;
            font-size: 0.9rem;
            color: #ccc;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>404</h1>
        <h2>Oops! Page Not Found</h2>
        <p>The page you’re looking for doesn’t exist or has been moved.</p>
        <a href="<?php echo e(url('/')); ?>">Back to Home</a>
    </div>

    <footer>
        &copy; <?php echo e(date('Y')); ?> <?php echo e(config('app.name', 'Laravel')); ?>. All rights reserved.
    </footer>
</body>
</html>
<?php /**PATH /home/szw8rj780czy/public_html/wellmindly.com/resources/views/errors/404.blade.php ENDPATH**/ ?>