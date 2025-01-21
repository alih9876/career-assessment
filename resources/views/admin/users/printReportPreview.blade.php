<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Report</title>
</head>
<body>

<div id="printContent" style="">
    {!! $previewHtml !!}
</div>

<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
<script>
    $(document).ready(function () {
        setTimeout(() => {
        printPage();
    }, 2000);
    });
    // setTimeout(() => {
    //     printPage();
    // }, 2000);
   
    function printPage() {
        var printContent = document.getElementById("printContent").innerHTML;
        var originalContent = document.body.innerHTML;

        document.body.innerHTML = printContent;

        window.print();

        document.body.innerHTML = originalContent;
    }
</script>
</body>
</html>