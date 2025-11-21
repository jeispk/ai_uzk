<?php
require_once 'includes/config.php';

// 인기 강의 가져오기 (featured)
$featured_query = "SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY sales_count DESC LIMIT 6";
$featured_result = $conn->query($featured_query);

// 최신 강의
$latest_query = "SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 4";
$latest_result = $conn->query($latest_query);

// 통계
$stats_query = "SELECT
    (SELECT COUNT(*) FROM users WHERE user_type = 'user') as total_students,
    (SELECT COUNT(*) FROM products WHERE status = 'active') as total_courses,
    (SELECT SUM(sales_count) FROM products) as total_sales";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

$page_title = '홈';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-background">
        <div class="hero-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <span class="highlight">AI 시대</span>를 함께 준비하는<br>
                시니어를 위한 특별한 교육
            </h1>
            <p class="hero-subtitle">
                어렵고 복잡한 AI 기술, 이제 쉽고 재미있게 배우세요!<br>
                전문 강사가 눈높이에 맞춰 1:1로 친절하게 가르쳐드립니다.
            </p>
            <div class="hero-buttons">
                <a href="courses.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-graduation-cap"></i> 강의 둘러보기
                </a>
                <a href="#about" class="btn btn-outline btn-lg">
                    <i class="fas fa-play-circle"></i> 소개 영상 보기
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <div class="stat-number"><?php echo number_format($stats['total_students'] ?? 0); ?>+</div>
                    <div class="stat-label">수강생</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-book"></i>
                    <div class="stat-number"><?php echo number_format($stats['total_courses'] ?? 0); ?>+</div>
                    <div class="stat-label">강의</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-star"></i>
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">평점</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <div class="section-header">
            <h2>왜 시니어 AI 아카데미인가요?</h2>
            <p>시니어 여러분을 위한 특별한 교육 시스템</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>전문 강사진</h3>
                <p>시니어 교육 전문가들이 눈높이에 맞춰 쉽게 가르쳐드립니다</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-laptop"></i>
                </div>
                <h3>실습 중심 교육</h3>
                <p>이론보다는 직접 해보면서 배우는 실전형 커리큘럼</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>1:1 맞춤 상담</h3>
                <p>개인별 수준에 맞춘 맞춤형 학습 설계 및 관리</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>자유로운 시간</h3>
                <p>원하는 시간에 원하는 장소에서 편하게 수강하세요</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>수료증 발급</h3>
                <p>과정 완료 시 공식 수료증을 발급해드립니다</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-sync"></i>
                </div>
                <h3>평생 복습</h3>
                <p>구매한 강의는 언제든지 다시 볼 수 있습니다</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses -->
<section class="courses-section">
    <div class="container">
        <div class="section-header">
            <h2>인기 강의</h2>
            <p>가장 많은 사랑을 받고 있는 강의들</p>
            <a href="courses.php" class="btn btn-outline">전체 보기 <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="courses-grid">
            <?php while ($course = $featured_result->fetch_assoc()): ?>
                <div class="course-card">
                    <div class="course-image">
                        <img src="images/<?php echo htmlspecialchars($course['image']); ?>"
                             alt="<?php echo htmlspecialchars($course['title']); ?>"
                             onerror="this.src='images/placeholder.jpg'">
                        <?php if ($course['discount_price']): ?>
                            <div class="discount-badge">
                                <?php echo round((1 - $course['discount_price'] / $course['price']) * 100); ?>% 할인
                            </div>
                        <?php endif; ?>
                        <div class="course-level"><?php
                            $levels = ['beginner' => '초급', 'intermediate' => '중급', 'advanced' => '고급'];
                            echo $levels[$course['level']];
                        ?></div>
                    </div>
                    <div class="course-content">
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p><?php echo mb_substr(htmlspecialchars($course['description']), 0, 80) . '...'; ?></p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($course['duration']); ?></span>
                            <span><i class="fas fa-users"></i> <?php echo $course['sales_count']; ?>명 수강</span>
                        </div>
                        <div class="course-footer">
                            <div class="course-price">
                                <?php if ($course['discount_price']): ?>
                                    <span class="original-price"><?php echo formatPrice($course['price']); ?></span>
                                    <span class="discount-price"><?php echo formatPrice($course['discount_price']); ?></span>
                                <?php else: ?>
                                    <span class="discount-price"><?php echo formatPrice($course['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">
                                자세히 보기
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>지금 바로 시작하세요!</h2>
            <p>AI 시대, 당신도 충분히 할 수 있습니다. 우리가 도와드리겠습니다.</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus"></i> 무료 회원가입
                </a>
                <a href="tel:02-1234-5678" class="btn btn-white btn-lg">
                    <i class="fas fa-phone"></i> 02-1234-5678
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>수강생 후기</h2>
            <p>실제 수강생들의 생생한 경험담</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">
                    "처음엔 AI가 너무 어려울 줄 알았는데, 선생님께서 정말 쉽게 가르쳐주셔서
                    이제는 ChatGPT로 글도 쓰고 번역도 하고 있어요. 정말 신세계입니다!"
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>김영희 님</h4>
                        <p>67세 · ChatGPT 마스터 클래스 수강</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">
                    "손자 손녀들과 대화할 주제가 생겼어요. AI로 그림도 그리고
                    재미있는 콘텐츠도 만들어서 자랑했더니 모두 깜짝 놀라더라고요!"
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>박철수 님</h4>
                        <p>72세 · AI 이미지 생성의 달인 수강</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">
                    "70이 넘어서도 새로운 것을 배울 수 있다는 게 너무 즐겁습니다.
                    천천히, 제 속도에 맞춰 가르쳐주셔서 부담 없이 배울 수 있었어요."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>이순자 님</h4>
                        <p>71세 · AI 입문 완전 정복 수강</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
