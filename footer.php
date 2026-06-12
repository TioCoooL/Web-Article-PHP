<hr class="m-0">
    <br>
<footer class="bg-light py-4 mt-5">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-md-3">
                    <p>Copyright ©2024 <b>Website</b>. All rights reserved.</p>
                </div>
                <div class="col-md-3">
                    <p>Call us <b>+123 456789</b></p>
                </div>
                <div class="col-md-3">
                    <b>Email</b>
                    <p>machung.ac.id</p>
                </div>
                <div class="col-md-3">
                    <b>Address</b>
                    <p>Villa Puncak Tidar Blok N No.1, Karangwidoro, Kec. Dau, Malang, Jawa Timur 65151.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let idleTime = 0;
        function resetTimer() {
            idleTime = 0;
        }
        document.addEventListener("mousemove", resetTimer);
        document.addEventListener("mousedown", resetTimer);
        document.addEventListener("keypress", resetTimer);
        document.addEventListener("scroll", resetTimer);
        document.addEventListener("touchstart", resetTimer);

        setInterval(function () {
            idleTime++;
            if (idleTime >= 30) {
                alert("Anda telah logout otomatis karena tidak ada aktivitas selama 30 menit.");
                window.location.href = "logout.php";
            }
        }, 60000);
    </script>
</body>
</html>