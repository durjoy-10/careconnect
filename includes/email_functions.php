<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // You'll need to install PHPMailer via Composer

class EmailService {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        
        // Server settings
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.your-email-provider.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'noreply@careconnect.com';
        $this->mail->Password = 'your-email-password';
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;
        
        // Sender
        $this->mail->setFrom('noreply@careconnect.com', 'CareConnect');
        $this->mail->isHTML(true);
    }
    
    public function sendBookingConfirmation($booking, $client, $caregiver) {
        try {
            $this->mail->addAddress($client['email'], $client['name']);
            $this->mail->Subject = 'Booking Confirmation - CareConnect';
            
            $body = "
            <h2>Booking Confirmed!</h2>
            <p>Dear {$client['name']},</p>
            <p>Your booking with {$caregiver['name']} has been confirmed.</p>
            
            <h3>Booking Details:</h3>
            <ul>
                <li><strong>Service:</strong> {$booking['service_type']}</li>
                <li><strong>Date:</strong> " . date('F j, Y', strtotime($booking['booking_date'])) . "</li>
                <li><strong>Time:</strong> " . date('g:i A', strtotime($booking['booking_time'])) . "</li>
                <li><strong>Duration:</strong> {$booking['duration_hours']} hours</li>
                <li><strong>Total Amount:</strong> $" . number_format($booking['total_amount'], 2) . "</li>
            </ul>
            
            <p>You can view your booking details and message your caregiver through your CareConnect dashboard.</p>
            
            <p>Thank you for choosing CareConnect!</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            
            // Also send to caregiver
            $this->sendCaregiverNotification($booking, $client, $caregiver);
            
            return true;
        } catch (Exception $e) {
            error_log("Email error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    private function sendCaregiverNotification($booking, $client, $caregiver) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($caregiver['email'], $caregiver['name']);
            $this->mail->Subject = 'New Booking - CareConnect';
            
            $body = "
            <h2>New Booking Received!</h2>
            <p>Dear {$caregiver['name']},</p>
            <p>You have received a new booking from {$client['name']}.</p>
            
            <h3>Booking Details:</h3>
            <ul>
                <li><strong>Service:</strong> {$booking['service_type']}</li>
                <li><strong>Date:</strong> " . date('F j, Y', strtotime($booking['booking_date'])) . "</li>
                <li><strong>Time:</strong> " . date('g:i A', strtotime($booking['booking_time'])) . "</li>
                <li><strong>Duration:</strong> {$booking['duration_hours']} hours</li>
                <li><strong>Client:</strong> {$client['name']}</li>
                <li><strong>Client Phone:</strong> {$client['phone']}</li>
            </ul>
            
            <p>Please review the booking details in your caregiver dashboard.</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            
            return true;
        } catch (Exception $e) {
            error_log("Caregiver email error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    public function sendPasswordReset($email, $name, $resetToken) {
        try {
            $this->mail->addAddress($email, $name);
            $this->mail->Subject = 'Password Reset - CareConnect';
            
            $resetLink = "https://careconnect.com/auth/reset-password.php?token=" . urlencode($resetToken);
            
            $body = "
            <h2>Password Reset Request</h2>
            <p>Dear {$name},</p>
            <p>We received a request to reset your password. Click the link below to create a new password:</p>
            
            <p><a href='{$resetLink}' style='background: #2c7873; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Reset Password</a></p>
            
            <p>This link will expire in 1 hour for security reasons.</p>
            
            <p>If you didn't request a password reset, please ignore this email.</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            
            return true;
        } catch (Exception $e) {
            error_log("Password reset email error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    public function sendBookingReminder($booking, $client, $caregiver) {
        try {
            // Send to client
            $this->mail->addAddress($client['email'], $client['name']);
            $this->mail->Subject = 'Booking Reminder - CareConnect';
            
            $body = "
            <h2>Booking Reminder</h2>
            <p>Dear {$client['name']},</p>
            <p>This is a friendly reminder about your upcoming booking with {$caregiver['name']}.</p>
            
            <h3>Booking Details:</h3>
            <ul>
                <li><strong>Date:</strong> " . date('F j, Y', strtotime($booking['booking_date'])) . "</li>
                <li><strong>Time:</strong> " . date('g:i A', strtotime($booking['booking_time'])) . "</li>
                <li><strong>Duration:</strong> {$booking['duration_hours']} hours</li>
            </ul>
            
            <p>If you need to make any changes, please contact your caregiver through the messaging system.</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            
            return true;
        } catch (Exception $e) {
            error_log("Reminder email error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
}
?>