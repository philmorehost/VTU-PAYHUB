__

  * [ 👉 GUIDE ](https://v6.datagifting.com.ng/web/SiteMap.php "Platform Guide")
  * __ 1
    * Latest Notification 
    * * * *

    * __

#### Message from Admin

  * __
  *     * ###### 

    * * * *

    * [ __ API Documentation ](https://v6.datagifting.com.ng/web/APIDocs.php)
    * * * *

    * [ __ Account Settings ](https://v6.datagifting.com.ng/web/AccountSettings.php)
    * * * *

    * * * *

    * __ Log Out



  * [ __ Home ](https://v6.datagifting.com.ng/index.php)
  * [ __ Blog & Insights ](https://v6.datagifting.com.ng/blog.php)
  * [ __ Developer API ](https://v6.datagifting.com.ng/web/APIDocs.php)
  * [ __ Login ](https://v6.datagifting.com.ng/web/Login.php)
  * [ __ Register ](https://v6.datagifting.com.ng/web/Register.php)



##### Refer and Earn

Share your referral link with friends and earn rewards!

Copy

# Developer API Documentation

Scale your business with our lightning-fast VTU & Bill Payment REST API.

__

###### Getting Started

Authentication Response Codes

###### Wallet & Accounts

Profile & Wallet Virtual Banks Webhooks & Funding Share Fund API

###### Core Services

Data Plans Airtime VTU Data Bundle Cable TV Electricity Exam PINs Bulk SMS Betting Gift Cards Virtual Cards Print Hub API BVN Verification Requery API AI Assistant Service

###### Mobile APK Support

APP Integration

### Authentication

To access our endpoints, every request must include your `api_key`. This key acts as your identity and authorization token.

##### Join our Developer Community

Login or Create an account to view your unique API credentials.

[Login](Login.php) [Register](Register.php)

### Profile & Wallet

Fetch real-time user profile data including current wallet balance, KYC status, and account level.

GET https://v6.datagifting.com.ng/web/api/profile.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your account authentication key.  
  
##### __Try it out

Fetch
[/code]
```
 
### Dedicated Virtual Banks

Fetch the list of dedicated virtual bank accounts (Monnify, Paystack, Payvessel, PayHub) assigned to your account for automated funding.

GET https://v6.datagifting.com.ng/web/api/virtual-banks.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your account authentication key.  
  
##### __Try it out

Fetch Banks

```
```
 
### Share Fund API

Transfer funds between wallets within the same vendor platform.

POST https://v6.datagifting.com.ng/web/api/share-fund.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`user`| Yes| Recipient's username  
`amount`| Yes| Amount to transfer  
`pin`| Yes| Your 4-digit Transaction PIN  
  
### Automated Funding (Webhooks)

Integrate our automated funding system via webhooks. When a payment is made through any of our supported gateways, our system sends a notification to your server or handles it automatically if you use our virtual accounts.

###### __Security Note

Webhooks are processed using a signature verification system. Ensure you configure your **Secret Hash** or **Public Key** in the Admin Panel for each gateway.

##### Webhook Endpoints

Gateway| Webhook URL  
---|---  
Monnify | `https://v6.datagifting.com.ng/users-monnify.php`  
Paystack | `https://v6.datagifting.com.ng/users-paystack.php`  
Flutterwave | `https://v6.datagifting.com.ng/web/api/flutterwave_webhook.php`  
Payvessel | `https://v6.datagifting.com.ng/users-payvessel.php`  
PayHub | `https://v6.datagifting.com.ng/users-payhub.php`  
  
### Manual Funding Notification

Use this endpoint to notify the admin after a manual bank transfer or deposit. This will create a pending transaction for review.

POST https://v6.datagifting.com.ng/web/api/fund-manual.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`amount`| Yes| The amount deposited.  
`gateway`| No| Bank name or payment method used.  
  
### Fetch Data Plans

Use this endpoint to dynamically fetch all available networks and their specific plan codes (quantities) for your account level.

GET https://v6.datagifting.com.ng/web/api/data-plans.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your account authentication key.  
  
##### __Try it out

Fetch

```
```
 
### Airtime VTU

Seamlessly vend airtime for MTN, Airtel, Glo, and 9mobile.

GET https://v6.datagifting.com.ng/web/api/airtime.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`network`| Yes| `mtn`, `airtel`, `glo`, `9mobile`  
`amount`| Yes| Numeric value (Minimum 100)  
`phone_no`| Yes| Recipient's 11-digit phone number  
  
##### __Try it out

API Key

Network MTN Airtel Glo 9mobile

Phone Number

Amount (₦)

Execute Purchase

```
```
 
### Data Bundle (Gifting)

Vend all types of data bundles including SME, Gifting, and Corporate Data.

GET https://v6.datagifting.com.ng/web/api/data.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`type`| Yes| `sme-data`, `shared-data`, `cg-data`, `dd-data`  
`network`| Yes| `mtn`, `airtel`, `glo`, `9mobile`  
`quantity`| Yes| Plan Code (obtain from Fetch Data Plans API)  
`phone_no`| Yes| Recipient's 11-digit phone number  
  
##### __Try it out

API Key

Network MTN Airtel Glo 9mobile

Data Type SME Data Shared Data CG Data Direct Data

Plan Code

Phone Number

Purchase Data

```
```
 
### Cable TV API

Renew subscriptions for DSTV, GOTV, and Startimes.

GET https://v6.datagifting.com.ng/web/api/cable.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`type`| Yes| `dstv`, `gotv`, `startimes`  
`package`| Yes| Package Plan Code  
`iuc_number`| Yes| Smartcard or IUC number  
  
##### __Try it out

API Key

Provider Type DSTV GOTV StarTimes

IUC/SmartCard Number

Package Code

Execute Payment

```
```
 
### Electricity API

Pay electricity bills and receive meter tokens instantly.

GET https://v6.datagifting.com.ng/web/api/electric.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`provider`| Yes| Disco name (e.g. `ikedc`, `ekedc`, `aedc`)  
`type`| Yes| `prepaid` or `postpaid`  
`amount`| Yes| Minimum 1000  
`meter_number`| Yes| Customer's meter number  
  
##### __Try it out

API Key

Disco Provider IKEDC EKEDC AEDC IBEDC JEDC

Meter Type Prepaid Postpaid

Meter Number

Amount (₦)

Pay Bill

```
```
 
### Exam PIN API

Generate result checker pins for WAEC, NECO, and NABTEB.

GET https://v6.datagifting.com.ng/web/api/exam.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`type`| Yes| `waec`, `neco`, `nabteb`  
`quantity`| Yes| Number of pins required  
  
##### __Try it out

API Key

Exam Type WAEC NECO NABTEB

Quantity

Generate PINs

```
```
 
### Bulk SMS API

Send customized text messages to any Nigerian network with high delivery rates.

POST https://v6.datagifting.com.ng/web/api/sms.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`network`| Yes| Recipient network (mtn, airtel, etc.)  
`phone_number`| Yes| 11-digit phone number  
`sender_id`| Yes| Max 11 characters alphanumeric  
`message`| Yes| UTF-8 encoded message text  
`type`| Yes| `plain` or `flash`  
  
##### __Try it out

API Key

Network MTN Airtel Glo 9mobile

Sender ID

Recipient

Message

Send SMS

```
```
 
### Betting Wallet Funding

Instantly fund customer wallets for all major sports betting platforms.

GET https://v6.datagifting.com.ng/web/api/betting.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`provider`| Yes| e.g. `bet9ja`, `betking`, `1xbet`  
`customer_id`| Yes| Customer's User ID on the platform  
`amount`| Yes| Amount to fund  
  
##### __Try it out

API Key

Provider Bet9ja BetKing 1xBet SportyBet

Customer ID

Amount (₦)

Fund Wallet

```
```
 
### Gift Card API

Purchase and manage gift cards from over 2,000 brands globally.

POST https://v6.datagifting.com.ng/web/api/gift-card.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`action`| Yes| `list_products`, `purchase`, `my_cards`  
`product_id`| No| Required for `purchase`  
`amount`| No| Amount in USD (Required for `purchase`)  
  
### Virtual Card API (Chimoney)

Issue and fund premium USD Virtual Cards for global payments.

POST https://v6.datagifting.com.ng/web/api/virtual-card.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`action`| Yes| `list_cards`, `issue`, `fund`, `reveal`  
`product_id`| No| Required for `issue`  
`amount_usd`| No| Required for `issue` (Min $5) or `fund`  
`pin`| No| Required for `reveal`  
  
### Print Hub (Universal EPIN API)

Generate printable EPINs for Data, Airtime, and other services in bulk.

POST https://v6.datagifting.com.ng/web/api/databundle-card.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key (sent via GET)  
`network`| Yes| Network Name (mtn, airtel, etc.)  
`data_type`| Yes| `sme-data`, `cg-data`, `airtime`, etc.  
`plan_code`| Yes| The plan identifier code  
`quantity`| Yes| Number of pins (1-40)  
  
##### __Try it out

API Key

Network MTN Airtel

Type SME Data CG Data

Plan Code

Qty (1-40)

Generate EPINs

```
```
 
### AI Assistant Service

Integrate our powerful, intelligent AI directly into your own websites and applications. The AI can answer VTU queries, help with technical troubleshooting, or serve as a general assistant for your users.

###### __Billing & Cost

Unlike the Mobile App which uses a separate AI Tokens balance, this API endpoint deducts the cost directly from your **Main Wallet Balance**. The standard cost is **₦2** per successful request.

POST https://v6.datagifting.com.ng/web/api/ai-chat.php

###### Parameters (JSON)

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`prompt`| Yes| The message or question you want to send to the AI.  
  
##### __Try it out

API Key

Your Prompt

__Send to AI Engine

```
```
 
### Mobile APK Integration

Use these endpoints to build a native mobile application (Android/iOS) for your platform. These endpoints support registration, login, and profile management.

###### __Futuristic Mobile Architecture

Our mobile API is designed for **Futuristic UI/UX** layouts. It supports glassmorphism designs, real-time shimmer animations, and biometric security.

  * [Full Mobile API Spec (v2.0)](/web/api/MOBILE_APP_SPEC.md)
  * [Android Studio Local Setup Guide](/web/api/MOBILE_APP_ANDROID_STUDIO.md)
  * **New:** Professional Kotlin Source Code (DGV6.7-Futuristic) is now available in `/DG6-Android` for GitHub compilation.



##### 1\. Registration

POST https://v6.datagifting.com.ng/web/api/register.php

Parameters: `user`, `pass`, `first`, `last`, `email`, `phone`, `address`.

##### 2\. Login

POST https://v6.datagifting.com.ng/web/api/login.php

Parameters: `user`, `pass`. Returns `api_key` and user details.

##### 3\. Biometric Verification

POST https://v6.datagifting.com.ng/web/api/biometric.php?action=verify_mobile_login

Used for native mobile app login. Requires `username` and `api_key`.

##### 4\. Unified Services Fetcher

POST https://v6.datagifting.com.ng/web/api/services.php

Parameters: `api_key`. Returns all enabled services and their corresponding plan lists for the dashboard.

##### 4\. KYC Identity Verification

POST https://v6.datagifting.com.ng/web/api/kyc_submit.php

Used for Face ID Liveness and Govt ID upload. Supports `multipart/form-data` for file uploads and `face_image_data` as Base64.

##### 5\. Payment Gateway Webhooks

Use these URLs in your gateway provider dashboards. They automatically credit user wallets upon successful payment notifications.

Provider| Webhook URL| Security Method  
---|---|---  
Flutterwave | `https://v6.datagifting.com.ng/web/api/flutterwave_webhook.php` | HTTP_VERIF_HASH  
Paystack | `https://v6.datagifting.com.ng/users-paystack.php` | X-Paystack-Signature  
Monnify | `https://v6.datagifting.com.ng/users-monnify.php` | monnify-signature  
PayHub | `https://v6.datagifting.com.ng/users-payhub.php` | Secret Hash Verification  
  
### BVN Verification

Verify any Bank Verification Number (BVN) and retrieve associated identity information instantly.

POST https://v6.datagifting.com.ng/web/api/bvn-verify.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`bvn`| Yes| 11-digit Bank Verification Number  
  
###### Response

Field| Description  
---|---  
`status`| success / failed  
`firstname`| First name on BVN  
`middlename`| Middle name on BVN  
`lastname`| Last name on BVN  
`date_of_birth`| Date of birth  
`gender`| Male / Female  
`phone`| Registered phone number  
`bank_of_enrolment`| Bank where BVN was registered  
`level_of_account`| Account level  
`fee_charged`| Amount deducted from wallet  
`reference`| Unique transaction reference  
  
Verify the final status of a transaction using the reference identifier.

GET https://v6.datagifting.com.ng/web/api/requery.php

###### Parameters

Parameter| Required| Description  
---|---|---  
`api_key`| Yes| Your API Key  
`reference`| Yes| The `ref` returned in the initial purchase response.  
  
##### __Try it out

API Key

Transaction Reference

Verify Status

```
```
 
### Standard Response Codes

All API responses follow this consistent structure to make integration easier.
[code] 
    __{
      "status": "success",
      "ref": "TRX_87654321",
      "desc": "Transaction Successful",
      "amount": "500.00",
      "balance_after": "4500.00"
    }

```

###### Status Definitions

Status| Description  
---|---  
success| The operation completed successfully.  
pending| Processing. Requery after 30 seconds.  
failed| Operation failed. Check the `desc` for details.  
  
[ __](https://v6.datagifting.com.ng/web/Airtime.php) Airtime

[ __](https://v6.datagifting.com.ng/web/Data.php) Data

[ __](https://v6.datagifting.com.ng/web/Dashboard.php) Home

[ __](https://v6.datagifting.com.ng/web/Cable.php) Cable

[ __](https://v6.datagifting.com.ng/web/Electric.php) Electric

__

##### Transaction Details

###### v6.datagifting.com.ng

__Image __PDF