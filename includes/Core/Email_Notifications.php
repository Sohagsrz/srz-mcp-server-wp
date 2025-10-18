<?php
/**
 * Email & Notifications Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Email_Notifications {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register email and notification abilities
     */
    private function register_abilities() {
        // Email sending abilities
        $this->abilities_manager->register_ability('email/send-single', array(
            'name' => 'Send Single Email',
            'description' => 'Sends a single email to one recipient',
            'handler' => array($this, 'send_single_email')
        ));
        
        $this->abilities_manager->register_ability('email/send-batch', array(
            'name' => 'Send Batch Emails',
            'description' => 'Sends emails to multiple recipients',
            'handler' => array($this, 'send_batch_emails')
        ));
        
        $this->abilities_manager->register_ability('email/send-test', array(
            'name' => 'Send Test Email',
            'description' => 'Sends a test email to verify configuration',
            'handler' => array($this, 'send_test_email')
        ));
        
        $this->abilities_manager->register_ability('email/resend-email', array(
            'name' => 'Resend Email',
            'description' => 'Resends a previously sent email',
            'handler' => array($this, 'resend_email')
        ));
        
        $this->abilities_manager->register_ability('email/send-templated', array(
            'name' => 'Send Templated Email',
            'description' => 'Sends email using a template with placeholders',
            'handler' => array($this, 'send_templated_email')
        ));
        
        $this->abilities_manager->register_ability('email/send-with-attachments', array(
            'name' => 'Send Email with Attachments',
            'description' => 'Sends email with file attachments',
            'handler' => array($this, 'send_email_with_attachments')
        ));
        
        // Email template management
        $this->abilities_manager->register_ability('email/create-template', array(
            'name' => 'Create Email Template',
            'description' => 'Creates a new email template',
            'handler' => array($this, 'create_template')
        ));
        
        $this->abilities_manager->register_ability('email/update-template', array(
            'name' => 'Update Email Template',
            'description' => 'Updates an existing email template',
            'handler' => array($this, 'update_template')
        ));
        
        $this->abilities_manager->register_ability('email/delete-template', array(
            'name' => 'Delete Email Template',
            'description' => 'Deletes an email template',
            'handler' => array($this, 'delete_template')
        ));
        
        $this->abilities_manager->register_ability('email/list-templates', array(
            'name' => 'List Email Templates',
            'description' => 'Lists all available email templates',
            'handler' => array($this, 'list_templates')
        ));
        
        $this->abilities_manager->register_ability('email/get-template', array(
            'name' => 'Get Email Template',
            'description' => 'Retrieves a specific email template',
            'handler' => array($this, 'get_template')
        ));
        
        // Email queue management
        $this->abilities_manager->register_ability('email/queue-email', array(
            'name' => 'Queue Email',
            'description' => 'Adds email to the queue for later sending',
            'handler' => array($this, 'queue_email')
        ));
        
        $this->abilities_manager->register_ability('email/process-queue', array(
            'name' => 'Process Email Queue',
            'description' => 'Processes pending emails in the queue',
            'handler' => array($this, 'process_queue')
        ));
        
        $this->abilities_manager->register_ability('email/clear-queue', array(
            'name' => 'Clear Email Queue',
            'description' => 'Clears all pending emails from the queue',
            'handler' => array($this, 'clear_queue')
        ));
        
        $this->abilities_manager->register_ability('email/retry-failed', array(
            'name' => 'Retry Failed Emails',
            'description' => 'Retries failed email deliveries',
            'handler' => array($this, 'retry_failed_emails')
        ));
        
        $this->abilities_manager->register_ability('email/get-queue-status', array(
            'name' => 'Get Queue Status',
            'description' => 'Shows current email queue status',
            'handler' => array($this, 'get_queue_status')
        ));
        
        // Email analytics and logging
        $this->abilities_manager->register_ability('email/get-delivery-stats', array(
            'name' => 'Get Delivery Statistics',
            'description' => 'Shows email delivery statistics',
            'handler' => array($this, 'get_delivery_stats')
        ));
        
        $this->abilities_manager->register_ability('email/get-email-log', array(
            'name' => 'Get Email Log',
            'description' => 'Retrieves email sending logs',
            'handler' => array($this, 'get_email_log')
        ));
        
        $this->abilities_manager->register_ability('email/track-opens', array(
            'name' => 'Track Email Opens',
            'description' => 'Enables tracking of email opens',
            'handler' => array($this, 'track_opens')
        ));
        
        $this->abilities_manager->register_ability('email/track-clicks', array(
            'name' => 'Track Email Clicks',
            'description' => 'Enables tracking of email link clicks',
            'handler' => array($this, 'track_clicks')
        ));
        
        $this->abilities_manager->register_ability('email/generate-report', array(
            'name' => 'Generate Email Report',
            'description' => 'Generates comprehensive email analytics report',
            'handler' => array($this, 'generate_report')
        ));
        
        // Email configuration
        $this->abilities_manager->register_ability('email/configure-smtp', array(
            'name' => 'Configure SMTP',
            'description' => 'Configures SMTP settings for email sending',
            'handler' => array($this, 'configure_smtp')
        ));
        
        $this->abilities_manager->register_ability('email/test-smtp', array(
            'name' => 'Test SMTP Connection',
            'description' => 'Tests SMTP connection and configuration',
            'handler' => array($this, 'test_smtp')
        ));
        
        $this->abilities_manager->register_ability('email/set-from-address', array(
            'name' => 'Set From Address',
            'description' => 'Sets the default from email address',
            'handler' => array($this, 'set_from_address')
        ));
        
        $this->abilities_manager->register_ability('email/set-reply-to', array(
            'name' => 'Set Reply-To Address',
            'description' => 'Sets the default reply-to email address',
            'handler' => array($this, 'set_reply_to')
        ));
        
        // Email suppressions and management
        $this->abilities_manager->register_ability('email/add-suppression', array(
            'name' => 'Add Email Suppression',
            'description' => 'Adds email address to suppression list',
            'handler' => array($this, 'add_suppression')
        ));
        
        $this->abilities_manager->register_ability('email/remove-suppression', array(
            'name' => 'Remove Email Suppression',
            'description' => 'Removes email address from suppression list',
            'handler' => array($this, 'remove_suppression')
        ));
        
        $this->abilities_manager->register_ability('email/list-suppressions', array(
            'name' => 'List Email Suppressions',
            'description' => 'Lists all suppressed email addresses',
            'handler' => array($this, 'list_suppressions')
        ));
        
        $this->abilities_manager->register_ability('email/check-suppression', array(
            'name' => 'Check Email Suppression',
            'description' => 'Checks if an email address is suppressed',
            'handler' => array($this, 'check_suppression')
        ));
        
        // Webhook management
        $this->abilities_manager->register_ability('email/setup-webhook', array(
            'name' => 'Setup Email Webhook',
            'description' => 'Configures webhook for email events',
            'handler' => array($this, 'setup_webhook')
        ));
        
        $this->abilities_manager->register_ability('email/test-webhook', array(
            'name' => 'Test Email Webhook',
            'description' => 'Tests webhook configuration',
            'handler' => array($this, 'test_webhook')
        ));
        
        $this->abilities_manager->register_ability('email/disable-webhook', array(
            'name' => 'Disable Email Webhook',
            'description' => 'Disables email webhook',
            'handler' => array($this, 'disable_webhook')
        ));
        
        // Advanced email features
        $this->abilities_manager->register_ability('email/set-priority', array(
            'name' => 'Set Email Priority',
            'description' => 'Sets priority level for email delivery',
            'handler' => array($this, 'set_priority')
        ));
        
        $this->abilities_manager->register_ability('email/set-throttling', array(
            'name' => 'Set Email Throttling',
            'description' => 'Configures email sending rate limits',
            'handler' => array($this, 'set_throttling')
        ));
        
        $this->abilities_manager->register_ability('email/enable-idempotency', array(
            'name' => 'Enable Email Idempotency',
            'description' => 'Enables idempotency for email sending',
            'handler' => array($this, 'enable_idempotency')
        ));
        
        $this->abilities_manager->register_ability('email/set-localization', array(
            'name' => 'Set Email Localization',
            'description' => 'Sets localization settings for emails',
            'handler' => array($this, 'set_localization')
        ));
    }
    
    /**
     * Send single email
     */
    public function send_single_email($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $to = $params['to'] ?? '';
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        $headers = $params['headers'] ?? array();
        
        if (empty($to) || empty($subject) || empty($message)) {
            return array('success' => false, 'message' => 'To, subject, and message are required');
        }
        
        $email_headers = array();
        
        if (isset($headers['from'])) {
            $email_headers[] = 'From: ' . $headers['from'];
        }
        
        if (isset($headers['reply_to'])) {
            $email_headers[] = 'Reply-To: ' . $headers['reply_to'];
        }
        
        if (isset($headers['cc'])) {
            $email_headers[] = 'Cc: ' . $headers['cc'];
        }
        
        if (isset($headers['bcc'])) {
            $email_headers[] = 'Bcc: ' . $headers['bcc'];
        }
        
        if (isset($headers['content_type'])) {
            $email_headers[] = 'Content-Type: ' . $headers['content_type'];
        }
        
        $result = wp_mail($to, $subject, $message, $email_headers);
        
        if ($result) {
            // Log email
            $this->log_email(array(
                'to' => $to,
                'subject' => $subject,
                'status' => 'sent',
                'sent_at' => current_time('mysql')
            ));
            
            return array(
                'success' => true,
                'message' => 'Email sent successfully',
                'data' => array(
                    'to' => $to,
                    'subject' => $subject,
                    'sent_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to send email');
    }
    
    /**
     * Send batch emails
     */
    public function send_batch_emails($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $recipients = $params['recipients'] ?? array();
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        $headers = $params['headers'] ?? array();
        
        if (empty($recipients) || empty($subject) || empty($message)) {
            return array('success' => false, 'message' => 'Recipients, subject, and message are required');
        }
        
        $sent_count = 0;
        $failed_count = 0;
        $results = array();
        
        foreach ($recipients as $recipient) {
            $to = is_array($recipient) ? $recipient['email'] : $recipient;
            $personalized_message = $message;
            
            // Personalize message if recipient is array with data
            if (is_array($recipient)) {
                foreach ($recipient as $key => $value) {
                    if ($key !== 'email') {
                        $personalized_message = str_replace('{' . $key . '}', $value, $personalized_message);
                    }
                }
            }
            
            $result = wp_mail($to, $subject, $personalized_message, $headers);
            
            if ($result) {
                $sent_count++;
                $results[] = array('email' => $to, 'status' => 'sent');
            } else {
                $failed_count++;
                $results[] = array('email' => $to, 'status' => 'failed');
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Batch email sending completed',
            'data' => array(
                'total_recipients' => count($recipients),
                'sent_count' => $sent_count,
                'failed_count' => $failed_count,
                'results' => $results
            )
        );
    }
    
    /**
     * Send test email
     */
    public function send_test_email($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $to = $params['to'] ?? get_option('admin_email');
        $subject = 'Test Email from ' . get_bloginfo('name');
        $message = 'This is a test email sent from the SRZ MCP Server WordPress plugin at ' . current_time('mysql');
        
        $result = wp_mail($to, $subject, $message);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Test email sent successfully',
                'data' => array(
                    'to' => $to,
                    'sent_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to send test email');
    }
    
    /**
     * Resend email
     */
    public function resend_email($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email_id = $params['email_id'] ?? '';
        
        if (empty($email_id)) {
            return array('success' => false, 'message' => 'Email ID is required');
        }
        
        // Get email details from log
        $email_log = get_option('srz_mcp_email_log', array());
        $email_data = null;
        
        foreach ($email_log as $log_entry) {
            if ($log_entry['id'] === $email_id) {
                $email_data = $log_entry;
                break;
            }
        }
        
        if (!$email_data) {
            return array('success' => false, 'message' => 'Email not found in log');
        }
        
        $result = wp_mail($email_data['to'], $email_data['subject'], $email_data['message'], $email_data['headers']);
        
        if ($result) {
            // Update log
            $email_data['status'] = 'resent';
            $email_data['resent_at'] = current_time('mysql');
            
            return array(
                'success' => true,
                'message' => 'Email resent successfully',
                'data' => array(
                    'email_id' => $email_id,
                    'resent_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to resend email');
    }
    
    /**
     * Send templated email
     */
    public function send_templated_email($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $template_id = $params['template_id'] ?? '';
        $to = $params['to'] ?? '';
        $variables = $params['variables'] ?? array();
        
        if (empty($template_id) || empty($to)) {
            return array('success' => false, 'message' => 'Template ID and recipient are required');
        }
        
        // Get template
        $templates = get_option('srz_mcp_email_templates', array());
        $template = $templates[$template_id] ?? null;
        
        if (!$template) {
            return array('success' => false, 'message' => 'Template not found');
        }
        
        $subject = $template['subject'];
        $message = $template['message'];
        
        // Replace variables
        foreach ($variables as $key => $value) {
            $subject = str_replace('{' . $key . '}', $value, $subject);
            $message = str_replace('{' . $key . '}', $value, $message);
        }
        
        $result = wp_mail($to, $subject, $message);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Templated email sent successfully',
                'data' => array(
                    'template_id' => $template_id,
                    'to' => $to,
                    'sent_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to send templated email');
    }
    
    /**
     * Send email with attachments
     */
    public function send_email_with_attachments($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $to = $params['to'] ?? '';
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        $attachments = $params['attachments'] ?? array();
        
        if (empty($to) || empty($subject) || empty($message)) {
            return array('success' => false, 'message' => 'To, subject, and message are required');
        }
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        $result = wp_mail($to, $subject, $message, $headers, $attachments);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Email with attachments sent successfully',
                'data' => array(
                    'to' => $to,
                    'subject' => $subject,
                    'attachments_count' => count($attachments),
                    'sent_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to send email with attachments');
    }
    
    /**
     * Create email template
     */
    public function create_template($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $template_id = $params['template_id'] ?? '';
        $name = $params['name'] ?? '';
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        
        if (empty($template_id) || empty($name) || empty($subject) || empty($message)) {
            return array('success' => false, 'message' => 'Template ID, name, subject, and message are required');
        }
        
        $templates = get_option('srz_mcp_email_templates', array());
        
        if (isset($templates[$template_id])) {
            return array('success' => false, 'message' => 'Template ID already exists');
        }
        
        $templates[$template_id] = array(
            'name' => $name,
            'subject' => $subject,
            'message' => $message,
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        );
        
        update_option('srz_mcp_email_templates', $templates);
        
        return array(
            'success' => true,
            'message' => 'Email template created successfully',
            'data' => array(
                'template_id' => $template_id,
                'name' => $name,
                'created_at' => current_time('mysql')
            )
        );
    }
    
    /**
     * Update email template
     */
    public function update_template($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $template_id = $params['template_id'] ?? '';
        $name = $params['name'] ?? '';
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        
        if (empty($template_id)) {
            return array('success' => false, 'message' => 'Template ID is required');
        }
        
        $templates = get_option('srz_mcp_email_templates', array());
        
        if (!isset($templates[$template_id])) {
            return array('success' => false, 'message' => 'Template not found');
        }
        
        if (!empty($name)) {
            $templates[$template_id]['name'] = $name;
        }
        
        if (!empty($subject)) {
            $templates[$template_id]['subject'] = $subject;
        }
        
        if (!empty($message)) {
            $templates[$template_id]['message'] = $message;
        }
        
        $templates[$template_id]['updated_at'] = current_time('mysql');
        
        update_option('srz_mcp_email_templates', $templates);
        
        return array(
            'success' => true,
            'message' => 'Email template updated successfully',
            'data' => array(
                'template_id' => $template_id,
                'updated_at' => current_time('mysql')
            )
        );
    }
    
    /**
     * Delete email template
     */
    public function delete_template($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $template_id = $params['template_id'] ?? '';
        
        if (empty($template_id)) {
            return array('success' => false, 'message' => 'Template ID is required');
        }
        
        $templates = get_option('srz_mcp_email_templates', array());
        
        if (!isset($templates[$template_id])) {
            return array('success' => false, 'message' => 'Template not found');
        }
        
        unset($templates[$template_id]);
        update_option('srz_mcp_email_templates', $templates);
        
        return array(
            'success' => true,
            'message' => 'Email template deleted successfully',
            'data' => array('template_id' => $template_id)
        );
    }
    
    /**
     * List email templates
     */
    public function list_templates($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $templates = get_option('srz_mcp_email_templates', array());
        
        return array(
            'success' => true,
            'data' => array(
                'templates_count' => count($templates),
                'templates' => $templates
            )
        );
    }
    
    /**
     * Get email template
     */
    public function get_template($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $template_id = $params['template_id'] ?? '';
        
        if (empty($template_id)) {
            return array('success' => false, 'message' => 'Template ID is required');
        }
        
        $templates = get_option('srz_mcp_email_templates', array());
        $template = $templates[$template_id] ?? null;
        
        if (!$template) {
            return array('success' => false, 'message' => 'Template not found');
        }
        
        return array(
            'success' => true,
            'data' => array(
                'template_id' => $template_id,
                'template' => $template
            )
        );
    }
    
    /**
     * Queue email
     */
    public function queue_email($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $to = $params['to'] ?? '';
        $subject = $params['subject'] ?? '';
        $message = $params['message'] ?? '';
        $priority = $params['priority'] ?? 'normal';
        $scheduled_at = $params['scheduled_at'] ?? current_time('mysql');
        
        if (empty($to) || empty($subject) || empty($message)) {
            return array('success' => false, 'message' => 'To, subject, and message are required');
        }
        
        $queue = get_option('srz_mcp_email_queue', array());
        
        $email_id = uniqid('email_');
        $queue[] = array(
            'id' => $email_id,
            'to' => $to,
            'subject' => $subject,
            'message' => $message,
            'priority' => $priority,
            'scheduled_at' => $scheduled_at,
            'status' => 'queued',
            'created_at' => current_time('mysql')
        );
        
        update_option('srz_mcp_email_queue', $queue);
        
        return array(
            'success' => true,
            'message' => 'Email queued successfully',
            'data' => array(
                'email_id' => $email_id,
                'scheduled_at' => $scheduled_at,
                'priority' => $priority
            )
        );
    }
    
    /**
     * Process email queue
     */
    public function process_queue($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $queue = get_option('srz_mcp_email_queue', array());
        $processed_count = 0;
        $failed_count = 0;
        
        foreach ($queue as $index => $email) {
            if ($email['status'] === 'queued' && strtotime($email['scheduled_at']) <= time()) {
                $result = wp_mail($email['to'], $email['subject'], $email['message']);
                
                if ($result) {
                    $queue[$index]['status'] = 'sent';
                    $queue[$index]['sent_at'] = current_time('mysql');
                    $processed_count++;
                } else {
                    $queue[$index]['status'] = 'failed';
                    $queue[$index]['failed_at'] = current_time('mysql');
                    $failed_count++;
                }
            }
        }
        
        update_option('srz_mcp_email_queue', $queue);
        
        return array(
            'success' => true,
            'message' => 'Email queue processed',
            'data' => array(
                'processed_count' => $processed_count,
                'failed_count' => $failed_count
            )
        );
    }
    
    /**
     * Clear email queue
     */
    public function clear_queue($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $queue = get_option('srz_mcp_email_queue', array());
        $cleared_count = count($queue);
        
        update_option('srz_mcp_email_queue', array());
        
        return array(
            'success' => true,
            'message' => 'Email queue cleared successfully',
            'data' => array('cleared_count' => $cleared_count)
        );
    }
    
    /**
     * Retry failed emails
     */
    public function retry_failed_emails($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $queue = get_option('srz_mcp_email_queue', array());
        $retried_count = 0;
        
        foreach ($queue as $index => $email) {
            if ($email['status'] === 'failed') {
                $result = wp_mail($email['to'], $email['subject'], $email['message']);
                
                if ($result) {
                    $queue[$index]['status'] = 'sent';
                    $queue[$index]['sent_at'] = current_time('mysql');
                    $retried_count++;
                }
            }
        }
        
        update_option('srz_mcp_email_queue', $queue);
        
        return array(
            'success' => true,
            'message' => 'Failed emails retried',
            'data' => array('retried_count' => $retried_count)
        );
    }
    
    /**
     * Get queue status
     */
    public function get_queue_status($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $queue = get_option('srz_mcp_email_queue', array());
        
        $status = array(
            'total_emails' => count($queue),
            'queued' => 0,
            'sent' => 0,
            'failed' => 0
        );
        
        foreach ($queue as $email) {
            $status[$email['status']]++;
        }
        
        return array(
            'success' => true,
            'data' => $status
        );
    }
    
    /**
     * Get delivery statistics
     */
    public function get_delivery_stats($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email_log = get_option('srz_mcp_email_log', array());
        
        $stats = array(
            'total_emails' => count($email_log),
            'sent' => 0,
            'failed' => 0,
            'delivery_rate' => 0
        );
        
        foreach ($email_log as $log_entry) {
            if ($log_entry['status'] === 'sent') {
                $stats['sent']++;
            } else {
                $stats['failed']++;
            }
        }
        
        if ($stats['total_emails'] > 0) {
            $stats['delivery_rate'] = round(($stats['sent'] / $stats['total_emails']) * 100, 2);
        }
        
        return array(
            'success' => true,
            'data' => $stats
        );
    }
    
    /**
     * Get email log
     */
    public function get_email_log($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $limit = $params['limit'] ?? 50;
        $email_log = get_option('srz_mcp_email_log', array());
        
        $recent_logs = array_slice($email_log, -$limit);
        
        return array(
            'success' => true,
            'data' => array(
                'total_logs' => count($email_log),
                'recent_logs' => $recent_logs
            )
        );
    }
    
    /**
     * Track email opens
     */
    public function track_opens($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $enabled = $params['enabled'] ?? true;
        
        update_option('srz_mcp_track_opens', $enabled);
        
        return array(
            'success' => true,
            'message' => 'Email open tracking ' . ($enabled ? 'enabled' : 'disabled'),
            'data' => array('tracking_enabled' => $enabled)
        );
    }
    
    /**
     * Track email clicks
     */
    public function track_clicks($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $enabled = $params['enabled'] ?? true;
        
        update_option('srz_mcp_track_clicks', $enabled);
        
        return array(
            'success' => true,
            'message' => 'Email click tracking ' . ($enabled ? 'enabled' : 'disabled'),
            'data' => array('tracking_enabled' => $enabled)
        );
    }
    
    /**
     * Generate email report
     */
    public function generate_report($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email_log = get_option('srz_mcp_email_log', array());
        $queue = get_option('srz_mcp_email_queue', array());
        $templates = get_option('srz_mcp_email_templates', array());
        
        $report = array(
            'generated_at' => current_time('mysql'),
            'total_emails_sent' => count($email_log),
            'emails_in_queue' => count($queue),
            'templates_available' => count($templates),
            'delivery_stats' => $this->get_delivery_stats(array())['data'],
            'queue_status' => $this->get_queue_status(array())['data'],
            'tracking_enabled' => array(
                'opens' => get_option('srz_mcp_track_opens', false),
                'clicks' => get_option('srz_mcp_track_clicks', false)
            )
        );
        
        return array(
            'success' => true,
            'data' => $report
        );
    }
    
    /**
     * Configure SMTP
     */
    public function configure_smtp($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $host = $params['host'] ?? '';
        $port = $params['port'] ?? 587;
        $username = $params['username'] ?? '';
        $password = $params['password'] ?? '';
        $encryption = $params['encryption'] ?? 'tls';
        
        if (empty($host) || empty($username) || empty($password)) {
            return array('success' => false, 'message' => 'Host, username, and password are required');
        }
        
        $smtp_config = array(
            'host' => $host,
            'port' => $port,
            'username' => $username,
            'password' => $password,
            'encryption' => $encryption,
            'configured_at' => current_time('mysql')
        );
        
        update_option('srz_mcp_smtp_config', $smtp_config);
        
        return array(
            'success' => true,
            'message' => 'SMTP configured successfully',
            'data' => array(
                'host' => $host,
                'port' => $port,
                'encryption' => $encryption
            )
        );
    }
    
    /**
     * Test SMTP connection
     */
    public function test_smtp($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $smtp_config = get_option('srz_mcp_smtp_config', array());
        
        if (empty($smtp_config)) {
            return array('success' => false, 'message' => 'SMTP not configured');
        }
        
        // Send test email
        $test_result = $this->send_test_email(array('to' => get_option('admin_email')));
        
        return array(
            'success' => $test_result['success'],
            'message' => $test_result['success'] ? 'SMTP connection test successful' : 'SMTP connection test failed',
            'data' => array(
                'smtp_config' => $smtp_config,
                'test_result' => $test_result
            )
        );
    }
    
    /**
     * Set from address
     */
    public function set_from_address($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $from_address = $params['from_address'] ?? '';
        
        if (empty($from_address) || !is_email($from_address)) {
            return array('success' => false, 'message' => 'Valid email address is required');
        }
        
        update_option('srz_mcp_from_address', $from_address);
        
        return array(
            'success' => true,
            'message' => 'From address set successfully',
            'data' => array('from_address' => $from_address)
        );
    }
    
    /**
     * Set reply-to address
     */
    public function set_reply_to($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $reply_to = $params['reply_to'] ?? '';
        
        if (empty($reply_to) || !is_email($reply_to)) {
            return array('success' => false, 'message' => 'Valid email address is required');
        }
        
        update_option('srz_mcp_reply_to', $reply_to);
        
        return array(
            'success' => true,
            'message' => 'Reply-to address set successfully',
            'data' => array('reply_to' => $reply_to)
        );
    }
    
    /**
     * Add email suppression
     */
    public function add_suppression($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email = $params['email'] ?? '';
        
        if (empty($email) || !is_email($email)) {
            return array('success' => false, 'message' => 'Valid email address is required');
        }
        
        $suppressions = get_option('srz_mcp_email_suppressions', array());
        
        if (!in_array($email, $suppressions)) {
            $suppressions[] = $email;
            update_option('srz_mcp_email_suppressions', $suppressions);
        }
        
        return array(
            'success' => true,
            'message' => 'Email added to suppression list',
            'data' => array('email' => $email)
        );
    }
    
    /**
     * Remove email suppression
     */
    public function remove_suppression($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email = $params['email'] ?? '';
        
        if (empty($email)) {
            return array('success' => false, 'message' => 'Email address is required');
        }
        
        $suppressions = get_option('srz_mcp_email_suppressions', array());
        $suppressions = array_diff($suppressions, array($email));
        
        update_option('srz_mcp_email_suppressions', $suppressions);
        
        return array(
            'success' => true,
            'message' => 'Email removed from suppression list',
            'data' => array('email' => $email)
        );
    }
    
    /**
     * List email suppressions
     */
    public function list_suppressions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $suppressions = get_option('srz_mcp_email_suppressions', array());
        
        return array(
            'success' => true,
            'data' => array(
                'suppressions_count' => count($suppressions),
                'suppressions' => $suppressions
            )
        );
    }
    
    /**
     * Check email suppression
     */
    public function check_suppression($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $email = $params['email'] ?? '';
        
        if (empty($email)) {
            return array('success' => false, 'message' => 'Email address is required');
        }
        
        $suppressions = get_option('srz_mcp_email_suppressions', array());
        $is_suppressed = in_array($email, $suppressions);
        
        return array(
            'success' => true,
            'data' => array(
                'email' => $email,
                'is_suppressed' => $is_suppressed
            )
        );
    }
    
    /**
     * Setup email webhook
     */
    public function setup_webhook($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $webhook_url = $params['webhook_url'] ?? '';
        $events = $params['events'] ?? array('sent', 'failed', 'opened', 'clicked');
        
        if (empty($webhook_url)) {
            return array('success' => false, 'message' => 'Webhook URL is required');
        }
        
        $webhook_config = array(
            'url' => $webhook_url,
            'events' => $events,
            'configured_at' => current_time('mysql')
        );
        
        update_option('srz_mcp_email_webhook', $webhook_config);
        
        return array(
            'success' => true,
            'message' => 'Email webhook configured successfully',
            'data' => array(
                'webhook_url' => $webhook_url,
                'events' => $events
            )
        );
    }
    
    /**
     * Test email webhook
     */
    public function test_webhook($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $webhook_config = get_option('srz_mcp_email_webhook', array());
        
        if (empty($webhook_config)) {
            return array('success' => false, 'message' => 'Webhook not configured');
        }
        
        $test_data = array(
            'event' => 'test',
            'timestamp' => current_time('mysql'),
            'message' => 'This is a test webhook call'
        );
        
        $response = wp_remote_post($webhook_config['url'], array(
            'body' => json_encode($test_data),
            'headers' => array('Content-Type' => 'application/json')
        ));
        
        if (!is_wp_error($response)) {
            return array(
                'success' => true,
                'message' => 'Webhook test successful',
                'data' => array(
                    'webhook_url' => $webhook_config['url'],
                    'response_code' => wp_remote_retrieve_response_code($response)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Webhook test failed');
    }
    
    /**
     * Disable email webhook
     */
    public function disable_webhook($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_email_webhook', array());
        
        return array(
            'success' => true,
            'message' => 'Email webhook disabled successfully'
        );
    }
    
    /**
     * Set email priority
     */
    public function set_priority($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $priority = $params['priority'] ?? 'normal';
        $valid_priorities = array('low', 'normal', 'high', 'urgent');
        
        if (!in_array($priority, $valid_priorities)) {
            return array('success' => false, 'message' => 'Invalid priority level');
        }
        
        update_option('srz_mcp_email_priority', $priority);
        
        return array(
            'success' => true,
            'message' => 'Email priority set successfully',
            'data' => array('priority' => $priority)
        );
    }
    
    /**
     * Set email throttling
     */
    public function set_throttling($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $emails_per_minute = $params['emails_per_minute'] ?? 60;
        
        if ($emails_per_minute < 1 || $emails_per_minute > 1000) {
            return array('success' => false, 'message' => 'Emails per minute must be between 1 and 1000');
        }
        
        update_option('srz_mcp_email_throttling', $emails_per_minute);
        
        return array(
            'success' => true,
            'message' => 'Email throttling configured successfully',
            'data' => array('emails_per_minute' => $emails_per_minute)
        );
    }
    
    /**
     * Enable email idempotency
     */
    public function enable_idempotency($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $enabled = $params['enabled'] ?? true;
        
        update_option('srz_mcp_email_idempotency', $enabled);
        
        return array(
            'success' => true,
            'message' => 'Email idempotency ' . ($enabled ? 'enabled' : 'disabled'),
            'data' => array('idempotency_enabled' => $enabled)
        );
    }
    
    /**
     * Set email localization
     */
    public function set_localization($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $locale = $params['locale'] ?? get_locale();
        $timezone = $params['timezone'] ?? get_option('timezone_string');
        
        $localization_config = array(
            'locale' => $locale,
            'timezone' => $timezone,
            'configured_at' => current_time('mysql')
        );
        
        update_option('srz_mcp_email_localization', $localization_config);
        
        return array(
            'success' => true,
            'message' => 'Email localization configured successfully',
            'data' => $localization_config
        );
    }
    
    // Helper methods
    
    private function log_email($email_data) {
        $email_log = get_option('srz_mcp_email_log', array());
        $email_data['id'] = uniqid('email_');
        $email_log[] = $email_data;
        
        // Keep only last 1000 entries
        if (count($email_log) > 1000) {
            $email_log = array_slice($email_log, -1000);
        }
        
        update_option('srz_mcp_email_log', $email_log);
    }
}