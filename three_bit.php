<?php
declare(strict_types=1);

/**
 * 3-Bit: local, rule-based support assistant for ICEMAN STORE.
 * No external API, API key, or paid model is used.
 */
function three_bit_reply(string $message): string
{
    $q = mb_strtolower(trim($message), 'UTF-8');
    $q = preg_replace('/\s+/u', ' ', $q) ?? $q;

    if ($q === '') {
        return "Hi! I'm 3-Bit, the ICEMAN STORE assistant. What would you like help with?";
    }

    $rules = [
        ['/(hello|hi|hey|good morning|good afternoon|good evening)/u',
         "Hello! 👋 I'm 3-Bit, the ICEMAN STORE assistant. Ask me about buying, selling an eFootball account, payment, or orders."],
        ['/(buy|purchase|shop|product|account for sale)/u',
         "To buy, browse the available listings on ICEMAN STORE, open a listing, and follow the checkout or enquiry instructions. Check the listing details carefully before paying."],
        ['/(sell|selling|list|upload.*account|my account)/u',
         "To list an eFootball account, open the Sell Account page, provide accurate account details, your asking price, and clear screenshots. Your listing may need admin approval before it appears publicly. Never include passwords, OTPs, or recovery codes in screenshots."],
        ['/(momo|mobile money|payment|pay|transaction|receipt|screenshot)/u',
         "ICEMAN STORE currently uses the manual MTN MoMo instructions shown at checkout. Enter the transaction reference and upload your receipt if requested. A screenshot is not proof of payment: an administrator must independently verify the transaction before an order is marked paid. Never share your MoMo PIN or OTP."],
        ['/(order|track|tracking|status|reference)/u',
         "I can explain the process, but this version of 3-Bit is not connected to private order records yet. Use your order reference when contacting the store administrator. For privacy, don't post personal or payment details in this chat."],
        ['/(admin|support|human|contact|help)/u',
         "I can answer common questions. For a payment check, disputed order, account handover, or anything requiring a human decision, please contact the ICEMAN STORE administrator using the contact details published on the website."],
        ['/(password|pin|otp|verification code|login details)/u',
         "For your safety, never send passwords, MoMo PINs, OTPs, recovery codes, or game-account login credentials to me or anyone claiming to be support."],
        ['/(refund|cancel|dispute)/u',
         "Refunds and disputed orders need review by the ICEMAN STORE administrator. Please keep your order reference and contact the administrator. 3-Bit cannot approve refunds or change payment status."],
    ];

    foreach ($rules as [$pattern, $answer]) {
        if (preg_match($pattern, $q)) {
            return $answer;
        }
    }

    return "I'm still learning the store's support topics. I can help with buying, selling eFootball accounts, MoMo payment instructions, and order enquiries. For anything else, please contact the ICEMAN STORE administrator.";
}
