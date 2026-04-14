<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FAQ;
use App\Models\Category;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $generalCategoryId = Category::where('name', 'General')->first()->id;
        $accountCategoryId = Category::where('name', 'Account Management')->first()->id;
        $technicalCategoryId = Category::where('name', 'Technical Support')->first()->id;
        $billingCategoryId = Category::where('name', 'Billing & Payments')->first()->id;
        $securityCategoryId = Category::where('name', 'Security')->first()->id;

        $faqs = [
            // General FAQs
            [
                'question' => 'What is the FAQ Management System?',
                'answer' => 'The FAQ Management System is a comprehensive platform designed to help organizations create, manage, and organize frequently asked questions. It provides an intuitive interface for both administrators to manage content and users to find answers quickly.',
                'category_id' => $generalCategoryId,
            ],
            [
                'question' => 'How do I navigate the system?',
                'answer' => 'The system features a user-friendly interface with a main navigation menu. You can browse by category, search for specific questions, or use the quick links on the homepage. Admin users have access to additional management features in the dashboard.',
                'category_id' => $generalCategoryId,
            ],
            [
                'question' => 'Can I access the system on mobile devices?',
                'answer' => 'Yes! The FAQ Management System is fully responsive and works seamlessly on desktop, tablet, and mobile devices. The interface automatically adjusts to provide the best viewing experience on any screen size.',
                'category_id' => $generalCategoryId,
            ],
            [
                'question' => 'Is there a search function available?',
                'answer' => 'Absolutely! The system includes a powerful search feature that allows you to find FAQs by keywords, questions, or answers. You can also filter results by category for more targeted searches.',
                'category_id' => $generalCategoryId,
            ],

            // Account Management FAQs
            [
                'question' => 'How do I create an account?',
                'answer' => 'To create an account, click on the "Register" button in the top navigation. Fill in the required information including your email address and password. After registration, you\'ll receive a confirmation email to verify your account.',
                'category_id' => $accountCategoryId,
            ],
            [
                'question' => 'I forgot my password. How can I reset it?',
                'answer' => 'Click on the "Forgot Password" link on the login page. Enter your registered email address, and we\'ll send you a password reset link. Follow the instructions in the email to create a new password.',
                'category_id' => $accountCategoryId,
            ],
            [
                'question' => 'How do I update my profile information?',
                'answer' => 'Log in to your account and navigate to the Profile section. Here you can update your personal information, change your password, and manage your account settings. Don\'t forget to save your changes before leaving the page.',
                'category_id' => $accountCategoryId,
            ],
            [
                'question' => 'Can I delete my account?',
                'answer' => 'Yes, you can delete your account at any time. Go to your Profile settings and select the "Delete Account" option. Please note that this action is permanent and cannot be undone.',
                'category_id' => $accountCategoryId,
            ],

            // Technical Support FAQs
            [
                'question' => 'What browsers are supported?',
                'answer' => 'The FAQ Management System supports all modern browsers including Chrome, Firefox, Safari, and Edge. We recommend keeping your browser updated to the latest version for the best experience and security.',
                'category_id' => $technicalCategoryId,
            ],
            [
                'question' => 'Why is the system running slowly?',
                'answer' => 'Slow performance can be caused by various factors including internet connection speed, browser cache, or high server load. Try clearing your browser cache, checking your internet connection, or accessing the system during off-peak hours.',
                'category_id' => $technicalCategoryId,
            ],
            [
                'question' => 'I\'m seeing an error message. What should I do?',
                'answer' => 'If you encounter an error message, first try refreshing the page. If the error persists, take a screenshot of the error and contact our support team. Include details about what you were doing when the error occurred.',
                'category_id' => $technicalCategoryId,
            ],
            [
                'question' => 'How do I report a bug or issue?',
                'answer' => 'To report a bug, use the contact form or email our support team with a detailed description of the issue, steps to reproduce it, and any error messages you\'ve received. Screenshots are very helpful for debugging.',
                'category_id' => $technicalCategoryId,
            ],

            // Billing & Payments FAQs
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and bank transfers for enterprise accounts. All payments are processed securely through our payment partners.',
                'category_id' => $billingCategoryId,
            ],
            [
                'question' => 'Can I get a refund?',
                'answer' => 'We offer a 30-day money-back guarantee for new subscriptions. If you\'re not satisfied with the service, contact our support team within 30 days of purchase for a full refund.',
                'category_id' => $billingCategoryId,
            ],
            [
                'question' => 'How do I upgrade or downgrade my plan?',
                'answer' => 'You can change your subscription plan at any time from your account settings. When upgrading, you\'ll be charged the difference prorated to your next billing cycle. Downgrades take effect at the next renewal date.',
                'category_id' => $billingCategoryId,
            ],
            [
                'question' => 'Are there any hidden fees?',
                'answer' => 'No, we believe in transparent pricing. The price you see is the price you pay. There are no setup fees, cancellation fees, or hidden charges. All features included in your plan are clearly listed.',
                'category_id' => $billingCategoryId,
            ],

            // Security FAQs
            [
                'question' => 'How is my data protected?',
                'answer' => 'We use industry-standard encryption (SSL/TLS) to protect all data transmissions. Your personal information is stored securely in our databases with multiple layers of security including firewalls, intrusion detection, and regular security audits.',
                'category_id' => $securityCategoryId,
            ],
            [
                'question' => 'Is two-factor authentication available?',
                'answer' => 'Yes, we strongly recommend enabling two-factor authentication (2FA) for added security. You can set up 2FA in your account settings using an authenticator app like Google Authenticator or Authy.',
                'category_id' => $securityCategoryId,
            ],
            [
                'question' => 'How often do you perform security updates?',
                'answer' => 'We perform regular security updates and patches as soon as they become available. Critical security updates are applied immediately, while general updates are scheduled during maintenance windows to minimize disruption.',
                'category_id' => $securityCategoryId,
            ],
            [
                'question' => 'What should I do if I suspect unauthorized access to my account?',
                'answer' => 'If you suspect unauthorized access, immediately change your password and enable two-factor authentication. Review your account activity for any suspicious actions and contact our security team right away.',
                'category_id' => $securityCategoryId,
            ],
        ];

        foreach ($faqs as $faq) {
            FAQ::create($faq);
        }
    }
}
