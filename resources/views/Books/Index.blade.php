<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books with QR Code</title>
</head>
<body>

<h1>Book Collection</h1>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <h3>Arduino Basics</h3>
    <p>Learn Arduino programming</p>

    {!! QrCode::size(150)->generate('https://www.makerspaces.com/wp-content/uploads/2017/02/Arduino-For-Beginners-REV2.pdf') !!}

    <p>Scan to open book</p>
</div>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <h3>Web Development</h3>
    <p>HTML, CSS, JavaScript</p>

    {!! QrCode::size(150)->generate('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf') !!}

    <p>Scan to open book</p>
</div>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <h3>IoT Guide</h3>
    <p>ESP32 and Sensors</p>

    {!! QrCode::size(150)->generate('https://example.com') !!}

    <p>Scan to open book</p>
</div>

</body>
</html>