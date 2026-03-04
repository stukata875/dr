<?php
$page_title = 'Общи условия - BookStore';
include 'header.php';
?>

<style>
/* ============================================
   ОБЩИ УСЛОВИЯ - ОПРОСТЕНА ВЕРСИЯ
   ============================================ */

.terms-page {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
    font-family: 'Segoe UI', Arial, sans-serif;
    line-height: 1.6;
    color: #333;
}

.terms-content {
    background: white;
    padding: 50px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    border: 1px solid #eaeaea;
}

.terms-page h1 {
    text-align: center;
    color: #e60000;
    margin-bottom: 15px;
    font-size: 2.5rem;
    font-weight: 600;
}

.terms-page h2 {
    color: #222;
    margin: 40px 0 20px 0;
    font-size: 1.8rem;
    padding-bottom: 10px;
    border-bottom: 2px solid #e60000;
}

.terms-page h3 {
    color: #444;
    margin: 25px 0 15px 0;
    font-size: 1.4rem;
}

.terms-page h4 {
    color: #555;
    margin: 20px 0 10px 0;
    font-size: 1.2rem;
}

.terms-page p {
    margin-bottom: 15px;
    color: #555;
}

.terms-page .company-header {
    text-align: center;
    margin: 20px 0 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 5px solid #e60000;
}

.terms-page .company-header p {
    margin: 5px 0;
    font-size: 1rem;
    color: #666;
}

.terms-page .intro-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0 30px;
    border-left: 4px solid #e60000;
}

.terms-page .intro-box p {
    margin: 0;
    font-style: italic;
    color: #555;
}

.terms-list {
    background: #fafafa;
    padding: 20px 25px;
    border-radius: 8px;
    margin: 15px 0 25px;
    border: 1px solid #eee;
}

.terms-list ul, .terms-list ol {
    margin: 0;
    padding-left: 25px;
}

.terms-list li {
    margin-bottom: 10px;
    color: #555;
}

.terms-list li strong {
    color: #333;
    font-weight: 600;
}

.terms-table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #e0e0e0;
}

.terms-table th {
    background: #e60000;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.terms-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    color: #555;
    vertical-align: top;
}

.terms-table tr:last-child td {
    border-bottom: none;
}

.terms-table tr:hover td {
    background: #fff5f5;
}

.terms-table .status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    text-align: center;
}

.status-waiting {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #d1ecf1;
    color: #0c5460;
}

.status-preparing {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.status-hold {
    background: #e2d5f1;
    color: #4a2c7a;
}

.info-box {
    background: #f0f7ff;
    border: 1px solid #cce5ff;
    border-left: 4px solid #e60000;
    border-radius: 6px;
    padding: 20px 25px;
    margin: 25px 0;
}

.info-box p {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-box i {
    color: #e60000;
    font-size: 1.3rem;
}

.note-box {
    background: #fff9e6;
    border: 1px solid #ffeeba;
    border-left: 4px solid #ffc107;
    padding: 15px 20px;
    border-radius: 6px;
    margin: 20px 0;
}

.note-box p {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.note-box i {
    color: #ffc107;
}

.warning-box {
    background: #fff5f5;
    border: 1px solid #ffcccc;
    border-left: 4px solid #e60000;
    padding: 20px;
    border-radius: 6px;
    margin: 25px 0;
}

.warning-box p {
    margin: 0 0 10px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    color: #e60000;
}

.warning-box ul {
    margin: 10px 0 0 0;
    padding-left: 25px;
}

.warning-box li {
    margin-bottom: 8px;
    color: #555;
}

.highlight {
    background: #f0f0f0;
    padding: 2px 5px;
    border-radius: 4px;
    font-weight: 500;
    color: #e60000;
}

.contact-box {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 40px;
    border-radius: 10px;
    margin: 40px 0 20px;
}

.contact-box h3 {
    color: white;
    margin: 0 0 20px 0;
    font-size: 1.8rem;
    border-bottom: 2px solid rgba(255,255,255,0.2);
    padding-bottom: 15px;
}

.contact-box p {
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 15px;
    color: #ecf0f1;
}

.contact-box i {
    color: #e60000;
    width: 25px;
    font-size: 1.2rem;
}

.last-updated {
    text-align: center;
    margin: 30px 0 0;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    font-style: italic;
    color: #666;
    border-left: 4px solid #e60000;
}

.terms-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 40px 0 20px;
    flex-wrap: wrap;
}

.terms-btn {
    padding: 12px 30px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.terms-btn-primary {
    background: #e60000;
    color: white;
    border: 2px solid #e60000;
}

.terms-btn-primary:hover {
    background: #e60000;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(230, 0, 0, 0.3);
    border-color: #e60000;
}

.terms-btn-secondary {
    background: white;
    color: #333;
    border: 2px solid #e60000;
}

.terms-btn-secondary:hover {
    background: white;
    color: #333;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    border-color: #e60000;
}

/* Адаптивност */
@media (max-width: 768px) {
    .terms-content {
        padding: 25px;
    }
    
    .terms-page h1 {
        font-size: 2rem;
    }
    
    .terms-page h2 {
        font-size: 1.5rem;
    }
    
    .terms-page h3 {
        font-size: 1.2rem;
    }
    
    .terms-table {
        font-size: 0.9rem;
    }
    
    .terms-table th,
    .terms-table td {
        padding: 10px;
    }
    
    .contact-box {
        padding: 25px;
    }
    
    .contact-box p {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .terms-actions {
        flex-direction: column;
    }
    
    .terms-btn {
        width: 100%;
        justify-content: center;
    }
    
    .info-box p, .note-box p {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .terms-content {
        padding: 20px;
    }
    
    .terms-page h1 {
        font-size: 1.8rem;
    }
}
</style>

<div class="terms-page">
    <div class="terms-content">
        <h1>ОБЩИ УСЛОВИЯ</h1>
        
        <div class="company-header">
            <p><strong>Общи условия за покупко-продажба през уебсайта за електронна търговия BOOKSTORE</strong></p>
            <p>Успешно завършени поръчки на сайта BookStore се обработват в рамките на 3 работни дни или повече, в зависимост от натовареността на електронната книжарница и спецификата на избраните продукти (за учебници и др. е възможно допълнително забавяне).</p>
        </div>
        
        <div class="intro-box">
            <p>Видът на услугата за доставка, предоставена от куриерската компания, била то експресна или икономична, не определя времето за обработка на самата поръчка, а само деня за доставка, след като поръчката е вече обработена и предадена на куриера за доставка.</p>
        </div>
        
        <h2>Чл. 1. Общи положения</h2>
        <p>Настоящите общи условия са предназначени за регулиране на отношенията между BookStore, ЕИК 130199580, със седалище и адрес на управление: гр. София, п. к. 1510, бул. „Владимир Вазов“ № 9, наричано по-долу за краткост ДОСТАВЧИК, и клиентите, наричани по-долу ПОТРЕБИТЕЛИ, на платформата за електронна търговия BookStore, наричана по-долу BOOKSTORE.</p>
        
        <h2>Чл. 2. Дефиниции</h2>
        <p>При тълкуването и прилагане на настоящите Общи условия, посочените по-долу термини и изрази имат следното значение:</p>
        
        <div class="terms-list">
            <ol>
                <li><strong>„Уебсайт/сайт”</strong> - обособено място в глобалната Интернет мрежа, достъпно чрез своя унифициран адрес (URL).</li>
                <li><strong>„E-mail”</strong> - info@bookstore.bg</li>
                <li><strong>„BOOKSTORE”</strong> - уебсайт за електронна търговия за продажба на стоки от разстояние.</li>
                <li><strong>„Клиент”</strong> - физическо лице, навършило 18 години, или юридическо лице, което е регистрирано в BOOKSTORE.</li>
                <li><strong>„Клиентски профил”</strong> - обособена част BOOKSTORE, съдържаща информация за Клиента.</li>
                <li><strong>„Потребителско име”</strong> - избран от Клиента уникален код от букви и/или цифри.</li>
                <li><strong>„Парола”</strong> - избран от Клиента код от букви и/или цифри за достъп.</li>
                <li><strong>„Издател”</strong> - физическо или юридическо лице, което издава книги или други печатни материали.</li>
                <li><strong>„Продажна цена”</strong> - крайната цена за бройка или за определено количество стока.</li>
                <li><strong>„Случайно събитие”</strong> - непредвидено обстоятелство от извънреден характер.</li>
                <li><strong>„IP Адрес”</strong> - уникален идентификационен номер на компютър или ресурс.</li>
                <li><strong>„Търговски съобщения”</strong> - рекламни или други съобщения за стоки и услуги.</li>
                <li><strong>„Злоумишлени действия”</strong> - действия, нарушаващи Интернет етиката или нанасящи вреди.</li>
            </ol>
        </div>
        
        <h2>Чл. 3. Предмет</h2>
        <p>BOOKSTORE предоставя на Клиента възможност да закупува предлаганите стоки след регистрация, при спазване на настоящите Общи условия.</p>
        
        <h2>Чл. 4. Регистрация</h2>
        <p>За да получи правото да извършва валидни заявки, Клиентът трябва:</p>
        <div class="terms-list">
            <ul>
                <li>Да е попълнил вярно онлайн регистрационната форма на адрес: www.bookstore.bg</li>
                <li>Да предостави пълни и верни данни за самоличността си</li>
                <li>Да актуализира данните си в 7-дневен срок от промяната им</li>
            </ul>
        </div>
        <p>При предоставяне на неверни данни, BOOKSTORE има право да спре достъпа до клиентския профил.</p>
        
        <h2>Чл. 5. Промени в Общите условия</h2>
        <p>Общите условия могат да бъдат променяни едностранно от BOOKSTORE. За промените клиентите се уведомяват по електронната поща.</p>
        
        <h2>Чл. 6. Заявка за покупка</h2>
        <p>Клиентът получава достъп до формата за подаване на заявки след въвеждане на валидни потребителско име и парола.</p>
        
        <h3>6.1. Стъпки за подаване на заявка:</h3>
        <div class="terms-list">
            <ul>
                <li>Определяне на вида и количеството на стоката</li>
                <li>Преглед на информацията за доставка</li>
                <li>Избиране на начин на плащане</li>
                <li>Потвърждение чрез бутона "Потвърдете"</li>
            </ul>
        </div>
        
        <h2>Чл. 7. Статуси на поръчките</h2>
        
        <table class="terms-table">
            <thead>
                <tr>
                    <th>Статус</th>
                    <th>Описание</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="status-badge status-waiting">Очаква плащане</span></td>
                    <td>Поръчката е постъпила, но не се изпълнява до получаване на плащането.</td>
                </tr>
                <tr>
                    <td><span class="status-badge status-processing">Обработка</span></td>
                    <td>Продуктите са подадени за събиране от издател/доставчик.</td>
                </tr>
                <tr>
                    <td><span class="status-badge status-preparing">Подготовка</span></td>
                    <td>Поръчката е в процес на окомплектоване и опаковане.</td>
                </tr>
                <tr>
                    <td><span class="status-badge status-cancelled">Прекъсната</span></td>
                    <td>Поръчката няма да бъде изпълнена. Клиентът ще бъде уведомен.</td>
                </tr>
                <tr>
                    <td><span class="status-badge status-hold">Задържана</span></td>
                    <td>Поръчката ще бъде изпълнена, но със забавяне.</td>
                </tr>
            </tbody>
        </table>
        
        <div class="note-box">
            <p><i class="fas fa-info-circle"></i> <strong>Важно:</strong> Онлайн книжарница BookStore не разполага с продукти на склад. Продуктите за всяка поръчка се проверяват за наличност на следващия ден.</p>
        </div>
        
        <h2>Чл. 8. Цени</h2>
        <p>Всички цени в BOOKSTORE са в евро с включен ДДС. Цените не включват разходите за доставка.</p>
        
        <h2>Чл. 9. Начини на плащане</h2>
        <p>Цената и разходите за доставка могат да бъдат платени по някой от следните начини:</p>
        <div class="terms-list">
            <ul>
                <li><strong>Пощенски паричен превод</strong> - чрез лицензиран пощенски оператор</li>
                <li><strong>По банков път</strong> - на посочена от BOOKSTORE сметка</li>
                <li><strong>С кредитна карта</strong> - MASTERCARD или VISA</li>
                <li><strong>Наложен платеж</strong> - плащане при получаване</li>
            </ul>
        </div>
        
        <h3>9.1. Плащане с карта</h3>
        <p>При плащане с карта клиентът бива пренасочен към защитен платежен сървър. При успешна транзакция се визуализира електронна разписка.</p>
        
        <h3>9.2. Политика за отказ от поръчка</h3>
        <p>В съответствие със закона, клиентът може в 14-дневен срок от получаване да се откаже от поръчката. BOOKSTORE възстановява сумата в 14-дневен срок след получаване на върнатата стока.</p>
        
        <div class="info-box">
            <p><i class="fas fa-file-pdf"></i> <strong>Формуляр за отказ може да свалите от <a href="#" style="color: #e60000;">ТУК</a></strong></p>
        </div>
        
        <h3>9.3. Политика за замяна</h3>
        <p>При невъзможност да предостави поръчана стока, BOOKSTORE може да предложи алтернатива. При несъгласие, сумата се възстановява в 14-дневен срок.</p>
        
        <div class="warning-box">
            <p><i class="fas fa-exclamation-triangle"></i> <strong>Важно за връщане на продукти:</strong></p>
            <p>Връщането става на адрес: <strong>гр. София, ул. Примерна № 1, BookStore</strong></p>
            <ul>
                <li>При грешка от наша страна - връщането е за наша сметка</li>
                <li>При отказ от поръчка - разходите са за сметка на клиента</li>
                <li>Книгите трябва да са в запазен търговски вид</li>
            </ul>
        </div>
        
        <h2>Чл. 10. Доставка</h2>
        
        <h3>Цена на доставка:</h3>
        <div class="terms-list">
            <ul>
                <li><strong>За България:</strong> 5.99 лв. / 3,06 € (до адрес, офис или автоматична станция)</li>
                <li><strong>За чужбина:</strong> според тарифите на Български пощи</li>
            </ul>
        </div>
        
        <div class="warning-box">
            <p><i class="fas fa-exclamation-circle"></i> <strong>ВАЖНО за промоционални поръчки:</strong></p>
            <p>Срокът за доставка на поръчки, направени по време на промоция, е до 20 РАБОТНИ дни след приключване на промоцията!</p>
            <p>Няма възможност за сливане на поръчки, добавяне или премахване на продукти от вече завършени поръчки.</p>
        </div>
        
        <h3>10.1. Срок за доставка (извън промоция):</h3>
        <div class="terms-list">
            <ul>
                <li><strong>За България:</strong> до 3 работни дни</li>
                <li><strong>За чужбина:</strong> според обстоятелствата</li>
            </ul>
        </div>
        
        <h2>Чл. 11. Права и задължения на BOOKSTORE</h2>
        
        <h3>11.1. BOOKSTORE се задължава:</h3>
        <div class="terms-list">
            <ul>
                <li>Да прехвърли собствеността на заявената стока</li>
                <li>Да достави в срок заявената стока</li>
                <li>Да полага дължимата грижа за изпълнение на задълженията си</li>
            </ul>
        </div>
        
        <h3>11.2. BOOKSTORE има право:</h3>
        <div class="terms-list">
            <ul>
                <li>Да инсталира "бисквитки" (cookies) на компютъра на клиента</li>
                <li>Да поставя електронни препратки към други интернет страници</li>
                <li>Да изпраща търговски съобщения до клиента</li>
            </ul>
        </div>
        
        <h2>Чл. 12. Ограничаване на отговорността</h2>
        <p>BOOKSTORE не носи отговорност за:</p>
        <div class="terms-list">
            <ul>
                <li>Запазване на цената при внезапна промяна от производителя</li>
                <li>Проблеми извън контрола на BOOKSTORE (интернет свързаност и др.)</li>
                <li>Вреди от материали или ресурси, използвани чрез сайта</li>
                <li>Съдържание на външни интернет страници с препратки</li>
            </ul>
        </div>
        
        <h2>Чл. 13. Права и задължения на Клиента</h2>
        
        <h3>13.1. Клиентът се задължава:</h3>
        <div class="terms-list">
            <ul>
                <li>Да посочи точен и валиден телефон и адрес</li>
                <li>Да плати цената на заявената стока</li>
                <li>Да заплати разходите по доставката</li>
                <li>Да получи стоката в 7-дневен срок след уведомяване</li>
                <li>Да опазва паролата си</li>
                <li>Да не подава фиктивни или невалидни заявки</li>
            </ul>
        </div>
        
        <h3>13.2. Клиентът има право:</h3>
        <div class="terms-list">
            <ul>
                <li>На достъп до BOOKSTORE с потребителско име и парола</li>
                <li>На достъп и корекция на личните си данни</li>
            </ul>
        </div>
        
        <h2>Чл. 14. Лични данни</h2>
        <p>BOOKSTORE събира и използва информация за клиентите при регистрация. Информацията може да включва: име, адрес, телефон, имейл и др.</p>
        
        <div class="info-box">
            <p><i class="fas fa-shield-alt"></i> <strong>Защита на данните:</strong> BOOKSTORE полага грижа за защита на информацията за клиента. Приемането на Общите условия означава съгласие за обработване на личните данни съгласно Политиката за поверителност.</p>
        </div>
        
        <h2>Чл. 15. Прекратяване</h2>
        <p>Клиентът може по всяко време да поиска заличаване на клиентския си профил след изпълнение на всички валидни заявки.</p>
        
        <h2>Чл. 16. Решаване на спорове</h2>
        <p>Всички спорове се решават в дух на разбирателство. При непостигане на съгласие, споровете се отнасят към компетентния съд.</p>
        
        <h2>Чл. 17. Права на интелектуална собственост</h2>
        <p>Правата на интелектуална собственост върху елементите на сайта принадлежат на BOOKSTORE. Не се допуска копиране или възпроизвеждане без разрешение.</p>
        
        <h2>Чл. 18. Приложимо право</h2>
        <p>При спорове потребителите могат да се обърнат към Комисията за защита на потребителите или да подадат жалба на платформата за онлайн решаване на спорове: https://webgate.ec.europa.eu/odr/</p>
        
        <div class="contact-box">
            <h3><i class="fas fa-headset"></i> КОНТАКТИ</h3>
            <p><i class="fas fa-envelope"></i> <strong>Имейл:</strong> info@bookstore.bg</p>
            <p><i class="fas fa-phone"></i> <strong>Телефон:</strong> 02 123 4567</p>
            <p><i class="fas fa-map-marker-alt"></i> <strong>Адрес за връщане:</strong>София, бул. "Васил Левски" 1, BookStore</p>
            <p><i class="fas fa-globe"></i> <strong>Сайт:</strong> www.bookstore.bg</p>
        </div>
        
        <div class="last-updated">
            <i class="fas fa-calendar-alt"></i> Настоящите Общи условия са актуализирани на 01.03.2024 г.
        </div>
        
        <div class="terms-actions">
            <a href="index.php" class="terms-btn terms-btn-primary">
                <i class="fas fa-home"></i> Начало
            </a>
            <a href="privacy.php" class="terms-btn terms-btn-secondary">
                <i class="fas fa-shield-alt"></i> Политика за поверителност
            </a>
        
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>