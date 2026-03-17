<?php
$pageTitle = 'Кейсы CRM4Retail — реальные результаты внедрения';
$pageDesc = 'Истории успеха клиентов CRM4Retail. Как розничные магазины увеличили продажи с помощью CRM-системы.';
$currentPage = 'cases';
require_once 'php/header.php';

$cases = [
  ['icon'=>'🛒','color'=>'#10B981','category'=>'Продукты','name'=>'Продмаркет «Уют»','city'=>'Ижевск','points'=>8,'desc'=>'Сеть продуктовых магазинов в Ижевске. До внедрения CRM4Retail не было понимания, кто покупает постоянно, а кто зашёл один раз. Кассиры не знали постоянных клиентов. Маркетинговые акции запускались «вслепую» без персонализации.','what_done'=>['Сегментация 12 000+ покупателей по частоте и чеку','Бонусная программа с начислением баллов','Персональные акции для сегмента «давно не приходил»','Подсказки кассирам по каждому клиенту'],'results'=>['+22% средний чек','−41% отток клиентов','+38% повторные покупки','ROI 280% за 6 мес.'],'period'=>'3 месяца'],
  ['icon'=>'👗','color'=>'#8B5CF6','category'=>'Одежда','name'=>'Fashion Point','city'=>'Казань','points'=>15,'desc'=>'Монобренд одежды с 15 магазинами в Казани и Татарстане. Клиентская база была в разрозненных Excel-таблицах. Акции на дни рождения и юбилеи не работали — просто не успевали отслеживать.','what_done'=>['Унификация базы 45 000 клиентов','Автоматические поздравления с ДР (SMS + push)','Программа «Приведи друга»','Сегментация по сезонным покупкам'],'results'=>['+67% лояльных клиентов','×1.8 частота визитов','ROI 340%','+24% выручка от акций'],'period'=>'2 месяца'],
  ['icon'=>'💊','color'=>'#0EA5E9','category'=>'Аптека','name'=>'АптекаПлюс','city'=>'Ижевск','points'=>32,'desc'=>'Сеть из 32 аптек в Удмуртии. Задача: повысить возвращаемость клиентов с хроническими заболеваниями. Нужны были персональные напоминания о повторной покупке препаратов.','what_done'=>['Сегментация по профилю здоровья (анонимно)','Автонапоминания о повторной покупке через 25–30 дней','Программа «Курс завершён» с рекомендациями','Аналитика по каждой аптеке для управляющих'],'results'=>['+54% удержание клиентов','+29% выручка','+18 пунктов NPS','Экономия 2 FTE на ручном маркетинге'],'period'=>'4 месяца'],
  ['icon'=>'🏋️','color'=>'#F59E0B','category'=>'Спорт','name'=>'SportLife','city'=>'Екатеринбург','points'=>6,'desc'=>'Сеть спортивных магазинов в Екатеринбурге. Проблема: сезонность продаж и высокий отток клиентов после лета. Нужно было удержать летних покупателей на осень-зиму.','what_done'=>['Сегментация по виду спорта и сезонности','Автоакции «переход сезонов» в августе и ноябре','Программа лояльности с повышенным кешбэком для VIP','Подсказки по cross-sell на кассе'],'results'=>['+31% продажи в межсезонье','−28% отток сезонных клиентов','+19% средний чек через cross-sell','Экономия 40% маркетинг-бюджета'],'period'=>'2 месяца'],
  ['icon'=>'💄','color'=>'#EC4899','category'=>'Красота','name'=>'BeautyBox','city'=>'Москва','points'=>22,'desc'=>'Франшиза магазинов косметики с 22 точками. Каждый франчайзи вёл учёт по-своему. Единой программы лояльности не было — клиент с одной точки не получал баллов на другой.','what_done'=>['Единая клиентская база для всей франшизы','Общая бонусная система «ко всем магазинам»','Разграничение аналитики: франчайзер видит всё, партнёр — только свои точки','Брендированные акции на уровне сети'],'results'=>['+44% средняя частота покупок','+2.3 балла отзывы в магазинах','ROI 410% за год','Сокращение жалоб на 60%'],'period'=>'5 дней внедрение'],
  ];
?>

<div class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="/">Главная</a><span class="breadcrumb__sep">/</span><span>Кейсы</span>
    </div>
    <span class="label">Кейсы</span>
    <h1 class="headline">Реальные результаты наших клиентов</h1>
    <p class="lead" style="margin-top:16px;max-width:560px">Истории успеха — как розничные магазины увеличили продажи с CRM4Retail</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <div style="display:flex;flex-direction:column;gap:64px">
      <?php foreach($cases as $i => $c): ?>
      <div style="background:var(--clr-surface);border:1px solid var(--clr-border);border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow)" class="fade-up">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0" class="case-full">
          <div style="padding:48px;border-right:1px solid var(--clr-border)">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px">
              <div style="width:64px;height:64px;background:<?= $c['color'] ?>18;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:28px"><?= $c['icon'] ?></div>
              <div>
                <div style="font-size:11px;font-weight:600;color:<?= $c['color'] ?>;font-family:var(--font-mono);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px"><?= $c['category'] ?></div>
                <div style="font-size:22px;font-weight:800"><?= $c['name'] ?></div>
                <div style="font-size:13px;color:var(--clr-text-muted)">📍 <?= $c['city'] ?> · <?= $c['points'] ?> <?= $c['points'] >= 5 ? 'точек' : ($c['points'] >= 2 ? 'точки' : 'точка') ?></div>
              </div>
            </div>
            <p style="color:var(--clr-text-2);font-size:15px;line-height:1.7;margin-bottom:28px"><?= $c['desc'] ?></p>
            <div style="font-size:13px;font-weight:600;color:var(--clr-text);margin-bottom:16px">Что мы сделали:</div>
            <ul style="list-style:none;display:flex;flex-direction:column;gap:10px">
              <?php foreach($c['what_done'] as $d): ?>
              <li style="font-size:14px;color:var(--clr-text-2);display:flex;gap:10px;align-items:flex-start">
                <span style="color:<?= $c['color'] ?>;font-weight:700;flex-shrink:0">→</span> <?= $d ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div style="padding:48px;background:var(--clr-surface2)">
            <div style="font-size:13px;font-weight:600;color:var(--clr-text);margin-bottom:20px">Результаты:</div>
            <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:32px">
              <?php foreach($c['results'] as $r): ?>
              <div style="background:var(--clr-surface);border:1px solid var(--clr-border);border-radius:var(--radius);padding:14px 18px;font-size:16px;font-weight:700;color:var(--clr-success);font-family:var(--font-mono)">
                <?= $r ?>
              </div>
              <?php endforeach; ?>
            </div>
            <div style="padding:16px 20px;background:<?= $c['color'] ?>10;border:1px solid <?= $c['color'] ?>30;border-radius:var(--radius);font-size:13px;color:<?= $c['color'] ?>">
              <strong>⏱ Срок внедрения:</strong> <?= $c['period'] ?>
            </div>
            <div style="margin-top:28px">
              <button onclick="openModal('modal-demo')" class="btn btn-primary" style="width:100%;justify-content:center">Хочу такие же результаты →</button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <h2 class="headline">Хотите такие же результаты?</h2>
    <p>Оставьте заявку на демо — расскажем, как CRM4Retail поможет именно вашему бизнесу</p>
    <button class="btn btn-white btn-lg" onclick="openModal('modal-demo')">Получить демо CRM4Retail</button>
  </div>
</section>

<?php require_once 'php/footer.php'; ?>
