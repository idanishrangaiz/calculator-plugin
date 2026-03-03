<?php

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================
   SHORTCODE
========================= */
function merit_increase_calculator_shortcode() {
ob_start(); ?>

<div class="merit-container">
<style>
.merit-container{
    max-width:1200px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    font-family:Inter,Arial,sans-serif;
}
.merit-layout{display:flex;gap:30px;}
@media(max-width:768px){.merit-layout{flex-direction:column;}}
.merit-left,.merit-right{flex:1;}

.merit-header{margin-bottom:30px;border-bottom: 1px solid #ddd;padding-bottom: 20px;}
.merit-header h2{margin:0;font-weight:700;color:#000;}
.merit-header p{margin:5px 0 15px;color:#000;}

.merit-field{margin-bottom:14px;}
.merit-field label{font-weight:600;display:block;margin-bottom:6px;color:#000;}
.merit-field label .required{color:#EC2227;margin-left:2px;}
.merit-field input,.merit-field select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
    color:#000;
}

/* Buttons style */
.merit-btn{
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
.merit-btn:hover{background:#000;}
.merit-btn:focus{outline:none;background:#EC2227;}
.merit-btn:disabled{opacity:0.7;cursor:not-allowed;}

.merit-result{
    background:#fafafa;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    display:none;
}
.merit-result p.matrix-guidline{margin-top:0;color:#EC2227;font-size:18px;font-weight:700;}
.merit-result p.result-adjusted{margin-top:0;color:#EC2227;font-size:18px;font-weight:700;}
.merit-result p.matrix-logic{margin-top:0;color:#EC2227;font-size:18px;font-weight:700;}


.merit-result p{color:#000;margin:8px 0;}
.merit-result p strong{color:#000;}
.merit-result .percent-value{
    font-size:24px;
    font-weight:700;
    color:#EC2227;
    display:block;
    margin:10px 0;
}

/* Result boxes with different colors */
.result-matrix{
    background:#eef4ff;
    border-left:5px solid #0d99ff;
    padding:15px;
    border-radius:6px;
    margin-bottom:15px;
}
.result-adjusted{
    background:#eaf7ee;
    border-left:5px solid #2eaf5d;
    padding:15px;
    border-radius:6px;
    margin-bottom:15px;
}
.result-logic{
    background:#f1f8ff;
    border:1px solid #cfe3ff;
    padding:15px;
    border-radius:6px;
    margin-bottom:15px;
}

.merit-form{background:#fafafa;padding:20px;border-radius:12px;margin-bottom:20px;}
.merit-form span.merit-form-span{
    font-size: 22px !important;
    font-weight: 600;
    color:#000;
}
.merit-form p {
    margin-top: 9px;
    color:#000;
}
.merit-cta{
    padding:20px;
    background:#FFF9F8;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}
.merit-cta h3{font-size:18px;font-weight:700;margin-bottom:12px;color:#000;}
.merit-cta p{font-size:15px;color:#000;line-height:1.7;font-weight: 600;}
.merit-cta a{
    display:inline-block;
    padding:12px 24px;
    background:#EC2227;
    color:#fff;
    border-radius:8px;
    font-weight:600;
    text-decoration:none;
    transition:all 0.3s;
}
.merit-cta a:hover{background:#000;}

.merit-msg{font-weight:600;margin-bottom:10px;}
.merit-warning{
    background:#FFF9F8;
    border-left:4px solid #EC2227;
    padding:15px;
    margin-top:15px;
    border-radius:6px;
    color:#EC2227;
    font-weight:600;
    display:none;
}

/* Loader Spinner */
.merit-loader {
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
.merit-success-msg{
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
.merit-refresh-btn{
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
.merit-refresh-btn:hover{background:#EC2227;}
</style>

<div class="merit-layout">

<!-- LEFT SIDE -->
<div class="merit-left">
    <div class="merit-header">
        <h2>Merit Increase Calculator</h2>
        <p>Use our Merit Increase Calculator to evaluate performance-based pay increases with ease. Generate a clear estimate to help plan merit budgets more effectively.</p>
    </div>

    <div class="merit-field">
        <label>Employee Compa-Ratio (%)<span class="required">*</span></label>
        <input type="number" id="compaRatio" placeholder="e.g. 95" step="0.01">
    </div>

    <div class="merit-field">
        <label>Performance Rating<span class="required">*</span></label>
        <select id="performance">
            <option value="">Select Rating</option>
            <option value="Exceeded">Exceeded</option>
            <option value="Achieved">Achieved</option>
            <option value="Partially Achieved">Partially Achieved</option>
            <option value="Not Achieved">Not Achieved</option>
        </select>
    </div>

    <div class="merit-field">
        <label>Budget Limit (%)<span class="required">*</span></label>
        <input type="number" id="budget" placeholder="e.g. 4" step="0.01">
    </div>

    <button class="merit-btn" id="calculateMerit">Calculate</button>
    
    <!-- Warning Message -->
    <div class="merit-warning" id="emailWarning">
        ⚠️ Please fill the email form on the right to receive your results
    </div>
</div>

<!-- RIGHT SIDE -->
<div class="merit-right">

    <!-- EMAIL FORM (default top) -->
    <div class="merit-form" id="emailForm">
        <span class="merit-form-span">Get Your Results</span>
        <p>Enter your details to receive the calculation results via email.</p>
        <div class="merit-field">
            <label>Name<span class="required">*</span></label>
            <input type="text" id="userName" required placeholder="John Doe">
        </div>
        <div class="merit-field">
            <label>Email<span class="required">*</span></label>
            <input type="email" id="userEmail" required placeholder="john@example.com">
        </div>

        <!-- Message container above submit -->
        <div id="meritMsg" class="merit-msg" style="color:red;"></div>

        <button class="merit-btn" id="submitMeritEmail">
            <span id="submitBtnText">Submit</span>
        </button>
    </div>

    <!-- SUCCESS MESSAGE & RESULT -->
    <div id="successSection" style="display:none;">
        <div class="merit-success-msg" id="successMsg">
            ✓ Email sent successfully! Check your inbox.
        </div>
        
        <!-- RESULT -->
        <div class="merit-result" id="meritResultBox" style="display:block;">
            <div id="meritResults">
                <div class="result-matrix">
                    <p class="matrix-guidline">Matrix Guideline</p>
                    <span class="percent-value" id="matrixResult">0%</span>
                    <p>The range suggested by the standard Compa-Ratio matrix logic.</p>
                </div>
                
                <div class="result-adjusted">
                    <p class="matrix-result">Adjusted Recommendation</p>
                    <span class="percent-value" id="finalResult">0%</span>
                    <p>The increase percentage applied after budget and fairness adjustments.</p>
                </div>
                
                <div class="result-logic">
                    <p class="matrix-logic">Planning Logic Applied</p>
                    <p id="logicText">No increase is recommended for performance levels that do not meet requirements.</p>
                </div>
            </div>

            <!-- Refresh Button -->
            <button class="merit-refresh-btn" onclick="location.reload()">
                Calculate Again
            </button>
        </div>
    </div>

    <!-- CTA (always bottom, never hide) -->
    <div class="merit-cta">
        <p>Use this calculator to estimate merit increases, then see how Enwage supports smarter compensation planning and workforce management.</p>
        <a href="https://enwage.com/book-a-demo/?utm_source=merit_increase_calculator_page&utm_medium=button&utm_campaign=merit_increase_calculator_page" target="_blank">See How Enwage Works</a>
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

function getMatrixRange(performance, compa) {
    let quartile = "";
    if (compa <= 70) quartile = "Q1";
    else if (compa <= 84) quartile = "Q2";
    else if (compa <= 100) quartile = "Q3";
    else if (compa <= 115) quartile = "Q4";
    else quartile = "Q5";

    const matrix = {
        "Exceeded": { Q1: [10,15], Q2: [8,9], Q3: [6,8], Q4: [3,6], Q5: [0,3] },
        "Achieved": { Q1: [8,10], Q2: [7,8], Q3: [3,6], Q4: [2,3], Q5: [1,2] },
        "Partially Achieved": { Q1: [2,3], Q2: [1,2], Q3: [0,0], Q4: [0,0], Q5: [0,0] },
        "Not Achieved": { Q1: [0,0], Q2: [0,0], Q3: [0,0], Q4: [0,0], Q5: [0,0] }
    };
    
    return matrix[performance][quartile];
}

let calculatedData = null;

// Name field - allow only letters and spaces
$('#userName').on('input', function() {
    let val = $(this).val();
    val = val.replace(/[^a-zA-Z\s]/g, '');
    $(this).val(val);
});

/* CALCULATE BUTTON */
$('#calculateMerit').on('click', function(){
    const compa = parseFloat($('#compaRatio').val());
    const performance = $('#performance').val();
    const budget = parseFloat($('#budget').val());

    const $warning = $('#emailWarning');
    
    if(isNaN(compa) || !performance || isNaN(budget) || compa <= 0 || budget <= 0){
        $warning.text('⚠️ Please fill all calculator fields correctly.');
        $warning.show();
        return;
    }

    const range = getMatrixRange(performance, compa);
    const min = range[0];
    const max = range[1];
    const matrixRange = min + "%–" + max + "%";
    
    let recommended = (min + max) / 2;
    if (recommended > budget) recommended = budget;
    
    let logicMessage = "Recommendations have been proportionally scaled to stay within the " + budget + "% budget while maintaining clear reward differentiation between performance levels.";
    
    if(recommended === 0) {
        logicMessage = "No increase is recommended for performance levels that do not meet requirements.";
    }

    // Store calculated data
    calculatedData = {
        matrixRange: matrixRange,
        recommended: recommended,
        logicMessage: logicMessage,
        compa: compa,
        performance: performance,
        budget: budget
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
$('#submitMeritEmail').on('click', function(){
    const name = $('#userName').val().trim();
    const email = $('#userEmail').val().trim();
    const $msg = $('#meritMsg');
    const $btnText = $('#submitBtnText');
    const $btn = $(this);
    
    $msg.text('');
    $msg.css('color','red');

    // Check if calculation is done
    if(!calculatedData){
        $msg.text('Please calculate merit increase first using the calculator on the left.');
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
    $btnText.html('Sending<span class="merit-loader"></span>');

    $.post('<?php echo admin_url("admin-ajax.php"); ?>',{
        action:'send_merit_email',
        name:name,
        email:email,
        matrixRange:calculatedData.matrixRange,
        recommended:calculatedData.recommended.toFixed(1),
        logicMessage:calculatedData.logicMessage,
        compa:calculatedData.compa,
        performance:calculatedData.performance,
        budget:calculatedData.budget
    }).done(function(){
        // Hide email form
        $('#emailForm').hide();
        
        // Show success section with results
        $('#successMsg').show();
        $('#matrixResult').text(calculatedData.matrixRange);
        $('#finalResult').text(calculatedData.recommended.toFixed(1) + '%');
        $('#logicText').text(calculatedData.logicMessage);
        $('#successSection').show();
        
        // Disable calculator inputs
        $('#compaRatio, #performance, #budget, #calculateMerit').prop('disabled', true);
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
add_shortcode('merit_increase_calculator','merit_increase_calculator_shortcode');

/* =========================
   EMAIL HANDLER
========================= */
add_action('wp_ajax_send_merit_email','send_merit_email');
add_action('wp_ajax_nopriv_send_merit_email','send_merit_email');

function send_merit_email(){
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $recommended = sanitize_text_field($_POST['recommended']);

    if(empty($name)||!is_email($email)||empty($recommended)){
        wp_send_json_error();
    }
    
    // Validate name - only letters and spaces
    if(!preg_match('/^[a-zA-Z\s]+$/', $name)){
        wp_send_json_error();
    }

    // USER EMAIL
    $subject = 'Your Merit Increase Recommendation';
    $message = merit_email_template($name, $recommended);
    wp_mail($email, $subject, $message, ['Content-Type: text/html; charset=UTF-8']);

    // ADMIN EMAIL
    $matrixRange = sanitize_text_field($_POST['matrixRange']);
    $logicMessage = sanitize_text_field($_POST['logicMessage']);
    $compa = sanitize_text_field($_POST['compa']);
    $performance = sanitize_text_field($_POST['performance']);
    $budget = sanitize_text_field($_POST['budget']);
    
    $admin_message = "
    <p><strong>New Merit Increase Calculator Submission</strong></p>
    <p>Name: {$name}</p>
    <p>Email: {$email}</p>
    <p>Compa-Ratio: {$compa}%</p>
    <p>Performance: {$performance}</p>
    <p>Budget Limit: {$budget}%</p>
    <p>Matrix Range: {$matrixRange}</p>
    <p>Recommended Increase: {$recommended}%</p>";

    wp_mail(
        'shaheryar@enwage.com',
        'New Merit Increase Calculator Lead',
        $admin_message,
        ['Content-Type: text/html; charset=UTF-8','Cc: ahsan@9ostech.com, danish@9ostech.com, ammar@9ostech.com']
    );

    wp_send_json_success();
}

/* =========================
   EMAIL TEMPLATE
========================= */
function merit_email_template($name, $recommended){
    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Merit Increase Results</title>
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
                                Thank you for using the Enwage Merit Increase Calculator. Based on the details you provided, here is your estimated result:
                            </p>
                            
                            <!-- Amount Box -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:25px 0;">
                                <tr>
                                    <td style="background-color:#FFF9F8;border-left:4px solid #EC2227;padding:20px;border-radius:6px;">
                                        <p style="margin:0 0 8px;font-size:14px;color:#666666;font-weight:600;">Recommended Salary Increase:</p>
                                        <p style="margin:0;font-size:32px;font-weight:700;color:#EC2227;">'.$recommended.'%</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin:0 0 20px;font-size:15px;color:#555555;">
                                This estimate reflects a performance-based salary increase recommendation, calculated using the employee\'s compa-ratio, performance rating, and your defined budget limits. It is designed to support fair, consistent, and budget-aligned compensation decisions.
                            </p>
                            
                            <p style="margin:0 0 10px;font-size:15px;color:#555555;font-weight:600;">
                                About Enwage
                            </p>
                            
                            <p style="margin:0 0 25px;font-size:15px;color:#555555;">
                                Enwage is a workforce management platform that helps businesses manage payroll, workforce operations, and compliance from one centralized system. It enables teams to reduce manual work, improve accuracy, and make better operational decisions. Explore how Enwage can simplify workforce management.
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin:35px 0 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="https://enwage.com/book-a-demo/?utm_source=merit_increase_calculator_email&utm_medium=email&utm_campaign=merit_increase_calculator" 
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