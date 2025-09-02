<?php
enum InvoiceStatus {
    case Sent;
    case Paid;
    case Cancelled;
}

function printInvoiceStatus(InvoiceStatus $status) {
    print($status->name . "<br>");
}

printInvoiceStatus(InvoiceStatus::Sent);