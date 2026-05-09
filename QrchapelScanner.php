<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Chapel Attendance</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <style>
        .result {
            background-color: green;
            color: #fff;
            padding: 20px;
        }
        .row {
            display: flex;
        }
    </style>
</head>
<body>
    <div style="margin-left: 20%; margin-top:7%; width: 50%;">
        <script src="Qr.js"></script>
        <div class="row">
            <div class="col">
                <div style="width:600px;" id="reader"></div>
            </div>
            <audio id="myAudio1">
                <source src="success.mp3" type="audio/ogg">
            </audio>
            <audio id="myAudio2">
                <source src="failes.mp3" type="audio/ogg">
            </audio>
            <script>
                var x = document.getElementById("myAudio1");
                var x2 = document.getElementById("myAudio2");
                function showHint(str) {
                    if (str.length == 0) {
                        document.getElementById("txtHint").innerHTML = "";
                        return;
                    } else {
                        var xmlhttp = new XMLHttpRequest();
                        xmlhttp.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                document.getElementById("txtHint").innerHTML = this.responseText;
                            }
                        };
                        xmlhttp.open("GET", "chapel_status.php?q=" + str, true);
                        xmlhttp.send();
                    }
                }

                function playAudio() {
                    x.play();
                }
            </script>
            <div class="col" style="padding:30px;">
                <form action="">
                    <!-- Display welcome message -->
                    <h2><span id="txtHint"></span></h2>
                    <input type="text" name="start" class="input" id="result" onkeyup="showHint(this.value)" placeholder="result here" readonly="" hidden>
                </form>
            </div>
        </div>
        <script type="text/javascript">
            function onScanSuccess(qrCodeMessage) {
                document.getElementById("result").value = qrCodeMessage;
                showHint(qrCodeMessage);
                playAudio();
            }
            function onScanError(errorMessage) {
                // Handle scan error
            }
            var html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", { fps: 10, qrbox: 400 });
            html5QrcodeScanner.render(onScanSuccess, onScanError);
        </script>
    </div>
</body>
</html>