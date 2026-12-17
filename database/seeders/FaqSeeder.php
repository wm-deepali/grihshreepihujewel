<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Orders & Payments' => [
                'icon' => 'fa-solid fa-credit-card',
                'faqs' => [
                    ['How do I place an order?', 'Choose your product, add it to your bag and follow the checkout steps: Bag, Address and Payment. You will get a confirmation on email and WhatsApp.'],
                    ['What payment methods do you accept?', 'We accept cards, UPI, wallets and net banking. All available options are shown at checkout.'],
                    ['How do I use a coupon code?', 'Enter your code in the coupon box on the bag page and tap Apply. The discount is shown in your order summary before you pay.'],
                    ['Can I cancel my order?', 'You can cancel an order before it is dispatched from <a href="/user/dashboard">My Orders</a> or by <a href="/contact">contacting us</a> with your order number. Refunds go back to your original payment method.'],
                ],
            ],
            'Shipping & Delivery' => [
                'icon' => 'fa-solid fa-truck-fast',
                'faqs' => [
                    ['How long will my order take to arrive?', 'Ready to ship products are dispatched within 48 hours. Standard delivery takes 3–7 working days and Priority delivery is faster, both with tracking.'],
                    ['Is shipping free?', 'Standard delivery is free. Priority delivery has a small fee, which is shown at checkout before you pay.'],
                    ['How can I track my order?', 'Once your order ships, you will get a tracking link by email and SMS. You can also track it anytime from <a href="/user/dashboard">your account</a>.'],
                    ['Do you deliver across India?', 'Yes. Enter your pincode on the bag page to check delivery availability and the estimated date.'],
                ],
            ],
            'Returns & Exchange' => [
                'icon' => 'fa-solid fa-rotate-left',
                'faqs' => [
                    ['Do you offer returns or exchanges?', 'Yes, unused items in original packaging can be returned or exchanged within the window mentioned in our returns & exchange policy.'],
                    ['How do I start a return?', 'Open <a href="/user/dashboard">My Orders</a>, choose the delivered order and select Return / Exchange. Our team will take it from there.'],
                    ['What if I receive a damaged or wrong item?', 'Contact us as soon as you receive the parcel with your order number and a few photos. We will arrange the right solution.'],
                    ['How long does a refund take?', 'Once a refund is initiated, it usually reflects in 5–7 working days, depending on your bank.'],
                ],
            ],
            'Home & Living' => [
                'icon' => 'fa-solid fa-house',
                'faqs' => [
                    ['How do I choose the right bedding size?', 'Each product page lists the sheet and pillow cover sizes. Match them with your mattress size and add a little extra for the drop.'],
                    ['How should I wash handloom and cotton products?', 'Wash separately in cold water with a mild detergent for the first few washes and dry in shade. This keeps colours and prints fresh.'],
                    ['Are the decor pieces really handcrafted?', 'Yes. Our handcrafted collection is made by hand, so small natural variations are part of its charm.'],
                    ['How do I care for brass items?', 'Wipe with a soft dry cloth and polish occasionally with a little lemon and salt. Keep brass away from moisture when not in use.'],
                ],
            ],
            'Jewellery' => [
                'icon' => 'fa-regular fa-gem',
                'faqs' => [
                    ['How do I take care of my jewellery?', 'Keep it dry, store each piece in its pouch and put it on after perfume or makeup. Wipe gently with a soft cloth after wearing.'],
                    ['Is the jewellery comfortable for everyday wear?', 'Many of our pieces, like pearl earrings, are light and made for daily wear. The product page mentions the style and occasion.'],
                    ['Do rings and bangles come in adjustable sizes?', 'Selected rings are adjustable and bangles come in size options. Check the size details on each product page.'],
                ],
            ],
            'Gifting & Offers' => [
                'icon' => 'fa-solid fa-gift',
                'faqs' => [
                    ['Do you offer gift packaging?', 'Yes, selected products come gift ready. Look for the Gift Ready note on the product page.'],
                    ['Can I send a gift to someone else?', 'Of course. Choose Deliver to a new address at checkout and enter your loved one’s details.'],
                    ['How do I join the journal for offers?', 'Add your email in the Stay Inspired box at the bottom of any page to hear first about new arrivals and special offers.'],
                ],
            ],
        ];

        $catOrder = 1;

        foreach ($data as $name => $cat) {
            $category = FaqCategory::updateOrCreate(
                ['name' => $name],
                ['icon' => $cat['icon'], 'sort_order' => $catOrder++, 'status' => 1]
            );

            foreach ($cat['faqs'] as $i => [$question, $answer]) {
                Faq::updateOrCreate(
                    ['faq_category_id' => $category->id, 'question' => $question],
                    ['answer' => $answer, 'sort_order' => $i + 1, 'show_home' => 0, 'status' => 1]
                );
            }
        }
    }
}