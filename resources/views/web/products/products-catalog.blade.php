
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indome Furnitures - Product Catalogue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #525659;
            font-family: Arial, sans-serif;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #323639;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .toolbar button {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        #pages {
            width: 100%;
            padding: 10px 0;
        }

        .pdf-page {
            margin: 0 auto 12px;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .pdf-page canvas {
            display: block;
            max-width: 100%;
            height: auto;
            background: white;
        }

        #loading {
            color: white;
            text-align: center;
            padding: 30px;
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <button onclick="changeZoom(-0.2)">−</button>
        <span id="zoom">100%</span>
        <button onclick="changeZoom(0.2)">+</button>
    </div>

    <div id="loading">Loading catalogue...</div>

    <div id="pages"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <script>
        const pdfUrl = "{{ asset('products-catalog/indome-furnitures-products.pdf') }}";

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null;
        let zoomLevel = 1;
        let baseScale = 1;

        async function loadPDF() {
            try {
                pdfDoc = await pdfjsLib.getDocument(pdfUrl).promise;

                document.getElementById('loading').style.display = 'none';

                await renderPDF();

            } catch (error) {
                document.getElementById('loading').innerHTML =
                    'Unable to load PDF. Please check the PDF URL and server permissions.';

                console.error(error);
            }
        }

        async function renderPDF() {
            const container = document.getElementById('pages');

            container.innerHTML = '';

            const availableWidth = container.clientWidth - 16;

            const firstPage = await pdfDoc.getPage(1);
            const originalViewport = firstPage.getViewport({ scale: 1 });

            baseScale = availableWidth / originalViewport.width;

            for (let pageNumber = 1; pageNumber <= pdfDoc.numPages; pageNumber++) {

                const page = await pdfDoc.getPage(pageNumber);

                const scale = baseScale * zoomLevel;

                const viewport = page.getViewport({ scale });

                const pixelRatio = window.devicePixelRatio || 1;

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');

                canvas.width = viewport.width * pixelRatio;
                canvas.height = viewport.height * pixelRatio;

                canvas.style.width = viewport.width + 'px';
                canvas.style.height = viewport.height + 'px';

                const pageDiv = document.createElement('div');
                pageDiv.className = 'pdf-page';

                pageDiv.appendChild(canvas);
                container.appendChild(pageDiv);

                await page.render({
                    canvasContext: context,
                    viewport: viewport,
                    transform: [pixelRatio, 0, 0, pixelRatio, 0, 0]
                }).promise;
            }

            document.getElementById('zoom').innerText =
                Math.round(zoomLevel * 100) + '%';
        }

        function changeZoom(value) {
            zoomLevel = Math.max(0.5, Math.min(3, zoomLevel + value));
            renderPDF();
        }

        let resizeTimer;

        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(function () {
                renderPDF();
            }, 300);
        });

        loadPDF();
    </script>

</body>
</html>
