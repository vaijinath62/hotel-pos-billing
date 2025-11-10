<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thermal Printer Receipt</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .receipt {
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            background: white;
            padding: 5mm;
            font-size: 11px;
            border: 1px solid #000;
        }
        
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
            padding-bottom: 5px;
            border-bottom: 1px solid #000;
        }
        
        .subtitle {
            text-align: center;
            font-size: 10px;
            margin: 5px 0;
            line-height: 1.3;
        }
        
        .info {
            text-align: center;
            font-size: 9px;
            margin: 3px 0;
        }
        
        .info-row {
            font-size: 9px;
            margin: 3px 0;
            display: block;
            width: 100%;
            overflow: hidden;
        }
        
        .info-left {
            float: left;
            text-align: left;
        }
        
        .info-right {
            float: right;
            text-align: right;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
            clear: both;
        }
        
        .divider-solid {
            border-top: 1px solid #000;
            margin: 8px 0;
            clear: both;
        }
        
        .bill-no {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            margin: 5px 0;
            padding: 3px 0;
        }
        
        .items-table {
            width: 100%;
            font-size: 10px;
            border-collapse: collapse;
            margin: 5px 0;
        }
        
        .items-table thead {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        
        .items-table th {
            text-align: left;
            padding: 3px 2px;
            font-weight: bold;
            font-size: 9px;
        }
        
        .items-table td {
            text-align: left;
            padding: 3px 2px;
            font-size: 10px;
            border-bottom: 1px dashed #000;
        }
        
        .items-table th:nth-child(2),
        .items-table th:nth-child(3),
        .items-table th:nth-child(4),
        .items-table td:nth-child(2),
        .items-table td:nth-child(3),
        .items-table td:nth-child(4) {
            text-align: right;
        }
        
        .items-table tr:last-child td {
            border-bottom: none;
        }
        
        .totals {
            margin-top: 5px;
            text-align: right;
            font-size: 10px;
            padding: 2px 0;
        }
        
        .totals-bold {
            margin-top: 5px;
            text-align: right;
            font-size: 11px;
            font-weight: bold;
            padding: 3px 0;
            border-top: 1px solid #000;
        }
        
        .footer {
            text-align: center;
            font-size: 9px;
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px dashed #000;
        }
        
        .footer p {
            margin: 2px 0;
        }
        
        .qr-section {
            text-align: center;
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px dashed #000;
        }
        
        .qr-label {
            font-size: 9px;
            margin-bottom: 5px;
        }
        
        .qr-code {
            width: 100px !important;
            height: 100px !important;
            max-width: 100px !important;
            max-height: 100px !important;
            display: block;
            margin: 0 auto;
            border: 1px solid #000;
        }

        /* Print-specific styles for thermal printers */
        @media print {
            @page {
                size: auto;
                margin: 0;
            }
            
            body {
                margin: 0;
                padding: 0;
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                width: 100%;
            }
            
            .receipt {
                width: 100%;
                max-width: 80mm;
                margin: 0 auto;
                padding: 2mm;
                border: 1px solid #000;
                box-shadow: none;
                page-break-after: avoid;
                page-break-inside: avoid;
            }
            
            .title {
                border-bottom: 1px solid #000;
            }
            
            .divider,
            .divider-solid {
                border-top: 1px solid #000;
            }
            
            .items-table thead {
                border-top: 1px solid #000;
                border-bottom: 1px solid #000;
            }
            
            .items-table td {
                border-bottom: 1px dashed #000;
            }
            
            .totals-bold {
                border-top: 1px solid #000;
            }
            
            .footer {
                border-top: 1px dashed #000;
            }
            
            .qr-section {
                border-top: 1px dashed #000;
            }
            
            .qr-code {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* Force print borders and colors */
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="title">Hotel Name</div>
        <div class="subtitle">Address<br>6 M.G. Road, Pune - 411 001</div>
        
        <div class="info-row">
            <span class="info-left">GSTIN: 27360011875</span>
            <span class="info-right">Mob: 1234567890</span>
        </div>
        
        <div class="info-row">
            <span class="info-left">Date: <?php echo date('d/m/y'); ?></span>
            <span class="info-right">Time: <?php echo date('H:i:s'); ?></span>
        </div>
        
        <div class="divider-solid"></div>
        
        <div class="bill-no">Bill No: <?php echo isset($bill_details[0]['bill_no']) ? $bill_details[0]['bill_no'] : 'N/A'; ?></div>
        
        <div class="divider"></div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th>QTY</th>
                    <th>RATE</th>
                    <th>AMT</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sub_total = 0;
                    $count = count($bill_details);
                    $index = 0;
                    foreach($bill_details as $bill){
                        $index++;
                        $total = $bill['quantity'] * $bill['menu_rate'];
                        $sub_total += $total;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($bill['menu_name']); ?></td>
                    <td><?php echo $bill['quantity']; ?></td>
                    <td><?php echo number_format($bill['menu_rate'], 0); ?></td>
                    <td><?php echo number_format($total, 0); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        
        <div class="divider"></div>
        
        <div class="totals">
            <strong>Sub-Total: <?php echo number_format($sub_total, 0); ?></strong>
        </div>
        
        <div class="info-row">
            <span class="info-left"></span>
            <span class="info-right">SGST(2.5%): <?php echo number_format(($sub_total * 2.5) / 100, 2); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-left"></span>
            <span class="info-right">CGST(2.5%): <?php echo number_format(($sub_total * 2.5) / 100, 2); ?></span>
        </div>
        
        <?php 
            $sgst = ($sub_total * 2.5) / 100;
            $cgst = ($sub_total * 2.5) / 100;
            $total_amt = $sub_total + $sgst + $cgst;
        ?>
        
        <div class="totals-bold">
            Total Amount: <?php echo number_format($total_amt, 0); ?>
        </div>
        
        <div class="divider"></div>
        
        <div class="footer">
            <p>Order once given will not be cancelled</p>
            <p>Timing: 9:30 A.M. to 9:30 P.M.</p>
            <p style="font-weight: bold; margin-top: 5px;">Thank You Visit Again!</p>
            <p>Software By Flairbyte Tech. - 9552529424</p>
        </div>
        
        <div class="qr-section">
            <div class="qr-label">Scan to Pay</div>
            <img src="<?php echo base_url('assets/images/qrcode_localhost.png'); ?>" 
                 alt="QR Code" 
                 class="qr-code"
                 onerror="this.style.display='none';">
        </div>
    </div>
    <script>
        // NOTE: Browsers cannot completely bypass the print dialog for security reasons.
        // This script triggers the print dialog immediately. To minimize interaction:
        // 1. Set your thermal printer as the default printer in Windows
        // 2. In browser print settings, enable "Print using system dialog" (if available)
        // 3. Configure printer to print directly without preview
        
        (function() {
            var printTriggered = false;

            function closeAfterPrint() {
                try { 
                    setTimeout(function() {
                        window.close(); 
                    }, 500);
                } catch (e) {
                    try {
                        window.location.href = 'about:blank';
                    } catch (e2) {}
                }
            }

            function triggerPrint() {
                if (printTriggered) return;
                printTriggered = true;
                
                try {
                    // Try to use Print API if available (Chrome/Edge)
                    if (navigator.print && typeof navigator.print === 'function') {
                        navigator.print();
                    } else {
                        // Standard print dialog (will always show)
                        window.print();
                    }
                } catch (e) {
                    console.error('Print failed:', e);
                    // Fallback
                    window.print();
                }
            }

            // Handle print completion
            if ('onafterprint' in window) {
                window.onafterprint = function() {
                    setTimeout(closeAfterPrint, 300);
                };
            }

            // Listen for print media query changes
            var mediaQueryList = window.matchMedia('print');
            if (mediaQueryList && mediaQueryList.addEventListener) {
                mediaQueryList.addEventListener('change', function(mql) {
                    if (!mql.matches && printTriggered) {
                        setTimeout(closeAfterPrint, 300);
                    }
                });
            }

            // Trigger print immediately when ready
            if (document.readyState === 'complete' || document.readyState === 'interactive') {
                setTimeout(triggerPrint, 50);
            } else {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(triggerPrint, 100);
                });
            }

            // Fallback
            window.addEventListener('load', function() {
                setTimeout(function() {
                    if (!printTriggered) {
                        triggerPrint();
                    }
                }, 150);
            });
        })();
    </script>
</body>
</html>
