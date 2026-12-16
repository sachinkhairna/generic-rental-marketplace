<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #2563eb;">Vendor Registration Received</h2>
    <p>Dear {{ $user->name }},</p>
    <p>Thank you for registering as a vendor on RentalPro Marketplace!</p>
    <p>Your application is currently <strong>pending approval</strong>. Our team will review it within 24-48 hours.</p>
    <div style="background: #f3f4f6; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Status:</strong> <span style="color: #f59e0b;">Pending Approval</span></p>
    </div>
    <p>You will receive another email once your account is approved.</p>
    <p>Best regards,<br>The RentalPro Team</p>
</body>
</html>
