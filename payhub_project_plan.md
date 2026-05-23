# PayHub VTU Platform Project Plan

## 1. Project Overview
PayHub is a high-fidelity VTU (Virtual Top-Up) and Bill Payment platform modeled after the **PalmPay** aesthetic. It provides seamless integration with multiple VTU APIs and robust payment gateway support.

## 2. Core Features & Services
### VTU Services (Integrated via DataGifting API)
- **Airtime VTU:** MTN, Airtel, Glo, 9mobile.
- **Data Bundles:** SME, Gifting, Corporate, and Direct Data.
- **Cable TV:** DSTV, GOTV, StarTimes.
- **Electricity Bills:** All major discos (Prepaid/Postpaid).
- **Exam PINs:** WAEC, NECO, NABTEB.
- **Bulk SMS:** High-delivery rate messaging.
- **Betting:** Funding for Bet9ja, BetKing, 1xBet, SportyBet.
- **Financial Services:** Gift Cards, Virtual Cards (Chimoney), BVN Verification.

## 3. Integration Architecture
### API Providers
- **Primary:** DataGifting (v6.datagifting.com.ng).
- **Secondary (Expandable):** Abstracted provider layer to allow adding more providers (e.g., ClubKonnect, VTU.ng).
### Payment Gateways
- **Paystack:** For instant card and bank transfers.
- **Merchant PayHub:** Secondary gateway for specialized processing.
- **Manual Transfer:** "Notify Admin" flow for bank deposits with image upload for proof of payment.

## 4. User Pages (PalmPay Inspired)
1. **Home / Landing Page:** High-conversion hero, trust markers, and service overview.
2. **User Dashboard:** "Super App" grid layout, wallet balance, recent transactions.
3. **Transaction Forms:** Progressive disclosure forms for Airtime/Data (carrier auto-detect).
4. **Wallet Funding:** Unified deposit interface with gateway selection.
5. **Transaction History:** Detailed logs with status tracking and receipts.
6. **Profile & Security:** KYC verification, 2FA, and API key management.

## 5. Admin Panel Pages
1. **Admin Dashboard:** Overview of total volume, user growth, and gateway performance.
2. **User Management:** View/Edit users, KYC approval, wallet manual credit/debit.
3. **Transaction Management:** Real-time monitoring, manual funding approval queue.
4. **API Configuration:** Switch providers for specific services (Service Routing).
5. **Pricing & Commissions:** Set margins for different user levels (Retail/Reseller).
6. **App/API Management:** Configure mobile app endpoints and biometric settings.

## 6. Mobile App Strategy
- **App API Support:** Endpoints for Registration, Login, Biometrics, and Unified Service Fetching.
- **Mobile spec:** Modeled after DGV6.7-Futuristic specs with glassmorphism and real-time shimmer.

## 7. Design Direction
- **Theme:** "Futuristic PalmPay" (Purple/Magenta palette).
- **Typography:** Inter (General) + Tabular Monospace (Numbers).
- **Components:** Card-based modularity, soft shadows, rounded corners (24px+).
- **Interactions:** Under-4-tap transaction flow, real-time cashback visualization.
