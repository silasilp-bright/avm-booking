<?php
require_once __DIR__ . '/../config/auth.php';

$role = currentRole();
$canRegister = in_array($role, ['room_station', 'admin'], true);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-theater (8 คน) | AVM Service NPRU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .brand-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
        }
        .nav-link {
            font-weight: 500;
            color: #475569;
            margin: 0 6px;
            border-bottom: 2px solid transparent;
        }
        .nav-link:hover, .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #f97316;
        }
        .theater-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            overflow: hidden;
            background-color: #ffffff;
        }
        .theater-banner {
            height: 260px;
            object-fit: cover;
            width: 100%;
        }
        .modal-scroll-body {
            max-height: 68vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="../index.php" title="กลับสู่หน้าหลัก">
                <img src="https://dept.npru.ac.th/acit/data/images/logoaritnpru.png" alt="ARIT NPRU Logo" class="brand-logo">
                <div class="d-none d-sm-block">
                    <div class="fw-bold text-primary lh-1" style="font-size: 1.05rem;">AVM Service</div>
                    <small class="text-muted fw-normal" style="font-size: 0.72rem;">สำนักวิทยบริการฯ มรภ.นครปฐม</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="music.php">Music-relax</a></li>
                    <li class="nav-item"><a class="nav-link" href="vdo.php">VDO On-demand</a></li>
                    <li class="nav-item"><a class="nav-link active" href="theater.php">Mini-theater</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="../auth/login.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold" title="สลับหรือเข้าสู่ระบบบัญชี">
                        <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars(roleLabelTh($role)) ?>
                    </a>
                    <?php if ($role === 'admin'): ?>
                    <a href="../admin/dashboard.php" class="btn btn-warning rounded-pill px-3 btn-sm fw-semibold text-dark">
                        <i class="bi bi-speedometer2 me-1"></i> กลับหน้า Admin
                    </a>
                    <?php endif; ?>
                    <a href="../index.php" class="btn btn-outline-secondary rounded-pill px-3 btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> กลับหน้าหลัก
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="text-center mb-4">
            <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-2">
                บริการห้องมินิเธียเตอร์ (Mini-theater) • รองรับ 8 คน • 08:30 – 16:30 น. (ไม่จำกัดเวลา)
            </span>
            <h2 class="fw-bold">สถานะการเข้าชมห้อง Mini-theater (8 คน)</h2>
            <p class="text-muted mb-0">
                ลงทะเบียนเข้าชมได้เฉพาะจุด <strong>Room Station</strong> เท่านั้น • ต้องกรอกข้อมูลครบ <strong>8 คน</strong> หากไม่ครบ 8 คน หรือในห้องไม่ครบ 8 คน ให้ยกเลิก/จบการเข้าชมทันที
            </p>
        </div>

        <?php if (!$canRegister): ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-lock-fill fs-5 text-danger"></i>
            <div>
                ห้อง <strong>Mini-theater</strong> ลงทะเบียนได้เฉพาะจุด <strong>Room Station</strong> เท่านั้น นักศึกษาสามารถตรวจสอบสถานะห้องได้จากหน้านี้ครับ
            </div>
        </div>
        <?php endif; ?>

        <div class="card theater-card mb-4">
            <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1200&q=80" alt="Mini-theater" class="theater-banner">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">ห้อง Mini-theater (ชั้น 6)</h4>
                        <div class="text-muted small">เปิด 08:30 – 16:30 น. • ไม่จำกัดรอบเวลา • บังคับครบ 8 คนต่อรอบ • เฉพาะ Room Station</div>
                    </div>
                    <div id="theaterStatusBadge">
                        <span class="badge bg-success fs-6 px-3 py-2 rounded-pill">ว่าง (พร้อมรับกลุ่มครบ 8 คน)</span>
                    </div>
                </div>

                <div id="activeSessionBox" class="alert alert-warning rounded-4 d-none mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-bold mb-1"><i class="bi bi-film me-1"></i> กำลังใช้งานอยู่ (เริ่ม <span id="sessionStartTime">-</span>)</div>
                            <div class="small" id="sessionMembersList"></div>
                        </div>
                        <?php if ($canRegister): ?>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" onclick="endTheaterSession(false)">
                                จบการเข้าชม
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="endTheaterSession(true)">
                                ไม่ครบ 8 คน / ยกเลิกทันที
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <?php if ($canRegister): ?>
                    <button type="button" id="openTheaterBtn" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold" onclick="openTheaterModal()">
                        <i class="bi bi-camera-reels me-1"></i> ลงทะเบียนเข้าชม Mini-theater (Room Station)
                    </button>
                    <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill">
                        เฉพาะ Room Station เท่านั้น
                    </span>
                    <?php endif; ?>
                    <a href="../index.php" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        กลับหน้าหลัก
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if ($canRegister): ?>
    <div class="modal fade" id="theaterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-danger text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-camera-reels me-2"></i>ลงทะเบียนเข้าชม Mini-theater (Room Station)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="theaterBookingForm">
                    <div class="modal-body p-4 modal-scroll-body">
                        <div class="alert alert-warning py-2 small mb-3">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                            เปิดให้บริการ <strong>08:30 – 16:30 น. (ไม่จำกัดเวลา)</strong> • ต้องกรอกข้อมูลครบ <strong>8 คน</strong> เท่านั้น หากไม่ครบ 8 คนหรือไม่ครบ 8 คนในห้อง ให้ยกเลิก/จบการเข้าชมทันที
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">รายชื่อผู้เข้าใช้บริการ (ชื่อ นส. และรหัสนักศึกษา — ห้ามซ้ำ)</h6>
                            <span class="badge bg-danger-subtle text-danger">บังคับ 8 คน</span>
                        </div>

                        <div id="theaterMembersContainer" class="row g-3"></div>

                        <div id="theaterDuplicateAlert" class="alert alert-danger d-none mt-3 py-2 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            พบรหัสนักศึกษาซ้ำกัน กรุณาตรวจสอบและกรอกรหัสให้ไม่ซ้ำกันทั้ง 8 คนครับ
                        </div>
                    </div>
                    <div class="modal-footer border-top pt-3 px-4 pb-3 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-5 fw-semibold">ยืนยันการเข้าชม (8 คน)</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const CAN_REGISTER = <?= $canRegister ? 'true' : 'false' ?>;
        const THEATER_STORAGE_KEY = 'mini_theater_session_v1';

        function pad2(n) { return String(n).padStart(2, '0'); }
        function formatNow() {
            const d = new Date();
            return `${pad2(d.getHours())}:${pad2(d.getMinutes())} น.`;
        }

        function getModalInstance(id) {
            const el = document.getElementById(id);
            if (!el || !window.bootstrap) return null;
            return bootstrap.Modal.getOrCreateInstance(el);
        }

        function getSession() {
            try { return JSON.parse(localStorage.getItem(THEATER_STORAGE_KEY) || 'null'); }
            catch (e) { return null; }
        }

        function saveSession(sessionObj) {
            if (sessionObj) {
                localStorage.setItem(THEATER_STORAGE_KEY, JSON.stringify(sessionObj));
            } else {
                localStorage.removeItem(THEATER_STORAGE_KEY);
            }
        }

        function renderTheaterUI() {
            const session = getSession();
            const badgeEl = document.getElementById('theaterStatusBadge');
            const activeBox = document.getElementById('activeSessionBox');
            const openBtn = document.getElementById('openTheaterBtn');

            if (session && Array.isArray(session.members) && session.members.length === 8) {
                badgeEl.innerHTML = '<span class="badge bg-danger fs-6 px-3 py-2 rounded-pill">กำลังใช้งาน (8 คน)</span>';
                activeBox.classList.remove('d-none');
                document.getElementById('sessionStartTime').textContent = session.startedAt || '-';
                document.getElementById('sessionMembersList').textContent = 'รายชื่อ (8 คน): ' + session.members.join(' • ');
                if (openBtn) openBtn.disabled = true;
            } else {
                if (session) saveSession(null);
                badgeEl.innerHTML = '<span class="badge bg-success fs-6 px-3 py-2 rounded-pill">ว่าง (พร้อมรับกลุ่มครบ 8 คน)</span>';
                activeBox.classList.add('d-none');
                if (openBtn) openBtn.disabled = false;
            }
        }

        if (CAN_REGISTER) {
            const container = document.getElementById('theaterMembersContainer');
            const dupAlert = document.getElementById('theaterDuplicateAlert');
            const form = document.getElementById('theaterBookingForm');

            function buildEightInputs() {
                container.innerHTML = '';
                for (let i = 1; i <= 8; i++) {
                    const col = document.createElement('div');
                    col.className = 'col-md-6';
                    col.innerHTML = `
                        <div class="border rounded-3 p-3 bg-light-subtle h-100">
                            <div class="small fw-bold text-danger mb-2">คนที่ ${i}</div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">ชื่อ นส. (ชื่อ-นามสกุล)</label>
                                <input type="text" name="t_name[]" class="form-control form-control-sm" placeholder="เช่น นส.สมหญิง ใจดี" required>
                            </div>
                            <div>
                                <label class="form-label small mb-1">รหัสนักศึกษา (ห้ามซ้ำ)</label>
                                <input type="text" name="t_code[]" class="form-control form-control-sm t-code-input" placeholder="เช่น 6742450xx" required>
                            </div>
                        </div>
                    `;
                    container.appendChild(col);
                }
                document.querySelectorAll('.t-code-input').forEach(inp => inp.addEventListener('input', checkDuplicateTheaterCodes));
            }

            function checkDuplicateTheaterCodes() {
                const codes = Array.from(document.querySelectorAll('.t-code-input')).map(el => el.value.trim()).filter(Boolean);
                const isDup = codes.length !== new Set(codes).size;
                dupAlert.classList.toggle('d-none', !isDup);
                return isDup;
            }

            window.openTheaterModal = function() {
                if (getSession()) {
                    alert('ห้อง Mini-theater กำลังมีผู้ใช้งานอยู่ครับ');
                    return;
                }
                buildEightInputs();
                dupAlert.classList.add('d-none');
                getModalInstance('theaterModal')?.show();
            };

            window.endTheaterSession = function(isIncomplete) {
                saveSession(null);
                renderTheaterUI();
                alert(isIncomplete
                    ? 'ยกเลิกการเข้าชมเนื่องจากไม่ครบ 8 คนเรียบร้อยแล้วครับ เปิดรับกลุ่มใหม่ได้ทันที'
                    : 'จบการเข้าชมห้อง Mini-theater เรียบร้อยแล้วครับ');
            };

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                if (checkDuplicateTheaterCodes()) return;

                const names = Array.from(document.querySelectorAll('input[name="t_name[]"]')).map(i => i.value.trim());
                const codes = Array.from(document.querySelectorAll('input[name="t_code[]"]')).map(i => i.value.trim());

                if (names.length !== 8 || codes.length !== 8 || names.some(v => !v) || codes.some(v => !v)) {
                    alert('ต้องกรอกข้อมูลให้ครบทั้ง 8 คนเท่านั้นครับ');
                    return;
                }

                saveSession({
                    startedAt: formatNow(),
                    members: names.map((n, idx) => `${n} (${codes[idx]})`)
                });

                getModalInstance('theaterModal')?.hide();
                form.reset();
                renderTheaterUI();
            });

            buildEightInputs();
        }

        renderTheaterUI();
    </script>
</body>
</html>