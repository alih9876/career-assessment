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

<script>
    // $(document).ready(function () {
      
    // });
    setTimeout(() => {
        printPage();
    }, 2000);
   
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