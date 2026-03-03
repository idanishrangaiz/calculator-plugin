<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================
   SHORTCODE
========================= */
function fica_tip_credit_calculator_shortcode() {
    ob_start();
    ?>
    <div class="fica-container">
        <style>
        /* ---- DESIGN ---- */
        .fica-container {
            font-family: Inter, sans-serif;
            max-width:1280px;
            margin:auto;
            background:#fff;
            padding:28px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }
        .fica-layout{display:flex;gap:36px;margin-top:20px;}
        @media(max-width:768px){.fica-layout{flex-direction:column;}}
        .fica-left,.fica-right{flex:1;}
        .fica-header{margin-bottom:40px; border-bottom: 1px solid #ddd; padding-bottom: 30px;}
        .fica-header h2{margin:0 0 10px;font-weight:700;color:#000;}
        .fica-header p{margin:0;color:#000;line-height:1.6;}
        .fica-field{margin-bottom:14px;}
        .fica-field label{font-weight:600;margin-bottom:6px;display:block;color:#000;}
        .fica-field label .required{color:#EC2227;margin-left:2px;}
        .fica-field input{width:100%;padding:10px 12px;border-radius:8px;border:1px solid #ccc;font-size:15px;color:#000;}
        .fica-note{font-size:13px;color:#000;margin-top:10px;}
        .fica-lead-form{background:#fafafa;border-radius:12px;padding:26px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
        span.fica-lead-form-span{font-size:22px !important;font-weight: 600;color:#000;}
        .fica-lead-form p{margin:10px 0 16px;color:#000;}
        .fica-submit{width:100%;margin-top:10px;padding:14px;background:#EC2227;border:none;border-radius:10px;color:#fff;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s;position:relative;}
        .fica-submit:hover{background:#000;}
        .fica-submit:focus{outline:none;background:#EC2227;}
        .fica-submit:disabled{opacity:0.7;cursor:not-allowed;}
        .fica-msg{font-weight:600;margin-bottom:10px;}
        .fica-result{background:#fafafa;border-radius:12px;padding:26px;box-shadow:0 4px 6px rgba(0,0,0,0.1);display:none;}
        .fica-result h3{margin:0 0 14px;color:#EC2227;font-size:20px;font-weight:700;text-transform:uppercase;}
        .fica-row{display:flex;justify-content:space-between;padding:6px 0;font-size:15px; border-bottom: 1px solid #ddd !important;color:#000;}
        .fica-final{font-size:32px;font-weight:700;margin-top:12px;color:#EC2227;}
        .fica-cta{margin-top:20px;padding:32px;background:#FFF9F8;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.08);}
        .fica-cta p{font-size:15px;color:#000;line-height:1.7;font-weight: 600;}
        .fica-cta a{display:inline-block;margin-top:12px;padding:12px 24px;background:#EC2227;color:#fff;border-radius:8px;font-weight:600;text-decoration:none;transition:all 0.3s;}
        .fica-cta a:hover{background:#000;}
        .fics-row-span {font-weight: 600; font-size: 16px;color:#000;}
        
        /* Calculate Button */
        .fica-calculate-btn{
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
        }
        .fica-calculate-btn:hover{background:#000;}
        .fica-calculate-btn:focus{outline:none;background:#EC2227;}
        .fica-calculate-btn:disabled{opacity:0.7;cursor:not-allowed;}
        
        /* Warning Message */
        .fica-warning{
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
        .fica-loader {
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
        .fica-success-msg{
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
        .fica-refresh-btn{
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
        .fica-refresh-btn:hover{background:#EC2227;}
        </style>

        <div class="fica-layout">
            <!-- LEFT -->
            <div class="fica-left">
                <div class="fica-header">
                    <h2>FICA Tip Credit Calculator</h2>
                    <p>Estimate your employer FICA tax savings on tipped employees.</p>
                </div>

                <div class="fica-field">
                    <label>Total Tips Earned ($)<span class="required">*</span></label>
                    <input type="text" id="ficaTips" placeholder="e.g. 50,000" inputmode="decimal">
                </div>

                <div class="fica-field">
                    <label>Total Hours Worked<span class="required">*</span></label>
                    <input type="text" id="ficaHours" placeholder="e.g. 2,000" inputmode="decimal">
                </div>

                <p class="fica-note">* IRS federal minimum wage base of $5.15/hour is applied.</p>
                
                <button class="fica-calculate-btn" id="ficaCalculateBtn">Calculate</button>
                
                <!-- Warning Message -->
                <div class="fica-warning" id="ficaEmailWarning">
                    ⚠️ Please fill the email form on the right to receive your results
                </div>
            </div>

            <!-- RIGHT -->
            <div class="fica-right">

                <!-- EMAIL FORM (default top) -->
                <div class="fica-lead-form" id="ficaFormBox">
                    <span class="fica-lead-form-span">Get Your Results</span>
                    <p>Enter your details to receive the calculation results via email.</p>

                    <div class="fica-field">
                        <label>Name<span class="required">*</span></label>
                        <input type="text" id="leadName" placeholder="John Doe" required>
                    </div>

                    <div class="fica-field">
                        <label>Work Email<span class="required">*</span></label>
                        <input type="email" id="leadEmail" placeholder="john@company.com" required>
                    </div>

                    <!-- Message container above submit -->
                    <div id="ficaMsg" class="fica-msg" style="color:red;"></div>

                    <button class="fica-submit" id="ficaSubmitBtn">
                        <span id="ficaSubmitBtnText">Submit</span>
                    </button>
                </div>

                <!-- SUCCESS MESSAGE & RESULT -->
                <div id="ficaSuccessSection" style="display:none;">
                    <div class="fica-success-msg" id="ficaSuccessMsg">
                        ✓ Email sent successfully! Check your inbox.
                    </div>
                    
                    <!-- RESULT -->
                    <div class="fica-result" id="ficaResultBox" style="display:block;">
                        <h3>Estimated Credit</h3>
                        <div class="fica-row"><span class="fics-row-span">Total Tips</span><span>$<span id="rTips">0.00</span></span></div>
                        <div class="fica-row"><span class="fics-row-span">Minimum Wage Base</span><span>$<span id="rMin">0.00</span></span></div>
                        <div class="fica-row"><span class="fics-row-span">Eligible Tips</span><span>$<span id="rEligible">0.00</span></span></div>
                        <div class="fica-row"><span class="fics-row-span">Employer FICA (7.65%)</span><span>$<span id="rFica">0.00</span></span></div>
                        <div class="fica-final">$<span id="rCredit">0.00</span></div>

                        <!-- Refresh Button -->
                        <button class="fica-refresh-btn" onclick="location.reload()">
                            Calculate Again
                        </button>
                    </div>
                </div>

                <!-- CTA (always bottom, never hide) -->
                <div class="fica-cta">
                    <p>Estimate your potential FICA tip credit and explore how Enwage simplifies payroll.</p>
                    <a href="https://enwage.com/book-a-demo/?utm_source=fica_tip_credit_calculator_page&utm_medium=button&utm_campaign=fica_tip_credit_calculator_page%20" target="_blank">Explore Enwage</a>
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
            $('#ficaTips, #ficaHours').on('blur', function() {
                formatInputValue($(this));
            });

            // Allow only numbers, decimals and commas
            $('#ficaTips, #ficaHours').on('input', function() {
                let val = $(this).val().replace(/[^\d.]/g, '');
                $(this).val(val);
            });

            // Name field - allow only letters and spaces
            $('#leadName').on('input', function() {
                let val = $(this).val();
                // Remove any numbers or special characters
                val = val.replace(/[^a-zA-Z\s]/g, '');
                $(this).val(val);
            });

            /* CALCULATE BUTTON */
            $('#ficaCalculateBtn').on('click', function(){
                const tips  = parseFormattedNumber($('#ficaTips').val());
                const hours = parseFormattedNumber($('#ficaHours').val());
                const MIN_WAGE = 5.15;
                const FICA_RATE = 0.0765;

                const $warning = $('#ficaEmailWarning');
                
                if(isNaN(tips) || isNaN(hours) || tips <= 0 || hours <= 0){
                    $warning.text('⚠️ Please fill all calculator fields correctly.');
                    $warning.show();
                    return;
                }

                const minBase = MIN_WAGE * hours;
                let eligible = tips - minBase;
                if(eligible < 0) eligible = 0;

                const credit = eligible * FICA_RATE;

                // Store calculated data
                calculatedData = {
                    tips: tips,
                    minBase: minBase,
                    eligible: eligible,
                    credit: credit
                };

                // Show warning to fill email form
                $warning.text('⚠️ Please fill the email form on the right to receive your results');
                $warning.show();
                
                // Scroll to email form on mobile
                if($(window).width() < 768){
                    $('html, body').animate({
                        scrollTop: $('#ficaFormBox').offset().top - 20
                    }, 500);
                }
            });

            /* EMAIL SUBMIT */
            $('#ficaSubmitBtn').on('click', function(){
                const name = $('#leadName').val().trim();
                const email = $('#leadEmail').val().trim();
                const $msg = $('#ficaMsg');
                const $btnText = $('#ficaSubmitBtnText');
                const $btn = $(this);
                
                $msg.text('');
                $msg.css('color','red');

                // Check if calculation is done
                if(!calculatedData){
                    $msg.text('Please calculate FICA tip credit first using the calculator on the left.');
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
                $btnText.html('Sending<span class="fica-loader"></span>');

                $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
                    action:'send_fica_email',
                    name:name,
                    email:email,
                    credit:calculatedData.credit.toFixed(2)
                }).done(function(){
                    // Hide email form
                    $('#ficaFormBox').hide();
                    
                    // Show success section with results
                    $('#ficaSuccessMsg').show();
                    $('#rTips').text(formatNumber(calculatedData.tips.toFixed(2)));
                    $('#rMin').text(formatNumber(calculatedData.minBase.toFixed(2)));
                    $('#rEligible').text(formatNumber(calculatedData.eligible.toFixed(2)));
                    $('#rFica').text(formatNumber(calculatedData.credit.toFixed(2)));
                    $('#rCredit').text(formatNumber(calculatedData.credit.toFixed(2)));
                    $('#ficaSuccessSection').show();
                    
                    // Disable calculator inputs
                    $('#ficaTips, #ficaHours, #ficaCalculateBtn').prop('disabled', true);
                    $('#ficaEmailWarning').hide();
                    
                    // Scroll to results on mobile
                    if($(window).width() < 768){
                        $('html, body').animate({
                            scrollTop: $('#ficaSuccessSection').offset().top - 20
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
add_shortcode('fica_tip_credit_calculator','fica_tip_credit_calculator_shortcode');

/* =========================
   FICA EMAIL HANDLER
========================= */
add_action('wp_ajax_send_fica_email','send_fica_email');
add_action('wp_ajax_nopriv_send_fica_email','send_fica_email');

function send_fica_email(){

    $name   = sanitize_text_field($_POST['name']);
    $email  = sanitize_email($_POST['email']);
    $credit = sanitize_text_field($_POST['credit']);

    if ( empty($name) || !is_email($email) || floatval($credit) <= 0 ) {
        wp_send_json_error();
    }

    if ( !preg_match('/^[a-zA-Z\s]+$/', $name) ) {
        wp_send_json_error();
    }

    /* ---- USER EMAIL ---- */
    $user_subject = 'Your Estimated FICA Tip Credit Results';
    $user_message = fica_email_wrapper($name, $credit);

    wp_mail(
        $email,
        $user_subject,
        $user_message,
        ['Content-Type: text/html; charset=UTF-8']
    );

    /* ---- ADMIN EMAIL ---- */
    $admin_message = "
        <p><strong>New FICA Tip Credit Submission</strong></p>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Estimated Credit:</strong> \${$credit}</p>
    ";

    wp_mail(
        'shaheryar@enwage.com',
        'New FICA Tip Credit Lead',
        $admin_message,
        [
            'Content-Type: text/html; charset=UTF-8',
            'Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com'
        ]
    );

    wp_send_json_success();
}

/* =========================
   EMAIL WRAPPER
========================= */
function fica_email_wrapper($name, $credit){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    
    // Format credit amount with commas
    $formatted_credit = number_format((float)$credit, 2, '.', ',');

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>FICA Tip Credit Results</title>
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
                                Thank you for using the Enwage FICA Tip Credit Calculator. Based on the details you provided, here is your estimated result:
                            </p>
                            
                            <!-- Amount Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Estimated FICA Tip Credit Amount:</p>
                                        <p style="margin:0;font-size:32px;font-weight:700;color:#EC2227;">$'.$formatted_credit.'</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                This estimate shows the potential tax credit your business may be eligible for based on employee tips and payroll information. Understanding this credit can help you plan payroll more effectively and reduce overall tax liability.
                            </p>
                            
                            <p style="margin:30px 0 12px;font-size:16px;font-weight:600;color:#333333;">What\'s Next?</p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Enwage equips your business with tools to manage payroll and compliance more efficiently. These tools help you act on potential savings and streamline everyday workforce operations.
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                We look forward to helping your organization achieve smarter workforce management.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=fica_tip_credit_calculator_email&utm_medium=email&utm_campaign=fica_calculator" 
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