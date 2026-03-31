<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TOP TECH - حلول تقنية وتسويقية متكاملة</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="{{ asset('frontend/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/try.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/user.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/mediaquery.css') }}">

    <style>
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-container {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 20px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #1E3A8A, #2563EB);
            border-radius: 20px 20px 0 0;
        }

        .modal-header h3 {
            margin: 0;
            color: white;
            font-size: 24px;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: white;
            transition: color 0.3s;
        }

        .close-modal:hover {
            color: #FACC15;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1F2937;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #E5E7EB;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2563EB;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1E3A8A, #2563EB);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .error-message {
            color: #EF4444;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .request-sercive, .ask, .btn-primary, .ask-services button {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Modal Structure -->
    <div id="serviceModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h3><i class="fas fa-handshake"></i> طلب خدمة</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="serviceForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> الاسم الكامل *</label>
                        <input type="text" id="name" name="name" placeholder="أدخل اسمك الكامل" required>
                        <span class="error-message" id="nameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> البريد الإلكتروني *</label>
                        <input type="email" id="email" name="email" placeholder="example@domain.com" required>
                        <span class="error-message" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> رقم الهاتف *</label>
                        <input type="tel" id="phone" name="phone" placeholder="+1234567890" required>
                        <span class="error-message" id="phoneError"></span>
                    </div>

                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment"></i> رسالتك (اختياري)</label>
                        <textarea id="message" name="message" placeholder="اكتب تفاصيل طلبك هنا..."></textarea>
                        <span class="error-message" id="messageError"></span>
                    </div>

                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane"></i> إرسال الطلب
                    </button>
                </form>
            </div>
        </div>
    </div>

    <header>
        <img src="{{ asset('frontend/img/logo.png') }}" class="logo">
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>
        <ul>
            <li><a href="#" class="active">الصفحة الرئيسية</a></li>
            <li><a href="#">المميزات</a></li>
            <li><a href="#">الخدمات</a></li>
            <li><a href="#">آراء العملاء</a></li>
            <li><a href="#">تواصل معنا</a></li>
        </ul>
        <a class="request-sercive" onclick="openModal()">أطلب الخدمة</a>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>مشكلتك ليست في التسويق..مشكلتك</h1>
            <span>أن كل شيء يعمل لوحده</span>
            <p>في TOP TECH، نبني لك منظومة متكاملة تجمع الاستراتيجية، التصميم، التقنية، والإعلانات لتعمل كآلة واحدة تحقق نتائج حقيقية وقابلة للقياس.</p>
            <div class="btns">
                <a href="#" class="ask" onclick="openModal()">اطلب الخدمة</a>
                <a href="#" class="discocer">أستكشف خدماتنا</a>
            </div>
        </div>
        <div class="hero-img">
            <img src="{{ asset('frontend/img/hero.jpeg') }}">
        </div>
    </section>

    <section class="statics">
        <div class="clinints">
            <span class="number">+5,000</span>
            <span>عميل وثقت بخدماتنا الرقمية</span>
        </div>
        <div class="clinints">
            <span class="number">+250</span>
            <span>مشروع تقني وتسويقي تم تنفيذه بنجاح</span>
        </div>
        <div class="clinints">
            <span class="number">99,9%</span>
            <span>معدل رضا العملاء عن النتائج</span>
        </div>
    </section>

    <section class="why-us">
        <span>لماذا تختار TOP TECH؟ لأننا لا نقدم خدمات… بل نبني نتائج</span>
        <p>نقدّم حلولًا تقنية وتسويقية متكاملة تساعدك على النمو الحقيقي — من الاستراتيجية إلى التنفيذ، كل شيء يعمل بتناغم لتحقيق أهدافك.</p>
        <section class="content">
            <div class="active">
                <i class="fa-solid fa-house"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line"></i>
                <span>استراتيجية مبنية على البيانات</span>
                <p>نحلل السوق وسلوك العملاء لنصنع قرارات ذكية تقود إلى نتائج قابلة للقياس.</p>
            </div>
        </section>
    </section>

    <section class="about-us">
        <!-- Left: Timeline visual -->
        <div class="timeline-wrap" id="timelineWrap">
            <!-- SVG Curved Path -->
            <svg class="curve-svg" viewBox="0 0 500 420" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="pathGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#F5C518"/>
                        <stop offset="100%" stop-color="#F5C518" stop-opacity="0.3"/>
                    </linearGradient>
                </defs>
                <!-- Main curve -->
                <path id="mainPath" d="M 480,390 C 380,310 260,220 190,150 C 140,100 80,60 20,20" stroke="url(#pathGrad)" stroke-width="3" fill="none" stroke-dasharray="700" stroke-dashoffset="700" style="transition: stroke-dashoffset 1.8s ease"/>
                <!-- Dots on path -->
                <circle cx="480" cy="390" r="7" fill="#F5C518" opacity="0" class="dot-anim" style="transition-delay:0s"/>
                <circle cx="250" cy="210" r="7" fill="#F5C518" opacity="0" class="dot-anim" style="transition-delay:0.6s"/>
                <circle cx="20" cy="20" r="7" fill="#F5C518" opacity="0" class="dot-anim" style="transition-delay:1.2s"/>
            </svg>

            <!-- Step 1 -->
            <div class="step step-1" id="s1">
                <div class="step-number">1</div>
                <div class="step-title">التحليل والاستراتيجية</div>
                <div class="step-desc">نبدأ بفهم عميق لسوقك وجمهورك ونقاط القوة والضعف لنضع خطة واضحة تقود النتائج</div>
            </div>

            <!-- Step 2 -->
            <div class="step step-2" id="s2">
                <div class="step-number">2</div>
                <div class="step-title">التنفيذ وبناء الحلول</div>
                <div class="step-desc">نقوم بتصميم وتطوير كل ما تحتاجه — من الهوية والموقع إلى الحملات والإعلانات</div>
            </div>

            <!-- Step 3 -->
            <div class="step step-3" id="s3">
                <div class="step-number">3</div>
                <div class="step-title">التحليل والتحسين المستمر</div>
                <div class="step-desc">نراقب الأداء ونحسّن النتائج باستمرار لضمان تحقيق أعلى عائد على الاستثمار</div>
            </div>
        </div>

        <!-- Right: Text -->
        <div class="about-us-text">
            <h1>نحوّل فكرتك إلى<br/>منظومة نمو متكاملة</h1>
            <p>في TOP TECH، لا نعمل بشكل عشوائي — بل نتبع منهجية واضحة تجمع بين التحليل العميق، التنفيذ، والتحسين المستمر لتحقيق نتائج حقيقية.</p>
            <button class="btn-primary" onclick="openModal()">اطلب خدمة</button>
        </div>
    </section>

    <section class="services">
        <span class="title">خدماتنا — ما تحتاجه لبناء</span>
        <p>نقدم في TOP TECH مجموعة متكاملة من الخدمات التقنية والتسويقية التي تعمل معًا بتناغم لتحقيق نتائج حقيقية ومستدامة.</p>
        <div class="cotnent">
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-user"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-chart-line"></i>
                <span class="title">التصميم الجرافيكي</span>
                <p>نبني هوية بصرية قوية تعكس علامتك وتجذب جمهورك.</p>
            </div>
        </div>
    </section>

    <section class="users">
        <span class="title">ماذا يقول مستخدمونا عن Top Tech</span>
    </section>

    <section class="contact-us">
        <span class="title">تواصل معنا</span>
        <p>سواء كان لديك سؤال، ملاحظة، أو فكرة رائعة — فريقنا يحب الاستماع إليك!</p>
        <div class="content">
            <div class="contact-form">
                <form action="">
                    <div class="input-group">
                        <input type="text" id="name" placeholder=" " required>
                        <label for="name">الاسم</label>
                    </div>
                    <div class="input-group">
                        <input type="text" id="name" placeholder=" " required>
                        <label for="name">البريد الالكتروني</label>
                    </div>
                    <div class="input-group">
                        <input type="text" id="name" placeholder=" " required>
                        <label for="name">الدولة</label>
                    </div>
                    <div class="input-group">
                        <input type="text" id="name" placeholder=" " required>
                        <label for="name">موضوع الرسالة</label>
                    </div>
                    <div class="input-group">
                        <textarea id="message" placeholder=" " required></textarea>
                        <label for="message">محتوى الرسالة</label>
                    </div>
                    <button>اطلب الخدمة</button>
                </form>
            </div>
            <div class="contact-img">
                <img src="{{ asset('frontend/img/MAP.png') }}">
            </div>
        </div>
    </section>

    <section class="ask-services">
        <div class="bg-shape left-1"></div>
        <div class="bg-shape left-2"></div>
        <div class="bg-shape right-1"></div>
        <div class="bg-shape right-2"></div>
        <div class="content">
            <span class="title">جاهز لتنمية أعمالك؟</span>
            <p>ابدأ الآن مع TOP TECH ودعنا نبني لك منظومة رقمية تحقق نتائج حقيقية.</p>
            <button onclick="openModal()">اطلب الخدمة</button>
        </div>
    </section>

    <footer>
        <div class="content">
            <div class="info">
                <span>توب تك</span>
                <p>نساعد الشركات على النمو من خلال حلول تقنية وتسويقية متكاملة تجمع بين الاستراتيجية، الإبداع، والتنفيذ باحتراف.</p>
                <div class="social">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>

            <div class="links">
                <span>روابط سريعة</span>
                <ul>
                    <li><a href="#">الرئيسية</a></li>
                    <li><a href="#">مميزات</a></li>
                    <li><a href="#">خدمات</a></li>
                    <li><a href="#">اراء العملاء</a></li>
                    <li><a href="#">تواصل معنا</a></li>
                </ul>
            </div>
            <div class="links">
                <span>خدماتنا</span>
                <ul>
                    <li><a href="#">التصميم الجرافيكي</a></li>
                    <li><a href="#">تطوير الويب</a></li>
                    <li><a href="#">التسويق الرقمي</a></li>
                    <li><a href="#">تحسين محركات البحث</a></li>
                    <li><a href="#">إعلانات ممولة</a></li>
                </ul>
            </div>
            <div class="contacts">
                <span>معلومات التواصل</span>
                <div class="contatct">
                    <div class="con">
                        <span>Toptechdz98@gmail.com</span>
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <div class="con">
                        <span>+213794559377</span>
                        <i class="fa-solid fa-phone"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <span>© 2024 توب تك. جميع الحقوق محفوظة.</span>
            <span>توب تك - تصميم وتطوير بواسطة فريق TOP TECH</span>
        </div>
    </footer>

    <!-- jQuery and SweetAlert Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Modal functions
        function openModal() {
            document.getElementById('serviceModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('serviceModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            resetForm();
        }

        function resetForm() {
            document.getElementById('serviceForm').reset();
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.form-group input, .form-group textarea').forEach(el => {
                el.style.borderColor = '#E5E7EB';
            });
        }

        // Close modal when clicking outside
        document.getElementById('serviceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Handle form submission
        $('#serviceForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous errors
            $('.error-message').text('');
            $('.form-group input, .form-group textarea').css('border-color', '#E5E7EB');

            // Disable submit button
            const $submitBtn = $('#submitBtn');
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...');

            // Get form data
            const formData = {
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                message: $('#message').val(),
                _token: $('input[name="_token"]').val()
            };

            // Send AJAX request
            $.ajax({
                url: '/services',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        // Show success modal with SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'تم بنجاح!',
                            text: response.message,
                            confirmButtonColor: '#2563EB',
                            confirmButtonText: 'حسناً',
                            backdrop: true,
                            timer: 3000,
                            timerProgressBar: true
                        });

                        // Close modal and reset form
                        closeModal();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        // Validation errors
                        const errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            $(`#${field}Error`).text(messages[0]);
                            $(`#${field}`).css('border-color', '#EF4444');
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في البيانات',
                            text: 'يرجى التحقق من البيانات المدخلة',
                            confirmButtonColor: '#EF4444',
                            confirmButtonText: 'حسناً'
                        });
                    } else {
                        // Server error
                        Swal.fire({
                            icon: 'error',
                            title: 'حدث خطأ!',
                            text: xhr.responseJSON?.message || 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.',
                            confirmButtonColor: '#EF4444',
                            confirmButtonText: 'حسناً'
                        });
                    }
                },
                complete: function() {
                    // Re-enable submit button
                    $submitBtn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> إرسال الطلب');
                }
            });
        });

        // Mobile menu toggle
        document.getElementById('mobile-menu').addEventListener('click', function() {
            const navList = document.querySelector('header ul');
            navList.classList.toggle('show');
        });

        // Timeline animation observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const path = document.getElementById('mainPath');
                    if (path) path.style.strokeDashoffset = '0';

                    document.querySelectorAll('.dot-anim').forEach((dot, i) => {
                        setTimeout(() => {
                            dot.style.opacity = '1';
                            dot.style.transition = 'opacity 0.4s';
                        }, 400 + i * 600);
                    });

                    ['s1','s2','s3'].forEach((id, i) => {
                        setTimeout(() => {
                            const element = document.getElementById(id);
                            if (element) element.classList.add('visible');
                        }, 300 + i * 500);
                    });

                    observer.disconnect();
                }
            });
        }, { threshold: 0.2 });

        const timelineWrap = document.getElementById('timelineWrap');
        if (timelineWrap) observer.observe(timelineWrap);
    </script>
</body>
</html>
