<?php
// ====================================================
// DAKUPROPERTIES - ULTRA PREMIUM CONSTRUCTION WEBSITE
// Complete Single File with Advanced AI Chatbot
// ===================================================

// Start session and set timezone
session_start();
date_default_timezone_set('Asia/Kolkata');
ob_start();
// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================

// ====================================================

// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================

// ====================================================

// ====================================================
// ====================================================
// ====================================================
// ====================================================

// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================
// ====================================================

// ====================================================
// ====================================================

// ====================================================
// ====================================================
// ====================================================

// ====================================================
// ====================================================


// ====================================================
// ====================================================
// ====================================================

// ====================================================

// ====================================================
// ====================================================
v


// ====================================================
// ====================================================

// ====================================================

// ====================================================

// ====================================================
// ====================================================
// ====================================================
// ====================================================

// ====================================================
// ====================================================
// ====================================================

// ====================================================
// ====================================================
// CONFIGURATION
// ====================================================
define('COMPANY_NAME', 'DakuProperties');
define('COMPANY_EMAIL', 'INFO.DAKUENTERPRISES@gmail.com');
define('ADMIN_EMAIL', 'INFO.DAKUENTERPRISES@gmail.com');
define('SITE_URL', (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST']);
define('UPLOAD_DIR', 'uploads/');
define('CHAT_HISTORY_FILE', 'chat_history.json');

// Initialize session for chatbot
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
    $_SESSION['chat_session_id'] = uniqid('chat_', true);
    $_SESSION['user_info'] = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'project_interest' => ''
    ];
}

// ====================================================
// EMAIL FUNCTION WITH MULTIPLE METHODS
// ====================================================
function sendEmailNotification($type, $data) {
    $to = ADMIN_EMAIL;
    $subject = '';
    $message = '';
    
    switch ($type) {
        case 'contact_form':
            $subject = "NEW CONTACT FORM - " . COMPANY_NAME . " (" . date('d-M-Y H:i') . ")";
            $message = "
            🏗️ NEW CONTACT FORM SUBMISSION 🏗️
            =================================
            
            📋 Contact Details:
            --------------------
            • Name: {$data['name']}
            • Email: {$data['email']}
            • Phone: {$data['phone']}
            • Project Type: {$data['project_type']}
            
            📝 Message:
            --------------------
            {$data['message']}
            
            🌐 Submission Info:
            --------------------
            • IP Address: {$data['ip']}
            • Time: {$data['time']}
            • User Agent: {$data['user_agent']}
            
            ⚡ ACTION REQUIRED:
            --------------------
            Reply within 24 hours to: {$data['email']}
            ";
            break;
            
        case 'chatbot_lead':
            $subject = "🤖 CHATBOT LEAD - " . COMPANY_NAME . " (" . date('d-M-Y H:i') . ")";
            $message = "
            🤖 CHATBOT LEAD GENERATED 🤖
            ============================
            
            👤 User Information:
            --------------------
            • Name: {$data['name']}
            • Email: {$data['email']}
            • Phone: {$data['phone']}
            • Project Interest: {$data['project_interest']}
            
            💬 Conversation Summary:
            --------------------
            {$data['conversation_summary']}
            
            🎯 Lead Score: {$data['lead_score']}/10
            ⏰ Engagement Time: {$data['engagement_time']} minutes
            
            🌐 Session Info:
            --------------------
            • Session ID: {$data['session_id']}
            • IP Address: {$data['ip']}
            • Pages Visited: {$data['pages_visited']}
            
            ⚡ IMMEDIATE ACTION:
            --------------------
            Contact within 1 hour! 📞 {$data['phone']}
            ";
            break;
            
        case 'appointment':
            $subject = "📅 APPOINTMENT BOOKED - " . COMPANY_NAME . " (" . date('d-M-Y H:i') . ")";
            $message = "
            📅 NEW APPOINTMENT BOOKING 📅
            =============================
            
            👤 Client Details:
            --------------------
            • Name: {$data['name']}
            • Email: {$data['email']}
            • Phone: {$data['phone']}
            
            📅 Appointment Details:
            --------------------
            • Date: {$data['date']}
            • Time: {$data['time']}
            • Type: {$data['type']}
            • Location: {$data['location']}
            
            📝 Additional Notes:
            --------------------
            {$data['notes']}
            
            🎯 Follow-up Action:
            --------------------
            • Call to confirm: {$data['phone']}
            • Send reminder: {$data['email']}
            • Prepare quote materials
            ";
            break;
    }
    
    // Send email using multiple methods
    $sent = false;
    
    // Method 1: PHP mail() with proper headers
    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/plain; charset=utf-8',
        'From: ' . COMPANY_NAME . ' <noreply@' . $_SERVER['HTTP_HOST'] . '>',
        'Reply-To: ' . (isset($data['email']) ? $data['email'] : COMPANY_EMAIL),
        'X-Mailer: PHP/' . phpversion(),
        'X-Priority: 1'
    ];
    
    $sent = mail($to, $subject, $message, implode("\r\n", $headers));
    
    // Method 2: Log to file for backup
    $log_entry = date('Y-m-d H:i:s') . " | Type: $type | To: $to | Subject: $subject | Status: " . ($sent ? 'Sent' : 'Failed') . "\n";
    file_put_contents('email_log.txt', $log_entry, FILE_APPEND);
    
    // Method 3: Save to JSON for web interface
    $email_data = [
        'timestamp' => date('Y-m-d H:i:s'),
        'type' => $type,
        'to' => $to,
        'subject' => $subject,
        'data' => $data,
        'sent' => $sent
    ];
    
    $emails = file_exists('emails.json') ? json_decode(file_get_contents('emails.json'), true) : [];
    $emails[] = $email_data;
    file_put_contents('emails.json', json_encode($emails, JSON_PRETTY_PRINT));
    
    return $sent;
}

// ====================================================
// ADVANCED AI CHATBOT SYSTEM
// ====================================================
class AdvancedChatbot {
    private $session_id;
    private $context = [];
    private $user_data = [];
    
    public function __construct($session_id) {
        $this->session_id = $session_id;
        $this->loadContext();
    }
    
    private function loadContext() {
        if (file_exists(CHAT_HISTORY_FILE)) {
            $data = json_decode(file_get_contents(CHAT_HISTORY_FILE), true);
            if (isset($data[$this->session_id])) {
                $this->context = $data[$this->session_id];
            }
        }
    }
    
    private function saveContext() {
        $data = file_exists(CHAT_HISTORY_FILE) ? json_decode(file_get_contents(CHAT_HISTORY_FILE), true) : [];
        $data[$this->session_id] = $this->context;
        file_put_contents(CHAT_HISTORY_FILE, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    public function processMessage($message, $user_info = []) {
        $this->user_data = array_merge($this->user_data, $user_info);
        
        // Save user message to context
        $this->context[] = [
            'role' => 'user',
            'message' => $message,
            'timestamp' => time()
        ];
        
        // Generate response
        $response = $this->generateResponse($message);
        
        // Save bot response to context
        $this->context[] = [
            'role' => 'bot',
            'message' => $response['text'],
            'timestamp' => time()
        ];
        
        // Save context
        $this->saveContext();
        
        return $response;
    }
    
    private function generateResponse($message) {
        $message = strtolower(trim($message));
        $response = ['text' => '', 'actions' => [], 'data' => []];
        
        // Check context for previous messages
        $last_messages = array_slice($this->context, -5);
        
        // Extract user information if provided
        if (preg_match('/(my name is|i am|call me|name\'s)\s+([a-zA-Z\s]+)/', $message, $matches)) {
            $name = trim($matches[2]);
            $_SESSION['user_info']['name'] = $name;
            $response['text'] = "Nice to meet you, $name! 👋 How can I help you with your construction project today?";
            $response['actions'] = ['save_name' => $name];
        }
        
        // Check for email
        elseif (preg_match('/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/', $message, $matches)) {
            $email = $matches[0];
            $_SESSION['user_info']['email'] = $email;
            $response['text'] = "Got it! I've saved your email: $email 📧 How can I assist you further?";
            $response['actions'] = ['save_email' => $email];
        }
        
        // Check for phone number
        elseif (preg_match('/(\d{10})|(\+\d{12})|(\d{3}[-\.\s]\d{3}[-\.\s]\d{4})/', $message, $matches)) {
            $phone = $matches[0];
            $_SESSION['user_info']['phone'] = $phone;
            $response['text'] = "Thank you! I've saved your phone number. Our team might call you at $phone for better assistance. 📞";
            $response['actions'] = ['save_phone' => $phone];
        }
        
        // Check for project interest
        elseif (preg_match('/(house|villa|apartment|building|office|commercial|residential|renovation|construction|interior)/', $message)) {
            $_SESSION['user_info']['project_interest'] = $message;
            $response['text'] = "Great! I understand you're interested in $message projects. Let me provide you with specific information about our services in this area.";
            $response['actions'] = ['save_interest' => $message];
        }
        
        // Greetings
        elseif (preg_match('/(hi|hello|hey|greetings|good morning|good afternoon|good evening)/', $message)) {
            $greetings = ["👋 Hello! Welcome to " . COMPANY_NAME . "!", "🏗️ Hi there! Ready to build something amazing?", "✨ Greetings! How can I assist with your construction project today?"];
            $response['text'] = $greetings[array_rand($greetings)] . "\n\nI can help you with:\n• Project estimates\n• Service information\n• Booking consultations\n• Material guidance\n• Portfolio viewing";
            $response['quick_replies'] = ['Tell me about services', 'Get a quote', 'Book consultation', 'View projects', 'Contact info'];
        }
        
        // Services
        elseif (preg_match('/(service|what do you do|construction|build|design|interior)/', $message)) {
            $response['text'] = "🏗️ **Premium Construction Services:**\n\n";
            $response['text'] .= "1. **Civil Construction** - Structural excellence with 10-year warranty\n";
            $response['text'] .= "2. **Interior Design** - Luxury spaces with custom solutions\n";
            $response['text'] .= "3. **Turnkey Projects** - Complete end-to-end solutions\n";
            $response['text'] .= "4. **Renovation & Repair** - Transform existing spaces\n";
            $response['text'] .= "5. **Project Management** - Expert supervision & coordination\n\n";
            $response['text'] .= "Which service are you most interested in?";
            $response['quick_replies'] = ['Civil Construction', 'Interior Design', 'Turnkey Projects', 'Renovation', 'Get Quote'];
            $response['data']['services'] = ['civil', 'interior', 'turnkey', 'renovation'];
        }
        
        // Pricing
        elseif (preg_match('/(price|cost|how much|rate|budget|estimate|quote)/', $message)) {
            $response['text'] = "💰 **Transparent Pricing Structure:**\n\n";
            $response['text'] .= "• Residential: ₹1,500 - ₹3,500/sq.ft\n";
            $response['text'] .= "• Commercial: ₹2,000 - ₹4,500/sq.ft\n";
            $response['text'] .= "• Interior: ₹800 - ₹2,500/sq.ft\n\n";
            $response['text'] .= "**Factors affecting cost:**\n";
            $response['text'] .= "✓ Material quality\n✓ Design complexity\n✓ Location\n✓ Timeline\n✓ Special requirements\n\n";
            $response['text'] .= "For an **accurate quote**, I'll need:\n1. Project type\n2. Approximate area\n3. Location\n4. Your budget range\n\nWould you like to provide these details?";
            $response['quick_replies'] = ['Provide details', 'Book free estimate', 'View price samples', 'Discuss budget'];
            $response['data']['show_quote_form'] = true;
        }
        
        // Contact
        elseif (preg_match('/(contact|phone|email|address|location|meet|office)/', $message)) {
            $response['text'] = "📞 **Contact Information:**\n\n";
            $response['text'] .= "📍 **Address:** 123 Construction Avenue, City\n";
            $response['text'] .= "📞 **Phone:** +91 98765 43210 (Office)\n";
            $response['text'] .= "📱 **WhatsApp:** +91 98765 43212\n";
            $response['text'] .= "🚨 **Emergency:** +91 98765 43211 (24/7)\n";
            $response['text'] .= "✉️ **Email:** " . COMPANY_EMAIL . "\n\n";
            $response['text'] .= "⏰ **Business Hours:**\n";
            $response['text'] .= "• Mon-Fri: 9:00 AM - 7:00 PM\n";
            $response['text'] .= "• Saturday: 9:00 AM - 5:00 PM\n";
            $response['text'] .= "• Sunday: Emergency Only\n\n";
            $response['text'] .= "Would you like to schedule a site visit?";
            $response['quick_replies'] = ['Schedule visit', 'Request callback', 'Get directions', 'Email now'];
        }
        
        // Booking/Appointment
        elseif (preg_match('/(book|schedule|appointment|meeting|consult|visit)/', $message)) {
            $response['text'] = "📅 **Book a Free Consultation:**\n\n";
            $response['text'] .= "Great choice! Our expert team offers:\n\n";
            $response['text'] .= "✅ **Free Site Visit**\n";
            $response['text'] .= "✅ **Expert Consultation**\n";
            $response['text'] .= "✅ **Preliminary Design**\n";
            $response['text'] .= "✅ **Cost Estimate**\n";
            $response['text'] .= "✅ **Timeline Planning**\n\n";
            $response['text'] .= "Please share your details below:";
            $response['data']['show_booking_form'] = true;
            $response['quick_replies'] = ['Fill details', 'Call me instead', 'Share my contact'];
        }
        
        // Portfolio/Projects
        elseif (preg_match('/(portfolio|gallery|project|work|example|completed)/', $message)) {
            $response['text'] = "📸 **Our Portfolio:**\n\n";
            $response['text'] .= "We've completed **150+ projects** across categories:\n\n";
            $response['text'] .= "🏠 **Residential (80+ projects)**\n• Luxury Villas\n• Apartments\n• Bungalows\n\n";
            $response['text'] .= "🏢 **Commercial (50+ projects)**\n• Office Spaces\n• Retail Outlets\n• Hotels\n\n";
            $response['text'] .= "🏭 **Industrial (20+ projects)**\n• Factories\n• Warehouses\n• Plants\n\n";
            $response['text'] .= "Check our gallery section for detailed images!";
            $response['quick_replies'] = ['View gallery', 'See residential', 'Commercial projects', 'Get references'];
        }
        
        // About company
        elseif (preg_match('/(about|company|who are you|experience|history)/', $message)) {
            $response['text'] = "🏆 **About " . COMPANY_NAME . ":**\n\n";
            $response['text'] .= "• **Founded:** 2010\n";
            $response['text'] .= "• **Projects:** 150+\n";
            $response['text'] .= "• **Team:** 50+ Experts\n";
            $response['text'] .= "• **Specialization:** Premium Construction\n";
            $response['text'] .= "• **Certifications:** ISO 9001, RERA Registered\n";
            $response['text'] .= "• **Client Satisfaction:** 98%\n\n";
            $response['text'] .= "We deliver **excellence in every detail** with premium materials and skilled craftsmanship.";
        }
        
        // Materials/Quality
        elseif (preg_match('/(material|quality|brand|product|cement|steel|tiles|finish)/', $message)) {
            $response['text'] = "🛠️ **Premium Materials & Quality:**\n\n";
            $response['text'] .= "We use only **certified premium materials**:\n\n";
            $response['text'] .= "• **Structural:** ACC/Birla Cement, TATA Steel\n";
            $response['text'] .= "• **Finishes:** Asian Paints, Kajaria Tiles\n";
            $response['text'] .= "• **Fittings:** Jaguar, Hindware, Grohe\n";
            $response['text'] .= "• **Electrical:** Havells, Legrand\n";
            $response['text'] .= "• **Plumbing:** Astral, Supreme\n\n";
            $response['text'] .= "All materials come with **manufacturer warranties** and our **quality guarantee**.";
        }
        
        // Timeline/Duration
        elseif (preg_match('/(time|how long|duration|schedule|when|delivery|complete)/', $message)) {
            $response['text'] = "⏱️ **Project Timelines:**\n\n";
            $response['text'] .= "• **Small house (1000-2000 sq.ft):** 4-6 months\n";
            $response['text'] .= "• **Medium villa (2000-5000 sq.ft):** 6-9 months\n";
            $response['text'] .= "• **Large project (5000+ sq.ft):** 9-12 months\n";
            $response['text'] .= "• **Interior work:** 1-3 months\n";
            $response['text'] .= "• **Renovation:** 1-4 months\n\n";
            $response['text'] .= "We provide **weekly progress reports** and maintain **strict timelines**.";
        }
        
        // Warranty/Guarantee
        elseif (preg_match('/(warranty|guarantee|assurance|after service|maintenance)/', $message)) {
            $response['text'] = "🛡️ **Our Guarantee:**\n\n";
            $response['text'] .= "• **Structural work:** 10 years warranty\n";
            $response['text'] .= "• **Interior work:** 5 years warranty\n";
            $response['text'] .= "• **Plumbing & Electrical:** 3 years warranty\n";
            $response['text'] .= "• **Paint & Polish:** 2 years warranty\n";
            $response['text'] .= "• **Free maintenance:** 1 year\n";
            $response['text'] .= "• **24/7 Emergency support**\n\n";
            $response['text'] .= "Your **satisfaction is 100% guaranteed**!";
        }
        
        // Thank you
        elseif (preg_match('/(thank|thanks|appreciate|grateful)/', $message)) {
            $response['text'] = "🙏 You're most welcome! It's our pleasure to assist you.\n\n";
            $response['text'] .= "Is there anything else I can help you with regarding your construction project?";
            $response['quick_replies'] = ['More questions', 'Get quote', 'Book meeting', 'Contact info'];
        }
        
        // Goodbye
        elseif (preg_match('/(bye|goodbye|see you|take care|exit|quit)/', $message)) {
            $response['text'] = "👋 Thank you for chatting with " . COMPANY_NAME . "!\n\n";
            $response['text'] .= "We hope to assist you with your construction project soon.\n";
            $response['text'] .= "Feel free to reach out anytime. Have a great day! 🌟";
            
            // Send lead notification if user provided information
            if (!empty($_SESSION['user_info']['email']) || !empty($_SESSION['user_info']['phone'])) {
                $lead_data = [
                    'name' => $_SESSION['user_info']['name'] ?? 'Not provided',
                    'email' => $_SESSION['user_info']['email'] ?? 'Not provided',
                    'phone' => $_SESSION['user_info']['phone'] ?? 'Not provided',
                    'project_interest' => $_SESSION['user_info']['project_interest'] ?? 'Not specified',
                    'conversation_summary' => "User discussed: " . implode(", ", array_slice($this->context, -5, 3)),
                    'lead_score' => 8,
                    'engagement_time' => round((time() - ($this->context[0]['timestamp'] ?? time())) / 60, 1),
                    'session_id' => $this->session_id,
                    'ip' => $_SERVER['REMOTE_ADDR'],
                    'pages_visited' => 'Chatbot conversation'
                ];
                sendEmailNotification('chatbot_lead', $lead_data);
            }
        }
        
        // Default response
        else {
            $default_responses = [
                "I understand you're asking about: \"$message\"\n\nI can help you with project planning, estimates, materials, timelines, and more about construction. What specific information would you like?",
                "That's an interesting question! For construction-related queries, I can provide detailed information about our services, pricing, portfolio, and process. Could you be more specific?",
                "I'm here to help with all construction needs! You can ask me about:\n• Service details\n• Price estimates\n• Project timelines\n• Material options\n• Booking consultations\n\nWhat would you like to know?"
            ];
            $response['text'] = $default_responses[array_rand($default_responses)];
            $response['quick_replies'] = ['Services', 'Pricing', 'Portfolio', 'Contact', 'Book meeting'];
        }
        
        return $response;
    }
    
    public function getContext() {
        return $this->context;
    }
}

// Initialize chatbot
$chatbot = new AdvancedChatbot($_SESSION['chat_session_id']);

// ====================================================
// HANDLE CHATBOT AJAX REQUESTS
// ====================================================
if (isset($_POST['chatbot_action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['chatbot_action'];
    $response = [];
    
    switch ($action) {
        case 'send_message':
            $message = trim($_POST['message'] ?? '');
            if (!empty($message)) {
                $bot_response = $chatbot->processMessage($message, $_SESSION['user_info']);
                $response = [
                    'status' => 'success',
                    'message' => nl2br($bot_response['text']),
                    'quick_replies' => $bot_response['quick_replies'] ?? [],
                    'show_forms' => [
                        'booking' => $bot_response['data']['show_booking_form'] ?? false,
                        'quote' => $bot_response['data']['show_quote_form'] ?? false
                    ],
                    'user_info' => $_SESSION['user_info']
                ];
            }
            break;
            
        case 'save_user_info':
            $field = $_POST['field'] ?? '';
            $value = $_POST['value'] ?? '';
            if ($field && $value) {
                $_SESSION['user_info'][$field] = $value;
                $response = ['status' => 'success', 'message' => 'Information saved'];
                
                // Send immediate notification for high-value info
                if (in_array($field, ['email', 'phone']) && !empty($value)) {
                    $lead_data = [
                        'name' => $_SESSION['user_info']['name'] ?? 'Not provided',
                        'email' => $_SESSION['user_info']['email'] ?? 'Not provided',
                        'phone' => $_SESSION['user_info']['phone'] ?? 'Not provided',
                        'project_interest' => $_SESSION['user_info']['project_interest'] ?? 'Not specified',
                        'conversation_summary' => 'User provided contact information via chatbot',
                        'lead_score' => 9,
                        'engagement_time' => 1,
                        'session_id' => $_SESSION['chat_session_id'],
                        'ip' => $_SERVER['REMOTE_ADDR'],
                        'pages_visited' => 'Chatbot conversation'
                    ];
                    sendEmailNotification('chatbot_lead', $lead_data);
                }
            }
            break;
            
        case 'book_appointment':
            $appointment_data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'date' => $_POST['date'] ?? '',
                'time' => $_POST['time'] ?? '',
                'type' => $_POST['type'] ?? 'consultation',
                'location' => $_POST['location'] ?? 'Site visit',
                'notes' => $_POST['notes'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'],
                'time' => date('Y-m-d H:i:s'),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ];
            
            // Save appointment
            $appointments = file_exists('appointments.json') ? json_decode(file_get_contents('appointments.json'), true) : [];
            $appointments[] = $appointment_data;
            file_put_contents('appointments.json', json_encode($appointments, JSON_PRETTY_PRINT));
            
            // Send email notification
            sendEmailNotification('appointment', $appointment_data);
            
            $response = [
                'status' => 'success',
                'message' => "✅ Appointment booked successfully!\n\n📅 Date: {$appointment_data['date']}\n⏰ Time: {$appointment_data['time']}\n📍 Type: {$appointment_data['type']}\n\nWe've sent confirmation to your email and our team will contact you shortly."
            ];
            break;
    }
    
    echo json_encode($response);
    exit;
}

// ====================================================
// HANDLE CONTACT FORM SUBMISSION
// ====================================================
$form_message = '';
$form_message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $form_data = [
        'name' => htmlspecialchars(trim($_POST['name'] ?? '')),
        'email' => htmlspecialchars(trim($_POST['email'] ?? '')),
        'phone' => htmlspecialchars(trim($_POST['phone'] ?? '')),
        'project_type' => htmlspecialchars(trim($_POST['project_type'] ?? '')),
        'message' => htmlspecialchars(trim($_POST['message'] ?? '')),
        'ip' => $_SERVER['REMOTE_ADDR'],
        'time' => date('Y-m-d H:i:s'),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
    ];
    
    // Validation
    $errors = [];
    if (empty($form_data['name'])) $errors[] = 'Name is required';
    if (empty($form_data['email']) || !filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($form_data['message'])) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // Save to JSON file
        $contacts = file_exists('contacts.json') ? json_decode(file_get_contents('contacts.json'), true) : [];
        $contacts[] = $form_data;
        file_put_contents('contacts.json', json_encode($contacts, JSON_PRETTY_PRINT));
        
        // Send email notification
        $email_sent = sendEmailNotification('contact_form', $form_data);
        
        if ($email_sent) {
            $form_message = '✅ Thank you! Your message has been sent to our team. We will contact you within 24 hours.';
            $form_message_type = 'success';
        } else {
            $form_message = '⚠️ Message saved! Our team will contact you soon.';
            $form_message_type = 'warning';
        }
        
        // Clear form
        $_POST = [];
    } else {
        $form_message = '❌ Please fix the following errors:<br>• ' . implode('<br>• ', $errors);
        $form_message_type = 'error';
    }
}

// ====================================================
// HTML OUTPUT STARTS HERE
// ====================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo COMPANY_NAME; ?> | Ultra Premium Construction & Interior Design</title>
    <meta name="description" content="Premium civil construction, luxury interiors, turnkey projects. 150+ projects completed. Get free consultation & quote.">
    <meta name="keywords" content="construction, builders, interior design, civil work, renovation, premium construction">
    <style>
        /* ====================================================
           ADVANCED STYLES FOR PREMIUM WEBSITE
           ==================================================== */
        :root {
            --primary: #d4af37;
            --primary-dark: #b8941f;
            --primary-light: #f4e4b5;
            --secondary: #1a1a1a;
            --secondary-light: #2c2c2c;
            --accent: #2c5282;
            --success: #38a169;
            --warning: #d69e2e;
            --danger: #e53e3e;
            --light: #f8f9fa;
            --dark: #1a202c;
            --gray: #718096;
            --light-gray: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background: var(--light);
            overflow-x: hidden;
        }

        /* ====================================================
           NAVIGATION
           ==================================================== */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(26, 26, 26, 0.98);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 2rem;
            color: var(--primary);
        }

        .logo-text {
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo-text span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.05rem;
            transition: all 0.3s;
            padding: 0.5rem 0;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--primary);
            color: var(--secondary);
            padding: 0.8rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav-cta:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
        }

        /* ====================================================
           HERO SECTION
           ==================================================== */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, 
                rgba(26, 26, 26, 0.95) 0%, 
                rgba(44, 44, 44, 0.9) 100%),
                url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 0 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, transparent 30%, rgba(0,0,0,0.7) 70%);
        }

        .hero-content {
            max-width: 900px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 1s ease-out;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), white);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .hero-subtitle {
            font-size: 1.8rem;
            color: var(--primary-light);
            margin-bottom: 2rem;
            font-weight: 300;
        }

        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 4rem;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary);
            display: block;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--light-gray);
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ====================================================
           BUTTONS
           ==================================================== */
        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--secondary);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-large {
            padding: 1.2rem 3.5rem;
            font-size: 1.2rem;
        }

        /* ====================================================
           SECTIONS
           ==================================================== */
        .section {
            padding: 6rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--secondary);
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 700px;
            margin: 1rem auto 0;
        }

        /* ====================================================
           SERVICES
           ==================================================== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }

        .service-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.15);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }

        .service-title {
            font-size: 1.6rem;
            margin-bottom: 1rem;
            color: var(--secondary);
        }

        .service-description {
            color: var(--gray);
            margin-bottom: 1.5rem;
        }

        .service-features {
            list-style: none;
            margin-top: 1.5rem;
        }

        .service-features li {
            padding: 0.5rem 0;
            color: var(--secondary);
            position: relative;
            padding-left: 1.8rem;
        }

        .service-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: bold;
        }

        /* ====================================================
           GALLERY
           ==================================================== */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            height: 300px;
            background: linear-gradient(135deg, var(--secondary-light), var(--secondary));
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .gallery-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            color: var(--primary);
            font-size: 4rem;
            background: linear-gradient(45deg, var(--secondary), var(--secondary-light));
            transition: all 0.4s ease;
        }

        .gallery-item:hover .gallery-placeholder {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
            color: white;
            padding: 2rem;
            transform: translateY(100%);
            transition: transform 0.4s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        /* ====================================================
           TEAM
           ==================================================== */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(212, 175, 55, 0.15);
        }

        .team-avatar {
            width: 100%;
            height: 320px;
            background: linear-gradient(135deg, var(--primary), var(--secondary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .team-avatar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .team-card:hover .team-avatar::after {
            transform: translateX(100%);
        }

        .team-info {
            padding: 2rem;
            text-align: center;
        }

        .team-name {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--secondary);
        }

        .team-role {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            display: block;
        }

        .team-experience {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .team-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
        }

        .skill-tag {
            background: var(--light-gray);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--secondary);
        }

        /* ====================================================
           CONTACT FORM
           ==================================================== */
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 3rem;
        }

        @media (max-width: 992px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }

        .contact-info {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
            color: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .contact-info h3 {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: var(--primary);
        }

        .contact-item {
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1.2rem;
        }

        .contact-icon {
            font-size: 1.8rem;
            color: var(--primary);
            flex-shrink: 0;
        }

        .contact-details strong {
            display: block;
            margin-bottom: 0.3rem;
            font-size: 1.1rem;
        }

        .contact-details p {
            opacity: 0.9;
        }

        .contact-form {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.7rem;
            color: var(--secondary);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--light-gray);
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* ====================================================
           MESSAGES
           ==================================================== */
        .alert {
            padding: 1.2rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 5px solid;
            animation: slideDown 0.5s ease-out;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(56, 161, 105, 0.1), rgba(56, 161, 105, 0.05));
            border-left-color: var(--success);
            color: #276749;
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.1), rgba(229, 62, 62, 0.05));
            border-left-color: var(--danger);
            color: #c53030;
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(214, 158, 46, 0.1), rgba(214, 158, 46, 0.05));
            border-left-color: var(--warning);
            color: #975a16;
        }

        /* ====================================================
           FOOTER
           ==================================================== */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #000);
            color: white;
            padding: 5rem 2rem 2rem;
            margin-top: 5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-column h4 {
            color: var(--primary);
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.8rem;
        }

        .footer-column h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: var(--primary);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s;
        }

        .social-link:hover {
            background: var(--primary);
            color: var(--secondary);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #aaa;
            font-size: 0.9rem;
        }

        /* ====================================================
           ADVANCED CHATBOT STYLES
           ==================================================== */
        .chatbot-wrapper {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
        }

        .chatbot-toggle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 35px rgba(212, 175, 55, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            transition: all 0.4s ease;
            position: relative;
            animation: pulse 2s infinite;
        }

        .chatbot-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            animation: bounce 1s infinite;
        }

        .chatbot-container {
            position: fixed;
            bottom: 120px;
            right: 30px;
            width: 450px;
            max-width: calc(100vw - 60px);
            height: 650px;
            max-height: 80vh;
            background: white;
            border-radius: 25px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(212, 175, 55, 0.2);
            z-index: 9998;
        }

        .chatbot-container.active {
            display: flex;
            animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .chatbot-header {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
            color: white;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .chatbot-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .chatbot-header-info h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .chatbot-status {
            font-size: 0.85rem;
            opacity: 0.9;
            color: #4caf50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.3rem;
        }

        .chatbot-close {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .chatbot-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .message {
            max-width: 85%;
            animation: fadeIn 0.3s ease-out;
        }

        .message.user {
            align-self: flex-end;
        }

        .message.bot {
            align-self: flex-start;
        }

        .message-content {
            padding: 1.2rem 1.5rem;
            border-radius: 20px;
            line-height: 1.6;
            font-size: 1rem;
            word-wrap: break-word;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .message.user .message-content {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--secondary);
            border-bottom-right-radius: 5px;
        }

        .message.bot .message-content {
            background: white;
            color: var(--secondary);
            border-bottom-left-radius: 5px;
            border: 1px solid var(--light-gray);
        }

        .quick-replies {
            display: flex;
            flex-wrap: wrap;
            gap: 0.7rem;
            margin-top: 1rem;
        }

        .quick-reply {
            padding: 0.6rem 1.2rem;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 25px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
            color: var(--secondary);
            font-weight: 500;
        }

        .quick-reply:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .typing-indicator {
            display: flex;
            gap: 6px;
            padding: 1rem 1.5rem;
            background: white;
            border-radius: 20px;
            width: fit-content;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .typing-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
            animation: typing 1.4s infinite;
        }

        .chatbot-input-area {
            padding: 1.2rem;
            background: white;
            border-top: 1px solid var(--light-gray);
            display: flex;
            gap: 0.8rem;
            flex-shrink: 0;
        }

        .chatbot-input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: 2px solid var(--light-gray);
            border-radius: 30px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
        }

        .chatbot-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }

        .chatbot-send {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            transition: all 0.3s;
            color: var(--secondary);
        }

        /* ====================================================
           FORMS IN CHATBOT
           ==================================================== */
        .chatbot-form {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 1rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-field {
            margin-bottom: 1rem;
        }

        .form-field label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--secondary);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-field input,
        .form-field textarea,
        .form-field select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* ====================================================
           ANIMATIONS
           ==================================================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 8px 35px rgba(212, 175, 55, 0.6); }
            50% { box-shadow: 0 8px 45px rgba(212, 175, 55, 0.9); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.6; }
            30% { transform: translateY(-10px); opacity: 1; }
        }

        /* ====================================================
           RESPONSIVE DESIGN
           ==================================================== */
        @media (max-width: 1200px) {
            .section {
                padding: 5rem 1.5rem;
            }
            
            .hero h1 {
                font-size: 3.5rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero-subtitle {
                font-size: 1.4rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .contact-container,
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .chatbot-container {
                width: 95%;
                right: 2.5%;
                height: 70vh;
            }
            
            .chatbot-toggle {
                width: 60px;
                height: 60px;
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .service-card,
            .contact-form,
            .contact-info {
                padding: 1.8rem;
            }
            
            .chatbot-container {
                height: 80vh;
                bottom: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- ====================================================
         NAVIGATION
         ==================================================== -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="logo">
                <div class="logo-icon">🏗️</div>
                <div class="logo-text">Daku<span>Properties</span></div>
            </a>
            
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#team">Team</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            
            <a href="#contact" class="nav-cta">Free Consultation</a>
        </div>
    </nav>

    <!-- ====================================================
         HERO SECTION
         ==================================================== -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Ultra Premium Construction</h1>
            <p class="hero-subtitle">Excellence in Every Detail Since 2010</p>
            <p class="hero-description">Transform your vision into reality with our premium civil construction, luxury interiors, and comprehensive turnkey solutions. 150+ projects completed with 98% client satisfaction.</p>
            <a href="#contact" class="btn btn-large">Get Free Consultation</a>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">150+</span>
                    <span class="stat-label">Projects</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Experts</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">10+</span>
                    <span class="stat-label">Years</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Satisfaction</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================
         SERVICES SECTION
         ==================================================== -->
    <section id="services" class="section">
        <div class="section-header">
            <h2 class="section-title">Our Premium Services</h2>
            <p class="section-subtitle">Comprehensive construction solutions with unmatched quality and attention to detail</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🏗️</div>
                <h3 class="service-title">Civil Construction</h3>
                <p class="service-description">Premium structural work with 10-year warranty. We build foundations that last generations.</p>
                <ul class="service-features">
                    <li>Structural Design & Analysis</li>
                    <li>Foundation & Framing</li>
                    <li>Concrete & Masonry Work</li>
                    <li>Quality Assurance Testing</li>
                    <li>10-Year Structural Warranty</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🎨</div>
                <h3 class="service-title">Interior Design</h3>
                <p class="service-description">Luxury interior solutions that blend aesthetics with functionality. Create spaces that inspire.</p>
                <ul class="service-features">
                    <li>Space Planning & Layout</li>
                    <li>Custom Furniture Design</li>
                    <li>Lighting & Color Schemes</li>
                    <li>Material Selection</li>
                    <li>5-Year Interior Warranty</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔑</div>
                <h3 class="service-title">Turnkey Projects</h3>
                <p class="service-description">Complete project management from concept to completion. We handle everything.</p>
                <ul class="service-features">
                    <li>End-to-End Project Management</li>
                    <li>Single Point of Contact</li>
                    <li>Budget & Timeline Control</li>
                    <li>Regular Progress Updates</li>
                    <li>Post-Completion Support</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔄</div>
                <h3 class="service-title">Renovation & Repair</h3>
                <p class="service-description">Transform existing spaces with expert renovation services. Modernize with minimal disruption.</p>
                <ul class="service-features">
                    <li>Structural Repair & Strengthening</li>
                    <li>Complete Home Makeovers</li>
                    <li>Kitchen & Bathroom Remodeling</li>
                    <li>Waterproofing Solutions</li>
                    <li>Emergency Repair Services</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ====================================================
         PORTFOLIO SECTION
         ==================================================== -->
    <section id="portfolio" class="section">
        <div class="section-header">
            <h2 class="section-title">Our Portfolio</h2>
            <p class="section-subtitle">Showcasing our finest work and completed projects</p>
        </div>
        
        <div class="gallery-grid">
            <div class="gallery-item">
                <div class="gallery-placeholder">🏢</div>
                <div class="gallery-overlay">
                    <h4>Commercial Complex</h4>
                    <p>Completed: 2023 | Area: 50,000 sq.ft</p>
                </div>
            </div>
            
            <div class="gallery-item">
                <div class="gallery-placeholder">🏠</div>
                <div class="gallery-overlay">
                    <h4>Luxury Villa</h4>
                    <p>Completed: 2023 | Area: 8,500 sq.ft</p>
                </div>
            </div>
            
            <div class="gallery-item">
                <div class="gallery-placeholder">🏛️</div>
                <div class="gallery-overlay">
                    <h4>Corporate Office</h4>
                    <p>Completed: 2022 | Area: 25,000 sq.ft</p>
                </div>
            </div>
            
            <div class="gallery-item">
                <div class="gallery-placeholder">🏗️</div>
                <div class="gallery-overlay">
                    <h4>Construction Site</h4>
                    <p>Ongoing Project | Area: 75,000 sq.ft</p>
                </div>
            </div>
            
            <div class="gallery-item">
                <div class="gallery-placeholder">🏘️</div>
                <div class="gallery-overlay">
                    <h4>Apartment Complex</h4>
                    <p>Completed: 2021 | Units: 48 Apartments</p>
                </div>
            </div>
            
            <div class="gallery-item">
                <div class="gallery-placeholder">🏭</div>
                <div class="gallery-overlay">
                    <h4>Industrial Unit</h4>
                    <p>Completed: 2020 | Area: 1,00,000 sq.ft</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================
         TEAM SECTION
         ==================================================== -->
    <section id="team" class="section">
        <div class="section-header">
            <h2 class="section-title">Our Expert Team</h2>
            <p class="section-subtitle">Meet the professionals who bring your projects to life</p>
        </div>
        
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar">👷</div>
                <div class="team-info">
                    <h3 class="team-name">Rajesh Kumar</h3>
                    <span class="team-role">Chief Civil Engineer</span>
                    <p class="team-experience">15+ years experience | 80+ Projects</p>
                    <div class="team-skills">
                        <span class="skill-tag">Structural Design</span>
                        <span class="skill-tag">Project Management</span>
                        <span class="skill-tag">Quality Control</span>
                    </div>
                </div>
            </div>
            
            <div class="team-card">
                <div class="team-avatar">👨‍🔧</div>
                <div class="team-info">
                    <h3 class="team-name">Priya Sharma</h3>
                    <span class="team-role">Lead Interior Designer</span>
                    <p class="team-experience">12+ years experience | 120+ Projects</p>
                    <div class="team-skills">
                        <span class="skill-tag">Space Planning</span>
                        <span class="skill-tag">Material Selection</span>
                        <span class="skill-tag">3D Visualization</span>
                    </div>
                </div>
            </div>
            
            <div class="team-card">
                <div class="team-avatar">👨‍💼</div>
                <div class="team-info">
                    <h3 class="team-name">Amit Patel</h3>
                    <span class="team-role">Project Director</span>
                    <p class="team-experience">18+ years experience | 150+ Projects</p>
                    <div class="team-skills">
                        <span class="skill-tag">Budget Management</span>
                        <span class="skill-tag">Team Leadership</span>
                        <span class="skill-tag">Client Relations</span>
                    </div>
                </div>
            </div>
            
            <div class="team-card">
                <div class="team-avatar">🔨</div>
                <div class="team-info">
                    <h3 class="team-name">Vikram Singh</h3>
                    <span class="team-role">Master Craftsman</span>
                    <p class="team-experience">25+ years experience | 200+ Projects</p>
                    <div class="team-skills">
                        <span class="skill-tag">Woodwork</span>
                        <span class="skill-tag">Finishing</span>
                        <span class="skill-tag">Detail Work</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================
         CONTACT SECTION
         ==================================================== -->
    <section id="contact" class="section">
        <div class="section-header">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">Ready to start your project? Contact us for a free consultation</p>
        </div>
        
        <div class="contact-container">
            <div class="contact-info">
                <h3>Contact Information</h3>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <strong>Head Office</strong>
                        <p>123 Construction Avenue,<br>Building Plaza, 5th Floor,<br>City - 400001</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-details">
                        <strong>Phone Numbers</strong>
                        <p>+91 98765 43210 (Office)<br>+91 98765 43211 (Emergency)<br>+91 98765 43212 (WhatsApp)</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-details">
                        <strong>Email Addresses</strong>
                        <p><?php echo COMPANY_EMAIL; ?><br>sales@dakuproperties.com<br>support@dakuproperties.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">⏰</div>
                    <div class="contact-details">
                        <strong>Business Hours</strong>
                        <p>Monday - Friday: 9:00 AM - 7:00 PM<br>Saturday: 9:00 AM - 5:00 PM<br>Sunday: Emergency Only</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <?php if ($form_message): ?>
                    <div class="alert alert-<?php echo $form_message_type; ?>">
                        <?php echo $form_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="#contact">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="project_type">Project Type</label>
                            <select id="project_type" name="project_type" class="form-control">
                                <option value="">Select project type</option>
                                <option value="new_construction" <?php echo ($_POST['project_type'] ?? '') === 'new_construction' ? 'selected' : ''; ?>>New Construction</option>
                                <option value="renovation" <?php echo ($_POST['project_type'] ?? '') === 'renovation' ? 'selected' : ''; ?>>Renovation</option>
                                <option value="interior_design" <?php echo ($_POST['project_type'] ?? '') === 'interior_design' ? 'selected' : ''; ?>>Interior Design</option>
                                <option value="consultation" <?php echo ($_POST['project_type'] ?? '') === 'consultation' ? 'selected' : ''; ?>>Consultation</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Project Details / Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" name="contact_submit" class="btn">Send Message & Get Free Estimate</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ====================================================
         FOOTER
         ==================================================== -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-column">
                <h4><?php echo COMPANY_NAME; ?></h4>
                <p>Ultra Premium Construction with excellence in every detail since 2010. Transforming visions into reality.</p>
                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">📘</a>
                    <a href="#" class="social-link" title="Instagram">📷</a>
                    <a href="#" class="social-link" title="LinkedIn">💼</a>
                    <a href="#" class="social-link" title="YouTube">▶️</a>
                    <a href="#" class="social-link" title="Twitter">🐦</a>
                </div>
            </div>
            
            <div class="footer-column">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Our Services</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#team">Our Team</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Our Services</h4>
                <ul class="footer-links">
                    <li><a href="#services">Civil Construction</a></li>
                    <li><a href="#services">Interior Design</a></li>
                    <li><a href="#services">Turnkey Projects</a></li>
                    <li><a href="#services">Renovation & Repair</a></li>
                    <li><a href="#services">Project Management</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Contact Info</h4>
                <ul class="footer-links">
                    <li><a href="tel:+919876543210">📞 +91 98765 43210</a></li>
                    <li><a href="mailto:<?php echo COMPANY_EMAIL; ?>">✉️ <?php echo COMPANY_EMAIL; ?></a></li>
                    <li><a href="#contact">📍 123 Construction Avenue</a></li>
                    <li><a href="#contact">📅 Schedule Appointment</a></li>
                    <li><a href="https://www.patternfly.org/patternfly-ai/chatbot/chatbot-toggle/react/basic-toggle" class="chatbot-toggle-btn">💬 Live Chat Support</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo COMPANY_NAME; ?>. All rights reserved. | Ultra Premium Construction | Excellence in Every Detail</p>
            <p>Proudly built with quality since 2010 | ISO 9001:2015 Certified | RERA Registered</p>
            <p style="margin-top: 1rem;">📞 Emergency Contact: +91 98765 43211 | ⏰ 24/7 Support Available</p>
        </div>
    </footer>

    <!-- ====================================================
         ADVANCED AI CHATBOT
         ==================================================== -->
    <div class="chatbot-wrapper">
        <button class="chatbot-toggle" id="chatbotToggle">
            💬
            <span class="chatbot-badge">Live</span>
        </button>
        
        <div class="chatbot-container" id="chatbotContainer">
            <div class="chatbot-header">
                <div class="chatbot-avatar">🏗️</div>
                <div class="chatbot-header-info">
                    <h3><?php echo COMPANY_NAME; ?> Assistant</h3>
                    <div class="chatbot-status">● Online</div>
                </div>
                <button class="chatbot-close" id="chatbotClose">✕</button>
            </div>
            
            <div class="chatbot-messages" id="chatbotMessages">
                <!-- Messages will appear here -->
            </div>
            
            <div class="chatbot-input-area">
                <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type your message here..." autocomplete="off">
                <button class="chatbot-send" id="chatbotSend">➤</button>
            </div>
        </div>
    </div>

    <!-- ====================================================
         JAVASCRIPT
         ==================================================== -->
    <script>
        // ====================================================
        // DOM Elements
        // ====================================================
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotContainer = document.getElementById('chatbotContainer');
        const chatbotClose = document.getElementById('chatbotClose');
        const chatbotInput = document.getElementById('chatbotInput');
        const chatbotSend = document.getElementById('chatbotSend');
        const chatbotMessages = document.getElementById('chatbotMessages');
        
        // ====================================================
        // CHATBOT FUNCTIONS
        // ====================================================
        // Toggle chatbot
        chatbotToggle.addEventListener('click', () => {
            chatbotContainer.classList.toggle('active');
            if (chatbotContainer.classList.contains('active')) {
                chatbotInput.focus();
                // Load initial message if first time
                if (chatbotMessages.children.length === 0) {
                    sendChatbotMessage('init');
                }
            }
        });
        
        chatbotClose.addEventListener('click', () => {
            chatbotContainer.classList.remove('active');
        });
        
        // Close chatbot when clicking outside
        document.addEventListener('click', (e) => {
            if (!chatbotContainer.contains(e.target) && !chatbotToggle.contains(e.target)) {
                chatbotContainer.classList.remove('active');
            }
        });
        
        // Add message to chat
        function addMessage(content, isUser = false, type = 'text') {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isUser ? 'user' : 'bot'}`;
            
            const contentDiv = document.createElement('div');
            contentDiv.className = 'message-content';
            
            if (type === 'text') {
                contentDiv.innerHTML = content;
            } else if (type === 'typing') {
                contentDiv.innerHTML = `
                    <div class="typing-indicator">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                `;
            }
            
            messageDiv.appendChild(contentDiv);
            chatbotMessages.appendChild(messageDiv);
            
            // Scroll to bottom
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            
            return messageDiv;
        }
        
        // Add quick replies
        function addQuickReplies(replies) {
            const quickRepliesDiv = document.createElement('div');
            quickRepliesDiv.className = 'quick-replies';
            
            replies.forEach(reply => {
                const button = document.createElement('button');
                button.className = 'quick-reply';
                button.textContent = reply;
                button.addEventListener('click', () => {
                    sendChatbotMessage(reply);
                });
                quickRepliesDiv.appendChild(button);
            });
            
            return quickRepliesDiv;
        }
        
        // Add booking form
        function addBookingForm() {
            const formDiv = document.createElement('div');
            formDiv.className = 'chatbot-form';
            formDiv.innerHTML = `
                <h4 style="margin-bottom: 1rem; color: var(--secondary);">Book Free Consultation</h4>
                <div class="form-field">
                    <label for="bookingName">Full Name *</label>
                    <input type="text" id="bookingName" placeholder="Enter your name">
                </div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="bookingEmail">Email *</label>
                        <input type="email" id="bookingEmail" placeholder="your@email.com">
                    </div>
                    <div class="form-field">
                        <label for="bookingPhone">Phone *</label>
                        <input type="tel" id="bookingPhone" placeholder="+91 98765 43210">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="bookingDate">Preferred Date *</label>
                        <input type="date" id="bookingDate">
                    </div>
                    <div class="form-field">
                        <label for="bookingTime">Preferred Time *</label>
                        <select id="bookingTime">
                            <option value="">Select time</option>
                            <option value="9:00 AM">9:00 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="2:00 PM">2:00 PM</option>
                            <option value="3:00 PM">3:00 PM</option>
                            <option value="4:00 PM">4:00 PM</option>
                        </select>
                    </div>
                </div>
                <div class="form-field">
                    <label for="bookingNotes">Additional Notes</label>
                    <textarea id="bookingNotes" rows="2" placeholder="Any specific requirements..."></textarea>
                </div>
                <button id="submitBooking" class="btn" style="width: 100%; margin-top: 1rem;">Book Appointment</button>
            `;
            
            // Add event listener for booking submission
            formDiv.querySelector('#submitBooking').addEventListener('click', submitBooking);
            
            return formDiv;
        }
        
        // Submit booking
        function submitBooking() {
            const name = document.getElementById('bookingName').value.trim();
            const email = document.getElementById('bookingEmail').value.trim();
            const phone = document.getElementById('bookingPhone').value.trim();
            const date = document.getElementById('bookingDate').value;
            const time = document.getElementById('bookingTime').value;
            const notes = document.getElementById('bookingNotes').value.trim();
            
            if (!name || !email || !phone || !date || !time) {
                alert('Please fill all required fields');
                return;
            }
            
            // Send booking data to server
            const formData = new FormData();
            formData.append('chatbot_action', 'book_appointment');
            formData.append('name', name);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('date', date);
            formData.append('time', time);
            formData.append('notes', notes);
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    addMessage(data.message, false);
                    
                    // Clear form
                    document.getElementById('bookingName').value = '';
                    document.getElementById('bookingEmail').value = '';
                    document.getElementById('bookingPhone').value = '';
                    document.getElementById('bookingDate').value = '';
                    document.getElementById('bookingTime').value = '';
                    document.getElementById('bookingNotes').value = '';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                addMessage('Sorry, there was an error booking your appointment. Please try again.', false);
            });
        }
        
        // Send message to chatbot
        function sendChatbotMessage(message) {
            if (!message.trim()) return;
            
            // Add user message
            addMessage(message, true);
            chatbotInput.value = '';
            
            // Show typing indicator
            const typingMessage = addMessage('', false, 'typing');
            
            // Send to server
            const formData = new FormData();
            formData.append('chatbot_action', message === 'init' ? 'init' : 'send_message');
            formData.append('message', message);
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Remove typing indicator
                typingMessage.remove();
                
                if (data.status === 'success') {
                    // Add bot response
                    const botMessage = addMessage(data.message, false);
                    
                    // Add quick replies if available
                    if (data.quick_replies && data.quick_replies.length > 0) {
                        const quickReplies = addQuickReplies(data.quick_replies);
                        botMessage.appendChild(quickReplies);
                    }
                    
                    // Add booking form if needed
                    if (data.show_forms && data.show_forms.booking) {
                        const bookingForm = addBookingForm();
                        chatbotMessages.appendChild(bookingForm);
                    }
                    
                    // Save user info if provided in response
                    if (data.user_info) {
                        // You can save this to session or use as needed
                        console.log('User info updated:', data.user_info);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                typingMessage.remove();
                addMessage('Sorry, I\'m having trouble connecting. Please try again.', false);
            });
        }
        
        // Send button click
        chatbotSend.addEventListener('click', () => {
            sendChatbotMessage(chatbotInput.value);
        });
        
        // Enter key press
        chatbotInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendChatbotMessage(chatbotInput.value);
            }
        });
        
        // ====================================================
        // SMOOTH SCROLLING
        // ====================================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // ====================================================
        // FORM VALIDATION
        // ====================================================
        const contactForm = document.querySelector('#contact form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.style.borderColor = 'var(--danger)';
                        isValid = false;
                    } else {
                        field.style.borderColor = '';
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
        }
        
        // ====================================================
        // AUTO-HIDE ALERTS
        // ====================================================
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 5000);
        });
        
        // ====================================================
        // INITIALIZE ON LOAD
        // ====================================================
        window.addEventListener('load', () => {
            // Auto-open chatbot after 3 seconds on first visit
            if (!localStorage.getItem('chatbot_visited')) {
                setTimeout(() => {
                    chatbotContainer.classList.add('active');
                    localStorage.setItem('chatbot_visited', 'true');
                }, 3000);
            }
            
            // Set minimum date for booking to today
            const today = new Date().toISOString().split('T')[0];
            if (document.getElementById('bookingDate')) {
                document.getElementById('bookingDate').min = today;
            }
        });
        
        // ====================================================
        // ANIMATIONS ON SCROLL
        // ====================================================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe service cards
        document.querySelectorAll('.service-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
        
        // Observe team cards
        document.querySelectorAll('.team-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
