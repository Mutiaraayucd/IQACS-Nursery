<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Something went wrong</title>
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #1e1e2f, #2a2a3b);
      color: #e0e0e0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    .container {
      background: rgba(255, 255, 255, 0.05);
      padding: 2rem 3rem;
      border-radius: 12px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    }
    h1 { font-size: 3rem; margin-bottom: 1rem; color: #ff6b6b; }
    p { font-size: 1.2rem; margin-bottom: 2rem; }
    a {
      display: inline-block;
      padding: 0.8rem 1.5rem;
      background: #ff6b6b;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s ease;
    }
    a:hover { background: #ff4c4c; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Something went wrong</h1>
    <p>We encountered an unexpected error. Please try refreshing the page or go back home.</p>
    <a href="{{ url('/') }}">Go Home</a>
  </div>
</body>
</html>
