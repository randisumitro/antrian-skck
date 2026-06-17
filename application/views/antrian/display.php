<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian SKCK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a5276 0%, #2980b9 100%);
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .header-display {
            background: rgba(0,0,0,0.2);
            padding: 20px;
            text-align: center;
        }
        .header-display h1 {
            font-size: 3rem;
            font-weight: bold;
            margin: 0;
        }
        .header-display p {
            font-size: 1.3rem;
            margin: 5px 0 0 0;
        }
        .main-display {
            padding: 30px;
        }
        .antrian-box {
            background: white;
            color: #1a5276;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .antrian-box h3 {
            font-size: 2rem;
            color: #666;
            margin-bottom: 10px;
        }
        .antrian-number {
            font-size: 8rem;
            font-weight: bold;
            color: #e74c3c;
            line-height: 1;
            margin: 20px 0;
        }
        .loket-number {
            font-size: 2.5rem;
            color: #27ae60;
            font-weight: bold;
        }
        .waiting-list {
            background: rgba(255,255,255,0.95);
            color: #333;
            border-radius: 15px;
            padding: 25px;
            height: 100%;
        }
        .waiting-list h4 {
            color: #1a5276;
            border-bottom: 3px solid #1a5276;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .queue-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.3rem;
        }
        .queue-number {
            font-weight: bold;
            color: #1a5276;
            font-size: 1.5rem;
        }
        .queue-status {
            font-size: 0.9rem;
            padding: 5px 15px;
            border-radius: 20px;
        }
        .status-waiting {
            background: #f39c12;
            color: white;
        }
        .footer-display {
            background: rgba(0,0,0,0.2);
            padding: 15px;
            text-align: center;
            font-size: 1.1rem;
        }
        .datetime {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .marquee-container {
            background: rgba(0,0,0,0.3);
            padding: 15px;
            font-size: 1.3rem;
        }
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.5; }
        }
        .calling {
            animation: blink 1s infinite;
        }
        .stats-box {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header-display">
        <h1><i class="fas fa-id-card me-3"></i>SISTEM ANTRIAN SKCK</h1>
        <p>POLRES SIMALUNGUN - PELAYANAN PRIMA UNTUK MASYARAKAT</p>
    </div>

    <div class="marquee-container">
        <marquee behavior="scroll" direction="left">
            Persyaratan SKCK: Fotokopi KTP, Fotokopi KK, Pas foto 3x4 latar merah (2 lembar), 
            SKCK lama (jika perpanjangan), Pembayaran PNBP Rp 30.000 | 
            Jam Pelayanan: Senin-Jumat 08.00-15.00 WIB |
            Mohon menunggu panggilan dengan sabar - Terima kasih atas kunjungan Anda
        </marquee>
    </div>

    <div class="main-display">
        <div class="row">
            <!-- Antrian yang Sedang Dipanggil -->
            <div class="col-lg-5">
                <div class="antrian-box calling" id="current-call">
                    <h3><i class="fas fa-bullhorn me-2"></i>ANTRIAN DIPANGGIL</h3>
                    <div class="antrian-number" id="current-number">---</div>
                    <div class="loket-number">
                        <i class="fas fa-desktop me-2"></i>LOKET <span id="current-loket">-</span>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-4">
                        <div class="stats-box">
                            <div class="stats-number" id="stat-total">0</div>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stats-box">
                            <div class="stats-number" id="stat-waiting">0</div>
                            <small>Menunggu</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stats-box">
                            <div class="stats-number" id="stat-served">0</div>
                            <small>Selesai</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Antrian Menunggu -->
            <div class="col-lg-7">
                <div class="waiting-list">
                    <h4><i class="fas fa-list-ol me-2"></i>DAFTAR ANTRIAN MENUNGGU</h4>
                    <div id="waiting-queue">
                        <div class="queue-item">
                            <span class="text-muted">Memuat data antrian...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-display">
        <div class="row align-items-center">
            <div class="col-md-4 text-md-start text-center">
                <span id="current-date"><?php echo date('l, d F Y'); ?></span>
            </div>
            <div class="col-md-4 text-center datetime">
                <span id="current-time"><?php echo date('H:i:s'); ?></span>
            </div>
            <div class="col-md-4 text-md-end text-center">
                <span>Sistem Antrian Digital SKCK</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update clock
        function updateClock() {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleTimeString('id-ID');
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateClock, 1000);

        // Audio context for sound
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        
        function playDingDong() {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.5, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 1);
            
            // Second tone
            setTimeout(() => {
                const osc2 = audioContext.createOscillator();
                const gain2 = audioContext.createGain();
                osc2.connect(gain2);
                gain2.connect(audioContext.destination);
                osc2.frequency.value = 600;
                osc2.type = 'sine';
                gain2.gain.setValueAtTime(0.5, audioContext.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
                osc2.start(audioContext.currentTime);
                osc2.stop(audioContext.currentTime + 1);
            }, 300);
        }

        function speakNumber(number, loket) {
            const text = `Nomor antrian, ${number.split('').join(' ')}. Silahkan menuju loket ${loket}`;
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 0.8;
            utterance.pitch = 1;
            window.speechSynthesis.speak(utterance);
        }

        let lastCalledNumber = '';

        // Fetch and update display
        function updateDisplay() {
            fetch('<?php echo site_url("antrian/api_display"); ?>')
                .then(response => response.json())
                .then(data => {
                    // Update current call
                    if (data.dipanggil && data.dipanggil.length > 0) {
                        const current = data.dipanggil[0];
                        const newNumber = current.no_antrian;
                        
                        // Check if new number called
                        if (newNumber !== lastCalledNumber) {
                            lastCalledNumber = newNumber;
                            playDingDong();
                            setTimeout(() => speakNumber(newNumber, current.loket), 500);
                        }
                        
                        document.getElementById('current-number').textContent = current.no_antrian;
                        document.getElementById('current-loket').textContent = current.loket;
                    } else {
                        document.getElementById('current-number').textContent = '---';
                        document.getElementById('current-loket').textContent = '-';
                    }
                    
                    // Update waiting list
                    const waitingQueue = document.getElementById('waiting-queue');
                    waitingQueue.innerHTML = '';
                    
                    if (data.menunggu && data.menunggu.length > 0) {
                        data.menunggu.forEach((item, index) => {
                            const div = document.createElement('div');
                            div.className = 'queue-item';
                            div.innerHTML = `
                                <span class="queue-number">${index + 1}. ${item.no_antrian}</span>
                                <span class="queue-status status-waiting">
                                    <i class="fas fa-clock me-1"></i>Menunggu
                                </span>
                            `;
                            waitingQueue.appendChild(div);
                        });
                    } else {
                        waitingQueue.innerHTML = `
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <p>Tidak ada antrian menunggu</p>
                            </div>
                        `;
                    }
                    
                    // Update stats
                    document.getElementById('stat-total').textContent = 
                        (data.dipanggil ? data.dipanggil.length : 0) + 
                        (data.menunggu ? data.menunggu.length : 0);
                    document.getElementById('stat-waiting').textContent = 
                        data.menunggu ? data.menunggu.length : 0;
                })
                .catch(error => console.error('Error:', error));
        }

        // Update every 3 seconds
        setInterval(updateDisplay, 3000);
        updateDisplay();
    </script>
</body>
</html>
