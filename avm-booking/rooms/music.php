<?php
require_once __DIR__ . '/../config/auth.php';

$role = currentRole();
$isStationOrAdmin = in_array($role, ['room_station', 'admin'], true);
$canRegisterRoom1 = $isStationOrAdmin || $role === 'student';
$canRegisterRoom2 = $isStationOrAdmin;

$timeSlots = [
    "08:30 - 09:30",
    "09:30 - 10:30",
    "10:30 - 11:30",
    "11:30 - 12:30",
    "12:30 - 13:30",
    "13:30 - 14:30",
    "14:30 - 15:30",
    "15:30 - 16:30"
];

$slotsJson = json_encode($timeSlots, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music-relax (ห้องคาราโอเกะ) | AVM Service NPRU</title>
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
        .room-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            overflow: hidden;
            height: 100%;
        }
        .room-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }
        .slot-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin: 3px;
            font-weight: 500;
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
                    <li class="nav-item"><a class="nav-link active" href="music.php">Music-relax</a></li>
                    <li class="nav-item"><a class="nav-link" href="vdo.php">VDO On-demand</a></li>
                    <li class="nav-item"><a class="nav-link" href="theater.php">Mini-theater</a></li>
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
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2">
                บริการห้องคาราโอเกะ (Music-relax) | 08:30 – 16:30 น. (รอบละ 1 ชั่วโมง)
            </span>
            <h2 class="fw-bold">สถานะและตารางเวลาห้องคาราโอเกะ</h2>
            <p class="text-muted mb-0">
                นักศึกษาสามารถลงทะเบียน <strong>ห้องที่ 1</strong> ได้ • ส่วน <strong>ห้องที่ 2</strong> ทำรายการได้เฉพาะจุด <strong>Room Station</strong> เท่านั้น (1–4 คน / รอบ • เกิน 10 นาทีไม่มาตัดสิทธิ์และเปิดให้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือ)
            </p>
        </div>

        <?php if ($isStationOrAdmin): ?>
        <div id="pendingMusicBookingsBox" class="card border-0 shadow-sm rounded-4 mb-4 d-none">
            <div class="card-body p-3 p-md-4">
                <div class="fw-bold text-primary mb-2">
                    <i class="bi bi-alarm-fill me-1"></i>
                    รายการลงทะเบียนที่รอเช็กอิน (เลยกำหนด 10 นาทีไม่มา ระบบจะตัดสิทธิ์ ลบข้อมูล และเปิดให้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือ)
                </div>
                <div id="pendingMusicBookingsList" class="d-flex flex-column gap-2"></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card room-card bg-white">
                    <img src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=1000&q=80" alt="ห้องที่ 1 Music-relax" class="room-img">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="fw-bold mb-1">ห้องที่ 1 (Music-relax)</h4>
                                <span class="badge bg-info-subtle text-dark"><i class="bi bi-people-fill me-1"></i> 1 – 4 คน / ครั้ง</span>
                                <span class="badge bg-success-subtle text-success ms-1">นักศึกษาลงทะเบียนได้</span>
                            </div>
                            <span class="text-muted small"><i class="bi bi-clock me-1"></i>1 ชม./รอบ</span>
                        </div>

                        <p class="text-muted small mb-3">
                            เปิดให้บริการ 08:30 – 16:30 น. (รอบละ 1 ชั่วโมง) ระบุ 1–4 คน กรอกชื่อ นส. และรหัสนักศึกษา (ห้ามซ้ำ)
                        </p>

                        <div class="mb-4">
                            <div class="small fw-semibold mb-2">รอบเวลาวันนี้ (08:30 – 16:30 น.):</div>
                            <div id="room1SlotsContainer"></div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <?php if ($canRegisterRoom1): ?>
                            <button type="button" class="btn btn-success flex-fill rounded-pill py-2 fw-semibold" onclick="openMusicBookingModal(1)">
                                <i class="bi bi-calendar-plus me-1"></i> ลงทะเบียนห้องที่ 1
                            </button>
                            <?php endif; ?>
                            <button type="button" class="btn btn-primary <?= $canRegisterRoom1 ? 'px-4' : 'w-100' ?> rounded-pill py-2 fw-semibold" onclick="openMusicCheckModal(1)">
                                <i class="bi bi-search me-1"></i> ตรวจสอบเวลาว่างห้องที่ 1
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card room-card bg-white">
                    <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=80" alt="ห้องที่ 2 Music-relax" class="room-img">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="fw-bold mb-1">ห้องที่ 2 (Music-relax)</h4>
                                <span class="badge bg-info-subtle text-dark"><i class="bi bi-people-fill me-1"></i> 1 – 4 คน / ครั้ง</span>
                                <span class="badge bg-warning-subtle text-dark ms-1">เฉพาะ Room Station</span>
                            </div>
                            <span class="text-muted small"><i class="bi bi-clock me-1"></i>1 ชม./รอบ</span>
                        </div>

                        <p class="text-muted small mb-3">
                            เปิดให้บริการ 08:30 – 16:30 น. (รอบละ 1 ชั่วโมง) ลงทะเบียนเข้าใช้ได้เฉพาะจุด <strong>Room Station</strong> เท่านั้น
                        </p>

                        <div class="mb-4">
                            <div class="small fw-semibold mb-2">สถานะและเวลาว่างวันนี้ (08:30 – 16:30 น.):</div>
                            <div id="room2SlotsContainer"></div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <?php if ($canRegisterRoom2): ?>
                            <button type="button" class="btn btn-warning flex-fill rounded-pill py-2 fw-semibold" onclick="openMusicBookingModal(2)">
                                <i class="bi bi-pc-display me-1"></i> ลงทะเบียนห้องที่ 2 (Room Station)
                            </button>
                            <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary border flex-fill py-2 rounded-pill d-flex align-items-center justify-content-center">
                                เฉพาะ Room Station เท่านั้น
                            </span>
                            <?php endif; ?>
                            <button type="button" class="btn btn-primary px-4 rounded-pill py-2 fw-semibold" onclick="openMusicCheckModal(2)">
                                <i class="bi bi-calendar2-check me-1"></i> ตรวจสอบเวลาว่างห้องที่ 2
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($canRegisterRoom1 || $canRegisterRoom2): ?>
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="musicModalTitle">ลงทะเบียนห้อง Music-relax</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="musicBookingForm">
                    <input type="hidden" id="selectedMusicRoom" name="room_no" value="1">
                    <div class="modal-body p-4 modal-scroll-body">
                        <div id="partialSlotNotice" class="alert alert-warning py-2 small d-none mb-3"></div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">เลือกรอบเวลา (08:30 – 16:30)</label>
                                <select id="timeSlotSelect" name="time_slot" class="form-select" required></select>
                                <div class="form-text text-danger" id="musicCutoffPreview"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">จำนวนผู้เข้าใช้บริการ (1 – 4 คน)</label>
                                <select id="peopleCount" name="people_count" class="form-select" required>
                                    <option value="1" selected>1 คน</option>
                                    <option value="2">2 คน</option>
                                    <option value="3">3 คน</option>
                                    <option value="4">4 คน</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0">ข้อมูลผู้เข้าใช้บริการ (ชื่อ นส. และรหัสนักศึกษา — ห้ามรหัสซ้ำ)</h6>
                            <span class="badge bg-primary-subtle text-primary" id="quotaLabel">1 / 4 คน</span>
                        </div>

                        <div id="membersContainer" class="row g-3"></div>

                        <div id="duplicateAlert" class="alert alert-danger d-none mt-3 py-2 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            พบรหัสนักศึกษาซ้ำกันในรอบนี้ กรุณาตรวจสอบและกรอกรหัสให้ไม่ซ้ำกันครับ
                        </div>
                    </div>
                    <div class="modal-footer border-top pt-3 px-4 pb-3 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-success rounded-pill px-5 fw-semibold">ยืนยันการลงทะเบียน</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="modal fade" id="checkMusicModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="checkMusicTitle">ตรวจสอบรอบเวลา</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="checkMusicBody"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const TIME_SLOTS = <?= $slotsJson ?>;
        const CAN_REGISTER_ROOM1 = <?= $canRegisterRoom1 ? 'true' : 'false' ?>;
        const CAN_REGISTER_ROOM2 = <?= $canRegisterRoom2 ? 'true' : 'false' ?>;
        const IS_STATION_OR_ADMIN = <?= $isStationOrAdmin ? 'true' : 'false' ?>;
        const MUSIC_STORAGE_KEY = 'music_room_bookings_v3';

        function pad2(n) { return String(n).padStart(2, '0'); }
        function formatHHMM(dateObj) { return `${pad2(dateObj.getHours())}:${pad2(dateObj.getMinutes())}`; }

        function getModalInstance(id) {
            const el = document.getElementById(id);
            if (!el || !window.bootstrap) return null;
            return bootstrap.Modal.getOrCreateInstance(el);
        }

        function getSlotBounds(slotStr) {
            const [startPart, endPart] = slotStr.split('-').map(s => s.trim());
            const [sh, sm] = startPart.split(':').map(Number);
            const [eh, em] = endPart.split(':').map(Number);
            const now = new Date();
            const startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), sh, sm, 0, 0);
            const endDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), eh, em, 0, 0);
            return { now, startDate, endDate, startPart, endPart };
        }

        function getRemainingSlotWindow(slotStr) {
            const { now, startDate, endDate, endPart } = getSlotBounds(slotStr);
            if (now >= endDate) return { isEnded: true, isPartial: false, effectiveRange: slotStr, remainMinutes: 0 };
            if (now > startDate) {
                const remainMinutes = Math.max(1, Math.ceil((endDate.getTime() - now.getTime()) / 60000));
                return { isEnded: false, isPartial: true, effectiveRange: `${formatHHMM(now)} - ${endPart}`, remainMinutes };
            }
            const fullMinutes = Math.round((endDate.getTime() - startDate.getTime()) / 60000);
            return { isEnded: false, isPartial: false, effectiveRange: slotStr, remainMinutes: fullMinutes };
        }

        function getCutoffTimestamp(booking) {
            if (booking.cutoffAt) return booking.cutoffAt;
            const { startDate } = getSlotBounds(booking.slot);
            return startDate.getTime() + (10 * 60 * 1000);
        }

        function getBookings() {
            try { return JSON.parse(localStorage.getItem(MUSIC_STORAGE_KEY) || '[]'); }
            catch (e) { return []; }
        }

        function saveBookings(list) {
            localStorage.setItem(MUSIC_STORAGE_KEY, JSON.stringify(list));
        }

        function deleteExpiredBookings(showAlert = false) {
            const list = getBookings();
            const nowMs = Date.now();
            const remaining = [];
            const deleted = [];

            for (const b of list) {
                const { endDate } = getSlotBounds(b.slot);
                if (nowMs >= endDate.getTime()) { deleted.push(b); continue; }
                if (!b.checkedIn && nowMs > getCutoffTimestamp(b)) { deleted.push(b); continue; }
                remaining.push(b);
            }

            if (deleted.length > 0) {
                saveBookings(remaining);
                if (showAlert && IS_STATION_OR_ADMIN) {
                    alert('ครบกำหนด 10 นาทีโดยไม่มาเช็กอิน ระบบตัดสิทธิ์และลบข้อมูลออกแล้ว เปิดให้ผู้ใช้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือของรอบได้ทันทีครับ');
                }
            }
            return remaining;
        }

        function isSlotBusy(roomNo, slot, list) {
            return list.some(b => Number(b.roomNo) === Number(roomNo) && b.slot === slot);
        }

        function renderSlots() {
            const list = deleteExpiredBookings(false);
            [1, 2].forEach(roomNo => {
                const container = document.getElementById(`room${roomNo}SlotsContainer`);
                if (!container) return;
                container.innerHTML = TIME_SLOTS.map(slot => {
                    const busy = isSlotBusy(roomNo, slot, list);
                    const win = getRemainingSlotWindow(slot);
                    if (win.isEnded) {
                        return `<span class="slot-badge bg-secondary-subtle text-secondary border">${slot} (หมดรอบ)</span>`;
                    }
                    if (busy) {
                        return `<span class="slot-badge bg-danger-subtle text-danger border border-danger-subtle">${slot} (ไม่ว่าง)</span>`;
                    }
                    const label = win.isPartial
                        ? `${slot} (ว่างต่อ ${win.effectiveRange} | ${win.remainMinutes} นาที)`
                        : `${slot} (ว่าง)`;
                    return `<span class="slot-badge bg-success-subtle text-success border border-success-subtle">${label}</span>`;
                }).join('');
            });

            if (IS_STATION_OR_ADMIN) {
                const box = document.getElementById('pendingMusicBookingsBox');
                const listEl = document.getElementById('pendingMusicBookingsList');
                if (!box || !listEl) return;
                const waiting = list.filter(b => !b.checkedIn);
                if (waiting.length === 0) {
                    box.classList.add('d-none');
                    listEl.innerHTML = '';
                } else {
                    box.classList.remove('d-none');
                    listEl.innerHTML = waiting.map(b => {
                        const cutoffTime = formatHHMM(new Date(getCutoffTimestamp(b)));
                        const rangeShown = b.effectiveRange || b.slot;
                        return `
                            <div class="border rounded-3 p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold">ห้องที่ ${b.roomNo} • ช่วงใช้จริง ${rangeShown} ${b.isPartial ? '<span class="badge bg-warning text-dark ms-1">ลงทะเบียนต่อ (ไม่เต็มเวลา)</span>' : ''} • ${b.peopleCount} คน</div>
                                    <div class="small text-muted">ผู้ลงทะเบียน: ${b.members.join(', ')}</div>
                                    <div class="small text-danger">ต้องเช็กอินภายใน <strong>${cutoffTime} น.</strong> มิฉะนั้นจะตัดสิทธิ์ ลบข้อมูล และเปิดให้รายใหม่ลงทะเบียนต่อทันที</div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3" onclick="checkInMusic('${b.id}')">เช็กอินเข้าใช้</button>
                                    <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 text-dark" onclick="simulateMusicNoShow('${b.id}')">ทดสอบครบ 10 นาทีไม่มา (ตัดสิทธิ์)</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="deleteMusicBooking('${b.id}')">สละสิทธิ์/ลบ</button>
                                </div>
                            </div>
                        `;
                    }).join('');
                }
            }
        }

        window.openMusicCheckModal = function(roomNo) {
            const list = deleteExpiredBookings(false);
            document.getElementById('checkMusicTitle').textContent = `ตารางเวลาว่างห้องที่ ${roomNo} (08:30 – 16:30 น.)`;
            document.getElementById('checkMusicBody').innerHTML = `
                <ul class="list-group list-group-flush">
                    ${TIME_SLOTS.map(slot => {
                        const busy = isSlotBusy(roomNo, slot, list);
                        const win = getRemainingSlotWindow(slot);
                        if (win.isEnded) {
                            return `<li class="list-group-item d-flex justify-content-between align-items-center"><span>${slot}</span><span class="badge bg-secondary">หมดรอบ</span></li>`;
                        }
                        const badge = busy
                            ? '<span class="badge bg-danger">ไม่ว่าง</span>'
                            : (win.isPartial
                                ? `<span class="badge bg-warning text-dark">ว่างต่อ ${win.effectiveRange} (${win.remainMinutes} นาที)</span>`
                                : '<span class="badge bg-success">ว่าง</span>');
                        return `<li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-clock me-2 text-primary"></i>${slot}</span>${badge}</li>`;
                    }).join('')}
                </ul>
            `;
            getModalInstance('checkMusicModal')?.show();
        };

        if (CAN_REGISTER_ROOM1 || CAN_REGISTER_ROOM2) {
            const peopleSelect = document.getElementById('peopleCount');
            const timeSlotSelect = document.getElementById('timeSlotSelect');
            const musicCutoffPreview = document.getElementById('musicCutoffPreview');
            const partialSlotNotice = document.getElementById('partialSlotNotice');
            const selectedMusicRoomInput = document.getElementById('selectedMusicRoom');
            const musicModalTitle = document.getElementById('musicModalTitle');
            const membersContainer = document.getElementById('membersContainer');
            const quotaLabel = document.getElementById('quotaLabel');
            const duplicateAlert = document.getElementById('duplicateAlert');
            const musicBookingForm = document.getElementById('musicBookingForm');

            function updateSelectedSlotInfo() {
                const slot = timeSlotSelect.value;
                if (!slot) {
                    partialSlotNotice.classList.add('d-none');
                    musicCutoffPreview.textContent = '';
                    return;
                }
                const win = getRemainingSlotWindow(slot);
                const { startDate } = getSlotBounds(slot);
                const baseCutoff = win.isPartial ? new Date(Date.now() + 10 * 60 * 1000) : new Date(startDate.getTime() + 10 * 60 * 1000);

                if (win.isPartial) {
                    partialSlotNotice.classList.remove('d-none');
                    partialSlotNotice.innerHTML = `<i class="bi bi-clock-history me-1"></i> รอบนี้เลยเวลาเริ่มมาแล้ว คุณกำลังลงทะเบียนต่อในเวลาที่เหลือจริง <strong>${win.effectiveRange} น. (${win.remainMinutes} นาที — ไม่เต็ม 1 ชั่วโมง)</strong>`;
                } else {
                    partialSlotNotice.classList.add('d-none');
                }
                musicCutoffPreview.textContent = `ต้องเช็กอินภายใน ${formatHHMM(baseCutoff)} น. มิฉะนั้นจะตัดสิทธิ์ทันที`;
            }

            function renderMemberInputs(count) {
                const safeCount = Math.min(4, Math.max(1, parseInt(count, 10) || 1));
                peopleSelect.value = safeCount;
                quotaLabel.textContent = `${safeCount} / 4 คน`;
                membersContainer.innerHTML = '';

                for (let i = 1; i <= safeCount; i++) {
                    const row = document.createElement('div');
                    row.className = 'col-12 border rounded-3 p-3 bg-light-subtle';
                    row.innerHTML = `
                        <div class="small fw-bold text-primary mb-2">คนที่ ${i}</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small mb-1">ชื่อ นส. (ชื่อ-นามสกุล)</label>
                                <input type="text" name="student_name[]" class="form-control" placeholder="เช่น นส.สมหญิง ใจดี" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">รหัสนักศึกษา (ห้ามซ้ำ)</label>
                                <input type="text" name="student_code[]" class="form-control student-code-input" placeholder="เช่น 6742450xx" required>
                            </div>
                        </div>
                    `;
                    membersContainer.appendChild(row);
                }
                document.querySelectorAll('.student-code-input').forEach(el => el.addEventListener('input', hasDuplicateCodes));
            }

            function hasDuplicateCodes() {
                const codes = Array.from(document.querySelectorAll('.student-code-input')).map(el => el.value.trim()).filter(Boolean);
                const isDup = codes.length !== new Set(codes).size;
                duplicateAlert.classList.toggle('d-none', !isDup);
                return isDup;
            }

            window.openMusicBookingModal = function(roomNo) {
                if (Number(roomNo) === 1 && !CAN_REGISTER_ROOM1) {
                    alert('ไม่สามารถลงทะเบียนห้องที่ 1 ได้ครับ');
                    return;
                }
                if (Number(roomNo) === 2 && !CAN_REGISTER_ROOM2) {
                    alert('ห้องที่ 2 ลงทะเบียนได้เฉพาะจุด Room Station เท่านั้นครับ');
                    return;
                }

                const list = deleteExpiredBookings(false);
                const availableSlots = TIME_SLOTS.filter(s => !isSlotBusy(roomNo, s, list) && !getRemainingSlotWindow(s).isEnded);
                if (availableSlots.length === 0) {
                    alert(`ห้องที่ ${roomNo} ไม่เหลือรอบที่ลงทะเบียนได้แล้วครับ`);
                    return;
                }

                selectedMusicRoomInput.value = roomNo;
                musicModalTitle.textContent = `ลงทะเบียนห้องที่ ${roomNo} (Music-relax)`;
                timeSlotSelect.innerHTML = availableSlots.map(s => {
                    const win = getRemainingSlotWindow(s);
                    const text = win.isPartial ? `${s} -> ใช้ต่อได้ ${win.effectiveRange} (${win.remainMinutes} นาที)` : `${s} (เต็ม 60 นาที)`;
                    return `<option value="${s}">${text}</option>`;
                }).join('');

                updateSelectedSlotInfo();
                renderMemberInputs(1);
                duplicateAlert.classList.add('d-none');

                getModalInstance('bookingModal')?.show();
            };

            window.checkInMusic = function(id) {
                saveBookings(getBookings().map(b => b.id === id ? { ...b, checkedIn: true } : b));
                renderSlots();
            };

            window.simulateMusicNoShow = function(id) {
                const list = getBookings().map(b => b.id === id ? { ...b, cutoffAt: Date.now() - 1000 } : b);
                saveBookings(list);
                deleteExpiredBookings(true);
                renderSlots();
            };

            window.deleteMusicBooking = function(id) {
                saveBookings(getBookings().filter(b => b.id !== id));
                renderSlots();
            };

            timeSlotSelect.addEventListener('change', updateSelectedSlotInfo);
            peopleSelect.addEventListener('change', e => renderMemberInputs(e.target.value));

            musicBookingForm.addEventListener('submit', e => {
                e.preventDefault();
                if (hasDuplicateCodes()) return;
                const roomNo = Number(selectedMusicRoomInput.value);
                if (roomNo === 2 && !CAN_REGISTER_ROOM2) {
                    alert('ห้องที่ 2 ลงทะเบียนได้เฉพาะจุด Room Station เท่านั้นครับ');
                    return;
                }

                const slot = timeSlotSelect.value;
                const win = getRemainingSlotWindow(slot);
                if (win.isEnded) {
                    alert('รอบเวลานี้สิ้นสุดลงแล้วครับ');
                    return;
                }

                const { startDate } = getSlotBounds(slot);
                const cutoffAt = win.isPartial ? (Date.now() + 10 * 60 * 1000) : (startDate.getTime() + 10 * 60 * 1000);
                const peopleCount = Number(peopleSelect.value);
                const names = Array.from(document.querySelectorAll('input[name="student_name[]"]')).map(i => i.value.trim());
                const codes = Array.from(document.querySelectorAll('input[name="student_code[]"]')).map(i => i.value.trim());

                const list = getBookings();
                list.push({
                    id: 'mk_' + Date.now(),
                    roomNo,
                    slot,
                    effectiveRange: win.effectiveRange,
                    isPartial: win.isPartial,
                    remainMinutes: win.remainMinutes,
                    cutoffAt,
                    peopleCount,
                    members: names.map((n, idx) => `${n} (${codes[idx]})`),
                    checkedIn: false
                });
                saveBookings(list);
                getModalInstance('bookingModal')?.hide();
                musicBookingForm.reset();
                renderSlots();
            });

            renderMemberInputs(1);
        }

        deleteExpiredBookings(true);
        renderSlots();
        setInterval(() => { deleteExpiredBookings(true); renderSlots(); }, 10000);
    </script>
</body>
</html>