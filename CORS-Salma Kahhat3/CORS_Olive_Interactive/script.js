(() => {
  "use strict";
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

  // Mobile navigation
  const menuBtn = $("#menuBtn"), nav = $("#nav");
  menuBtn?.addEventListener("click", () => {
    const opened = nav.classList.toggle("open");
    menuBtn.setAttribute("aria-expanded", String(opened));
    menuBtn.textContent = opened ? "×" : "☰";
  });
  $$("#nav a").forEach(link => link.addEventListener("click", () => {
    nav.classList.remove("open");
    menuBtn?.setAttribute("aria-expanded", "false");
    if (menuBtn) menuBtn.textContent = "☰";
  }));

  // Reading progress
  const progress = $("#progress");
  const updateProgress = () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    progress.style.width = `${max > 0 ? (scrollY / max) * 100 : 0}%`;
  };
  window.addEventListener("scroll", updateProgress, { passive: true });
  updateProgress();

  // Concept cards
  const concepts = {
    meaning: ["مشاركة الموارد عبر المصادر", "هي آلية أمان في المتصفحات تسمح للخادم بتحديد المصادر الخارجية المسموح لها بقراءة موارده، وذلك باستخدام ترويسات HTTP. وهي لا تعني تعطيل سياسة الأصل الواحد، بل تحدد الاستثناءات المسموح بها.", "CORS"],
    origin: ["ما المقصود بالمصدر (Origin)؟", "يتكوّن المصدر من ثلاثة عناصر: البروتوكول، واسم النطاق، ورقم المنفذ. إذا اختلف أحد هذه العناصر بين عنوانين، فهما يُعدّان مصدرين مختلفين بالنسبة للمتصفح.", "URL"],
    headers: ["ترويسات HTTP الأساسية", "من أهم الترويسات: Access-Control-Allow-Origin لتحديد المصدر المسموح، وAccess-Control-Allow-Methods لتحديد الطرق، وAccess-Control-Allow-Headers لتحديد الترويسات التي يمكن استخدامها.", "HTTP"]
  };
  $$(".concept").forEach(card => card.addEventListener("click", () => {
    $$(".concept").forEach(item => item.classList.toggle("active", item === card));
    const [title, description, mark] = concepts[card.dataset.concept];
    $("#conceptDetail").innerHTML = `<span class="detail-mark">${mark}</span><div><h3>${title}</h3><p>${description}</p></div>`;
  }));

  // Step-by-step interaction
  const steps = [
    ["يرسل المتصفح الطلب", "تطلب صفحة الويب موردًا من خادم موجود على مصدر مختلف."],
    ["يتحقق المتصفح من نوع الطلب", "يفحص المتصفح ما إذا كان الطلب بسيطًا أم يحتاج إلى تحقق مسبق Preflight."],
    ["يرد الخادم بالترويسات", "يرسل الخادم الاستجابة، وقد تتضمن ترويسات تحدد المصدر والطرق والترويسات المسموح بها."],
    ["يقرر المتصفح إتاحة الاستجابة", "إذا كانت الترويسات مناسبة، يتيح المتصفح للصفحة قراءة الاستجابة؛ وإلا يمنع JavaScript من الوصول إليها."]
  ];
  let stepIndex = 0;
  const renderStep = () => {
    $("#stepCounter").textContent = `${stepIndex + 1} / ${steps.length}`;
    $("#stepNumber").textContent = String(stepIndex + 1).padStart(2, "0");
    $("#stepTitle").textContent = steps[stepIndex][0];
    $("#stepDescription").textContent = steps[stepIndex][1];
    $("#stepFill").style.width = `${((stepIndex + 1) / steps.length) * 100}%`;
    $("#prevStep").disabled = stepIndex === 0;
    $("#nextStep").textContent = stepIndex === steps.length - 1 ? "العودة للبداية ↺" : "الخطوة التالية ←";
  };
  $("#prevStep").addEventListener("click", () => { if (stepIndex > 0) stepIndex--; renderStep(); });
  $("#nextStep").addEventListener("click", () => { stepIndex = stepIndex === steps.length - 1 ? 0 : stepIndex + 1; renderStep(); });

  // CORS lab simulator
  const switchBtn = $("#corsSwitch"), originSelect = $("#allowOrigin");
  let corsOn = false;
  const updateSwitch = () => {
    switchBtn.setAttribute("aria-checked", String(corsOn));
    $("#switchText").textContent = corsOn ? "CORS مفعّل" : "CORS غير مفعّل";
  };
  switchBtn.addEventListener("click", () => {
    corsOn = !corsOn;
    if (corsOn && originSelect.value === "none") originSelect.value = "same";
    if (!corsOn) originSelect.value = "none";
    updateSwitch();
  });
  originSelect.addEventListener("change", () => {
    corsOn = originSelect.value !== "none";
    updateSwitch();
  });
  $("#sendRequest").addEventListener("click", async () => {
    const value = originSelect.value;
    const body = $("#terminalBody"), status = $("#requestStatus");
    const sendButton = $("#sendRequest");
    sendButton.disabled = true;
    status.textContent = "PROCESSING";
    body.innerHTML = `<div class="terminal-placeholder"><span>⌁</span><b>جارٍ التواصل مع خادم PHP...</b><small>يتم تحليل إعدادات CORS على الخادم.</small></div>`;
    try {
      const response = await fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ allowOrigin: value })
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const result = await response.json();
      status.textContent = result.status;
      if (result.allowed) {
        body.innerHTML = `<div class="result-title success">✓ ${result.title}</div>${result.requestLine}\n${result.headerLine}\n\n${JSON.stringify(result.data, null, 2)}`;
      } else {
        body.innerHTML = `<div class="result-title error">× ${result.title}</div>${result.requestLine}\n\n${result.error}`;
      }
      $("#terminalExplain").textContent = result.explanation;
    } catch (error) {
      status.textContent = "SERVER ERROR";
      body.textContent = "تعذر الاتصال بخادم PHP. تأكدي من تشغيل الموقع عبر خادم PHP وليس بفتح الملف مباشرة.";
      $("#terminalExplain").textContent = "شغّلي الأمر php -S localhost:8000 من داخل مجلد الموقع، ثم افتحي http://localhost:8000.";
    } finally {
      sendButton.disabled = false;
    }
  });
  $("#resetLab").addEventListener("click", () => {
    corsOn = false; originSelect.value = "none"; updateSwitch();
    $("#requestStatus").textContent = "READY";
    $("#terminalBody").innerHTML = `<div class="terminal-placeholder"><span>⌁</span><b>بانتظار إرسال الطلب</b><small>اضغطي على زر «إرسال طلب fetch» لبدء المحاكاة.</small></div>`;
    $("#terminalExplain").textContent = "ستظهر هنا نتيجة التحقق من ترويسة CORS وشرح سبب نجاح الطلب أو حجبه.";
  });
  updateSwitch();

  // Simple / preflight tabs
  const typeContent = {
    simple: ["GET", "الطلب البسيط", "بعض الطلبات التي تستوفي شروطًا محددة يمكن إرسالها دون طلب تحقق مسبق OPTIONS. يظل المتصفح بحاجة إلى فحص ترويسات الاستجابة قبل إتاحتها لشفرة الصفحة.", "GET /api/data"],
    preflight: ["OPTIONS", "طلب التحقق المسبق", "قبل إرسال بعض الطلبات، يرسل المتصفح طلب OPTIONS لمعرفة ما إذا كان الخادم يسمح بالطريقة والترويسات المطلوبة. بعد الموافقة، يرسل الطلب الفعلي.", "OPTIONS /api/data"]
  };
  $$(".type-tab").forEach(tab => tab.addEventListener("click", () => {
    $$(".type-tab").forEach(t => {
      const active = t === tab;
      t.classList.toggle("active", active);
      t.setAttribute("aria-selected", String(active));
    });
    const [badge, title, desc, code] = typeContent[tab.dataset.type];
    $("#typePanel").innerHTML = `<div class="type-icon">${badge}</div><div><h3>${title}</h3><p>${desc}</p><div class="code-line"><code>${code}</code><button class="copy" data-copy="${code}">نسخ</button></div></div>`;
  }));

  // Accessible accordion
  $$(".accordion-btn").forEach(button => button.addEventListener("click", () => {
    const body = button.nextElementSibling;
    const open = body.classList.toggle("open");
    button.setAttribute("aria-expanded", String(open));
    button.querySelector("b").textContent = open ? "−" : "＋";
  }));

  // Clipboard with fallback for file:// and restricted browsers
  document.addEventListener("click", async event => {
    const button = event.target.closest("[data-copy]");
    if (!button) return;
    const value = button.dataset.copy;
    const original = button.textContent;
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(value);
      } else {
        const area = document.createElement("textarea");
        area.value = value; area.style.position = "fixed"; area.style.opacity = "0";
        document.body.appendChild(area); area.select();
        const copied = document.execCommand("copy");
        area.remove();
        if (!copied) throw new Error("copy failed");
      }
      button.textContent = "تم النسخ ✓";
    } catch {
      button.textContent = "حددي النص وانسخيه";
    }
    window.setTimeout(() => { button.textContent = original; }, 1800);
  });

  // Quiz
  const questions = [
    {q:"ما الهدف الأساسي من CORS؟",a:["تحديد المصادر المسموح لها بقراءة الموارد","تشفير كلمات المرور","منع جميع طلبات HTTP"],correct:0,why:"صحيح! CORS يحدد متى يسمح المتصفح لصفحة ويب بقراءة استجابة من مصدر مختلف."},
    {q:"ما وظيفة طلب Preflight؟",a:["حذف ملفات الارتباط","الاستفسار من الخادم عن السماح قبل الطلب الفعلي","تسريع تحميل الصور"],correct:1,why:"أحسنتِ! طلب OPTIONS يسبق بعض الطلبات ليتحقق من الطرق والترويسات المسموح بها."},
    {q:"أين تُطبّق سياسة CORS المتعلقة بقراءة الاستجابة؟",a:["في المتصفح","في محرر الأكواد","في نظام التشغيل فقط"],correct:0,why:"صحيح! المتصفح هو الذي يفرض سياسة CORS على قراءة الاستجابة بواسطة JavaScript."}
  ];
  let qIndex = 0, score = 0, answered = false;
  const renderQuestion = () => {
    const q = questions[qIndex]; answered = false;
    $("#questionCount").textContent = `السؤال ${qIndex + 1} من ${questions.length}`;
    $("#quizProgress").style.width = `${((qIndex + 1) / questions.length) * 100}%`;
    $("#questionText").textContent = q.q;
    $("#answers").innerHTML = q.a.map((answer, i) => `<button class="answer" data-answer="${i}">${answer}</button>`).join("");
    $("#quizFeedback").textContent = "";
    $("#nextQuestion").disabled = true;
    $("#nextQuestion").textContent = qIndex === questions.length - 1 ? "عرض النتيجة" : "السؤال التالي ←";
  };
  $("#answers").addEventListener("click", event => {
    const button = event.target.closest(".answer");
    if (!button || answered) return;
    answered = true;
    const q = questions[qIndex], chosen = Number(button.dataset.answer);
    if (chosen === q.correct) score++;
    $$("#answers .answer").forEach((item, i) => {
      item.disabled = true;
      if (i === q.correct) item.classList.add("correct");
      else if (i === chosen) item.classList.add("wrong");
    });
    $("#score").textContent = score;
    $("#quizFeedback").textContent = chosen === q.correct ? q.why : `ليست الإجابة الصحيحة. ${q.why}`;
    $("#nextQuestion").disabled = false;
  });
  $("#nextQuestion").addEventListener("click", () => {
    if (!answered) return;
    if (qIndex < questions.length - 1) { qIndex++; renderQuestion(); }
    else {
      $("#questionText").textContent = `أنهيتِ الاختبار! نتيجتك ${score} من ${questions.length}.`;
      $("#answers").innerHTML = `<p class="quiz-feedback">${score === 3 ? "ممتاز! فهمك للمفاهيم الأساسية قوي." : "راجعي الشرح والتجربة، ثم أعيدي الاختبار لتحسين نتيجتك."}</p>`;
      $("#quizFeedback").textContent = "يمكنك إعادة الاختبار والمحاولة مرة أخرى.";
      $("#nextQuestion").disabled = true;
    }
  });
  $("#restartQuiz").addEventListener("click", () => { qIndex = 0; score = 0; $("#score").textContent = "0"; renderQuestion(); });
  renderQuestion();
})();