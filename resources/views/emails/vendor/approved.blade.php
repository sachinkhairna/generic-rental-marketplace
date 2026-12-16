<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #10b981;">Congratulations! Your Vendor Account is Approved</h2>
    <p>Dear {{ $user->name }},</p>
    <p>Great news! Your vendor application has been <strong>approved</strong> by {{ $adminName }}.</p>
    <p>You can now list your products, receive bookings, and access your vendor dashboard.</p>
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ route('login') }}" style="background: #2563eb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; display: inline-block;">Login to Vendor Dashboard</a>
    </div>
    <p>Welcome to the RentalPro family!</p>
</body>
</html>
