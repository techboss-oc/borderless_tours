<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $draftNotice = <<<'MD'

---

> **Operational Legal Notice:** This document is an initial operational policy template prepared for **Borderless Priority Tours** (RC 1580252 | Licence N395582-LBPT) and remains subject to periodic company legal counsel review and regulatory updates. Nothing in this policy constitutes a statutory guarantee or overrides mandatory consumer protection, aviation, or sovereign immigration laws.
MD;

        $pages = [
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'seo_title' => 'Privacy Policy | Borderless Priority Tours',
                'seo_description' => 'Learn how Borderless Priority Tours collects, uses, safeguards, and shares personal and travel documentation data in compliance with applicable data protection laws.',
                'content' => <<<'MD'
**Effective Date:** January 1, 2026  
**Data Controller:** Borderless Priority Tours (RC 1580252 | N395582-LBPT)  
**Registered Office:** 2nd Floor, 41 Osolo Way, By 7&8 Bus Stop, Along Murtala Mohammed International Airport Road, Ajao Estate, Lagos, Nigeria.

At **Borderless Priority Tours**, your privacy and the confidentiality of your travel, identity, and medical travel records are treated with the highest institutional care. This Privacy Policy explains what personal data we collect, why we collect it, how it is protected, and your rights under the Nigeria Data Protection Act (NDPA) 2023 and applicable international data protection frameworks.

## 1. Personal Information We Collect

Depending on the travel service you request, we may collect and process the following categories of personal data:

- **Contact & Identity Information:** Full name, title, nationality, country of residence, date of birth, email address, telephone/WhatsApp number, and residential or billing address.
- **Travel & Consular Documentation:** Passport bio-data details, travel history, visa application forms, invitation letters, employment/financial supporting records, flight itineraries, and travel insurance certificates when you engage our visa advisory or ticketing desks.
- **Booking & Preference Details:** Rooming preferences, dietary requirements, mobility assistance notes, emergency contact details, and companion traveller records.
- **Medical Travel Coordination Information:** Where you voluntarily enquire through **Borderless Priority Care** (our medical tourism desk), general treatment preferences, preferred destination countries, and clinical summaries you explicitly authorise us to transmit to accredited partner hospitals.
- **Technical & Website Usage Data:** IP address, browser type, device characteristics, referral source, and cookie preferences used to secure our website against spam and improve site performance.

## 2. How We Use Your Information

We process personal information strictly for legitimate travel management and statutory purposes:

1. **Fulfilling Travel & Hospitality Bookings:** Reserving flights, hotels, resorts, cruises, guided excursions, and private chauffeur transfers on your behalf.
2. **Visa Advisory & Document Preparation:** Reviewing visa checklists, completing authorised consular appointment bookings, and coordinating regional travel documentation.
3. **Medical Travel Facilitation:** Connecting patients and accompanying family members with accredited international healthcare institutions, airport transfers, and recovery accommodation upon explicit consent.
4. **Customer Communication:** Responding to enquiries via email, telephone, or WhatsApp, issuing booking confirmations, and sending pre-departure advisories or schedule updates.
5. **Marketing & Travel Inspiration:** Sending curated newsletters only where you have subscribed, with an immediate opt-out link in every communication.
6. **Security, Fraud Prevention & Legal Compliance:** Protecting our online forms from automated abuse, maintaining accounting records, and complying with lawful regulatory requests.

## 3. Sharing & Cross-Border Transfers

Because international travel inherently crosses borders, fulfilling your booking or enquiry may require sharing relevant data with trusted third parties:

- **Airlines, GDS Networks & Ground Operators:** International carriers, destination management partners, hotels, cruise lines, and licensed chauffeur fleets in your destination country.
- **Embassies, Consulates & Visa Application Centres:** Sovereign diplomatic missions and authorised biometric submission centres (such as VFS Global, TLScontact, or official e-Visa portals) strictly as instructed by you.
- **Accredited Healthcare Providers:** Partner hospitals and clinical coordinators strictly when you submit a consented medical travel request.
- **Professional & IT Service Providers:** Secure hosting providers, payment processors, and transactional email services bound by confidentiality obligations.

We **never** sell, rent, or trade client personal data or passport records to third-party data brokers or advertisers.

## 4. Data Retention & Security Safeguards

We implement technical and organisational safeguards—including encrypted HTTPS transmission, role-based administrative access controls, activity logging, and restricted document handling—to protect your records against unauthorised access, alteration, or loss. Supporting visa and medical documents are retained only for the duration required to complete your engagement and satisfy applicable accounting or statutory retention periods, after which they are securely purged.

## 5. Your Data Protection Rights

Subject to identity verification and statutory exceptions, you have the right to:

- Request access to the personal information we hold about you;
- Request correction of inaccurate or incomplete details;
- Withdraw consent for optional communications or medical coordination at any time;
- Request deletion or restriction of personal data no longer required for contractual or legal compliance.

## 6. Contact Our Privacy & Compliance Desk

For privacy enquiries, data access requests, or complaints, please contact us:

- **Email:** Ccare@borderlessptours.com / Ops@borderlessptours.com
- **Telephone:** +234 701 444 1488 | +234 816 296 6433
- **Office Address:** 2nd Floor, 41 Osolo Way, By 7&8 Bus Stop, Along Murtala Mohammed International Airport Road, Ajao Estate, Lagos, Nigeria.
MD.$draftNotice,
            ],

            'terms-and-conditions' => [
                'title' => 'Terms and Conditions',
                'seo_title' => 'Terms and Conditions | Borderless Priority Tours',
                'seo_description' => 'Review the terms and conditions governing website usage, travel advisory, holiday packages, flights, private transfers, and medical travel facilitation by Borderless Priority Tours.',
                'content' => <<<'MD'
**Effective Date:** January 1, 2026  
**Company:** Borderless Priority Tours (RC 1580252 | N395582-LBPT)

Welcome to **Borderless Priority Tours**. By accessing our website, submitting an enquiry, or confirming a travel reservation with us, you agree to be bound by these Terms and Conditions. Please read them carefully alongside our **Booking and Cancellation Policy** and **Visa Disclaimer**.

## 1. Role of Borderless Priority Tours

Borderless Priority Tours operates as a licensed Destination Management Company (DMC) and travel consultancy headquartered in Lagos, Nigeria. In arranging air transportation, hotel accommodation, cruises, ground excursions, private transfers, visa documentation assistance, and medical travel logistics, we coordinate services supplied by independent third-party principals—including airlines, hotels, tour operators, transport companies, sovereign consulates, and independent hospitals.

While we exercise rigorous care in selecting reputable global partners, third-party suppliers remain governed by their own conditions of carriage, house rules, and international conventions (including the Montreal and Warsaw Conventions for air travel).

## 2. Quotations, Pricing & Currency Fluctuations

- Website prices are displayed as indicative starting rates (typically in USD or equivalent currency as noted) unless expressly confirmed in a formal written invoice.
- All quotations remain subject to availability, seasonal surcharges, airline fare bucket changes, local city/tourism taxes, and foreign exchange fluctuations until full payment or the required booking deposit is received and receipted.
- Where payments are settled in Nigerian Naira (NGN) or another currency for USD/EUR/GBP-denominated packages, the prevailing operational exchange rate communicated on the date of payment applies.

## 3. Traveller Responsibilities & Documentation

Every traveller is personally responsible for ensuring that:

1. Their international passport is valid for at least **six (6) months** beyond the intended return date and contains sufficient blank visa pages;
2. All required entry visas, transit visas, Yellow Fever or health vaccination certificates, and travel insurance policies are valid prior to departure;
3. Names provided to Borderless Priority Tours match the machine-readable zone of the traveller's passport exactly. Name-change penalties or ticket re-issuance fees resulting from inaccurate client submissions are borne by the traveller.

## 4. Medical Tourism Facilitation Disclaimer

Through **Borderless Priority Care**, we facilitate travel logistics, hospital introductions, appointment scheduling, airport transfers, and companion accommodation. **Borderless Priority Tours is not a licensed healthcare provider and does not practise medicine or provide clinical advice.** All medical diagnoses, treatment plans, surgical procedures, clinical outcomes, and hospital fee estimates are the sole responsibility of the independent treating physicians and healthcare facilities selected by the patient.

## 5. Travel Insurance

Comprehensive international travel and medical evacuation insurance is strongly recommended—and for certain Schengen, luxury expedition, or fixed-departure itineraries, mandatory—prior to departure. Clients who choose to travel without insurance assume full personal responsibility for medical emergencies, baggage loss, or trip curtailment expenses.

## 6. Website Content & Intellectual Property

All editorial copy, itinerary structures, brand marks, graphics, and curated media published on this website belong to Borderless Priority Tours or our licensed content suppliers. You may download or print itinerary summaries for personal trip-planning purposes, provided you do not reproduce, scrape, or republish our content for commercial resale.

## 7. Limitation of Liability & Force Majeure

Borderless Priority Tours shall not be liable for delays, itinerary alterations, missed connections, denied boarding, visa refusals, or losses caused by events outside our reasonable control, including severe weather, airspace closures, airline schedule changes, industrial disputes, civil unrest, public health restrictions, or sovereign border directives. Where our direct liability cannot be excluded by law, it shall not exceed the agency service fee or direct package price paid to Borderless Priority Tours for the affected component.

## 8. Governing Law & Dispute Resolution

These Terms and Conditions are governed by the laws of the **Federal Republic of Nigeria**. Any dispute arising from our services shall first be addressed through good-faith executive mediation at our Lagos headquarters before recourse to the courts of competent jurisdiction in Lagos State, Nigeria.
MD.$draftNotice,
            ],

            'cookie-policy' => [
                'title' => 'Cookie Policy',
                'seo_title' => 'Cookie Policy | Borderless Priority Tours',
                'seo_description' => 'Understand how Borderless Priority Tours uses essential, preference, and analytics cookies on our website and how you can manage your browser settings.',
                'content' => <<<'MD'
**Effective Date:** January 1, 2026  
**Operated By:** Borderless Priority Tours (RC 1580252 | N395582-LBPT)

This Cookie Policy explains what cookies and similar browser storage technologies are used on the **Borderless Priority Tours** website, why we use them, and how you can control them.

## 1. What Are Cookies?

Cookies are small text files placed on your smartphone, tablet, or computer when you visit a website. They help websites maintain secure sessions, remember user interface choices (such as dismissing a cookie notice), and understand aggregate visitor traffic without disrupting your browsing experience.

## 2. Categories of Cookies We Use

### Essential & Security Cookies
These cookies are strictly necessary for the website to operate safely and cannot be disabled in our server systems. They include:

- **CSRF Protection Tokens (`XSRF-TOKEN`):** Protect tour, visa, flight, transfer, medical, and contact enquiry forms against cross-site request forgery attacks.
- **Session Identifier Cookies:** Enable flash confirmation messages when you submit an enquiry or subscribe to our newsletter, and maintain secure authentication for authorised staff.

### Preference & Functional Storage
These remember choices you make on our website—such as acknowledging the cookie banner (`localStorage` / preference cookie)—so you are not prompted repeatedly during return visits.

### Optional Analytics Cookies
Where website analytics (such as Google Analytics) are enabled in our site configuration, anonymised or aggregated usage cookies help us measure which destinations, travel guides, and holiday packages attract the most interest so we can improve page speed and editorial relevance.

## 3. Third-Party Embeds

Certain pages—such as our Contact page where an interactive map is configured, or external links to WhatsApp (`wa.me`)—connect to third-party platforms when clicked or loaded. Those services operate under their own privacy and cookie policies.

## 4. Managing or Disabling Cookies

You can review, clear, or block cookies at any time through your web browser settings (Chrome, Safari, Edge, Firefox, or mobile browsers). Please note that blocking **strictly necessary** session or security cookies may prevent online enquiry forms from submitting properly; in that event, you can always reach our travel consultants directly via telephone or WhatsApp at **+234 701 444 1488**.

## 5. Questions

If you have questions about how cookies operate on our platform, please email **Enquiry@borderlessptours.com**.
MD.$draftNotice,
            ],

            'visa-disclaimer' => [
                'title' => 'Visa Disclaimer',
                'seo_title' => 'Visa Disclaimer | Borderless Priority Tours',
                'seo_description' => 'Important regulatory notice regarding sovereign immigration authority over visa approvals, processing durations, consular fees, and Borderless Priority Tours advisory services.',
                'content' => <<<'MD'
**Effective Date:** January 1, 2026  
**Advisory Entity:** Borderless Priority Tours (RC 1580252 | N395582-LBPT)

Please read this **Visa Disclaimer** carefully before engaging **Borderless Priority Tours** for visa consultation, checklist review, appointment scheduling, or regional UAE and international visa assistance.

## 1. Sovereign Authority Over Visa Issuance

**Borderless Priority Tours is a private Destination Management Company and travel advisory firm—not an embassy, high commission, consulate, immigration department, or government agency.**

- The decision to grant, refuse, defer, revoke, or limit the validity of any visa rests **exclusively** with the sovereign immigration authorities, embassies, high commissions, and consular officers of the destination country.
- Engaging Borderless Priority Tours for visa advisory, document review, or application submission **does not guarantee visa issuance or approval** under any circumstances.
- Even where a valid visa is issued by a diplomatic mission, final permission to enter any country remains at the sole discretion of border control and immigration officers at the port of entry.

## 2. Processing Timelines & Embassies' Workloads

- Any indicative timelines discussed during consultations or referenced by official consular portals are **estimates only**, not guaranteed service-level commitments.
- Actual processing durations vary significantly based on applicant nationality, travel history, background administrative checks, peak holiday backlogs, public holidays in either country, and embassy or immigration system updates.
- Borderless Priority Tours strongly advises travellers **not to purchase non-refundable air tickets or non-refundable hotel rates** until their visa has been formally issued and verified for accuracy, unless refundable reservation holds are specifically required by the consulate.

## 3. Consular Fees, Biometrics & Advisory Charges

- Statutory embassy visa fees, biometric centre charges (e.g., VFS Global / TLScontact), mandatory health surcharges, and government e-Visa tariffs are set by external authorities and are subject to change without prior notice.
- Both consular fees and Borderless Priority Tours' professional advisory/documentation handling fees cover the review, preparation, and processing of the application and are **non-refundable once work has commenced or an application has been lodged**, regardless of the final decision of the immigration authority.

## 4. Applicant Duty of Truthfulness & Authentic Documentation

- Every applicant is strictly and personally responsible for the truthfulness, accuracy, and authenticity of all statements, financial records, employment letters, civil certificates, and supporting documents submitted with their visa file.
- Borderless Priority Tours enforces a **zero-tolerance policy against forged, altered, or misrepresented documents**. We reserve the right to decline or immediately terminate representation without refund if fraudulent documentation or material misrepresentation is detected.

## 5. Regional UAE & Gulf Status-Change Packages

For UAE visit visas, in-country extensions, airport-to-airport status changes, and neighbouring Gulf packages (Oman, Qatar, Saudi Arabia, Armenia), eligibility rules change frequently by nationality, residency status, and UAE ICP / GDRFA regulations. All applications remain subject to real-time immigration security clearance and active entry directives at the time of filing.

## 6. Contact Our Visa Advisory Desk

For personalised requirement checklists and current consular fee guidance, speak with our visa desk:

- **Email:** Enquiry@borderlessptours.com | Ops@borderlessptours.com
- **Phone / WhatsApp:** +234 701 444 1488 | +234 816 296 6433
- **Office:** 2nd Floor, 41 Osolo Way, By 7&8 Bus Stop, Along Murtala Mohammed International Airport Road, Ajao Estate, Lagos, Nigeria.
MD.$draftNotice,
            ],

            'booking-and-cancellation-policy' => [
                'title' => 'Booking and Cancellation Policy',
                'seo_title' => 'Booking and Cancellation Policy | Borderless Priority Tours',
                'seo_description' => 'Read Borderless Priority Tours guidelines on booking deposits, final payment schedules, itinerary amendments, supplier cancellation rules, and refund timelines.',
                'content' => <<<'MD'
**Effective Date:** January 1, 2026  
**Company:** Borderless Priority Tours (RC 1580252 | N395582-LBPT)

This **Booking and Cancellation Policy** sets out how reservations, deposits, balance payments, amendments, and cancellations are handled across holiday packages, fixed departures, destination weddings, MICE delegations, flights, and private transfers arranged by **Borderless Priority Tours**.

## 1. Reservation Confirmation & Deposits

1. Submitting an online enquiry or receiving a WhatsApp/email quotation does not hold airline seats or hotel inventory until a formal booking confirmation and invoice are issued.
2. Unless otherwise stated on your written invoice:
   - **Tailor-Made & Group Holiday Packages:** Require a **40% to 50% booking deposit** upon confirmation, plus 100% of any instant-purchase airfares, non-refundable park/safari permits, or cruise cabins.
   - **Balance Payment:** Full balance payment is due no later than **30 to 45 days prior to departure** (or **60 days** for peak festive departures, overwater luxury resorts, cruises, and destination weddings).
   - **Late Bookings:** Reservations made within 30 days of travel require **100% payment** at the time of confirmation.

## 2. Amendments Requested by the Client

If you wish to amend travel dates, passenger names (where permitted by the supplier), hotel categories, or excursion selections after confirmation:

- All amendment requests must be submitted in writing to **Ops@borderlessptours.com** by the lead passenger on the booking.
- While our operations desk will make every reasonable effort to accommodate changes, amendments are subject to supplier availability, fare recalculations, airline reissue penalties, and an administrative handling fee where applicable.

## 3. Cancellations by the Client

All cancellation notices must be sent in writing to **Ops@borderlessptours.com** and take effect from the business day written acknowledgement is issued during our Lagos operating hours (Monday to Friday, 9:00 AM – 6:00 PM WAT).

Because international hotels, safari lodges, cruise lines, and airlines impose tiered cancellation schedules, supplier terms stated on your specific booking invoice always prevail. Where no special supplier schedule is specified, the following standard land-package cancellation scale applies:

- **More than 45 days before departure:** Loss of initial non-refundable booking deposit and any non-refundable supplier prepayments.
- **30 to 44 days before departure:** 50% of total land package cost (plus non-refundable flights/permits).
- **15 to 29 days before departure:** 75% of total land package cost (plus non-refundable flights/permits).
- **14 days or less before departure, or No-Show:** 100% of total booking value (no refund).

### Non-Refundable Items
Promotional airfares, issued safari/conservation permits, peak-season festive hotel buyouts, visa consular fees, and completed visa advisory services are strictly non-refundable once issued or lodged.

## 4. Cancellations or Material Changes by Suppliers

In the rare event that a resort, cruise line, or local ground operator cancels or materially alters a confirmed component due to operational or safety conditions, Borderless Priority Tours will promptly offer one of the following options as provided by the principal supplier:

1. An alternative arrangement of comparable or superior standard (with any price difference communicated transparently);
2. A travel credit note valid in accordance with the supplier's policy; or
3. A pass-through refund of sums actually recovered from the supplier.

## 5. Refund Processing Timelines

Approved refunds on recoverable travel components are remitted back to the original payer's bank account or payment method only **after** the corresponding funds have been credited back to Borderless Priority Tours by the airline, hotel, or international supplier. Depending on airline BSP billing cycles and cross-border banking settlement, supplier refunds typically take **14 to 45 business days**.

## 6. Operations & Customer Care Contact

- **Operations Desk:** Ops@borderlessptours.com
- **Customer Care:** Ccare@borderlessptours.com
- **Telephone / WhatsApp:** +234 701 444 1488 | +234 816 296 6433
MD.$draftNotice,
            ],
        ];

        foreach ($pages as $slug => $data) {
            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'type' => 'legal',
                    'content' => $data['content'],
                    'is_published' => true,
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ]
            );
        }
    }
}
