<?php

namespace Database\Seeders;

use App\Models\DynamicPage;
use Illuminate\Database\Seeder;

class DynamicPageSeeder extends Seeder
{
    public function run(): void
    {
        // order matters: the policy nav on the front page lists pages by id
        $pages = [
            'privacy-policy' => [
                'heading' => 'Privacy Policy',
                'short'   => 'Learn how [[site_name]] collects, uses and protects your personal information.',
                'content' => $this->privacy(),
            ],
            'terms-conditions' => [
                'heading' => 'Terms & Conditions',
                'short'   => 'Please read these terms carefully before using our website or placing an order.',
                'content' => $this->terms(),
            ],
            'shipping-policy' => [
                'heading' => 'Shipping Policy',
                'short'   => 'Everything you need to know about dispatch, delivery timelines and tracking.',
                'content' => $this->shipping(),
            ],
            'returns-exchange' => [
                'heading' => 'Returns & Exchange',
                'short'   => 'Simple steps if something is not right with your order.',
                'content' => $this->returns(),
            ],
            'refund-cancellation-policy' => [
                'heading' => 'Refund & Cancellation',
                'short'   => 'How cancellations and refunds work at [[site_name]].',
                'content' => $this->refund(),
            ],
        ];

        foreach ($pages as $slug => $p) {
            DynamicPage::updateOrCreate(
                ['slug' => $slug],
                [
                    'heading'           => $p['heading'],
                    'short_description' => $p['short'],
                    'content'           => $p['content'],
                    'meta_title'        => $p['heading'],
                    'meta_description'  => $p['short'],
                    'status'            => true,
                ]
            );
        }
    }

    /** shared "contact" block, placeholders are filled from Settings */
    private function contact(string $lead): string
    {
        return <<<HTML
<h2>Contact Us</h2>
<p>{$lead}</p>
<ul>
  <li><strong>Email:</strong> <a href="mailto:[[email]]">[[email]]</a></li>
  <li><strong>Phone:</strong> <a href="tel:[[phone]]">[[phone]]</a></li>
  <li><strong>Address:</strong> [[address]]</li>
</ul>
HTML;
    }

    private function privacy(): string
    {
        return <<<'HTML'
<h2>Introduction</h2>
<p>At [[site_name]], we respect your privacy and are committed to protecting your personal information. This Privacy Policy explains what data we collect, how we use it and the choices you have when you visit our website or shop with us for home &amp; living products, handcrafted decor and jewellery.</p>

<h2>Information We Collect</h2>
<h3>Information You Provide</h3>
<p>We collect information that you give us directly, such as:</p>
<ul>
  <li>Your name, email address and phone number</li>
  <li>Billing and delivery addresses, including addresses for gifts</li>
  <li>Order details, wishlist items and product reviews</li>
  <li>Messages you send us through forms, email, call or WhatsApp</li>
  <li>Your email address when you join our newsletter</li>
</ul>

<h3>Information Collected Automatically</h3>
<p>When you visit our website, we may automatically collect your IP address, browser type, device information, pages viewed and the time you spent on our website.</p>

<h3>Payment Information</h3>
<p>Payments are processed by secure third-party payment gateways. We do not store your full card number, CVV or UPI PIN on our servers.</p>

<h2>How We Use Your Information</h2>
<p>We use your information to:</p>
<ul>
  <li>Process, pack and deliver your orders.</li>
  <li>Send order confirmations, shipping updates, invoices and support replies.</li>
  <li>Manage your account, wishlist, bag and saved addresses.</li>
  <li>Apply coupon codes and special offers to your order.</li>
  <li>Share new arrivals, festive collections and offers, where you have agreed to receive them.</li>
  <li>Improve our website, products and customer service.</li>
  <li>Prevent fraud and keep our website secure.</li>
</ul>

<h2>Cookies</h2>
<p>We use cookies and similar technologies to remember your preferences, keep items in your bag, save your recently viewed products and understand how visitors use our website. You can disable cookies in your browser settings, but some parts of the website may not work properly.</p>

<h2>Sharing Your Information</h2>
<p>We do not sell your personal information. We share it only with trusted partners who help us run our business, such as:</p>
<ul>
  <li>Courier and logistics partners, to deliver your order</li>
  <li>Payment gateways, to process your payment</li>
  <li>Analytics and marketing tools, to improve our services</li>
  <li>Authorities, where required by law</li>
</ul>

<h2>Data Security</h2>
<p>We use reasonable technical and organisational measures to protect your information from unauthorised access, loss or misuse. However, no method of transmission over the internet is completely secure, so we cannot guarantee absolute security.</p>

<h2>Data Retention</h2>
<p>We keep your information only for as long as needed to fulfil your orders, meet legal and accounting requirements and resolve disputes.</p>

<h2>Your Rights</h2>
<p>You may at any time:</p>
<ul>
  <li>Ask to view or update the personal data we hold about you.</li>
  <li>Ask us to delete your account and personal data.</li>
  <li>Unsubscribe from marketing emails and messages using the link in any email.</li>
</ul>

<h2>Children's Privacy</h2>
<p>Our website is not meant for children under 18, and we do not knowingly collect personal information from them.</p>

<h2>Changes to This Policy</h2>
<p>We may update this Privacy Policy from time to time. Any changes will be posted on this page, and continued use of our website means you accept the updated policy.</p>
HTML
            . $this->contact('For any privacy-related questions or requests, please contact us:');
    }

    private function terms(): string
    {
        return <<<'HTML'
<h2>Introduction</h2>
<p>Welcome to [[site_name]]. By visiting our website or placing an order, you agree to these Terms &amp; Conditions. If you do not agree, please do not use the website.</p>

<h2>Using Our Website</h2>
<ul>
  <li>You must be at least 18 years old, or use the website under the supervision of a parent or guardian.</li>
  <li>You agree to give correct and complete information when you create an account or place an order.</li>
  <li>You are responsible for keeping your account details and password safe.</li>
  <li>You agree not to misuse the website, attempt unauthorised access or interfere with its working.</li>
</ul>

<h2>Products and Descriptions</h2>
<p>We try to show our products, colours and details as accurately as possible. Because our collection includes handcrafted items, small natural variations are normal and are part of the charm. Colours may also look slightly different on different screens.</p>

<h2>Pricing and Availability</h2>
<ul>
  <li>All prices are shown in Indian Rupees and include applicable taxes unless stated otherwise.</li>
  <li>Prices, offers and availability may change without prior notice.</li>
  <li>If a product is out of stock or a pricing error is found, we may cancel the order and refund any amount paid.</li>
</ul>

<h2>Orders and Payments</h2>
<ul>
  <li>An order is confirmed only after successful payment, or after confirmation for cash on delivery orders where available.</li>
  <li>Payments are processed by secure third-party payment gateways.</li>
  <li>We may cancel or refuse any order that looks suspicious or breaks these terms.</li>
</ul>

<h2>Coupons and Offers</h2>
<p>Coupon codes and offers are valid only for the products, period and conditions stated with them. They cannot be exchanged for cash, and we may withdraw them at any time.</p>

<h2>Shipping, Returns and Refunds</h2>
<p>Delivery, returns, exchanges, cancellations and refunds are governed by our <a href="/shipping-policy">Shipping Policy</a>, <a href="/returns-exchange">Returns &amp; Exchange</a> and <a href="/refund-cancellation-policy">Refund &amp; Cancellation</a> pages.</p>

<h2>Intellectual Property</h2>
<p>All content on this website, including text, images, logos, designs and product photographs, belongs to [[site_name]] or its licensors. You may not copy, reproduce or use it for commercial purposes without our written permission.</p>

<h2>Reviews and User Content</h2>
<p>By posting a review or message on our website, you allow us to display it on our website and in our marketing. Please do not post anything unlawful, offensive or misleading. We may remove any content at our discretion.</p>

<h2>Limitation of Liability</h2>
<p>To the extent permitted by law, [[site_name]] is not liable for any indirect or consequential loss arising from the use of our website or products. Our liability for any order is limited to the amount you paid for that order.</p>

<h2>Governing Law</h2>
<p>These terms are governed by the laws of India. Any dispute will be subject to the courts of competent jurisdiction in India.</p>

<h2>Changes to These Terms</h2>
<p>We may update these Terms &amp; Conditions from time to time. The updated version will be posted on this page, and continued use of our website means you accept the changes.</p>
HTML
            . $this->contact('For any questions about these terms, please contact us:');
    }

    private function shipping(): string
    {
        return <<<'HTML'
<h2>Overview</h2>
<p>At [[site_name]], we want your order to reach you safely and on time. This page explains how we dispatch and deliver your orders across India.</p>

<h2>Order Processing</h2>
<ul>
  <li>Ready to ship products are dispatched within 48 hours of order confirmation.</li>
  <li>Handcrafted and made-to-order items may take longer. The product page mentions this where it applies.</li>
  <li>Orders are processed on working days. Orders placed on Sundays and public holidays are processed on the next working day.</li>
</ul>

<h2>Delivery Options and Timelines</h2>
<ul>
  <li><strong>Standard delivery:</strong> usually 3–7 working days after dispatch, depending on your location.</li>
  <li><strong>Priority delivery:</strong> faster delivery, available for selected pincodes.</li>
</ul>
<p>These are estimates. Delays may happen because of weather, festivals, strikes or courier issues.</p>

<h2>Shipping Charges</h2>
<p>Standard delivery is free on eligible orders. Any shipping charge, including the fee for Priority delivery, is shown at checkout before you pay.</p>

<h2>Delivery Locations</h2>
<p>We deliver across India through our courier partners. Enter your pincode on the bag page to check delivery availability and the estimated date.</p>

<h2>Order Tracking</h2>
<p>Once your order ships, you will receive a tracking link by email and SMS. You can also track it anytime from your account under Track Order.</p>

<h2>Delivery Attempts</h2>
<p>Please make sure your address and phone number are correct. If delivery fails because of a wrong address, an unreachable number or a refused parcel, the order may be returned to us and additional shipping charges may apply for sending it again.</p>

<h2>Damaged or Wrong Parcels</h2>
<p>Please check the parcel when you receive it. If it looks damaged or opened, or you receive the wrong item, contact us as soon as possible with your order number and a few photos so we can help.</p>
HTML
            . $this->contact('For any shipping-related questions, please contact us:');
    }

    private function returns(): string
    {
        return <<<'HTML'
<h2>Overview</h2>
<p>We want you to love what you order from [[site_name]]. If something is not right, this page explains how returns and exchanges work.</p>

<h2>Eligibility</h2>
<p>You can request a return or exchange if:</p>
<ul>
  <li>The item is unused, unwashed and in its original packaging with all tags.</li>
  <li>The request is made within the return window mentioned on your product page or order confirmation.</li>
  <li>The item is damaged, defective or different from what you ordered.</li>
</ul>

<h2>Items That Cannot Be Returned</h2>
<ul>
  <li>Items that have been used, washed, altered or damaged after delivery.</li>
  <li>Items bought on final sale or marked as non-returnable on the product page.</li>
  <li>For hygiene reasons, selected jewellery such as earrings, unless they are damaged or defective.</li>
  <li>Customised or made-to-order items, unless they arrive damaged or defective.</li>
</ul>

<h2>How to Start a Return or Exchange</h2>
<ol>
  <li>Open <a href="/user/dashboard">My Orders</a> in your account and choose the delivered order.</li>
  <li>Select Return / Exchange, pick the reason and add photos if the item is damaged.</li>
  <li>Our team will review your request and share the next steps.</li>
  <li>Pack the item securely with its original packaging and hand it over for pickup or send it as instructed.</li>
</ol>

<h2>Damaged, Defective or Wrong Items</h2>
<p>If you receive a damaged, defective or wrong item, contact us as soon as you receive the parcel with your order number and a few photos. We will arrange a replacement or refund after checking.</p>

<h2>Exchanges</h2>
<p>Exchanges depend on stock availability. If the item you want is not available, we will offer a refund instead.</p>

<h2>Refunds</h2>
<p>Once your return is received and checked, the refund is processed to your original payment method. Please see our <a href="/refund-cancellation-policy">Refund &amp; Cancellation</a> page for timelines.</p>
HTML
            . $this->contact('For any questions about returns or exchanges, please contact us:');
    }

    private function refund(): string
    {
        return <<<'HTML'
<h2>Overview</h2>
<p>This page explains how you can cancel an order at [[site_name]] and how refunds are processed.</p>

<h2>Cancelling an Order</h2>
<ul>
  <li>You can cancel an order before it is dispatched from <a href="/user/dashboard">My Orders</a>, or by contacting us with your order number.</li>
  <li>Once an order has been dispatched, it cannot be cancelled. You can refuse the delivery or request a return after receiving it, as per our <a href="/returns-exchange">Returns &amp; Exchange</a> page.</li>
  <li>Customised or made-to-order items may not be cancelled once work has started.</li>
</ul>

<h2>When You Are Eligible for a Refund</h2>
<ul>
  <li>You cancelled the order before it was dispatched.</li>
  <li>Your return was approved and the item was received and checked by us.</li>
  <li>The item was out of stock, or we had to cancel the order.</li>
  <li>The item arrived damaged, defective or different from what you ordered.</li>
  <li>Your payment was deducted but the order was not confirmed.</li>
</ul>

<h2>How Refunds Are Made</h2>
<p>Refunds are sent to your original payment method. For cash on delivery orders, we may ask for your bank or UPI details to send the refund.</p>

<h2>Refund Timeline</h2>
<p>Once a refund is initiated, it usually reflects in 5–7 working days, depending on your bank or payment provider. You will receive an update by email when the refund is processed.</p>

<h2>Shipping Charges</h2>
<p>Shipping charges paid on an order are refunded only when the cancellation or return is due to our error, such as a damaged, defective or wrong item.</p>

<h2>Coupons and Discounts</h2>
<p>If an order placed with a coupon is cancelled, the refund is for the amount you actually paid. Coupons that have been used cannot be reissued.</p>
HTML
            . $this->contact('If you have not received your refund within the timeline above, please contact us:');
    }
}