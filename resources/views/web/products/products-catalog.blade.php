
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

        .pdf-container {
            width: 100%;
            height: 100dvh;
            height: 100vh;
        }

        .pdf-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        @supports (height: 100dvh) {
            .pdf-container {
                height: 100dvh;
            }
        }
    </style>
</head>

<body>

    <div class="pdf-container">
        <iframe
            src="{{ asset('products-catalog/indome-furnitures-products.pdf') }}#view=FitH"
            allowfullscreen>
        </iframe>
    </div>

</body>
</html>
