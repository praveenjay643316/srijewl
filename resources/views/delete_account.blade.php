<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Account Request – Aadis Market</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; color: #333; }
    .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h1 { color: #8437FF; }
    label, input, textarea { display: block; width: 100%; margin-top: 15px; }
    button { margin-top: 20px; background: #8437FF; color: white; padding: 10px 20px; border: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Delete Account Request</h1>
    <p>If you'd like to request deletion of your Aadis Market account and data, please fill out the form below:</p>
    
    <form method="POST" action="{{ route('delete.account.submit') }}">
      @csrf
      <label for="email">Registered Email Address</label>
      <input type="email" name="email" id="email" required>

      <label for="reason">Reason (optional)</label>
      <textarea name="reason" id="reason" rows="4"></textarea>

      <button type="submit">Submit Request</button>
    </form>
  </div>
</body>
</html>
