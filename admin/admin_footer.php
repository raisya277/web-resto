</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 600, once: true });

    // Mobile sidebar toggle
    const sb = document.getElementById('sidebar');
    const sbToggle = document.getElementById('sidebar-toggle');
    if (sb && sbToggle) {
        sbToggle.addEventListener('click', () => sb.classList.toggle('active'));
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 768 && !sb.contains(e.target) && e.target !== sbToggle && !sbToggle.contains(e.target)) {
                sb.classList.remove('active');
            }
        });
    }

    // Konfirmasi hapus dengan SweetAlert
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            const nama = this.dataset.nama || 'item ini';
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Anda akan menghapus "${nama}". Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((r) => { if (r.isConfirmed) window.location.href = url; });
        });
    });

    // Auto-dismiss flash messages
    setTimeout(() => {
        document.querySelectorAll('.flash-msg').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        });
    }, 4000);
</script>
</body>
</html>
