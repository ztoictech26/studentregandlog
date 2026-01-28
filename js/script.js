document.getElementById("enrollForm").addEventListener("submit", function(e) {
    e.preventDefault();

    fetch("php/enroll.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => res.text())
    .then(data => {
        if (data === "success") {
            document.getElementById("msg").innerText =
                "Enrollment successful! Redirecting to login...";
            setTimeout(() => {
                window.location.href = "index.html";
            }, 2000);
        } else {
            alert(data);
        }
    });
});
