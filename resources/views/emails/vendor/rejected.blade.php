
<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #ef4444;">Vendor Application Update</h2>
    <p>Dear {{ $user->name }},</p>
    <p>Thank you for your interest in becoming a vendor on RentalPro Marketplace.</p>
    <p>After careful review, we regret to inform you that your application has not been approved at this time.</p>
    @if($reason)
    <div style="background: #fef2f2; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ef4444;">
        <p><strong>Reason:</strong> {{ $reason }}</p>
    </div>
    @endif
    <p>You may reapply after addressing the concerns mentioned above.</p>
    <p>Best regards,<br>The RentalPro Team</p>
</body>
</html>
