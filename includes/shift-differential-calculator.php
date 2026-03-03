<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================
   SHORTCODE
========================= */
function shift_differential_calculator_shortcode() {
ob_start(); ?>

<div class="shift-container">
<style>
.shift-container{
    max-width:1200px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    font-family:Inter,Arial,sans-serif;
}
.shift-layout{display:flex;gap:30px;}
@media(max-width:768px){.shift-layout{flex-direction:column;}}
.shift-left,.shift-right{flex:1;}

.shift-header{margin-bottom:30px;border-bottom: 1px solid #ddd;padding-bottom: 20px;}
.shift-header h2{margin:0;font-weight:700;color:#000;}
.shift-header p{margin:5px 0 15px;color:#000;}

.shift-field{margin-bottom:14px;}
.shift-field label{font-weight:600;display:block;margin-bottom:6px;color:#000;}
.shift-field label .required{color:#EC2227;margin-left:2px;}
.shift-field input,.shift-field select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
    color:#000;
}

/* Buttons style */
.shift-btn{
    width:100%;
    padding:14px;
    background:#EC2227;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition: all 0.3s;
    margin-top:10px;
    position:relative;
}
.shift-btn:hover{background:#000;}
.shift-btn:focus{outline:none;background:#EC2227;}
.shift-btn:disabled{opacity:0.7;cursor:not-allowed;}

.shift-result{
    background:#fafafa;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    display:none;
}
.shift-result h3{margin-top:0;color:#EC2227;}
.shift-result p{color:#000;}
.shift-result p strong{color:#000;}

.shift-form{background:#fafafa;padding:20px;border-radius:12px;margin-bottom:20px;}
.shift-form span.shift-form-span{
    font-size: 22px !important;
    font-weight: 600;
    color:#000;
}
.shift-form p {
    margin-top: 9px;
    color:#000;
}
.shift-cta{
    padding:20px;
    background:#FFF9F8;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}
.shift-cta h3{font-size:18px;font-weight:700;margin-bottom:12px;color:#000;}
.shift-cta p{font-size:15px;color:#000;line-height:1.7;font-weight: 600;}
.shift-cta a{
    display:inline-block;
    padding:12px 24px;
    background:#EC2227;
    color:#fff;
    border-radius:8px;
    font-weight:600;
    text-decoration:none;
    transition:all 0.3s;
}
.shift-cta a:hover{background:#000;}

.shift-msg{font-weight:600;margin-bottom:10px;}
.shift-warning{
    background:#FFF9F8;
    border-left:4px solid #EC2227;
    padding:15px;
    margin-top:15px;
    border-radius:6px;
    color:#EC2227;
    font-weight:600;
    display:none;
}

/* Loader Spinner - Inline with text */
.shift-loader {
    display: inline-block;
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
    margin-left: 8px;
    vertical-align: middle;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Success Message */
.shift-success-msg{
    background:#f0fdf4;
    border-left:4px solid #10b981;
    padding:15px;
    margin-bottom:15px;
    border-radius:6px;
    color:#059669;
    font-weight:600;
    display:none;
}

/* Refresh Button */
.shift-refresh-btn{
    width:100%;
    padding:14px;
    background:#000;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition: all 0.3s;
    margin-top:15px;
}
.shift-refresh-btn:hover{background:#EC2227;}
</style>

<div class="shift-layout">

<!-- LEFT SIDE -->
<div class="shift-left">
    <div class="shift-header">
        <h2>Shift Differential Calculator</h2>
        <p>Estimate your shift differential pay.</p>
    </div>

    <div class="shift-field">
        <label>Base Hourly Rate ($)<span class="required">*</span></label>
        <input type="text" id="baseRate" placeholder="e.g. 25.50" inputmode="decimal">
    </div>

    <div class="shift-field">
        <label>Shift Differential Type<span class="required">*</span></label>
        <select id="diffType">
            <option value="percentage">Percentage (%)</option>
            <option value="flat">Flat Amount ($)</option>
        </select>
    </div>

    <div class="shift-field">
        <label>Differential Value<span class="required">*</span></label>
        <input type="text" id="diffValue" placeholder="e.g. 15" inputmode="decimal">
    </div>

    <div class="shift-field">
        <label>Hours Worked<span class="required">*</span></label>
        <input type="text" id="hoursWorked" placeholder="e.g. 160" inputmode="decimal">
    </div>

    <button class="shift-btn" id="calculateShift">Calculate</button>
    
    <!-- Warning Message -->
    <div class="shift-warning" id="emailWarning">
        ⚠️ Please fill the email form on the right to receive your results
    </div>
</div>

<!-- RIGHT SIDE -->
<div class="shift-right">

    <!-- EMAIL FORM (default top) -->
    <div class="shift-form" id="emailForm">
        <span class="shift-form-span">Get Your Results</span>
        <p>Enter your details to receive the calculation results via email.</p>
        <div class="shift-field">
            <label>Name<span class="required">*</span></label>
            <input type="text" id="userName" required placeholder="John Doe">
        </div>
        <div class="shift-field">
            <label>Work Email<span class="required">*</span></label>
            <input type="email" id="userEmail" required placeholder="john@company.com">
        </div>

        <!-- Message container above submit -->
        <div id="shiftMsg" class="shift-msg" style="color:red;"></div>

        <button class="shift-btn" id="submitShiftEmail">
            <span id="submitBtnText">Submit</span>
        </button>
    </div>

    <!-- SUCCESS MESSAGE & RESULT -->
    <div id="successSection" style="display:none;">
        <div class="shift-success-msg" id="successMsg">
            ✓ Email sent successfully! Check your inbox.
        </div>
        
        <!-- RESULT -->
        <div class="shift-result" id="shiftResultBox" style="display:block;">
            <h3>Your Estimated Shift Differential Pay</h3>
            <div id="shiftResult"></div>
            
            <!-- Refresh Button -->
            <button class="shift-refresh-btn" onclick="location.reload()">
                Calculate Again
            </button>
        </div>
    </div>

    <!-- CTA (always bottom, never hide) -->
    <div class="shift-cta">
        <p>Use this calculator to estimate shift differential costs, then see how Enwage supports smarter workforce and payroll management.</p>
        <a href="https://enwage.com/book-a-demo/?utm_source=shift_differential_calculator_page&utm_medium=button&utm_campaign=shift_differential_calculator_page%20" target="_blank">See How Enwage Works</a>
    </div>

</div>
</div>

<script>
(function($){

// Format number with commas
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Remove commas and parse
function parseFormattedNumber(str) {
    return parseFloat(str.replace(/,/g, '')) || 0;
}

// Format input as user types
function formatInputValue(input) {
    let val = input.val().replace(/,/g, '');
    if (val && !isNaN(val)) {
        input.val(formatNumber(val));
    }
}

function validEmail(email){
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return false;
    
    // List of blocked personal email domains
    const blockedDomains = [
        'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 
        'aol.com', 'icloud.com', 'mail.com', 'protonmail.com',
        'yandex.com', 'zoho.com', 'gmx.com', 'inbox.com',
        'live.com', 'msn.com', 'yahoo.co.uk', 'googlemail.com',
        'me.com', 'mac.com', 'ymail.com', 'rocketmail.com'
    ];
    
    const domain = email.split('@')[1].toLowerCase();
    return !blockedDomains.includes(domain);
}

// Validate name - only letters and spaces
function validName(name){
    return /^[a-zA-Z\s]+$/.test(name);
}

let calculatedData = null;

// Format inputs on blur
$('#baseRate, #diffValue, #hoursWorked').on('blur', function() {
    formatInputValue($(this));
});

// Allow only numbers, decimals and commas
$('#baseRate, #diffValue, #hoursWorked').on('input', function() {
    let val = $(this).val().replace(/[^\d.]/g, '');
    $(this).val(val);
});

// Name field - allow only letters and spaces
$('#userName').on('input', function() {
    let val = $(this).val();
    // Remove any numbers or special characters
    val = val.replace(/[^a-zA-Z\s]/g, '');
    $(this).val(val);
});

/* CALCULATE BUTTON */
$('#calculateShift').on('click', function(){
    const base = parseFormattedNumber($('#baseRate').val());
    const type = $('#diffType').val();
    const diff = parseFormattedNumber($('#diffValue').val());
    const hours = parseFormattedNumber($('#hoursWorked').val());

    const $warning = $('#emailWarning');
    
    if(isNaN(base)||isNaN(diff)||isNaN(hours)||base<=0||diff<=0||hours<=0){
        $warning.text('⚠️ Please fill all calculator fields correctly.');
        $warning.show();
        return;
    }

    let diffPerHour = (type === 'percentage') ? base*(diff/100) : diff;
    let adjusted = base + diffPerHour;
    let finalPay = adjusted * hours;

    // Store calculated data
    calculatedData = {
        base: base,
        diffPerHour: diffPerHour,
        adjusted: adjusted,
        finalPay: finalPay
    };

    // Show warning to fill email form
    $warning.text('⚠️ Please fill the email form on the right to receive your results');
    $warning.show();
    
    // Scroll to email form on mobile
    if($(window).width() < 768){
        $('html, body').animate({
            scrollTop: $('#emailForm').offset().top - 20
        }, 500);
    }
});

/* EMAIL SUBMIT */
$('#submitShiftEmail').on('click', function(){
    const name = $('#userName').val().trim();
    const email = $('#userEmail').val().trim();
    const $msg = $('#shiftMsg');
    const $btnText = $('#submitBtnText');
    const $btn = $(this);
    
    $msg.text('');
    $msg.css('color','red');

    // Check if calculation is done
    if(!calculatedData){
        $msg.text('Please calculate shift differential first using the calculator on the left.');
        return;
    }

    // Validate name - only letters
    if(!name){
        $msg.text('Please enter your name.');
        return;
    }
    
    if(!validName(name)){
        $msg.text('Name should contain only letters and spaces.');
        return;
    }

    // Validate email
    if(!email || !validEmail(email)){
        $msg.text('Please enter a valid work email.');
        return;
    }

    // Show inline loader
    $btn.prop('disabled', true);
    $btnText.html('Sending<span class="shift-loader"></span>');

    $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
        action:'send_shift_email',
        name:name,
        email:email,
        amount:calculatedData.finalPay.toFixed(2)
    }).done(function(){
        // Hide email form
        $('#emailForm').hide();
        
        // Show success section with results
        $('#successMsg').show();
        $('#shiftResult').html(`
            <p><strong>Base Rate:</strong> $${formatNumber(calculatedData.base.toFixed(2))}</p>
            <p><strong>Differential per Hour:</strong> $${formatNumber(calculatedData.diffPerHour.toFixed(2))}</p>
            <p><strong>Adjusted Rate:</strong> $${formatNumber(calculatedData.adjusted.toFixed(2))}</p>
            <p><strong>Total Pay:</strong> $${formatNumber(calculatedData.finalPay.toFixed(2))}</p>
        `);
        $('#successSection').show();
        
        // Disable calculator inputs
        $('#baseRate, #diffType, #diffValue, #hoursWorked, #calculateShift').prop('disabled', true);
        $('#emailWarning').hide();
        
        // Scroll to results on mobile
        if($(window).width() < 768){
            $('html, body').animate({
                scrollTop: $('#successSection').offset().top - 20
            }, 500);
        }
        
    }).fail(function(){
        $msg.css('color','red').text('Error sending email. Please try again.');
        $btnText.text('Submit');
        $btn.prop('disabled', false);
    });
});

})(jQuery);
</script>

</div>
<?php
return ob_get_clean();
}
add_shortcode('shift_differential_calculator','shift_differential_calculator_shortcode');

/* =========================
   EMAIL HANDLER
========================= */
add_action('wp_ajax_send_shift_email','send_shift_email');
add_action('wp_ajax_nopriv_send_shift_email','send_shift_email');

function send_shift_email(){
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $amount = sanitize_text_field($_POST['amount']);

    if(empty($name)||!is_email($email)||floatval($amount)<=0){
        wp_send_json_error();
    }
    
    // Validate name - only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $name)){
        wp_send_json_error();
    }

    // USER EMAIL
    $subject = 'Your Shift Differential Pay Estimate';
    $message = shift_email_template($name, $amount);
    wp_mail($email, $subject, $message, ['Content-Type: text/html; charset=UTF-8']);

    // ADMIN EMAIL
    $admin_message = "
    <p><strong>New Shift Differential Submission</strong></p>
    <p>Name: {$name}</p>
    <p>Email: {$email}</p>
    <p>Estimated Pay: \${$amount}</p>";

    wp_mail(
        'shaheryar@enwage.com',
       'New Shift Differential Lead',
        $admin_message,
        ['Content-Type: text/html; charset=UTF-8','Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com']
    );
    
    wp_send_json_success();
}

/* =========================
   EMAIL TEMPLATE
========================= */
function shift_email_template($name, $amount){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    
    // Format amount with commas
    $formatted_amount = number_format((float)$amount, 2, '.', ',');

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Shift Differential Results</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" style="width:100%;border-collapse:collapse;background-color:#f4f4f4;">
        <tr>
            <td align="center" style="padding:40px 20px;">
                <table role="presentation" style="max-width:600px;width:100%;border-collapse:collapse;background-color:#ffffff;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#000000;padding:30px 20px;text-align:center;border-radius:12px 12px 0 0;">
                            <img src="https://enwage.com/wp-content/uploads/2026/01/enwage-white-logo.png" alt="Enwage Logo" style="height:50px;width:auto;display:block;margin:0 auto;" />
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding:40px 30px;color:#333333;line-height:1.6;">
                            <p style="margin:0 0 20px;font-size:16px;color:#333333;">Hi <strong>'.$name.'</strong>,</p>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                Thank you for using the Enwage Shift Differential Calculator. Based on the details you provided, here is your estimated result:
                            </p>
                            
                            <!-- Amount Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Estimated Shift Differential Pay:</p>
                                        <p style="margin:0;font-size:32px;font-weight:700;color:#EC2227;">$'.$formatted_amount.'</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                This estimate reflects the additional compensation applied to base wages when shift differentials are included. It helps you understand adjusted hourly rates and total earnings more clearly, supporting accurate payroll planning and fair compensation.
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Enwage centralizes shift pay and payroll management, making it easy for teams to apply compensation rules accurately, reduce errors, and optimize labor costs. Book a demo today to see how it can benefit your business.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=shift_differential_calculator_email&utm_medium=email&utm_campaign=shift_differential_calculator" 
                                           style="display:inline-block;padding:14px 40px;background-color:#EC2227;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;font-size:16px;">
                                            Book a Demo
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:30px 0 0;font-size:15px;color:#555555;">
                                Best Regards,<br>
                                <strong>The Enwage Team</strong>
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8f9fa;padding:20px;text-align:center;border-top:1px solid #e9ecef;border-radius:0 0 12px 12px;">
                            <p style="margin:0;font-size:13px;color:#999999;">
                                Powered by Enwage<br>
                                &copy; '.date('Y').' '.$site_name.'. All rights reserved.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
}