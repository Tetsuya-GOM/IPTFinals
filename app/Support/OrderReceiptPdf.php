<?php

namespace App\Support;

use App\Models\Order;

class OrderReceiptPdf
{
    public function generate(Order $order): string
    {
        $order->loadMissing('items');

        $lines = [
            'FoodHub Order Receipt',
            '',
            'Order Number: '.$order->order_number,
            'Ordered At: '.$order->ordered_at?->format('F j, Y g:i A'),
            'Status: '.str_replace('_', ' ', (string) $order->status),
            '',
            'Customer Details',
            'Name: '.$order->customer_name,
            'Email: '.$order->customer_email,
            'Phone: '.$order->customer_phone,
            'Address: '.$order->delivery_address,
            'Payment: '.str_replace('_', ' ', (string) $order->payment_method),
        ];

        if ($order->notes) {
            $lines[] = 'Notes: '.$order->notes;
        }

        $lines[] = '';
        $lines[] = 'Items';

        foreach ($order->items as $item) {
            $lines[] = sprintf(
                '%s x%d - PHP %s',
                $item->item_name,
                $item->quantity,
                number_format((float) $item->line_total, 2)
            );
        }

        $lines[] = '';
        $lines[] = 'Subtotal: PHP '.number_format((float) $order->subtotal, 2);
        $lines[] = 'Delivery Fee: PHP '.number_format((float) $order->delivery_fee, 2);
        $lines[] = 'Total: PHP '.number_format((float) $order->total_amount, 2);

        return $this->buildPdfDocument($this->buildTextStream($lines));
    }

    protected function buildTextStream(array $lines): string
    {
        $stream = "BT\n/F1 12 Tf\n50 760 Td\n14 TL\n";

        foreach ($lines as $index => $line) {
            $stream .= '(' . $this->escapeText($line) . ") Tj\n";

            if ($index !== array_key_last($lines)) {
                $stream .= "T*\n";
            }
        }

        return $stream."ET";
    }

    protected function buildPdfDocument(string $content): string
    {
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            "<< /Length ".strlen($content)." >>\nstream\n".$content."\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf('%010d 00000 n ', $offset)."\n";
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }

    protected function escapeText(?string $value): string
    {
        $value ??= '';
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $value = preg_replace('/[^\x20-\x7E\n]/', ' ', $value) ?? $value;
        $value = str_replace(['\\', '(', ')'], ['\\\\', '\(', '\)'], $value);

        return str_replace("\n", ' ', $value);
    }
}
