 <footer class="footer_section">
     <div class="container">
         <div class="row">
             <div class="col-md-4 footer-col">
                 <div class="footer_contact">
                     <h4>
                         Contact Us
                     </h4>
                     <div class="contact_link_box">
                         <a href="#">
                             <i class="fa fa-map-marker" aria-hidden="true"></i>
                             <span>
                                 Magelang, Central Java
                             </span>
                         </a>
                         <a href="https://wa.me/6285786257585" target="_blank">
                             <i class="fa fa-phone" aria-hidden="true"></i>
                             <span>
                                 Call +62 857-8625-7585
                             </span>
                         </a>
                         <a href="mailto:ganapurbakusuma86@gmail.com">
                             <i class="fa fa-envelope" aria-hidden="true"></i>
                             <span>
                                 ganapurbakusuma86@gmail.com
                             </span>
                         </a>
                     </div>
                 </div>
             </div>
             <div class="col-md-4 footer-col">
                 <div class="footer_detail">
                     <a href="{{ route('home') }}" class="footer-logo">
                         QMam
                     </a>
                     <p>
                         QMam is a digital restaurant platform that integrates QR technology, menu ordering, and payment
                         systems — providing a seamless and efficient dining experience.
                     </p>
                     <div class="footer_social">
                         <a href="#">
                             <i class="fa fa-github" aria-hidden="true"></i>
                         </a>
                         <a href="https://ganapurba.vercel.app" target="_blank">
                             <i class="fa fa-globe" aria-hidden="true"></i>
                         </a>
                         <a href="https://linkedin.com/in/ganapurba" target="_blank">
                             <i class="fa fa-linkedin" aria-hidden="true"></i>
                         </a>
                         <a href="https://instagram.com/gana_purba" target="_blank">
                             <i class="fa fa-instagram" aria-hidden="true"></i>
                         </a>
                     </div>
                 </div>
             </div>
             <div class="col-md-4 footer-col">
                 <h4>
                     Opening Hours
                 </h4>
                 <p>
                     Everyday
                 </p>
                 <p>
                     10.00 Am -10.00 Pm
                 </p>
             </div>
         </div>
         <div class="footer-info">
             <p>
                 &copy; <span id="displayYear"></span> All Rights Reserved By
                 <a href="{{ route('home') }}">QMam</a>
             </p>
         </div>
     </div>
 </footer>

 <!-- jQery -->
 <script src="{{ asset('template/fe/js/jquery-3.4.1.min.js') }}"></script>
 <!-- popper js -->
 <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
     integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
 </script>
 <!-- bootstrap js -->
 <script src="{{ asset('template/fe/js/bootstrap.js') }}"></script>
 <!-- owl slider -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
 <!-- isotope js -->
 <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
 <!-- nice select -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
 <!-- custom js -->
 <script src="{{ asset('template/fe/js/custom.js') }}"></script>
 <!-- Google Map -->
 <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
 </script>
 <!-- End Google Map -->
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Order Confirmed',
                text: "{{ session('success') }}",
                confirmButtonColor: '#ffc107'
            });
        </script>
    @endif

 <script>
    function updateCartBadge(count) {
    const badge = document.getElementById('cart-count');
    if (!badge) return;
    badge.innerText = count;
    badge.style.display = count > 0 ? 'inline-block' : 'none';
}
 </script>
 </body>

 </html>
