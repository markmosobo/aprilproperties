<?php

namespace App\Services;

class InvoiceSmsMessageService
{
    public function build(array $data): string
    {
        $message = "Dear {$data['tenant_name']}, your {$data['month']} invoice is ready.\n\n";

        $message .= "Amount due: KSh {$data['amount_due']}.\n";

        if ((float) ($data['water_bill'] ?? 0) > 0) {
            $message .= "This includes a water bill of KSh {$data['water_bill']}.\n";
        }

        $message .= "\nPay via M-Pesa Paybill: {$data['paybill']}\n";
        $message .= "Account: {$data['account_number']}\n";
        $message .= "Due date: {$data['due_date']}\n\n";

        $message .= "April Properties Ltd.";

        return $message;
    }
}
