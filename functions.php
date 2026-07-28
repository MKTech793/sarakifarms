<?php

function generateTracking()
{
    return "SAR" . rand(100000,999999);
}

function generateInvoice()
{
    return "INV-" . date("Ymd") . "-" . rand(1000,9999);
}

?>

function generateInvoice()
{
    return "INV-" . date("Ymd") . "-" . rand(1000,9999);
}