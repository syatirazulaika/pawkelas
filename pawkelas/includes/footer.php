</div> <!-- End container -->
    
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>📚 Agenda Digital Mahasiswa</h3>
                <p>Aplikasi untuk membantu mahasiswa mengorganisir jadwal kuliah dan tugas dengan lebih baik.</p>
            </div>
            
            <div class="footer-section">
                <h4>Fitur Utama</h4>
                <ul>
                    <li>✅ Manajemen Jadwal Kuliah</li>
                    <li>✅ Tracking Tugas & Deadline</li>
                    <li>✅ Dashboard Informatif</li>
                    <li>✅ Notifikasi Deadline</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Statistik</h4>
                <div class="footer-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= count($jadwalKuliah ?? []) ?></span>
                        <span class="stat-label">Mata Kuliah</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $totalSKS ?? 0 ?></span>
                        <span class="stat-label">Total SKS</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= count($tugasBelumSelesai ?? []) ?></span>
                        <span class="stat-label">Tugas Aktif</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Agenda Digital Mahasiswa. Dibuat untuk Mata Kuliah Pengembangan Aplikasi Website dengan PHP.</p>
            <p class="footer-tech">💻 Built with PHP, HTML, CSS & JavaScript</p>
        </div>
    </footer>

    <!-- Load JavaScript -->
    <script src="assets/js/script.js"></script>
    
    <!-- Additional inline JavaScript -->
    <script>
        // Set current time for better UX
        document.addEventListener('DOMContentLoaded', function() {
            // Update current time display if element exists
            const timeElement = document.getElementById('current-time');
            if (timeElement) {
                setInterval(function() {
                    const now = new Date();
                    const options = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    };
                    timeElement.textContent = now.toLocaleDateString('id-ID', options);
                }, 1000);
            }
            
            // Add smooth scrolling to all links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>

    <style>
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            margin-top: 50px;
            padding: 40px 20px 20px;
            border-radius: 15px 15px 0 0;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .footer-section h3,
        .footer-section h4 {
            margin-bottom: 15px;
            color: #ecf0f1;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-section ul li {
            margin: 8px 0;
            opacity: 0.9;
        }
        
        .footer-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            min-width: 80px;
        }
        
        .stat-number {
            display: block;
            font-size: 1.5em;
            font-weight: bold;
            color: #f39c12;
        }
        
        .stat-label {
            font-size: 0.8em;
            opacity: 0.8;
        }
        
        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }
        
        .footer-tech {
            margin-top: 10px;
            opacity: 0.7;
            font-size: 0.9em;
        }
        
        @media (max-width: 768px) {
            .footer {
                margin-top: 30px;
                padding: 30px 15px 15px;
            }
            
            .footer-stats {
                justify-content: center;
            }
            
            .stat-item {
                min-width: 70px;
                padding: 10px;
            }
        }
    </style>
</body>
</html>