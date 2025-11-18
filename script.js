fetch("list_payments.php")
    .then(response => response.text())
    .then(data => {
        document.getElementById("payments").innerHTML = data;
    });