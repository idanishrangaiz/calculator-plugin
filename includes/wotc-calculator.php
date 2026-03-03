<?php

if ( ! defined( 'ABSPATH' ) ) exit;

function wotc_calculator_shortcode() {
    ob_start();
    ?>
    <div class="wotc-container">
        <style>
            .wotc-container {
                font-family: Inter, sans-serif;
                max-width: 1280px;
                margin: auto;
                background: #fff;
                padding: 28px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            }

            /* LAYOUT */
            .wotc-layout { display: flex; gap: 36px; margin-top: 20px; }
            @media(max-width:768px){ .wotc-layout{flex-direction:column;} }
            .wotc-left{flex:1;}
            .wotc-right{flex:1;display:flex;flex-direction:column;gap:20px;}

            /* HEADER */
            .wotc-header{text-align:left;margin-bottom:20px;color:#000;border-bottom: 1px solid #ddd;padding-bottom: 20px;}
            .wotc-header h2{margin:0 0 10px;font-weight:700;color:#000;}
            .wotc-header p{margin:0;color:#000;}

            /* FIELDS */
            .wotc-field{margin-bottom:14px;}
            .wotc-field label{font-weight:600;margin-bottom:6px;display:block;color:#000;}
            .wotc-field label .required{color:#EC2227;margin-left:2px;}
            .wotc-field select,
            .wotc-field input{
                width:100%;
                padding:10px 12px;
                border-radius:8px;
                border:1px solid #ccc;
                font-size:15px;
                color:#000;
            }

            /* BUTTON */
            .wotc-btn{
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
            .wotc-btn:hover{background:#000 !important;}
            .wotc-btn:focus,
            .wotc-btn:active,
            .wotc-btn:focus-visible{
                background:#EC2227 !important;
                outline:none;
                box-shadow:none;
            }
            .wotc-btn:disabled{opacity:0.7;cursor:not-allowed;}

            /* RESULT */
            .wotc-result{
                background:#fafafa;
                border-radius:12px;
                padding:26px;
                box-shadow:0 4px 6px rgba(0,0,0,0.1);
                display:none;
            }
            .wotc-result span.estimate-credit{
                margin:0 0 14px;
                color:#EC2227;
                font-size:20px;
                font-weight:700;
                text-transform:uppercase;
            }
            .wotc-amount{
                font-size:32px;
                font-weight:700;
                margin-bottom:18px;
                color:#000;
                margin-top:18px;
            }
            .wotc-row{
                display:flex;
                justify-content:space-between;
                padding:6px 0;
                font-size:15px;
                color:#000;
            }

            /* EMAIL FORM */
            .wotc-form{
                background:#fafafa;
                padding:20px;
                border-radius:12px;
                margin-bottom:20px;
            }
            .wotc-form span.wotc-form-span{
                font-size: 22px !important;
                font-weight: 600;
                color:#000;
            }
            .wotc-form p {
                margin-top: 9px;
                color:#000;
            }

            /* CTA */
            .wotc-cta{
                padding:32px;
                background:#FFF9F8;
                border-radius:12px;
                box-shadow:0 6px 18px rgba(0,0,0,0.08);
            }
            .wotc-cta h2{font-size:22px;font-weight:700;margin-bottom:12px;color:#000;}
            .wotc-cta-span{color:#EC2227;}
            .wotc-cta p{font-size:15px;color:#000;line-height:1.7;font-weight:600;}
            .wotc-cta a{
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
            .wotc-cta a:hover{background:#000;}

            /* Warning Message */
            .wotc-warning{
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
            .wotc-msg{font-weight:600;margin-bottom:10px;}

            /* Loader Spinner */
            .wotc-loader {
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
            .wotc-success-msg{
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
            .wotc-refresh-btn{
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
            .wotc-refresh-btn:hover{background:#EC2227;}
        </style>

        <div class="wotc-layout">
            <!-- LEFT -->
            <div class="wotc-left">
                <div class="wotc-header">
                    <h2>Work Opportunity Tax Credit (WOTC) Calculator</h2>
                    <p>
                        Use our WOTC calculator to quickly see how much your business may save
                        by hiring eligible employees. Enter employee details, hours worked,
                        and wages to get an instant estimate.
                    </p>
                </div>

                <div class="wotc-field">
                    <label>Employee Category<span class="required">*</span></label>
                    <select id="wotcCategory">
                        <option value="6000">Long-Term Unemployment Recipient</option>
                        <option value="6000">Veteran - SNAP recipient</option>
                        <option value="6000">Veteran - Unemployed 4–6 months</option>
                        <option value="6000">Veteran - Unemployed 6+ months</option>
                        <option value="6000">Veteran - Service-connected disability</option>
                        <option value="6000">Veteran - Disability & unemployed 6+ months</option>
                        <option value="6000">Long-term TANF recipient</option>
                        <option value="6000">SNAP (Food Stamp) recipient</option>
                        <option value="6000">Designated Community Resident</option>
                        <option value="6000">Vocational Rehabilitation Referral</option>
                        <option value="6000">Ex-Felon</option>
                        <option value="6000">SSI Recipient</option>
                        <option value="6000">Summer Youth Employee</option>
                    </select>
                </div>

                <div class="wotc-field">
                    <label>Hours Worked<span class="required">*</span></label>
                    <select id="wotcHours">
                        <option value="">Select</option>
                        <option value="0">Less than 120</option>
                        <option value="1">120 – 399</option>
                        <option value="2">400 or more</option>
                    </select>
                </div>

                <div class="wotc-field">
                    <label>Total Wages ($)<span class="required">*</span></label>
                    <input type="number" id="wotcWages" placeholder="e.g. 5000">
                </div>

                <button class="wotc-btn" id="calculateWOTC">Calculate Credit</button>

                <!-- Warning Message -->
                <div class="wotc-warning" id="emailWarning">
                    ⚠️ Please fill the email form on the right to receive your results
                </div>
            </div>

            <!-- RIGHT -->
            <div class="wotc-right">
                <!-- EMAIL FORM (default top) -->
                <div class="wotc-form" id="emailForm">
                    <span class="wotc-form-span">Get Your Results</span>
                    <p>Enter your details to receive the calculation results via email.</p>
                    <div class="wotc-field">
                        <label>Name<span class="required">*</span></label>
                        <input type="text" id="userName" required placeholder="John Doe">
                    </div>
                    <div class="wotc-field">
                        <label>Work Email<span class="required">*</span></label>
                        <input type="email" id="userEmail" required placeholder="john@company.com">
                    </div>

                    <!-- Message container above submit -->
                    <div id="wotcMsg" class="wotc-msg" style="color:red;"></div>

                    <button class="wotc-btn" id="submitWOTCEmail">
                        <span id="submitBtnText">Submit</span>
                    </button>
                </div>

                <!-- SUCCESS MESSAGE & RESULT -->
                <div id="successSection" style="display:none;">
                    <div class="wotc-success-msg" id="successMsg">
                        ✓ Email sent successfully! Check your inbox.
                    </div>
                    
                    <!-- RESULT -->
                    <div class="wotc-result" id="wotcResultBox" style="display:block;">
                        <span class="estimate-credit">Estimated Credit</span>
                        <div class="wotc-amount" id="wotcAmount">$0.00</div>
                        <div id="wotcBreakdown">
                            <div class="wotc-row"><span>Qualified Wages</span><span>$0.00</span></div>
                            <div class="wotc-row"><span>Credit Rate</span><span>0%</span></div>
                            <div class="wotc-row"><span>First-Year Credit</span><span>$0.00</span></div>
                        </div>

                        <!-- Refresh Button -->
                        <button class="wotc-refresh-btn" onclick="location.reload()">
                            Calculate Again
                        </button>
                    </div>
                </div>

                <div class="wotc-cta">
                    <p>
                        Estimate your potential WOTC savings, then explore how Enwage helps streamline workforce management.
                    </p>
                    <a href="https://enwage.com/book-a-demo/?utm_source=wotc_calculator_page&utm_medium=button&utm_campaign=wotc_calculator_page&utm_id=wotc_calculator_page%20" target="_blank">
                        Explore Enwage
                    </a>
                </div>
            </div>
        </div>

        <script>
            (function($){

            // Format number with commas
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

            // Validate name - only letters and spaces
            function validName(name){
                return /^[a-zA-Z\s]+$/.test(name);
            }

            let calculatedData = null;

            // Name field - allow only letters and spaces
            $('#userName').on('input', function() {
                let val = $(this).val();
                val = val.replace(/[^a-zA-Z\s]/g, '');
                $(this).val(val);
            });

            /* CALCULATE BUTTON */
            $('#calculateWOTC').on('click', function(){
                const hoursCode = parseInt($('#wotcHours').val());
                const wages = parseFloat($('#wotcWages').val());
                const max = parseFloat($('#wotcCategory').val());

                const $warning = $('#emailWarning');
                
                if(isNaN(hoursCode) || isNaN(wages) || wages <= 0) {
                    $warning.text('⚠️ Please fill all calculator fields correctly.');
                    $warning.show();
                    return;
                }

                let rate = 0;
                if(hoursCode === 1) rate = 0.25;
                if(hoursCode === 2) rate = 0.40;

                const allowed = Math.min(wages, max);
                const credit = allowed * rate;

                // Store calculated data
                calculatedData = {
                    allowed: allowed,
                    rate: rate,
                    credit: credit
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
            $('#submitWOTCEmail').on('click', function(){
                const name = $('#userName').val().trim();
                const email = $('#userEmail').val().trim();
                const $msg = $('#wotcMsg');
                const $btnText = $('#submitBtnText');
                const $btn = $(this);
                
                $msg.text('');
                $msg.css('color','red');

                // Check if calculation is done
                if(!calculatedData){
                    $msg.text('Please calculate WOTC credit first using the calculator on the left.');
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
                $btnText.html('Sending<span class="wotc-loader"></span>');

                $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
                    action:'send_wotc_email',
                    name:name,
                    email:email,
                    amount:calculatedData.credit.toFixed(2),
                    qualifiedWages:calculatedData.allowed.toFixed(2),
                    creditRate:(calculatedData.rate * 100).toFixed(0)
                }).done(function(){
                    // Hide email form
                    $('#emailForm').hide();
                    
                    // Show success section with results
                    $('#successMsg').show();
                    $('#wotcAmount').text('$' + formatNumber(calculatedData.credit.toFixed(2)));
                    $('#wotcBreakdown').html(`
                        <div class="wotc-row"><span>Qualified Wages</span><span>$${formatNumber(calculatedData.allowed.toFixed(2))}</span></div>
                        <div class="wotc-row"><span>Credit Rate</span><span>${calculatedData.rate * 100}%</span></div>
                        <div class="wotc-row"><span>First-Year Credit</span><span>$${formatNumber(calculatedData.credit.toFixed(2))}</span></div>
                    `);
                    $('#successSection').show();
                    
                    // Disable calculator inputs
                    $('#wotcCategory, #wotcHours, #wotcWages, #calculateWOTC').prop('disabled', true);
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

add_shortcode('wotc_calculator', 'wotc_calculator_shortcode');

/* =========================
   EMAIL HANDLER
========================= */
add_action('wp_ajax_send_wotc_email','send_wotc_email');
add_action('wp_ajax_nopriv_send_wotc_email','send_wotc_email');

function send_wotc_email(){
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $amount = sanitize_text_field($_POST['amount']);
    $qualifiedWages = sanitize_text_field($_POST['qualifiedWages']);
    $creditRate = sanitize_text_field($_POST['creditRate']);

    if(empty($name)||!is_email($email)||floatval($amount)<=0){
        wp_send_json_error();
    }
    
    // Validate name - only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $name)){
        wp_send_json_error();
    }

    // USER EMAIL
    $subject = 'Your WOTC Tax Credit Estimate';
    $message = wotc_email_template($name, $amount, $qualifiedWages, $creditRate);
    wp_mail($email, $subject, $message, ['Content-Type: text/html; charset=UTF-8']);

    // ADMIN EMAIL
    $admin_message = "
    <p><strong>New WOTC Calculator Submission</strong></p>
    <p>Name: {$name}</p>
    <p>Email: {$email}</p>
    <p>Estimated Credit: \${$amount}</p>
    <p>Qualified Wages: \${$qualifiedWages}</p>
    <p>Credit Rate: {$creditRate}%</p>";

   wp_mail(
        'shaheryar@enwage.com',
         'New WOTC Calculator Lead',
        $admin_message,
        ['Content-Type: text/html; charset=UTF-8','Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com']
    );

    wp_send_json_success();
}

/* =========================
   EMAIL TEMPLATE
========================= */
function wotc_email_template($name, $amount, $qualifiedWages, $creditRate){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    
    // Format amounts with commas
    $formatted_amount = number_format((float)$amount, 2, '.', ',');
    $formatted_wages = number_format((float)$qualifiedWages, 2, '.', ',');

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>WOTC Credit Results</title>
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
                                Thank you for using the Enwage WOTC Calculator. Based on the details you provided, here is your estimated tax credit:
                            </p>
                            
                            <!-- Amount Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Estimated First-Year Tax Credit:</p>
                                        <p style="margin:0 0 15px;font-size:32px;font-weight:700;color:#EC2227;">$'.$formatted_amount.'</p>
                                        <p style="margin:0 0 5px;font-size:14px;color:#666666;">Qualified Wages: <strong>$'.$formatted_wages.'</strong></p>
                                        <p style="margin:0;font-size:14px;color:#666666;">Credit Rate: <strong>'.$creditRate.'%</strong></p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                The Work Opportunity Tax Credit (WOTC) rewards businesses for hiring individuals from target groups who face barriers to employment. This estimate reflects potential tax savings based on eligible wages and employee qualifications.
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Enwage streamlines WOTC tracking and compliance, helping you identify eligible hires, manage documentation, and maximize your tax credits effortlessly. Book a demo today to see how it can benefit your business.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=wotc_calculator_email&utm_medium=email&utm_campaign=wotc_calculator" 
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