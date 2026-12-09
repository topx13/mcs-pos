<footer class="mcs-footer"><div class="container"><div class="row g-4 pb-4">
 <div class="col-lg-5"><a class="navbar-brand mcs-brand footer-brand" href="<?= site_url('/') ?>" aria-label="MCS Computer & Security"><img src="<?= base_url('assets/images/logo-mcs-footer.webp') ?>" alt="MCS Computer & Security"></a><p class="footer-description mt-3">Solusi komputer, laptop, printer, CCTV, dan dukungan teknologi untuk kebutuhan personal maupun bisnis.</p></div>
 <div class="col-6 col-lg-3"><h3>Navigasi</h3><a href="<?= site_url('/#layanan') ?>">Layanan</a><a href="<?= site_url('/#produk') ?>">Produk</a><a href="<?= site_url('/#cek-servis') ?>">Cek servis</a></div>
 <div class="col-6 col-lg-4"><h3>Informasi</h3><p class="footer-description">Untuk informasi produk dan layanan, silakan hubungi tim MCS melalui kontak resmi yang tercantum pada bukti transaksi atau kanal komunikasi toko.</p></div>
 </div><div class="footer-bottom"><span>© <?= date('Y') ?> MCS Computer &amp; Security.</span><span>Technology made practical.</span></div></div></footer>

<style>
    .mcs-whatsapp-float {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1080;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px 12px 14px;
        border: 0;
        border-radius: 999px;
        background: #25D366;
        color: #fff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .20);
        font: 600 14px/1.2 Inter, sans-serif;
        text-decoration: none;
        transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
    }

    .mcs-whatsapp-float:hover,
    .mcs-whatsapp-float:focus-visible {
        background: #1ebe5d;
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, .24);
    }

    .mcs-whatsapp-float i {
        font-size: 25px;
        line-height: 1;
    }

    @media (max-width: 575.98px) {
        .mcs-whatsapp-float {
            right: 16px;
            bottom: 16px;
            width: 54px;
            height: 54px;
            justify-content: center;
            padding: 0;
        }

        .mcs-whatsapp-float .mcs-whatsapp-label {
            display: none;
        }

        .mcs-whatsapp-float i {
            font-size: 29px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .mcs-whatsapp-float {
            transition: none;
        }
    }
</style>

<a
    class="mcs-whatsapp-float"
    href="https://wa.me/6285179813321?text=Halo%20MCS%2C%20saya%20ingin%20bertanya%20tentang%20produk%20atau%20layanan."
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Hubungi MCS melalui WhatsApp"
    title="Chat WhatsApp MCS"
>
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
    <span class="mcs-whatsapp-label">Chat WhatsApp</span>
</a>
