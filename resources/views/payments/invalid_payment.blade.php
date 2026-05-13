<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invalid Payment Link</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #eef2ff, #f8fafc);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }

    .error-card {
      background: #fff;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 480px;
      width: 100%;
    }

    .error-icon {
      font-size: 60px;
      color: #ef4444;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #1e293b;
    }

    p {
      color: #64748b;
      font-size: 1rem;
      margin-top: 10px;
    }

    .btn-primary {
      background: #4f46e5;
      border: none;
      border-radius: 10px;
      padding: 10px 24px;
      font-weight: 500;
      margin-top: 25px;
    }

    .btn-primary:hover {
      background: #4338ca;
    }

    .logo {
      width: 60px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="error-card">
    <img src="https://cdn-icons-png.flaticon.com/512/484/484662.png" alt="Error Icon" class="logo">
    <div class="error-icon">⚠️</div>
    <h1>Invalid or Expired Payment Link</h1>
    <p>The payment link you tried to access is no longer valid.  
      It might have expired, been used already, or never existed.</p>
    
    <a href="/" class="btn btn-primary mt-3">Return to Home</a>
    <p class="mt-3 small text-muted">Need help? <a href="/" class="text-decoration-none">Contact Support</a></p>
  </div>

</body>
</html>
