    <!-- Back to Top Removed -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Plugins -->
    <!-- Assuming these libraries exist in lib/ -->
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js?v=<?= time(); ?>"></script>
    
    <script>
        // Custom Script untuk Navbar Shrink
        $(window).scroll(function () {
            if ($(this).scrollTop() > 45) {
                $('.navbar').addClass('shadow-sm').css('background', 'rgba(255, 255, 255, 0.95)');
            } else {
                $('.navbar').removeClass('shadow-sm').css('background', '#fff');
            }
        });
    </script>
</body>
</html>
