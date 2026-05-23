# PayHub App API Spec (v2.1) - AI Integration Update

## AI Assistant Service (DeepSeek API)
Integrate the intelligent AI agent into the mobile application for natural language transactions and support.

### 1. AI Chat Endpoint
**POST** `https://v6.datagifting.com.ng/web/api/ai-chat.php`

**Parameters (JSON):**
- `api_key`: (String) User authentication key.
- `prompt`: (String) The user's query or template-filled string.
- `context`: (Optional/String) Previous message for session continuity.

**Response (JSON):**
- `status`: `success` | `failed`
- `message`: The AI's text response.
- `requires_confirmation`: (Boolean) True if the AI detected a transaction intent.
- `transaction_data`: (Object) Extracted details (network, amount, recipient) for UI display.

### 2. Transaction Confirmation
After a "Yes" response from the user for a detected transaction:
**POST** `https://v6.datagifting.com.ng/web/api/ai-confirm.php`

**Parameters:**
- `api_key`: (String)
- `session_id`: (String) The ID returned from the initial AI chat.

## Mobile UI Logic (Vanilla JS / Native Bridge)
### Quick Action Templates
The mobile app should implement the following template injection logic for the chat input field:
- **Buy Airtime**: `Buy [NETWORK] [AMOUNT] airtime for [PHONE]`
- **Buy Data**: `Buy [NETWORK] [SIZE] [TYPE] data for [PHONE]`
- **Utility (PHCN)**: `Pay [DISCO] [AMOUNT] for meter [METER_NO]`
- **Exam PIN**: `Buy [QTY] [EXAM_TYPE] pin`

### Data Type Legend
Ensure the app displays the allowed data types: `SME`, `Shared Data`, `CG Data`, `DD (Direct Data)`.
