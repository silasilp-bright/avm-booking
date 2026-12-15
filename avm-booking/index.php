<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริการโสตทัศนวัสดุ | ARIT NPRU</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Prompt -->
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
            height: 46px;
            width: auto;
            object-fit: contain;
        }
        .nav-link {
            font-weight: 500;
            color: #475569;
            margin: 0 6px;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #f97316;
        }
        .hero-slide {
            height: 440px;
            background-size: cover;
            background-position: center;
            position: relative;
            border-radius: 16px;
            overflow: hidden;
        }
        .hero-overlay {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.82), rgba(30, 58, 138, 0.65));
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #ffffff;
            padding: 20px;
        }
        .service-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.25s, box-shadow 0.25s;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .badge-quota {
            background-color: #eff6ff;
            color: #1d4ed8;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        /* ส่วนขั้นตอนการใช้บริการ (Timeline 1 - 5) */
        .guide-header-bar {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 16px 24px;
            border-radius: 12px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 36px;
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.15);
        }
        .timeline-wrapper {
            position: relative;
            max-width: 920px;
            margin: 0 auto;
            padding: 10px 0 30px;
        }
        .timeline-wrapper::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 4px;
            transform: translateX(-50%);
            border-left: 4px dotted #94a3b8;
        }
        .timeline-step {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 36px;
            z-index: 1;
        }
        .timeline-step:last-child {
            margin-bottom: 0;
        }
        .step-box {
            width: 84px;
            height: 84px;
            border-width: 5px;
            border-style: solid;
            background-color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }
        .step-connector {
            height: 7px;
            width: 56px;
            position: relative;
            flex-shrink: 0;
        }
        .step-connector::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            transform: translateY(-50%);
            background-color: inherit;
        }
        .step-text {
            flex: 1;
            padding: 0 20px;
        }
        .step-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .step-desc {
            color: #1d4ed8;
            font-size: 1rem;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* สลับซ้าย-ขวา (ขั้นตอนเลขคี่: ข้อความซ้าย กล่องขวา / ขั้นตอนเลขคู่: กล่องซ้าย ข้อความขวา) */
        .step-odd {
            justify-content: center;
        }
        .step-odd .step-text {
            text-align: right;
            max-width: 410px;
        }
        .step-odd .step-connector::after {
            right: -9px;
        }

        .step-even {
            justify-content: center;
            flex-direction: row-reverse;
        }
        .step-even .step-text {
            text-align: left;
            max-width: 410px;
        }
        .step-even .step-connector::after {
            left: -9px;
        }

        /* สีของแต่ละขั้นตอน */
        .theme-red .step-box { border-color: #ef4444; color: #ef4444; }
        .theme-red .step-connector { background-color: #ef4444; }
        .theme-red .step-title { color: #ef4444; }

        .theme-maroon .step-box { border-color: #881337; color: #881337; }
        .theme-maroon .step-connector { background-color: #881337; }
        .theme-maroon .step-title { color: #881337; }

        .theme-green .step-box { border-color: #10b981; color: #10b981; }
        .theme-green .step-connector { background-color: #10b981; }
        .theme-green .step-title { color: #10b981; }

        .theme-pink .step-box { border-color: #ec4899; color: #ec4899; }
        .theme-pink .step-connector { background-color: #ec4899; }
        .theme-pink .step-title { color: #ec4899; }

        .theme-coral .step-box { border-color: #f43f5e; color: #f43f5e; }
        .theme-coral .step-connector { background-color: #f43f5e; }
        .theme-coral .step-title { color: #f43f5e; }

        @media (max-width: 767.98px) {
            .timeline-wrapper::before {
                left: 42px;
            }
            .timeline-step,
            .step-odd,
            .step-even {
                flex-direction: row;
                justify-content: flex-start;
            }
            .step-connector {
                width: 28px;
                background-color: inherit;
            }
            .step-odd .step-connector::after,
            .step-even .step-connector::after {
                left: auto;
                right: -8px;
            }
            .step-odd .step-text,
            .step-even .step-text {
                text-align: left;
                max-width: none;
                padding: 0 0 0 18px;
            }
        }
    </style>
</head>
<body>

    <!-- 1. แถบเมนูด้านบน (Navbar) โลโก้มุมบนซ้าย กดไปหน้าหลัก -->
    <nav class="navbar navbar-expand-lg sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="index.php" title="กลับสู่หน้าหลัก">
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
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rooms/index.php?type=music_relax">Music-relax</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rooms/index.php?type=vdo_ondemand">VDO On-demand</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rooms/index.php?type=mini_theater">Mini-theater</a>
                    </li>
                </ul>

                <div class="d-flex gap-2">
                
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-box-arrow-in-right me-1"></i> เข้าสู่ระบบ
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- 2. แบนเนอร์สไลด์ (Hero Carousel) อัปเดตเงื่อนไขใหม่ -->
    <div class="container my-4">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner">
                <!-- สไลด์ 1: Music-relax -->
                <div class="carousel-item active">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1400&q=80');">
                        <div class="hero-overlay">
                            <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill">เปิดบริการ 08.30 – 16.30 น.</span>
                            <h1 class="display-5 fw-bold mb-2">บริการห้อง Music-relax</h1>
                            <p class="fs-5 mb-4">เข้าใช้งาน <strong>1 – 4 คน</strong> | จองรอบละ <strong>1 ชั่วโมง</strong></p>
                            <a href="rooms/index.php?type=music_relax" class="btn btn-success btn-lg rounded-pill px-5 shadow">
                                ลงทะเบียน / จองห้อง
                            </a>
                        </div>
                    </div>
                </div>

                <!-- สไลด์ 2: VDO On-demand -->
                <div class="carousel-item">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=1400&q=80');">
                        <div class="hero-overlay">
                            <span class="badge bg-info text-dark mb-2 px-3 py-2 rounded-pill">เปิดบริการ 08.30 – 16.30 น.</span>
                            <h1 class="display-5 fw-bold mb-2">บริการห้อง VDO On-demand</h1>
                            <p class="fs-5 mb-4">เข้าใช้งาน <strong>1 – 6 คน</strong> | จองรอบละ <strong>2 ชั่วโมง</strong></p>
                            <a href="rooms/index.php?type=vdo_ondemand" class="btn btn-success btn-lg rounded-pill px-5 shadow">
                                ลงทะเบียน / จองห้อง
                            </a>
                        </div>
                    </div>
                </div>

                <!-- สไลด์ 3: Mini-theater -->
                <div class="carousel-item">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1400&q=80');">
                        <div class="hero-overlay">
                            <span class="badge bg-danger mb-2 px-3 py-2 rounded-pill">เปิดบริการ 08.30 – 16.30 น.</span>
                            <h1 class="display-5 fw-bold mb-2">บริการห้อง Mini-theater</h1>
                            <p class="fs-5 mb-4">เข้าใช้งาน <strong>8 คน</strong> | จองรอบละ <strong>2 ชั่วโมง</strong></p>
                            <a href="rooms/index.php?type=mini_theater" class="btn btn-success btn-lg rounded-pill px-5 shadow">
                                ลงทะเบียน / จองห้อง
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>

    
    <!-- 4. ส่วนขั้นตอนการใช้บริการ (ไทม์ไลน์ 1 - 5 เมื่อเลื่อนลงล่าง) -->
    <section class="container my-5 py-3">
        <div class="guide-header-bar">ขั้นตอนการใช้บริการ</div>

        <div class="timeline-wrapper">
            <!-- ขั้นตอนที่ 1 -->
            <div class="timeline-step step-odd theme-red">
                <div class="step-text">
                    <div class="step-title">ขั้นตอนที่ 1</div>
                    <div class="step-desc">เลือกบริการที่ต้องการ</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-box">1</div>
            </div>

            <!-- ขั้นตอนที่ 2 -->
            <div class="timeline-step step-even theme-maroon">
                <div class="step-text">
                    <div class="step-title">ขั้นตอนที่ 2</div>
                    <div class="step-desc">เลือกห้องที่ว่าง หรือ ห้องที่จะเข้าร่วม</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-box">2</div>
            </div>

            <!-- ขั้นตอนที่ 3 -->
            <div class="timeline-step step-odd theme-green">
                <div class="step-text">
                    <div class="step-title">ขั้นตอนที่ 3</div>
                    <div class="step-desc">เลือกรายการภาพยนตร์ที่ต้องการรับชม (กรณีเลือกชมภาพยนตร์)</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-box">3</div>
            </div>

            <!-- ขั้นตอนที่ 4 -->
            <div class="timeline-step step-even theme-pink">
                <div class="step-text">
                    <div class="step-title">ขั้นตอนที่ 4</div>
                    <div class="step-desc">ระบุจำนวนผู้เข้าใช้และกรอกรหัสนักศึกษา ตามจำนวนที่กำหนด</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-box">4</div>
            </div>

            <!-- ขั้นตอนที่ 5 -->
            <div class="timeline-step step-odd theme-coral">
                <div class="step-text">
                    <div class="step-title">ขั้นตอนที่ 5</div>
                    <div class="step-desc">ตรวจสอบข้อมูลที่ลงทะเบียนแล้วกดปุ่มยืนยัน</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-box">5</div>
            </div>
        </div>
    </section>

    <!-- 5. ส่วนท้ายเว็บไซต์ (Footer) -->
    <footer class="bg-white border-top py-4 mt-5">
        <div class="container text-center text-muted small">
            <p class="mb-1 fw-semibold text-dark">บริการโสตทัศนวัสดุ ชั้น 6 อาคารบรรณราชนครินทร์</p>
            <p class="mb-0">สำนักวิทยบริการและเทคโนโลยีสารสนเทศ มหาวิทยาลัยราชภัฏนครปฐม ติดต่อ 034109300 ต่อ 3443</p>
        </div>
    </footer>

    <!-- Modal เข้าสู่ระบบ SSO (รูปแบบตามระบบสำนักวิทยบริการฯ มรภ.นครปฐม) -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-3 shadow-lg overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold">เข้าสู่ระบบ SSO</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="auth/login_process.php" method="POST">
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <img src="https://dept.npru.ac.th/acit/data/images/logoaritnpru.png" alt="ARIT NPRU Logo" style="height: 92px; width: auto; object-fit: contain;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">รหัสประจำตัว</label>
                        <input type="text" name="username" class="form-control" placeholder="โปรดใส่รหัสประจำตัว" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold mb-1">รหัสผ่าน</label>
                        <input type="password" name="password" class="form-control" placeholder="โปรดใส่รหัสผ่าน" required>
                    </div>

                    <div class="text-danger small fw-medium">
                        รหัส SSO ที่เข้าใช้ Wi-Fi มหาวิทยาลัย
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary px-4">เข้าสู่ระบบ</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>