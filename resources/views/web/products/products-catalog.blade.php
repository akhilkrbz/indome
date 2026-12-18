
<!DOCTYPE html>
<html>
<head>
    <title>Product Catalogue</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        iframe {
            width: 100%;
            height: 100vh;
            border: none;
            display: block;
        }
    </style>
</head>

<body>
    <iframe
    src="{{ asset('products-catalog/indome-furnitures-products.pdf') }}#view=FitH"
    style="width:100%; height:100vh; border:0;">
    </iframe>
</body>
</html>
