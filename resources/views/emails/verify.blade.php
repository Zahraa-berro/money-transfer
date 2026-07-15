<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Verify Your Email</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8f9fa; padding: 30px;">
  <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; padding: 40px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 style="color: #4c2f8b;">Hello {{ $name }} 🎉</h2>
    <p>Thanks for joining <strong>Money Transfer App</strong>!</p>
    <p>Before you can log in, please verify your email address by clicking the button below:</p>

    <a href="{{ url('/verify-email?token=' . $token) }}"
       style="display:inline-block; background: linear-gradient(to right, #4c2f8b, #7d44c4);
              color: white; padding: 14px 28px; border-radius: 8px;
              text-decoration: none; font-weight: bold; margin-top: 20px;">
      Verify My Email
    </a>

    <p style="margin-top: 25px; color: #555; font-size: 14px;">
      Or click this link directly:<br>
      <a href="{{ url('/verify-email?token=' . $token) }}" style="color:#7d44c4;">
        {{ url('/verify-email?token=' . $token) }}
      </a>
    </p>

    <p style="margin-top: 30px; color: #666;">If you didn’t sign up, you can safely ignore this email.</p>
    <p style="margin-top: 10px; color: #aaa;">– The Money Transfer Team</p>
  </div>
</body>
</html>
