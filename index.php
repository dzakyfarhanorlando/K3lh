<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring K3LH & 5R Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<!-- Line 12: Background styling -->
<body class="bg-slate-100 font-['Inter'] pb-10 bg-cover bg-fixed bg-center" 
      style="background-image: linear-gradient(rgba(241, 245, 249, 0.85), rgba(241, 245, 249, 0.85)), url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=2072&auto=format&fit=crop');">

    <!-- Header -->
    <nav class="bg-indigo-900/90 backdrop-blur-md text-white p-6 shadow-md mb-6 sticky top-0 z-50">
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">DASHBOARD AUDIT 5R</h1>
                <p class="text-xs text-indigo-300">Monitoring K3LH Studio RPL</p>
            </div>
            <div id="status-badge" class="bg-red-500 px-3 py-1 rounded-full text-xs font-bold animate-pulse">
                AUDIT BERLANGSUNG
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4">
        
        <!-- Score Card -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-sm border border-slate-200 mb-6 text-center">
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-widest mb-2">Skor Kepatuhan Studio</h2>
            <div id="score-text" class="text-5xl font-black text-indigo-600 mb-4">0%</div>
            <div class="w-full bg-slate-200/50 rounded-full h-3">
                <div id="progress-bar" class="bg-indigo-600 h-3 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>

        <form id="auditForm" class="space-y-4">
            
            <!-- RINGKAS -->
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-xl border-l-4 border-orange-500 shadow-sm">
                <h3 class="font-bold text-orange-700">1. RINGKAS (Seiri)</h3>
                <p class="text-xs text-slate-500 mb-3">Memilah barang yang diperlukan & tidak.</p>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" class="audit-item w-5 h-5 rounded text-indigo-600">
                    <span class="text-sm">Kabel yang rusak/tidak terpakai sudah disingkirkan.</span>
                </label>
            </div>

            <!-- RAPI -->
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-xl border-l-4 border-blue-500 shadow-sm">
                <h3 class="font-bold text-blue-700">2. RAPI (Seiton)</h3>
                <p class="text-xs text-slate-500 mb-3">Menata peralatan sesuai tempatnya.</p>
                <div class="space-y-3">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" class="audit-item w-5 h-5 rounded text-indigo-600">
                        <span class="text-sm">Kabel tertata rapi (Management Cable) & tidak melintang.</span>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" class="audit-item w-5 h-5 rounded text-indigo-600">
                        <span class="text-sm">Posisi monitor & kursi sudah ergonomis (Sejajar mata).</span>
                    </label>
                </div>
            </div>

            <!-- RESIK -->
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-xl border-l-4 border-green-500 shadow-sm">
                <h3 class="font-bold text-green-700">3. RESIK (Seiso)</h3>
                <p class="text-xs text-slate-500 mb-3">Membersihkan lingkungan kerja.</p>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" class="audit-item w-5 h-5 rounded text-indigo-600">
                    <span class="text-sm">Area bawah meja & colokan listrik bebas dari debu.</span>
                </label>
            </div>

            <!-- RAWAT & RAJIN -->
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-xl border-l-4 border-purple-500 shadow-sm">
                <h3 class="font-bold text-purple-700">4 & 5. RAWAT & RAJIN</h3>
                <p class="text-xs text-slate-500 mb-3">Standarisasi dan kebiasaan.</p>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" class="audit-item w-5 h-5 rounded text-indigo-600">
                    <span class="text-sm">Terdapat label peringatan K3LH di area studio.</span>
                </label>
            </div>

            <button type="button" onclick="simpanLaporan()" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl hover:bg-indigo-700 shadow-lg transition-all active:scale-95">
                SIMPAN HASIL AUDIT
            </button>
        </form>
    </main>

    <script>
        const checkboxes = document.querySelectorAll('.audit-item');
        const progressBar = document.getElementById('progress-bar');
        const scoreText = document.getElementById('score-text');

        // Logika update progress bar secara real-time
        checkboxes.forEach(box => {
            box.addEventListener('change', () => {
                const checked = document.querySelectorAll('.audit-item:checked').length;
                const total = checkboxes.length;
                const percent = Math.round((checked / total) * 100);
                
                progressBar.style.width = percent + '%';
                scoreText.innerText = percent + '%';

                if(percent === 100) scoreText.className = "text-5xl font-black text-green-600 mb-4";
                else scoreText.className = "text-5xl font-black text-indigo-600 mb-4";
            });
        });

        // Line 115: Fungsi Simpan ke XAMPP
        function simpanLaporan() {
            const skor = scoreText.innerText;
            
            // Persiapkan data untuk dikirim ke simpan.php
            const formData = new FormData();
            formData.append('skor', skor);

            fetch('simpan.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert("Hasil Audit: " + skor + "\nStatus: " + data);
            })
            .catch(error => {
                alert("Gagal menyimpan! Pastikan XAMPP (Apache) sudah menyala.");
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>