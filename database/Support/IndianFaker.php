<?php

namespace Database\Support;

class IndianFaker
{
    public static function firstNames(): array
    {
        return [
            'Aarav', 'Vivaan', 'Aditya', 'Vihaan', 'Arjun', 'Sai', 'Reyansh', 'Ayaan', 'Krishna', 'Ishaan',
            'Shaurya', 'Atharv', 'Advait', 'Dhruv', 'Kabir', 'Ritvik', 'Aryan', 'Rohan', 'Kunal', 'Nikhil',
            'Rahul', 'Amit', 'Suresh', 'Ramesh', 'Vikram', 'Sanjay', 'Rajesh', 'Anil', 'Manoj', 'Pradeep',
            'Ananya', 'Aadhya', 'Diya', 'Pari', 'Anika', 'Navya', 'Aarohi', 'Myra', 'Sara', 'Ira',
            'Priya', 'Neha', 'Pooja', 'Sneha', 'Kavya', 'Shreya', 'Divya', 'Meera', 'Isha', 'Riya',
            'Sita', 'Lakshmi', 'Deepa', 'Sunita', 'Kiran', 'Swati', 'Nisha', 'Anjali', 'Jyoti', 'Rekha',
        ];
    }

    public static function lastNames(): array
    {
        return [
            'Sharma', 'Verma', 'Gupta', 'Patel', 'Singh', 'Kumar', 'Reddy', 'Nair', 'Iyer', 'Menon',
            'Joshi', 'Mehta', 'Shah', 'Kapoor', 'Malhotra', 'Chopra', 'Bansal', 'Agarwal', 'Jain', 'Bhatia',
            'Desai', 'Kulkarni', 'Patil', 'Jadhav', 'Choudhary', 'Yadav', 'Mishra', 'Pandey', 'Tiwari', 'Saxena',
            'Banerjee', 'Chatterjee', 'Mukherjee', 'Das', 'Ghosh', 'Bose', 'Roy', 'Sen', 'Dutta', 'Saha',
            'Pillai', 'Rao', 'Naidu', 'Shetty', 'Hegde', 'Gowda', 'Thakur', 'Rathore', 'Chauhan', 'Solanki',
        ];
    }

    public static function name(): string
    {
        return fake()->randomElement(self::firstNames()).' '.fake()->randomElement(self::lastNames());
    }

    public static function firstName(): string
    {
        return fake()->randomElement(self::firstNames());
    }

    public static function lastName(): string
    {
        return fake()->randomElement(self::lastNames());
    }

    public static function phone(): string
    {
        return '+91 '.fake()->numerify('9#########');
    }

    public static function email(string $name): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z]/', '.', $name));
        $slug = trim(preg_replace('/\.+/', '.', $slug), '.');

        return $slug.fake()->unique()->numerify('##').'@'.fake()->randomElement([
            'gmail.com', 'yahoo.co.in', 'outlook.com', 'rediffmail.com', 'hotmail.com',
        ]);
    }

    public static function company(): string
    {
        $prefixes = [
            'Bharat', 'Indus', 'Ganga', 'Himalaya', 'Deccan', 'Nalanda', 'Ashoka', 'Taj',
            'Lotus', 'Surya', 'Triveni', 'Shakti', 'Vista', 'Nova', 'Prime', 'Aarav',
            'TechNova', 'InfoSoft', 'DataCraft', 'CloudBridge', 'SmartBiz', 'NextGen',
        ];
        $suffixes = [
            'Pvt Ltd', 'Ltd', 'Technologies', 'Solutions', 'Industries', 'Enterprises',
            'Infotech', 'Systems', 'Services', 'Group', 'Traders', 'Exports',
        ];

        return fake()->randomElement($prefixes).' '.fake()->randomElement($suffixes);
    }

    public static function city(): string
    {
        return fake()->randomElement([
            'Mumbai', 'Delhi', 'Bengaluru', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad',
            'Jaipur', 'Surat', 'Lucknow', 'Kanpur', 'Nagpur', 'Indore', 'Bhopal', 'Patna',
            'Vadodara', 'Ludhiana', 'Agra', 'Nashik', 'Coimbatore', 'Kochi', 'Chandigarh', 'Mysuru',
            'Visakhapatnam', 'Thiruvananthapuram', 'Madurai', 'Varanasi', 'Rajkot', 'Ranchi',
        ]);
    }

    public static function state(): string
    {
        return fake()->randomElement([
            'Maharashtra', 'Karnataka', 'Tamil Nadu', 'Telangana', 'Gujarat', 'Rajasthan',
            'Uttar Pradesh', 'West Bengal', 'Kerala', 'Punjab', 'Madhya Pradesh', 'Bihar',
            'Andhra Pradesh', 'Haryana', 'Odisha', 'Delhi',
        ]);
    }

    public static function address(): string
    {
        return fake()->numerify('##').', '.fake()->randomElement([
            'MG Road', 'SG Highway', 'Ring Road', 'Park Street', 'FC Road', 'Anna Salai',
            'Brigade Road', 'Linking Road', 'Civil Lines', 'Sector 18', 'Baner Road', 'Banjara Hills',
        ]).', '.self::city();
    }

    public static function industry(): string
    {
        return fake()->randomElement([
            'IT Services', 'Software', 'BFSI', 'Healthcare', 'Pharma', 'Manufacturing',
            'Retail', 'E-commerce', 'Education', 'Real Estate', 'Telecom', 'Logistics',
            'Automobile', 'Textiles', 'FMCG', 'Consulting', 'Media', 'Hospitality',
        ]);
    }

    public static function designation(): string
    {
        return fake()->randomElement([
            'Managing Director', 'CEO', 'CTO', 'CFO', 'Sales Head', 'Marketing Manager',
            'Business Development Manager', 'Project Manager', 'HR Manager', 'Operations Head',
            'Account Manager', 'Team Lead', 'Senior Executive', 'Purchase Manager', 'Branch Manager',
        ]);
    }

    public static function department(): string
    {
        return fake()->randomElement([
            'Sales', 'Marketing', 'IT', 'Finance', 'HR', 'Operations', 'Purchase', 'Support', 'Admin',
        ]);
    }

    public static function noteTitle(): string
    {
        return fake()->randomElement([
            'Client discussion summary',
            'Follow-up reminder',
            'Requirement notes',
            'Pricing discussion',
            'Call outcome',
            'Meeting minutes',
            'Next action items',
            'Internal update',
            'Proposal feedback',
            'Payment follow-up',
        ]);
    }

    public static function noteContent(): string
    {
        return fake()->randomElement([
            'Spoke with the client about project scope and timeline. They requested a revised quotation by next week.',
            'Customer is interested in the annual plan. Need to share comparison of Standard vs Premium packages.',
            'Follow-up call completed. Decision maker is available on Thursday for a detailed demo.',
            'Shared the proposal PDF and pricing sheet. Waiting for internal approval from their finance team.',
            'Site visit planned for next Monday. Collect current system details and integration requirements.',
            'Client confirmed budget range. Move this opportunity to negotiation stage after the demo.',
            'Support ticket discussed. Issue resolved and customer is satisfied with the response time.',
            'Introduced our onboarding process. Training sessions can start once the contract is signed.',
            'Lost deal due to budget freeze this quarter. Keep warm and reconnect in the next financial year.',
            'Received positive feedback after the product walkthrough. Prepare commercial proposal today.',
        ]);
    }

    public static function description(): string
    {
        return fake()->randomElement([
            'Discuss requirements and share the next steps with the client.',
            'Prepare quotation and send it to the decision maker for review.',
            'Schedule a follow-up call to confirm timeline and deliverables.',
            'Update CRM status after the latest conversation with the account.',
            'Coordinate with the technical team before the upcoming demo.',
            'Collect pending documents and update the opportunity notes.',
            'Review commercial terms and share the final proposal draft.',
            'Confirm meeting agenda and send calendar invite to all attendees.',
        ]);
    }

    public static function companyDescription(): string
    {
        return fake()->randomElement([
            'Leading Indian company providing technology and business solutions across major metro cities.',
            'Growing enterprise focused on digital transformation, operations, and customer experience.',
            'Established organization with strong presence in sales, support, and service delivery.',
            'Trusted partner for businesses looking to scale operations with modern software systems.',
            'Multi-location company serving clients across India with reliable products and services.',
        ]);
    }

    public static function customerNote(): string
    {
        return fake()->randomElement([
            'Preferred contact time is between 11 AM and 4 PM on weekdays.',
            'Key decision maker for software purchases and renewals.',
            'Interested in long-term partnership and annual maintenance support.',
            'Requires GST invoice and detailed commercial proposal for every deal.',
            'Usually responds quickly on WhatsApp and email.',
        ]);
    }

    public static function leadNote(): string
    {
        return fake()->randomElement([
            'Lead came from website enquiry. Looking for a quick demo this week.',
            'Referred by an existing customer. High buying intent for this quarter.',
            'Requested pricing for a 25-user plan with onboarding support.',
            'Comparing two vendors. Need to highlight ROI and support quality.',
            'Wants implementation within 30 days after agreement.',
        ]);
    }

    public static function activityDescription(): string
    {
        return fake()->randomElement([
            'Discussed current challenges and confirmed interest in our solution.',
            'Shared brochure and case study over email for internal review.',
            'Booked a product demo with the sales and technical team.',
            'Clarified pricing, payment terms, and onboarding timeline.',
            'Customer asked for customization options before final decision.',
            'Sent follow-up message and waiting for reply from the client.',
        ]);
    }

    public static function lostReason(): string
    {
        return fake()->randomElement([
            'Budget constraints this quarter',
            'Chose a competitor offering',
            'Project put on hold',
            'No response after multiple follow-ups',
            'Internal priority changed',
            'Timeline did not match client expectations',
        ]);
    }
}
