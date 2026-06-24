<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parete Analytics - Premium Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        parete: {
                            dark: '#1F3A60',
                            primary: '#3582B8',
                            light: '#85B6D6',
                            bg: '#EDF3F6',
                            gold: '#F7CF59',
                        },
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], },
                }
            }
        }
    </script>
    <style>
        body { background-color: #f8fafc; color: #1e293b; overflow-x: hidden; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.06);
            border-color: rgba(53, 130, 184, 0.2);
        }

        .sidebar-item { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-item:hover {
            background: linear-gradient(90deg, rgba(53, 130, 184, 0.1) 0%, rgba(53, 130, 184, 0) 100%);
            transform: translateX(5px);
        }

        .active-nav {
            background: #1F3A60 !important;
            color: white !important;
            box-shadow: 0 10px 20px -5px rgba(31, 58, 96, 0.3);
        }

        .stat-icon { background: linear-gradient(135deg, #3582B8 0%, #1F3A60 100%); }
        .chart-container { position: relative; height: 320px; width: 100%; }
    </style>
</head>
<body class="flex min-h-screen p-4 gap-4">

    <aside class="w-72 glass-card p-8 flex flex-col h-[calc(100vh-2rem)] sticky top-4">
        <div class="mb-12">
            <img src="{{ asset('logo.png') }}" alt="Parete Logo" class="h-10 w-auto object-contain">
        </div>
        
        <nav class="space-y-4 flex-1">
            <a href="#" class="sidebar-item active-nav flex items-center gap-4 px-5 py-4 rounded-2xl font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="#" class="sidebar-item flex items-center gap-4 text-slate-400 hover:text-parete-primary px-5 py-4 rounded-2xl font-semibold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Data Warga
            </a>
            <a href="#" class="sidebar-item flex items-center gap-4 text-slate-400 hover:text-parete-primary px-5 py-4 rounded-2xl font-semibold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan
            </a>
        </nav>
        
        <div class="mt-auto pt-6 border-t border-slate-100">
            <div class="bg-gradient-to-br from-parete-primary to-parete-dark p-6 rounded-[2rem] text-white relative overflow-hidden group">
                <p class="text-xs font-bold opacity-70 uppercase mb-1">Help Center</p>
                <p class="text-sm font-semibold mb-4">Butuh bantuan teknis?</p>
                <button class="bg-parete-gold text-parete-dark px-4 py-2 rounded-xl text-xs font-extrabold hover:brightness-110 transition">Kontak Admin</button>
            </div>
        </div>
    </aside>

    <main class="flex-1 space-y-8 max-w-[1400px]">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 px-4 pt-4">
            <div>
                <h1 class="text-3xl font-extrabold text-parete-dark tracking-tight">Overview <span class="text-parete-primary">Analytics</span></h1>
                <p class="text-slate-400 font-medium">Selamat bertugas, <span class="text-slate-600">Admin RW 01</span></p>
            </div>

            <div class="flex items-center gap-4 bg-white p-2 rounded-[1.5rem] shadow-sm border border-slate-100">
                <div class="flex items-center gap-2 pl-4">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Lokasi:</span>
                    <select id="filterBlok" onchange="initProDashboard(this.value)" class="text-sm font-bold text-parete-dark outline-none cursor-pointer bg-transparent pr-4">
                        <option value="all">Seluruh Wilayah</option>
                        <option value="Blok A">Wilayah Blok A</option>
                        <option value="Blok B">Wilayah Blok B</option>
                        <option value="Blok C">Wilayah Blok C</option>
                        <option value="Blok D">Wilayah Blok D</option>
                    </select>
                </div>
                <div class="w-10 h-10 rounded-2xl bg-parete-bg flex items-center justify-center overflow-hidden border border-slate-100">
                    <img src="https://ui-avatars.com/api/?name=Admin+RW&background=EDF3F6&color=3582B8" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card p-8 flex flex-col justify-between group">
                <div class="flex justify-between items-start mb-4">
                    <div class="stat-icon w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-parete-primary/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-3 py-1 rounded-full">+2.4%</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 tracking-wide uppercase mb-1">Total Populasi</p>
                    <h2 class="text-5xl font-extrabold text-parete-dark tracking-tighter" id="total">0</h2>
                </div>
            </div>
            
            <div class="glass-card p-8 flex flex-col justify-between group">
                <div class="mb-4">
                    <p class="text-sm font-bold text-slate-400 tracking-wide uppercase mb-1">Warga Menetap</p>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-5xl font-extrabold text-parete-dark tracking-tighter" id="tetap">0</h2>
                        <span class="text-slate-300 font-bold">Jiwa</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="flex-1 bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div id="progressTetap" class="bg-parete-primary h-full w-0 transition-all duration-1000 ease-out shadow-[0_0_10px_rgba(53,130,184,0.3)]"></div>
                    </div>
                    <span class="text-xs font-black text-parete-primary" id="percTetap">0%</span>
                </div>
            </div>
            
            <div class="glass-card p-8 flex flex-col justify-between group">
                <div class="mb-4">
                    <p class="text-sm font-bold text-slate-400 tracking-wide uppercase mb-1">Warga Kontrak</p>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-5xl font-extrabold text-parete-dark tracking-tighter" id="kontrak">0</h2>
                        <span class="text-slate-300 font-bold">Jiwa</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="flex-1 bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div id="progressKontrak" class="bg-slate-400 h-full w-0 transition-all duration-1000 ease-out"></div>
                    </div>
                    <span class="text-xs font-black text-slate-400" id="percKontrak">0%</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold text-parete-dark mb-8">Status Keaktifan</h3>
                <div class="chart-container"><canvas id="barChartPro"></canvas></div>
            </div>
            
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold text-parete-dark mb-8">Demografi Usia</h3>
                <div class="chart-container"><canvas id="doughnutChartPro"></canvas></div>
            </div>
        </div>
    </main>

    <script>
        let barChart = null;
        let doughnutChart = null;

        const chartColors = {
            blue: '#3582B8',
            darkBlue: '#1F3A60',
            gold: '#F7CF59',
            green: '#10b981',
            gray: '#cbd5e1'
        };

        async function initProDashboard(blokValue = 'all') {
            try {
                const response = await fetch(`/api/stats/dashboard?blok=${blokValue}`);
                const data = await response.json();

                animateValue("total", parseInt(document.getElementById('total').innerText) || 0, data.summary.total, 1000);
                animateValue("tetap", parseInt(document.getElementById('tetap').innerText) || 0, data.summary.tetap, 1000);
                animateValue("kontrak", parseInt(document.getElementById('kontrak').innerText) || 0, data.summary.kontrak, 1000);
                
                const pTetap = data.summary.total > 0 ? (data.summary.tetap / data.summary.total) * 100 : 0;
                const pKontrak = data.summary.total > 0 ? (data.summary.kontrak / data.summary.total) * 100 : 0;
                
                document.getElementById('progressTetap').style.width = pTetap + '%';
                document.getElementById('progressKontrak').style.width = pKontrak + '%';
                document.getElementById('percTetap').innerText = Math.round(pTetap) + '%';
                document.getElementById('percKontrak').innerText = Math.round(pKontrak) + '%';

                if(barChart) barChart.destroy();
                const ctxBar = document.getElementById('barChartPro').getContext('2d');
                barChart = new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: data.status.map(i => i.status.toUpperCase()),
                        datasets: [{
                            data: data.status.map(i => i.total),
                            backgroundColor: chartColors.blue,
                            hoverBackgroundColor: chartColors.darkBlue,
                            borderRadius: 16,
                            barThickness: 40
                        }]
                    },
                    options: { maintainAspectRatio: false, plugins: { legend: { display: false } } }
                });

                if(doughnutChart) doughnutChart.destroy();
                const ctxDoughnut = document.getElementById('doughnutChartPro').getContext('2d');
                doughnutChart = new Chart(ctxDoughnut, {
                    type: 'doughnut',
                    data: {
                        labels: data.demografi.map(i => i.kategori),
                        datasets: [{
                            data: data.demografi.map(i => i.total),
                            backgroundColor: [chartColors.green, chartColors.blue, chartColors.gold],
                            borderWidth: 0,
                            hoverOffset: 15
                        }]
                    },
                    options: { maintainAspectRatio: false, cutout: '75%', plugins: { legend: { position: 'bottom' } } }
                });

            } catch (error) { console.error("Error:", error); }
        }

        function animateValue(id, start, end, duration) {
            const obj = document.getElementById(id);
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                obj.innerHTML = Math.floor(progress * (end - start) + start).toLocaleString();
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        }

        window.onload = () => initProDashboard();
    </script>
</body>
</html>