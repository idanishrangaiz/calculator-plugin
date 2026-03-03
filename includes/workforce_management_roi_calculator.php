<?php

if (!defined('ABSPATH')) {
    exit;
}

// ROI Calculator Shortcode
function wfm_roi_calculator_shortcode() {
    ob_start();
    ?>
    <div class="wfm-container">
        <style>
            .wfm-container {
                font-family: Inter, sans-serif;
                max-width: 1280px;
                margin: auto;
                background: #fff;
                padding: 28px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            }

            /* LAYOUT */
            .wfm-layout { display: flex; gap: 36px; margin-top: 20px; }
            @media(max-width:768px){ .wfm-layout{flex-direction:column;} }
            .wfm-left{flex:1;}
            .wfm-right{flex:1;display:flex;flex-direction:column;gap:20px;}

            /* HEADER */
            .wfm-header{text-align:left;margin-bottom:20px;color:#000;border-bottom: 1px solid #ddd;padding-bottom: 20px;}
            .wfm-header h2{margin:0 0 10px;font-weight:700;color:#000;}
            .wfm-header p{margin:0;color:#000;}

            /* FIELDS */
            .wfm-field{margin-bottom:14px;}
            .wfm-field label{font-weight:500;margin-bottom:6px;display:block;color:#000;line-height: 21px;    font-size: 15px;}
            .wfm-field label .required{color:#EC2227;margin-left:2px;}
            .wfm-field input{
                width:100%;
                padding:10px 12px;
                border-radius:8px;
                border:1px solid #ccc;
                font-size:15px;
                color:#000;
            }

            /* BUTTON */
            .wfm-btn{
                width:100%;
                margin-top:20px;
                padding:14px;
                background:#EC2227 !important;
                color:#fff !important;
                border:none;
                border-radius:10px;
                font-size:16px;
                font-weight:600;
                cursor:pointer;
                outline:none;
                box-shadow:none;
                transition: all 0.3s;
            }
            .wfm-btn:hover{background:#000 !important;}
            .wfm-btn:focus,
            .wfm-btn:active,
            .wfm-btn:focus-visible{
                background:#EC2227 !important;
                outline:none;
                box-shadow:none;
            }
            .wfm-btn:disabled{opacity:0.7;cursor:not-allowed;}

            /* RESULT */
            .wfm-result{
                background:#fafafa;
                border-radius:12px;
                padding:26px;
                box-shadow:0 4px 6px rgba(0,0,0,0.1);
                display:none;
            }
            .wfm-result h3{
                margin:0 0 14px;
                color:#EC2227;
                font-size:20px;
                font-weight:700;
                text-transform:uppercase;
            }
            .wfm-result-value{
                font-size:32px;
                font-weight:700;
                margin-bottom:18px;
                color:#000;
            }
            .wfm-row{
                display:flex;
                justify-content:space-between;
                padding:6px 0;
                font-size:15px;
                color:#000;
            }

            /* EMAIL FORM */
            .wfm-form{
                background:#fafafa;
                padding:20px;
                border-radius:12px;
                margin-bottom:20px;
            }
            .wfm-form span.wfm-form-span{
                font-size: 22px !important;
                font-weight: 600;
                color:#000;
            }
            .wfm-form p {
                margin-top: 9px;
                color:#000;
            }

            /* CTA */
            .wfm-cta{
                padding:32px;
                background:#FFF9F8;
                border-radius:12px;
                box-shadow:0 6px 18px rgba(0,0,0,0.08);
            }
            .wfm-cta h2{font-size:22px;font-weight:700;margin-bottom:12px;color:#000;}
            .wfm-cta-span{color:#EC2227;}
            .wfm-cta p{font-size:15px;color:#000;line-height:1.7;font-weight:600;}
            .wfm-cta a{
                display:inline-block;
                margin-top:12px;
                padding:12px 24px;
                background:#EC2227;
                color:#fff;
                border-radius:8px;
                font-weight:600;
                text-decoration:none;
                transition:all 0.3s;
            }
            .wfm-cta a:hover{background:#000;}

            /* Warning Message */
            .wfm-warning{
                background:#FFF9F8;
                border-left:4px solid #EC2227;
                padding:15px;
                margin-top:15px;
                border-radius:6px;
                color:#EC2227;
                font-weight:600;
                display:none;
            }

            /* Message */
            .wfm-msg{font-weight:600;margin-bottom:10px;}

            /* Loader Spinner */
            .wfm-loader {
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
            .wfm-success-msg{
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
            .wfm-refresh-btn{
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
            .wfm-refresh-btn:hover{background:#EC2227;}
        </style>

        <div class="wfm-layout">
            <!-- LEFT -->
            <div class="wfm-left">
                <div class="wfm-header">
                    <h2>Workforce Management ROI Calculator</h2>
                    <p>Estimate how much your business can save by streamlining scheduling and payroll tasks.</p>
                </div>

                <div class="wfm-field">
                    <label>How many managers in your company are responsible for building and managing employee schedules?<span class="required">*</span></label>
                    <input type="number" id="managers" step="1" min="0" placeholder="e.g. 5">
                </div>

                <div class="wfm-field">
                    <label>What is the average hourly wage of those managers who spend time on scheduling tasks? ($)<span class="required">*</span></label>
                    <input type="number" id="schedulingRate" step="0.01" min="0" placeholder="e.g. 35.50">
                </div>

                <div class="wfm-field">
                    <label>On average, how many hours per week does each manager spend on scheduling activities?<span class="required">*</span></label>
                    <input type="number" id="schedulingHours" step="0.1" min="0" placeholder="e.g. 8">
                </div>

                <div class="wfm-field">
                    <label>How many total hours per week does your team spend calculating employee time worked?<span class="required">*</span></label>
                    <input type="number" id="timeCalcHours" step="0.1" min="0" placeholder="e.g. 12">
                </div>

                <div class="wfm-field">
                    <label>What is the average hourly wage of the employees who perform the time calculation and payroll preparation tasks? ($)<span class="required">*</span></label>
                    <input type="number" id="calcRate" step="0.01" min="0" placeholder="e.g. 28.75">
                </div>

                <button class="wfm-btn" id="calculateROI">Calculate ROI</button>

                <!-- Warning Message -->
                <div class="wfm-warning" id="emailWarning">
                    ⚠️ Please fill the email form on the right to receive your results
                </div>
            </div>

            <!-- RIGHT -->
            <div class="wfm-right">
                <!-- EMAIL FORM (default top) -->
                <div class="wfm-form" id="emailForm">
                    <span class="wfm-form-span">Get Your Results</span>
                    <p>Enter your details to receive the calculation results via email.</p>
                    <div class="wfm-field">
                        <label>First Name<span class="required">*</span></label>
                        <input type="text" id="firstName" required placeholder="John">
                    </div>
                    <div class="wfm-field">
                        <label>Last Name<span class="required">*</span></label>
                        <input type="text" id="lastName" required placeholder="Doe">
                    </div>
                    <div class="wfm-field">
                        <label>Work Email<span class="required">*</span></label>
                        <input type="email" id="userEmail" required placeholder="john@company.com">
                    </div>

                    <!-- Message container above submit -->
                    <div id="wfmMsg" class="wfm-msg" style="color:red;"></div>

                    <button class="wfm-btn" id="submitROIEmail">
                        <span id="submitBtnText">Submit</span>
                    </button>
                </div>

                <!-- SUCCESS MESSAGE & RESULT -->
                <div id="successSection" style="display:none;">
                    <div class="wfm-success-msg" id="successMsg">
                        ✓ Email sent successfully! Check your inbox.
                    </div>
                    
                    <!-- RESULT -->
                    <div class="wfm-result" id="wfmResultBox" style="display:block;">
                        <h3>Your Estimated ROI</h3>
                        <div id="roiResults">
                            <div class="wfm-row"><span>Estimated Annual Savings</span><span class="wfm-result-value" id="annualSavings">$0</span></div>
                            <div class="wfm-row"><span>Weekly Hours Saved</span><span id="hoursSaved">0.0 hrs</span></div>
                        </div>

                        <!-- Refresh Button -->
                        <button class="wfm-refresh-btn" onclick="location.reload()">
                            Calculate Again
                        </button>
                    </div>
                </div>

                <div class="wfm-cta">
                    <h2>
                        Your Workforce Deserves 
                        <span class="wfm-cta-span"> Smarter Management</span>
                    </h2>
                    <p>
                        Don't just calculate ROI, achieve it. Enwage gives you the tools to streamline scheduling, payroll, and compliance while maximizing returns.
                    </p>
                    <a href="https://enwage.com/book-a-demo/?utm_source=roi_calculator_page&utm_medium=button&utm_campaign=roi_calculator_page" target="_blank">
                        Schedule a Demo
                    </a>
                </div>
            </div>
        </div>

        <script>
            (function($){

            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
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

            function validName(name){
                return /^[a-zA-Z\s]+$/.test(name);
            }

            let calculatedData = null;

            // Name fields - allow only letters and spaces
            $('#firstName, #lastName').on('input', function() {
                let val = $(this).val();
                val = val.replace(/[^a-zA-Z\s]/g, '');
                $(this).val(val);
            });

            /* CALCULATE BUTTON */
            $('#calculateROI').on('click', function(){
                const managers = parseFloat($('#managers').val());
                const schedulingRate = parseFloat($('#schedulingRate').val());
                const schedulingHours = parseFloat($('#schedulingHours').val());
                const timeCalcHours = parseFloat($('#timeCalcHours').val());
                const calcRate = parseFloat($('#calcRate').val());

                const $warning = $('#emailWarning');
                
                if(isNaN(managers) || isNaN(schedulingRate) || isNaN(schedulingHours) || 
                   isNaN(timeCalcHours) || isNaN(calcRate) || 
                   managers <= 0 || schedulingRate <= 0 || schedulingHours <= 0 || 
                   timeCalcHours <= 0 || calcRate <= 0) {
                    $warning.text('⚠️ Please fill all calculator fields correctly with valid values.');
                    $warning.show();
                    return;
                }

                const efficiency = 0.2642;
                const weeklyCostScheduling = managers * schedulingHours * schedulingRate;
                const weeklyCostTimeCalc = timeCalcHours * calcRate;
                const annualSavings = (weeklyCostScheduling + weeklyCostTimeCalc) * 52 * efficiency;
                const weeklyHoursSaved = (managers * schedulingHours + timeCalcHours) * efficiency;

                // Store calculated data
                calculatedData = {
                    annualSavings: annualSavings,
                    weeklyHoursSaved: weeklyHoursSaved,
                    managers: managers,
                    schedulingRate: schedulingRate,
                    schedulingHours: schedulingHours,
                    timeCalcHours: timeCalcHours,
                    calcRate: calcRate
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
            $('#submitROIEmail').on('click', function(){
                const firstName = $('#firstName').val().trim();
                const lastName = $('#lastName').val().trim();
                const email = $('#userEmail').val().trim();
                const $msg = $('#wfmMsg');
                const $btnText = $('#submitBtnText');
                const $btn = $(this);
                
                $msg.text('');
                $msg.css('color','red');

                // Check if calculation is done
                if(!calculatedData){
                    $msg.text('Please calculate ROI first using the calculator on the left.');
                    return;
                }

                // Validate first name
                if(!firstName){
                    $msg.text('Please enter your first name.');
                    return;
                }
                
                if(!validName(firstName)){
                    $msg.text('First name should contain only letters and spaces.');
                    return;
                }

                // Validate last name
                if(!lastName){
                    $msg.text('Please enter your last name.');
                    return;
                }
                
                if(!validName(lastName)){
                    $msg.text('Last name should contain only letters and spaces.');
                    return;
                }

                // Validate email
                if(!email || !validEmail(email)){
                    $msg.text('Please enter a valid work email.');
                    return;
                }

                // Show inline loader
                $btn.prop('disabled', true);
                $btnText.html('Sending<span class="wfm-loader"></span>');

                $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
                    action:'send_roi_email',
                    firstName: firstName,
                    lastName: lastName,
                    email: email,
                    annualSavings: calculatedData.annualSavings.toFixed(2),
                    weeklyHoursSaved: calculatedData.weeklyHoursSaved.toFixed(1),
                    managers: calculatedData.managers,
                    schedulingRate: calculatedData.schedulingRate,
                    schedulingHours: calculatedData.schedulingHours,
                    timeCalcHours: calculatedData.timeCalcHours,
                    calcRate: calculatedData.calcRate
                }).done(function(){
                    // Hide email form
                    $('#emailForm').hide();
                    
                    // Show success section with results
                    $('#successMsg').show();
                    $('#annualSavings').text('$' + formatNumber(Math.round(calculatedData.annualSavings)));
                    $('#hoursSaved').text(calculatedData.weeklyHoursSaved.toFixed(1) + ' hrs');
                    $('#successSection').show();
                    
                    // Disable calculator inputs
                    $('#managers, #schedulingRate, #schedulingHours, #timeCalcHours, #calcRate, #calculateROI').prop('disabled', true);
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

add_shortcode('wfm_roi_calculator', 'wfm_roi_calculator_shortcode');

/* =========================
   EMAIL HANDLER
========================= */
add_action('wp_ajax_send_roi_email','send_roi_email');
add_action('wp_ajax_nopriv_send_roi_email','send_roi_email');

function send_roi_email(){
    $firstName = sanitize_text_field($_POST['firstName']);
    $lastName = sanitize_text_field($_POST['lastName']);
    $email = sanitize_email($_POST['email']);
    $annualSavings = sanitize_text_field($_POST['annualSavings']);
    $weeklyHoursSaved = sanitize_text_field($_POST['weeklyHoursSaved']);

    if(empty($firstName) || empty($lastName) || !is_email($email) || floatval($annualSavings) <= 0){
        wp_send_json_error();
    }
    
    // Validate names - only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $firstName) || !preg_match('/^[a-zA-Z\s]+$/', $lastName)){
        wp_send_json_error();
    }

    // Format amounts
    $formattedSavings = '$' . number_format((float)$annualSavings, 0, '.', ',');
    $formattedHours = number_format((float)$weeklyHoursSaved, 1) . ' hrs';

    // USER EMAIL
    $subject = 'Your Workforce Management ROI Calculator Results';
    $message = roi_email_template($firstName, $lastName, $formattedSavings, $formattedHours);
    wp_mail($email, $subject, $message, ['Content-Type: text/html; charset=UTF-8']);

    // ADMIN EMAIL
    $admin_message = "
    <p><strong>New ROI Calculator Submission</strong></p>
    <p>Name: {$firstName} {$lastName}</p>
    <p>Email: {$email}</p>
    <p>Estimated Annual Savings: {$formattedSavings}</p>
    <p>Weekly Hours Saved: {$formattedHours}</p>";

    wp_mail(
        'shaheryar@enwage.com',
        'New ROI Calculator Lead',
        $admin_message,
        ['Content-Type: text/html; charset=UTF-8','Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com']
    );

    wp_send_json_success();
}

/* =========================
   EMAIL TEMPLATE
========================= */
function roi_email_template($firstName, $lastName, $annualSavings, $hoursSaved){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ROI Calculator Results</title>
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
                            <p style="margin:0 0 20px;font-size:16px;color:#333333;">Hi <strong>'.$firstName.'</strong>,</p>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                Thank you for using the Enwage Workforce Management ROI Calculator. Based on the information you provided, here are your estimated results:
                            </p>
                            
                            <!-- Results Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Estimated Annual Cost Savings:</p>
                                        <p style="margin:0 0 15px;font-size:32px;font-weight:700;color:#EC2227;">'.$annualSavings.'</p>
                                        <p style="margin:0;font-size:14px;color:#666666;">Estimated Annual Time Savings: <strong>'.$hoursSaved.'</strong> per week</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                These insights highlight the potential impact of optimizing scheduling, payroll, and workforce management with Enwage.
                            </p>
                            
                            <p style="margin:0 0 10px;font-size:15px;color:#555555;font-weight:600;">
                                What\'s Next?
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Our experts can help you turn these savings into real business outcomes. From automating scheduling to streamlining payroll, Enwage gives you the tools to work smarter and reduce costs.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=roi_calculator_email&utm_medium=email&utm_campaign=roi_calculator" 
                                           style="display:inline-block;padding:14px 40px;background-color:#EC2227;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;font-size:16px;">
                                            Schedule a Demo
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:30px 0 0;font-size:15px;color:#555555;">
                                We look forward to helping your organization achieve smarter workforce management.<br><br>
                                Best regards,<br>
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