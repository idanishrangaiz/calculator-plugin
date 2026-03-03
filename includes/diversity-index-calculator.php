<?php

if ( ! defined( 'ABSPATH' ) ) exit;

function dic_shortcode() {
    ob_start();
    ?>

    <div class="dic-container">
        <style>
            .dic-container {
                font-family: Inter, sans-serif;
                max-width: 1400px;
                margin: auto;
                background: #fff;
                padding: 32px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            }

            .dic-header {
                margin-bottom: 24px;
                border-bottom: 1px solid #ddd;
                padding-bottom: 20px;
            }

            .dic-header h2 {
                margin: 0 0 10px;
                font-weight: 700;
                color: #000;
            }

            .dic-header p {
                margin: 0;
                color: #000;
            }

            .dic-layout {
                display: flex;
                gap: 48px;
                margin-top: 24px;
                align-items: stretch;
            }

            @media (max-width: 768px) {
                .dic-layout { flex-direction: column; }
            }

            .dic-left { flex: 1.2; }
            .dic-right { flex: 0.8; display: flex; flex-direction: column; gap: 20px; }

            .dic-field { margin-bottom: 16px; }

            .dic-field label {
                display: block;
                font-weight: 600;
                margin-bottom: 6px;
                color: #000;
            }

            .dic-field label .required {
                color: #EC2227;
                margin-left: 2px;
            }

            .dic-field input {
                width: 100%;
                padding: 10px 12px;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 16px;
                color: #000;
            }

            .dic-btn {
                width: 100%;
                margin-top: 24px;
                padding: 14px;
                background: #EC2227 !important;
                color: #fff !important;
                border: none;
                border-radius: 10px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                outline: none;
                transition: all 0.3s;
            }

            .dic-btn:hover { background: #000 !important; }
            .dic-btn:focus,
            .dic-btn:active { background: #EC2227 !important; outline: none; }
            .dic-btn:disabled { opacity: 0.7; cursor: not-allowed; }

            .dic-result {
                padding: 32px;
                background: #fafafa;
                border-radius: 12px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                margin-bottom: 24px;
                display: none;
            }

            .dic-label {
                font-size: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: #EC2227;
                font-weight: 700;
                margin-bottom: 8px;
            }

            .dic-value {
                font-size: 26px;
                font-weight: 700;
                margin: 18px 0;
                color: #000;
            }

            .dic-text {
                font-size: 16px;
                color: #000;
                line-height: 1.6;
            }

            /* EMAIL FORM */
            .dic-form {
                background: #fafafa;
                padding: 20px;
                border-radius: 12px;
                margin-bottom: 20px;
            }

            .dic-form span.dic-form-span {
                font-size: 22px !important;
                font-weight: 600;
                color: #000;
            }

            .dic-form p {
                margin-top: 9px;
                color: #000;
            }

            .dic-cta {
                padding: 32px;
                background: #FFF9F8;
                border-radius: 12px;
                box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            }

            .dic-cta h2 {
                font-size: 22px;
                font-weight: 700;
                margin-bottom: 14px;
                color: #000;
            }

            .dic-cta p {
                font-size: 15px;
                color: #000;
                line-height: 1.7;
                margin-bottom: 18px;
                font-weight: 600;
            }

            .dic-cta a {
                display: inline-block;
                padding: 12px 24px;
                background: #EC2227;
                color: #fff;
                border-radius: 8px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s;
            }

            .dic-cta a:hover { background: #000; }

            .dic-cta-span { color: #EC2227; }
            .dic-bold { font-weight: 700; color: #000; }

            /* Warning Message */
            .dic-warning {
                background: #FFF9F8;
                border-left: 4px solid #EC2227;
                padding: 15px;
                margin-top: 15px;
                border-radius: 6px;
                color: #EC2227;
                font-weight: 600;
                display: none;
            }

            /* Message */
            .dic-msg { font-weight: 600; margin-bottom: 10px; }

            /* Loader Spinner */
            .dic-loader {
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
            .dic-success-msg {
                background: #f0fdf4;
                border-left: 4px solid #10b981;
                padding: 15px;
                margin-bottom: 15px;
                border-radius: 6px;
                color: #059669;
                font-weight: 600;
                display: none;
            }

            /* Refresh Button */
            .dic-refresh-btn {
                width: 100%;
                padding: 14px;
                background: #000;
                color: #fff;
                border: none;
                border-radius: 10px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
                margin-top: 15px;
            }

            .dic-refresh-btn:hover { background: #EC2227; }
        </style>

        <div class="dic-header">
            <h2>Diversity Index Calculator</h2>
            <p>Enter the headcount of each group to calculate your diversity index.</p>
        </div>

        <div class="dic-layout">
            <!-- LEFT -->
            <div class="dic-left">
                <?php
                $groups = [
                    'American Indian or Alaska Native',
                    'Asian',
                    'Black or African American',
                    'Hispanic or Latino',
                    'Native Hawaiian or Other Pacific Islander',
                    'Two or More Races',
                    'White'
                ];
                foreach ($groups as $g) :
                ?>
                    <div class="dic-field">
                        <label><?php echo esc_html($g); ?><span class="required">*</span></label>
                        <input type="number" min="0" value="0" class="dic-input">
                    </div>
                <?php endforeach; ?>

                <button class="dic-btn" id="calculateDIC">Calculate Your Diversity Index</button>

                <!-- Warning Message -->
                <div class="dic-warning" id="emailWarning">
                    ⚠️ Please fill the email form on the right to receive your results
                </div>
            </div>

            <!-- RIGHT -->
            <div class="dic-right">
                <!-- EMAIL FORM (default top) -->
                <div class="dic-form" id="emailForm">
                    <span class="dic-form-span">Get Your Results</span>
                    <p>Enter your details to receive the calculation results via email.</p>
                    <div class="dic-field">
                        <label>Name<span class="required">*</span></label>
                        <input type="text" id="userName" required placeholder="John Doe">
                    </div>
                    <div class="dic-field">
                        <label>Work Email<span class="required">*</span></label>
                        <input type="email" id="userEmail" required placeholder="john@company.com">
                    </div>

                    <!-- Message container above submit -->
                    <div id="dicMsg" class="dic-msg" style="color:red;"></div>

                    <button class="dic-btn" id="submitDICEmail">
                        <span id="submitBtnText">Submit</span>
                    </button>
                </div>

                <!-- SUCCESS MESSAGE & RESULT -->
                <div id="successSection" style="display:none;">
                    <div class="dic-success-msg" id="successMsg">
                        ✓ Email sent successfully! Check your inbox.
                    </div>
                    
                    <!-- RESULT -->
                    <div class="dic-result" id="dicResultBox" style="display:block;">
                        <div id="dicIndex">
                            <p class="dic-label">Your Results</p>
                            <p class="dic-value">Insufficient Data to Calculate Diversity</p>
                        </div>
                        <p class="dic-text" id="dicComparison">
                            There is not enough workforce data to generate a diversity index.
                        </p>

                        <!-- Refresh Button -->
                        <button class="dic-refresh-btn" onclick="location.reload()">
                            Calculate Again
                        </button>
                    </div>
                </div>

                <div class="dic-cta">
                    <h2>Struggling to Track Diversity Beyond
                        <span class="dic-cta-span"> One-Time Calculations?</span>
                    </h2>
                    <p>
                        Enwage centralizes workforce data so HR teams can monitor diversity,
                        ensure compliance, and report with confidence.
                    </p>
                    <a href="https://enwage.com/book-a-demo/?utm_source=diversity_index_calculator_page&utm_medium=button&utm_campaign=diversity_index_calculator_page%20" target="_blank">
                        Explore Enwage
                    </a>
                </div>
            </div>
        </div>

        <script>
            (function($){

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
            $('#calculateDIC').on('click', function(){
                const inputs = document.querySelectorAll('.dic-input');
                let total = 0;
                let counts = [];

                inputs.forEach(input => {
                    let value = parseInt(input.value) || 0;
                    counts.push(value);
                    total += value;
                });

                const $warning = $('#emailWarning');

                if (total <= 1) {
                    $warning.text('⚠️ Please enter valid headcount data (total must be greater than 1).');
                    $warning.show();
                    return;
                }

                let numerator = 0;
                counts.forEach(n => numerator += n * (n - 1));

                let index = 1 - (numerator / (total * (total - 1)));
                let rounded = index.toFixed(3);
                let percentile = Math.round(index * 100);

                // Store calculated data
                calculatedData = {
                    index: rounded,
                    percentile: percentile,
                    total: total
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
            $('#submitDICEmail').on('click', function(){
                const name = $('#userName').val().trim();
                const email = $('#userEmail').val().trim();
                const $msg = $('#dicMsg');
                const $btnText = $('#submitBtnText');
                const $btn = $(this);
                
                $msg.text('');
                $msg.css('color','red');

                // Check if calculation is done
                if(!calculatedData){
                    $msg.text('Please calculate diversity index first using the calculator on the left.');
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
                $btnText.html('Sending<span class="dic-loader"></span>');

                $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
                    action:'send_dic_email',
                    name:name,
                    email:email,
                    index:calculatedData.index,
                    percentile:calculatedData.percentile,
                    total:calculatedData.total
                }).done(function(){
                    // Hide email form
                    $('#emailForm').hide();
                    
                    // Show success section with results
                    $('#successMsg').show();
                    $('#dicIndex').html(`
                        <p class="dic-label">Your Diversity Index</p>
                        <p class="dic-value">${calculatedData.index}</p>
                    `);
                    $('#dicComparison').html(
                        'Based on Enwage\'s benchmarking data, your workforce is more ethnically diverse than ' +
                        '<span class="dic-bold">' + calculatedData.percentile + '%</span> of midsize companies.'
                    );
                    $('#successSection').show();
                    
                    // Disable calculator inputs
                    $('.dic-input, #calculateDIC').prop('disabled', true);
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
add_shortcode('diversity_index_calculator', 'dic_shortcode');

/* =========================
   EMAIL HANDLER
========================= */
add_action('wp_ajax_send_dic_email','send_dic_email');
add_action('wp_ajax_nopriv_send_dic_email','send_dic_email');

function send_dic_email(){
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $index = sanitize_text_field($_POST['index']);
    $percentile = sanitize_text_field($_POST['percentile']);
    $total = sanitize_text_field($_POST['total']);

    if(empty($name)||!is_email($email)||empty($index)){
        wp_send_json_error();
    }
    
    // Validate name - only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $name)){
        wp_send_json_error();
    }

    // USER EMAIL
    $subject = 'Your Diversity Index Results';
    $message = dic_email_template($name, $index, $percentile, $total);
    wp_mail($email, $subject, $message, ['Content-Type: text/html; charset=UTF-8']);

    // ADMIN EMAIL
    $admin_message = "
    <p><strong>New Diversity Index Calculator Submission</strong></p>
    <p>Name: {$name}</p>
    <p>Email: {$email}</p>
    <p>Diversity Index: {$index}</p>
    <p>Percentile: {$percentile}%</p>
    <p>Total Headcount: {$total}</p>";

    wp_mail(
        'shaheryar@enwage.com',
        'New Diversity Index Calculator Lead',
        $admin_message,
        ['Content-Type: text/html; charset=UTF-8','Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com']
    );

    wp_send_json_success();
}

/* =========================
   EMAIL TEMPLATE
========================= */
function dic_email_template($name, $index, $percentile, $total){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Diversity Index Results</title>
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
                                Thank you for using the Enwage Diversity Index Calculator. Based on the headcount data you provided, here are your results:
                            </p>
                            
                            <!-- Amount Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Your Diversity Index:</p>
                                        <p style="margin:0 0 15px;font-size:32px;font-weight:700;color:#EC2227;">'.$index.'</p>
                                        <p style="margin:0;font-size:14px;color:#666666;">Based on Enwage\'s benchmarking data, your workforce is more ethnically diverse than <strong>'.$percentile.'%</strong> of midsize companies.</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                The Diversity Index measures how evenly distributed your workforce is across different ethnic groups. A higher index indicates greater diversity and inclusion within your organization.
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Enwage helps you track diversity metrics over time, ensure compliance with EEO reporting requirements, and build more inclusive workplaces. Book a demo today to see how our platform can support your diversity and inclusion goals.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=diversity_index_calculator_email&utm_medium=email&utm_campaign=diversity_index_calculator" 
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