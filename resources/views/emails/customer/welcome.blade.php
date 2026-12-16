<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #2563eb;">Welcome to RentalPro! 🎉</h2>
    <p>Dear {{ $user->name }},</p>
    <p>Thank you for joining RentalPro Marketplace! Your account has been successfully created.</p>
    <p>Start exploring thousands of rental products and services for your events and needs.</p>
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ route('login') }}" style="background: #2563eb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; display: inline-block;">Start Exploring</a>
    </div>
    <p>Happy Renting!<br>The RentalPro Team</p>
</body>
</html>
