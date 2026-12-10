<script>
    // Perbarui progres kartu kampanye secara real-time (tiap 8 detik)
    async function segarkanKartu() {
        try {
            const r = await fetch('{{ url('/api/kampanye') }}', { headers: { Accept: 'application/json' } });
            const list = await r.json();
            list.forEach(k => {
                const el = document.querySelector(`[data-kampanye="${k.id}"]`);
                if (!el) return;
                const pct = k.target_dana > 0 ? Math.min(100, Math.round(k.dana_terkumpul / k.target_dana * 100)) : 0;
                el.querySelector('[data-terkumpul]').textContent = rupiah(k.dana_terkumpul);
                el.querySelector('[data-pct]').textContent = pct + '%';
                el.querySelector('[data-bar]').style.width = pct + '%';
            });
        } catch (e) { /* abaikan, coba lagi nanti */ }
    }
    setInterval(segarkanKartu, 8000);
</script>
