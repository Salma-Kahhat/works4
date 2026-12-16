<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="دليل تفاعلي مبسط لمشاركة الموارد عبر المصادر CORS">
  <title>CORS | دليل تفاعلي</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <div class="progress" id="progress"></div>
  <header class="header">
    <a class="brand" href="#top"><span class="brand-icon">C</span><span><b>CORS</b><small>WEB SECURITY GUIDE</small></span></a>
    <button class="menu-btn" id="menuBtn" aria-label="فتح القائمة" aria-expanded="false">☰</button>
    <nav id="nav">
      <a href="#learn">الفكرة الأساسية</a><a href="#uses">الاستخدامات</a><a href="#lab">جرّب بنفسك</a><a href="#demo">التجربة العملية</a>
    </nav>
    <a class="header-link" href="#lab">ابدأ التجربة <span>←</span></a>
  </header>

  <main id="top">
    <section class="hero wrap">
      <div class="hero-copy">
        <span class="eyebrow"><i></i> أمن الويب · تجربة تعليمية</span>
        <h1>كيف تتواصل المواقع<br><em>بأمان؟</em></h1>
        <p class="hero-lead">دليل مختصر يشرح كيف يسمح CORS للمتصفح بقراءة الموارد من مصدر مختلف، مع أمثلة وتجربة تفاعلية مستوحاة من ورقة البحث.</p>
        <div class="hero-actions">
          <a class="btn primary" href="#learn">اكتشفي الفكرة <span>↓</span></a>
          <a class="btn outline" href="#lab">انتقلي للمختبر</a>
        </div>
        <div class="hero-tags"><span>HTTP Headers</span><span>Browser Security</span><span>API</span></div>
      </div>
      <div class="hero-art" aria-label="رسم توضيحي لاتصال واجهة وخادم">
        <div class="halo halo-one"></div><div class="halo halo-two"></div>
        <div class="node node-front"><span>واجهة المستخدم</span><b>localhost:5500</b><small>FRONTEND</small></div>
        <div class="connection"><span>طلب HTTP</span><b>⇄</b><span>استجابة</span></div>
        <div class="node node-server"><span>خادم البيانات</span><b>localhost:3000</b><small>BACKEND API</small></div>
        <div class="shield">✓</div>
        <span class="float-chip chip-a">Origin</span><span class="float-chip chip-b">Access-Control-Allow-Origin</span>
      </div>
    </section>

    <section class="learn wrap" id="learn">
      <div class="section-head">
        <span class="eyebrow">01 / الفكرة الأساسية</span>
        <h2>ما المقصود بـ <em>CORS؟</em></h2>
        <p>ثلاث نقاط تكفي لفهم الفكرة قبل مشاهدة التطبيق.</p>
      </div>
      <div class="concept-grid">
        <button class="concept active" data-concept="meaning"><span class="concept-no">01</span><b>ما هو CORS؟</b><small>التعريف والهدف</small><span class="concept-arrow">＋</span></button>
        <button class="concept" data-concept="origin"><span class="concept-no">02</span><b>ما هو المصدر؟</b><small>Origin</small><span class="concept-arrow">＋</span></button>
        <button class="concept" data-concept="headers"><span class="concept-no">03</span><b>ترويسات CORS</b><small>HTTP Headers</small><span class="concept-arrow">＋</span></button>
      </div>
      <article class="concept-detail" id="conceptDetail" aria-live="polite">
        <span class="detail-mark">CORS</span><div><h3>مشاركة الموارد عبر المصادر</h3><p>هي آلية أمان في المتصفحات تسمح للخادم بتحديد المصادر الخارجية المسموح لها بقراءة موارده، وذلك باستخدام ترويسات HTTP. وهي لا تعني تعطيل سياسة الأصل الواحد، بل تحدد الاستثناءات المسموح بها.</p></div>
      </article>

      <div class="steps-panel">
        <div class="steps-title"><div><span class="eyebrow">كيف تتم العملية؟</span><h3>تنقّلي بين خطوات الطلب</h3></div><span class="step-counter" id="stepCounter">1 / 4</span></div>
        <div class="step-track"><span id="stepFill"></span></div>
        <div class="step-content"><span class="step-number" id="stepNumber">01</span><div><h4 id="stepTitle">يرسل المتصفح الطلب</h4><p id="stepDescription">تطلب صفحة الويب موردًا من خادم موجود على مصدر مختلف.</p></div></div>
        <div class="step-actions"><button class="btn outline small" id="prevStep" disabled>السابق</button><button class="btn primary small" id="nextStep">الخطوة التالية ←</button></div>
      </div>
    </section>

    <section class="uses-section wrap" id="uses">
      <div class="section-head"><span class="eyebrow">02 / أين نراه؟</span><h2>أمثلة من <em>الواقع</em></h2><p>يظهر CORS في تطبيقات وخدمات نستخدمها يوميًا.</p></div>
      <div class="uses-grid">
        <article class="use-card"><span>01</span><h3>GitHub REST API</h3><p>يسمح بطلبات المتصفح من أصول مختلفة، ويعيد ترويسة تسمح بالوصول العام.</p></article>
        <article class="use-card"><span>02</span><h3>Amazon S3</h3><p>يمكن ضبط الأصول والطرق المسموحة عند مشاركة الملفات والخطوط من الحاوية.</p></article>
        <article class="use-card"><span>03</span><h3>Express وCloudFront</h3><p>تُضاف ترويسات CORS عبر وسيط Express أو سياسة ترويسات الاستجابة في CloudFront.</p></article>
      </div>
      <div class="benefit-strip"><b>الفائدة باختصار</b><span>للمبرمج: فصل الواجهة عن API</span><span>للشركة: تحديد الجهات المسموح لها</span><span>للمستخدم: خدمات مترابطة مع بقاء سياسة المتصفح</span></div>
    </section>

    <section class="lab" id="lab">
      <div class="wrap">
        <div class="section-head light">
          <span class="eyebrow">02 / المختبر التفاعلي</span>
          <h2>جرّبي CORS <em>بنفسك</em></h2>
          <p>غيّري إعداد الخادم، ثم أرسلي الطلب ولاحظي كيف تتغير النتيجة.</p>
        </div>
        <div class="lab-grid">
          <div class="lab-controls">
            <div class="lab-label"><span class="live"></span> إعدادات الخادم</div>
            <h3>هل يسمح الخادم لهذا المصدر؟</h3>
            <p>المصدر الطالب: <code>http://localhost:5500</code></p>
            <div class="switch-row"><div><b id="switchText">CORS غير مفعّل</b><small>السماح بقراءة الاستجابة</small></div><button id="corsSwitch" class="switch" role="switch" aria-checked="false" aria-label="تفعيل CORS"><span></span></button></div>
            <label class="field-label" for="allowOrigin">قيمة Access-Control-Allow-Origin</label>
            <select id="allowOrigin">
              <option value="none">لا توجد ترويسة</option>
              <option value="same">http://localhost:5500</option>
              <option value="other">https://trusted.example</option>
              <option value="star">*</option>
            </select>
            <div class="lab-buttons"><button class="btn primary" id="sendRequest">إرسال طلب fetch <span>↗</span></button><button class="btn ghost-light" id="resetLab">إعادة ضبط ↺</button></div>
          </div>
          <div class="terminal">
            <div class="terminal-head"><div><i></i><i></i><i></i><b>نتيجة المحاكاة</b></div><span id="requestStatus">READY</span></div>
            <div class="terminal-body" id="terminalBody" aria-live="polite">
              <div class="terminal-placeholder"><span>⌁</span><b>بانتظار إرسال الطلب</b><small>اضغطي على زر «إرسال طلب fetch» لبدء المحاكاة.</small></div>
            </div>
            <div class="terminal-foot" id="terminalExplain">ستظهر هنا نتيجة التحقق من ترويسة CORS وشرح سبب نجاح الطلب أو حجبه.</div>
          </div>
        </div>
        <div class="lab-note">تُرسل إعدادات المختبر إلى خادم PHP محلي لتحليلها وإرجاع نتيجة المحاكاة.</div>
      </div>
    </section>

    <section class="setup-band">
      <div class="wrap setup-grid"><div><span class="eyebrow">03 / إعداد سريع</span><h2>تفعيل CORS في <em>Express</em></h2><p>حددي المصدر الموثوق، ثبّتي الحزمة، ثم أضيفيها كوسيط قبل تعريف المسارات.</p></div>
        <div class="setup-code"><div class="code-head"><span>server.js</span><button class="copy" data-copy='npm install cors'>نسخ أمر التثبيت</button></div><pre><code>const cors = require("cors");
app.use(cors({ origin: "https://app.example" }));</code></pre></div>
      </div>
    </section>

    <section class="wrap extra">
      <div class="section-head">
        <span class="eyebrow">03 / مفاهيم مهمة</span>
        <h2>طلبات بسيطة أم <em>Preflight؟</em></h2>
        <p>بدّلي بين النوعين لمقارنة طريقة التعامل مع كل طلب.</p>
      </div>
      <div class="switch-tabs" role="tablist">
        <button class="type-tab active" data-type="simple" role="tab" aria-selected="true">Simple Request</button>
        <button class="type-tab" data-type="preflight" role="tab" aria-selected="false">Preflight Request</button>
      </div>
      <div class="type-panel" id="typePanel" aria-live="polite">
        <div class="type-icon">GET</div><div><h3>الطلب البسيط</h3><p>بعض الطلبات التي تستوفي شروطًا محددة يمكن إرسالها دون طلب تحقق مسبق OPTIONS. يظل المتصفح بحاجة إلى فحص ترويسات الاستجابة قبل إتاحتها لشفرة الصفحة.</p><div class="code-line"><code>GET /api/data</code><button class="copy" data-copy="GET /api/data">نسخ</button></div></div>
      </div>
      <div class="accordion">
        <button class="accordion-btn" aria-expanded="false"><span>ما وظيفة طلب OPTIONS؟</span><b>＋</b></button>
        <div class="accordion-body"><p>يستخدمه المتصفح في مرحلة التحقق المسبق ليسأل الخادم عمّا إذا كان يسمح بالطريقة والترويسات المطلوبة قبل إرسال الطلب الفعلي.</p></div>
        <button class="accordion-btn" aria-expanded="false"><span>هل CORS يحمي الخادم من كل الهجمات؟</span><b>＋</b></button>
        <div class="accordion-body"><p>لا. CORS يحدد ما يمكن لشفرة صفحات الويب قراءته عبر المتصفح، ولا يُعد بديلًا عن المصادقة والتفويض والتحقق من المدخلات وبقية ضوابط أمن الخادم.</p></div>
        <button class="accordion-btn" aria-expanded="false"><span>هل يمكن استخدام النجمة (*)؟</span><b>＋</b></button>
        <div class="accordion-body"><p>يمكن استخدامها للسماح بالوصول من أي مصدر في حالات مناسبة، لكن لا يصح استخدامها عشوائيًا، ولا يمكن جمعها مع طلبات مشاركة بيانات الاعتماد بالطريقة نفسها.</p></div>
      </div>
    </section>

    <section class="demo-summary wrap" id="demo">
      <div class="section-head"><span class="eyebrow">04 / خلاصة التجربة العملية</span><h2>ماذا أظهرت <em>الاختبارات؟</em></h2><p>التجربة في البحث استخدمت واجهة على المنفذ 3000 وAPI على المنفذ 4000.</p></div>
      <div class="results-grid">
        <article class="result-card fail"><b>GET /no-cors</b><strong>فشل</strong><p>وصل الطلب إلى الخادم، لكن المتصفح منع الصفحة من قراءة الرد لغياب ترويسة السماح.</p></article>
        <article class="result-card pass"><b>GET /with-cors</b><strong>200 OK</strong><p>نجح الطلب عندما أعاد الخادم Access-Control-Allow-Origin المطابقة للمصدر.</p></article>
        <article class="result-card pass"><b>DELETE /items/42</b><strong>200 OK</strong><p>ظهر OPTIONS أولًا للتحقق من الطريقة والترويسة المخصصة، ثم نُفذ DELETE.</p></article>
      </div>
      <p class="demo-note">الاستنتاج: اختلاف المنفذ وحده يجعل الأصلين مختلفين، وCORS يقيّد قراءة الاستجابة في المتصفح ولا يحمي API بدل المصادقة والتفويض.</p>
    </section>

    <section class="quiz" id="quiz">
      <div class="wrap quiz-wrap">
        <div class="quiz-intro"><span class="eyebrow">04 / اختبري معلوماتك</span><h2>هل فهمتِ <em>CORS؟</em></h2><p>أجيبي عن الأسئلة القصيرة واحصلي على نتيجتك فورًا.</p><div class="quiz-score"><strong id="score">0</strong><span>إجابة صحيحة</span></div></div>
        <div class="quiz-card">
          <div class="quiz-top"><span id="questionCount">السؤال 1 من 3</span><div class="quiz-progress"><i id="quizProgress"></i></div></div>
          <h3 id="questionText">ما الهدف الأساسي من CORS؟</h3>
          <div class="answers" id="answers">
            <button class="answer" data-answer="0">تحديد المصادر المسموح لها بقراءة الموارد</button>
            <button class="answer" data-answer="1">تشفير كلمات المرور</button>
            <button class="answer" data-answer="2">منع جميع طلبات HTTP</button>
          </div>
          <div class="quiz-feedback" id="quizFeedback" aria-live="polite"></div>
          <div class="quiz-actions"><button class="btn primary small" id="nextQuestion" disabled>السؤال التالي ←</button><button class="text-btn" id="restartQuiz">إعادة الاختبار</button></div>
        </div>
      </div>
    </section>
  </main>
  <footer class="footer wrap">
    <div class="footer-brand">
      <a class="brand" href="#top"><span class="brand-icon">C</span><span><b>CORS</b><small>WEB SECURITY GUIDE</small></span></a>
      <p>ملخص تفاعلي لأهم أفكار ورقة البحث عن مشاركة الموارد بين الأصول المختلفة.</p>
      <span class="footer-pill">✦ تعلّم · جرّب · اختبر</span>
    </div>
    <div>
      <h4 class="footer-heading">استكشفي الموقع</h4>
      <div class="footer-links">
        <a href="#learn">فهم أساسيات CORS</a>
        <a href="#uses">أمثلة الاستخدام</a>
        <a href="#demo">نتائج التجربة العملية</a>
        <a href="#lab">المختبر التفاعلي</a>
        <a href="#quiz">اختبار المعلومات</a>
        <a href="#top">العودة إلى الأعلى ↑</a>
      </div>
    </div>
    <div>
      <h4 class="footer-heading">محتويات الدليل</h4>
      <div class="footer-links">
        <a href="#learn">المصدر والترويسات</a>
        <a href="#lab">محاكاة استجابة الخادم</a>
        <a href="#learn">خطوات عمل CORS</a>
        <a href="#quiz">أسئلة للمراجعة</a>
      </div>
    </div>
    <div class="footer-bottom">
      <small>© 2026 CORS Interactive Guide — جميع الحقوق محفوظة.</small>
      <small>تم تطويره باستخدام HTML · CSS · JavaScript · PHP</small>
    </div>
  </footer>
</body>
</html>