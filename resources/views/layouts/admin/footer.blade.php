{{-- ============================= --}}
{{--        GLOBAL FOOTER          --}}
{{-- ============================= --}}
<footer class="mt-5 py-4 bg-white border-top shadow-sm fade-in">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">

        {{-- LEFT SIDE --}}
        <div class="text-center text-md-start mb-3 mb-md-0">
            <h6 class="fw-bold mb-0 text-primary">
                Sistem Layanan Mandiri Desa
            </h6>
            <small class="text-muted">
                © <span id="year"></span> Bina Desa — All Rights Reserved
            </small>
        </div>

        {{-- RIGHT SIDE SOCIAL ICONS --}}
        <div class="d-flex align-items-center gap-4 fs-5">

            <a href="https://instagram.com"
               target="_blank"
               class="text-primary"
               title="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>

            <a href="https://facebook.com"
               target="_blank"
               class="text-primary"
               title="Facebook">
                <i class="fa-brands fa-facebook"></i>
            </a>

            <a href="https://github.com"
               target="_blank"
               class="text-dark"
               title="Github">
                <i class="fa-brands fa-github"></i>
            </a>

        </div>

    </div>
</footer>

{{-- DYNAMIC YEAR --}}
<script>
    document.getElementById("year").innerText = new Date().getFullYear();
</script>

{{-- FLOATING WHATSAPP --}}
<a href="https://wa.me/6289524214721"
   target="_blank"
   id="whatsapp-float"
   title="Hubungi via WhatsApp">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
         alt="WhatsApp"
         width="44"
         height="44">
</a>

<style>
    #whatsapp-float {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 50%;
        padding: 10px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        z-index: 9999;
        transition: all 0.25s ease-in-out;
    }

    #whatsapp-float img {
        display: block;
    }

    #whatsapp-float:hover {
        transform: scale(1.12);
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.45);
    }
</style>
