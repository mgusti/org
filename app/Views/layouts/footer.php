<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <div class="logo-icon">&#9670;</div>
                    <span><?= $org_name ?? 'Organisasi' ?></span>
                </div>
                <p class="footer-desc">
                    Membangun komunitas yang kuat, menciptakan dampak nyata, dan menginspirasi perubahan positif untuk masa depan yang lebih baik.
                </p>
            </div>

            <div>
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang Kami</a></li>
                    <li><a href="#program">Program</a></li>
                    <li><a href="#tim">Tim Kami</a></li>
                </ul>
            </div>

            <div>
                <h4>Program</h4>
                <ul>
                    <li><a href="#">Pengembangan SDM</a></li>
                    <li><a href="#">Sosial & Lingkungan</a></li>
                    <li><a href="#">Edukasi Digital</a></li>
                    <li><a href="#">Riset & Inovasi</a></li>
                </ul>
            </div>

            <div>
                <h4>Kontak</h4>
                <ul>
                    <li>&#9993; info@organisasi.id</li>
                    <li>&#9742; +62 812-3456-7890</li>
                    <li>&#9872; Jl. Contoh No. 123, Kota</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= $org_name ?? 'Organisasi' ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Main JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
