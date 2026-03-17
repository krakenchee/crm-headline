<?php
$pageTitle = 'CRM4Retail — CRM для роста продаж в рознице | Хэдлайн';
$pageDesc = 'CRM4Retail анализирует покупки клиентов и помогает продавцам продавать больше. Сегментация, бонусы, автоматические акции, подсказки кассирам.';
$currentPage = '';
require_once 'php/header.php';
?>

<!-- ═══════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="hero__bg"></div>
  <div class="container">
      <!-- Content -->
      <div class="hero__content">
        <h1 class="display fade-up">
          CRM для роста<br>продаж в <span class="accent">рознице</span>
        </h1>
        <p class="hero__sub fade-up">
          CRM4Retail анализирует покупки клиентов и помогает продавцам продавать больше — автоматически.
        </p>
        <div class="hero__actions fade-up">
          <button class="btn btn-primary btn-lg" onclick="openModal('modal-demo')">
            Получить демо
            <span>→</span>
          </button>
          <a href="#features" class="btn btn-ghost btn-lg">Узнать больше</a>
        </div>
        <div class="hero__stats fade-up">
          <div>
            <div class="hero__stat-num">+34%</div>
            <div class="hero__stat-label">рост повторных покупок</div>
          </div>
          <div>
            <div class="hero__stat-num">×2.4</div>
            <div class="hero__stat-label">конверсия кассиров</div>
          </div>
          <div>
            <div class="hero__stat-num">150+</div>
            <div class="hero__stat-label">магазинов используют</div>
          </div>
        </div>
      </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     PROBLEM
════════════════════════════════════════════ -->
<section class="problem" id="problem">
  <div class="container">
    <div class="problem__grid">
      <div>
        <span class="problem__label">Проблема</span>
        <h2 class="headline">Бизнес теряет деньги,<br>не зная своих клиентов</h2>
        <p class="problem__lead">Без CRM каждый покупатель — незнакомец. Вы не знаете, кто к вам приходит, что покупает и почему уходит к конкурентам.</p>
      </div>
      <div class="problem__items">
        <div class="problem__item fade-up">
          <div class="problem__item-icon">🙈</div>
          <div>
            <div class="problem__item-text">Не знаете, кто ваши клиенты</div>
            <div class="problem__item-sub">Нет данных о поле, возрасте, предпочтениях покупателей</div>
          </div>
        </div>
        <div class="problem__item fade-up">
          <div class="problem__item-icon">🛒</div>
          <div>
            <div class="problem__item-text">Не помните, что они покупают</div>
            <div class="problem__item-sub">История покупок нигде не сохраняется и не анализируется</div>
          </div>
        </div>
        <div class="problem__item fade-up">
          <div class="problem__item-icon">📉</div>
          <div>
            <div class="problem__item-text">Не можете вернуть их снова</div>
            <div class="problem__item-sub">Нет инструментов для стимулирования повторных покупок</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     FEATURES
════════════════════════════════════════════ -->
<section class="section" id="features">
  <div class="container">
    <div class="section-header">
      <span class="label">Возможности</span>
      <h2 class="headline">Всё, что нужно для роста продаж</h2>
      <p>CRM4Retail — четыре мощных инструмента в одной платформе</p>
    </div>
    <div class="features__grid">
      <div class="feature-card fade-up">
        <div class="feature-card__icon">🎯</div>
        <h3>Сегментация клиентов</h3>
        <p>Система автоматически делит покупателей на сегменты по частоте визитов, среднему чеку и предпочтениям. Вы всегда знаете, кто ваш VIP, а кто давно не приходил.</p>
        <span class="feature-card__tag">AI-анализ</span>
      </div>
      <div class="feature-card fade-up">
        <div class="feature-card__icon">⭐</div>
        <h3>Бонусная программа</h3>
        <p>Гибкая система лояльности: баллы за покупки, кешбэк, привилегии для постоянных клиентов. Настройте за 10 минут и наблюдайте, как клиенты возвращаются снова.</p>
        <span class="feature-card__tag">Лояльность</span>
      </div>
      <div class="feature-card fade-up">
        <div class="feature-card__icon">🎁</div>
        <h3>Персональные акции</h3>
        <p>CRM4Retail запускает акции автоматически — нужному сегменту, в нужное время. «Давно не видели вас» или «Поздравляем с Днём Рождения» — всё без участия менеджера.</p>
        <span class="feature-card__tag">Авто-маркетинг</span>
      </div>
      <div class="feature-card fade-up">
        <div class="feature-card__icon">💡</div>
        <h3>Подсказки на кассе</h3>
        <p>Кассир видит на экране: «Предложите этому клиенту молоко — он берёт его каждый четверг». Персональные рекомендации увеличивают средний чек на 18–25%.</p>
        <span class="feature-card__tag">Upsell</span>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════════ -->
<section class="section how" id="how">
  <div class="container">
    <div class="section-header">
      <span class="label">Как это работает</span>
      <h2 class="headline">От покупки до роста продаж<br>— автоматически</h2>
    </div>
    <div class="how__steps">
      <div class="how__step fade-up">
        <div class="how__step-num">01</div>
        <h3>Клиент покупает</h3>
        <p>Покупатель идентифицируется по карте или номеру телефона. Покупка записывается в базу.</p>
      </div>
      <div class="how__step fade-up">
        <div class="how__step-num">02</div>
        <h3>CRM анализирует</h3>
        <p>Система формирует профиль клиента: что покупает, как часто, в какое время, средний чек.</p>
      </div>
      <div class="how__step fade-up">
        <div class="how__step-num">03</div>
        <h3>Запускает акции</h3>
        <p>Автоматически отправляет персональные предложения: SMS, push или через кассира.</p>
      </div>
      <div class="how__step fade-up">
        <div class="how__step-num">04</div>
        <h3>Клиент возвращается</h3>
        <p>Покупатель видит выгоду и возвращается. Продажи растут без дополнительных затрат на рекламу.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     FOR WHOM (preview)
════════════════════════════════════════════ -->
<section class="section" id="forwhom">
  <div class="container">
    <div class="section-header">
      <span class="label">Для кого</span>
      <h2 class="headline">CRM4Retail подходит любому<br>розничному бизнесу</h2>
    </div>
    <div class="forwhom__grid">
      <div class="forwhom-card fade-up">
        <div class="forwhom-card__icon">🏪</div>
        <h3>Розничные магазины</h3>
        <p>Один магазин или небольшая сеть — CRM4Retail адаптируется под ваш масштаб и начинает работать с первого дня.</p>
        <ul class="forwhom-card__list">
          <li>Быстрое подключение от 2 дней</li>
          <li>Интеграция с кассовым ПО</li>
          <li>Прозрачная аналитика</li>
          <li>Поддержка 24/7</li>
        </ul>
      </div>
      <div class="forwhom-card fade-up">
        <div class="forwhom-card__icon">🏢</div>
        <h3>Розничные сети</h3>
        <p>Управляйте лояльностью клиентов сразу во всех точках. Единая база, сквозная аналитика, централизованные акции.</p>
        <ul class="forwhom-card__list">
          <li>Единая база клиентов</li>
          <li>Управление из одного кабинета</li>
          <li>Аналитика по каждой точке</li>
          <li>API для интеграций</li>
        </ul>
      </div>
      <div class="forwhom-card fade-up">
        <div class="forwhom-card__icon">🤝</div>
        <h3>Франшизы</h3>
        <p>Единые стандарты лояльности для всех франчайзи. Владелец сети контролирует акции и программы, партнёры — свои точки.</p>
        <ul class="forwhom-card__list">
          <li>Разграничение прав доступа</li>
          <li>Брендированные программы</li>
          <li>Отчётность для франчайзеров</li>
          <li>Подключение новых точек за 1 день</li>
        </ul>
      </div>
    </div>
    <div style="text-align:center;margin-top:40px">
      <a href="for-whom.php" class="btn btn-outline">Подробнее о вашем типе бизнеса →</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     CASES PREVIEW
════════════════════════════════════════════ -->
<section class="section" style="background:var(--clr-surface2)" id="cases">
  <div class="container">
    <div class="section-header">
      <span class="label">Кейсы</span>
      <h2 class="headline">Реальные результаты<br>наших клиентов</h2>
    </div>
    <div class="cases__grid">
      <div class="case-card fade-up">
        <div class="case-card__img">
          <div class="case-card__img-bg">🛒</div>
          <span style="font-size:48px;position:relative">🛒</span>
        </div>
        <div class="case-card__body">
          <span class="case-card__tag">Продукты</span>
          <div class="case-card__company">Продмаркет «Уют»</div>
          <p class="case-card__desc">Сеть из 8 магазинов в Ижевске. Внедрили сегментацию и персональные акции. Кассиры получили подсказки по каждому постоянному клиенту.</p>
          <div class="case-card__results">
            <div class="case-card__result"><span>Средний чек</span><span class="case-card__result-val">+22%</span></div>
            <div class="case-card__result"><span>Повторные покупки</span><span class="case-card__result-val">+38%</span></div>
            <div class="case-card__result"><span>Отток клиентов</span><span class="case-card__result-val">−41%</span></div>
          </div>
        </div>
      </div>
      <div class="case-card fade-up">
        <div class="case-card__img">
          <div class="case-card__img-bg">👗</div>
          <span style="font-size:48px;position:relative">👗</span>
        </div>
        <div class="case-card__body">
          <span class="case-card__tag">Одежда</span>
          <div class="case-card__company">Fashion Point</div>
          <p class="case-card__desc">Монобренд с 15 точками. Запустили бонусную программу и автоматические поздравления. Клиенты стали приходить чаще.</p>
          <div class="case-card__results">
            <div class="case-card__result"><span>Лояльные клиенты</span><span class="case-card__result-val">+67%</span></div>
            <div class="case-card__result"><span>Частота визитов</span><span class="case-card__result-val">×1.8</span></div>
            <div class="case-card__result"><span>ROI программы</span><span class="case-card__result-val">340%</span></div>
          </div>
        </div>
      </div>
      <div class="case-card fade-up">
        <div class="case-card__img">
          <div class="case-card__img-bg">💊</div>
          <span style="font-size:48px;position:relative">💊</span>
        </div>
        <div class="case-card__body">
          <span class="case-card__tag">Аптека</span>
          <div class="case-card__company">АптекаПлюс</div>
          <p class="case-card__desc">Сеть из 32 аптек. Сегментировали клиентов по хроническим заболеваниям. Предложили персональные напоминания о препаратах.</p>
          <div class="case-card__results">
            <div class="case-card__result"><span>Удержание клиентов</span><span class="case-card__result-val">+54%</span></div>
            <div class="case-card__result"><span>Выручка</span><span class="case-card__result-val">+29%</span></div>
            <div class="case-card__result"><span>NPS</span><span class="case-card__result-val">+18 п.</span></div>
          </div>
        </div>
      </div>
    </div>
    <div style="text-align:center;margin-top:40px">
      <a href="cases.php" class="btn btn-outline">Все кейсы →</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     CTA
════════════════════════════════════════════ -->
<section class="cta" id="cta">
  <div class="container">
    <span class="label" style="color:rgba(255,255,255,.7);display:block;margin-bottom:16px">Начните сейчас</span>
    <h2 class="headline">Попробуйте CRM4Retail<br>бесплатно 14 дней</h2>
    <p>Настройка за 2 дня. Без скрытых платежей. Менеджер поможет с внедрением.</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
      <button class="btn btn-white btn-lg" onclick="openModal('modal-demo')">Получить демо CRM</button>
      <a href="pricing.php" class="btn btn-lg" style="background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.3)">Посмотреть цены</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     FAQ
════════════════════════════════════════════ -->
<section class="section" id="faq">
  <div class="container">
    <div class="section-header">
      <span class="label">Частые вопросы</span>
      <h2 class="headline">Ответы на популярные вопросы</h2>
    </div>
    <div class="faq__list">
      <div class="faq__item">
        <div class="faq__q">
          Как быстро происходит внедрение CRM4Retail?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            Стандартное внедрение занимает 2–5 рабочих дней. За это время мы подключаем систему к вашей кассе, настраиваем профиль бонусной программы и обучаем персонал. Для крупных сетей сроки могут быть больше — обсуждаем индивидуально.
          </div>
        </div>
      </div>
      <div class="faq__item">
        <div class="faq__q">
          С какими кассовыми программами работает CRM4Retail?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            CRM4Retail интегрируется с популярными кассовыми решениями: 1С:Розница, АТОЛ, Эвотор, Frontol, Iiko и другими. Если вашей кассы нет в списке — разработаем интеграцию в рамках проекта.
          </div>
        </div>
      </div>
      <div class="faq__item">
        <div class="faq__q">
          Нужен ли интернет для работы на кассе?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            Касса работает в офлайн-режиме. Данные о покупках синхронизируются с облаком при появлении соединения. Это исключает сбои в работе из-за проблем с интернетом.
          </div>
        </div>
      </div>
      <div class="faq__item">
        <div class="faq__q">
          Как клиенты идентифицируются на кассе?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            Несколько способов: пластиковая карта с штрих-кодом, виртуальная карта в приложении, номер телефона. Можно использовать один или несколько способов одновременно.
          </div>
        </div>
      </div>
      <div class="faq__item">
        <div class="faq__q">
          Соответствует ли система требованиям 152-ФЗ?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            Да. CRM4Retail полностью соответствует требованиям Федерального закона «О персональных данных». Данные хранятся на российских серверах, передача зашифрована, права на обработку оформляются через согласие клиента.
          </div>
        </div>
      </div>
      <div class="faq__item">
        <div class="faq__q">
          Есть ли пробный период?
          <span class="faq__q-icon">+</span>
        </div>
        <div class="faq__a">
          <div class="faq__a-inner">
            Да! После получения демо мы предоставляем 14 дней бесплатного доступа ко всем функциям системы. За это время вы сможете оценить возможности CRM4Retail без каких-либо обязательств.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════
     DEMO FORM BOTTOM
════════════════════════════════════════════ -->
<section class="section demo-section" id="demo">
  <div class="container">
    <div class="section-header">
      <span class="label">Демо</span>
      <h2 class="headline">Получите демо CRM4Retail</h2>
      <p>Заполните форму — менеджер свяжется с вами в течение 30 минут</p>
    </div>
    <div class="demo-form-wrap">
      <div class="demo-form">
        <form id="form-demo-2">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Ваше имя <span class="req">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="Иван Иванов" required>
            </div>
            <div class="form-group">
              <label class="form-label">Телефон <span class="req">*</span></label>
              <input type="tel" name="phone" class="form-control" placeholder="+7 (999) 000-00-00" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Город <span class="req">*</span></label>
              <input type="text" name="city" class="form-control" placeholder="Ижевск" required>
            </div>
            <div class="form-group">
              <label class="form-label">Количество точек <span class="req">*</span></label>
              <select name="points_count" class="form-control" required>
                <option value="">Выберите</option>
                <option value="1">1 точка</option>
                <option value="2-5">2–5 точек</option>
                <option value="6-20">6–20 точек</option>
                <option value="21-50">21–50 точек</option>
                <option value="50+">Более 50 точек</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Профиль розницы <span class="req">*</span></label>
            <select name="retail_profile" class="form-control" required>
              <option value="">Что именно продаёте?</option>
              <option value="products">Продукты питания</option>
              <option value="clothes">Одежда и обувь</option>
              <option value="pharma">Аптека / здоровье</option>
              <option value="electronics">Электроника</option>
              <option value="beauty">Красота / косметика</option>
              <option value="sport">Спортивные товары</option>
              <option value="hardware">Стройматериалы / хозтовары</option>
              <option value="other">Другое</option>
            </select>
          </div>
          <div class="form-success" id="demo-2-success"></div>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px">
            Отправить заявку на демо →
          </button>
          <p style="font-size:12px;color:var(--clr-text-muted);text-align:center;margin-top:12px">
            Нажимая кнопку, вы соглашаетесь с <a href="privacy.php">политикой конфиденциальности</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
// Inline demo form 2
document.getElementById('form-demo-2')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const data = new FormData(this);
  data.set('action', 'demo');
  const btn = this.querySelector('[type="submit"]');
  btn.disabled = true; btn.textContent = 'Отправляем…';
  try {
    const res = await fetch('php/form_handler.php', {method:'POST', body:data});
    const json = await res.json();
    const s = document.getElementById('demo-2-success');
    if (json.success) { this.style.display='none'; s.style.display='block'; s.textContent = json.message; }
    else { showToast(json.message, 'error'); btn.disabled=false; btn.textContent='Отправить заявку на демо →'; }
  } catch { showToast('Ошибка соединения','error'); }
});
</script>

<?php require_once 'php/footer.php'; ?>
