<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Print</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 12px;
        }
        
        .barcode-label {
            width: min(360px, 100%);
            text-align: center;
            padding: 16px;
            border: 1px solid #000;
            background: white;
        }
        
        .barcode-image {
            width: 100%;
            margin: 8px auto;
            display: flex;
            justify-content: center;
        }
        
        .barcode-image img,
        .barcode-image svg {
            display: block;
            width: auto;
            max-width: 100%;
            height: auto;
        }
        
        .barcode-number {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 8px 0 2px;
            font-family: 'Courier New', monospace;
            overflow-wrap: anywhere;
        }
        
        @media print {
            @page {
                margin: 5mm;
            }

            body {
                padding: 0;
                min-height: 0;
                display: block;
            }
            
            .barcode-label {
                width: 64mm;
                border: none;
                box-shadow: none;
                margin: 0;
                padding: 2mm;
            }

            .barcode-image {
                width: 58mm;
                max-width: 100%;
                margin: 1mm auto;
            }

            .barcode-image img,
            .barcode-image svg {
                width: auto;
                max-width: 100%;
            }

            .barcode-number {
                font-size: 10pt;
                margin-top: 2mm;
            }
        }
    </style>
</head>
<body>
    <div class="barcode-label">
        <div class="barcode-image">
            {!! $barcodeSvg !!}
        </div>
        <div class="barcode-number">{{ $barcode }}</div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
