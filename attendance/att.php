<html>

<head>
    <title>Html-Qrcode Demo</title>

<body>
    <div id="qr-reader" style="width:500px"></div>
    <div id="qr-reader-results"></div>
</body>
<!-- <script src="/html5-qrcode.min.js"></script> -->
<script src="att.js"></script>
<script>
    const html5QrCode = new Html5Qrcode("qr-reader");
    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        /* handle success */
        alert(decodedText, decodedResult);
    };
    const config = {
        fps: 10,
        qrbox: {
            width: 250,
            height: 250
        }
    };

    // If you want to prefer front camera
    // html5QrCode.start({
    //     facingMode: "user"
    // }, config, qrCodeSuccessCallback);

    // If you want to prefer back camera
    html5QrCode.start({
        facingMode: "environment"
    }, config, qrCodeSuccessCallback);

    // Select front camera or fail with `OverconstrainedError`.
    // html5QrCode.start({
    //     facingMode: {
    //         exact: "user"
    //     }
    // }, config, qrCodeSuccessCallback);

    // // Select back camera or fail with `OverconstrainedError`.
    // html5QrCode.start({
    //     facingMode: {
    //         exact: "environment"
    //     }
    // }, config, qrCodeSuccessCallback);



    // function docReady(fn) {
    //     // see if DOM is already available
    //     if (document.readyState === "complete" ||
    //         document.readyState === "interactive") {
    //         // call on next available tick
    //         setTimeout(fn, 1);
    //     } else {
    //         document.addEventListener("DOMContentLoaded", fn);
    //     }
    // }

    // docReady(function() {
    //     var resultContainer = document.getElementById('qr-reader-results');
    //     var lastResult, countResults = 0;

    //     function onScanSuccess(decodedText, decodedResult) {
    //         if (decodedText !== lastResult) {
    //             ++countResults;
    //             lastResult = decodedText;
    //             // Handle on success condition with the decoded message.
    //             alert(`Scan result ${decodedText}`, decodedResult);
    //         }
    //     }

    //     var html5QrcodeScanner = new Html5QrcodeScanner(
    //         "qr-reader", {
    //             fps: 10,
    //             qrbox: 250
    //         });
    //     html5QrcodeScanner.render(onScanSuccess);
    // });
</script>
</head>

</html>