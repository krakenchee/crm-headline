<!-- ── Chat FAB ───────────────────────────── -->
<div class="chat-fab" id="chatFab">
  <div class="chat-fab__menu">
    <a href="https://t.me/headline_crm" target="_blank" rel="noopener" class="chat-fab__item">
      <span class="chat-fab__item-icon tg-icon">✈️</span>
      Telegram
    </a>
    <a href="https://wa.me/73412000000" target="_blank" rel="noopener" class="chat-fab__item">
      <span class="chat-fab__item-icon wa-icon">💬</span>
      WhatsApp
    </a>
  </div>
  <button class="chat-fab__btn" aria-label="Написать нам">
    <span style="font-size:20px">💬</span>
  </button>
</div>

<!-- ── Callback FAB ───────────────────────── -->
<button class="callback-fab__btn" style="position:fixed;left:32px;bottom:32px;z-index:500;width:52px;height:52px;background:#10B981;border-radius:50%;border:none;color:#fff;font-size:20px;cursor:pointer;box-shadow:0 8px 24px rgba(16,185,129,.4);transition:all .2s" onclick="openModal('modal-callback')" aria-label="Обратный звонок">
  📞
</button>

<!-- ── Cookie Banner ──────────────────────── -->
<div class="cookie" id="cookieBanner">
  <p>Мы используем файлы cookie для улучшения работы сайта и анализа посещаемости. Продолжая использовать сайт, вы соглашаетесь с нашей <a href="/crm4retail/privacy.php">политикой конфиденциальности</a>.</p>
  <div class="cookie__actions">
    <button class="btn-cookie btn-cookie-accept">Принять</button>
    <button class="btn-cookie btn-cookie-decline">Отклонить</button>
  </div>
</div>

<!-- ── Modal: Demo request ────────────────── -->
<div class="modal-overlay" id="modal-demo">
  <div class="modal">
    <div class="modal__header">
      <div>
        <div class="modal__title">Получить демо CRM4Retail</div>
        <div class="modal__sub">Наш менеджер свяжется с вами в течение 30 минут</div>
      </div>
      <button class="modal__close" onclick="closeModal('modal-demo')">×</button>
    </div>
    <form id="form-demo">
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
          <option value="">Что продаёте?</option>
          <option value="products">Продукты питания</option>
          <option value="clothes">Одежда и обувь</option>
          <option value="pharma">Аптека / здоровье</option>
          <option value="electronics">Электроника</option>
          <option value="beauty">Красота / косметика</option>
          <option value="sport">Спортивные товары</option>
          <option value="other">Другое</option>
        </select>
      </div>
      <div class="form-success" id="demo-success"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px">
        Отправить заявку →
      </button>
      <p style="font-size:12px;color:var(--clr-text-muted);text-align:center;margin-top:12px">
        Нажимая кнопку, вы соглашаетесь с <a href="/crm4retail/privacy.php">политикой конфиденциальности</a>
      </p>
    </form>
  </div>
</div>

<!-- ── Modal: Callback ────────────────────── -->
<div class="modal-overlay" id="modal-callback">
  <div class="modal">
    <div class="modal__header">
      <div>
        <div class="modal__title">Обратный звонок</div>
        <div class="modal__sub">Перезвоним в течение 5 минут</div>
      </div>
      <button class="modal__close" onclick="closeModal('modal-callback')">×</button>
    </div>
    <form id="form-callback">
      <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
      <div class="form-group">
        <label class="form-label">Ваше имя <span class="req">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Иван Иванов" required>
      </div>
      <div class="form-group">
        <label class="form-label">Телефон <span class="req">*</span></label>
        <input type="tel" name="phone" class="form-control" placeholder="+7 (999) 000-00-00" required>
      </div>
      <div class="form-success" id="callback-success"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px">
        Перезвоните мне 📞
      </button>
      <p style="font-size:12px;color:var(--clr-text-muted);text-align:center;margin-top:12px;line-height:1.5">
        Наш менеджер перезвонит вам в течение 5 минут<br>
        <span style="opacity:.7">(актуально только в рабочее время: пн–пт, 9:00–18:00)</span>
      </p>
    </form>
  </div>
</div>

<!-- ── Footer ─────────────────────────────── -->
<footer class="footer">
  <div class="container">
    <div class="footer__grid">
      <div class="footer__brand">
        <a href="/crm4retail/" class="nav__logo" style="margin-bottom:16px">
          <div class="nav__logo-icon">C4</div>
          <span class="nav__logo-text" style="color:#fff">CRM<span>4</span>Retail</span>
        </a>
        <p class="footer__tagline">
          Умная CRM-система для роста продаж в розничной торговле. Продукт компании <strong style="color:#fff">Хэдлайн</strong>, г. Ижевск.
        </p>
      </div>
      <div class="footer__col">
        <h4>Продукт</h4>
        <ul class="footer__links">
          <li><a href="/crm4retail/#features">Возможности</a></li>
          <li><a href="/crm4retail/#how">Как работает</a></li>
          <li><a href="/crm4retail/pricing.php">Цены</a></li>
          <li><a href="/crm4retail/cases.php">Кейсы</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Компания</h4>
        <ul class="footer__links">
          <li><a href="/crm4retail/for-whom.php">Для кого</a></li>
          <li><a href="/crm4retail/#faq">FAQ</a></li>
          <li><a href="/crm4retail/privacy.php">Конфиденциальность</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Контакты</h4>
        <div class="footer__contact">
          <p>📍 г. Ижевск, Россия</p>
          <p><a href="tel:+73412000000">+7 (3412) 00-00-00</a></p>
          <p><a href="mailto:hello@headline-crm.ru">hello@headline-crm.ru</a></p>
          <div style="display:flex;gap:12px;margin-top:16px">
            <a href="https://t.me/headline_crm" target="_blank" style="font-size:20px" title="Telegram">✈️</a>
            <a href="https://wa.me/73412000000" target="_blank" style="font-size:20px" title="WhatsApp">💬</a>
          </div>
        </div>
      </div>
    </div>
    <div class="footer__bottom">
      <span>© <?= date('Y') ?> CRM4Retail. Продукт компании Хэдлайн. Все права защищены.</span>
      <div style="display:flex;gap:16px">
        <a href="/crm4retail/privacy.php">Политика конфиденциальности</a>
        <a href="/crm4retail/sitemap.xml">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<script src="/crm4retail/js/main.js"></script>
</body>
</html>
